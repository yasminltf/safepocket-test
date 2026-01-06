<script setup>
import {ref, onMounted, onUnmounted, watch, computed} from 'vue';
import {Link, usePage} from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import { Teleport } from 'vue';
import enLang from '@/lang/en.js';
import etLang from '@/lang/et.js';
import ruLang from '@/lang/ru.js';
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

const currentSlide = ref(0);
const animationState = ref('initial'); // 'initial', 'hands-entering', 'hands-meeting', 'hands-aside', 'content-visible'
const isMobileMenuOpen = ref(false);

const languages = {
    'en': '🇺🇸 English',
    'et': '🇪🇪 Estonian',
    'ru': '🇷🇺 Russian'
};

const currentLanguage = ref(localStorage.getItem('language') || 'en');

const getLang = () => {
    switch (currentLanguage.value)
    {
        case 'et': return etLang;
        case 'ru': return ruLang;
        default: return enLang;
    }
};

const lang = ref(getLang());

// Update language when currentLanguage changes
watch(currentLanguage, (newLang) => {
    localStorage.setItem('language', newLang);
    lang.value = getLang();
});

// Function to select language
const selectLanguage = (langCode) => {
    currentLanguage.value = langCode;
};

// FAQ Data
const EnFaqItems = ref([
    {
        id: 1,
        question: 'Are there any limits on the ability to withdraw from the wallet?',
        answer: 'No. You can withdraw any amount you have in your wallet at any time.',
        isOpen: true
    },
    {
        id: 2,
        question: 'Should payment for transactions be made only through wallets?',
        answer: 'No, we offer multiple payment methods including credit cards, bank transfers, and digital wallets for maximum flexibility.',
        isOpen: false
    },
    {
        id: 3,
        question: 'What is the transaction limit for user accounts?',
        answer: 'Transaction limits vary based on account verification level and user history. Contact support for specific details.',
        isOpen: false
    },
    {
        id: 4,
        question: 'In what cases is it possible to cancel the transaction?',
        answer: 'Transactions can be cancelled before the seller confirms shipment or service delivery.',
        isOpen: false
    },
    {
        id: 5,
        question: 'Should payment for transactions be made only through wallets?',
        answer: 'No, multiple payment options are available including direct bank transfers and credit cards.',
        isOpen: false
    },
    {
        id: 6,
        question: 'What user levels are defined?',
        answer: 'We have Basic, Verified, and Premium user levels, each with different benefits and transaction limits.',
        isOpen: false
    }
]);

// FAQ Data
const RuFaqItems = ref(
    [
        {
            id: 1,
            question: 'Есть ли ограничения на вывод средств из кошелька?',
            answer: 'Нет. Вы можете вывести любую сумму из вашего кошелька в любое время.',
            isOpen: true
        },
        {
            id: 2,
            question: 'Должна ли оплата транзакций производиться только через кошельки?',
            answer: 'Нет, мы предлагаем несколько способов оплаты, включая кредитные карты, банковские переводы и цифровые кошельки для максимальной гибкости.',
            isOpen: false
        },
        {
            id: 3,
            question: 'Каков лимит транзакций для пользовательских аккаунтов?',
            answer: 'Лимиты транзакций зависят от уровня верификации аккаунта и истории пользователя. Для уточнения деталей обратитесь в поддержку.',
            isOpen: false
        },
        {
            id: 4,
            question: 'В каких случаях можно отменить транзакцию?',
            answer: 'Транзакции можно отменить до того, как продавец подтвердит отправку товара или оказание услуги.',
            isOpen: false
        },
        {
            id: 5,
            question: 'Должна ли оплата транзакций производиться только через кошельки?',
            answer: 'Нет, доступно несколько способов оплаты, включая прямые банковские переводы и кредитные карты.',
            isOpen: false
        },
        {
            id: 6,
            question: 'Какие уровни пользователей определены?',
            answer: 'У нас есть уровни пользователей: Базовый, Верифицированный и Премиум, каждый с разными преимуществами и лимитами транзакций.',
            isOpen: false
        }
    ]
);

// FAQ Data
const EtFaqItems = ref(
    [
        {
            id: 1,
            question: 'Kas rahakotist raha väljavõtmisele on piiranguid?',
            answer: 'Ei. Saate välja võtta mis tahes summa oma rahakotist igal ajal.',
            isOpen: true
        },
        {
            id: 2,
            question: 'Kas tehingute eest tuleb maksta ainult rahakottide kaudu?',
            answer: 'Ei, pakume mitut makseviisi, sealhulgas krediitkaarte, pangaülekandeid ja digitaalseid rahakotte maksimaalse paindlikkuse saavutamiseks.',
            isOpen: false
        },
        {
            id: 3,
            question: 'Millised on kasutajakontode tehingupiirangud?',
            answer: 'Tehingupiirangud sõltuvad konto verifitseerimistasemest ja kasutaja ajaloost. Konkreetsete detailide saamiseks võtke ühendust klienditoega.',
            isOpen: false
        },
        {
            id: 4,
            question: 'Millistel juhtudel on tehingu tühistamine võimalik?',
            answer: 'Tehinguid saab tühistada enne, kui müüja kinnitab kauba saatmise või teenuse osutamise.',
            isOpen: false
        },
        {
            id: 5,
            question: 'Kas tehingute eest tuleb maksta ainult rahakottide kaudu?',
            answer: 'Ei, saadaval on mitu makseviisi, sealhulgas otsepangaülekanded ja krediitkaardid.',
            isOpen: false
        },
        {
            id: 6,
            question: 'Millised kasutajatasemed on määratletud?',
            answer: 'Meil on kasutajatasemed: Algne, Kinnitatud ja Premium, igaühel erinevad eelised ja tehingupiirangud.',
            isOpen: false
        }
    ]
);

let faqItems = currentLanguage.value === 'et' ? EtFaqItems : (currentLanguage.value === 'ru' ? RuFaqItems : EnFaqItems);

watch(currentLanguage, (newLang) => {
    faqItems = newLang === 'et' ? EtFaqItems : (newLang === 'ru' ? RuFaqItems : EnFaqItems);
});

