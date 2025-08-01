<?php

namespace App\Observers;

use App\Models\FeeDeductionConfig;
use App\Models\User;
use App\Models\Notification;
use App\Mail\FeeDeductionConfigChangeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class FeeDeductionConfigObserver
{
    /**
     * Handle the FeeDeductionConfig "updated" event.
     */
    public function updated(FeeDeductionConfig $feeDeductionConfig): void
    {
        // Check if the effective_from field was changed
        if ($feeDeductionConfig->wasChanged('effective_from')) {
            $this->notifyUsersAboutFeeDeductionChange($feeDeductionConfig);
        }
    }

    /**
     * Handle the FeeDeductionConfig "created" event.
     */
    public function created(FeeDeductionConfig $feeDeductionConfig): void
    {
        // Only notify if effective_from is set (not immediate)
        if ($feeDeductionConfig->effective_from) {
            $this->notifyUsersAboutFeeDeductionChange($feeDeductionConfig);
        }
    }

    /**
     * Handle the FeeDeductionConfig "deleted" event.
     */
    public function deleted(FeeDeductionConfig $feeDeductionConfig): void
    {
        //
    }

    /**
     * Handle the FeeDeductionConfig "restored" event.
     */
    public function restored(FeeDeductionConfig $feeDeductionConfig): void
    {
        //
    }

    /**
     * Handle the FeeDeductionConfig "force deleted" event.
     */
    public function forceDeleted(FeeDeductionConfig $feeDeductionConfig): void
    {
        //
    }

    /**
     * Send notifications to all users about fee deduction configuration changes
     */
    private function notifyUsersAboutFeeDeductionChange(FeeDeductionConfig $feeDeductionConfig): void
    {
        try {
            $users = User::where('email_verified_at', '!=', null)->get();
            
            foreach ($users as $user) {
                // Create in-app notification
                $this->createNotification($user, $feeDeductionConfig);
                
                // Send email notification
                $this->sendEmailNotification($user, $feeDeductionConfig);
            }

            Log::info('Fee deduction configuration change notifications sent', [
                'config_id' => $feeDeductionConfig->id,
                'fee_paid_by' => $feeDeductionConfig->fee_paid_by,
                'effective_from' => $feeDeductionConfig->effective_from,
                'users_notified' => (int) $users->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send fee deduction configuration change notifications', [
                'config_id' => $feeDeductionConfig->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create in-app notification for user
     */
    private function createNotification(User $user, FeeDeductionConfig $feeDeductionConfig): void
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
     * Send email notification to user
     */
    private function sendEmailNotification(User $user, FeeDeductionConfig $feeDeductionConfig): void
    {
        try {
            Mail::to($user->email)->send(new FeeDeductionConfigChangeMail($feeDeductionConfig, $user));
        } catch (\Exception $e) {
            Log::error('Failed to send fee deduction config change email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }
    }
}
