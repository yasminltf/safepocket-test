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
        Schema::create('discount_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['time_based', 'count_based']);
            $table->decimal('discount_percentage', 5, 2); // 0.00 to 100.00
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            
            // Time-based fields
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            
            // Count-based fields
            $table->unsignedInteger('max_usage_count')->nullable();
            $table->unsignedInteger('current_usage_count')->default(0);
            
            // User assignment
            $table->unsignedBigInteger('user_id')->nullable(); // null for time-based multi-user codes
            $table->json('assigned_user_ids')->nullable(); // for time-based codes assigned to multiple users
            
            $table->timestamps();
            
            $table->index(['code', 'status']);
            $table->index(['type', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['valid_until', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_codes');
    }
};