const toggleFaq = (faqItem) => {
    faqItem.isOpen = !faqItem.isOpen;
};

const EnSlides = [
    {
        title: 'Successful Experience.',
        description: 'With Safepocket, Every Transaction Is A Successful Experience.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Secure Transactions',
        description: 'Your transactions are protected with our escrow service.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Easy Process',
        description: 'Simple and straightforward transaction process.',
        icon: '/images/landing/carousel/calculator.svg'
    }
];

const EnTransactionSteps = [
    {
        id: 1,
        title: 'Buyer And Seller Agree To Terms',
        description: 'The buyer and seller must first confirm the transaction created.',
        icon: '/images/landing/steps/handshake.svg'
    },
    {
        id: 2,
        title: 'Buyer Submits Payment',
        description: 'The buyer must pay the amount agreed upon in the transaction.',
        icon: '/images/landing/steps/payment.svg'
    },
    {
        id: 3,
        title: 'Seller Delivers Goods Or Service To Buyer',
        description: 'Either the buyer or the seller can create the transaction.',
        icon: '/images/landing/steps/delivery.svg'
    },
    {
        id: 4,
        title: 'Buyer Approves Goods Or Services',
        description: 'The seller must ship the order after payment.',
        icon: '/images/landing/steps/approve.svg'
    },
    {
        id: 5,
        title: 'SafePocket Releases Payment To Seller',
        description: 'The seller must ship the order after payment.',
        icon: '/images/landing/steps/release.svg'
    }
];

const EnPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Pay securely with your credit or debit card through our encrypted payment gateway.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Payment By Invoice',
        description: 'Receive a detailed invoice and pay through bank transfer or other methods.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Online Banking',
        description: 'Connect directly with your bank for seamless and secure transactions.',
        icon: '/images/landing/payment/bank.svg'
    }
];

const EnFeatures = [
    {
        id: 1,
        title: 'Secure Escrow Service',
        description: 'Your money is held securely until both parties are satisfied with the transaction.',
        icon: 'shield-tick',
        color: '#8C52FF'
    },
    {
        id: 2,
        title: 'Fast & Easy Process',
        description: 'Complete your transactions quickly with our streamlined process.',
        icon: 'timer-1',
        color: '#00D632'
    },
    {
        id: 3,
        title: 'Multiple Payment Options',
        description: 'Choose from various payment methods that suit your needs.',
        icon: 'card-pos',
        color: '#8C52FF'
    },
    {
        id: 4,
        title: 'Buyer Protection',
        description: 'Shop with confidence knowing your purchase is protected.',
        icon: 'shield-security',
        color: '#00D632'
    },
    {
        id: 5,
        title: 'Seller Protection',
        description: 'Sell safely with guaranteed payment upon delivery.',
        icon: 'verify',
        color: '#8C52FF'
    },
    {
        id: 6,
        title: '24/7 Support',
        description: 'Get help anytime with our dedicated support team.',
        icon: 'headphone',
        color: '#00D632'
    }
];

const EtSlides = [
    {
        title: 'Edukas kogemus',
        description: 'Safepocketiga on iga tehing edukas kogemus.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Turvalised tehingud',
        description: 'Teie tehingud on kaitstud meie eskrooteenusega.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Lihtne protsess',
        description: 'Lihtne ja arusaadav tehinguprotsess.',
        icon: '/images/landing/carousel/calculator.svg'
    }
];

const EtTransactionSteps = [
    {
        id: 1,
        title: 'Ostja ja müüja lepivad tingimustes kokku',
        description: 'Ostja ja müüja peavad esmalt kinnitama loodud tehingu.',
        icon: '/images/landing/steps/handshake.svg'
    },
    {
        id: 2,
        title: 'Ostja teostab makse',
        description: 'Ostja peab maksma tehingus kokku lepitud summa.',
        icon: '/images/landing/steps/payment.svg'
    },
    {
        id: 3,
        title: 'Müüja tarnib kauba või teenuse ostjale',
        description: 'Tehingu võib luua nii ostja kui müüja.',
        icon: '/images/landing/steps/delivery.svg'
    },
    {
        id: 4,
        title: 'Ostja kinnitab kauba või teenuse vastuvõtmise',
        description: 'Müüja peab tellimuse saatma peale makset.',
        icon: '/images/landing/steps/approve.svg'
    },
    {
        id: 5,
        title: 'SafePocket vabastab makse müüjale',
        description: 'Müüja peab tellimuse saatma peale makset.',
        icon: '/images/landing/steps/release.svg'
    }
];

const EtPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Maksta turvaliselt oma krediit- või deebetkaardiga meie krüpteeritud maksevärava kaudu.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Arve järgi makse',
        description: 'Saage üksikasjalik arve ja makske pangaülekande või muude meetodite abil.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Internetipangandus',
        description: 'Ühenduge otse oma pangaga sujuvate ja turvaliste tehingute jaoks.',
        icon: '/images/landing/payment/bank.svg'
    }
];

const EtFeatures = [
    {
        id: 1,
        title: 'Turvaline eskrooteenus',
        description: 'Teie raha hoitakse turvaliselt kuni mõlemad pooled on tehinguga rahul.',
        icon: 'shield-tick',
        color: '#8C52FF'
    },
    {
        id: 2,
        title: 'Kiire ja lihtne protsess',
        description: 'Lõpetage oma tehingud kiiresti meie lihtsustatud protsessiga.',
        icon: 'timer-1',
        color: '#00D632'
    },
    {
        id: 3,
        title: 'Mitu makseviisi',
        description: 'Valige erinevate makseviiside hulgast, mis vastavad teie vajadustele.',
        icon: 'card-pos',
        color: '#8C52FF'
    },
    {
        id: 4,
        title: 'Ostja kaitse',
        description: 'Ostke kindlalt, teades, et teie ost on kaitstud.',
        icon: 'shield-security',
        color: '#00D632'
    },
    {
        id: 5,
        title: 'Müüja kaitse',
        description: 'Müüge turvaliselt, kui makse on kohaletoimetamisel garanteeritud.',
        icon: 'verify',
        color: '#8C52FF'
    },
    {
        id: 6,
        title: '24/7 tugi',
        description: 'Saage abi igal ajal meie spetsiaalse tugimeeskonna käest.',
        icon: 'headphone',
        color: '#00D632'
    }
];

