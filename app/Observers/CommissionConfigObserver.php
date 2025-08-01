<?php

namespace App\Observers;

use App\Models\CommissionConfig;
use App\Models\FeeDeductionConfig;
use App\Models\User;
use App\Models\Notification;
use App\Mail\CommissionConfigChangeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CommissionConfigObserver
{
    /**
     * Handle the CommissionConfig "updated" event.
     */
    public function updated(CommissionConfig $commissionConfig): void
    {
        // Check if the effective_from field was changed
        if ($commissionConfig->wasChanged('effective_from')) {
            $this->notifyUsersAboutCommissionChange($commissionConfig);
        }
    }

    /**
     * Handle the CommissionConfig "created" event.
     */
    public function created(CommissionConfig $commissionConfig): void
    {
        // Only notify if effective_from is set (not immediate)
        if ($commissionConfig->effective_from) {
            $this->notifyUsersAboutCommissionChange($commissionConfig);
        }
    }

    /**
     * Handle the CommissionConfig "deleted" event.
     */
    public function deleted(CommissionConfig $commissionConfig): void
    {
        //
    }

    /**
     * Handle the CommissionConfig "restored" event.
     */
    public function restored(CommissionConfig $commissionConfig): void
    {
        //
    }

    /**
     * Handle the CommissionConfig "force deleted" event.
     */
    public function forceDeleted(CommissionConfig $commissionConfig): void
    {
        //
    }

    /**
     * Send notifications to all users about commission configuration changes
     */
    private function notifyUsersAboutCommissionChange(CommissionConfig $commissionConfig): void
    {
        try {
            $users = User::where('email_verified_at', '!=', null)->get();
            
            foreach ($users as $user) {
                // Create in-app notification
                $this->createNotification($user, $commissionConfig);
                
                // Send email notification
                $this->sendEmailNotification($user, $commissionConfig);
            }

            Log::info('Commission configuration change notifications sent', [
                'config_id' => $commissionConfig->id,
                'config_name' => $commissionConfig->name,
                'effective_from' => $commissionConfig->effective_from,
                'users_notified' => $users->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send commission configuration change notifications', [
                'config_id' => $commissionConfig->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create in-app notification for user
     */
    private function createNotification(User $user, CommissionConfig $commissionConfig): void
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
     * Send email notification to user
     */
    private function sendEmailNotification(User $user, CommissionConfig $commissionConfig): void
    {
        try {
            Mail::to($user->email)->send(new CommissionConfigChangeMail($commissionConfig, $user));
        } catch (\Exception $e) {
            Log::error('Failed to send commission config change email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }
    }
}
