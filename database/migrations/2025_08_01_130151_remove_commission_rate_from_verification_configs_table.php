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
        Schema::table('verification_configs', function (Blueprint $table) {
            $table->dropColumn('commission_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('verification_configs', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 4)->default(0.025)->after('requires_id_verification');
        });
    }
};
