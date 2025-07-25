<script setup>

import {computed, inject, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const EnPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Pay instantly with your credit or debit card through our secure gateway.',
        subdesc: 'Quick, easy, and protected.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Payment By Invoice',
        description: 'Receive a detailed invoice and pay via direct bank transfer.',
        subdesc: 'Ideal for account-based transactions and business purchases.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Online Banking',
        description: 'Use your local bank to make secure payments directly.',
        subdesc: 'A smooth and safe option for EU and international users.',
        icon: '/images/landing/payment/bank.svg'
    }
];
const EtPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Maksa kiiresti ja turvaliselt oma krediit- või deebetkaardiga.',
        subdesc: 'Lihtne, kiire ja kaitstud.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Arve alusel maksmine',
        description: 'Saad üksikasjaliku arve ja maksad otse oma pangast.',
        subdesc: 'Ideaalne konto- või äriklientidele.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Pangalingi kaudu maksmine',
        description: 'Kasuta oma kodupanka turvaliseks otsemakseks.',
        subdesc: 'Sujuv ja turvaline valik ELi ja rahvusvahelistele kasutajatele.',
        icon: '/images/landing/payment/bank.svg'
    }
];
const RuPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Мгновенная оплата с помощью кредитной или дебетовой карты через наш защищённый шлюз.',
        subdesc: 'Быстро, удобно и безопасно.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Оплата по счёту',
        description: 'Получите подробный счёт и оплатите через прямой банковский перевод.',
        subdesc: 'Идеально для корпоративных клиентов и безналичных сделок.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Интернет-банкинг',
        description: 'Оплачивайте напрямую через свой местный банк.',
        subdesc: 'Надёжный и удобный вариант для пользователей из ЕС и других стран.',
        icon: '/images/landing/payment/bank.svg'
    }
];

const enSectionTitle = 'Multiple Secure Payment Options for Every Transaction';
const etSectionTitle = 'Mitmed turvalised makseviisid iga tehingu jaoks';
const ruSectionTitle = 'Несколько безопасных способов оплаты для каждой сделки';

const enSectionTitleDesc = 'Choose how you want to pay. All methods are encrypted, verified, and protected by SafePocket. Whether you\'re a buyer or a seller, you\'re always in control.';
const etSectionTitleDesc = 'Vali ise, kuidas soovid maksta. Kõik meetodid on krüpteeritud, kontrollitud ja SafePocketi poolt kaitstud. Olenemata sellest, kas oled ostja või müüja – kontroll on alati sinu käes.';
const ruSectionTitleDesc = 'Выберите удобный для вас способ оплаты. Все методы зашифрованы, проверены и защищены системой SafePocket. Вы — покупатель или продавец — всегда контролируете процесс.';

const sectionTitleDesc = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etSectionTitleDesc;
        case 'ru': return ruSectionTitleDesc;
        default: return enSectionTitleDesc;
    }
});

const sectionTitle = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etSectionTitle;
        case 'ru': return ruSectionTitle;
        default: return enSectionTitle;
    }
});

const paymentMethods = computed(() => {
    switch (currentLang)
    {
        case 'et': return EtPaymentMethods;
        case 'ru': return RuPaymentMethods;
        default: return EnPaymentMethods;
    }
});

let enterTimeline;
let exitTimeline;

