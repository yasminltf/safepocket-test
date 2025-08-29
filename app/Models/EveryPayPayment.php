<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EveryPayPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'transaction_id',
        'payment_reference',
        'order_reference',
        'amount',
        'currency',
        'payment_type',
        'payment_state',
        'event_name',
        'payment_data',
        'callback_data',
        'payment_created_at',
        'processed_at',
        'error_message',
    ];

    protected $casts = [
        'payment_data' => 'array',
        'callback_data' => 'array',
        'payment_created_at' => 'datetime',
        'processed_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the user that owns the payment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transaction associated with the payment
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Transaction::class);
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->whereIn('payment_state', ['initial', 'pending']);
    }

    /**
     * Scope for completed payments
     */
    public function scopeCompleted($query)
    {
        return $query->whereIn('payment_state', ['completed', 'settled']);
    }

    /**
     * Scope for failed payments
     */
    public function scopeFailed($query)
    {
        return $query->whereIn('payment_state', ['failed', 'abandoned', 'voided']);
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return in_array($this->payment_state, ['initial', 'pending']);
    }

    /**
     * Check if payment is completed
     */
    public function isCompleted(): bool
    {
        return in_array($this->payment_state, ['completed', 'settled']);
    }

    /**
     * Check if payment is failed
     */
    public function isFailed(): bool
    {
        return in_array($this->payment_state, ['failed', 'abandoned', 'voided']);
    }
}
