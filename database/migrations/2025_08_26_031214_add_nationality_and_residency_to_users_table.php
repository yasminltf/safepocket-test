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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('nationality_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('residency_country_id')->nullable()->constrained('countries')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['nationality_id']);
            $table->dropForeign(['residency_country_id']);
            $table->dropColumn(['nationality_id', 'residency_country_id']);
        });
    }
};
