<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeeDeductionConfig;

class FeeDeductionConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default fee deduction config (buyer pays by default)
        FeeDeductionConfig::updateOrCreate(
            ['id' => 1],
            [
                'fee_paid_by' => 'buyer',
            ]
        );
    }
}