const zIndex = 8;
const element = '#payment-methods';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo('.secure-icon-bg', {x: '100%', opacity: 0}, {x: 0, opacity: 1, duration: 2}, '<');
    enterTimeline.fromTo('.secure-icon', {opacity: 0}, {opacity: 1, duration: 2}, '<');
    enterTimeline.fromTo(
        '.secure-icon-heading, .secure-icon-desc',
        {opacity: 0, y: '-100%', x: 100},
        {opacity: 1, y: 0, x: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo('.ok-hand', {x: '1000%', opacity: 0}, {x: 0, opacity: 1, duration: 2}, '<');
    enterTimeline.fromTo('.connector-line', {x: '100%', opacity: 0}, {x: 0, opacity: 1, duration: 2}, '<');
    enterTimeline.fromTo(
        '.payment-method-box1, .payment-method-box2, .payment-method-box3',
        {x: '100%', opacity: 0},
        {x: 0, opacity: 1, duration: 2},
        '<'
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    exitTimeline.fromTo(
        '.payment-method-box1, .payment-method-box2, .payment-method-box3',
        {y: 0, x: 0, opacity: 1},
        {y: '1000%', opacity: 0, duration: 2},
        '<'
    );
    exitTimeline.fromTo(
        '.secure-icon-heading, .secure-icon-desc, .secure-icon-bg',
        {opacity: 1, x: 0},
        {opacity: 0, x: '100%', duration: 2},
        '<'
    );
    exitTimeline.fromTo(
        '.ok-hand, .connector-line, .secure-icon',
        {opacity: 1},
        {opacity: 0, duration: 2},
        '<'
    );
    exitTimeline.fromTo('#payment-methods', {opacity: 1}, {opacity: 0, duration: 2}, '<');
    exitTimeline.fromTo('#payment-methods', {zIndex: 8}, {zIndex: 0}, '>');

    return exitTimeline;
};

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             v-if="!isMobile"
             id="payment-methods"
             class="min-h-screen z-[8] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:pb-20 md:pt-[120px] animate-on-scroll overflow-hidden">
        <div class="container h-full mx-auto relative flex justify-center">
            <div class="flex flex-col md:flex-row items-start gap-8 w-[75%]">
                <!-- Left Side - Hand with Vector -->
                <div class="ok-hand fixed left-[64px] w-full md:w-[300px] md:flex-shrink-0">
                    <img src="/images/landing/ok-hand.svg" alt="OK Hand"
                         class="w-[300px] md:w-[500px] mx-auto md:mx-0 md:absolute md:-left-16 md:top-1/2 z-20" />
                </div>

                <span class="connector-line fixed w-full h-full top-[305px] left-[103px] -z-[1]">
                    <svg width="1797" height="465" viewBox="0 0 1797 465" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <foreignObject x="-33.5651" y="-33.7129" width="1867.28" height="531.967"><div xmlns="http://www.w3.org/1999/xhtml" style="backdrop-filter:blur(17px);height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="34" d="M1799.72 2.78711L1568.24 2.78711C1457.79 2.78711 1368.24 92.3302 1368.24 202.787V276.626C1368.24 378.87 1285.36 461.755 1183.12 461.755H1171.84C1075.82 461.755 997.988 383.919 997.988 287.903V287.903C997.988 191.888 920.152 114.052 824.136 114.052H0.434937" stroke="#1DE8B5" stroke-width="5" stroke-dasharray="8 8"/>
                    </svg>
                </span>

                <!-- Middle - Main Content Box -->
                <div class="relative w-full md:w-[clamp(150px,23vw,400px)] md:flex-shrink-0">
                    <!-- Gradient Background -->
                    <div class="secure-icon-bg absolute inset-0 backdrop-blur-md bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

                    <!-- Content -->
                    <div class="relative z-10 py-[clamp(12px,2.5vw,48px)] px-[clamp(14px,2.5vw,48px)] flex flex-col items-center justify-center">
                        <div class="secure-icon w-[clamp(120px,14vw,100%)] h-auto">
                            <img src="/images/landing/payment-methods/password.svg" alt="Connecting Line"
                                 class="w-full h-full object-contain" />
                        </div>
                        <h2 class="secure-icon-heading text-[clamp(20px,2vw,36px)] font-bold text-[#1E1E1E] mb-4 text-center">
                            {{ sectionTitle }}
                        </h2>
                        <p class="secure-icon-desc text-[clamp(14px,1.2vw,18px)] text-[#1E1E1E]/80 text-center">
                            {{ sectionTitleDesc }}
                        </p>
                    </div>
                </div>

                <!-- Right Side - Payment Method Cards -->
                <div class="flex-1 mt-8 md:mt-0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-7 relative z-10">
                        <!-- Top Row - Two Cards -->
                        <div
                            class="payment-method-box1 ml-auto h-auto w-[clamp(200px,17vw,250px)] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] py-[clamp(12px,2vw,32px)] px-[clamp(14px,2vw,32px)] text-center border-2 border-[#00FFB73D]/30">
                            <div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto">
                                <img src="/images/landing/payment-methods/visa.svg" alt="Visa/Mastercard"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">{{ paymentMethods[0].title }}</h3>
                            <p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">
                                {{ paymentMethods[0].description }} <br /> {{ paymentMethods[0].subdesc }}
                            </p>
                        </div>

                        <div
                            class="payment-method-box2 ml-auto h-[21vw] max-h-[340px] mt-auto w-[clamp(200px,17vw,250px)] min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] py-[clamp(12px,2vw,32px)] px-[clamp(14px,2vw,32px)] text-center border-2 border-[#00FFB73D]/30">
                            <div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto">
                                <img src="/images/landing/payment-methods/invoice.svg" alt="Payment By Invoice"
                                     class="w-full h-max-[80px] object-contain" />
                            </div>
                            <h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">{{ paymentMethods[1].title }}</h3>
                            <p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">
                                {{ paymentMethods[1].description }} <br /> {{ paymentMethods[1].subdesc }}
                            </p>
                        </div>

                        <!-- Bottom Row - Centered Card -->
                        <div class="payment-method-box3 w-[clamp(200px,17vw,250px)] col-span-2 mx-auto min-h-[200px] h-[16vw] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] py-[clamp(12px,2vw,32px)] px-[clamp(14px,2vw,32px)] text-center border-2 border-[#00FFB73D]/30"
                             style="width: calc(50% - 1rem);">
                            <div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto">
                                <img src="/images/landing/payment-methods/payment.svg" alt="Online Banking"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">{{ paymentMethods[2].title }}</h3>
                            <p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">
                                {{ paymentMethods[2].description }} <br /> {{ paymentMethods[2].subdesc }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section v-if="isMobile"
            class="relative w-full mt-[320px] z-[1]">
        <div class="w-full z-[1] relative bg-gradient-to-t from-[rgba(255,255,255,0.21)] to-[rgba(150,255,225,0.85)] rounded-tl-[100px] rounded-tr-[100px] flex flex-col px-2.5 pt-[62px]">
            <div class="flex items-center justify-center">
                <img src="/images/landing/payment-methods/password.svg" alt="Connecting Line"
                     class="w-full h-full object-contain" />
            </div>
            <div class="flex flex-col gap-2.5 text-center mb-[43px]">
                <h2 class="text-[26px] font-bold text-[#0C2828]">
                    {{ sectionTitle }}
                </h2>
                <span class="text-[15px] font-medium text-[#0C2828]">
                    {{ sectionTitleDesc }}
                </span>
            </div>
            <div class="flex flex-col gap-[35px]">
                <div
                    class="h-[324px] flex items-center justify-center flex-col bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[55px] px-11 text-center border-2 border-[#00FFB73D]/30">
                    <div class="w-32 h-32 mx-auto mb-6">
                        <img src="/images/landing/payment-methods/visa.svg" alt="Visa/Mastercard"
                             class="w-full h-full object-contain" />
                    </div>
                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ paymentMethods[0].title }}</h3>
                    <p class="text-[#1E1E1E]/70">
                        {{ paymentMethods[0].description }} <br /> {{ paymentMethods[0].subdesc }}
                    </p>
                </div>
                <div
                    class="h-[324px] flex items-center justify-center flex-col bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[55px] px-11 text-center border-2 border-[#00FFB73D]/30">
                    <div class="w-32 h-32 mx-auto mb-6">
                        <img src="/images/landing/payment-methods/invoice.svg" alt="Payment By Invoice"
                             class="w-full h-full object-contain" />
                    </div>
                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ paymentMethods[1].title }}</h3>
                    <p class="text-[#1E1E1E]/70">
                        {{ paymentMethods[1].description }} <br /> {{ paymentMethods[1].subdesc }}
                    </p>
                </div>
                <div
                    class="h-[324px] flex items-center justify-center flex-col bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[55px] px-11 text-center border-2 border-[#00FFB73D]/30">
                    <div class="w-32 h-32 mx-auto mb-6">
                        <img src="/images/landing/payment-methods/payment.svg" alt="Online Banking"
                             class="w-full h-full object-contain" />
                    </div>
                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ paymentMethods[2].title }}</h3>
                    <p class="text-[#1E1E1E]/70">
                        {{ paymentMethods[2].description }} <br /> {{ paymentMethods[2].subdesc }}
                    </p>
                </div>
            </div>
        </div>
        <img src="/images/landing/mobile-ok-hand.png" alt="OK Hand"
             class="absolute z-0 -top-[250px] -left-[16px] " />
    </section>
</template>

<style scoped>

</style>
