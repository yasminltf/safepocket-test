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
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->foreignId('support_category_id')->constrained()->after('user_id');
            $table->foreignId('support_priority_id')->constrained()->after('support_category_id');
            $table->dropColumn('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->dropForeign(['support_category_id']);
            $table->dropForeign(['support_priority_id']);
            $table->dropColumn(['support_category_id', 'support_priority_id']);
            $table->string('priority');
        });
    }
};
