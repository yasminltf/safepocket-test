<?php

namespace App\Services;

use App\Models\CommissionConfig;
use App\Models\FeeDeductionConfig;

class CommissionService
{
    /**
     * Calculate commission based on transaction amount using the new tiered system
     */
    public static function calculateCommission(float $amount, $user = null): float
    {
        return self::calculateCommissionForDate($amount, now(), $user);
    }

    /**
     * Calculate commission based on transaction amount and date using the new tiered system
     */
    public static function calculateCommissionForDate(float $amount, $transactionDate, $user = null): float
    {
        // Get platform fee from CommissionConfig based on transaction amount and date
        $platformFee = CommissionConfig::calculatePlatformFeeForDate($amount, $transactionDate);
        
        // Get fee deduction config to determine who pays
        $feeDeductionConfig = FeeDeductionConfig::getConfigForDate($transactionDate);
        
        // For now, return the full platform fee (will be split based on who pays in other methods)
        return $platformFee;
    }

    /**
     * Calculate buyer commission (what buyer pays)
     */
    public static function calculateBuyerCommission(float $amount): float
    {
        return self::calculateBuyerCommissionForDate($amount, now());
    }

    /**
     * Calculate buyer commission (what buyer pays) for a specific date
     */
    public static function calculateBuyerCommissionForDate(float $amount, $transactionDate): float
    {
        $platformFee = CommissionConfig::calculatePlatformFeeForDate($amount, $transactionDate);
        $buyerPercentage = FeeDeductionConfig::getBuyerFeePercentage();
        
        return $platformFee * $buyerPercentage;
    }

    /**
     * Calculate seller commission (what seller pays)
     */
    public static function calculateSellerCommission(float $amount): float
    {
        return self::calculateSellerCommissionForDate($amount, now());
    }

    /**
     * Calculate seller commission (what seller pays) for a specific date
     */
    public static function calculateSellerCommissionForDate(float $amount, $transactionDate): float
    {
        $platformFee = CommissionConfig::calculatePlatformFeeForDate($amount, $transactionDate);
        $sellerPercentage = FeeDeductionConfig::getSellerFeePercentage();
        
        return $platformFee * $sellerPercentage;
    }

    /**
     * Calculate payment breakdown for a transaction
     */
    public static function calculatePaymentBreakdown($transaction, $currentUser): array
    {
        $productPrice = (float) $transaction->product->price;
        $shippingCompany = $transaction->shippingCompany ?? $transaction->deliveryDetails?->shippingCompany;
        $shippingPrice = $shippingCompany ? (float) $shippingCompany->price : 0;
        $transactionDate = $transaction->created_at;
        
        // Calculate commissions based on new system using transaction date
        $buyerCommission = self::calculateBuyerCommissionForDate($productPrice, $transactionDate);
        $sellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate);
        
        $shippingCost = 0;
        
        if ($transaction->buyer_id === $currentUser->id) {
            // Buyer payment calculation
            $commission = $buyerCommission;
            
            // If buyer pays shipping, add shipping cost
            if ($transaction->shipping_cost_on === 'buyer') {
                $shippingCost = $shippingPrice;
            }
            
            $total = $productPrice + $shippingCost + $commission;
        } else {
            // Seller view (for display purposes only - seller doesn't pay anything upfront)
            $total = $productPrice;
            
            // If seller pays shipping, deduct from what they receive
            if ($transaction->shipping_cost_on === 'seller') {
                $shippingCost = $shippingPrice;
                $total = $productPrice - $shippingCost;
            }
        }
        
        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingCost,
            'buyerCommission' => $buyerCommission,
            'sellerCommission' => $sellerCommission,
            'total' => $total,
            'shippingPaidBy' => $transaction->shipping_cost_on,
            'feePaidBy' => FeeDeductionConfig::getFeePaidByForDate($transactionDate)
        ];
    }

    /**
     * Calculate how much the seller should receive when transaction completes
     */
    public static function calculateSellerPayout($transaction): array
    {
        $productPrice = (float) $transaction->product->price;
        $shippingCompany = $transaction->shippingCompany ?? $transaction->deliveryDetails?->shippingCompany;
        $shippingPrice = $shippingCompany ? (float) $shippingCompany->price : 0;
        $transactionDate = $transaction->created_at;
        
        // Calculate seller commission using transaction date
        $sellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate);
        
        // Seller always gets the product price minus their commission
        $sellerAmount = $productPrice - $sellerCommission;
        
        // If buyer paid for shipping, seller gets the shipping cost on top of product price
        if ($transaction->shipping_cost_on === 'buyer') {
            $sellerAmount += $shippingPrice;
        }
        
        // If seller pays shipping, seller only gets product price minus commission (shipping cost comes from seller's pocket)
        // No additional deduction needed since seller pays shipping separately
        
        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingPrice,
            'shippingPaidBy' => $transaction->shipping_cost_on,
            'sellerCommission' => $sellerCommission,
            'sellerReceives' => $sellerAmount
        ];
    }

    /**
     * Calculate seller payment breakdown for display (when shipping is paid by buyer)
     */
    public static function calculateSellerPaymentBreakdown($transaction, $currentUser): array
    {
        $productPrice = (float) $transaction->product->price;
        $shippingCompany = $transaction->shippingCompany ?? $transaction->deliveryDetails?->shippingCompany;
        $shippingPrice = $shippingCompany ? (float) $shippingCompany->price : 0;
        $transactionDate = $transaction->created_at;
        
        // Calculate seller commission using transaction date
        $sellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate);
        
        // For seller display when shipping is paid by buyer
        $total = $productPrice + $shippingPrice - $sellerCommission;
        
        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingPrice,
            'sellerCommission' => $sellerCommission,
            'total' => $total,
            'shippingPaidBy' => $transaction->shipping_cost_on,
            'feePaidBy' => FeeDeductionConfig::getFeePaidByForDate($transactionDate)
        ];
    }

    /**
     * Get platform fee rate for a given amount
     */
    public static function getPlatformFeeRate(float $amount): float
    {
        return CommissionConfig::getPlatformFeeRate($amount);
    }

    /**
     * Get platform fee for a given amount
     */
    public static function getPlatformFee(float $amount): float
    {
        return CommissionConfig::calculatePlatformFee($amount);
    }
} 