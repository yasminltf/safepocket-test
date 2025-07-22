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
            $table->boolean('is_trusted_merchant')->default(false)->after('user_level');
            $table->decimal('success_rate', 5, 2)->default(0.00)->after('is_trusted_merchant'); // Success rate percentage
            $table->integer('total_transactions')->default(0)->after('success_rate');
            $table->integer('successful_transactions')->default(0)->after('total_transactions');
            $table->decimal('monthly_limit', 10, 2)->default(0.00)->after('successful_transactions'); // Monthly transaction limit
            $table->timestamp('trusted_merchant_approved_at')->nullable()->after('monthly_limit');
            $table->foreignId('trusted_merchant_approved_by')->nullable()->after('trusted_merchant_approved_at')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['trusted_merchant_approved_by']);
            $table->dropColumn([
                'is_trusted_merchant',
                'success_rate',
                'total_transactions',
                'successful_transactions',
                'monthly_limit',
                'trusted_merchant_approved_at',
                'trusted_merchant_approved_by'
            ]);
        });
    }
};
