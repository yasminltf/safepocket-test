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
        Schema::create('country_shipping_company', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->foreignId('shipping_company_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Add indexes for performance
            $table->index(['country_id', 'shipping_company_id']);
            $table->index(['shipping_company_id', 'country_id']);
            
            // Ensure unique combinations
            $table->unique(['country_id', 'shipping_company_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('country_shipping_company');
    }
};