const RuSlides = [
    {
        title: 'Успешный опыт',
        description: 'С Safepocket каждая транзакция - это успешный опыт.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Безопасные транзакции',
        description: 'Ваши транзакции защищены нашим эскроу-сервисом.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Простой процесс',
        description: 'Простой и понятный процесс проведения транзакций.',
        icon: '/images/landing/carousel/calculator.svg'
    }
];

const RuTransactionSteps = [
    {
        id: 1,
        title: 'Покупатель и продавец согласовывают условия',
        description: 'Покупатель и продавец должны сначала подтвердить созданную транзакцию.',
        icon: '/images/landing/steps/handshake.svg'
    },
    {
        id: 2,
        title: 'Покупатель осуществляет платеж',
        description: 'Покупатель должен оплатить согласованную в транзакции сумму.',
        icon: '/images/landing/steps/payment.svg'
    },
    {
        id: 3,
        title: 'Продавец доставляет товар или услугу покупателю',
        description: 'Транзакцию может создать как покупатель, так и продавец.',
        icon: '/images/landing/steps/delivery.svg'
    },
    {
        id: 4,
        title: 'Покупатель подтверждает получение товара или услуги',
        description: 'Продавец должен отправить заказ после оплаты.',
        icon: '/images/landing/steps/approve.svg'
    },
    {
        id: 5,
        title: 'SafePocket переводит средства продавцу',
        description: 'Продавец должен отправить заказ после оплаты.',
        icon: '/images/landing/steps/release.svg'
    }
];

const RuPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Безопасная оплата вашей кредитной или дебетовой картой через наш зашифрованный платежный шлюз.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Оплата по счету',
        description: 'Получите детализированный счет и оплатите через банковский перевод или другими способами.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Интернет-банкинг',
        description: 'Подключитесь напрямую к вашему банку для бесперебойных и безопасных транзакций.',
        icon: '/images/landing/payment/bank.svg'
    }
];

const RuFeatures = [
    {
        id: 1,
        title: 'Безопасный эскроу-сервис',
        description: 'Ваши деньги надежно хранятся до тех пор, пока обе стороны не будут удовлетворены сделкой.',
        icon: 'shield-tick',
        color: '#8C52FF'
    },
    {
        id: 2,
        title: 'Быстрый и простой процесс',
        description: 'Быстро завершайте транзакции с помощью нашего оптимизированного процесса.',
        icon: 'timer-1',
        color: '#00D632'
    },
    {
        id: 3,
        title: 'Несколько способов оплаты',
        description: 'Выберите из различных способов оплаты, которые соответствуют вашим потребностям.',
        icon: 'card-pos',
        color: '#8C52FF'
    },
    {
        id: 4,
        title: 'Защита покупателя',
        description: 'Покупайте с уверенностью, зная, что ваша покупка защищена.',
        icon: 'shield-security',
        color: '#00D632'
    },
    {
        id: 5,
        title: 'Защита продавца',
        description: 'Продавайте безопасно с гарантированной оплатой после доставки.',
        icon: 'verify',
        color: '#8C52FF'
    },
    {
        id: 6,
        title: 'Поддержка 24/7',
        description: 'Получайте помощь в любое время от нашей специальной службы поддержки.',
        icon: 'headphone',
        color: '#00D632'
    }
];


let slides = currentLanguage.value === 'et' ? EtSlides : (currentLanguage.value === 'ru' ? RuSlides : EnSlides);
let transactionSteps = currentLanguage.value === 'et' ? EtTransactionSteps : (currentLanguage.value === 'ru' ? RuTransactionSteps : EnTransactionSteps);
let paymentMethods = currentLanguage.value === 'et' ? EtPaymentMethods : (currentLanguage.value === 'ru' ? RuPaymentMethods : EnPaymentMethods);
let Features = currentLanguage.value === 'et' ? EtFeatures : (currentLanguage.value === 'ru' ? RuFeatures : EnFeatures);

watch(currentLanguage, (newLang) => {
    slides = newLang === 'et' ? EtSlides : (newLang === 'ru' ? RuSlides : EnSlides);
    transactionSteps = newLang === 'et' ? EtTransactionSteps : (newLang === 'ru' ? RuTransactionSteps : EnTransactionSteps);
    paymentMethods = newLang === 'et' ? EtPaymentMethods : (newLang === 'ru' ? RuPaymentMethods : EnPaymentMethods);
    Features = newLang === 'et' ? EtFeatures : (newLang === 'ru' ? RuFeatures : EnFeatures);
});

let carouselInterval;

