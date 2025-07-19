<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use App\Services\ProjectSettingsService;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        try {
            $emailSettings = ProjectSettingsService::getEmailSettings();
            
            // Only configure if we have SMTP settings
            if (!empty($emailSettings['smtp_host'])) {
                // Configure SMTP settings
                Config::set('mail.mailers.smtp.host', $emailSettings['smtp_host']);
                Config::set('mail.mailers.smtp.port', $emailSettings['smtp_port'] ?? 587);
                Config::set('mail.mailers.smtp.encryption', $emailSettings['smtp_encryption'] ?? 'tls');
                Config::set('mail.mailers.smtp.username', $emailSettings['smtp_username']);
                Config::set('mail.mailers.smtp.password', $emailSettings['smtp_password']);
                
                // Set default mailer to SMTP
                Config::set('mail.default', 'smtp');
                
                // Configure global from address
                if (!empty($emailSettings['from_address'])) {
                    Config::set('mail.from.address', $emailSettings['from_address']);
                    Config::set('mail.from.name', $emailSettings['from_name'] ?? 'SafePocket');
                }
            }
        } catch (\Exception $e) {
            // Log error but don't break the application
            \Log::warning('Failed to configure mail settings from project settings: ' . $e->getMessage());
        }
    }
}
