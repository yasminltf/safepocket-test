<?php

namespace Database\Seeders;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProductionAdminSetupSeeder::class,
            CountrySeeder::class,
            CategorySeeder::class,
            SupportCategorySeeder::class,
            SupportPrioritySeeder::class,
            TimeOptionSeeder::class,
            ProjectSettingSeeder::class,
            CompanyBankAccountSeeder::class,
            LandingPageSettingSeeder::class,
            CommissionConfigSeeder::class,
            FeeDeductionConfigSeeder::class,
            GeoBlockingSettingSeeder::class,
            NationalitySeeder::class,
            NotificationSeeder::class,
            ReviewSubjectSeeder::class,
            ShippingCompanySeeder::class,
            VerificationConfigSeeder::class,
            VerificationConfigAbilitiesSeeder::class,
            FinancialSettingsSeeder::class
        ]);
    }
}
