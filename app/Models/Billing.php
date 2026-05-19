<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Billing extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'category',
        'description',
        'line_items',
        'subtotal',
        'discount',
        'discount_type',
        'tax',
        'amount',
        'balance_due',
        'status',
        'priority',
        'service_date',
        'period_start',
        'period_end',
        'issued_date',
        'due_date',
        'paid_at',
        'payment_method',
        'payment_reference',
        'admin_note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'balance_due' => 'decimal:2',
        'line_items' => 'array',
        'service_date' => 'date',
        'period_start' => 'date',
        'period_end' => 'date',
        'issued_date' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function getDiscountAmountAttribute(): float
    {
        if ($this->discount_type === 'percentage') {
            return ($this->subtotal * $this->discount) / 100;
        }
        return $this->discount;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'Paid'
            && $this->due_date !== null
            && $this->due_date->isPast()
            && ! $this->due_date->isToday();
    }
}
