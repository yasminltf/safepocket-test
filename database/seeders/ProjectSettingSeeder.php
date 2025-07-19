<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectSetting;

class ProjectSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if settings already exist
        if (ProjectSetting::count() > 0) {
            $this->command->info('Project settings already exist. Skipping seeder.');
            return;
        }

        $settings = [
            // Company Information
            'company_name' => 'SafePocket',
            'company_email' => 'info@safepocket.eu',
            'company_phone' => '+372 1234 5678',
            'company_website' => 'https://safepocket.eu',
            'company_address' => 'Tallinn, Estonia',
            'company_city' => 'Tallinn',
            'company_state' => 'Harju County',
            'company_zip_code' => '10115',
            'company_country' => 'Estonia',
            'company_registration_number' => '12345678',
            'company_tax_id' => 'EE12345678',
            
            // Contact Information
            'support_email' => 'support@safepocket.eu',
            'support_phone' => '+372 1234 5678',
            'noreply_email' => 'noreply@safepocket.eu',
            
            // Social Media
            'facebook_url' => 'https://facebook.com/safepocket',
            'twitter_url' => 'https://twitter.com/safepocket',
            'instagram_url' => 'https://instagram.com/safepocket',
            'linkedin_url' => 'https://linkedin.com/company/safepocket',
            'youtube_url' => 'https://youtube.com/safepocket',
            
            // Branding
            'primary_color' => '#22D15E',
            'secondary_color' => '#1A1A1A',
            
            // Commission Settings
            'commission_rate_tier1' => 3.00,
            'commission_tier1_max' => 100.00,
            'commission_rate_tier2' => 2.50,
            'commission_tier2_max' => 500.00,
            'commission_rate_tier3' => 2.00,
            'commission_tier3_max' => 1000.00,
            'commission_rate_tier4' => 1.50,
            'minimum_commission' => 2.00,
            
            // Transaction Settings
            'default_confirmation_time_hours' => 48,
            'default_shipping_time_hours' => 72,
            'default_payment_deadline_hours' => 24,
            'minimum_transaction_amount' => 1.00,
            'maximum_transaction_amount' => 10000.00,
            
            // Payment Settings
            'wallet_payments_enabled' => true,
            'bank_transfer_enabled' => true,
            'invoice_payments_enabled' => true,
            'minimum_deposit_amount' => 10.00,
            'maximum_deposit_amount' => 5000.00,
            
            // Email Settings
            'smtp_host' => 'smtp-relay.brevo.com',
            'smtp_port' => 587,
            'smtp_encryption' => 'tls',
            'smtp_username' => '845baa001@smtp-brevo.com',
            'smtp_password' => 'IrqJ3ax1Qzp7ySL0',
            'mail_from_address' => 'noreply@safepocket.eu',
            'mail_from_name' => 'SafePocket',
            
            // Security Settings
            'two_factor_required' => false,
            'pin_required' => false,
            'session_timeout_minutes' => 120,
            'max_login_attempts' => 5,
            'lockout_duration_minutes' => 30,
            
            // Notification Settings
            'email_notifications_enabled' => true,
            'push_notifications_enabled' => true,
            'sms_notifications_enabled' => false,
            
            // Maintenance Settings
            'maintenance_mode' => false,
            'maintenance_message' => 'We are currently performing maintenance. Please check back soon.',
            
            // Legal Settings
            'terms_of_service' => '<h2>Terms of Service</h2><p>Welcome to SafePocket. By using our service, you agree to these terms.</p>',
            'privacy_policy' => '<h2>Privacy Policy</h2><p>We are committed to protecting your privacy and personal information.</p>',
            'refund_policy' => '<h2>Refund Policy</h2><p>We offer refunds within 30 days of purchase under certain conditions.</p>',
            'shipping_policy' => '<h2>Shipping Policy</h2><p>We ship to most countries worldwide with various shipping options.</p>',
            'terms_version' => '1.0',
            'privacy_version' => '1.0',
            
            // Analytics Settings
            'google_analytics_id' => '',
            'facebook_pixel_id' => '',
            'custom_tracking_code' => '',
            
            // API Settings
            'api_rate_limit' => '60,1',
            'api_version' => 'v1',
            'api_enabled' => true,
            
            // Localization Settings
            'default_language' => 'en',
            'currency' => 'EUR',
            'currency_symbol' => '€',
            'timezone' => 'Europe/Tallinn',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i:s',
            'supported_languages' => [
                'en' => 'English',
                'et' => 'Estonian',
                'ru' => 'Russian',
            ],
            
            // Advanced Settings
            'cache_ttl_minutes' => 60,
            'redis_enabled' => false,
            'redis_host' => 'localhost',
            'redis_port' => 6379,
            'max_file_size_mb' => 5,
            'file_storage_driver' => 'local',
            'allowed_file_types' => [
                'jpg' => 'JPEG Image',
                'jpeg' => 'JPEG Image',
                'png' => 'PNG Image',
                'gif' => 'GIF Image',
                'pdf' => 'PDF Document',
            ],
            'firebase_config' => '',
            'firebase_server_key' => '',
            'app_version' => '1.0.0',
        ];

        ProjectSetting::create($settings);

        $this->command->info('Project settings seeded successfully!');
    }
}
