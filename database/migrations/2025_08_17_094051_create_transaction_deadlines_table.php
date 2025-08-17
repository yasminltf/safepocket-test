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
        Schema::create('transaction_deadlines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->enum('type', ['confirmation', 'payment', 'delivery', 'shipping'])->comment('Type of deadline');
            $table->timestamp('deadline')->comment('The actual deadline timestamp');
            $table->string('time_value')->comment('Original time value (e.g., "24h", "1w")');
            $table->integer('hours')->comment('Time in hours for easy comparison');
            $table->boolean('is_expired')->default(false)->comment('Whether the deadline has passed');
            $table->timestamp('expired_at')->nullable()->comment('When the deadline expired');
            $table->timestamps();

            // Indexes for performance
            $table->index(['transaction_id', 'type']);
            $table->index(['deadline']);
            $table->index(['is_expired']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_deadlines');
    }
};
