<?php

namespace App\Services;

class CommissionService
{
    /**
     * Calculate commission based on transaction amount and user level/verification
     */
    public static function calculateCommission(float $amount, $user = null): float
    {
        // Base commission rates by user level
        $commissionRates = [
            1 => 0.03, // Starter: 3%
            2 => 0.025, // Intermediate: 2.5%
            3 => 0.02, // Advanced: 2%
            4 => 0.015, // Trusted Merchant: 1.5%
        ];
        
        // Get user level, default to 1 (Starter) if not provided
        $userLevel = $user ? ($user->user_level ?? 1) : 1;
        $commissionRate = $commissionRates[$userLevel] ?? 0.03;
        
        // Calculate commission
        $commission = $amount * $commissionRate;
        
        // Minimum commission of 2 EUR for transactions under 100 EUR for starter level
        if ($userLevel === 1 && $amount <= 100) {
            $commission = max(2.0, $commission);
        }
        
        return $commission;
    }

    /**
     * Calculate payment breakdown for a transaction
     */
    public static function calculatePaymentBreakdown($transaction, $currentUser): array
    {
        $productPrice = (float) $transaction->product->price;
        $shippingCompany = $transaction->shippingCompany ?? $transaction->deliveryDetails?->shippingCompany;
        $shippingPrice = $shippingCompany ? (float) $shippingCompany->price : 0;
        
        // Buyer always pays commission based on their level
        $commission = 0;
        $shippingCost = 0;
        
        if ($transaction->buyer_id === $currentUser->id) {
            // Buyer payment calculation
            $commission = self::calculateCommission($productPrice, $currentUser);
            
            // If buyer pays shipping, add shipping cost
            if ($transaction->shipping_cost_on === 'buyer') {
                $shippingCost = $shippingPrice;
            }
            
            $total = $productPrice + $shippingCost + $commission;
        } else {
            // Seller view (for display purposes only - seller doesn't pay anything)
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
            'commission' => $commission,
            'total' => $total,
            'shippingPaidBy' => $transaction->shipping_cost_on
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
        
        // Seller always gets the product price
        $sellerAmount = $productPrice;
        
        // If buyer paid for shipping, seller gets the shipping cost on top of product price
        if ($transaction->shipping_cost_on === 'buyer') {
            $sellerAmount += $shippingPrice;
        }
        
        // If seller pays shipping, seller only gets product price (shipping cost comes from seller's pocket)
        // No deduction needed since seller pays shipping separately
        
        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingPrice,
            'shippingPaidBy' => $transaction->shipping_cost_on,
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
        
        // For seller display when shipping is paid by buyer
        $total = $productPrice + $shippingPrice;
        
        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingPrice,
            'commission' => 0, // Seller doesn't pay commission
            'total' => $total,
            'shippingPaidBy' => $transaction->shipping_cost_on
        ];
    }
} 