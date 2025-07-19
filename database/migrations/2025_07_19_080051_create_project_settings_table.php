<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_settings', function (Blueprint $table) {
            $table->id();
            
            // Company Information
            $table->string('company_name')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_website')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_city')->nullable();
            $table->string('company_state')->nullable();
            $table->string('company_zip_code')->nullable();
            $table->string('company_country')->nullable();
            $table->string('company_registration_number')->nullable();
            $table->string('company_tax_id')->nullable();
            
            // Company Logo and Branding
            $table->string('company_logo_path')->nullable();
            $table->string('company_favicon_path')->nullable();
            $table->string('primary_color')->default('#22D15E');
            $table->string('secondary_color')->default('#1A1A1A');
            
            // Contact Information
            $table->string('support_email')->nullable();
            $table->string('support_phone')->nullable();
            $table->string('noreply_email')->nullable();
            
            // Social Media
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            
            // Commission Settings
            $table->decimal('commission_rate_tier1', 5, 2)->default(3.00); // 0-100 EUR
            $table->decimal('commission_rate_tier2', 5, 2)->default(2.50); // 100-500 EUR
            $table->decimal('commission_rate_tier3', 5, 2)->default(2.00); // 500-1000 EUR
            $table->decimal('commission_rate_tier4', 5, 2)->default(1.50); // 1000+ EUR
            $table->decimal('minimum_commission', 8, 2)->default(2.00);
            $table->decimal('commission_tier1_max', 8, 2)->default(100.00);
            $table->decimal('commission_tier2_max', 8, 2)->default(500.00);
            $table->decimal('commission_tier3_max', 8, 2)->default(1000.00);
            
            // Transaction Settings
            $table->integer('default_confirmation_time_hours')->default(48);
            $table->integer('default_shipping_time_hours')->default(72);
            $table->integer('default_payment_deadline_hours')->default(24);
            $table->decimal('minimum_transaction_amount', 8, 2)->default(1.00);
            $table->decimal('maximum_transaction_amount', 10, 2)->default(10000.00);
            
            // Email Settings
            $table->string('smtp_host')->nullable();
            $table->integer('smtp_port')->nullable();
            $table->string('smtp_username')->nullable();
            $table->string('smtp_password')->nullable();
            $table->string('smtp_encryption')->default('tls');
            $table->string('mail_from_address')->nullable();
            $table->string('mail_from_name')->nullable();
            
            // Brevo API Settings
            $table->string('brevo_api_key')->nullable();
            $table->string('brevo_sender_email')->nullable();
            $table->string('brevo_sender_name')->nullable();
            
            // Firebase Settings
            $table->text('firebase_config')->nullable();
            $table->string('firebase_server_key')->nullable();
            
            // Payment Settings
            $table->boolean('wallet_payments_enabled')->default(true);
            $table->boolean('bank_transfer_enabled')->default(true);
            $table->boolean('invoice_payments_enabled')->default(true);
            $table->decimal('minimum_deposit_amount', 8, 2)->default(10.00);
            $table->decimal('maximum_deposit_amount', 10, 2)->default(5000.00);
            
            // Security Settings
            $table->boolean('two_factor_required')->default(false);
            $table->boolean('pin_required')->default(false);
            $table->integer('session_timeout_minutes')->default(120);
            $table->integer('max_login_attempts')->default(5);
            $table->integer('lockout_duration_minutes')->default(30);
            
            // Notification Settings
            $table->boolean('email_notifications_enabled')->default(true);
            $table->boolean('push_notifications_enabled')->default(true);
            $table->boolean('sms_notifications_enabled')->default(false);
            
            // Maintenance Settings
            $table->boolean('maintenance_mode')->default(false);
            $table->text('maintenance_message')->nullable();
            $table->timestamp('maintenance_start_time')->nullable();
            $table->timestamp('maintenance_end_time')->nullable();
            
            // Legal Settings
            $table->text('terms_of_service')->nullable();
            $table->text('privacy_policy')->nullable();
            $table->text('refund_policy')->nullable();
            $table->text('shipping_policy')->nullable();
            $table->string('terms_version')->nullable();
            $table->string('privacy_version')->nullable();
            
            // Analytics and Tracking
            $table->string('google_analytics_id')->nullable();
            $table->string('facebook_pixel_id')->nullable();
            $table->text('custom_tracking_code')->nullable();
            
            // API Settings
            $table->string('api_rate_limit')->default('60,1'); // requests per minute
            $table->boolean('api_enabled')->default(true);
            $table->string('api_version')->default('v1');
            
            // Cache and Performance
            $table->integer('cache_ttl_minutes')->default(60);
            $table->boolean('redis_enabled')->default(false);
            $table->string('redis_host')->nullable();
            $table->integer('redis_port')->nullable();
            
            // File Upload Settings
            $table->integer('max_file_size_mb')->default(5);
            $table->text('allowed_file_types')->nullable();
            $table->string('file_storage_driver')->default('local');
            $table->string('aws_s3_bucket')->nullable();
            $table->string('aws_s3_region')->nullable();
            
            // Language and Localization
            $table->string('default_language')->default('en');
            $table->text('supported_languages')->nullable();
            $table->string('timezone')->default('UTC');
            $table->string('date_format')->default('Y-m-d');
            $table->string('time_format')->default('H:i:s');
            $table->string('currency')->default('EUR');
            $table->string('currency_symbol')->default('€');
            
            // Version and Metadata
            $table->string('app_version')->nullable();
            $table->timestamp('last_updated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_settings');
    }
};
