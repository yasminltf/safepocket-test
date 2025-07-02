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
        Schema::table('transactions', function (Blueprint $table) {
            // Only add created_by_user_id if it doesn't exist
            if (!Schema::hasColumn('transactions', 'created_by_user_id')) {
                $table->foreignId('created_by_user_id')->nullable()->after('seller_id')->constrained('users');
            }
            
            // Add confirmation fields if they don't exist
            if (!Schema::hasColumn('transactions', 'buyer_confirmed_at')) {
                $table->timestamp('buyer_confirmed_at')->nullable()->after('tracking_number');
            }
            if (!Schema::hasColumn('transactions', 'seller_confirmed_at')) {
                $table->timestamp('seller_confirmed_at')->nullable()->after('buyer_confirmed_at');
            }
            if (!Schema::hasColumn('transactions', 'confirmation_deadline')) {
                $table->timestamp('confirmation_deadline')->nullable()->after('seller_confirmed_at');
            }
        });

        // Update existing transactions to set created_by_user_id to buyer_id as default
        DB::table('transactions')->whereNull('created_by_user_id')->update([
            'created_by_user_id' => DB::raw('buyer_id')
        ]);

        // Make created_by_user_id non-nullable after updating existing records
        if (Schema::hasColumn('transactions', 'created_by_user_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->foreignId('created_by_user_id')->nullable(false)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['created_by_user_id']);
            $table->dropColumn(['created_by_user_id', 'buyer_confirmed_at', 'seller_confirmed_at', 'confirmation_deadline']);
        });
    }
};
