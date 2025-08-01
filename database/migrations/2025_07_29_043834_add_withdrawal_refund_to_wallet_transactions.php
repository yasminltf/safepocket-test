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
        Schema::table('wallet_transactions', function (Blueprint $table) {
            // Drop the existing enum and recreate it with the new value
            $table->enum('type', ['deposit', 'withdraw', 'transaction_payment', 'transaction_refund', 'payment_received', 'withdrawal_refund'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            // Revert back to the previous enum values (including payment_received)
            $table->enum('type', ['deposit', 'withdraw', 'transaction_payment', 'transaction_refund', 'payment_received'])->change();
        });
    }
};
