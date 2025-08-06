<?php

namespace App\Services;

use App\Models\CommissionConfig;
use App\Models\FeeDeductionConfig;
use App\Models\User;
use App\Models\Notification;
use App\Mail\CommissionConfigChangeMail;
use App\Mail\FeeDeductionConfigChangeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ConfigNotificationService
{
    /**
     * Send notifications to all users about commission configuration changes
     */
    public function notifyUsersAboutCommissionChange(CommissionConfig $commissionConfig): array
    {
        $result = [
            'success' => false,
            'users_notified' => 0,
            'emails_sent' => 0,
            'errors' => []
        ];

        try {
            $users = User::where('email_verified_at', '!=', null)->get();
            $emailsSent = 0;
            $errors = [];
            
            foreach ($users as $user) {
                try {
                    // Create in-app notification
                    $this->createCommissionNotification($user, $commissionConfig);
                    
                    // Send email notification
                    $this->sendCommissionEmailNotification($user, $commissionConfig);
                    $emailsSent++;
                    
                } catch (\Exception $e) {
                    $errors[] = "Failed to notify user {$user->id}: " . $e->getMessage();
                }
            }

            Log::info('Commission configuration change notifications sent', [
                'config_id' => $commissionConfig->id,
                'config_name' => $commissionConfig->name,
                'effective_from' => $commissionConfig->effective_from,
                'users_notified' => $users->count(),
                'emails_sent' => $emailsSent
            ]);

            $result = [
                'success' => true,
                'users_notified' => $users->count(),
                'emails_sent' => $emailsSent,
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            Log::error('Failed to send commission configuration change notifications', [
                'config_id' => $commissionConfig->id,
                'error' => $e->getMessage()
            ]);
            
            $result['errors'][] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Send notifications to all users about fee deduction configuration changes
     */
    public function notifyUsersAboutFeeDeductionChange(FeeDeductionConfig $feeDeductionConfig): array
    {
        $result = [
            'success' => false,
            'users_notified' => 0,
            'emails_sent' => 0,
            'errors' => []
        ];

        try {
            $users = User::where('email_verified_at', '!=', null)->get();
            $emailsSent = 0;
            $errors = [];
            
            foreach ($users as $user) {
                try {
                    // Create in-app notification
                    $this->createFeeDeductionNotification($user, $feeDeductionConfig);
                    
                    // Send email notification
                    $this->sendFeeDeductionEmailNotification($user, $feeDeductionConfig);
                    $emailsSent++;
                    
                } catch (\Exception $e) {
                    $errors[] = "Failed to notify user {$user->id}: " . $e->getMessage();
                }
            }

            Log::info('Fee deduction configuration change notifications sent', [
                'config_id' => $feeDeductionConfig->id,
                'fee_paid_by' => $feeDeductionConfig->fee_paid_by,
                'effective_from' => $feeDeductionConfig->effective_from,
                'users_notified' => $users->count(),
                'emails_sent' => $emailsSent
            ]);

            $result = [
                'success' => true,
                'users_notified' => $users->count(),
                'emails_sent' => $emailsSent,
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            Log::error('Failed to send fee deduction configuration change notifications', [
                'config_id' => $feeDeductionConfig->id,
                'error' => $e->getMessage()
            ]);
            
            $result['errors'][] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Create in-app notification for commission config change
     */
    private function createCommissionNotification(User $user, CommissionConfig $commissionConfig): void
    {
        $effectiveDate = $commissionConfig->effective_from 
            ? $commissionConfig->effective_from->format('Y-m-d H:i') 
            : 'immediately';

        $currentFeeConfig = FeeDeductionConfig::getCurrentConfig();
        $feePaidBy = $currentFeeConfig->fee_paid_by;
        
        $message = "Commission rates have been updated. The new rates for '{$commissionConfig->name}' will be effective from {$effectiveDate}.";

        Notification::create([
            'user_id' => $user->id,
            'type' => 'commission_config_change',
            'title' => 'Commission Rates Updated',
            'message' => $message,
            'data' => [
                'config_id' => $commissionConfig->id,
                'config_name' => $commissionConfig->name,
                'effective_from' => $commissionConfig->effective_from?->toISOString(),
                'min_amount' => $commissionConfig->min_amount,
                'max_amount' => $commissionConfig->max_amount,
                'platform_fee_rate' => $commissionConfig->platform_fee_rate,
                'minimum_fee' => $commissionConfig->minimum_fee,
                'current_fee_paid_by' => $feePaidBy,
            ],
            'read_at' => null,
        ]);
    }

    /**
     * Create in-app notification for fee deduction config change
     */
    private function createFeeDeductionNotification(User $user, FeeDeductionConfig $feeDeductionConfig): void
    {
        $effectiveDate = $feeDeductionConfig->effective_from 
            ? $feeDeductionConfig->effective_from->format('Y-m-d H:i') 
            : 'immediately';

        $feePaidByText = match($feeDeductionConfig->fee_paid_by) {
            'buyer' => 'buyers only',
            'seller' => 'sellers only',
            'both' => 'both buyers and sellers (50% each)',
            default => 'unknown',
        };

        $message = "Platform fee structure has been updated. Fees will now be paid by {$feePaidByText} and will be effective from {$effectiveDate}.";

        Notification::create([
            'user_id' => $user->id,
            'type' => 'fee_deduction_config_change',
            'title' => 'Platform Fee Structure Updated',
            'message' => $message,
            'data' => [
                'config_id' => $feeDeductionConfig->id,
                'fee_paid_by' => $feeDeductionConfig->fee_paid_by,
                'effective_from' => $feeDeductionConfig->effective_from?->toISOString(),
            ],
            'read_at' => null,
        ]);
    }

    /**
     * Send email notification for commission config change
     */
    private function sendCommissionEmailNotification(User $user, CommissionConfig $commissionConfig): void
    {
        try {
            Mail::to($user->email)->send(new CommissionConfigChangeMail($commissionConfig, $user));
        } catch (\Exception $e) {
            Log::error('Failed to send commission config change email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Send email notification for fee deduction config change
     */
    private function sendFeeDeductionEmailNotification(User $user, FeeDeductionConfig $feeDeductionConfig): void
    {
        try {
            Mail::to($user->email)->send(new FeeDeductionConfigChangeMail($feeDeductionConfig, $user));
        } catch (\Exception $e) {
            Log::error('Failed to send fee deduction config change email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
} 