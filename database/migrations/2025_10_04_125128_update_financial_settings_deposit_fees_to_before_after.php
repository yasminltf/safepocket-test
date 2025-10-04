<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('financial_settings', function (Blueprint $table) {
            // Add new before/after columns for each deposit method
            $table->decimal('online_banking_fee_before', 8, 2)->default(3.00)->after('online_banking_fee');
            $table->decimal('online_banking_fee_after', 8, 2)->default(0.00)->after('online_banking_fee_before');

            $table->decimal('card_fee_before', 8, 2)->default(3.00)->after('card_fee');
            $table->decimal('card_fee_after', 8, 2)->default(0.00)->after('card_fee_before');

            $table->decimal('invoice_fee_before', 8, 2)->default(0.00)->after('invoice_fee');
            $table->decimal('invoice_fee_after', 8, 2)->default(0.00)->after('invoice_fee_before');
        });

        // Migrate existing data: copy old fee values to the "after" columns
        DB::table('financial_settings')->update([
            'online_banking_fee_after' => DB::raw('online_banking_fee'),
            'card_fee_after' => DB::raw('card_fee'),
            'invoice_fee_after' => DB::raw('invoice_fee'),
        ]);

        // Drop old single-fee columns
        Schema::table('financial_settings', function (Blueprint $table) {
            $table->dropColumn(['online_banking_fee', 'card_fee', 'invoice_fee']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('financial_settings', function (Blueprint $table) {
            // Add back the old columns
            $table->decimal('online_banking_fee', 8, 2)->default(1.00)->after('id');
            $table->decimal('card_fee', 8, 2)->default(1.00)->after('online_banking_fee');
            $table->decimal('invoice_fee', 8, 2)->default(0.00)->after('card_fee');
        });

        // Migrate data back: copy "after" values to old columns
        DB::table('financial_settings')->update([
            'online_banking_fee' => DB::raw('online_banking_fee_after'),
            'card_fee' => DB::raw('card_fee_after'),
            'invoice_fee' => DB::raw('invoice_fee_after'),
        ]);

        // Drop the before/after columns
        Schema::table('financial_settings', function (Blueprint $table) {
            $table->dropColumn([
                'online_banking_fee_before', 'online_banking_fee_after',
                'card_fee_before', 'card_fee_after',
                'invoice_fee_before', 'invoice_fee_after',
            ]);
        });
    }
};
