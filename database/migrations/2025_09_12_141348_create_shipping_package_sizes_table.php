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
        Schema::create('shipping_package_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_company_id')->constrained()->onDelete('cascade');
            $table->string('name'); // XS, S, M, L, XL
            $table->string('dimensions'); // e.g., "5cm x 34cm x 42cm"
            $table->decimal('price', 8, 2);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['shipping_company_id', 'is_active', 'sort_order'], 'shipping_package_sizes_company_active_order_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_package_sizes');
    }
};
