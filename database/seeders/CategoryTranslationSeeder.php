<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Language;
use App\Models\CategoryTranslation;

class CategoryTranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all languages
        $languages = Language::all();
        $categories = Category::all();

        // Define translations for each category
        $translations = [
            'Electronics' => [
                'en' => 'Electronics',
                'et' => 'Elektroonika',
                'ru' => 'Электроника',
                'lv' => 'Elektronika',
                'lt' => 'Elektronika'
            ],
            'Clothing' => [
                'en' => 'Clothing',
                'et' => 'Riietus',
                'ru' => 'Одежда',
                'lv' => 'Apģērbs',
                'lt' => 'Drabužiai'
            ],
            'Books' => [
                'en' => 'Books',
                'et' => 'Raamatud',
                'ru' => 'Книги',
                'lv' => 'Grāmatas',
                'lt' => 'Knygos'
            ],
            'Home & Garden' => [
                'en' => 'Home & Garden',
                'et' => 'Kodu ja Aed',
                'ru' => 'Дом и Сад',
                'lv' => 'Māja un Dārzs',
                'lt' => 'Namas ir Sodas'
            ],
            'Design & Creative' => [
                'en' => 'Design & Creative',
                'et' => 'Disain ja Looming',
                'ru' => 'Дизайн и Творчество',
                'lv' => 'Dizains un Radīšana',
                'lt' => 'Dizainas ir Kūryba'
            ],
            'Programming & Tech' => [
                'en' => 'Programming & Tech',
                'et' => 'Programmeerimine ja Tehnoloogia',
                'ru' => 'Программирование и Технологии',
                'lv' => 'Programmēšana un Tehnoloģijas',
                'lt' => 'Programavimas ir Technologijos'
            ],
            'Writing & Translation' => [
                'en' => 'Writing & Translation',
                'et' => 'Kirjutamine ja Tõlkimine',
                'ru' => 'Письмо и Перевод',
                'lv' => 'Rakstīšana un Tulkošana',
                'lt' => 'Rašymas ir Vertimas'
            ],
            'Digital Marketing' => [
                'en' => 'Digital Marketing',
                'et' => 'Digitaalne Turundus',
                'ru' => 'Цифровой Маркетинг',
                'lv' => 'Digitālais Mārketings',
                'lt' => 'Skaitmeninis Rinkodara'
            ],
            'Business & Consulting' => [
                'en' => 'Business & Consulting',
                'et' => 'Äri ja Konsultatsioon',
                'ru' => 'Бизнес и Консалтинг',
                'lv' => 'Bizness un Konsultācijas',
                'lt' => 'Verslas ir Konsultacijos'
            ],
            'Video & Animation' => [
                'en' => 'Video & Animation',
                'et' => 'Video ja Animatsioon',
                'ru' => 'Видео и Анимация',
                'lv' => 'Video un Animācija',
                'lt' => 'Vaizdo ir Animacija'
            ],
            'Music & Audio' => [
                'en' => 'Music & Audio',
                'et' => 'Muusika ja Audio',
                'ru' => 'Музыка и Аудио',
                'lv' => 'Mūzika un Audio',
                'lt' => 'Muzika ir Audio'
            ],
            'Lifestyle & Coaching' => [
                'en' => 'Lifestyle & Coaching',
                'et' => 'Eluviis ja Treening',
                'ru' => 'Образ Жизни и Коучинг',
                'lv' => 'Dzīvesveids un Treniņš',
                'lt' => 'Gyvenimo Būdas ir Treniruotės'
            ],
        ];

        // Create translations for each category
        foreach ($categories as $category) {
            $categoryTranslations = $translations[$category->name] ?? null;
            
            if ($categoryTranslations) {
                foreach ($languages as $language) {
                    $translatedName = $categoryTranslations[$language->key] ?? $category->name;
                    
                    CategoryTranslation::updateOrCreate(
                        [
                            'category_id' => $category->id,
                            'language_id' => $language->id,
                        ],
                        [
                            'name' => $translatedName,
                            'description' => null,
                        ]
                    );
                }
            }
        }
    }
}