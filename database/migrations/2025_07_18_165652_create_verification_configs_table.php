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
        Schema::create('verification_configs', function (Blueprint $table) {
            $table->id();
            $table->string('level'); // basic, intermediate, advanced, trusted_merchant
            $table->string('name'); // Display name
            $table->text('description')->nullable();
            $table->decimal('max_transaction_amount', 10, 2); // Maximum transaction amount in EUR
            $table->integer('max_open_transactions'); // Maximum number of open transactions
            $table->boolean('can_create_transactions')->default(true);
            $table->boolean('can_join_transactions')->default(true);
            $table->boolean('can_withdraw_funds')->default(false);
            $table->boolean('requires_biometric')->default(false);
            $table->boolean('requires_bank_account')->default(false);
            $table->boolean('requires_address_verification')->default(false);
            $table->boolean('requires_id_verification')->default(false);
            $table->decimal('commission_rate', 5, 4)->default(0.025); // Commission rate (2.5% default)
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->unique('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_configs');
    }
};
