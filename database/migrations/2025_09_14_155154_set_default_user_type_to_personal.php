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
        // First update all existing users to have personal type
        DB::table('users')->whereNull('user_type')->update(['user_type' => 'personal']);
        
        // Then change the column to have a default value
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['personal', 'company'])->default('personal')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['personal', 'company'])->nullable()->change();
        });
    }
};
