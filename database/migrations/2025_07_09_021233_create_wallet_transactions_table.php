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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['deposit', 'withdraw', 'transaction_payment', 'transaction_refund']); // Type of wallet transaction
            $table->decimal('amount', 10, 2); // Amount (positive for deposits/refunds, negative for withdrawals/payments)
            $table->decimal('balance_before', 10, 2); // User's balance before this transaction
            $table->decimal('balance_after', 10, 2); // User's balance after this transaction
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->string('description')->nullable(); // Description or note for the transaction
            $table->string('reference_id')->nullable(); // External reference (bank transaction ID, etc.)
            $table->foreignId('related_transaction_id')->nullable()->constrained('transactions')->onDelete('set null'); // Link to deal transaction if applicable
            $table->json('metadata')->nullable(); // Additional data like payment method, bank details, etc.
            $table->timestamp('processed_at')->nullable(); // When the transaction was actually processed
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'type']);
            $table->index(['status', 'type']);
            $table->index('processed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
