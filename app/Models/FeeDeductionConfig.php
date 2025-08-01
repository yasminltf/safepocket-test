<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeDeductionConfig extends Model
{
    protected $fillable = [
        'fee_paid_by',
    ];

    /**
     * Get the current fee deduction configuration
     */
    public static function getCurrentConfig()
    {
        return static::first() ?? static::create(['fee_paid_by' => 'buyer']);
    }

    /**
     * Get who pays the fee
     */
    public static function getFeePaidBy(): string
    {
        $config = static::getCurrentConfig();
        return $config->fee_paid_by;
    }

    /**
     * Check if buyer pays fee
     */
    public static function buyerPaysFee(): bool
    {
        $feePaidBy = static::getFeePaidBy();
        return in_array($feePaidBy, ['buyer', 'both']);
    }

    /**
     * Check if seller pays fee
     */
    public static function sellerPaysFee(): bool
    {
        $feePaidBy = static::getFeePaidBy();
        return in_array($feePaidBy, ['seller', 'both']);
    }

    /**
     * Get buyer fee percentage
     */
    public static function getBuyerFeePercentage(): float
    {
        $feePaidBy = static::getFeePaidBy();
        return match($feePaidBy) {
            'buyer' => 1.0,
            'both' => 0.5,
            'seller' => 0.0,
            default => 1.0,
        };
    }

    /**
     * Get seller fee percentage
     */
    public static function getSellerFeePercentage(): float
    {
        $feePaidBy = static::getFeePaidBy();
        return match($feePaidBy) {
            'seller' => 1.0,
            'both' => 0.5,
            'buyer' => 0.0,
            default => 0.0,
        };
    }
}
