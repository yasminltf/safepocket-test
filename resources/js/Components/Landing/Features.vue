<script setup>

import Icon from "@/Components/Icon.vue";
import {computed, inject, onMounted, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const props = defineProps(
    {
        settings: {
            type: Object,
            required: true,
        }
    }
);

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

    // Ensure fully visible immediately (no fading)
    enterTimeline.set('#features', {opacity: 1, zIndex: 7}, 0);
    
    enterTimeline.fromTo(
        '.chat-box-wrapper, .wallet-box-wrapper, .connector-line-wrapper',
        {y: '20%'},
        {y: 0, duration: 1},
        0
    );
    enterTimeline.fromTo(
        '.features-box-wrapper',
        {x: '-30%'},
        {
            x: 0,
            duration: 1,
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
        0.1
    );
    enterTimeline.fromTo(
        '.right-hand-animate-right',
        {x: '30%'},
        {x: 0, duration: 1},
        0.1
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    // Slide out without aggressive fading
    exitTimeline.to(
        '.wallet-box-wrapper, .connector-line-wrapper, .chat-box-wrapper',
        {
            y: '-30%',
            duration: 1,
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
        },
        0
    );
    exitTimeline.to(
        '.features-box-wrapper',
        {x: '-30%', duration: 1},
        0
    );
    exitTimeline.to(
        '.right-hand-animate-right',
        {x: '30%', duration: 1},
        0
    );
    // Lower z-index immediately so next section appears on top (no fading)
    exitTimeline.set('#features', {zIndex: 0}, 0);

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
            <div class="relative flex justify-between gap-[clamp(12px,3.5vw,48px)] z-10">
                <div class="connector-line-wrapper absolute -z-[1] left-[151px] right-0">
                    <svg width="838" height="926" viewBox="0 0 838 926" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.86206 925.37V102.312C1.86206 47.0831 46.6336 2.31152 101.862 2.31152H408.801C464.03 2.31152 508.801 47.083 508.801 102.312V300.267C508.801 355.496 553.573 400.267 608.801 400.267H837.404" stroke="#1DE8B5" stroke-width="3" stroke-dasharray="8 8"/>
                    </svg>
                </div>

                <div class="flex gap-[clamp(10px,5vw,70px)]">
                    <!-- Chat Box -->
                    <div class="chat-box-wrapper flex w-[clamp(180px,23vw,390px)] md:col-span-4 md:mt-16">
                        <div
                            class="bg-gradient-to-b mt-auto shadows-md from-[#26FFC3]/40 via-white/30 via-75% to-white/0 backdrop-blur-md rounded-[32px] p-[clamp(12px,1.3vw,24px)] text-center border-2 border-[#D8ECE7]/80 relative">
                            <div class="chat-1 flex items-center gap-4 mb-2">
                                <img src="https://i.pravatar.cc/150?img=1" alt="User" loading="lazy"
                                     width="64" height="64"
                                     class="w-8 h-8 rounded-full" />
                                <span class="text-[#1E1E1E] font-semibold">{{ settings.chat_card.user1_name[currentLang] ?? '' }}</span>
                            </div>
                            <div
                                :class="`chat-1 bg-[#22D15E] ${currentLang === 'ru' ? 'text-[clamp(12px,1vw,16px)]' : 'text-[clamp(12px,1.1vw,16px)]'} transform -rotate-2 flex items-center justify-between text-white p-[clamp(10px,1vw,16px)] rounded-2xl mb-4 max-w-[80%]`">
                                <span>{{ settings.chat_card.user1_message[currentLang] ?? '' }}</span>
                                <span class="text-sm ml-auto">16:50</span>
                            </div>
                            <div class="chat-2 flex items-center gap-4 mb-2 justify-end">
                                <span class="text-[#1E1E1E] font-semibold">{{ settings.chat_card.user2_name[currentLang] ?? '' }}</span>
                                <img src="https://i.pravatar.cc/150?img=2" alt="User" loading="lazy"
                                     width="64" height="64"
                                     class="w-8 h-8 rounded-full" />
                            </div>
                            <div
                                class="chat-2 bg-white transform rotate-2 text-[clamp(12px,1.1vw,16px)] flex items-center justify-between text-[#1E1E1E] p-[clamp(10px,1vw,16px)] rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                                <span>{{ settings.chat_card.user2_message[currentLang] ?? '' }}</span>
                                <span class="text-sm ml-auto">16:50</span>
                            </div>
                            <h3 class="text-[clamp(32px,3vw,60px)] font-bold text-[#1E1E1E] mt-[clamp(10px,1vw,32px)] mb-4">{{ settings.chat_card.title[currentLang] ?? '' }}</h3>
                           <p :class="`text-[#1E1E1E]/60 ${currentLang === 'ru' ? 'text-[clamp(12px,1vw,16px)]' : 'text-[clamp(12px,1.1vw,16px)]'}`">
                                {{ settings.chat_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>

                    <!-- Wallet Box -->
                    <div class="wallet-box-wrapper w-[clamp(180px,23vw,390px)] flex flex-col items-center justify-center md:col-span-4">
                        <div
                            class="bg-gradient-to-t from-[#26FFC3]/40 via-white/30 via-75% to-white/0 shadow-sm backdrop-blur-md rounded-[32px] p-[clamp(12px,1.3vw,24px)] text-center border-2 border-[#D8ECE7]/80 relative">
                            <div
                                class="wallet-animation bg-white transform rotate-2 rounded-2xl p-[clamp(12px,1.5vw,20px)] flex flex-col items-center justify-center mb-2">
                                <div class="text-[clamp(24px,2.2vw,48px)] font-bold text-[#1E1E1E] mb-4">{{ settings.wallet_card.fund_value }}</div>
                                <div class="flex items-center gap-2 text-black mb-2">
                                    <Icon name="Wallet" />
                                    {{ lang?.landing?.features?.availableFunds }}
                                </div>
                            </div>
                            <div class="flex items-center gap-4 mb-8">
                                <div
                                    class="withdraw-animation flex-1 transform rotate-2 text-[clamp(12px,1.1vw,16px)] text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                                    ↑ {{ lang?.landing?.features?.walletWithdraw }}
                                </div>
                                <div
                                    class="deposit-animation flex-1 transform text-[clamp(12px,1.1vw,16px)] -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                                    {{ lang?.landing?.features?.walletDeposit }} ↓
                                </div>
                            </div>
                            <h3 class="text-[clamp(32px,3vw,60px)] font-bold text-[#1E1E1E] mb-4">{{ settings.wallet_card.title[currentLang] ?? '' }}</h3>
                            <p :class="`text-[#1E1E1E]/60 ${currentLang === 'ru' ? 'text-[clamp(12px,1vw,16px)]' : 'text-[clamp(12px,1.1vw,16px)]'}`">
                                {{ settings.wallet_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Features Box -->
                <div class="features-box-wrapper w-[37%] shrink relative md:col-span-4">
                    <div
                        class="bg-gradient-to-b from-[#26FFC3]/40 via-white/30 via-75% to-white/0 shadow-sm backdrop-blur-md border-2 border-[#D8ECE7]/80 rounded-full aspect-square p-12 relative flex flex-col items-center justify-start">
                        <!-- Features Icon -->
                        <div class="w-1/2 h-auto mb-[-10px]">
                            <img :src="settings.main_card.icon" alt="Features Icon" loading="lazy"
                                 class="w-full h-full object-contain" />
                        </div>
                        <span class="text-[60px] font-bold text-[#1E1E1E]">{{ settings.main_card.title[currentLang] ?? '' }}</span>
                        <p class="text-[#1E1E1E]/60 text-center text-[14px] font-medium">
                            {{ settings.main_card.description[currentLang] ?? '' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Hand -->
        <div class="relative">
            <img src="/images/landing/right-hand.webp" alt="Right Hand" loading="lazy" style="bottom: calc(-23vw - -15vw)"
                 class="features-right-hand absolute right-hand-animate-right transform translate-x-[100%] w-[31vw] -right-[35px] -z-[1]"
            />
        </div>
    </section>

    <section v-if="isMobile"
             id="features"
             class="relative w-full mt-[60px] z-[1]">
        <div class="relative">
            <div class="w-full mb-[100px] bg-gradient-to-b from-[#26FFC3]/40 via-white/30 via-75% to-white/0 shadow-sm items-center justify-center text-center rounded-full border border-solid border-[#00FFB73D] z-[1] relative flex flex-col px-2.5 pt-[28px]">
            <span class="flex items-center justify-center">
                <img :src="settings.main_card.icon" alt="Features Icon" loading="lazy"
                     class="w-[177px] object-contain" />
            </span>
            <div class="flex flex-col text-center gap-2.5 px-[30px] pb-[62px]">
                <span class="text-[26px] font-bold text-[#0C2828]">
                    {{ settings.main_card.title[currentLang] ?? '' }}
                </span>
                    <span class="text-[15px] font-medium text-[#0C2828]">
                    {{ settings.main_card.description[currentLang] ?? '' }}
                </span>
                </div>
            </div>
            <img src="/images/landing/right-hand.webp" alt="Right Hand" loading="lazy"
                 class="block absolute w-[500px] -z-[1] -bottom-[170px] -right-[82px]"
            />
        </div>
        <div class="relative flex flex-col w-full gap-8">
            <div
                class="bg-gradient-to-b from-[#26FFC3]/40 via-white/30 via-75% to-white/0 backdrop-blur-md rounded-[32px] py-10 px-7 text-center border-2 border-[#D8ECE7]/80 relative">
                <div class="chat-1 flex items-center gap-4 mb-2">
                    <img src="https://i.pravatar.cc/150?img=1" alt="User" loading="lazy"
                         width="64" height="64"
                         class="w-8 h-8 rounded-full" />
                    <span class="text-[#1E1E1E] font-semibold">{{ settings.chat_card.user1_name[currentLang] ?? '' }}</span>
                </div>
                <div
                    class="chat-1 bg-[#22D15E] transform -rotate-2 flex items-center justify-between text-white p-4 rounded-2xl mb-4 max-w-[80%]">
                    <span>{{ settings.chat_card.user1_message[currentLang] ?? '' }}</span>
                    <span class="text-sm ml-auto">16:50</span>
                </div>
                <div class="chat-2 flex items-center gap-4 mb-2 justify-end">
                    <span class="text-[#1E1E1E] font-semibold">{{ settings.chat_card.user2_name[currentLang] ?? '' }}</span>
                    <img src="https://i.pravatar.cc/150?img=2" alt="User" loading="lazy"
                         width="64" height="64"
                         class="w-8 h-8 rounded-full" />
                </div>
                <div
                    class="chat-2 bg-white transform rotate-2 flex items-center justify-between text-[#1E1E1E] p-4 rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                    <span>{{ settings.chat_card.user2_message[currentLang] ?? '' }}</span>
                    <span class="text-sm ml-auto">16:50</span>
                </div>
                <h3 class="text-5xl font-bold text-[#1E1E1E] mt-8 mb-4">{{ settings.chat_card.title[currentLang] ?? '' }}</h3>
               <p class="text-[#1E1E1E]/60">
                   {{ settings.chat_card.description[currentLang] ?? '' }}
               </p>
            </div>
            <div
                class="bg-gradient-to-t from-[#26FFC3]/40 via-white/30 via-75% to-white/0 backdrop-blur-md rounded-[32px] py-10 px-7 text-center border-2 border-[#D8ECE7]/80 relative">
                <div
                    class="wallet-animation bg-white transform rotate-2 rounded-2xl p-4 flex flex-col items-center justify-center mb-2">
                    <div class="text-5xl font-bold text-[#1E1E1E] mb-4">{{ settings.wallet_card.fund_value }}</div>
                    <div class="flex items-center gap-2 text-black mb-2">
                        <Icon name="Wallet" />
                        {{ lang?.landing?.features?.availableFunds }}
                    </div>
                </div>
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="withdraw-animation flex-1 transform rotate-2 text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                        ↑ {{ lang?.landing?.features?.walletWithdraw }}
                    </div>
                    <div
                        class="deposit-animation flex-1 transform -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                        {{ lang?.landing?.features?.walletDeposit }} ↓
                    </div>
                </div>
                <h3 class="text-5xl font-bold text-[#1E1E1E] mb-4">{{ settings.wallet_card.title[currentLang] ?? '' }}</h3>
                <p class="text-[#1E1E1E]/60">
                    {{ settings.wallet_card.description[currentLang] ?? '' }}
                </p>
            </div>
        </div>
    </section>
</template>

<style scoped>
@media (min-height: 600px) and (max-height: 700px)
{
    .container
    {
        scale: 0.8;
        margin-top: -48px;
    }

    .features-right-hand
    {
        bottom: calc(-7vw);
    }
}
</style>
