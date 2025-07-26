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
        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('dispute_id')->nullable()->constrained('disputes')->onDelete('cascade')->after('transaction_id');
            $table->boolean('is_admin_message')->default(false)->after('is_read');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['dispute_id']);
            $table->dropColumn(['dispute_id', 'is_admin_message']);
        });
    }
};
