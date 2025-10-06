<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to handle the constraint modification
        DB::statement('ALTER TABLE phone_verifications ADD UNIQUE KEY phone_verifications_user_phone_type_unique (user_id, phone_type)');
        DB::statement('ALTER TABLE phone_verifications DROP INDEX phone_verifications_user_id_unique');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore the original constraint
        DB::statement('ALTER TABLE phone_verifications ADD UNIQUE KEY phone_verifications_user_id_unique (user_id)');
        DB::statement('ALTER TABLE phone_verifications DROP INDEX phone_verifications_user_phone_type_unique');
    }
};
