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
        Schema::create('parcel_machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_company_id')->constrained()->onDelete('cascade');
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('address');
            $table->string('city');
            $table->string('zip')->nullable();
            $table->decimal('x_coordinate', 10, 7)->nullable();
            $table->decimal('y_coordinate', 10, 7)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Add indexes for performance
            $table->index(['shipping_company_id', 'country_id', 'is_active']);
            $table->index(['country_id', 'is_active']);
            $table->index(['city']);
            $table->index(['name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcel_machines');
    }
};