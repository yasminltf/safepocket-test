<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Remove phone-related fields from users table since we're moving them to a dedicated table
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if columns exist first to avoid errors
            if (Schema::hasColumn('users', 'phone_number')) {
                $table->dropColumn('phone_number');
            }
            
            if (Schema::hasColumn('users', 'country_code')) {
                $table->dropColumn('country_code');
            }
            
            if (Schema::hasColumn('users', 'phone_verified_at')) {
                $table->dropColumn('phone_verified_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     * Add back phone-related fields if we need to rollback
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone_number')->nullable();
            $table->string('country_code', 5)->nullable();
            $table->timestamp('phone_verified_at')->nullable();
        });
    }
};
