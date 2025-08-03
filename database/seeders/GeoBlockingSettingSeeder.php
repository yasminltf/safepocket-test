<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GeoBlockingSetting;

class GeoBlockingSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default geo-blocking settings if none exist
        if (!GeoBlockingSetting::exists()) {
            GeoBlockingSetting::create([
                'geo_blocking_enabled' => false,
                'allowed_countries' => [],
                'allowed_ips' => [],
                'blocked_message' => 'Access to this application is not available in your region.',
            ]);
        }
    }
}
