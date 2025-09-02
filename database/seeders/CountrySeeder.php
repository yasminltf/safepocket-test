<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            // Active Baltic countries
            ['name' => 'Estonia', 'country_code' => '+372', 'is_active' => true],
            ['name' => 'Lithuania', 'country_code' => '+370', 'is_active' => true],
            ['name' => 'Latvia', 'country_code' => '+371', 'is_active' => true],
            
            // Major countries (inactive by default)
            ['name' => 'Afghanistan', 'country_code' => '+93', 'is_active' => false],
            ['name' => 'Albania', 'country_code' => '+355', 'is_active' => false],
            ['name' => 'Algeria', 'country_code' => '+213', 'is_active' => false],
            ['name' => 'Argentina', 'country_code' => '+54', 'is_active' => false],
            ['name' => 'Australia', 'country_code' => '+61', 'is_active' => false],
            ['name' => 'Austria', 'country_code' => '+43', 'is_active' => false],
            ['name' => 'Belgium', 'country_code' => '+32', 'is_active' => false],
            ['name' => 'Brazil', 'country_code' => '+55', 'is_active' => false],
            ['name' => 'Bulgaria', 'country_code' => '+359', 'is_active' => false],
            ['name' => 'Canada', 'country_code' => '+1', 'is_active' => false],
            ['name' => 'China', 'country_code' => '+86', 'is_active' => false],
            ['name' => 'Croatia', 'country_code' => '+385', 'is_active' => false],
            ['name' => 'Czech Republic', 'country_code' => '+420', 'is_active' => false],
            ['name' => 'Denmark', 'country_code' => '+45', 'is_active' => false],
            ['name' => 'Finland', 'country_code' => '+358', 'is_active' => false],
            ['name' => 'France', 'country_code' => '+33', 'is_active' => false],
            ['name' => 'Germany', 'country_code' => '+49', 'is_active' => false],
            ['name' => 'Greece', 'country_code' => '+30', 'is_active' => false],
            ['name' => 'Hungary', 'country_code' => '+36', 'is_active' => false],
            ['name' => 'Iceland', 'country_code' => '+354', 'is_active' => false],
            ['name' => 'India', 'country_code' => '+91', 'is_active' => false],
            ['name' => 'Ireland', 'country_code' => '+353', 'is_active' => false],
            ['name' => 'Italy', 'country_code' => '+39', 'is_active' => false],
            ['name' => 'Japan', 'country_code' => '+81', 'is_active' => false],
            ['name' => 'Luxembourg', 'country_code' => '+352', 'is_active' => false],
            ['name' => 'Netherlands', 'country_code' => '+31', 'is_active' => false],
            ['name' => 'Norway', 'country_code' => '+47', 'is_active' => false],
            ['name' => 'Poland', 'country_code' => '+48', 'is_active' => false],
            ['name' => 'Portugal', 'country_code' => '+351', 'is_active' => false],
            ['name' => 'Romania', 'country_code' => '+40', 'is_active' => false],
            ['name' => 'Slovakia', 'country_code' => '+421', 'is_active' => false],
            ['name' => 'Slovenia', 'country_code' => '+386', 'is_active' => false],
            ['name' => 'Spain', 'country_code' => '+34', 'is_active' => false],
            ['name' => 'Sweden', 'country_code' => '+46', 'is_active' => false],
            ['name' => 'Switzerland', 'country_code' => '+41', 'is_active' => false],
            ['name' => 'United Kingdom', 'country_code' => '+44', 'is_active' => false],
            ['name' => 'United States', 'country_code' => '+1', 'is_active' => false],
        ];

        foreach ($countries as $country) {
            Country::updateOrCreate(
                ['name' => $country['name']],
                $country
            );
        }
    }
}
