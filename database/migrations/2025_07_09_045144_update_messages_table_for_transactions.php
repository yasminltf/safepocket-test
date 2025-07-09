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
        Schema::table('messages', function (Blueprint $table) {
            // Drop the old foreign key constraint
            $table->dropForeign(['order_id']);
            
            // Drop the old column
            $table->dropColumn('order_id');
            
            // Add new transaction_id column
            $table->foreignId('transaction_id')->after('id')->constrained('transactions')->onDelete('cascade');
            
            // Add additional fields
            $table->string('type')->default('message')->after('content'); // message, system
            $table->boolean('is_read')->default(false)->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Drop the new columns
            $table->dropForeign(['transaction_id']);
            $table->dropColumn(['transaction_id', 'type', 'is_read']);
            
            // Add back the old column
            $table->foreignId('order_id')->after('id')->constrained('orders')->onDelete('cascade');
        });
    }
};
