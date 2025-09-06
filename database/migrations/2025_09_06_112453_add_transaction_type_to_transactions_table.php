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
        Schema::table('transactions', function (Blueprint $table) {
            // Add transaction_type field to distinguish between product and service transactions
            $table->enum('transaction_type', ['product', 'service'])->default('product')->after('type');
            
            // Add service-specific fields
            $table->date('service_start_date')->nullable()->after('payment_deadline');
            $table->date('service_deadline')->nullable()->after('service_start_date');
            $table->text('service_details')->nullable()->after('service_deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['transaction_type', 'service_start_date', 'service_deadline', 'service_details']);
        });
    }
};
