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
        Schema::create('transaction_delivery_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            
            // Recipient Information
            $table->string('recipient_name');
            $table->string('recipient_phone');
            
            // Address Information
            $table->string('address_title')->nullable();
            $table->text('street_line');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('country');
            
            // Shipping Information
            $table->foreignId('shipping_company_id')->constrained();
            $table->enum('shipping_cost_on', ['buyer', 'seller'])->default('buyer');
            $table->integer('shipping_time_hours')->nullable(); // Time to post in hours
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_delivery_details');
    }
};
