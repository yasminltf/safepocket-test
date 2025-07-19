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
        Schema::create('company_bank_accounts', function (Blueprint $table) {
            $table->id();
            
            // Bank Account Information
            $table->string('account_name');
            $table->string('account_number');
            $table->string('bank_name');
            $table->string('bank_code')->nullable(); // SWIFT/BIC code
            $table->string('iban')->nullable();
            $table->string('routing_number')->nullable(); // For US banks
            $table->string('currency')->default('EUR');
            
            // Account Details
            $table->string('account_type')->default('checking'); // checking, savings, business
            $table->string('account_holder_name');
            $table->string('account_holder_address')->nullable();
            $table->string('account_holder_city')->nullable();
            $table->string('account_holder_country')->nullable();
            
            // Bank Contact Information
            $table->string('bank_address')->nullable();
            $table->string('bank_city')->nullable();
            $table->string('bank_country')->nullable();
            $table->string('bank_phone')->nullable();
            $table->string('bank_website')->nullable();
            
            // Account Status and Settings
            $table->boolean('is_active')->default(true);
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_for_deposits')->default(true);
            $table->boolean('is_for_withdrawals')->default(true);
            $table->boolean('is_for_refunds')->default(true);
            
            // Limits and Restrictions
            $table->decimal('minimum_transfer_amount', 10, 2)->nullable();
            $table->decimal('maximum_transfer_amount', 12, 2)->nullable();
            $table->decimal('daily_transfer_limit', 12, 2)->nullable();
            $table->decimal('monthly_transfer_limit', 12, 2)->nullable();
            
            // Processing Times
            $table->integer('processing_time_hours')->default(24);
            $table->string('processing_days')->default('1,2,3,4,5'); // Monday to Friday
            
            // Fees
            $table->decimal('transfer_fee_fixed', 8, 2)->default(0.00);
            $table->decimal('transfer_fee_percentage', 5, 2)->default(0.00);
            $table->decimal('monthly_maintenance_fee', 8, 2)->default(0.00);
            
            // Additional Information
            $table->text('notes')->nullable();
            $table->text('special_instructions')->nullable();
            $table->json('metadata')->nullable(); // For additional bank-specific data
            
            // Audit Fields
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['is_active', 'is_primary']);
            $table->index(['currency', 'is_active']);
            $table->index(['is_for_deposits', 'is_active']);
            $table->index(['is_for_withdrawals', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_bank_accounts');
    }
};
