<script setup>

import Icon from "@/Components/Icon.vue";
import {computed, inject, onMounted, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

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

const Features = computed(() => {
    switch (currentLang)
    {
        case 'et': return EtFeatures;
        case 'ru': return RuFeatures;
        default: return EnFeatures;
    }
});

const enChat1 = 'Hi Krista, I’ve completed the payment. Can you ship it today?';
const etChat1 = 'Tere, Krista. Olen makse teinud. Kas saadaksid täna kauba teele?';
const ruChat1 = 'Привет, Криста. Я завершил оплату. Можешь отправить сегодня?';

const enChat2 = 'Yes, shipping it out now. You’ll get the tracking code shortly.';
const etChat2 = 'Jah, panen selle kohe teele. Saad varsti jälgimiskoodi.';
const ruChat2 = 'Да, уже отправляю. Скоро получишь трек-номер.';

const enWallet = 'Hold, send, and withdraw funds with full control. Your money stays safe until the deal is complete.';
const etWallet = 'Hoia, saada ja võta raha välja täieliku kontrolliga. Sinu raha on turvaliselt hoitud kuni tehingu lõpuni.';
const ruWallet = 'Храните, отправляйте и выводите средства с полным контролем. Ваши деньги в безопасности до завершения сделки.';

const enFeatures = 'From identity verification to secure payments and dispute handling, SafePocket has everything built in.';
const etFeatures = 'Alates isikutuvastusest kuni turvaliste maksete ja vaidluste lahendamiseni – SafePocketis on kõik vajalik sisseehitatud.';
const ruFeatures = 'От верификации личности до безопасных платежей и разрешения споров — всё встроено в SafePocket.';

const chat1 = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etChat1;
        case 'ru': return ruChat1;
        default: return enChat1;
    }
});

const chat2 = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etChat2;
        case 'ru': return ruChat2;
        default: return enChat2;
    }
});

const walletDesc = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etWallet;
        case 'ru': return ruWallet;
        default: return enWallet;
    }
});

const featureDesc = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etFeatures;
        case 'ru': return ruFeatures;
        default: return enFeatures;
    }
});

let enterTimeline;
let exitTimeline;
let topChat;
let bottomChat;
let deposit;
let withdraw;
let wallet;

const zIndex = 7;
const element = '#features';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo(
        '.chat-box-wrapper, .wallet-box-wrapper, .connector-line-wrapper',
        {opacity: 0},
        {opacity: 1, ease: 'none', duration: 2},
    );
    enterTimeline.fromTo(
        '.features-box-wrapper',
        {opacity: 0, x: '-100%'},
        {
            opacity: 1,
            x: 0,
            duration: 2,
            onComplete: () => {
                topChat.play();
                bottomChat.play();
                wallet.play();
                withdraw.play();
                deposit.play();
            },
            onReverseComplete: () => {
                topChat.pause();
                bottomChat.pause();
                wallet.pause();
                withdraw.pause();
                deposit.pause();
            },
        },
        '<'
    );
    enterTimeline.fromTo(
        '.right-hand-animate-right',
        {opacity: 0, x: '100%'},
        {x: 0, opacity: 1, delay: 1, duration: 2},
        '<'
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    exitTimeline.to(
        '.wallet-box-wrapper, .connector-line-wrapper, .chat-box-wrapper',
        {
            x: '-100%',
            duration: 3,
            opacity: 0,
            onStart: () => {
                topChat.pause();
                bottomChat.pause();
                wallet.pause();
                withdraw.pause();
                deposit.pause();
            },
            onReverseComplete: () => {
                topChat.play();
                bottomChat.play();
                wallet.play();
                withdraw.play();
                deposit.play();
            },
        }
    );
    exitTimeline.to(
        '.features-box-wrapper',
        {x: '-100%', duration: 1, opacity: 0},
        '<'
    );
    exitTimeline.to(
        '.right-hand-animate-right',
        {x: '100%', duration: 1, opacity: 0},
        '<'
    );
    exitTimeline.fromTo('#features', {opacity: 1}, {opacity: 0, duration: 2}, '<');
    exitTimeline.fromTo('#features', {zIndex: 7}, {zIndex: 0}, '>');

    return exitTimeline;
};

