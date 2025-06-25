<script setup>

import Icon from "@/Components/Icon.vue";
import {computed, inject, onMounted, ref, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const emit = defineEmits(['faqToggle']);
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
const RuFaqItems = ref([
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
]);
const EtFaqItems = ref([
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
]);

const faqItems = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return EtFaqItems.value;
        case 'ru': return RuFaqItems.value;
        default: return EnFaqItems.value;
    }
});

let enterTimeline;
let exitTimeline;
let bottomHandShake;

const zIndex = 6;
const element = '#faq';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo(
        '.faq-questions',
        {opacity: 0},
        {opacity: 1, duration: 2}
    );
    enterTimeline.fromTo(
        '.faq-title-animate',
        {opacity: 0, x: 50},
        {opacity: 1, x: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.left-side-animate',
        {opacity: 0, x: '100%'},
        {opacity: 1, x: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.faq-desc-animate',
        {opacity: 0, x: 50, y: 20},
        {opacity: 1, x: 0, y: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.bottom-hand-animate',
        {y: '1000%'},
        {
            y: 0,
            duration: 2,
            onComplete: () => {
                bottomHandShake.play();
            },
            onReverseComplete: () => {
                bottomHandShake.pause();
            },
        },
        '<'
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    exitTimeline.fromTo(
        '.bottom-hand-animate, .faq-questions',
        {y: 0, opacity: 1},
        {
            y: '1000%',
            opacity: 0,
            duration: 2,
            onStart: () => {
                bottomHandShake.pause();
            },
            onReverseComplete: () => {
                bottomHandShake.play();
            },
        }
    );
    exitTimeline.fromTo(
        '.left-side-animate',
        {x: 0, opacity: 1},
        {x: '100%', opacity: 0, duration: 2},
        '<'
    );
    exitTimeline.fromTo('#faq', {opacity: 1}, {opacity: 0, duration: 2}, '<');
    exitTimeline.fromTo('#faq', {zIndex: 6}, {zIndex: 0}, '>');

    return exitTimeline;
};

onMounted(() => {
    bottomHandShake = gsap.to('.bottom-hand-animate',
        {
            rotate: 8,
            repeat: -1,
            immediateRender: false,
            duration: 5,
            ease: 'none',
            paused: true,
            yoyo: true
        }
    );
});

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             v-if="!isMobile"
             id="faq"
             class="min-h-screen z-[6] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden">
        <div class="container h-full mx-auto px-4 z-10">
            <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Left Side - Low Transaction Fees -->
                <div class="md:col-span-5">
                    <div
                        class="left-side-animate bg-gradient-to-b from-[#51FFE2]/80 to-[#C5FFEF]/0 backdrop-blur-md rounded-[48px] p-3 h-full">
                        <!-- Image Container -->
                        <div class="rounded-[32px] w-full h-1/2 overflow-hidden mb-8 aspect-[4/3]">
                            <img src="/images/landing/faq.png" alt="Low Transaction Fees"
                                 class="w-full h-full object-cover" />
                        </div>

                        <!-- Content -->
                        <div class="flex flex-col gap-4 justify-center items-center text-center">
                            <h2 class="faq-title-animate text-3xl font-bold text-[#1E1E1E] mb-4">
                                {{ lang.landing.faq.lowFeesTitle }}
                            </h2>
                            <p class="faq-desc-animate text-[#1E1E1E]/70 text-xs font-semibold">
                                {{ lang.landing.faq.lowFeesDescription }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - FAQ Content -->
                <div
                    class="faq-questions hide-scrollbar md:col-span-7 h-[clamp(70vh,6vw,100vh)] overflow-y-auto bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[48px] p-8 md:p-12 border-2 border-[#00FFB73D]/30">
                    <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                        {{ lang.landing.faq.title }}
                    </h2>
                    <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                        {{ lang.landing.faq.subtitle }}
                    </p>

                    <!-- FAQ Items -->
                    <div class="space-y-6">
                        <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 pb-6">
                            <button @click="emit('toggleFaq', faq)"
                                    class="w-full flex items-center justify-between text-left group">
                                <span
                                    class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors">
                                    {{ faq.question }}
                                </span>
                                <div
                                    :class="`${faq.isOpen ? 'rotate-180' : ''} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`">
                                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </button>
                            <div v-if="faq.isOpen" class="mt-4 text-[#1E1E1E]/70 transition-all">
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </div>
                <img src="/images/landing/bottom-hand.png" class="bottom-hand-animate absolute -z-[1] -bottom-[10px] left-0">
            </div>
        </div>
    </section>

    <section v-if="isMobile"
             class="relative w-full mt-[60px] z-[1]">
        <div class="relative rounded-[50px] z-[1] flex px-2.5 py-3.5 flex-col items-center justify-center w-full text-center gap-4 bg-gradient-to-t from-[#c5ffef5c] to-[#51FFE2]">
            <span class="flex items-center justify-center w-full rounded-[50px]">
                <img src="/images/landing/faq.png" alt="Low Transaction Fees"
                     class="w-full h-full object-cover" />
            </span>
            <div class="flex flex-col items-center w-full text-center">
                <h2 class="text-[26px] font-bold text-[#0C2828]">
                    {{ lang.landing.faq.lowFeesTitle }}
                </h2>
                <span class="text-[#0C2828] text-[15px] font-medium">
                    {{ lang.landing.faq.lowFeesDescription }}
                </span>
            </div>
        </div>
        <img src="/images/landing/bottom-hand.png"
             class="absolute -bottom-[168px] top-[216px] md:top-[250px] -left-[104px]">
        <div class="bg-gradient-to-t from-white/20 text-center rounded-[50px] relative mt-[140px] to-[rgba(38,255,219)]/10 flex flex-col items-center justify-center px-[15px] pt-[51px] pb-[34px] rounded-[50px">
            <h2 class="text-[26px] font-bold text-[#0C2828]">
                {{ lang.landing.faq.title }}
            </h2>
            <span class="text-[18px] text-black font-normal">
                {{ lang.landing.faq.subtitle }}
            </span>
            <div class="p-[30px] ">
                <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 py-[15px] pr-[37px]">
                    <div @click="emit('toggleFaq', faq)"
                            class="w-full flex items-start justify-between text-left group">
                        <span
                            class="text-[22px] font-bold text-[#202020] group-hover:text-[#22D15E] transition-colors">
                            {{ faq.question }}
                        </span>
                        <div
                            :class="`${faq.isOpen ? 'rotate-180' : ''} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`">
                            <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div v-if="faq.isOpen" class="mt-[13px] text-[18px] font-normal text-black transition-all">
                        {{ faq.answer }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hide-scrollbar
{
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
}

.hide-scrollbar::-webkit-scrollbar
{
    display: none;
    width: 0;
    height: 0;
    background: transparent;
}
</style>
