<?php

namespace App\Services;

use App\Models\ProjectSetting;
use Illuminate\Support\Facades\Cache;

class ProjectSettingsService
{
    private const CACHE_KEY = 'project_settings';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get all project settings
     */
    public static function getAll(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $settings = ProjectSetting::first();
            return $settings ? $settings->toArray() : [];
        });
    }

    /**
     * Get a specific setting by key
     */
    public static function get(string $key, $default = null)
    {
        $settings = self::getAll();
        return $settings[$key] ?? $default;
    }

    /**
     * Get company information
     */
    public static function getCompanyInfo(): array
    {
        return [
            'name' => self::get('company_name', 'SafePocket'),
            'email' => self::get('company_email'),
            'phone' => self::get('company_phone'),
            'website' => self::get('company_website'),
            'address' => self::get('company_address'),
            'city' => self::get('company_city'),
            'state' => self::get('company_state'),
            'zip_code' => self::get('company_zip_code'),
            'country' => self::get('company_country'),
            'registration_number' => self::get('company_registration_number'),
            'tax_id' => self::get('company_tax_id'),
        ];
    }

    /**
     * Get contact information
     */
    public static function getContactInfo(): array
    {
        return [
            'support_email' => self::get('support_email'),
            'support_phone' => self::get('support_phone'),
            'noreply_email' => self::get('noreply_email'),
        ];
    }

    /**
     * Get social media links
     */
    public static function getSocialMedia(): array
    {
        return [
            'facebook' => self::get('facebook_url'),
            'twitter' => self::get('twitter_url'),
            'instagram' => self::get('instagram_url'),
            'linkedin' => self::get('linkedin_url'),
            'youtube' => self::get('youtube_url'),
        ];
    }

    /**
     * Get branding information
     */
    public static function getBranding(): array
    {
        return [
            'primary_color' => self::get('primary_color', '#22D15E'),
            'secondary_color' => self::get('secondary_color', '#1A1A1A'),
            'logo_path' => self::get('company_logo_path'),
            'favicon_path' => self::get('company_favicon_path'),
        ];
    }

    /**
     * Get commission rates
     */
    public static function getCommissionRates(): array
    {
        return [
            'tier1_rate' => self::get('commission_rate_tier1', 3.00),
            'tier1_max' => self::get('commission_tier1_max', 100.00),
            'tier2_rate' => self::get('commission_rate_tier2', 2.50),
            'tier2_max' => self::get('commission_tier2_max', 500.00),
            'tier3_rate' => self::get('commission_rate_tier3', 2.00),
            'tier3_max' => self::get('commission_tier3_max', 1000.00),
            'tier4_rate' => self::get('commission_rate_tier4', 1.50),
            'minimum_commission' => self::get('minimum_commission', 2.00),
        ];
    }

    /**
     * Get transaction settings
     */
    public static function getTransactionSettings(): array
    {
        return [
            'confirmation_time_hours' => self::get('default_confirmation_time_hours', 48),
            'shipping_time_hours' => self::get('default_shipping_time_hours', 72),
            'payment_deadline_hours' => self::get('default_payment_deadline_hours', 24),
            'minimum_amount' => self::get('minimum_transaction_amount', 1.00),
            'maximum_amount' => self::get('maximum_transaction_amount', 10000.00),
        ];
    }

    /**
     * Get payment settings
     */
    public static function getPaymentSettings(): array
    {
        return [
            'wallet_enabled' => self::get('wallet_payments_enabled', true),
            'bank_transfer_enabled' => self::get('bank_transfer_enabled', true),
            'invoice_enabled' => self::get('invoice_payments_enabled', true),
            'minimum_deposit' => self::get('minimum_deposit_amount', 10.00),
            'maximum_deposit' => self::get('maximum_deposit_amount', 5000.00),
        ];
    }

    /**
     * Get email settings
     */
    public static function getEmailSettings(): array
    {
        return [
            'smtp_host' => self::get('smtp_host'),
            'smtp_port' => self::get('smtp_port', 587),
            'smtp_username' => self::get('smtp_username'),
            'smtp_password' => self::get('smtp_password'),
            'smtp_encryption' => self::get('smtp_encryption', 'tls'),
            'from_address' => self::get('mail_from_address'),
            'from_name' => self::get('mail_from_name'),
            'brevo_api_key' => self::get('brevo_api_key'),
            'brevo_sender_email' => self::get('brevo_sender_email'),
            'brevo_sender_name' => self::get('brevo_sender_name'),
        ];
    }

    /**
     * Get security settings
     */
    public static function getSecuritySettings(): array
    {
        return [
            'two_factor_required' => self::get('two_factor_required', false),
            'pin_required' => self::get('pin_required', false),
            'session_timeout_minutes' => self::get('session_timeout_minutes', 120),
            'max_login_attempts' => self::get('max_login_attempts', 5),
            'lockout_duration_minutes' => self::get('lockout_duration_minutes', 30),
        ];
    }

    /**
     * Get notification settings
     */
    public static function getNotificationSettings(): array
    {
        return [
            'email_enabled' => self::get('email_notifications_enabled', true),
            'push_enabled' => self::get('push_notifications_enabled', true),
            'sms_enabled' => self::get('sms_notifications_enabled', false),
        ];
    }

    /**
     * Get maintenance settings
     */
    public static function getMaintenanceSettings(): array
    {
        return [
            'maintenance_mode' => self::get('maintenance_mode', false),
            'maintenance_message' => self::get('maintenance_message'),
            'maintenance_start_time' => self::get('maintenance_start_time'),
            'maintenance_end_time' => self::get('maintenance_end_time'),
        ];
    }

    /**
     * Get legal documents
     */
    public static function getLegalDocuments(): array
    {
        return [
            'terms_of_service' => self::get('terms_of_service'),
            'privacy_policy' => self::get('privacy_policy'),
            'refund_policy' => self::get('refund_policy'),
            'shipping_policy' => self::get('shipping_policy'),
            'terms_version' => self::get('terms_version'),
            'privacy_version' => self::get('privacy_version'),
        ];
    }

    /**
     * Get localization settings
     */
    public static function getLocalizationSettings(): array
    {
        return [
            'default_language' => self::get('default_language', 'en'),
            'currency' => self::get('currency', 'EUR'),
            'currency_symbol' => self::get('currency_symbol', '€'),
            'timezone' => self::get('timezone', 'UTC'),
            'date_format' => self::get('date_format', 'Y-m-d'),
            'time_format' => self::get('time_format', 'H:i:s'),
            'supported_languages' => self::get('supported_languages', []),
        ];
    }

    /**
     * Check if maintenance mode is enabled
     */
    public static function isMaintenanceMode(): bool
    {
        return self::get('maintenance_mode', false);
    }

    /**
     * Check if a payment method is enabled
     */
    public static function isPaymentMethodEnabled(string $method): bool
    {
        $settings = self::getPaymentSettings();
        
        return match ($method) {
            'wallet' => $settings['wallet_enabled'],
            'bank_transfer' => $settings['bank_transfer_enabled'],
            'invoice' => $settings['invoice_enabled'],
            default => false,
        };
    }

    /**
     * Check if a notification channel is enabled
     */
    public static function isNotificationEnabled(string $channel): bool
    {
        $settings = self::getNotificationSettings();
        
        return match ($channel) {
            'email' => $settings['email_enabled'],
            'push' => $settings['push_enabled'],
            'sms' => $settings['sms_enabled'],
            default => false,
        };
    }

    /**
     * Clear the settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Update a setting and clear cache
     */
    public static function updateSetting(string $key, $value): bool
    {
        $settings = ProjectSetting::first();
        if (!$settings) {
            return false;
        }

        $settings->update([$key => $value]);
        self::clearCache();
        
        return true;
    }

    /**
     * Update multiple settings at once
     */
    public static function updateSettings(array $data): bool
    {
        $settings = ProjectSetting::first();
        if (!$settings) {
            return false;
        }

        $settings->update($data);
        self::clearCache();
        
        return true;
    }
} 