onMounted(() => {
    topChat = gsap.to('.chat-1',
        {
            rotate: 3,
            y: 3,
            repeat: -1,
            immediateRender: false,
            duration: 5,
            ease: 'none',
            paused: true,
            yoyo: true
        }
    );

    bottomChat = gsap.to('.chat-2',
        {
            rotate: -3,
            y: -3,
            repeat: -1,
            ease: 'none',
            immediateRender: false,
            duration: 5,
            paused: true,
            yoyo: true
        }
    );

    wallet = gsap.to('.wallet-animation',
        {
            y: 5,
            rotate: -3,
            repeat: -1,
            ease: 'none',
            immediateRender: false,
            duration: 5,
            paused: true,
            yoyo: true
        }
    );

    withdraw = gsap.to('.withdraw-animation',
        {
            y: 5,
            rotate: -3,
            x: 10,
            repeat: -1,
            ease: 'none',
            immediateRender: false,
            duration: 5,
            paused: true,
            yoyo: true
        }
    );

    deposit = gsap.to('.deposit-animation',
        {
            y: 5,
            rotate: 6,
            x: -5,
            repeat: -1,
            ease: 'none',
            immediateRender: false,
            duration: 5,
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
             id="features"
             class="min-h-screen z-[7] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden">
        <div class="container mx-auto px-4 relative">
            <!-- Three Connected Boxes -->
            <div class="relative flex justify-end gap-[clamp(12px,1.5vw,28px)] z-10">
                <div class="connector-line-wrapper absolute -z-[1] left-[251px] right-0">
                    <svg width="838" height="926" viewBox="0 0 838 926" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.86206 925.37V102.312C1.86206 47.0831 46.6336 2.31152 101.862 2.31152H408.801C464.03 2.31152 508.801 47.083 508.801 102.312V300.267C508.801 355.496 553.573 400.267 608.801 400.267H837.404" stroke="#1DE8B5" stroke-width="3" stroke-dasharray="8 8"/>
                    </svg>
                </div>

                <div class="flex gap-[clamp(10px,3vw,70px)]">
                    <!-- Chat Box -->
                    <div class="chat-box-wrapper flex w-[clamp(180px,23vw,390px)] md:col-span-4 md:mt-16">
                        <div
                            class="bg-gradient-to-b mt-auto from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-[clamp(12px,1.3vw,24px)] text-center border-2 border-[#00FFB73D]/30 relative">
                            <div class="chat-1 flex items-center gap-4 mb-2">
                                <img src="https://i.pravatar.cc/150?img=1" alt="User"
                                     class="w-8 h-8 rounded-full" />
                                <span class="text-[#1E1E1E] font-semibold">Jiji</span>
                            </div>
                            <div
                                :class="`chat-1 bg-[#22D15E] ${currentLang === 'ru' ? 'text-[clamp(12px,1vw,16px)]' : 'text-[clamp(12px,1.1vw,16px)]'} transform -rotate-2 flex items-center justify-between text-white p-[clamp(10px,1vw,16px)] rounded-2xl mb-4 max-w-[80%]`">
                                <span>{{ chat1 }}</span>
                                <span class="text-sm ml-auto">16:50</span>
                            </div>
                            <div class="chat-2 flex items-center gap-4 mb-2 justify-end">
                                <span class="text-[#1E1E1E] font-semibold">Lana</span>
                                <img src="https://i.pravatar.cc/150?img=2" alt="User"
                                     class="w-8 h-8 rounded-full" />
                            </div>
                            <div
                                class="chat-2 bg-white transform rotate-2 text-[clamp(12px,1.1vw,16px)] flex items-center justify-between text-[#1E1E1E] p-[clamp(10px,1vw,16px)] rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                                <span>{{ chat2 }}</span>
                                <span class="text-sm ml-auto">16:50</span>
                            </div>
                            <h3 class="text-[clamp(32px,3vw,60px)] font-bold text-[#1E1E1E] mt-[clamp(10px,1vw,32px)] mb-4">{{ lang.landing.features.chat }}</h3>
<!--                            <p :class="`text-[#1E1E1E]/70 ${currentLang === 'ru' ? 'text-[clamp(12px,1vw,16px)]' : 'text-[clamp(12px,1.1vw,16px)]'}`">-->
<!--                                {{ lang.landing.features.chatDescription }}-->
<!--                            </p>-->
                        </div>
                    </div>

                    <!-- Wallet Box -->
                    <div class="wallet-box-wrapper w-[clamp(180px,23vw,390px)] flex flex-col items-center justify-start md:col-span-4">
                        <div
                            class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-[clamp(12px,1.3vw,24px)] text-center border-2 border-[#00FFB73D]/30 relative">
                            <div
                                class="wallet-animation bg-white transform rotate-2 rounded-2xl p-[clamp(12px,1.5vw,20px)] flex flex-col items-center justify-center mb-2">
                                <div class="text-[clamp(24px,2.2vw,48px)] font-bold text-[#1E1E1E] mb-4">€450.00</div>
                                <div class="flex items-center gap-2 text-black mb-2">
                                    <Icon name="Wallet" />
                                    {{ lang.landing.features.availableFunds }}
                                </div>
                            </div>
                            <div class="flex items-center gap-4 mb-8">
                                <div
                                    class="withdraw-animation flex-1 transform rotate-2 text-[clamp(12px,1.1vw,16px)] text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                                    ↑ {{ lang.landing.features.walletWithdraw }}
                                </div>
                                <div
                                    class="deposit-animation flex-1 transform text-[clamp(12px,1.1vw,16px)] -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                                    {{ lang.landing.features.walletDeposit }} ↓
                                </div>
                            </div>
                            <h3 class="text-[clamp(32px,3vw,60px)] font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.wallet }}</h3>
                            <p :class="`text-[#1E1E1E]/70 ${currentLang === 'ru' ? 'text-[clamp(12px,1vw,16px)]' : 'text-[clamp(12px,1.1vw,16px)]'}`">
                                {{ walletDesc }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Features Box -->
                <div class="features-box-wrapper w-[40%] shrink relative md:col-span-4">
                    <div
                        class="bg-gradient-to-b from-[#51FFE2] to-[#C5FFEF]/10 backdrop-blur-md rounded-full aspect-square p-12 relative flex flex-col items-center justify-center">
                        <!-- Features Icon -->
                        <div class="w-1/2 h-auto mb-2">
                            <img src="/images/landing/features/hand-safe.svg" alt="Features Icon"
                                 class="w-full h-full object-contain" />
                        </div>
                        <span class="text-[60px] font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.featuresTitle }}</span>
                        <p class="text-[#1E1E1E]/70 text-center text-[14px] font-medium">
                            {{ featureDesc }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Hand -->
        <div class="relative">
            <img src="/images/landing/right-hand.svg" alt="Right Hand" style="bottom: calc(-23vw - -11vw)"
                 class="absolute right-hand-animate-right transform translate-x-[100%] w-[31vw] -right-[85px] -z-[1]"
            />
        </div>
    </section>

    <section v-if="isMobile"
             class="relative w-full mt-[60px] z-[1]">
        <div class="relative">
            <div class="w-full mb-[100px] bg-gradient-to-t from-[#c5ffef5c] to-[#51FFE2] items-center justify-center text-center rounded-full border border-solid gap-5 border-[#00FFB73D] z-[1] relative flex flex-col px-2.5 pt-[62px]">
            <span class="flex items-center justify-center">
                <img src="/images/landing/features/hand-safe.svg" alt="Features Icon"
                     class="w-[177px] object-contain" />
            </span>
                <div class="flex flex-col text-center gap-2.5">
                <span class="text-[26px] font-bold text-[#0C2828]">
                    {{ lang.landing.features.featuresTitle }}
                </span>
                    <span class="text-[15px] font-medium text-[#0C2828]">
                    {{ featureDesc }}
                </span>
                </div>
            </div>
            <img src="/images/landing/right-hand.svg" alt="Right Hand"
                 class="block absolute w-[500px] -z-[1] -bottom-[170px] -right-[82px]"
            />
        </div>
        <div class="relative flex flex-col w-full gap-8">
            <div
                class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[45px] py-10 px-7 text-center border-2 border-[#00FFB73D]/30 relative">
                <div class="chat-1 flex items-center gap-4 mb-2">
                    <img src="https://i.pravatar.cc/150?img=1" alt="User"
                         class="w-8 h-8 rounded-full" />
                    <span class="text-[#1E1E1E] font-semibold">Jiji</span>
                </div>
                <div
                    class="chat-1 bg-[#22D15E] transform -rotate-2 flex items-center justify-between text-white p-4 rounded-2xl mb-4 max-w-[80%]">
                    <span>{{ chat1 }}</span>
                    <span class="text-sm ml-auto">16:50</span>
                </div>
                <div class="chat-2 flex items-center gap-4 mb-2 justify-end">
                    <span class="text-[#1E1E1E] font-semibold">Lana</span>
                    <img src="https://i.pravatar.cc/150?img=2" alt="User"
                         class="w-8 h-8 rounded-full" />
                </div>
                <div
                    class="chat-2 bg-white transform rotate-2 flex items-center justify-between text-[#1E1E1E] p-4 rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                    <span>{{ chat2 }}</span>
                    <span class="text-sm ml-auto">16:50</span>
                </div>
                <h3 class="text-5xl font-bold text-[#1E1E1E] mt-8 mb-4">{{ lang.landing.features.chat }}</h3>
<!--                <p class="text-[#1E1E1E]/70">-->
<!--                    {{ lang.landing.features.chatDescription }}-->
<!--                </p>-->
            </div>
            <div
                class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[45px] py-10 px-7 text-center border-2 border-[#00FFB73D]/30 relative">
                <div
                    class="wallet-animation bg-white transform rotate-2 rounded-2xl p-4 flex flex-col items-center justify-center mb-2">
                    <div class="text-5xl font-bold text-[#1E1E1E] mb-4">€450.00</div>
                    <div class="flex items-center gap-2 text-black mb-2">
                        <Icon name="Wallet" />
                        {{ lang.landing.features.availableFunds }}
                    </div>
                </div>
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="withdraw-animation flex-1 transform rotate-2 text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                        ↑ {{ lang.landing.features.walletWithdraw }}
                    </div>
                    <div
                        class="deposit-animation flex-1 transform -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                        {{ lang.landing.features.walletDeposit }} ↓
                    </div>
                </div>
                <h3 class="text-5xl font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.wallet }}</h3>
                <p class="text-[#1E1E1E]/70">
                    {{ walletDesc }}
                </p>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
