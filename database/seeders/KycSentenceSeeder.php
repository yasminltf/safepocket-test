<?php

namespace Database\Seeders;

use App\Models\KycSentence;
use App\Models\KycSentenceTranslation;
use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KycSentenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define sentences in all languages
        $sentencesData = [
            [
                'en' => 'SafePocket is the best!',
                'et' => 'SafePocket on parim!',
                'ru' => 'SafePocket - лучший!',
                'lv' => 'SafePocket ir labākais!',
                'lt' => 'SafePocket yra geriausias!',
            ],
            [
                'en' => 'I love secure payments!',
                'et' => 'Ma armastan turvalisi makseid!',
                'ru' => 'Я люблю безопасные платежи!',
                'lv' => 'Man patīk droši maksājumi!',
                'lt' => 'Aš mėgstu saugius mokėjimus!',
            ],
            [
                'en' => 'Digital wallet is amazing!',
                'et' => 'Digitaalne rahakott on hämmastav!',
                'ru' => 'Цифровой кошелек - это потрясающе!',
                'lv' => 'Digitālais maks ir lielisks!',
                'lt' => 'Skaitmeninė piniginė yra nuostabi!',
            ],
            [
                'en' => 'SafePocket rocks!',
                'et' => 'SafePocket rokib!',
                'ru' => 'SafePocket рулит!',
                'lv' => 'SafePocket ir foršs!',
                'lt' => 'SafePocket valdo!',
            ],
            [
                'en' => 'Secure transactions for everyone!',
                'et' => 'Turvalised tehingud kõigile!',
                'ru' => 'Безопасные сделки для всех!',
                'lv' => 'Droši darījumi visiem!',
                'lt' => 'Saugūs sandoriai visiems!',
            ],
        ];

        // Get all languages
        $languages = Language::all()->keyBy('key');

        // Create each sentence with its translations
        foreach ($sentencesData as $index => $sentenceTranslations) {
            // Create the main KYC sentence with English as default
            $kycSentence = KycSentence::create([
                'sentence' => $sentenceTranslations['en'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);

            // Create translations for each language
            foreach ($sentenceTranslations as $languageKey => $translatedSentence) {
                if (isset($languages[$languageKey])) {
                    KycSentenceTranslation::create([
                        'kyc_sentence_id' => $kycSentence->id,
                        'language_id' => $languages[$languageKey]->id,
                        'sentence' => $translatedSentence,
                    ]);
                }
            }
        }

        $this->command->info('KYC sentences seeded successfully!');
    }
}
