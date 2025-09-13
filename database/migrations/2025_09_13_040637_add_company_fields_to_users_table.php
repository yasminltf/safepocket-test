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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['personal', 'company'])->default('personal')->after('user_level');
            
            // Company Information
            $table->string('company_name')->nullable()->after('user_type');
            $table->string('registration_number')->nullable()->after('company_name');
            $table->string('vat_number')->nullable()->after('registration_number');
            $table->text('legal_address')->nullable()->after('vat_number');
            $table->text('operational_address')->nullable()->after('legal_address');
            $table->string('country_of_incorporation')->nullable()->after('operational_address');
            
            // Contact Information
            $table->string('official_email')->nullable()->after('country_of_incorporation');
            $table->string('contact_phone')->nullable()->after('official_email');
            $table->string('website_url')->nullable()->after('contact_phone');
            $table->string('company_logo')->nullable()->after('website_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_type',
                'company_name',
                'registration_number',
                'vat_number',
                'legal_address',
                'operational_address',
                'country_of_incorporation',
                'official_email',
                'contact_phone',
                'website_url',
                'company_logo'
            ]);
        });
    }
};
