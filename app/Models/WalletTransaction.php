<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'status',
        'description',
        'reference_id',
        'related_transaction_id',
        'metadata',
        'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * Get the user that owns the wallet transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related transaction (deal) if applicable.
     */
    public function relatedTransaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'related_transaction_id');
    }

    /**
     * Check if this is a deposit transaction.
     */
    public function isDeposit(): bool
    {
        return $this->type === 'deposit';
    }

    /**
     * Check if this is a withdrawal transaction.
     */
    public function isWithdrawal(): bool
    {
        return $this->type === 'withdraw';
    }

    /**
     * Check if this is a transaction payment.
     */
    public function isTransactionPayment(): bool
    {
        return $this->type === 'transaction_payment';
    }

    /**
     * Check if this is a transaction refund.
     */
    public function isTransactionRefund(): bool
    {
        return $this->type === 'transaction_refund';
    }

    /**
     * Check if this is a payment received transaction.
     */
    public function isPaymentReceived(): bool
    {
        return $this->type === 'payment_received';
    }

    /**
     * Check if this is a withdrawal refund transaction.
     */
    public function isWithdrawalRefund(): bool
    {
        return $this->type === 'withdrawal_refund';
    }

    /**
     * Get the formatted amount with sign.
     */
    public function getFormattedAmountAttribute(): string
    {
        $sign = in_array($this->type, ['deposit', 'transaction_refund', 'payment_received', 'withdrawal_refund']) ? '+' : '-';
        return $sign . '€' . number_format(abs($this->amount), 2);
    }

    /**
     * Get the display name for the transaction type.
     */
    public function getTypeDisplayAttribute(): string
    {
        return match($this->type) {
            'deposit' => 'Deposit',
            'withdraw' => 'Withdrawal',
            'transaction_payment' => 'Transaction Payment',
            'transaction_refund' => 'Transaction Refund',
            'payment_received' => 'Payment Received',
            'withdrawal_refund' => 'Withdrawal Refund',
            default => ucfirst($this->type),
        };
    }

    /**
     * Scope for pending transactions.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed transactions.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for deposits.
     */
    public function scopeDeposits($query)
    {
        return $query->where('type', 'deposit');
    }

    /**
     * Scope for withdrawals.
     */
    public function scopeWithdrawals($query)
    {
        return $query->where('type', 'withdraw');
    }

    /**
     * Scope for payments received.
     */
    public function scopePaymentsReceived($query)
    {
        return $query->where('type', 'payment_received');
    }

    /**
     * Scope for withdrawal refunds.
     */
    public function scopeWithdrawalRefunds($query)
    {
        return $query->where('type', 'withdrawal_refund');
    }
}
