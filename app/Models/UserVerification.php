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
        'files_downloaded',
    ];

    protected $casts = [
        'phone_verified' => 'boolean',
        'address_verified' => 'boolean',
        'biometric_verified' => 'boolean',
        'files_downloaded' => 'boolean',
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
        // Create in-app notification
        $this->createVerificationApprovedNotification($this->user, $this);
        
        // Send email notification
        $newLevel = $this->user->calculateUserLevel();
        \Illuminate\Support\Facades\Mail::to($this->user->email)
            ->send(new \App\Mail\VerificationApprovedMail($this->user, $this, $newLevel));
    }
    
    /**
     * Send verification rejected notification to user
     */
    public function sendVerificationRejectedNotification($rejectionReason = null)
    {
        // Create in-app notification
        $this->createVerificationRejectedNotification($this->user, $this, $rejectionReason);
        
        // Send email notification
        \Illuminate\Support\Facades\Mail::to($this->user->email)
            ->send(new \App\Mail\VerificationRejectedMail($this->user, $this, $rejectionReason));
    }
} 