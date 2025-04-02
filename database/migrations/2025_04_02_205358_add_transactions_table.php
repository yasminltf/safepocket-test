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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users');
            $table->foreignId('seller_id')->constrained('users');
            $table->foreignId('product_id')->constrained('products');
            $table->enum('type', ['private', 'public']);
            $table->tinyInteger('status');
            $table->text('delivery_address')->nullable();
            $table->foreignId('shipping_company_id')->constrained('shipping_companies');
            $table->enum('shipping_cost_on', ['buyer', 'seller'])->default('seller');
            $table->integer('shipping_time')->nullable();
            $table->integer('offer_deadline')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
