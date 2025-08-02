<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CommissionConfig;

class CommissionConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            [
                'name' => 'Tier 1: Up to €1,000',
                'description' => 'Platform fee for transactions up to €1,000',
                'min_amount' => 0.00,
                'max_amount' => 1000.00,
                'platform_fee_rate' => 0.01, // 1%
                'minimum_fee' => 0.00,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Tier 2: €1,000 - €3,000',
                'description' => 'Platform fee for transactions between €1,000 and €3,000',
                'min_amount' => 1000.00,
                'max_amount' => 3000.00,
                'platform_fee_rate' => 0.009, // 0.9%
                'minimum_fee' => 0.00,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Tier 3: €3,000 - €10,000',
                'description' => 'Platform fee for transactions between €3,000 and €10,000',
                'min_amount' => 3000.00,
                'max_amount' => 10000.00,
                'platform_fee_rate' => 0.008, // 0.8%
                'minimum_fee' => 0.00,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Tier 4: Over €10,000',
                'description' => 'Platform fee for transactions over €10,000 (contact support)',
                'min_amount' => 10000.00,
                'max_amount' => null, // Unlimited
                'platform_fee_rate' => 0.008, // 0.8% (same as tier 3, but can be adjusted)
                'minimum_fee' => 0.00,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($configs as $config) {
            CommissionConfig::updateOrCreate(
                [
                    'min_amount' => $config['min_amount'],
                    'max_amount' => $config['max_amount']
                ],
                $config
            );
        }
    }
}
