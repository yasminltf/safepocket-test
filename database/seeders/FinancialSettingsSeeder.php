<?php

namespace Database\Seeders;

use App\Models\FinancialSettings;
use Illuminate\Database\Seeder;

class FinancialSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default financial settings
        FinancialSettings::updateOrCreate([
            'id' => 1,
        ], [
            'online_banking_fee_before' => 3.00,
            'online_banking_fee_after' => 0.00,
            'card_fee_before' => 3.00,
            'card_fee_after' => 0.00,
            'invoice_fee_before' => 0.00,
            'invoice_fee_after' => 0.00,
            'withdraw_fee_before' => 3.00,
            'withdraw_fee_after' => 0.00,
            'is_active' => true,
        ]);
    }
}