onMounted(() => {

    // Start carousel
    carouselInterval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % slides.length;
    }, 5000);

    let scrollTimeout;
    let canHandsLoop;

    gsap.fromTo('.animate-fade-entrance', {opacity: 0}, {opacity: 1, duration: 2, ease: 'power3.in'});
    gsap.fromTo('.animate-slide-in-bottom', {y: '100%'}, {y: 0, duration: 2});
    gsap.fromTo('.left-hand', {x: '-100%'}, {x: 0, duration: 2});
    gsap.fromTo('.right-hand', {x: '100%'}, {x: 0, duration: 2});

    const shakeHandLeft = gsap.to(
        '.left-hand',
        {
            x: -120,
            y: -550,
            rotate: -35,
            repeat: -1,
            paused: true,
            duration: 5,
            yoyo: true
        }
    );

    const shakeHandRight = gsap.to(
        '.right-hand',
        {
            x: 50,
            y: 30,
            rotate: 15,
            repeat: -1,
            paused: true,
            duration: 5,
            yoyo: true
        }
    );

    let heroTimeLine = gsap.timeline(
        {
            scrollTrigger: {
                trigger: '#hero',
                start: 'top top',
                end: '3000vh',
                toggleActions: 'play pause resume reset',
                endTrigger: '#transaction-path',
                scrub: true,
                pin: true,
                anticipatePin: 1,
            },
        },
    );

    heroTimeLine.addLabel('hero')
        .to('.hero-section-bg', { borderRadius: 0, duration: 3, margin: 0 }, 'hero')
        .to('.navigation', { duration: 3, padding: 20 }, 'hero')
        .fromTo('.animate-fade-entrance', { y: 0 }, { y: '-1000%' }, 'hero')
        .fromTo('.animate-slide-in-bottom', { y: 0 }, { y: '1000%' }, 'hero')
        .fromTo('.left-hand', { scale: 1, x: 0 }, { scale: 2.5, x: 300, y: -250, duration: 2 }, 'hero')
        .fromTo('.right-hand', { scale: 1, x: 0 }, { scale: 2.5, x: -300, y: -250, duration: 2 }, 'hero')
        .fromTo(
            '.left-hand',
            {x: 300, y: -250},
            {scale: 1, y: -500, rotate: -30, x: -100, duration: 1, delay: 1, immediateRender: false},
            '>1'
        )
        .fromTo(
            '.right-hand',
            {x: -300, y: -250},
            {scale: 1, x: 30, y: 0, rotate: 0, duration: 1, immediateRender: false},
            '<'
        )
        .fromTo('#hero', { zIndex: 10 }, {opacity: 0, scale: 0.5, duration: 3, zIndex: 0}, '<1')
        .addLabel('transactionPath', '<0.5')
        .fromTo('.content-holder-rotate-animate', {opacity: 0}, {opacity: 1}, 'transactionPath')
        .fromTo(
            '.content-rotate-animate',
            {rotateX: 90},
            {
                rotateX: 0,
                duration: 2,
                onComplete: () => {
                    shakeHandLeft.play();
                    shakeHandRight.play();
                },
                onReverseComplete: () => {
                    shakeHandLeft.pause();
                    shakeHandRight.pause();
                }
            },
            'transactionPath'
        )
        .fromTo('#transaction-path', {zIndex: 9}, {zIndex: 11}, '>')
        .addLabel('paymentMethods', '>1')
        .to('.content-rotate-animate', {y: '100%', opacity: 0, duration: 2}, 'paymentMethods')
        .to(
            '.content-holder-rotate-animate',
            {
                opacity: 0,
                width: '30%',
                duration: 2,
                onStart: () => {
                    shakeHandLeft.pause();
                    shakeHandRight.pause();
                },
                onReverseComplete: () => {
                    shakeHandLeft.play();
                    shakeHandRight.play();
                }
            },
            '<'
        )
        .to('.left-hand', {x: '-100%', duration: 1}, '<')
        .to('.right-hand', {x: '100%', duration: 1}, '<')
        .fromTo('#payment-methods', {zIndex: 8, x: '1000%', opacity: 0}, {zIndex: 11, x: 0, opacity: 1, duration: 2}, '<1')
        .fromTo('.ok-hand', {top: 112, left: '300%'}, {top: 112, left: 64, duration: 3}, '<')
    ;

    // Cleanup
    onUnmounted(() => {
        clearInterval(carouselInterval);
    });
});
</script>

