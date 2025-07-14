<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TimeOption;

class TimeOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $times = ['1h', '2h', '4h', '6h', '8h', '12h', '24h', '48h', '72h', '96h'];
        $types = ['delivery', 'confirm', 'payment_deadline'];
        foreach ($types as $type) {
            foreach ($times as $order => $value) {
                TimeOption::firstOrCreate([
                    'type' => $type,
                    'value' => $value
                ], [
                    'order' => $order
                ]);
            }
        }
    }
}
