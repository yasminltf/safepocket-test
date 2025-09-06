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
        Schema::table('transactions', function (Blueprint $table) {
            // Make shipping-related fields nullable since service transactions don't need shipping
            $table->foreignId('shipping_company_id')->nullable()->change();
            $table->enum('shipping_cost_on', ['buyer', 'seller'])->nullable()->change();
            $table->integer('shipping_time')->nullable()->change();
            
            // Make delivery_address nullable for service transactions
            // (it's already nullable, but let's be explicit)
            $table->text('delivery_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Revert shipping fields to not nullable
            $table->foreignId('shipping_company_id')->nullable(false)->change();
            $table->enum('shipping_cost_on', ['buyer', 'seller'])->nullable(false)->change();
            $table->integer('shipping_time')->nullable(false)->change();
        });
    }
};