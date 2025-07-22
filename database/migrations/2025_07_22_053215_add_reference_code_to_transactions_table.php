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
        if (!Schema::hasColumn('transactions', 'reference_code')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('reference_code')->nullable()->after('id');
            });
        }

        // Generate reference codes for existing transactions
        $transactions = \App\Models\Transaction::whereNull('reference_code')->orWhere('reference_code', '')->get();
        foreach ($transactions as $transaction) {
            $transaction->update(['reference_code' => \App\Models\Transaction::generateReferenceCode()]);
        }

        // Now make the column unique and not nullable if it's not already
        if (Schema::hasColumn('transactions', 'reference_code')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('reference_code')->unique()->nullable(false)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('reference_code');
        });
    }
};
