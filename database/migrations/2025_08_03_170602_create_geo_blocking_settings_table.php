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
        Schema::create('geo_blocking_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('geo_blocking_enabled')->default(false);
            $table->json('allowed_countries')->nullable(); // Array of country codes
            $table->json('allowed_ips')->nullable(); // Array of IP addresses
            $table->text('blocked_message')->nullable(); // Custom message for blocked users
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('geo_blocking_settings');
    }
};
