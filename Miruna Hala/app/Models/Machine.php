<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\MachineAssignment;
use App\Models\Worker;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'location',
        'status',
        'notes',
    ];

    public const TYPES = [
        'lathe' => 'Strung',
        'plasma_cnc' => 'CNC Plasmă / Oxi-gaz',
        'guillotine' => 'Ghilotină',
        'abkant' => 'Abkant',
        'welding_station' => 'Post Sudură',
        'spalt_roll' => 'Șpalt Valț',
        'bit_roll' => 'Bit Valț',
        'cnc_cutter' => 'CNC Debitare',
        'industrial_cutter' => 'Debitează Industrială',
        'polisher' => 'Mașină Polisat',
        'grinder' => 'Mașină Ascuțit / Polizor',
    ];

    public const STATUSES = [
        'available' => 'Disponibil',
        'in_use' => 'În Utilizare',
        'maintenance' => 'Mentenanță',
        'offline' => 'Offline',
    ];

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class);
    }

    public function currentAssignment(): HasOne
    {
        return $this->hasOne(MachineAssignment::class)
            ->where('unassigned_at', null)
            ->latestOfMany('assigned_at');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(MachineAssignment::class);
    }

    public function currentOperation(): HasOne
    {
        return $this->hasOne(Operation::class)->where('status', 'in_progress');
    }

    public function queue(): HasMany
    {
        return $this->hasMany(Operation::class)
            ->whereIn('status', ['waiting', 'ready'])
            ->orderBy('queue_position');
    }

    public function assignWorker(Worker $worker): MachineAssignment
    {
        // Close current assignment
        $current = $this->currentAssignment;
        if ($current) {
            $current->update(['unassigned_at' => now()]);
        }

        // Create new assignment
        return MachineAssignment::create([
            'machine_id' => $this->id,
            'worker_id' => $worker->id,
            'assigned_at' => now(),
        ]);
    }

    public function recalculateSchedule(): void
    {
        $operations = $this->queue()->orderBy('queue_position')->get();
        $nextStart = now();

        foreach ($operations as $operation) {
            $operation->scheduled_start_at = $nextStart;
            $operation->scheduled_end_at = $nextStart->copy()->addHours((float) $operation->estimated_hours);
            $nextStart = $operation->scheduled_end_at->copy();
            $operation->save();
        }
    }

    public function advanceQueue(): ?Operation
    {
        $next = $this->hasMany(Operation::class)
            ->whereIn('status', ['waiting', 'ready'])
            ->where('is_blocked', false)
            ->orderBy('queue_position')
            ->first();

        if (!$next) {
            return null;
        }

        $next->status = 'in_progress';
        $next->started_at = now();
        $next->save();

        return $next;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
