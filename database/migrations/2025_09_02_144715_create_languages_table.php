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
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique(); // e.g., 'en', 'lt', 'lv'
            $table->string('name'); // e.g., 'English', 'Lithuanian', 'Latvian'
            $table->string('native_name'); // e.g., 'English', 'Lietuvių', 'Latviešu'
            $table->string('flag_emoji', 10)->nullable(); // e.g., '🇺🇸', '🇱🇹', '🇱🇻'
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
