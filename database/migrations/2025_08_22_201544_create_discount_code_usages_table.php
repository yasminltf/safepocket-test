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
        Schema::create('discount_code_usages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('discount_code_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('transaction_id')->nullable(); // link to transaction where code was used
            $table->decimal('discount_amount', 10, 2); // actual discount amount applied
            $table->decimal('original_amount', 10, 2); // original amount before discount
            $table->decimal('final_amount', 10, 2); // final amount after discount
            $table->timestamp('used_at');
            $table->json('metadata')->nullable(); // additional data about usage
            
            $table->timestamps();
            
            $table->foreign('discount_code_id')->references('id')->on('discount_codes')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('set null');
            
            $table->index(['discount_code_id', 'user_id']);
            $table->index(['user_id', 'used_at']);
            $table->index(['transaction_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_code_usages');
    }
};
