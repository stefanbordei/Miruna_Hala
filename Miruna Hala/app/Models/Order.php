<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Client;
use App\Models\OrderActivity;
use App\Models\InvoiceItem;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'client_name',
        'client_phone',
        'client_email',
        'description',
        'status',
        'priority',
        'deadline',
        'estimated_hours',
        'quoted_price',
        'final_price',
        'assigned_manager_id',
        'notes',
        'client_id',
        'original_deadline',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'estimated_hours' => 'decimal:2',
            'quoted_price' => 'decimal:2',
            'final_price' => 'decimal:2',
            'original_deadline' => 'date',
        ];
    }

    public const STATUSES = [
        'draft' => 'Ciornă',
        'waiting' => 'În Așteptare',
        'in_progress' => 'În Lucru',
        'qc_check' => 'Control Calitate',
        'done' => 'Finalizat',
        'shipped' => 'Livrat',
        'cancelled' => 'Anulat',
    ];

    public const PRIORITIES = [
        'low' => 'Scăzută',
        'normal' => 'Normală',
        'high' => 'Ridicată',
        'urgent' => 'Urgentă',
    ];

    public const PRIORITY_COLORS = [
        'low' => 'gray',
        'normal' => 'info',
        'high' => 'warning',
        'urgent' => 'danger',
    ];

    public const STATUS_COLORS = [
        'draft' => 'gray',
        'waiting' => 'warning',
        'in_progress' => 'info',
        'qc_check' => 'primary',
        'done' => 'success',
        'shipped' => 'success',
        'cancelled' => 'danger',
    ];

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class)->orderBy('sort_order');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(OrderAttachment::class);
    }

    public function materialUsages(): HasMany
    {
        return $this->hasMany(MaterialUsage::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(OrderActivity::class)->orderBy('created_at', 'desc');
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function assignedManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_manager_id');
    }

    public function getProgressAttribute(): int
    {
        $total = $this->operations()->count();
        if ($total === 0) return 0;
        $done = $this->operations()->where('status', 'done')->count();
        return (int) round(($done / $total) * 100);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->deadline
            && $this->deadline->isPast()
            && !in_array($this->status, ['done', 'shipped', 'cancelled']);
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'MH-' . now()->format('ym');
        $last = static::where('order_number', 'like', $prefix . '%')
            ->orderByDesc('order_number')
            ->value('order_number');

        if ($last) {
            $seq = (int) substr($last, -3) + 1;
        } else {
            $seq = 1;
        }

        return $prefix . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}
