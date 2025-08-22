<?php

namespace App\Services;

use App\Models\DiscountCode;
use App\Models\DiscountCodeUsage;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DiscountService
{
    /**
     * Validate a discount code for a user (for claiming/adding to account)
     */
    public function validateDiscountCodeForClaiming(string $code, User $user): array
    {
        $discountCode = DiscountCode::where('code', $code)->first();

        if (!$discountCode) {
            return [
                'valid' => false,
                'message' => 'Invalid discount code',
                'code' => null
            ];
        }



        if (!$discountCode->isValid()) {
            if ($discountCode->status === 'inactive') {
                return [
                    'valid' => false,
                    'message' => 'This discount code is inactive',
                    'code' => null
                ];
            }

            if ($discountCode->isExpired()) {
                return [
                    'valid' => false,
                    'message' => 'This discount code has expired',
                    'code' => null
                ];
            }

            return [
                'valid' => false,
                'message' => 'This discount code is not valid',
                'code' => null
            ];
        }



        // Check if user has already claimed this code (regardless of usage)
        $claimedBy = $discountCode->claimed_by ?? [];
        if (in_array($user->id, $claimedBy)) {
            return [
                'valid' => false,
                'message' => 'You have already claimed this discount code',
                'error_code' => 'already_claimed',
                'code' => null
            ];
        }

        return [
            'valid' => true,
            'message' => 'Discount code is valid and ready to claim',
            'code' => $discountCode
        ];
    }

    /**
     * Claim a discount code for a user
     */
    public function claimDiscountCode(string $code, User $user): array
    {
        $validation = $this->validateDiscountCodeForClaiming($code, $user);

        if (!$validation['valid']) {
            return $validation;
        }

        $discountCode = $validation['code'];

        try {
            DB::beginTransaction();

            // Add user to claimed_by array
            $claimedBy = $discountCode->claimed_by ?? [];
            if (!in_array($user->id, $claimedBy)) {
                $claimedBy[] = $user->id;
                $discountCode->update(['claimed_by' => $claimedBy]);
            }

            DB::commit();

            return [
                'valid' => true,
                'message' => 'Discount code claimed successfully',
                'code' => $discountCode
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'valid' => false,
                'message' => 'Failed to claim discount code: ' . $e->getMessage(),
                'code' => null
            ];
        }
    }

    /**
     * Validate a discount code for a user (for applying to transactions)
     */
    public function validateDiscountCode(string $code, User $user): array
    {
        $discountCode = DiscountCode::where('code', $code)->first();

        if (!$discountCode) {
            return [
                'valid' => false,
                'message' => 'Invalid discount code',
                'code' => null
            ];
        }

        if (!$discountCode->isValid()) {
            if ($discountCode->status === 'inactive') {
                return [
                    'valid' => false,
                    'message' => 'This discount code is inactive',
                    'code' => null
                ];
            }

            if ($discountCode->isExpired()) {
                return [
                    'valid' => false,
                    'message' => 'This discount code has expired',
                    'code' => null
                ];
            }

            return [
                'valid' => false,
                'message' => 'This discount code is not valid',
                'code' => null
            ];
        }



        // Check if user has already used this code (for any type)
        $existingUsage = DiscountCodeUsage::where('discount_code_id', $discountCode->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingUsage) {
            return [
                'valid' => false,
                'message' => 'You have already used this discount code',
                'error_code' => 'already_used',
                'code' => null
            ];
        }

        return [
            'valid' => true,
            'message' => 'Discount code is valid',
            'code' => $discountCode
        ];
    }

    /**
     * Apply a discount code to a transaction
     */
    public function applyDiscountCode(string $code, User $user, Transaction $transaction): array
    {
        $validation = $this->validateDiscountCode($code, $user);

        if (!$validation['valid']) {
            return $validation;
        }

        $discountCode = $validation['code'];
        $originalAmount = $transaction->amount;
        $discountAmount = $discountCode->getDiscountAmount($originalAmount);
        $finalAmount = $discountCode->getFinalPrice($originalAmount);

        try {
            DB::beginTransaction();

            // Create usage record
            $usage = DiscountCodeUsage::create([
                'discount_code_id' => $discountCode->id,
                'user_id' => $user->id,
                'transaction_id' => $transaction->id,
                'discount_amount' => $discountAmount,
                'original_amount' => $originalAmount,
                'final_amount' => $finalAmount,
                'used_at' => now(),
                'metadata' => [
                    'transaction_type' => $transaction->type ?? 'unknown',
                    'applied_at' => now()->toISOString(),
                ]
            ]);

            // Update discount code usage count
            if ($discountCode->type === 'count_based') {
                $discountCode->increment('current_usage_count');
            }

            // Update transaction amount
            $transaction->update([
                'amount' => $finalAmount,
                'discount_applied' => $discountAmount,
                'discount_code_id' => $discountCode->id
            ]);

            DB::commit();

            return [
                'valid' => true,
                'message' => 'Discount applied successfully',
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'usage' => $usage
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'valid' => false,
                'message' => 'Failed to apply discount code: ' . $e->getMessage(),
                'code' => null
            ];
        }
    }

    /**
     * Get user's discount code usage history
     */
    public function getUserDiscountHistory(User $user): array
    {
        $usages = DiscountCodeUsage::with(['discountCode'])
            ->where('user_id', $user->id)
            ->orderBy('used_at', 'desc')
            ->get();

        $activeCodes = DiscountCode::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhereJsonContains('assigned_user_ids', $user->id);
        })
        ->where('status', 'active')
        ->where('type', 'time_based')
        ->where(function ($query) {
            $query->whereNull('valid_until')
                  ->orWhere('valid_until', '>', now());
        })
        ->get();

        // Only show codes that the user has claimed
        $myCodes = DiscountCode::whereJsonContains('claimed_by', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'usages' => $usages,
            'active_codes' => $activeCodes,
            'my_codes' => $myCodes
        ];
    }



    /**
     * Generate a unique discount code
     */
    public function generateUniqueCode(int $length = 8): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (DiscountCode::where('code', $code)->exists());

        return $code;
    }

    /**
     * Check if a discount code is expired and update status
     */
    public function updateExpiredCodes(): int
    {
        $expiredCodes = DiscountCode::where('status', 'active')
            ->where(function ($query) {
                $query->where('valid_until', '<', now())
                      ->orWhere(function ($q) {
                          $q->where('type', 'count_based')
                            ->whereNotNull('max_usage_count')
                            ->whereRaw('current_usage_count >= max_usage_count');
                      });
            })
            ->update(['status' => 'expired']);

        return $expiredCodes;
    }

    /**
     * Get discount statistics for admin dashboard
     */
    public function getDiscountStatistics(): array
    {
        $totalCodes = DiscountCode::count();
        $activeCodes = DiscountCode::where('status', 'active')->count();
        $expiredCodes = DiscountCode::where('status', 'expired')->count();
        $totalUsages = DiscountCodeUsage::count();
        $totalDiscountAmount = DiscountCodeUsage::sum('discount_amount');

        $recentUsages = DiscountCodeUsage::with(['user', 'discountCode'])
            ->where('used_at', '>=', now()->subDays(7))
            ->count();

        return [
            'total_codes' => $totalCodes,
            'active_codes' => $activeCodes,
            'expired_codes' => $expiredCodes,
            'total_usages' => $totalUsages,
            'total_discount_amount' => $totalDiscountAmount,
            'recent_usages_7_days' => $recentUsages,
        ];
    }
}
