<?php

use App\Models\User;
use App\Services\ProjectSettingsService;

if (!function_exists('create_notification')) {
    /**
     * Create a notification for a user
     */
    function create_notification(User $user, array $data)
    {
        return app('notification.service')->createCustomNotification($user, $data);
    }
}

if (!function_exists('create_welcome_notification')) {
    /**
     * Create a welcome notification for a user
     */
    function create_welcome_notification(User $user)
    {
        return app('notification.service')->createWelcomeNotification($user);
    }
}

if (!function_exists('create_support_notification')) {
    /**
     * Create a support notification for a user
     */
    function create_support_notification(User $user)
    {
        return app('notification.service')->createSupportNotification($user);
    }
}



if (!function_exists('project_setting')) {
    /**
     * Get a project setting value
     */
    function project_setting(string $key, $default = null)
    {
        return ProjectSettingsService::get($key, $default);
    }
}

if (!function_exists('project_settings')) {
    /**
     * Get all project settings
     */
    function project_settings(): array
    {
        return ProjectSettingsService::getAll();
    }
}

if (!function_exists('company_info')) {
    /**
     * Get company information
     */
    function company_info(): array
    {
        return ProjectSettingsService::getCompanyInfo();
    }
}

if (!function_exists('contact_info')) {
    /**
     * Get contact information
     */
    function contact_info(): array
    {
        return ProjectSettingsService::getContactInfo();
    }
}

if (!function_exists('commission_rates')) {
    /**
     * Get commission rates
     */
    function commission_rates(): array
    {
        return ProjectSettingsService::getCommissionRates();
    }
}

if (!function_exists('is_maintenance_mode')) {
    /**
     * Check if maintenance mode is enabled
     */
    function is_maintenance_mode(): bool
    {
        return ProjectSettingsService::isMaintenanceMode();
    }
}

if (!function_exists('is_payment_method_enabled')) {
    /**
     * Check if a payment method is enabled
     */
    function is_payment_method_enabled(string $method): bool
    {
        return ProjectSettingsService::isPaymentMethodEnabled($method);
    }
}

if (!function_exists('is_notification_enabled')) {
    /**
     * Check if a notification channel is enabled
     */
    function is_notification_enabled(string $channel): bool
    {
        return ProjectSettingsService::isNotificationEnabled($channel);
    }
} 