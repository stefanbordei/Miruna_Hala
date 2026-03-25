<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'type',
        'description',
        'changes',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
        ];
    }

    public const TYPES = [
        'status_change' => 'Schimbare Status',
        'deadline_change' => 'Schimbare Termen',
        'priority_change' => 'Schimbare Prioritate',
        'operation_update' => 'Actualizare Operație',
        'note_added' => 'Notă Adăugată',
        'file_uploaded' => 'Fișier Încărcat',
        'operation_added' => 'Operație Adăugată',
        'operation_removed' => 'Operație Ștearsă',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
