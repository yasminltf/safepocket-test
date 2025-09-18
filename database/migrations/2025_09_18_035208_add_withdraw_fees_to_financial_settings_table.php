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
        Schema::table('financial_settings', function (Blueprint $table) {
            $table->decimal('withdraw_fee_before', 8, 2)->default(3.00)->after('invoice_fee');
            $table->decimal('withdraw_fee_after', 8, 2)->default(0.00)->after('withdraw_fee_before');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('financial_settings', function (Blueprint $table) {
            $table->dropColumn(['withdraw_fee_before', 'withdraw_fee_after']);
        });
    }
};
