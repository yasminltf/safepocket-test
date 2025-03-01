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
        Schema::table('user_verifications', function (Blueprint $table) {
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->nullable()->after('max_transactions');
            $table->text('admin_comment')->nullable()->after('verification_status');
            $table->enum('verification_method', ['passport', 'national_id', 'driver_license'])->nullable()->after('id_type');
            $table->string('selfie_video_path')->nullable()->after('selfie_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_verifications', function (Blueprint $table) {
            $table->dropColumn([
                'verification_status',
                'admin_comment',
                'verification_method',
                'selfie_video_path'
            ]);
        });
    }
};
