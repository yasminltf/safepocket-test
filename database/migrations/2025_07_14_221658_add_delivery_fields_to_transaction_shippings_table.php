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
        Schema::table('transaction_shippings', function (Blueprint $table) {
            $table->string('delivery_image_path')->nullable()->after('receipt_path');
            $table->timestamp('delivered_at')->nullable()->after('shipped_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_shippings', function (Blueprint $table) {
            $table->dropColumn(['delivery_image_path', 'delivered_at']);
        });
    }
};
