<?php

namespace App\Services;

class CommissionService
{
    /**
     * Calculate commission based on transaction amount
     * Commission rates can be configured here
     */
    public static function calculateCommission(float $amount): float
    {
        // Commission structure:
        // 0-100 EUR: 3% minimum 2 EUR
        // 100-500 EUR: 2.5%
        // 500-1000 EUR: 2%
        // 1000+ EUR: 1.5%
        
        if ($amount <= 100) {
            return max(2.0, $amount * 0.03);
        } elseif ($amount <= 500) {
            return $amount * 0.025;
        } elseif ($amount <= 1000) {
            return $amount * 0.02;
        } else {
            return $amount * 0.015;
        }
    }

    /**
     * Calculate payment breakdown for a transaction
     */
    public static function calculatePaymentBreakdown($transaction, $currentUser): array
    {
        $productPrice = (float) $transaction->product->price;
        
        // Determine shipping cost based on who pays
        $shippingCost = 0;
        if ($transaction->shipping_cost_on === 'buyer' && $transaction->buyer_id === $currentUser->id) {
            $shippingCost = (float) $transaction->shippingCompany->price;
        } elseif ($transaction->shipping_cost_on === 'seller' && $transaction->seller_id === $currentUser->id) {
            $shippingCost = (float) $transaction->shippingCompany->price;
        }
        
        // Calculate commission
        $commission = self::calculateCommission($productPrice);
        
        // Calculate total
        $total = $productPrice + $shippingCost + $commission;
        
        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingCost,
            'commission' => $commission,
            'total' => $total
        ];
    }
} 