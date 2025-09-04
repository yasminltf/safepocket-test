<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\NotificationService;

class UserVerification extends Model
{
    use NotificationService;
    protected $fillable = [
        'user_id',
        'phone_verified',
        'address_verified',
        'biometric_verified',
        'phone_number',
        'address',
        'id_type',
        'id_front_path',
        'id_back_path',
        'selfie_path',
        'stage',
        'max_transactions',
        'verification_status', // pending, approved, rejected
        'admin_comment',
        'verification_method', // passport, national_id, driver_license
        'selfie_video_path',
        'shoutout_text',
    ];

    protected $casts = [
        'phone_verified' => 'boolean',
        'address_verified' => 'boolean',
        'biometric_verified' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the user level based on verification status
     *
     * @return string
     */
    public function getUserLevelAttribute()
    {
        // Check if user is a trusted merchant first
        if ($this->user->is_trusted_merchant) {
            return 'trusted_merchant';
        }
        
        // Check if verification is approved
        if ($this->verification_status !== 'approved') {
            return 'starter';
        }
        
        // Check if phone and biometric are verified
        if (!$this->phone_verified || !$this->biometric_verified) {
            return 'starter';
        }
        
        // Check address verification status
        $hasVerifiedAddress = $this->user->verificationAddress && $this->user->verificationAddress->isApproved();
        
        // If address is verified, upgrade to advanced
        if ($hasVerifiedAddress) {
            return 'advanced';
        } else {
            // If address is not verified but phone and biometric are, upgrade to intermediate
            return 'intermediate';
        }
    }
    
    /**
     * Update the user's level based on verification status
     */
    public function updateUserLevel()
    {
        $newLevel = $this->user->calculateUserLevel();
        
        $this->user->update([
            'user_level' => $newLevel
        ]);
        
        // If user meets advanced requirements, check for trusted merchant eligibility
        // if ($newLevel === 'advanced') {
        //     $this->checkTrustedMerchantEligibility();
        // }
    }
    
    /**
     * Check if user is eligible for trusted merchant status
     */
    public function checkTrustedMerchantEligibility()
    {
        $user = $this->user;
        
        // Calculate success rate
        $totalTransactions = $user->total_transactions;
        $successfulTransactions = $user->successful_transactions;
        
        if ($totalTransactions >= 10) { // Minimum 10 transactions
            $successRate = ($successfulTransactions / $totalTransactions) * 100;
            
            // Update success rate
            $user->update([
                'success_rate' => round($successRate, 2)
            ]);
            
            // Check if eligible for trusted merchant (98% success rate)
            if ($successRate >= 98.0 && $this->allVerificationsComplete()) {
                // User is eligible but needs admin approval
                // This will be handled by admin panel
            }
        }
    }
    
    /**
     * Check if all verifications are complete
     */
    public function allVerificationsComplete()
    {
        $hasVerifiedAddress = $this->user->verificationAddress && $this->user->verificationAddress->isApproved();
        
        return $this->phone_verified && 
               $this->biometric_verified && 
               $hasVerifiedAddress && 
               $this->verification_status === 'approved';
    }
    
    /**
     * Check if user has verified bank account
     */
    public function hasVerifiedBankAccount()
    {
        return $this->user->bankAccounts()->where('status', 'verified')->exists();
    }
    
    /**
     * Get verification progress percentage
     */
    public function getVerificationProgressAttribute()
    {
        $totalChecks = 4; // phone, biometric, address, id_verification
        $completedChecks = 0;
        
        if ($this->phone_verified) $completedChecks++;
        if ($this->biometric_verified) $completedChecks++;
        if ($this->address_verified) $completedChecks++;
        if ($this->verification_status === 'approved') $completedChecks++;
        
        return round(($completedChecks / $totalChecks) * 100);
    }
    
    /**
     * Send verification approved notification to user
     */
    public function sendVerificationApprovedNotification()
    {
        $user = $this->user;
        $newLevel = $user->calculateUserLevel();
        
        // Get user-friendly level name
        $levelName = match($newLevel) {
            'starter' => 'Starter',
            'intermediate' => 'Intermediate',
            'advanced' => 'Advanced',
            'trusted_merchant' => 'Trusted Merchant',
            default => 'Starter'
        };
        
        $this->createCustomNotification($user, [
            'type' => 'verification_approved',
            'title' => 'Verification Approved',
            'message' => "Your verification has been approved! Your user level has been upgraded to {$levelName}.",
            'icon' => 'tick-circle',
            'action_buttons' => [
                [
                    'text' => 'View Profile',
                    'action' => 'navigate',
                    'route' => 'profile.index',
                    'style' => 'primary'
                ]
            ],
            'metadata' => [
                'verification_id' => $this->id,
                'new_user_level' => $newLevel,
                'verification_method' => $this->verification_method,
                'approved_at' => now()->toISOString()
            ]
        ]);
    }
    
    /**
     * Send verification rejected notification to user
     */
    public function sendVerificationRejectedNotification($rejectionReason = null)
    {
        $user = $this->user;
        
        $message = "Your verification has been rejected.";
        if ($rejectionReason) {
            $message .= " Reason: " . $rejectionReason;
        }
        $message .= " You can try again by visiting your verification page.";
        
        $this->createCustomNotification($user, [
            'type' => 'verification_rejected',
            'title' => 'Verification Rejected',
            'message' => $message,
            'icon' => 'close-circle',
            'action_buttons' => [
                [
                    'text' => 'Try Again',
                    'action' => 'navigate',
                    'route' => 'profile.verification',
                    'style' => 'primary'
                ]
            ],
            'metadata' => [
                'verification_id' => $this->id,
                'rejection_reason' => $rejectionReason,
                'rejected_at' => now()->toISOString()
            ]
        ]);
    }
} 