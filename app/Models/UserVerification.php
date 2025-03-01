<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVerification extends Model
{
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
        if ($this->phone_verified && $this->biometric_verified && $this->address_verified) {
            return 'advanced';
        } elseif ($this->phone_verified && $this->biometric_verified) {
            return 'intermediate';
        } elseif ($this->phone_verified) {
            return 'starter';
        } else {
            return 'starter';
        }
    }
    
    /**
     * Update the user's level based on verification status
     */
    public function updateUserLevel()
    {
        $this->user->update([
            'user_level' => $this->getUserLevelAttribute()
        ]);
    }
} 