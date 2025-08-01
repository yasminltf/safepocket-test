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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable();          // e.g. "Privacy Policy"
            $table->json('subtitle')->nullable();          // e.g. "Privacy Policy"
            $table->string('slug')->unique();               // e.g. "privacy-policy"
            $table->json('content')->nullable();          // The actual page content (can be HTML/Markdown)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
