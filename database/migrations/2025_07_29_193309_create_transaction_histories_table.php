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
        Schema::create('transaction_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // User who initiated the action
            $table->string('action'); // The action performed (e.g., 'created', 'confirmed', 'payment_completed', etc.)
            $table->text('description')->nullable(); // Human readable description
            $table->json('metadata')->nullable(); // Additional data related to the action
            $table->string('ip_address')->nullable(); // IP address of the user
            $table->string('user_agent')->nullable(); // User agent string
            $table->string('previous_status')->nullable(); // Previous transaction status
            $table->string('new_status')->nullable(); // New transaction status
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['transaction_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index('action');
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_histories');
    }
};
