<?php

namespace App\Services;

use App\Models\CommissionConfig;
use App\Models\FeeDeductionConfig;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;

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
    public static function calculateBuyerCommissionForDate(float $amount, $transactionDate, $user = null): float
    {
        $platformFee = CommissionConfig::calculatePlatformFeeForDate($amount, $transactionDate);
        $buyerPercentage = FeeDeductionConfig::getBuyerFeePercentage();

        $commission = $platformFee * $buyerPercentage;

        // Apply user discount if provided
        if ($user && isset($user->discount_percent) && $user->discount_percent > 0) {
            $discount = $commission * ($user->discount_percent / 100);
            $commission = $commission - $discount;
        }

        return $commission;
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
    public static function calculateSellerCommissionForDate(float $amount, $transactionDate, $user = null): float
    {
        $platformFee = CommissionConfig::calculatePlatformFeeForDate($amount, $transactionDate);
        $sellerPercentage = FeeDeductionConfig::getSellerFeePercentage();

        $commission = $platformFee * $sellerPercentage;

        // Apply user discount if provided
        if ($user && isset($user->discount_percent) && $user->discount_percent > 0) {
            $discount = $commission * ($user->discount_percent / 100);
            $commission = $commission - $discount;
        }

        return $commission;
    }

    /**
     * Calculate payment breakdown for a transaction
     */
    public static function calculatePaymentBreakdown(Transaction $transaction, $currentUser): array
    {
        $productPrice = (float) $transaction->product->price;
        $shippingCompany = $transaction->shippingCompany ?? $transaction->deliveryDetails?->shippingCompany;
        $shippingPrice = 0;

        // Use manual shipping cost if set, otherwise fall back to package size or company price
        if ($transaction->manual_shipping_cost) {
            $shippingPrice = (float)$transaction->manual_shipping_cost;
        } else if ($transaction->shippingPackageSize) {
            $shippingPrice = (float)$transaction->shippingPackageSize->price;
        } else if ($transaction->shippingCompany && $transaction->shippingCompany->price) {
            $shippingPrice = (float)$transaction->shippingCompany->price;
        }

//        $shippingPackageSize = $transaction->shippingPackageSize ?? $transaction->deliveryDetails?->shippingCompany?->price;
//        $shippingPackageSizePrice = $shippingPackageSize ? (float) $shippingPackageSize->price : 0;
//
//        if ($shippingPackageSizePrice) {
//            $shippingPrice = $shippingPackageSizePrice;
//        } else if ($shippingCompany) {
//            $shippingPrice = (float) $shippingCompany->price;
//        }

        $transactionDate = $transaction->created_at;

        // Get buyer and seller for discount calculation
        $buyer = $transaction->buyer_id ? \App\Models\User::find($transaction->buyer_id) : null;
        $seller = $transaction->seller_id ? \App\Models\User::find($transaction->seller_id) : null;

        // Get the best available discount for the current user
        $currentUserDiscount = self::getBestAvailableDiscountForUser($currentUser, $transaction);

        // Use stored discount percentages from transaction or calculate new ones
        $buyerDiscountPercent = $transaction->buyer_discount_percent ?? 0;
        $sellerDiscountPercent = $transaction->seller_discount_percent ?? 0;

        // If current user is buyer and has a better discount, use it
        if ($transaction->buyer_id === $currentUser->id && $currentUserDiscount['percentage'] > $buyerDiscountPercent) {
            $buyerDiscountPercent = $currentUserDiscount['percentage'];
        }

        // If current user is seller and has a better discount, use it
        if ($transaction->seller_id === $currentUser->id && $currentUserDiscount['percentage'] > $sellerDiscountPercent) {
            $sellerDiscountPercent = $currentUserDiscount['percentage'];
        }

        // Calculate commissions based on discount percentages
        $buyerCommission = self::calculateBuyerCommissionForDate($productPrice, $transactionDate, $buyerDiscountPercent > 0 ? (object)['discount_percent' => $buyerDiscountPercent] : null);
        $sellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate, $sellerDiscountPercent > 0 ? (object)['discount_percent' => $sellerDiscountPercent] : null);

        // Calculate original commissions (without discount) for display
        $originalBuyerCommission = self::calculateBuyerCommissionForDate($productPrice, $transactionDate);
        $originalSellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate);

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

        // Calculate discount information
        $buyerDiscount = $buyerDiscountPercent > 0 ? $originalBuyerCommission - $buyerCommission : 0;
        $sellerDiscount = $sellerDiscountPercent > 0 ? $originalSellerCommission - $sellerCommission : 0;

        return [
            'productPrice' => $productPrice,
            'shippingCost' => $shippingCost,
            'buyerCommission' => $buyerCommission,
            'sellerCommission' => $sellerCommission,
            'originalBuyerCommission' => $originalBuyerCommission,
            'originalSellerCommission' => $originalSellerCommission,
            'buyerDiscount' => $buyerDiscount,
            'sellerDiscount' => $sellerDiscount,
            'buyerDiscountPercent' => $buyerDiscountPercent,
            'sellerDiscountPercent' => $sellerDiscountPercent,
            'total' => $total,
            'shippingPaidBy' => $transaction->shipping_cost_on,
            'feePaidBy' => FeeDeductionConfig::getFeePaidByForDate($transactionDate),
            'currentUserDiscount' => $currentUserDiscount
        ];
    }

    /**
     * Store discount percentages in transaction for future reference
     * This method should be called during transaction creation
     */
    public static function storeDiscountPercentages($transaction, $buyer = null, $seller = null): void
    {
        $updates = [];

        // Store buyer discount percentage if not already stored
        if ($buyer && isset($buyer->discount_percent) && $buyer->discount_percent > 0) {
            if (!isset($transaction->buyer_discount_percent) || $transaction->buyer_discount_percent == 0) {
                $updates['buyer_discount_percent'] = $buyer->discount_percent;
            }
        }

        // Store seller discount percentage if not already stored
        if ($seller && isset($seller->discount_percent) && $seller->discount_percent > 0) {
            if (!isset($transaction->seller_discount_percent) || $transaction->seller_discount_percent == 0) {
                $updates['seller_discount_percent'] = $seller->discount_percent;
            }
        }

        // Update transaction if there are changes
        if (!empty($updates)) {
            $transaction->update($updates);
        }
    }

    /**
     * Get discount percentages for users during transaction creation
     * This method should be called before creating the transaction
     */
    public static function getDiscountPercentagesForUsers($buyerId = null, $sellerId = null): array
    {
        $buyerDiscountPercent = 0;
        $sellerDiscountPercent = 0;

        if ($buyerId) {
            $buyer = \App\Models\User::find($buyerId);
            if ($buyer && isset($buyer->discount_percent)) {
                $buyerDiscountPercent = $buyer->discount_percent;
            }
        }

        if ($sellerId) {
            $seller = \App\Models\User::find($sellerId);
            if ($seller && isset($seller->discount_percent)) {
                $sellerDiscountPercent = $seller->discount_percent;
            }
        }

        return [
            'buyer' => $buyerDiscountPercent,
            'seller' => $sellerDiscountPercent
        ];
    }

    /**
     * Get the best available discount code for a user during transaction payment
     * This method checks both user's permanent discount and available discount codes
     */
    public static function getBestAvailableDiscountForUser($user, $transaction = null): array
    {
        $bestDiscount = [
            'type' => 'none',
            'percentage' => 0,
            'source' => null,
            'discount_code' => null
        ];

        // Check user's permanent discount percentage
        if (isset($user->discount_percent) && $user->discount_percent > 0) {
            $bestDiscount = [
                'type' => 'permanent',
                'percentage' => (float) $user->discount_percent,
                'source' => 'user_profile',
                'discount_code' => null
            ];
        }

        // Check for available discount codes (only if we have a transaction context)
        if ($transaction) {
            try {
                $discountService = app(\App\Services\DiscountService::class);
                $availableCodes = $discountService->getAvailableDiscountCodesForTransaction($user);

                foreach ($availableCodes as $code) {
                    $codePercentage = (float) $code['discount_percentage'];

                    // If this code provides a better discount than the current best, use it
                    if ($codePercentage > $bestDiscount['percentage']) {
                        $bestDiscount = [
                            'type' => 'code',
                            'percentage' => $codePercentage,
                            'source' => 'discount_code',
                            'discount_code' => $code
                        ];
                    }
                }
            } catch (\Exception $e) {
                // Log error but continue with user's permanent discount
                Log::error('Error getting discount codes for user: ' . $e->getMessage());
            }
        }

        return $bestDiscount;
    }

    /**
     * Calculate how much the seller should receive when transaction completes
     */
    public static function calculateSellerPayout($transaction): array
    {
        $productPrice = (float) $transaction->product->price;
        $shippingCompany = $transaction->shippingCompany ?? $transaction->deliveryDetails?->shippingCompany;
        
        // Use manual shipping cost if set, otherwise fall back to company price
        if ($transaction->manual_shipping_cost) {
            $shippingPrice = (float)$transaction->manual_shipping_cost;
        } else {
            $shippingPrice = $shippingCompany ? (float) $shippingCompany->price : 0;
        }
        $transactionDate = $transaction->created_at;

        // Use stored seller discount percentage
        $sellerDiscountPercent = $transaction->seller_discount_percent ?? 0;

        // Calculate seller commission using stored discount percentage
        $sellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate, $sellerDiscountPercent > 0 ? (object)['discount_percent' => $sellerDiscountPercent] : null);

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
        $shippingPrice = 0;

        // Use manual shipping cost if set, otherwise fall back to package size or company price
        if ($transaction->manual_shipping_cost) {
            $shippingPrice = (float)$transaction->manual_shipping_cost;
        } else if ($transaction->shippingPackageSize) {
            $shippingPrice = (float)$transaction->shippingPackageSize->price;
        } else if ($transaction->shippingCompany && $transaction->shippingCompany->price) {
            $shippingPrice = (float)$transaction->shippingCompany->price;
        }

//        $shippingPackageSize = $transaction->shippingPackageSize ?? $transaction->deliveryDetails?->shippingCompany?->price;
//        $shippingPackageSizePrice = $shippingPackageSize ? (float) $shippingPackageSize->price : 0;
//
//        if ($shippingPackageSizePrice) {
//            $shippingPrice = $shippingPackageSizePrice;
//        } else if ($shippingCompany) {
//            $shippingPrice = (float) $shippingCompany->price;
//        }
        $transactionDate = $transaction->created_at;

        // Use stored seller discount percentage
        $sellerDiscountPercent = $transaction->seller_discount_percent ?? 0;

        // Calculate seller commission using stored discount percentage
        $sellerCommission = self::calculateSellerCommissionForDate($productPrice, $transactionDate, $sellerDiscountPercent > 0 ? (object)['discount_percent' => $sellerDiscountPercent] : null);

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
