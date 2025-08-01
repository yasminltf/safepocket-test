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
        Schema::create('fee_deduction_configs', function (Blueprint $table) {
            $table->id();
            $table->enum('fee_paid_by', ['buyer', 'seller', 'both'])->default('buyer'); // Who pays the platform fee
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_deduction_configs');
    }
};
