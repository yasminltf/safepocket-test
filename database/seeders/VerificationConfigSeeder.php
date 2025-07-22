<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VerificationConfig;

class VerificationConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            [
                'level' => 'basic',
                'name' => 'Basic Verification',
                'description' => 'Email and phone verification required. Can join transactions as buyer or seller, create transactions as seller only. Funds remain in dashboard until verification is completed.',
                'max_transaction_amount' => 500.00,
                'max_open_transactions' => 1,
                'can_create_transactions' => true,
                'can_join_transactions' => true,
                'can_withdraw_funds' => false,
                'requires_biometric' => false,
                'requires_bank_account' => false,
                'requires_address_verification' => false,
                'requires_id_verification' => false,
                'commission_rate' => 0.025,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'level' => 'intermediate',
                'name' => 'Intermediate Verification',
                'description' => 'Email, phone, and ID verification required. Can create transactions as seller. May require biometric verification and bank account for withdrawals.',
                'max_transaction_amount' => 1000.00,
                'max_open_transactions' => 1,
                'can_create_transactions' => true,
                'can_join_transactions' => true,
                'can_withdraw_funds' => false,
                'requires_biometric' => true,
                'requires_bank_account' => false,
                'requires_address_verification' => false,
                'requires_id_verification' => true,
                'commission_rate' => 0.025,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'level' => 'advanced',
                'name' => 'Advanced Verification',
                'description' => 'All intermediate requirements plus address verification and biometric. Full access to create and join transactions, withdraw funds.',
                'max_transaction_amount' => 5000.00,
                'max_open_transactions' => 3,
                'can_create_transactions' => true,
                'can_join_transactions' => true,
                'can_withdraw_funds' => true,
                'requires_biometric' => true,
                'requires_bank_account' => true,
                'requires_address_verification' => true,
                'requires_id_verification' => true,
                'commission_rate' => 0.020,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'level' => 'trusted_merchant',
                'name' => 'Trusted Merchant',
                'description' => 'All verifications completed. 98%+ success rate required. Unlimited transactions with higher limits. Lower commission rates.',
                'max_transaction_amount' => 10000.00,
                'max_open_transactions' => 10,
                'can_create_transactions' => true,
                'can_join_transactions' => true,
                'can_withdraw_funds' => true,
                'requires_biometric' => true,
                'requires_bank_account' => true,
                'requires_address_verification' => true,
                'requires_id_verification' => true,
                'commission_rate' => 0.015,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($configs as $config) {
            VerificationConfig::updateOrCreate(
                ['level' => $config['level']],
                $config
            );
        }
    }
}
