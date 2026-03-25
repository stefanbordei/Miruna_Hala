<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'grade',
        'thickness',
        'width',
        'length',
        'form',
        'quantity',
        'unit',
        'price_per_unit',
        'min_stock',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'thickness' => 'decimal:2',
            'width' => 'decimal:2',
            'length' => 'decimal:2',
            'quantity' => 'decimal:2',
            'price_per_unit' => 'decimal:2',
        ];
    }

    public const TYPES = [
        'steel' => 'Oțel',
        'stainless_steel' => 'Inox',
        'aluminum' => 'Aluminiu',
        'corten' => 'Corten',
        'hardox' => 'Hardox',
    ];

    public const FORMS = [
        'sheet' => 'Tablă',
        'bar' => 'Bară',
        'tube' => 'Țeavă',
        'plate' => 'Placă',
        'profile' => 'Profil',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(MaterialUsage::class);
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->min_stock;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getFullDescriptionAttribute(): string
    {
        $parts = [$this->name, self::TYPES[$this->type] ?? $this->type];
        if ($this->grade) $parts[] = $this->grade;
        if ($this->thickness) $parts[] = $this->thickness . 'mm';
        return implode(' — ', $parts);
    }
}
