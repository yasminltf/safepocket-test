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
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('parcel_machine_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('manual_shipping_cost', 8, 2)->nullable();
            $table->foreignId('buyer_country_id')->nullable()->constrained('countries')->onDelete('set null');
            
            // Add indexes for performance
            $table->index(['parcel_machine_id']);
            $table->index(['buyer_country_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['parcel_machine_id']);
            $table->dropForeign(['buyer_country_id']);
            $table->dropIndex(['parcel_machine_id']);
            $table->dropIndex(['buyer_country_id']);
            $table->dropColumn(['parcel_machine_id', 'manual_shipping_cost', 'buyer_country_id']);
        });
    }
};