<?php

namespace Database\Seeders;

use App\Models\User;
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
            CreateAdminUserSeeder::class,
            CountrySeeder::class,
            CategorySeeder::class,
            SupportCategorySeeder::class,
            SupportPrioritySeeder::class,
            TimeOptionSeeder::class,
            ProjectSettingSeeder::class,
            CompanyBankAccountSeeder::class,
        ]);
    }
}
