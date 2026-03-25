<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialUsage extends Model
{
    protected $table = 'material_usage';

    protected $fillable = [
        'order_id',
        'material_id',
        'quantity_reserved',
        'quantity_used',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity_reserved' => 'decimal:2',
            'quantity_used' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
