<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'status',
        'issue_date',
        'due_date',
        'paid_date',
        'subtotal',
        'vat_percent',
        'vat_amount',
        'total',
        'payment_method',
        'notes',
        'file_path',
        'file_name',
        'payment_reminder_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'paid_date' => 'date',
            'payment_reminder_date' => 'date',
            'subtotal' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public const STATUSES = [
        'draft' => 'Ciornă',
        'issued' => 'Emisă',
        'sent' => 'Trimisă',
        'paid' => 'Plătită',
        'overdue' => 'Restantă',
        'cancelled' => 'Anulată',
    ];

    public const STATUS_COLORS = [
        'draft' => 'gray',
        'issued' => 'info',
        'sent' => 'warning',
        'paid' => 'success',
        'overdue' => 'danger',
        'cancelled' => 'danger',
    ];

    public const PAYMENT_METHODS = [
        'transfer' => 'Transfer Bancar',
        'cash' => 'Numerar',
        'card' => 'Card',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recalculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('total');
        $this->vat_amount = round($this->subtotal * ($this->vat_percent / 100), 2);
        $this->total = $this->subtotal + $this->vat_amount;
        $this->save();
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'MH-' . now()->format('Y');
        $last = static::withTrashed()
            ->where('invoice_number', 'like', $prefix . '-%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        if ($last) {
            $seq = (int) substr($last, -3) + 1;
        } else {
            $seq = 1;
        }

        return $prefix . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}
