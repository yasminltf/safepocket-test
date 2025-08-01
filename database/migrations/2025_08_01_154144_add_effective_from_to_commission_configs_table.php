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
        Schema::table('commission_configs', function (Blueprint $table) {
            $table->timestamp('effective_from')->nullable()->after('sort_order');
            $table->index('effective_from');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commission_configs', function (Blueprint $table) {
            $table->dropIndex(['effective_from']);
            $table->dropColumn('effective_from');
        });
    }
};
