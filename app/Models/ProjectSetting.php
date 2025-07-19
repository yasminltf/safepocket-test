<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ProjectSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        // Company Information
        'company_name',
        'company_email',
        'company_phone',
        'company_website',
        'company_address',
        'company_city',
        'company_state',
        'company_zip_code',
        'company_country',
        'company_registration_number',
        'company_tax_id',
        
        // Company Logo and Branding
        'company_logo_path',
        'company_favicon_path',
        'primary_color',
        'secondary_color',
        
        // Contact Information
        'support_email',
        'support_phone',
        'noreply_email',
        
        // Social Media
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        
        // Commission Settings
        'commission_rate_tier1',
        'commission_rate_tier2',
        'commission_rate_tier3',
        'commission_rate_tier4',
        'minimum_commission',
        'commission_tier1_max',
        'commission_tier2_max',
        'commission_tier3_max',
        
        // Transaction Settings
        'default_confirmation_time_hours',
        'default_shipping_time_hours',
        'default_payment_deadline_hours',
        'minimum_transaction_amount',
        'maximum_transaction_amount',
        
        // Email Settings
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'mail_from_address',
        'mail_from_name',
        
        // Brevo API Settings
        'brevo_api_key',
        'brevo_sender_email',
        'brevo_sender_name',
        
        // Firebase Settings
        'firebase_config',
        'firebase_server_key',
        
        // Payment Settings
        'wallet_payments_enabled',
        'bank_transfer_enabled',
        'invoice_payments_enabled',
        'minimum_deposit_amount',
        'maximum_deposit_amount',
        
        // Security Settings
        'two_factor_required',
        'pin_required',
        'session_timeout_minutes',
        'max_login_attempts',
        'lockout_duration_minutes',
        
        // Notification Settings
        'email_notifications_enabled',
        'push_notifications_enabled',
        'sms_notifications_enabled',
        
        // Maintenance Settings
        'maintenance_mode',
        'maintenance_message',
        'maintenance_start_time',
        'maintenance_end_time',
        
        // Legal Settings
        'terms_of_service',
        'privacy_policy',
        'refund_policy',
        'shipping_policy',
        'terms_version',
        'privacy_version',
        
        // Analytics and Tracking
        'google_analytics_id',
        'facebook_pixel_id',
        'custom_tracking_code',
        
        // API Settings
        'api_rate_limit',
        'api_enabled',
        'api_version',
        
        // Cache and Performance
        'cache_ttl_minutes',
        'redis_enabled',
        'redis_host',
        'redis_port',
        
        // File Upload Settings
        'max_file_size_mb',
        'allowed_file_types',
        'file_storage_driver',
        'aws_s3_bucket',
        'aws_s3_region',
        
        // Language and Localization
        'default_language',
        'supported_languages',
        'timezone',
        'date_format',
        'time_format',
        'currency',
        'currency_symbol',
        
        // Version and Metadata
        'app_version',
        'last_updated_at',
    ];

    protected $casts = [
        // Commission Settings
        'commission_rate_tier1' => 'decimal:2',
        'commission_rate_tier2' => 'decimal:2',
        'commission_rate_tier3' => 'decimal:2',
        'commission_rate_tier4' => 'decimal:2',
        'minimum_commission' => 'decimal:2',
        'commission_tier1_max' => 'decimal:2',
        'commission_tier2_max' => 'decimal:2',
        'commission_tier3_max' => 'decimal:2',
        
        // Transaction Settings
        'minimum_transaction_amount' => 'decimal:2',
        'maximum_transaction_amount' => 'decimal:2',
        
        // Payment Settings
        'minimum_deposit_amount' => 'decimal:2',
        'maximum_deposit_amount' => 'decimal:2',
        
        // Boolean Settings
        'wallet_payments_enabled' => 'boolean',
        'bank_transfer_enabled' => 'boolean',
        'invoice_payments_enabled' => 'boolean',
        'two_factor_required' => 'boolean',
        'pin_required' => 'boolean',
        'email_notifications_enabled' => 'boolean',
        'push_notifications_enabled' => 'boolean',
        'sms_notifications_enabled' => 'boolean',
        'maintenance_mode' => 'boolean',
        'api_enabled' => 'boolean',
        'redis_enabled' => 'boolean',
        
        // Array Settings
        'supported_languages' => 'array',
        'allowed_file_types' => 'array',
        
        // DateTime Settings
        'maintenance_start_time' => 'datetime',
        'maintenance_end_time' => 'datetime',
        'last_updated_at' => 'datetime',
    ];

    /**
     * Get the current project settings (singleton pattern)
     */
    public static function getSettings(): self
    {
        return Cache::remember('project_settings', 3600, function () {
            return self::first() ?? self::createDefaultSettings();
        });
    }

    /**
     * Create default settings if none exist
     */
    public static function createDefaultSettings(): self
    {
        return self::create([
            'company_name' => 'SafePocket',
            'company_email' => 'info@safepocket.com',
            'primary_color' => '#22D15E',
            'secondary_color' => '#1A1A1A',
            'currency' => 'EUR',
            'currency_symbol' => '€',
            'default_language' => 'en',
            'supported_languages' => ['en', 'et', 'ru'],
            'timezone' => 'UTC',
            'app_version' => '1.0.0',
        ]);
    }

    /**
     * Update settings and clear cache
     */
    public function updateSettings(array $data): bool
    {
        $updated = $this->update($data);
        if ($updated) {
            Cache::forget('project_settings');
            $this->update(['last_updated_at' => now()]);
        }
        return $updated;
    }

    /**
     * Get commission rate for a given amount
     */
    public function getCommissionRate(float $amount): float
    {
        if ($amount <= $this->commission_tier1_max) {
            return $this->commission_rate_tier1;
        } elseif ($amount <= $this->commission_tier2_max) {
            return $this->commission_rate_tier2;
        } elseif ($amount <= $this->commission_tier3_max) {
            return $this->commission_rate_tier3;
        } else {
            return $this->commission_rate_tier4;
        }
    }

    /**
     * Calculate commission for a given amount
     */
    public function calculateCommission(float $amount): float
    {
        $rate = $this->getCommissionRate($amount);
        $commission = $amount * ($rate / 100);
        return max($this->minimum_commission, $commission);
    }

    /**
     * Check if maintenance mode is active
     */
    public function isMaintenanceMode(): bool
    {
        if (!$this->maintenance_mode) {
            return false;
        }

        $now = now();
        
        // Check if we're within maintenance window
        if ($this->maintenance_start_time && $this->maintenance_end_time) {
            return $now->between($this->maintenance_start_time, $this->maintenance_end_time);
        }

        return true;
    }

    /**
     * Get supported languages as array
     */
    public function getSupportedLanguagesAttribute($value): array
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? ['en'];
        }
        return $value ?? ['en'];
    }

    /**
     * Get allowed file types as array
     */
    public function getAllowedFileTypesAttribute($value): array
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        }
        return $value ?? ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
    }

    /**
     * Get company logo URL
     */
    public function getCompanyLogoUrlAttribute(): ?string
    {
        if (!$this->company_logo_path) {
            return null;
        }
        return asset('storage/' . $this->company_logo_path);
    }

    /**
     * Get company favicon URL
     */
    public function getCompanyFaviconUrlAttribute(): ?string
    {
        if (!$this->company_favicon_path) {
            return null;
        }
        return asset('storage/' . $this->company_favicon_path);
    }

    /**
     * Get formatted company address
     */
    public function getFormattedCompanyAddressAttribute(): string
    {
        $parts = array_filter([
            $this->company_address,
            $this->company_city,
            $this->company_state,
            $this->company_zip_code,
            $this->company_country
        ]);
        
        return implode(', ', $parts);
    }

    /**
     * Check if a feature is enabled
     */
    public function isFeatureEnabled(string $feature): bool
    {
        return match($feature) {
            'wallet_payments' => $this->wallet_payments_enabled,
            'bank_transfer' => $this->bank_transfer_enabled,
            'invoice_payments' => $this->invoice_payments_enabled,
            'email_notifications' => $this->email_notifications_enabled,
            'push_notifications' => $this->push_notifications_enabled,
            'sms_notifications' => $this->sms_notifications_enabled,
            'two_factor' => $this->two_factor_required,
            'pin' => $this->pin_required,
            'api' => $this->api_enabled,
            default => false,
        };
    }

    /**
     * Get API rate limit as array
     */
    public function getApiRateLimitAttribute($value): array
    {
        if (is_string($value)) {
            $parts = explode(',', $value);
            return [
                'requests' => (int) ($parts[0] ?? 60),
                'minutes' => (int) ($parts[1] ?? 1)
            ];
        }
        return $value ?? ['requests' => 60, 'minutes' => 1];
    }

    /**
     * Set API rate limit from array
     */
    public function setApiRateLimitAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['api_rate_limit'] = implode(',', $value);
        } else {
            $this->attributes['api_rate_limit'] = $value;
        }
    }
}
