<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionConfig extends Model
{
    protected $fillable = [
        'name',
        'description',
        'min_amount',
        'max_amount',
        'platform_fee_rate',
        'minimum_fee',
        'is_active',
        'sort_order',
        'effective_from',
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'platform_fee_rate' => 'decimal:4',
        'minimum_fee' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'datetime',
    ];

    /**
     * Get the platform fee rate for a given transaction amount
     */
    public static function getPlatformFeeRate(float $amount): float
    {
        return static::getPlatformFeeRateForDate($amount, now());
    }

    /**
     * Get the platform fee rate for a given transaction amount and date
     */
    public static function getPlatformFeeRateForDate(float $amount, $transactionDate): float
    {
        $config = static::where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($query) use ($amount) {
                $query->where('max_amount', '>=', $amount)
                      ->orWhereNull('max_amount');
            })
            ->where(function ($query) use ($transactionDate) {
                $query->where('effective_from', '<=', $transactionDate)
                      ->orWhereNull('effective_from');
            })
            ->orderBy('sort_order')
            ->first();

        return $config ? (float) $config->platform_fee_rate : 0.01; // Default 1% if no config found
    }

    /**
     * Calculate platform fee for a given transaction amount
     */
    public static function calculatePlatformFee(float $amount): float
    {
        return static::calculatePlatformFeeForDate($amount, now());
    }

    /**
     * Calculate platform fee for a given transaction amount and date
     */
    public static function calculatePlatformFeeForDate(float $amount, $transactionDate): float
    {
        $config = static::where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($query) use ($amount) {
                $query->where('max_amount', '>=', $amount)
                      ->orWhereNull('max_amount');
            })
            ->where(function ($query) use ($transactionDate) {
                $query->where('effective_from', '<=', $transactionDate)
                      ->orWhereNull('effective_from');
            })
            ->orderBy('sort_order')
            ->first();

        if (!$config) {
            // Default 1% if no config found
            return max(0.00, $amount * 0.01);
        }

        $fee = $amount * (float) $config->platform_fee_rate;
        return max((float) $config->minimum_fee, $fee);
    }

    /**
     * Get all active configs ordered by sort order
     */
    public static function getActiveConfigs()
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get all active configs for a specific date ordered by sort order
     */
    public static function getActiveConfigsForDate($transactionDate)
    {
        return static::where('is_active', true)
            ->where(function ($query) use ($transactionDate) {
                $query->where('effective_from', '<=', $transactionDate)
                      ->orWhereNull('effective_from');
            })
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get config for a specific amount range
     */
    public static function getConfigForAmount(float $amount)
    {
        return static::getConfigForAmountAndDate($amount, now());
    }

    /**
     * Get config for a specific amount range and date
     */
    public static function getConfigForAmountAndDate(float $amount, $transactionDate)
    {
        return static::where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($query) use ($amount) {
                $query->where('max_amount', '>=', $amount)
                      ->orWhereNull('max_amount');
            })
            ->where(function ($query) use ($transactionDate) {
                $query->where('effective_from', '<=', $transactionDate)
                      ->orWhereNull('effective_from');
            })
            ->orderBy('sort_order')
            ->first();
    }
}
