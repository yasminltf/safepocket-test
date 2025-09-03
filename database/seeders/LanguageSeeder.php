<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            [
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'flag_emoji' => '🇺🇸',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'et',
                'name' => 'Estonian',
                'native_name' => 'Eesti',
                'flag_emoji' => '🇪🇪',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'ru',
                'name' => 'Russian',
                'native_name' => 'Русский',
                'flag_emoji' => '🇷🇺',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'lt',
                'name' => 'Lithuanian',
                'native_name' => 'Lietuvių',
                'flag_emoji' => '🇱🇹',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'lv',
                'name' => 'Latvian',
                'native_name' => 'Latviešu',
                'flag_emoji' => '🇱🇻',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(
                ['code' => $language['code']],
                $language
            );
        }
    }
}
