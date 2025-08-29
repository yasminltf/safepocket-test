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
        Schema::table('every_pay_payments', function (Blueprint $table) {
            $table->foreignId('transaction_id')->nullable()->after('user_id')->constrained()->onDelete('cascade');
            $table->string('payment_type')->default('wallet_deposit')->after('currency'); // 'wallet_deposit' or 'transaction_payment'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('every_pay_payments', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropColumn(['transaction_id', 'payment_type']);
        });
    }
};