<template>
    <div class="container mx-auto px-4 overflow-hidden">
        <!-- Navigation -->
        <nav class="navigation fixed top-0 left-0 right-0 z-50 pt-[42px] pb-[17px] mx-[50px] flex items-center justify-between border-b border-solid border-white/10">
            <!-- Logo - Left Side on Mobile, Hidden on Desktop -->
            <div class="flex md:hidden items-center gap-2">
                <img src="/images/logo.svg" alt="{{ lang.landing.navigation.logo }}" class="h-8" />
            </div>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-6">
                <a href="#hero" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex text-white items-center justify-center">
                            <Icon name="Home-2" size="xl" />
                        </div>
                        <span>{{ lang.landing.navigation.home }}</span>
                    </div>
                </a>
                <a href="#transaction-path" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex text-white items-center justify-center">
                            <Icon name="roadmap" size="xl" />
                        </div>
                        <span>{{ lang.landing.navigation.transactionRoadmap }}</span>
                    </div>
                </a>
                <a href="#features" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex text-white items-center justify-center">
                            <Icon name="star-6" size="xl" />
                        </div>
                        <span>{{ lang.landing.navigation.features }}</span>
                    </div>
                </a>
            </div>

            <!-- Center Logo - Desktop Only -->
            <div class="hidden md:flex absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 items-center gap-2">
                <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
                <span class="text-white font-bold text-xl">{{ lang.landing.navigation.logo }}</span>
            </div>

            <!-- Right Side Links -->
            <div class="hidden md:flex items-center gap-4">
                <div id="lang-selector-dropdown" class="relative cursor-pointer bg-[#0B2526]/30 text-white px-5 py-4 rounded-[20px] font-mono font-semibold">
                    <div class="relative flex items-center justify-center gap-x-2.5">
                        <span class="flex items-center justify-between text-[13px]">
                            {{ languages[currentLanguage] }}
                        </span>
                        <span class="flex items-center justify-between text-[13px]">
                            <Icon name="chevron-down" class="text-white/60" />
                        </span>
                    </div>
                    <div id="languages-dropdown-options" class="absolute hidden flex flex-col gap-y-2.5 bg-[#0B2526] text-white p-2.5 rounded-[7px] font-mono font-semibold">
                        <span :class="`flex items-center justify-between text-[13px] py-1.5 px-1 ${currentLanguage == langCode ? 'bg-[#2c62661c]' : 'hover:bg-[#2c62661c]'} rounded-[5px]`"
                              v-for="(langName, langCode) in languages"
                              :key="langCode"
                              @click="selectLanguage(langCode)">
                            {{ langName }}
                        </span>
                    </div>
                </div>
                <Link :href="route('login')" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <Icon name="Faq" size="xl" />
                        </div>
                        <span>{{ lang.landing.navigation.faq }}</span>
                    </div>
                </Link>
                <Link :href="route('login')" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <Icon name="Call-3" size="xl" />
                        </div>
                        <span>{{ lang.landing.navigation.contactUs }}</span>
                    </div>
                </Link>
                <Link :href="route('login', { tab: 'register' })" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <Icon name="user-add-2" size="xl" />
                        </div>
                        <span>{{ lang.landing.navigation.signUp }}</span>
                    </div>
                </Link>
                <Link :href="route('login')"
                      class="bg-ex-success flex items-center gap-2 text-white px-6 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                    <div class="w-6 h-6 flex items-center justify-center mt-1">
                        <Icon name="Login-3" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.signIn }}</span>
                </Link>
            </div>

            <!-- Mobile Right Side -->
            <div class="flex md:hidden items-center gap-4">
                <Link :href="route('login')"
                      class="bg-ex-success flex items-center gap-2 text-white px-4 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="Login-3" size="xl" />
                    </div>
                </Link>
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="text-white">
                    <Icon name="menu" size="2xl" />
                </button>
            </div>

            <!-- Mobile Menu Overlay -->
            <Teleport to="body">
                <div v-if="isMobileMenuOpen" class="fixed inset-0 z-[9999] md:hidden">
                    <!-- Full Screen Menu with Blur -->
                    <div class="fixed inset-0 bg-[#0B3B2D]/95 backdrop-blur-sm p-4">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-2">
                                <img src="/images/logo.svg" alt="{{ lang.landing.navigation.logo }}" class="h-8" />
                                <span class="text-white font-bold text-xl">{{ lang.landing.navigation.logo }}</span>
                            </div>
                            <button @click="isMobileMenuOpen = false" class="text-white/80 hover:text-white transition-colors">
                                <Icon name="close-circle" size="2xl" />
                            </button>
                        </div>

                        <!-- Menu Items -->
                        <div class="flex flex-col gap-8 mt-12">
                            <a href="#hero" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex text-white items-center justify-center">
                                        <Icon name="Home-2" size="xl" />
                                    </div>
                                    <span class="text-xl">{{ lang.landing.navigation.home }}</span>
                                </div>
                            </a>
                            <a href="#transaction-path" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex text-white items-center justify-center">
                                        <Icon name="roadmap" size="xl" />
                                    </div>
                                    <span class="text-xl">{{ lang.landing.navigation.transactionRoadmap }}</span>
                                </div>
                            </a>
                            <a href="#features" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex text-white items-center justify-center">
                                        <Icon name="star-6" size="xl" />
                                    </div>
                                    <span class="text-xl">{{ lang.landing.navigation.features }}</span>
                                </div>
                            </a>
                            <Link :href="route('login')" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="Faq" size="xl" />
                                    </div>
                                    <span class="text-xl">{{ lang.landing.navigation.faq }}</span>
                                </div>
                            </Link>
                            <Link :href="route('login')" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="Call-3" size="xl" />
                                    </div>
                                    <span class="text-xl">{{ lang.landing.navigation.contactUs }}</span>
                                </div>
                            </Link>
                            <Link :href="route('login', { tab: 'register' })" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="user-add-2" size="xl" />
                                    </div>
                                    <span class="text-xl">{{ lang.landing.navigation.signUp }}</span>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </Teleport>
        </nav>

        <!-- Main Content -->
        <div class="h-[3000vh]">

            <!-- Left Hand -->
            <img src="/images/landing/left-hand.svg" alt="Left Hand"
                 class="hidden left-hand z-[99999999] md:block fixed w-[500px] left-[20px] bottom-[20px]"
            />

            <!-- Right Hand -->
            <img src="/images/landing/right-hand.svg" alt="Right Hand"
                 class="hidden z-[999999] right-hand md:block fixed w-[500px] right-[20px] bottom-[20px]"
            />

            <!-- Hero Section -->
            <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                     id="hero"
                     class="min-h-screen z-10 top-0 left-0 right-0 bottom-0 fixed w-full overflow-hidden">
                <!-- Background with rounded corners -->
                <div class="absolute inset-0 transition-all duration-1000 hero-section-bg-wrapper">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#145442] to-[#0B2526] m-5 rounded-[20px] hero-section-bg"></div>
                </div>

                <!-- Main Content -->
                <div class="relative z-10 mt-10 container mx-auto px-4 h-full flex flex-col items-center justify-center transition-all duration-500">
                    <div class="text-center mb-16">
                        <h1 class="text-4xl mt-[120px] md:text-7xl font-bold text-white mb-8 md:mb-16 leading-tight tracking-tight animate-fade-entrance">
                            {{ lang.landing.hero.title1 }}<br />{{ lang.landing.hero.title2 }}
                        </h1>
                        <!-- Transaction Box -->
                        <div class="relative max-w-4xl mx-auto animate-fade-entrance">
                            <!-- Transaction Form -->
                            <div class="flex flex-col md:flex-row items-center gap-4 bg-[#0B2526]/50 backdrop-blur-sm p-3 rounded-[32px]">
                                <div class="relative w-full md:w-auto md:flex-shrink-0">
                                    <select
                                        class="w-full md:w-44 appearance-none bg-[#0B2526]/30 text-white px-6 py-4 rounded-[20px] font-semibold border-none">
                                        <option value="seller">{{ lang.landing.hero.sellerOption }}</option>
                                        <option value="buyer">{{ lang.landing.hero.buyerOption }}</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                        <Icon name="chevron-down" class="text-white/60" />
                                    </div>
                                </div>

                                <input type="text" :placeholder="lang.landing.hero.goodsPlaceholder"
                                       class="w-full md:flex-1 bg-[#0B2526]/30 text-white px-6 py-4 rounded-[20px] placeholder-white/60 font-semibold border-none" />

                                <div class="relative w-full md:w-auto md:flex-shrink-0 flex items-center">
                                    <span class="text-white/60 font-semibold absolute left-6">{{ lang.landing.hero.pricePlaceholder }}</span>
                                    <input type="number" placeholder="800"
                                           class="w-full md:w-32 bg-[#0B2526]/30 text-white pl-16 pr-6 py-4 rounded-[20px] placeholder-white/60 font-semibold border-none" />
                                </div>

                                <div class="relative w-full md:w-auto md:flex-shrink-0">
                                    <!-- Animated Stars -->
                                    <!-- Top star -->
                                    <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-3.5 h-3.5 animate-float-1">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Right star -->
                                    <div class="absolute top-1/2 -translate-y-1/2 -right-6 w-3.5 h-3.5 animate-float-2">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute top-1/2 -translate-y-1/2 -left-6 w-3.5 h-3.5 animate-float-3">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Bottom star -->
                                    <div
                                        class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>

                                    <Link :href="route('login')"
                                          class="w-full bg-gradient-to-r from-[#42FF8A] to-[#00E7B1] hover:opacity-90 transition-opacity rounded-[20px] px-8 py-4 text-white font-semibold flex items-center justify-center gap-2">
                                        <Icon name="add-circle" class="text-xl" />
                                        <span>{{ lang.landing.hero.createTransaction }}</span>
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Carousel Section with Hands -->
                        <div class="relative w-screen -mx-[calc((100vw-100%)/2)] mt-8">
                            <div class="flex items-center justify-center px-4 md:px-8">

                                <!-- Carousel -->
                                <div class="w-full md:w-[500px] relative z-10 animate-slide-in-bottom">
                                    <!-- Left Arrow -->
                                    <button @click="currentSlide = (currentSlide - 1 + slides.length) % slides.length"
                                            class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 md:-translate-x-12 z-10">
                                        <div class="text-white/80 hover:text-white transition-colors">
                                            <Icon name="arrow-left-1" size="2xl" />
                                        </div>
                                    </button>

                                    <!-- Right Arrow -->
                                    <button @click="currentSlide = (currentSlide + 1) % slides.length"
                                            class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 md:translate-x-12 z-10">
                                        <div class="text-white/80 hover:text-white transition-colors">
                                            <Icon name="arrow-right-1" size="2xl" />
                                        </div>
                                    </button>

                                    <div class="relative">
                                        <div class="overflow-hidden">
                                            <div class="flex transition-transform duration-500"
                                                 :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
                                                <div v-for="slide in slides" :key="slide.title"
                                                     class="w-full flex-shrink-0">
                                                    <div class="p-4 md:p-8 text-center">
                                                        <img :src="slide.icon" :alt="slide.title"
                                                             class="w-16 h-16 md:w-24 md:h-24 mx-auto mb-4 md:mb-6" />
                                                        <h3
                                                            class="text-2xl md:text-3xl font-extrabold text-[#22D15E] mb-2 md:mb-3">
                                                            {{ slide.title }}</h3>
                                                        <p class="text-white/80 text-base md:text-lg font-bold">{{
                                                                slide.description }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Transaction Path Section -->
            <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                     id="transaction-path"
                     class="min-h-screen z-[9] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:py-20 animate-on-scroll overflow-hidden">

                <div style="transform-origin: bottom" class="container mx-auto px-4 relative content-holder-rotate-animate">
                    <!-- Gradient Background -->
                    <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

                    <!-- Content -->
                    <div class="relative z-10 content-rotate-animate">
                        <div class="max-w-3xl mx-auto text-center mb-12 md:mb-20">
                            <h2 class="text-3xl md:text-5xl font-bold text-[#1E1E1E] mb-4">
                                {{ lang.landing.transactionPath.title }}
                            </h2>
                            <p class="text-base md:text-lg text-[#1E1E1E]/80">
                                {{ lang.landing.transactionPath.description }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 md:gap-2 max-w-[1400px] mx-auto px-4">
                            <template v-for="(step, index) in transactionSteps" :key="step.id">
                                <!-- Step Card -->
                                <div class="relative">
                                    <div class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30">
                                        <div class="w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                            <img :src="step.icon" :alt="step.title" class="w-32 h-32" />
                                        </div>
                                        <h3 class="text-lg font-bold text-[#1E1E1E] mb-2 line-clamp-2">{{ step.title }}</h3>
                                        <p class="text-[#1E1E1E]/70 text-sm line-clamp-3">{{ step.description }}</p>
                                    </div>

                                    <!-- Arrow (except for last item) -->
                                    <div v-if="index < transactionSteps.length - 1" class="hidden md:block absolute top-1/2 -right-5 transform -translate-y-1/2 z-10">
                                        <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                            <Icon name="arrow-right" class="text-white text-lg" />
                                        </div>
                                    </div>
                                    <!-- Mobile Arrow -->
                                    <div v-if="index < transactionSteps.length - 1" class="md:hidden flex justify-center mt-4">
                                        <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                            <Icon name="arrow-down" class="text-white text-lg" />
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Get Started Button -->
                        <div class="flex justify-center mt-16">
                            <Link :href="route('login', { tab: 'register' })"
                                  class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                                {{ lang.landing.transactionPath.getStarted }}
                                <Icon name="arrow-right" size="xl" />
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment Methods Section -->
            <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                     id="payment-methods"
                     class="min-h-screen z-[8] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:py-20 animate-on-scroll overflow-hidden">
                <div class="container mx-auto relative">
                    <div class="flex flex-col md:flex-row items-start gap-8">
                        <!-- Left Side - Hand with Vector -->
                        <div class="ok-hand fixed w-full md:w-[300px] md:flex-shrink-0">
                            <img src="/images/landing/hand-showing-ok-sign.webp" alt="OK Hand"
                                 class="w-[300px] md:w-[500px] mx-auto md:mx-0 md:absolute md:-left-16 md:top-1/2 z-20" />
                        </div>

                        <!-- Middle - Main Content Box -->
                        <div class="relative w-full md:w-[400px] md:flex-shrink-0">
                            <!-- Gradient Background -->
                            <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

                            <!-- Content -->
                            <div class="relative z-10 p-8 md:p-12 flex flex-col items-center justify-center">
                                <div class="w-48 h-48 md:w-64 md:h-64">
                                    <img src="/images/landing/payment-methods/password.svg" alt="Connecting Line"
                                         class="w-full h-full object-contain" />
                                </div>
                                <h2 class="text-3xl md:text-4xl font-bold text-[#1E1E1E] mb-4 text-center">
                                    {{ lang.landing.paymentMethods.title }}
                                </h2>
                                <p class="text-base md:text-lg text-[#1E1E1E]/80 text-center">
                                    {{ lang.landing.paymentMethods.description }}
                                </p>
                            </div>
                        </div>

                        <!-- Right Side - Payment Method Cards -->
                        <div class="flex-1 mt-8 md:mt-0">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                                <!-- Top Row - Two Cards -->
                                <div
                                    class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30">
                                    <div class="w-32 h-32 mx-auto mb-6">
                                        <img src="/images/landing/payment-methods/visa.svg" alt="Visa/Mastercard"
                                             class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ lang.landing.paymentMethods.visaTitle }}</h3>
                                    <p class="text-[#1E1E1E]/70">{{ lang.landing.paymentMethods.visaDescription }}</p>
                                </div>

                                <div
                                    class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30">
                                    <div class="w-32 h-32 mx-auto mb-6">
                                        <img src="/images/landing/payment-methods/invoice.svg" alt="Payment By Invoice"
                                             class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ lang.landing.paymentMethods.invoiceTitle }}</h3>
                                    <p class="text-[#1E1E1E]/70">{{ lang.landing.paymentMethods.invoiceDescription }}</p>
                                </div>

                                <!-- Bottom Row - Centered Card -->
                                <div class="col-span-2 mx-auto min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30"
                                     style="width: calc(50% - 1rem);">
                                    <div class="w-32 h-32 mx-auto mb-6">
                                        <img src="/images/landing/payment-methods/payment.svg" alt="Online Banking"
                                             class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ lang.landing.paymentMethods.bankingTitle }}</h3>
                                    <p class="text-[#1E1E1E]/70">{{ lang.landing.paymentMethods.bankingDescription }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                     id="features"
                     class="min-h-screen z-[7] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden">
                <div class="container mx-auto px-4 relative">
                    <!-- Three Connected Boxes -->
                    <div class="relative grid grid-cols-1 md:grid-cols-12 gap-8 z-10">
                        <!-- Chat Box -->
                        <div class="md:col-span-4 md:mt-16">
                            <div
                                class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30 relative">
                                <div class="flex items-center gap-4 mb-2">
                                    <img src="https://i.pravatar.cc/150?img=1" alt="User"
                                         class="w-8 h-8 rounded-full" />
                                    <span class="text-[#1E1E1E] font-semibold">Jiji</span>
                                </div>
                                <div
                                    class="bg-[#22D15E] transform -rotate-2 flex items-center justify-between text-white p-4 rounded-2xl mb-4 max-w-[80%]">
                                    <span>{{ lang.landing.chatSamples.user1Message }}</span>
                                    <span class="text-sm ml-auto">16:50</span>
                                </div>
                                <div class="flex items-center gap-4 mb-2 justify-end">
                                    <span class="text-[#1E1E1E] font-semibold">Lana</span>
                                    <img src="https://i.pravatar.cc/150?img=2" alt="User"
                                         class="w-8 h-8 rounded-full" />
                                </div>
                                <div
                                    class="bg-white transform rotate-2 flex items-center justify-between text-[#1E1E1E] p-4 rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                                    <span>{{ lang.landing.chatSamples.user2Message }}</span>
                                    <span class="text-sm ml-auto">16:50</span>
                                </div>
                                <h3 class="text-5xl font-bold text-[#1E1E1E] mt-8 mb-4">{{ lang.landing.features.chat }}</h3>
                                <p class="text-[#1E1E1E]/70">
                                    {{ lang.landing.features.chatDescription }}
                                </p>
                            </div>
                        </div>

                        <!-- Wallet Box -->
                        <div class="md:col-span-4">
                            <div
                                class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30 relative">
                                <div
                                    class="bg-white transform rotate-2 rounded-2xl p-4 flex flex-col items-center justify-center mb-2">
                                    <div class="text-5xl font-bold text-[#1E1E1E] mb-4">€450.00</div>
                                    <div class="flex items-center gap-2 text-black mb-2">
                                        <Icon name="Wallet" />
                                        {{ lang.landing.features.availableFunds }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 mb-8">
                                    <div
                                        class="flex-1 transform rotate-2 text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                                        ↑ {{ lang.landing.features.walletWithdraw }}
                                    </div>
                                    <div
                                        class="flex-1 transform -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                                        {{ lang.landing.features.walletDeposit }} ↓
                                    </div>
                                </div>
                                <h3 class="text-5xl font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.wallet }}</h3>
                                <p class="text-[#1E1E1E]/70">
                                    {{ lang.landing.features.walletDescription }}
                                </p>
                            </div>
                        </div>

                        <!-- Features Box -->
                        <div class="md:col-span-4">
                            <div
                                class="bg-gradient-to-b from-[#51FFE2] to-[#C5FFEF]/10 backdrop-blur-md rounded-full aspect-square p-12 relative flex flex-col items-center justify-center">
                                <!-- Features Icon -->
                                <div class="w-32 h-32 mb-2">
                                    <img src="/images/landing/features/hand-safe.svg" alt="Features Icon"
                                         class="w-full h-full object-contain" />
                                </div>
                                <span class="text-3xl font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.featuresTitle }}</span>
                                <p class="text-[#1E1E1E]/70 text-center text-xs">
                                    {{ lang.landing.features.featuresDescription }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ Section -->
            <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                     id="faq"
                     class="min-h-screen z-[6] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden">
                <div class="container mx-auto px-4 z-10">
                    <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                        <!-- Left Side - Low Transaction Fees -->
                        <div class="md:col-span-5">
                            <div
                                class="bg-gradient-to-b from-[#51FFE2]/80 to-[#C5FFEF]/0 backdrop-blur-md rounded-[48px] p-3 h-full">
                                <!-- Image Container -->
                                <div class="rounded-[32px] overflow-hidden mb-8 aspect-[4/3]">
                                    <img src="/images/landing/faq.png" alt="Low Transaction Fees"
                                         class="w-full h-full object-cover" />
                                </div>

                                <!-- Content -->
                                <div class="flex flex-col gap-4 justify-center items-center text-center">
                                    <h2 class="text-3xl font-bold text-[#1E1E1E] mb-4">
                                        {{ lang.landing.faq.lowFeesTitle }}
                                    </h2>
                                    <p class="text-[#1E1E1E]/70 text-xs font-semibold">
                                        {{ lang.landing.faq.lowFeesDescription }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - FAQ Content -->
                        <div
                            class="md:col-span-7 bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[48px] p-8 md:p-12 border-2 border-[#00FFB73D]/30">
                            <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                                {{ lang.landing.faq.title }}
                            </h2>
                            <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                                {{ lang.landing.faq.subtitle }}
                            </p>

                            <!-- FAQ Items -->
                            <div class="space-y-6">
                                <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 pb-6">
                                    <button @click="toggleFaq(faq)"
                                            class="w-full flex items-center justify-between text-left group">
                                        <span
                                            class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors">
                                            {{ faq.question }}
                                        </span>
                                        <div
                                            class="w-8 h-8 rounded-full flex items-center justify-center bg-[#E1FFF5] group-hover:bg-[#22D15E] transition-colors">
                                            <Icon name="arrow-down"
                                                  class="text-[#1E1E1E] group-hover:text-white transform transition-transform"
                                                  :class="{ 'rotate-180': faq.isOpen }" />
                                        </div>
                                    </button>
                                    <div v-if="faq.isOpen" class="mt-4 text-[#1E1E1E]/70 transition-all">
                                        {{ faq.answer }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Final Section -->
            <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                     id="final"
                     class="min-h-screen z-[5] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5]">
                <!-- Main Content -->
                <div class="container mx-auto px-4 pt-12 md:pt-20 pb-32">
                    <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                        <!-- Left Side - Contact Form -->
                        <div class="md:col-span-6">
                            <div class="bg-white/80 flex flex-col md:flex-row gap-6 backdrop-blur-md rounded-[48px] p-8 md:p-12">
                                <!-- Contact Info -->
                                <div class="flex flex-col justify-between gap-4 md:gap-0">
                                    <!-- Phone -->
                                    <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                        <div class="w-6 h-6 text-black flex items-center justify-center">
                                            <Icon name="Call-3" size="xl" />
                                        </div>
                                        <span class="text-[#1E1E1E] font-medium">+98216624754</span>
                                    </div>

                                    <!-- Email -->
                                    <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                        <div class="w-6 h-6 text-black flex items-center justify-center">
                                            <Icon name="Message-3" size="xl" />
                                        </div>
                                        <span class="text-[#1E1E1E] font-medium">info@safepocket.com</span>
                                    </div>

                                    <!-- Social Media -->
                                    <div class="flex justify-between items-center gap-6 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                    </div>
                                </div>

                                <!-- Contact Form -->
                                <form @submit.prevent class="space-y-4 flex-1">
                                    <input
                                        type="email"
                                        :placeholder="lang.landing.contact.formEmailPlaceholder"
                                        class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                                    />
                                    <textarea
                                        :placeholder="lang.landing.contact.formMessagePlaceholder"
                                        rows="6"
                                        class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60 resize-none"
                                    ></textarea>
                                    <button class="w-full bg-[#22D15E] text-white rounded-2xl py-4 font-semibold hover:bg-[#1bb850] transition-colors">
                                        {{ lang.landing.contact.sendButton }}
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Right Side - Contact Info -->
                        <div class="md:col-span-6 mt-8 md:mt-0">
                            <div class="bg-gradient-to-b from-[#51FFE2] to-[#51FFE2]/30 backdrop-blur-md rounded-t-full min-h-[calc(100vh-8rem)] flex flex-col items-center justify-start pt-12 text-center relative">
                                <h2 class="text-4xl md:text-5xl font-bold mt-12 md:mt-20 text-[#1E1E1E] mb-4">{{ lang.landing.contact.contactTitle }}</h2>
                                <p class="text-[#1E1E1E]/70 max-w-[80%] mb-8">
                                    {{ lang.landing.contact.contactDescription }}
                                </p>
                                <img
                                    src="/images/landing/contact-hands.png"
                                    alt="Contact"
                                    class="w-[80%] absolute bottom-0"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="absolute bottom-0 left-0 right-0 backdrop-blur-xl py-8 z-10">
                    <div class="container mx-auto px-4">
                        <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row items-center justify-between gap-8 md:gap-0">
                            <!-- Left Side - Logo and Text -->
                            <div class="flex items-center gap-4 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:pr-8">
                                <img src="/images/logo.svg" alt="SafePocket" class="h-12" />
                                <div>
                                    <div class="text-[#1E1E1E] font-bold text-xl">
                                        {{ lang.landing.footer.safe }}<span class="text-[#22D15E]">{{ lang.landing.footer.pocket }}</span>
                                    </div>
                                    <div class="text-[#1E1E1E]/60 text-sm">
                                        {{ lang.landing.footer.tagline }}
                                    </div>
                                </div>
                            </div>

                            <!-- Middle - Newsletter -->
                            <div class="flex flex-col items-center gap-6 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:px-8">
                                <div class="relative">
                                    <Label>
                                        <span class="text-[#1E1E1E] font-semibold">{{ lang.landing.footer.newsletter }}</span>
                                        <span class="text-[#1E1E1E]/60 text-sm ml-2">{{ lang.landing.footer.newsletterSubtext }}</span>
                                    </Label>
                                    <input
                                        type="email"
                                        :placeholder="lang.landing.footer.newsletterPlaceholder"
                                        class="w-[300px] mt-2 border border-[#1E1E1E]/10 rounded-2xl pl-6 pr-32 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                                    />
                                    <button class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#FF9900] text-white rounded-xl px-6 py-2 font-semibold hover:bg-[#e68a00] transition-colors">
                                        {{ lang.landing.footer.subscribe }}
                                    </button>
                                </div>
                            </div>

                            <!-- Right Side - Links -->
                            <div class="flex items-center gap-6 px-8">
                                <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.support }}</a>
                                <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.terms }}</a>
                                <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.about }}</a>
                            </div>
                        </div>

                        <div class="h-[1px] my-6 bg-[#1E1E1E]/10 w-full"></div>
                        <!-- Powered By -->
                        <div class="text-center text-[#1E1E1E]/60 text-sm">
                            {{ lang.landing.footer.poweredBy }}
                        </div>
                    </div>
                </footer>
            </section>

        </div>
    </div>
</template>

<style scoped>
/* Animation classes */

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Remove default number input spinners */
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield;
}

/* Custom select styling */
select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}

#lang-selector-dropdown:hover #languages-dropdown-options
{
    display: flex;
    width: 100%;
    left: 0;
    right: 0;
}
</style>
