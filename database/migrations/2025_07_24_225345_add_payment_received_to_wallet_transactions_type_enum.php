<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'payment_received' to the enum values
        DB::statement("ALTER TABLE wallet_transactions MODIFY COLUMN type ENUM('deposit', 'withdraw', 'transaction_payment', 'transaction_refund', 'payment_received')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'payment_received' from the enum values
        DB::statement("ALTER TABLE wallet_transactions MODIFY COLUMN type ENUM('deposit', 'withdraw', 'transaction_payment', 'transaction_refund')");
    }
};
