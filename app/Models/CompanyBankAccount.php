<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyBankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        // Bank Account Information
        'account_name',
        'account_number',
        'bank_name',
        'bank_code',
        'iban',
        'routing_number',
        'currency',
        
        // Account Details
        'account_type',
        'account_holder_name',
        'account_holder_address',
        'account_holder_city',
        'account_holder_country',
        
        // Bank Contact Information
        'bank_address',
        'bank_city',
        'bank_country',
        'bank_phone',
        'bank_website',
        
        // Account Status and Settings
        'is_active',
        'is_primary',
        'is_for_deposits',
        'is_for_withdrawals',
        'is_for_refunds',
        
        // Limits and Restrictions
        'minimum_transfer_amount',
        'maximum_transfer_amount',
        'daily_transfer_limit',
        'monthly_transfer_limit',
        
        // Processing Times
        'processing_time_hours',
        'processing_days',
        
        // Fees
        'transfer_fee_fixed',
        'transfer_fee_percentage',
        'monthly_maintenance_fee',
        
        // Additional Information
        'notes',
        'special_instructions',
        'metadata',
        
        // Audit Fields
        'created_by',
        'updated_by',
        'last_used_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_primary' => 'boolean',
        'is_for_deposits' => 'boolean',
        'is_for_withdrawals' => 'boolean',
        'is_for_refunds' => 'boolean',
        'minimum_transfer_amount' => 'decimal:2',
        'maximum_transfer_amount' => 'decimal:2',
        'daily_transfer_limit' => 'decimal:2',
        'monthly_transfer_limit' => 'decimal:2',
        'transfer_fee_fixed' => 'decimal:2',
        'transfer_fee_percentage' => 'decimal:2',
        'monthly_maintenance_fee' => 'decimal:2',
        'metadata' => 'array',
        'last_used_at' => 'datetime',
    ];

    /**
     * Get the primary bank account
     */
    public static function getPrimary(): ?self
    {
        return self::where('is_primary', true)
                   ->where('is_active', true)
                   ->first();
    }

    /**
     * Get active bank accounts for deposits
     */
    public static function getActiveForDeposits(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('is_active', true)
                   ->where('is_for_deposits', true)
                   ->orderBy('is_primary', 'desc')
                   ->orderBy('account_name')
                   ->get();
    }

    /**
     * Get active bank accounts for withdrawals
     */
    public static function getActiveForWithdrawals(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('is_active', true)
                   ->where('is_for_withdrawals', true)
                   ->orderBy('is_primary', 'desc')
                   ->orderBy('account_name')
                   ->get();
    }

    /**
     * Get active bank accounts for refunds
     */
    public static function getActiveForRefunds(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('is_active', true)
                   ->where('is_for_refunds', true)
                   ->orderBy('is_primary', 'desc')
                   ->orderBy('account_name')
                   ->get();
    }

    /**
     * Get bank accounts by currency
     */
    public static function getByCurrency(string $currency): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('currency', $currency)
                   ->where('is_active', true)
                   ->orderBy('is_primary', 'desc')
                   ->orderBy('account_name')
                   ->get();
    }

    /**
     * Set this account as primary (and unset others)
     */
    public function setAsPrimary(): bool
    {
        // Unset other primary accounts
        self::where('is_primary', true)->update(['is_primary' => false]);
        
        // Set this account as primary
        return $this->update(['is_primary' => true]);
    }

    /**
     * Calculate transfer fee for a given amount
     */
    public function calculateTransferFee(float $amount): float
    {
        $fixedFee = $this->transfer_fee_fixed ?? 0;
        $percentageFee = ($amount * ($this->transfer_fee_percentage ?? 0)) / 100;
        
        return $fixedFee + $percentageFee;
    }

    /**
     * Check if amount is within transfer limits
     */
    public function isAmountWithinLimits(float $amount): bool
    {
        // Check minimum transfer amount
        if ($this->minimum_transfer_amount && $amount < $this->minimum_transfer_amount) {
            return false;
        }
        
        // Check maximum transfer amount
        if ($this->maximum_transfer_amount && $amount > $this->maximum_transfer_amount) {
            return false;
        }
        
        return true;
    }

    /**
     * Get processing days as array
     */
    public function getProcessingDaysAttribute($value): array
    {
        if (is_string($value)) {
            return array_map('intval', explode(',', $value));
        }
        return $value ?? [1, 2, 3, 4, 5]; // Monday to Friday
    }

    /**
     * Set processing days from array
     */
    public function setProcessingDaysAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['processing_days'] = implode(',', $value);
        } else {
            $this->attributes['processing_days'] = $value;
        }
    }

    /**
     * Check if processing is available today
     */
    public function isProcessingAvailableToday(): bool
    {
        $today = now()->dayOfWeek; // 0 = Sunday, 1 = Monday, etc.
        return in_array($today, $this->processing_days);
    }

    /**
     * Get formatted account number (masked for security)
     */
    public function getMaskedAccountNumberAttribute(): string
    {
        $number = $this->account_number;
        if (strlen($number) <= 4) {
            return $number;
        }
        
        return substr($number, 0, 4) . str_repeat('*', strlen($number) - 8) . substr($number, -4);
    }

    /**
     * Get formatted IBAN (masked for security)
     */
    public function getMaskedIbanAttribute(): string
    {
        if (!$this->iban) {
            return '';
        }
        
        $iban = $this->iban;
        if (strlen($iban) <= 8) {
            return $iban;
        }
        
        return substr($iban, 0, 4) . str_repeat('*', strlen($iban) - 8) . substr($iban, -4);
    }

    /**
     * Get formatted bank address
     */
    public function getFormattedBankAddressAttribute(): string
    {
        $parts = array_filter([
            $this->bank_address,
            $this->bank_city,
            $this->bank_country
        ]);
        
        return implode(', ', $parts);
    }

    /**
     * Get formatted account holder address
     */
    public function getFormattedAccountHolderAddressAttribute(): string
    {
        $parts = array_filter([
            $this->account_holder_address,
            $this->account_holder_city,
            $this->account_holder_country
        ]);
        
        return implode(', ', $parts);
    }

    /**
     * Get account type display name
     */
    public function getAccountTypeDisplayAttribute(): string
    {
        return match($this->account_type) {
            'checking' => 'Checking Account',
            'savings' => 'Savings Account',
            'business' => 'Business Account',
            'investment' => 'Investment Account',
            default => ucfirst($this->account_type),
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColorAttribute(): string
    {
        if (!$this->is_active) {
            return 'danger';
        }
        
        if ($this->is_primary) {
            return 'success';
        }
        
        return 'info';
    }

    /**
     * Get status display text
     */
    public function getStatusDisplayAttribute(): string
    {
        if (!$this->is_active) {
            return 'Inactive';
        }
        
        if ($this->is_primary) {
            return 'Primary';
        }
        
        return 'Active';
    }

    /**
     * Scope for active accounts
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for primary accounts
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Scope for accounts by purpose
     */
    public function scopeForPurpose($query, string $purpose)
    {
        return match($purpose) {
            'deposits' => $query->where('is_for_deposits', true),
            'withdrawals' => $query->where('is_for_withdrawals', true),
            'refunds' => $query->where('is_for_refunds', true),
            default => $query,
        };
    }

    /**
     * Update last used timestamp
     */
    public function markAsUsed(): bool
    {
        return $this->update(['last_used_at' => now()]);
    }
}
