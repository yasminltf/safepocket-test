<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CompanyBankAccount;

class CompanyBankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if bank accounts already exist
        if (CompanyBankAccount::count() > 0) {
            $this->command->info('Company bank accounts already exist. Skipping seeder.');
            return;
        }

        // Create SEB Bank account
        CompanyBankAccount::create([
            'account_name' => 'SEB Main Account',
            'account_number' => '220303316229',
            'bank_name' => 'SEB Pank',
            'bank_code' => 'EEUHEE2X',
            'iban' => 'EE801010220303316229',
            'account_type' => 'business',
            'account_holder_name' => 'DigiXpress OÜ',
            'account_holder_address' => 'Tedre tn 27-35, 11311, Tallinn, Estonia',
            'account_holder_city' => 'Tallinn',
            'account_holder_country' => 'Estonia',
            'bank_address' => 'Tornimäe 2, 15010 Tallinn, Estonia',
            'bank_city' => 'Tallinn',
            'bank_country' => 'Estonia',
            'bank_phone' => '+372 665 5100',
            'bank_website' => 'https://www.seb.ee',
            'currency' => 'EUR',
            'is_active' => true,
            'is_primary' => true,
            'is_for_deposits' => true,
            'is_for_withdrawals' => true,
            'is_for_refunds' => true,
            'minimum_transfer_amount' => 1.00,
            'maximum_transfer_amount' => 50000.00,
            'daily_transfer_limit' => 100000.00,
            'monthly_transfer_limit' => 1000000.00,
            'processing_time_hours' => 24,
            'processing_days' => '1,2,3,4,5', // Monday to Friday
            'transfer_fee_fixed' => 0.00,
            'transfer_fee_percentage' => 0.00,
            'monthly_maintenance_fee' => 0.00,
            'notes' => 'Primary business account for SafePocket operations',
            'created_by' => 'system',
            'updated_by' => 'system',
        ]);

        // Create LHV Bank account
        CompanyBankAccount::create([
            'account_name' => 'LHV Business Account',
            'account_number' => '771010772893',
            'bank_name' => 'LHV Pank',
            'bank_code' => 'LHVBEE22',
            'iban' => 'EE327700771010772893',
            'account_type' => 'business',
            'account_holder_name' => 'DigiXpress OÜ',
            'account_holder_address' => 'Tedre tn 27-35, 11311, Tallinn, Estonia',
            'account_holder_city' => 'Tallinn',
            'account_holder_country' => 'Estonia',
            'bank_address' => 'Tartu mnt 2, 10145 Tallinn, Estonia',
            'bank_city' => 'Tallinn',
            'bank_country' => 'Estonia',
            'bank_phone' => '+372 680 0900',
            'bank_website' => 'https://www.lhv.ee',
            'currency' => 'EUR',
            'is_active' => true,
            'is_primary' => false,
            'is_for_deposits' => true,
            'is_for_withdrawals' => true,
            'is_for_refunds' => false,
            'minimum_transfer_amount' => 1.00,
            'maximum_transfer_amount' => 25000.00,
            'daily_transfer_limit' => 50000.00,
            'monthly_transfer_limit' => 500000.00,
            'processing_time_hours' => 24,
            'processing_days' => '1,2,3,4,5', // Monday to Friday
            'transfer_fee_fixed' => 0.00,
            'transfer_fee_percentage' => 0.00,
            'monthly_maintenance_fee' => 0.00,
            'notes' => 'Secondary business account for SafePocket operations',
            'created_by' => 'system',
            'updated_by' => 'system',
        ]);

        $this->command->info('Company bank accounts seeded successfully!');
    }
}
