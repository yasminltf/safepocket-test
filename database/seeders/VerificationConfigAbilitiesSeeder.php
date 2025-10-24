<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\VerificationConfig;
use App\Models\VerificationConfigAbility;
use Illuminate\Database\Seeder;

class VerificationConfigAbilitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all languages
        $languages = Language::isActive()->get();

        // Define abilities for each level in all languages
        $abilities = [
            'starter' => [
                'en' => [
                    'Joining In Buying And Selling Transactions',
                    'Create Sales Transaction',
                    'The Wallet Amount Cannot Be Withdrawn.',
                    'Maximum One Open Transaction',
                    'Maximum Transaction Amount 500 Euros'
                ],
                'et' => [
                    'Ostu- ja müügitehingutega liitumine',
                    'Loo müügitehing',
                    'Rahakoti summat ei saa välja võtta.',
                    'Maksimaalselt üks avatud tehing',
                    'Maksimaalne tehingu summa 500 eurot'
                ],
                'ru' => [
                    'Участие в сделках покупки и продажи',
                    'Создание сделки продажи',
                    'Сумма с кошелька не может быть выведена.',
                    'Максимум одна открытая сделка',
                    'Максимальная сумма сделки 500 евро'
                ],
                'lv' => [
                    'Pievienošanās pirkšanas un pārdošanas darījumiem',
                    'Izveidot pārdošanas darījumu',
                    'Maka summu nevar izņemt.',
                    'Maksimāli viens atvērts darījums',
                    'Maksimālā darījuma summa 500 eiro'
                ],
                'lt' => [
                    'Prisijungimas prie pirkimo ir pardavimo sandorių',
                    'Sukurti pardavimo sandorį',
                    'Piniginės suma negali būti išimta.',
                    'Maksimalus vienas atidarytas sandoris',
                    'Maksimali sandorio suma 500 eurų'
                ]
            ],
            'intermediate' => [
                'en' => [
                    'Joining In Buying And Selling Transactions',
                    'Create Sales Transaction',
                    'The Wallet Amount Cannot Be Withdrawn.',
                    'Maximum One Open Transaction',
                    'Maximum Transaction Amount 1000 Euros'
                ],
                'et' => [
                    'Ostu- ja müügitehingutega liitumine',
                    'Loo müügitehing',
                    'Rahakoti summat ei saa välja võtta.',
                    'Maksimaalselt üks avatud tehing',
                    'Maksimaalne tehingu summa 1000 eurot'
                ],
                'ru' => [
                    'Участие в сделках покупки и продажи',
                    'Создание сделки продажи',
                    'Сумма с кошелька не может быть выведена.',
                    'Максимум одна открытая сделка',
                    'Максимальная сумма сделки 1000 евро'
                ],
                'lv' => [
                    'Pievienošanās pirkšanas un pārdošanas darījumiem',
                    'Izveidot pārdošanas darījumu',
                    'Maka summu nevar izņemt.',
                    'Maksimāli viens atvērts darījums',
                    'Maksimālā darījuma summa 1000 eiro'
                ],
                'lt' => [
                    'Prisijungimas prie pirkimo ir pardavimo sandorių',
                    'Sukurti pardavimo sandorį',
                    'Piniginės suma negali būti išimta.',
                    'Maksimalus vienas atidarytas sandoris',
                    'Maksimali sandorio suma 1000 eurų'
                ]
            ],
            'advanced' => [
                'en' => [
                    'Joining In Buying And Selling Transactions',
                    'Create Sales Transaction',
                    'Can Withdraw Funds',
                    'Unlimited Open Transactions',
                    'Maximum Transaction Amount 5000 Euros'
                ],
                'et' => [
                    'Ostu- ja müügitehingutega liitumine',
                    'Loo müügitehing',
                    'Saab raha välja võtta',
                    'Piiramatud avatud tehingud',
                    'Maksimaalne tehingu summa 5000 eurot'
                ],
                'ru' => [
                    'Участие в сделках покупки и продажи',
                    'Создание сделки продажи',
                    'Может выводить средства',
                    'Неограниченное количество открытых сделок',
                    'Максимальная сумма сделки 5000 евро'
                ],
                'lv' => [
                    'Pievienošanās pirkšanas un pārdošanas darījumiem',
                    'Izveidot pārdošanas darījumu',
                    'Var izņemt līdzekļus',
                    'Neierobežoti atvērti darījumi',
                    'Maksimālā darījuma summa 5000 eiro'
                ],
                'lt' => [
                    'Prisijungimas prie pirkimo ir pardavimo sandorių',
                    'Sukurti pardavimo sandorį',
                    'Gali išsiimti lėšas',
                    'Neribotas atidarytas sandoris',
                    'Maksimali sandorio suma 5000 eurų'
                ]
            ],
            'trusted_merchant' => [
                'en' => [
                    'Joining In Buying And Selling Transactions',
                    'Create Sales Transaction',
                    'Can Withdraw Funds',
                    'Unlimited Open Transactions',
                    'Maximum Transaction Amount 10000 Euros',
                    'Lower Commission Rate'
                ],
                'et' => [
                    'Ostu- ja müügitehingutega liitumine',
                    'Loo müügitehing',
                    'Saab raha välja võtta',
                    'Piiramatud avatud tehingud',
                    'Maksimaalne tehingu summa 10000 eurot',
                    'Madalam komisjonitasu määr'
                ],
                'ru' => [
                    'Участие в сделках покупки и продажи',
                    'Создание сделки продажи',
                    'Может выводить средства',
                    'Неограниченное количество открытых сделок',
                    'Максимальная сумма сделки 10000 евро',
                    'Более низкая комиссия'
                ],
                'lv' => [
                    'Pievienošanās pirkšanas un pārdošanas darījumiem',
                    'Izveidot pārdošanas darījumu',
                    'Var izņemt līdzekļus',
                    'Neierobežoti atvērti darījumi',
                    'Maksimālā darījuma summa 10000 eiro',
                    'Zemāka komisijas maksa'
                ],
                'lt' => [
                    'Prisijungimas prie pirkimo ir pardavimo sandorių',
                    'Sukurti pardavimo sandorį',
                    'Gali išsiimti lėšas',
                    'Neribotas atidarytas sandoris',
                    'Maksimali sandorio suma 10000 eurų',
                    'Mažesnė komisinio mokesčio norma'
                ]
            ]
        ];

        // Get all verification configs
        $configs = VerificationConfig::all();

        foreach ($configs as $config) {
            // Skip if level doesn't have abilities defined
            if (!isset($abilities[$config->level])) {
                continue;
            }

            $levelAbilities = $abilities[$config->level];

            foreach ($languages as $language) {
                // Skip if language doesn't have translations for this level
                if (!isset($levelAbilities[$language->key])) {
                    continue;
                }

                $translatedAbilities = $levelAbilities[$language->key];

                // Delete existing abilities for this config and language to avoid duplicates
                VerificationConfigAbility::where('verification_config_id', $config->id)
                    ->where('language_id', $language->id)
                    ->delete();

                // Create abilities for this config and language
                foreach ($translatedAbilities as $index => $ability) {
                    VerificationConfigAbility::create([
                        'verification_config_id' => $config->id,
                        'language_id' => $language->id,
                        'ability' => $ability,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        $this->command->info('Verification config abilities seeded successfully!');
    }
}
