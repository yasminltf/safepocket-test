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
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('middle_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_name');
            $table->string('phone_number')->nullable()->after('last_name');
            $table->date('date_of_birth')->nullable()->after('phone_number');
            $table->enum('gender', ['male', 'female'])->nullable()->after('date_of_birth');
            $table->string('profile_image')->nullable()->after('avatar');
            $table->enum('user_level', ['starter', 'intermediate', 'advanced', 'trusted_merchant'])->default('starter')->after('profile_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'middle_name',
                'last_name',
                'phone_number',
                'date_of_birth',
                'gender',
                'profile_image',
                'user_level'
            ]);
        });
    }
};
