<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationConfig extends Model
{
    protected $fillable = [
        'level',
        'name',
        'description',
        'max_transaction_amount',
        'max_open_transactions',
        'can_create_transactions',
        'can_join_transactions',
        'can_withdraw_funds',
        'requires_biometric',
        'requires_bank_account',
        'requires_address_verification',
        'requires_id_verification',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'max_transaction_amount' => 'decimal:2',
        'can_create_transactions' => 'boolean',
        'can_join_transactions' => 'boolean',
        'can_withdraw_funds' => 'boolean',
        'requires_biometric' => 'boolean',
        'requires_bank_account' => 'boolean',
        'requires_address_verification' => 'boolean',
        'requires_id_verification' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the verification requirements for this level
     */
    public function getRequirementsAttribute()
    {
        $requirements = [];
        
        if ($this->requires_biometric) {
            $requirements[] = 'biometric_verification';
        }
        
        if ($this->requires_bank_account) {
            $requirements[] = 'bank_account_verification';
        }
        
        if ($this->requires_address_verification) {
            $requirements[] = 'address_verification';
        }
        
        if ($this->requires_id_verification) {
            $requirements[] = 'id_verification';
        }
        
        return $requirements;
    }

    /**
     * Check if a user meets the requirements for this level
     */
    public function userMeetsRequirements(User $user)
    {
        $verification = $user->verification;
        
        if (!$verification) {
            return false;
        }
        
        foreach ($this->requirements as $requirement) {
            switch ($requirement) {
                case 'biometric_verification':
                    if (!$verification->biometric_verified) {
                        return false;
                    }
                    break;
                    
                case 'bank_account_verification':
                    if (!$user->bankAccounts()->where('status', 'verified')->exists()) {
                        return false;
                    }
                    break;
                    
                case 'address_verification':
                    if (!$verification->address_verified) {
                        return false;
                    }
                    break;
                    
                case 'id_verification':
                    if ($verification->verification_status !== 'approved') {
                        return false;
                    }
                    break;
            }
        }
        
        return true;
    }

    /**
     * Get the next level for a user
     */
    public static function getNextLevel($currentLevel)
    {
        $levels = [
            'basic' => 'intermediate',
            'intermediate' => 'advanced',
            'advanced' => 'trusted_merchant',
        ];
        
        return $levels[$currentLevel] ?? null;
    }

    /**
     * Get all active configs ordered by sort order
     */
    public static function getActiveConfigs()
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get config by level
     */
    public static function getByLevel($level)
    {
        return static::where('level', $level)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get all abilities for this config
     */
    public function abilities()
    {
        return $this->hasMany(VerificationConfigAbility::class)
            ->orderBy('sort_order');
    }

    /**
     * Get abilities for a specific language
     */
    public function abilitiesForLanguage($languageKey = null)
    {
        if (!$languageKey) {
            $languageKey = app()->getLocale();
        }

        return $this->abilities()
            ->whereHas('language', function ($query) use ($languageKey) {
                $query->where('key', $languageKey)->where('active', true);
            });
    }

    /**
     * Get the localized abilities for the config
     */
    public function getLocalizedAbilities($languageKey = null)
    {
        return $this->abilitiesForLanguage($languageKey)
            ->pluck('ability')
            ->toArray();
    }
}
