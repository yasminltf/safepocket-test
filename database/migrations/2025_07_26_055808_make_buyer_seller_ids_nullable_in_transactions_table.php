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
            // Drop foreign key constraints first
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_id']);
            
            // Modify columns to be nullable
            $table->unsignedBigInteger('buyer_id')->nullable()->change();
            $table->unsignedBigInteger('seller_id')->nullable()->change();
            
            // Re-add foreign key constraints with nullable support
            $table->foreign('buyer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('seller_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_id']);
            
            // Modify columns back to not nullable
            $table->unsignedBigInteger('buyer_id')->nullable(false)->change();
            $table->unsignedBigInteger('seller_id')->nullable(false)->change();
            
            // Re-add foreign key constraints
            $table->foreign('buyer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('seller_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
