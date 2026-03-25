<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\MachineAssignment;

class Worker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public const SPECIALIZATIONS = [
        'welder' => 'Sudor',
        'cnc_operator' => 'Operator CNC',
        'lathe_operator' => 'Strungar',
        'milling_operator' => 'Frezor',
        'unqualified' => 'Necalificat',
        'polisher' => 'Polizor',
        'assembler' => 'Montator',
    ];

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class);
    }

    public function timeLogs(): HasMany
    {
        return $this->hasMany(TimeLog::class);
    }

    public function activeOperations(): HasMany
    {
        return $this->hasMany(Operation::class)->where('status', 'in_progress');
    }

    public function machineAssignments(): HasMany
    {
        return $this->hasMany(MachineAssignment::class);
    }

    public function currentMachineAssignment(): HasOne
    {
        return $this->hasOne(MachineAssignment::class)->where('unassigned_at', null);
    }

    public function getSpecializationLabelAttribute(): string
    {
        return self::SPECIALIZATIONS[$this->specialization] ?? $this->specialization;
    }
}
