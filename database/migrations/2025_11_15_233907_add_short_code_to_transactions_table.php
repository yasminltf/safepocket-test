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
        // Check if column already exists
        if (!Schema::hasColumn('transactions', 'short_code')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('short_code')->nullable()->after('reference_code');
            });
        }

        // Generate short codes for existing transactions
        $transactions = \App\Models\Transaction::whereNull('short_code')->orWhere('short_code', '')->get();
        foreach ($transactions as $transaction) {
            $transaction->update(['short_code' => \App\Models\Transaction::generateShortCode()]);
        }

        // Now make the column unique and not nullable if it's not already
        if (Schema::hasColumn('transactions', 'short_code')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('short_code')->unique()->nullable(false)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('short_code');
        });
    }
};
