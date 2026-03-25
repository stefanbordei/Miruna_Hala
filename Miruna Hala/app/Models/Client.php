<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_name',
        'contact_person',
        'phone',
        'email',
        'cui',
        'reg_com',
        'address',
        'delivery_address',
        'bank_name',
        'iban',
        'status',
        'notes',
    ];

    public const STATUSES = [
        'active' => 'Activ',
        'inactive' => 'Inactiv',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getTotalRevenueAttribute(): float
    {
        return (float) $this->invoices()
            ->where('status', 'paid')
            ->sum('total');
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return (float) $this->invoices()
            ->whereNotIn('status', ['paid', 'cancelled'])
            ->sum('total');
    }

    public function getActiveOrdersCountAttribute(): int
    {
        return $this->orders()
            ->whereNotIn('status', ['done', 'shipped', 'cancelled'])
            ->count();
    }
}
