<?php

namespace App\Services;

use App\Models\User;
use App\Models\VerificationConfig;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TrustedMerchantService
{
    /**
     * Check if a user is eligible for trusted merchant status
     */
    public function checkEligibility(User $user): array
    {
        $eligibility = [
            'eligible' => false,
            'reasons' => [],
            'requirements' => []
        ];

        // Check verification requirements
        $verification = $user->verification;
        if (!$verification) {
            $eligibility['reasons'][] = 'No verification record found';
            return $eligibility;
        }

        // Check if all verifications are complete
        if (!$verification->allVerificationsComplete()) {
            $eligibility['reasons'][] = 'All verifications not completed';
        }

        // Check if user has verified bank account
        if (!$verification->hasVerifiedBankAccount()) {
            $eligibility['reasons'][] = 'No verified bank account';
        }

        // Check transaction history
        if ($user->total_transactions < 10) {
            $eligibility['reasons'][] = 'Minimum 10 transactions required (current: ' . $user->total_transactions . ')';
        }

        // Check success rate
        if ($user->success_rate < 98.0) {
            $eligibility['reasons'][] = 'Success rate below 98% (current: ' . number_format($user->success_rate, 1) . '%)';
        }

        // Check if user is already a trusted merchant
        if ($user->is_trusted_merchant) {
            $eligibility['reasons'][] = 'User is already a trusted merchant';
        }

        // Set requirements for display
        $eligibility['requirements'] = [
            'verifications_complete' => $verification->allVerificationsComplete(),
            'has_bank_account' => $verification->hasVerifiedBankAccount(),
            'min_transactions' => $user->total_transactions >= 10,
            'success_rate' => $user->success_rate >= 98.0,
            'not_already_trusted' => !$user->is_trusted_merchant
        ];

        // User is eligible if no reasons were added
        $eligibility['eligible'] = empty($eligibility['reasons']);

        return $eligibility;
    }

    /**
     * Approve a user as trusted merchant
     */
    public function approveTrustedMerchant(User $user, User $approvedBy = null): bool
    {
        try {
            DB::beginTransaction();

            // Check eligibility first
            $eligibility = $this->checkEligibility($user);
            if (!$eligibility['eligible']) {
                throw new \Exception('User is not eligible for trusted merchant status: ' . implode(', ', $eligibility['reasons']));
            }

            // Get trusted merchant config
            $config = VerificationConfig::getByLevel('trusted_merchant');
            if (!$config) {
                throw new \Exception('Trusted merchant configuration not found');
            }

            // Update user status
            $user->approveTrustedMerchantStatus($approvedBy?->id);

            // Set monthly limit from config
            $user->update([
                'monthly_limit' => $config->max_transaction_amount
            ]);

            DB::commit();

            Log::info('User approved as trusted merchant', [
                'user_id' => $user->id,
                'approved_by' => $approvedBy?->id,
                'success_rate' => $user->success_rate,
                'total_transactions' => $user->total_transactions
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to approve trusted merchant', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Revoke trusted merchant status
     */
    public function revokeTrustedMerchant(User $user): bool
    {
        try {
            DB::beginTransaction();

            if (!$user->is_trusted_merchant) {
                throw new \Exception('User is not a trusted merchant');
            }

            $user->revokeTrustedMerchantStatus();

            DB::commit();

            Log::info('Trusted merchant status revoked', [
                'user_id' => $user->id
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to revoke trusted merchant status', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get all eligible users for trusted merchant status
     */
    public function getEligibleUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::where('is_trusted_merchant', false)
            ->where('total_transactions', '>=', 10)
            ->where('success_rate', '>=', 98.0)
            ->whereHas('verification', function ($query) {
                $query->where('phone_verified', true)
                    ->where('biometric_verified', true)
                    ->where('address_verified', true)
                    ->where('verification_status', 'approved');
            })
            ->whereHas('bankAccounts', function ($query) {
                $query->where('status', 'verified');
            })
            ->get();
    }

    /**
     * Update transaction stats for all users
     */
    public function updateAllUserStats(): void
    {
        User::chunk(100, function ($users) {
            foreach ($users as $user) {
                $user->updateTransactionStats();
            }
        });
    }
} 