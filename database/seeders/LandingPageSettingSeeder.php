<?php

namespace Database\Seeders;

use App\Models\LandingPageSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Pest\Laravel\get;

class LandingPageSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LandingPageSetting::firstOrCreate(
            [
                'id' => 1,
                'hero_section' => $this->getHeroDefaults(),
                'transaction_section' => $this->getTransactionDefaults(),
                'payment_section' => $this->getPaymentDefaults(),
                'features_section' => $this->getFeaturesDefaults(),
                'faq_section' => $this->getFaqDefaults(),
                'contact_section' => $this->getContactDefaults()
            ]
        );
    }

    private function getHeroDefaults(): array
    {
        return [
            'section_title' => [
                'en' => 'Real People. Real Deals. Real Safety.',
                'et' => 'Päris inimesed. Päris pakkumised. Päris turvalisus.',
                'ru' => 'Настоящие люди. Настоящие предложения. Настоящая безопасность.',
            ],
            'section_subtitle' => [
                'en' => 'With SafePocket.',
                'et' => 'SafePocketiga.',
                'ru' => 'С SafePocket.',
            ],
            'section_description' => [
                'en' => 'Verified users, secure payments, and built-in safety features so every trade is stress-free.',
                'et' => 'Kontrollitud kasutajad, turvalised maksed ja sisseehitatud turvafunktsioonid – et iga tehing kulgeks',
                'ru' => 'Проверенные пользователи, безопасные платежи и встроенные функции безопасности — чтобы каждая сделка проходила без стресса.'
            ],
            'slides' => [
                [
                    'icon' => '/images/landing/carousel/cash.svg',
                    'title' => [
                        'en' => 'Deal With Real People only on SafePocket',
                        'et' => 'Tee tehinguid ainult päris inimestega SafePocketis',
                        'ru' => 'Совершайте сделки только с настоящими людьми на SafePocket'
                    ],
                    'description' => [
                        'en' => 'Buy and Sell goods with Verified People, Not Marketplace Strangers.',
                        'et' => 'Osta ja müü kaupu ainult kontrollitud kasutajatega, mitte anonüümsete turuplatsi võõrastega.',
                        'ru' => 'Покупайте и продавайте товары только проверенным пользователям, а не незнакомцам с маркетплейса.'
                    ]
                ],
                [
                    'icon' => '/images/landing/carousel/safe.svg',
                    'title' => [
                        'en' => 'Funds Are Protected Until the Deal Is Done Right',
                        'et' => 'Raha on kaitstud kuni tehing on korrektselt tehtud',
                        'ru' => 'Средства защищены, пока сделка не будет завершена правильно'
                    ],
                    'description' => [
                        'en' => 'We hold the money in SafePocket escrow and release it once both sides are satisfied.',
                        'et' => 'Hoiame raha SafePocketi deposiidis ja vabastame selle alles siis, kui mõlemad pooled on rahul.',
                        'ru' => 'Мы держим деньги в эскроу SafePocket и переводим их только после подтверждения обеих сторон.'
                    ]
                ],
                [
                    'icon' => '/images/landing/carousel/calculator.svg',
                    'title' => [
                        'en' => 'Smooth. Safe. Start to Finish',
                        'et' => 'Sujuv. Turvaline. Algusest lõpuni.',
                        'ru' => 'Плавно. Безопасно. От начала до конца.'
                    ],
                    'description' => [
                        'en' => 'From payment to delivery, SafePocket keeps the process smooth and safe.',
                        'et' => 'Maksest kohaletoimetamiseni – SafePocket tagab sujuva ja turvalise tehingu igal sammul.',
                        'ru' => 'От оплаты до доставки — SafePocket делает процесс простым и безопасным.'
                    ]
                ]
            ]
        ];
    }

    private function getTransactionDefaults(): array
    {
        return [
            'section_title' => [
                'en' => 'A Secure and Transparent Way to Buy and Sell Goods Online',
                'et' => 'Turvaline ja läbipaistev viis kaupade ostmiseks ja müümiseks veebis',
                'ru' => 'Безопасный и прозрачный способ покупки и продажи товаров онлайн.',
            ],
            'section_description' => [
                'en' => 'With SafePocket, your funds are held in trust until both buyer and seller are fully protected — no scams, no risks.',
                'et' => 'SafePocketiga on teie raha usaldusisiku hoole all, kuni nii ostja kui ka müüja on täielikult kaitstud - ei petuskeeme, ei riske.',
                'ru' => 'С SafePocket ваши средства находятся под защитой до тех пор, пока и покупатель, и продавец не будут полностью защищены — никаких мошенничеств, никаких рисков.',
            ],
            'boxes' => [
                [
                    'icon' => '/images/landing/steps/handshake.svg',
                    'title' => [
                        'en' => 'Buyer and Seller Agree on the Deal',
                        'et' => 'Ostja ja müüja lepivad tehingus kokku',
                        'ru' => 'Покупатель и продавец договариваются о сделке',
                    ],
                    'description' => [
                        'en' => 'Both sides confirm the price, item details, and any delivery terms.',
                        'et' => 'Mõlemad pooled kinnitavad hinna, kauba üksikasjad ja tarnetingimused.',
                        'ru' => 'Обе стороны подтверждают цену, детали товара и условия доставки.',
                    ],
                ],
                [
                    'icon' => '/images/landing/steps/payment.svg',
                    'title' => [
                        'en' => 'Buyer Sends Payment to SafePocket',
                        'et' => 'Ostja kannab makse SafePocketi',
                        'ru' => 'Покупатель отправляет платёж в SafePocket',
                    ],
                    'description' => [
                        'en' => 'The buyer pays securely through SafePocket. Funds are held until delivery is confirmed.',
                        'et' => 'Ostja maksab turvaliselt SafePocketi kaudu. Raha hoitakse kinni kuni tarne kinnitamiseni.',
                        'ru' => 'Покупатель оплачивает безопасно через SafePocket. Средства замораживаются до подтверждения доставки.',
                    ],
                ],
                [
                    'icon' => '/images/landing/steps/delivery.svg',
                    'title' => [
                        'en' => 'Seller Ships the Item',
                        'et' => 'Müüja saadab kauba',
                        'ru' => 'Продавец отправляет товар',
                    ],
                    'description' => [
                        'en' => 'Once payment is confirmed, the seller proceeds with delivery.',
                        'et' => 'Kui makse on kinnitatud, saadab müüja kauba välja.',
                        'ru' => 'После подтверждения оплаты продавец отправляет товар.',
                    ],
                ],
                [
                    'icon' => '/images/landing/steps/approve.svg',
                    'title' => [
                        'en' => 'Buyer Confirms Delivery',
                        'et' => 'Ostja kinnitab kauba kättesaamise',
                        'ru' => 'Покупатель подтверждает получение',
                    ],
                    'description' => [
                        'en' => 'The buyer checks the item and approves it if everything is as agreed.',
                        'et' => 'Ostja kontrollib kauba vastavust kokkulepitule ja kinnitab tehingu.',
                        'ru' => 'Покупатель проверяет товар и подтверждает, если всё в порядке.',
                    ],
                ],
                [
                    'icon' => '/images/landing/steps/release.svg',
                    'title' => [
                        'en' => 'SafePocket Releases Payment to the Seller',
                        'et' => 'SafePocket vabastab makse müüjale',
                        'ru' => 'SafePocket переводит платёж продавцу',
                    ],
                    'description' => [
                        'en' => 'Once approved, SafePocket instantly transfers the payment to the seller.',
                        'et' => 'Pärast kinnitamist kannab SafePocket raha koheselt müüjale edasi.',
                        'ru' => 'После подтверждения SafePocket сразу переводит деньги продавцу.',
                    ],
                ],
            ],
        ];
    }

    private function getPaymentDefaults(): array
    {
        return [
            'main_card' => [
                'icon' => '/images/landing/payment-methods/password.svg',
                'title' => [
                    'en' => 'Multiple Secure Payment Options for Every Transaction',
                    'et' => 'Mitmed turvalised makseviisid iga tehingu jaoks',
                    'ru' => 'Несколько безопасных способов оплаты для каждой сделки',
                ],
                'description' => [
                    'en' => 'Choose how you want to pay. All methods are encrypted, verified, and protected by SafePocket. Whether you\'re a buyer or a seller, you\'re always in control.',
                    'et' => 'Vali ise, kuidas soovid maksta. Kõik meetodid on krüpteeritud, kontrollitud ja SafePocketi poolt kaitstud. Olenemata sellest, kas oled ostja või müüja – kontroll on alati sinu käes.',
                    'ru' => 'Выберите удобный для вас способ оплаты. Все методы зашифрованы, проверены и защищены системой SafePocket. Вы — покупатель или продавец — всегда контролируете процесс.',
                ],
            ],
            'top_card' => [
                'icon' => '/images/landing/payment-methods/visa.svg',
                'title' => [
                    'en' => 'Visa/Mastercard',
                    'et' => 'Visa/Mastercard',
                    'ru' => 'Visa/Mastercard',
                ],
                'description' => [
                    'en' => 'Pay instantly with your credit or debit card through our secure gateway.',
                    'et' => 'Maksa kiiresti ja turvaliselt oma krediit- või deebetkaardiga.',
                    'ru' => 'Мгновенная оплата с помощью кредитной или дебетовой карты через наш защищённый шлюз.',
                ],
            ],
            'middle_card' => [
                'icon' => '/images/landing/payment-methods/invoice.svg',
                'title' => [
                    'en' => 'Payment By Invoice',
                    'et' => 'Arve alusel maksmine',
                    'ru' => 'Оплата по счёту',
                ],
                'description' => [
                    'en' => 'Receive a detailed invoice and pay via direct bank transfer.',
                    'et' => 'Saad üksikasjaliku arve ja maksad otse oma pangast.',
                    'ru' => 'Получите подробный счёт и оплатите через прямой банковский перевод.',
                ],
            ],
            'bottom_card' => [
                'icon' => '/images/landing/payment-methods/payment.svg',
                'title' => [
                    'en' => 'Online Banking',
                    'et' => 'Pangalingi kaudu maksmine',
                    'ru' => 'Интернет-банкинг',
                ],
                'description' => [
                    'en' => 'Use your local bank to make secure payments directly.',
                    'et' => 'Kasuta oma kodupanka turvaliseks otsemakseks.',
                    'ru' => 'Оплачивайте напрямую через свой местный банк.',
                ],
            ],
        ];
    }

    private function getFeaturesDefaults(): array
    {
        return [
            'main_card' => [
                'icon' => '/images/landing/features/hand-safe.svg',
                'title' => [
                    'en' => 'features',
                    'et' => 'features',
                    'ru' => 'features',
                ],
                'description' => [
                    'en' => 'From identity verification to secure payments and dispute handling, SafePocket has everything built in.',
                    'et' => 'Alates isikutuvastusest kuni turvaliste maksete ja vaidluste lahendamiseni – SafePocketis on kõik vajalik sisseehitatud.',
                    'ru' => 'От верификации личности до безопасных платежей и разрешения споров — всё встроено в SafePocket.',
                ],
            ],
            'wallet_card' => [
                'fund_value' => '45654654',
                'title' => [
                    'en' => 'wallet',
                    'et' => 'rahakott',
                    'ru' => 'кошелёк',
                ],
                'description' => [
                    'en' => 'Hold, send, and withdraw funds with full control. Your money stays safe until the deal is complete.',
                    'et' => 'Hoia, saada ja võta raha välja täieliku kontrolliga. Sinu raha on turvaliselt hoitud kuni tehingu lõpuni.',
                    'ru' => 'Храните, отправляйте и выводите средства с полным контролем. Ваши деньги в безопасности до завершения сделки.',
                ],
            ],
            'chat_card' => [
                'title' => [
                    'en' => 'chat',
                    'et' => 'vestlus',
                    'ru' => 'чат',
                ],
                'description' => [
                    'en' => 'desc',
                    'et' => 'desc',
                    'ru' => 'desc',
                ],
                'user1_name' => [
                    'en' => 'hamed',
                    'et' => 'hamed',
                    'ru' => 'hamed',
                ],
                'user1_message' => [
                    'en' => 'Hi Krista, I’ve completed the payment. Can you ship it today?',
                    'et' => 'Tere, Krista. Olen makse teinud. Kas saadaksid täna kauba teele?',
                    'ru' => 'Привет, Криста. Я завершил оплату. Можешь отправить сегодня?',
                ],
                'user2_name' => [
                    'en' => 'krista',
                    'et' => 'krista',
                    'ru' => 'krista',
                ],
                'user2_message' => [
                    'en' => 'Yes, shipping it out now. You’ll get the tracking code shortly.',
                    'et' => 'Jah, panen selle kohe teele. Saad varsti jälgimiskoodi.',
                    'ru' => 'Да, уже отправляю. Скоро получишь трек-номер.',
                ],
            ],
        ];
    }

    private function getFaqDefaults(): array
    {
        return [
            'main_card' => [
            'file' => '/images/landing/explainer_video.mp4',
                'title' => [
                    'en' => 'faq',
                    'et' => 'faq',
                    'ru' => 'faq',
                ],
                'description' => [
                    'en' => 'faq',
                    'et' => 'faq',
                    'ru' => 'faq',
                ],
            ],
            'faqs' => [
                [
                    'question' => [
                        'en' => 'How does SafePocket ensure transaction security?',
                        'et' => 'Kuidas tagab SafePocket tehingu turvalisuse?',
                        'ru' => 'Как SafePocket обеспечивает безопасность сделки?',
                    ],
                    'answer' => [
                        'en' => 'SafePocket acts as a secure intermediary, holding the buyer’s payment in escrow until the transaction is completed. Once the payment is confirmed, the seller is notified and can safely ship the item. The funds will not be released to the seller until the buyer confirms receipt and satisfaction. In case of any dispute, our team reviews both sides’ evidence and makes a fair decision.',
                        'et' => 'SafePocket toimib usaldusväärse vahendajana – ostja makse hoitakse deponeerituna seni, kuni tehing on lõpule viidud. Kui makse on kinnitatud, saab müüja teavituse ning võib kauba turvaliselt teele panna. Raha vabastatakse alles pärast seda, kui ostja on kauba kätte saanud ja rahulolu kinnitanud. Vaidluse korral hindab meie meeskond mõlema poole esitatud tõendeid ja teeb õiglaselt otsuse.',
                        'ru' => 'SafePocket выступает в роли надёжного посредника — платёж покупателя удерживается на эскроу-счёте до завершения сделки. После подтверждения оплаты продавец получает уведомление и может безопасно отправить товар. Средства переводятся продавцу только после того, как покупатель подтвердит получение и удовлетворение. В случае спора наша команда анализирует доказательства обеих сторон и выносит справедливое решение.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What happens if a dispute arises between buyer and seller?',
                        'et' => 'Mis juhtub, kui ostja ja müüja vahel tekib vaidlus?',
                        'ru' => 'Что делать, если между покупателем и продавцом возникает спор?',
                    ],
                    'answer' => [
                        'en' => 'Each transaction includes the option to open a dispute. If any issue occurs, either party can submit evidence to SafePocket. Our dispute resolution team steps in, reviews the case, and resolves the conflict fairly and professionally.',
                        'et' => 'Iga tehingu juures on võimalik alustada vaidlust. Probleemi korral saab kumbki pool esitada oma tõendid SafePocketile. Meie vaidluste lahendamise meeskond analüüsib juhtumit ja lahendab selle õiglaselt ja professionaalselt.',
                        'ru' => 'В каждой сделке доступна функция подачи спора. Любая сторона может предоставить доказательства. Команда по разрешению споров SafePocket рассматривает дело и решает вопрос профессионально и беспристрастно.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How are payments made and received via SafePocket?',
                        'et' => 'Kuidas toimuvad maksed SafePocketi kaudu?',
                        'ru' => 'Как осуществляется оплата и получение денег через SafePocket?',
                    ],
                    'answer' => [
                        'en' => 'Buyers can pay using bank links, European debit/credit cards, or via account-to-account transfer by topping up their SafePocket balance. Once the deal is completed, the seller can withdraw the funds to their personal bank account.',
                        'et' => 'Ostjad saavad maksta pangalingi, Euroopa deebet-/krediitkaardi või konto-kontole ülekande kaudu (laadides SafePocketi saldot). Kui tehing on lõpetatud, saab müüja raha kanda oma isiklikule pangakontole.',
                        'ru' => 'Покупатели могут оплачивать через банковские ссылки, европейские дебетовые/кредитные карты или переводом с пополнением баланса SafePocket. После завершения сделки продавец может вывести средства на свой банковский счёт.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Does SafePocket charge a fee?',
                        'et' => 'Kas SafePocket võtab tasu?',
                        'ru' => 'Взимает ли SafePocket комиссию?',
                    ],
                    'answer' => [
                        'en' => 'Yes, SafePocket charges a small fee based on the total transaction value. This fee covers the cost of secure payment handling, identity verification, and dispute resolution. All fees are shown transparently at the start of the transaction.',
                        'et' => 'Jah, SafePocket võtab väikese teenustasu, mis sõltub tehingu koguväärtusest. See katab turvalise maksetöötluse, isikutuvastuse ja vaidluste lahendamise kulud. Kõik tasud on tehingu alguses selgelt välja toodud.',
                        'ru' => 'Да, SafePocket взимает небольшую комиссию, основанную на общей сумме сделки. Это покрывает расходы на безопасную обработку платежей, верификацию личности и решение споров. Все комиссии отображаются прозрачно в начале сделки.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How do I know the other party is real and verified?',
                        'et' => 'Kuidas ma tean, et teine osapool on päris ja kontrollitud?',
                        'ru' => 'Как я узнаю, что другой участник настоящая и проверенная личность?',
                    ],
                    'answer' => [
                        'en' => 'You’re dealing with real individuals. All users on SafePocket must complete identity verification before any transaction. This prevents fraudsters from using fake accounts and ensures that legal action can be taken if necessary. SafePocket is designed to be a secure space for legitimate users and a barrier for scammers.',
                        'et' => 'SafePocketis suhtled päris inimestega. Kõik kasutajad peavad enne tehingu tegemist läbima isikutuvastuse. See välistab petturid ja võimaldab vajadusel võtta seaduslikke meetmeid. SafePocket loob turvalise keskkonna ausatele kasutajatele.',
                        'ru' => 'Вы работаете с реальными людьми. Все пользователи должны пройти обязательную верификацию личности до начала сделок. Это исключает мошенников и позволяет применять юридические меры при необходимости. SafePocket — это безопасное пространство для настоящих пользователей.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What kind of transactions is SafePocket ideal for?',
                        'et' => 'Millisteks tehinguteks on SafePocket sobilik?',
                        'ru' => 'Для каких сделок SafePocket подходит лучше всего?',
                    ],
                    'answer' => [
                        'en' => 'SafePocket is designed for peer-to-peer transactions, especially for physical item sales on platforms like Facebook Marketplace. It adds a critical layer of trust and security where buyers and sellers don’t personally know each other.',
                        'et' => 'SafePocket sobib ideaalselt üksikisikute vahelisteks tehinguteks, eriti füüsiliste esemete müügiks (nt Facebook Marketplace\'is). See lisab vajaliku turvakihi olukorras, kus pooled ei tunne teineteist isiklikult.',
                        'ru' => 'SafePocket идеально подходит для сделок между частными лицами, особенно при продаже физических товаров на платформах типа Facebook Marketplace. Это добавляет уровень доверия и защиты, когда стороны лично друг друга не знают.',
                    ],
                ],
            ],
        ];
    }

    private function getContactDefaults(): array
    {
        return [
            "title" => [
                "en" => 'contact',
                "et" => 'contact',
                "ru" => 'contact',
            ],
            "description" => [
                "en" => 'contact',
                "et" => 'contact',
                "ru" => 'contact',
            ],
            "phone_number" => '6549879798',
            "email" => 'fdsfsdf8sd7f8sdf7s',
            "address" => 'Tedre tn 27-35 Tallinn Harjumaa 11311',
            "socials" => [
                [
                    "icon" => '',
                    "link" => 'instagram.com',
                ]
            ],
        ];
    }
}