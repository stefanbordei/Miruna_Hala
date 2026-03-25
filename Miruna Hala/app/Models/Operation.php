<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Operation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'name',
        'operation_type',
        'worker_id',
        'machine_id',
        'sort_order',
        'status',
        'estimated_hours',
        'actual_hours',
        'notes',
        'worker_notes',
        'started_at',
        'completed_at',
        'queue_position',
        'scheduled_start_at',
        'scheduled_end_at',
        'is_blocked',
        'blocked_reason',
    ];

    protected function casts(): array
    {
        return [
            'estimated_hours' => 'decimal:2',
            'actual_hours' => 'decimal:2',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'scheduled_start_at' => 'datetime',
            'scheduled_end_at' => 'datetime',
            'is_blocked' => 'boolean',
        ];
    }

    public const TYPES = [
        'cut' => 'Debitare',
        'plasma_cut' => 'Debitare Plasmă',
        'guillotine_cut' => 'Debitare Ghilotină',
        'bend' => 'Îndoire / Abkant',
        'roll' => 'Rulare / Valț',
        'weld' => 'Sudură',
        'turn' => 'Strunjire',
        'mill' => 'Frezare',
        'grind' => 'Ascuțire / Polizare',
        'polish' => 'Polisare',
        'assemble' => 'Montaj',
        'paint' => 'Vopsire',
        'qc' => 'Control Calitate',
        'other' => 'Altele',
    ];

    public const STATUSES = [
        'waiting' => 'În Așteptare',
        'ready' => 'Pregătit',
        'in_progress' => 'În Lucru',
        'paused' => 'Pauză',
        'done' => 'Finalizat',
        'rejected' => 'Respins',
    ];

    public const STATUS_COLORS = [
        'waiting' => 'gray',
        'ready' => 'warning',
        'in_progress' => 'info',
        'paused' => 'warning',
        'done' => 'success',
        'rejected' => 'danger',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(Worker::class);
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function timeLogs(): HasMany
    {
        return $this->hasMany(TimeLog::class);
    }

    public function dependencies(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'operation_dependencies', 'operation_id', 'depends_on_id');
    }

    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'operation_dependencies', 'depends_on_id', 'operation_id');
    }

    public function canStart(): bool
    {
        $dependencies = $this->dependencies;

        if ($dependencies->isEmpty()) {
            return true;
        }

        return $dependencies->every(fn ($dep) => $dep->status === 'done');
    }

    public function resolveBlockedStatus(): void
    {
        if (!$this->canStart()) {
            $undoneDeps = $this->dependencies->filter(fn ($dep) => $dep->status !== 'done');
            $this->is_blocked = true;
            $this->blocked_reason = 'Așteaptă: ' . $undoneDeps->pluck('name')->implode(', ');
        } else {
            $this->is_blocked = false;
            $this->blocked_reason = null;
        }
    }
}
