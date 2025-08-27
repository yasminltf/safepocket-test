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
        Schema::create('admin_two_factor_codes', function (Blueprint $table) {
            $table->id();
            $table->string('admin_email');
            $table->string('code', 10);
            $table->string('action_type'); // 'approve_verification', 'reject_verification', 'approve_address', 'reject_address'
            $table->string('target_type'); // 'user_verification', 'user_address'
            $table->unsignedBigInteger('target_id'); // ID of the verification or address record
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->json('action_data')->nullable(); // Store any additional data for the action
            $table->timestamps();
            
            $table->index(['admin_email', 'expires_at']);
            $table->index(['code', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_two_factor_codes');
    }
};
