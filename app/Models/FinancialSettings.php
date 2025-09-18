<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialSettings extends Model
{
    protected $fillable = [
        'online_banking_fee',
        'card_fee',
        'invoice_fee',
        'withdraw_fee_before',
        'withdraw_fee_after',
        'is_active',
    ];

    protected $casts = [
        'online_banking_fee' => 'decimal:2',
        'card_fee' => 'decimal:2',
        'invoice_fee' => 'decimal:2',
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
            'onlineBanking' => $this->online_banking_fee,
            'card' => $this->card_fee,
            'invoice' => $this->invoice_fee,
            'withdrawBefore' => $this->withdraw_fee_before,
            'withdrawAfter' => $this->withdraw_fee_after,
            default => 0.00,
        };
    }
}
