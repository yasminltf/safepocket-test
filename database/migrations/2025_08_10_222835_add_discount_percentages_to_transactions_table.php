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
            $table->decimal('buyer_discount_percent', 5, 2)->default(0)->after('payment_deadline');
            $table->decimal('seller_discount_percent', 5, 2)->default(0)->after('buyer_discount_percent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['buyer_discount_percent', 'seller_discount_percent']);
        });
    }
};
