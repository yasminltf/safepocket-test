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
        Schema::table('disputes', function (Blueprint $table) {
            // Drop the old foreign key constraint
            $table->dropForeign(['order_id']);
            
            // Rename the column and add new foreign key constraint
            $table->renameColumn('order_id', 'transaction_id');
            
            // Add the foreign key constraint to transactions table
            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('cascade');
            
            // Add additional fields for better dispute management
            $table->enum('status', ['open', 'in_progress', 'resolved', 'cancelled'])->default('open')->after('resolved');
            $table->text('admin_notes')->nullable()->after('resolution');
            $table->foreignId('assigned_admin_id')->nullable()->constrained('users')->onDelete('set null')->after('admin_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disputes', function (Blueprint $table) {
            // Drop the new foreign key constraint
            $table->dropForeign(['transaction_id']);
            $table->dropForeign(['assigned_admin_id']);
            
            // Rename back to order_id
            $table->renameColumn('transaction_id', 'order_id');
            
            // Remove added columns
            $table->dropColumn(['status', 'admin_notes', 'assigned_admin_id']);
            
            // Add back the old foreign key constraint (if orders table exists)
            // $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }
};
