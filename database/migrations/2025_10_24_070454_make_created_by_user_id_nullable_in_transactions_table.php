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
        // Drop the foreign key if it exists
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME = 'transactions' 
            AND COLUMN_NAME = 'created_by_user_id' 
            AND TABLE_SCHEMA = DATABASE()
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        if (!empty($foreignKeys)) {
            Schema::table('transactions', function (Blueprint $table) use ($foreignKeys) {
                foreach ($foreignKeys as $key) {
                    $table->dropForeign($key->CONSTRAINT_NAME);
                }
            });
        }

        // Make the column nullable
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by_user_id')->nullable()->change();
            
            // Add back the foreign key with onDelete('set null')
            $table->foreign('created_by_user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Drop the foreign key
            $table->dropForeign(['created_by_user_id']);
            
            // Make the column non-nullable
            $table->foreignId('created_by_user_id')->nullable(false)->change();
            
            // Add back the foreign key without onDelete('set null')
            $table->foreign('created_by_user_id')
                ->references('id')
                ->on('users');
        });
    }
};
