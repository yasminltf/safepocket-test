<script setup>

import {Link} from "@inertiajs/vue3";
import Icon from "@/Components/Icon.vue";
import {computed, inject, onMounted, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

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

let transactionSteps = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return EtTransactionSteps;
        case 'ru': return RuTransactionSteps;
        default: return EnTransactionSteps;
    }
});

let shakeHandLeft;
let shakeHandRight;
let enterTimeline;
let exitTimeline;

const zIndex = 9;
const element = '#transaction-path';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo('.content-holder-rotate-animate', {opacity: 0}, {opacity: 1, duration: 3});
    enterTimeline.fromTo(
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

    exitTimeline.to('.content-rotate-animate', {y: '100%', opacity: 0, duration: 2});
    exitTimeline.to(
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
    );
    exitTimeline.to('.left-hand', {x: '-100%', duration: 1}, '<');
    exitTimeline.to('.right-hand', {x: '100%', duration: 1}, '<');
    exitTimeline.fromTo('#transaction-path', {opacity: 1}, {opacity: 0, duration: 2}, '<');
    exitTimeline.fromTo('#transaction-path', {zIndex: 9}, {zIndex: 0}, '>');

    return exitTimeline;
};

onMounted(() => {
    shakeHandLeft = gsap.to(
        '.left-hand',
        {
            x: -120,
            y: '-48vh',
            rotate: -35,
            repeat: -1,
            delay: 3,
            ease: 'none',
            immediateRender: false,
            duration: 5,
            paused: true,
            yoyo: true
        }
    );

    shakeHandRight = gsap.to(
        '.right-hand',
        {
            x: 50,
            y: '1vh',
            rotate: 15,
            repeat: -1,
            paused: true,
            delay: 8,
            ease: 'none',
            immediateRender: false,
            duration: 5,
            yoyo: true
        }
    );
});

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             id="transaction-path"
             v-if="!isMobile"
             class="min-h-screen z-[9] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:pb-20 md:pt-[120px] animate-on-scroll overflow-hidden">

        <div style="transform-origin: bottom" class="container h-full mx-auto px-4 relative content-holder-rotate-animate">
            <!-- Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

            <!-- Content -->
            <div class="relative z-10 content-rotate-animate">
                <div class="max-w-3xl mx-auto text-center mb-[2vw] pt-[2vw]">
                    <h2 class="text-[clamp(28px,3vw,48px)] font-bold text-[#1E1E1E] leading-[42px] mb-4">
                        {{ lang.landing.transactionPath.title }}
                    </h2>
                    <p class="text-[clamp(14px,1.3vw,18px)] text-[#1E1E1E]/80">
                        {{ lang.landing.transactionPath.description }}
                    </p>
                </div>

                <div class="grid md:grid-cols-1 lg:grid-cols-5 gap-6 md:gap-2 max-w-[1400px] mx-auto px-4">
                    <template v-for="(step, index) in transactionSteps" :key="step.id">
                        <!-- Step Card -->
                        <div class="relative">
                            <div class="max-h-[280px] min-h-[235px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] pb-2.5 px-[clamp(12px,1.5vw,24px)] text-center border-2 border-[#00FFB73D]/30">
                                <div class="w-24 h-24 flex items-center justify-center mx-auto">
                                    <img :src="step.icon" :alt="step.title" class="w-[clamp(46px,7vw,100%)]" />
                                </div>
                                <h3 class="text-[clamp(14px,1.3vw,18px)] h-[51px] font-bold text-[#1E1E1E] mb-2 line-clamp-2">{{ step.title }}</h3>
                                <p class="text-[#1E1E1E]/70 text-sm line-clamp-3">{{ step.description }}</p>
                            </div>

                            <!-- Arrow (except for last item) -->
                            <div v-if="index < transactionSteps.length - 1" class="hidden md:block absolute top-1/2 -right-5 transform -translate-y-1/2 z-10">
                                <div class="w-8 h-8 -rotate-90 rounded-full bg-[#22D15E] flex items-center justify-center">
                                    <svg width="30" height="29" viewBox="0 0 30 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_2035_65671" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="30" height="29">
                                            <path d="M13.6865 19.7642C13.4543 19.6191 13.2392 19.4485 13.045 19.2555C11.0793 17.2338 9.45929 14.9028 8.24964 12.3556C7.99408 11.9335 7.86513 11.447 7.8781 10.9537C7.89108 10.4605 8.04544 9.98132 8.32283 9.57326C8.59721 9.28116 8.92723 9.04688 9.29347 8.88418C9.65972 8.72149 10.0548 8.63366 10.4555 8.62588C11.9577 8.41397 13.474 8.31836 14.991 8.33988C16.4601 8.33037 17.9284 8.41395 19.387 8.59013C19.9235 8.68572 20.4521 8.82119 20.9684 8.9954C21.3205 9.17744 21.6165 9.45184 21.8247 9.78921C22.0329 10.1266 22.1454 10.5142 22.1501 10.9106C22.1462 11.0898 21.8607 12.5224 21.6631 12.5227C20.4558 15.0111 18.8605 17.2918 16.9371 19.2794C16.5382 19.7287 15.9941 20.0235 15.3998 20.1122C14.8056 20.2008 14.1991 20.0776 13.6865 19.7642Z" fill="#717375"/>
                                        </mask>
                                        <g mask="url(#mask0_2035_65671)">
                                            <rect width="28.6" height="28.6" transform="translate(29.3) rotate(90)" fill="white"/>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                            <!-- Mobile Arrow -->
                            <div v-if="index < transactionSteps.length - 1" class="md:hidden flex justify-center mt-4">
                                <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                    <svg width="30" height="29" viewBox="0 0 30 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_2035_65671" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="30" height="29">
                                            <path d="M13.6865 19.7642C13.4543 19.6191 13.2392 19.4485 13.045 19.2555C11.0793 17.2338 9.45929 14.9028 8.24964 12.3556C7.99408 11.9335 7.86513 11.447 7.8781 10.9537C7.89108 10.4605 8.04544 9.98132 8.32283 9.57326C8.59721 9.28116 8.92723 9.04688 9.29347 8.88418C9.65972 8.72149 10.0548 8.63366 10.4555 8.62588C11.9577 8.41397 13.474 8.31836 14.991 8.33988C16.4601 8.33037 17.9284 8.41395 19.387 8.59013C19.9235 8.68572 20.4521 8.82119 20.9684 8.9954C21.3205 9.17744 21.6165 9.45184 21.8247 9.78921C22.0329 10.1266 22.1454 10.5142 22.1501 10.9106C22.1462 11.0898 21.8607 12.5224 21.6631 12.5227C20.4558 15.0111 18.8605 17.2918 16.9371 19.2794C16.5382 19.7287 15.9941 20.0235 15.3998 20.1122C14.8056 20.2008 14.1991 20.0776 13.6865 19.7642Z" fill="#717375"/>
                                        </mask>
                                        <g mask="url(#mask0_2035_65671)">
                                            <rect width="28.6" height="28.6" transform="translate(29.3) rotate(90)" fill="white"/>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Get Started Button -->
                <div class="flex justify-center mt-[2vw]">
                    <Link :href="route('login', { tab: 'register' })"
                          class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-[clamp(12px,2vw,32px)] py-[clamp(10px,1.2vw,16px)] rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                        {{ lang.landing.transactionPath.getStarted }}
                        <Icon name="arrow-right" size="xl" />
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <section v-if="isMobile"
            class="relative w-full mt-[174px] z-[1]">
        <div class="w-full bg-gradient-to-t from-[rgba(255,255,255,0.21)] to-[rgba(150,255,225,0.85)] rounded-tl-[100px] rounded-tr-[100px] flex flex-col px-2.5 pt-[62px]">
            <div class="w-full flex flex-col items-center justify-center text-center gap-2.5">
                <span class="font-bold text-[26px] text-[#0C2828]">
                    {{ lang.landing.transactionPath.title }}
                </span>
                <span class="text-[#0C2828] text[15px] font-medium">
                    {{ lang.landing.transactionPath.description }}
                </span>
            </div>
            <div class="mt-[35px] flex flex-col w-full gap-[18px]">
                <template v-for="(step, index) in transactionSteps" :key="step.id">
                    <!-- Step Card -->
                    <div :class="`relative ${index === transactionSteps.length - 1 ? 'z-[1]' : ''}`">
                        <div class="h-[380px] px-[30px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[50px] flex flex-col items-center justify-center text-center border-2 border-[#00FFB73D]/30">
                            <div class="w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                <img :src="step.icon" :alt="step.title" class="w-32 h-32" />
                            </div>
                            <h3 class="text-lg font-bold text-[#1E1E1E] mb-2 line-clamp-2">{{ step.title }}</h3>
                            <p class="text-[#1E1E1E]/70 text-sm line-clamp-3">{{ step.description }}</p>
                        </div>

                        <!-- Mobile Arrow -->
                        <div v-if="index < transactionSteps.length - 1" class="flex justify-center mt-4 absolute -bottom-[25px] z-[9] right-0 left-0">
                            <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                <svg width="30" height="29" viewBox="0 0 30 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_2035_65671" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="30" height="29">
                                        <path d="M13.6865 19.7642C13.4543 19.6191 13.2392 19.4485 13.045 19.2555C11.0793 17.2338 9.45929 14.9028 8.24964 12.3556C7.99408 11.9335 7.86513 11.447 7.8781 10.9537C7.89108 10.4605 8.04544 9.98132 8.32283 9.57326C8.59721 9.28116 8.92723 9.04688 9.29347 8.88418C9.65972 8.72149 10.0548 8.63366 10.4555 8.62588C11.9577 8.41397 13.474 8.31836 14.991 8.33988C16.4601 8.33037 17.9284 8.41395 19.387 8.59013C19.9235 8.68572 20.4521 8.82119 20.9684 8.9954C21.3205 9.17744 21.6165 9.45184 21.8247 9.78921C22.0329 10.1266 22.1454 10.5142 22.1501 10.9106C22.1462 11.0898 21.8607 12.5224 21.6631 12.5227C20.4558 15.0111 18.8605 17.2918 16.9371 19.2794C16.5382 19.7287 15.9941 20.0235 15.3998 20.1122C14.8056 20.2008 14.1991 20.0776 13.6865 19.7642Z" fill="#717375"/>
                                    </mask>
                                    <g mask="url(#mask0_2035_65671)">
                                        <rect width="28.6" height="28.6" transform="translate(29.3) rotate(90)" fill="white"/>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Right Hand -->
                <img src="/images/landing/right-hand.svg" alt="Right Hand"
                     class="block absolute w-[500px] -bottom-[167px] -right-[82px] z-0"
                />

                <!-- Get Started Button -->
                <div class="justify-center mt-16 hidden">
                    <Link :href="route('login', { tab: 'register' })"
                          class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                        {{ lang.landing.transactionPath.getStarted }}
                        <Icon name="arrow-right" size="xl" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
    <!-- Left Hand -->
    <img src="/images/landing/left-hand.svg" alt="Left Hand"
         class="z-0 block absolute w-[500px] -rotate-[30deg] top-[50px] -left-[130px]"
    />
</template>

<style scoped>

</style>
