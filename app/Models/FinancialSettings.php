<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialSettings extends Model
{
    protected $fillable = [
        'online_banking_fee_before',
        'online_banking_fee_after',
        'card_fee_before',
        'card_fee_after',
        'invoice_fee_before',
        'invoice_fee_after',
        'withdraw_fee_before',
        'withdraw_fee_after',
        'is_active',
    ];

    protected $casts = [
        'online_banking_fee_before' => 'decimal:2',
        'online_banking_fee_after' => 'decimal:2',
        'card_fee_before' => 'decimal:2',
        'card_fee_after' => 'decimal:2',
        'invoice_fee_before' => 'decimal:2',
        'invoice_fee_after' => 'decimal:2',
        'withdraw_fee_before' => 'decimal:2',
        'withdraw_fee_after' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the active financial settings
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Get fee for a specific payment method
     */
    public function getFeeForMethod(string $method): float
    {
        return match ($method) {
            'onlineBankingBefore' => $this->online_banking_fee_before,
            'onlineBankingAfter' => $this->online_banking_fee_after,
            'cardBefore' => $this->card_fee_before,
            'cardAfter' => $this->card_fee_after,
            'invoiceBefore' => $this->invoice_fee_before,
            'invoiceAfter' => $this->invoice_fee_after,
            'withdrawBefore' => $this->withdraw_fee_before,
            'withdrawAfter' => $this->withdraw_fee_after,
            default => 0.00,
        };
    }
}
