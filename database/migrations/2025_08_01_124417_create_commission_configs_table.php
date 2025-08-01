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
        Schema::create('commission_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Display name for this commission tier
            $table->text('description')->nullable(); // Description of this tier
            $table->decimal('min_amount', 10, 2); // Minimum transaction amount for this tier
            $table->decimal('max_amount', 10, 2)->nullable(); // Maximum transaction amount for this tier (null for unlimited)
            $table->decimal('platform_fee_rate', 5, 4); // Platform fee rate (percentage)
            $table->decimal('minimum_fee', 8, 2)->default(0.00); // Minimum platform fee amount in EUR
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['min_amount', 'max_amount']);
            $table->index('is_active');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_configs');
    }
};
