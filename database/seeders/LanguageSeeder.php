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
        Language::create(
            [
                'name'  => 'English',
                'key'   => 'en',
                'active' => true
            ],
        );
        Language::create(

            [
                'name'  => 'Estonian',
                'key'   => 'et',
                'active' => true
            ],
        );
        Language::create(
            [
                'name'  => 'Russian',
                'key'   => 'ru',
                'active' => true
            ],
        );

        Language::create(
            [
                'name' => 'Latvian',
                'key' => 'lv',
                'active' => true
            ],
        );

        Language::create(
            [
                'name' => 'Lithuanian',
                'key' => 'lt',
                'active' => true
            ],
        );
    }
}
