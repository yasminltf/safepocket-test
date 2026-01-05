<script setup>

import {Link} from "@inertiajs/vue3";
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

const zIndex = 9;
const element = '#transaction-path';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    // Content fades in quickly at the start, then stays visible
    enterTimeline.fromTo('.content-holder-rotate-animate', {opacity: 0}, {opacity: 1, duration: 0.4}, 0);
    enterTimeline.fromTo(
            '.content-rotate-animate',
            {rotateX: 45, y: '20%'},
            {rotateX: 0, y: 0, duration: 0.8},
            '<'
        );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    // Content slides out, minimal opacity change
    // Note: Hands are handled by the main timeline in Landing2.vue
    exitTimeline.to('.content-rotate-animate', {y: '-50%', scale: 0.9, duration: 1});
    exitTimeline.to('.content-holder-rotate-animate', {y: '-30%', duration: 1}, '<');
    
    // Only fade section at the very end
    exitTimeline.to('#transaction-path', {opacity: 0, duration: 0.3}, '>-0.3');
    exitTimeline.set('#transaction-path', {zIndex: 0}, '>');

    return exitTimeline;
};

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             id="transaction-path"
             v-if="!isMobile"
             class="min-h-screen z-[9] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:pb-20 md:pt-[60px] animate-on-scroll overflow-hidden">

        <div style="transform-origin: bottom" class="container h-full mx-auto px-4 relative content-holder-rotate-animate">
            <!-- Gradient Background -->
            <div class="absolute inset-0 rounded-[48px]"></div>

            <!-- Content -->
            <div class="relative z-10 content-rotate-animate content-to-scale-down">
                <div class="max-w-4xl mx-auto text-center mb-[2vw] pt-[1vw]">
                    <h2 class="text-[clamp(28px,3vw,48px)] font-bold text-[#1E1E1E] leading-[52px] mb-4">
                        {{ settings.section_title[currentLang] ?? '' }}
                    </h2>
                    <p class="text-[clamp(14px,1.3vw,18px)] text-[#1E1E1E]/80">
                        {{ settings.section_description[currentLang] ?? '' }}
                    </p>
                    <!-- Get Started Button -->
                    <div class="flex justify-center mt-[1.2vw]">
                        <Link :href="route('login', { tab: 'register' })"
                            class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-[clamp(12px,2vw,32px)] py-[clamp(10px,1.2vw,16px)] rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                            {{ lang?.landing?.transactionPath?.getStarted }}
                            <Icon name="arrow-right" size="xl" />
                        </Link>
                    </div>
                </div>

                <div class="grid md:grid-cols-1 lg:grid-cols-5 gap-6 md:gap-0 max-w-[1240px] mx-auto px-4 mt-4 relative" 
                style="z-index: 99999999; transform: translateZ(0);">
                    <template v-for="(step, index) in settings.boxes" :key="step.id">
                        <!-- Step Card -->
                        <div class="relative">
                            <div
                                class="p-[2.5px] rounded-[36px]"
                                :class="index % 2 === 0
                                    ? 'bg-gradient-to-t from-[#DCEAE7] to-transparent'
                                    : 'bg-gradient-to-b from-[#DCEAE7] to-transparent'
                                "
                            >
                                <!-- Inner Card -->
                                <div class="max-h-[375px] min-h-[315px] bg-[#F4FFFC] backdrop-blur-md rounded-[34px] pb-2.5 px-[clamp(12px,24px,34px)] text-center flex flex-col justify-center items-center">
                                    <div class="w-24 h-24 flex items-center justify-center mx-auto">
                                        <img :src="step.icon" :alt="step.title[currentLang]" loading="lazy" class="w-[clamp(46px,7vw,100%)]" />
                                    </div>
                                    <h3 class="text-[clamp(14px,1.3vw,18px)] h-[51px] font-bold text-[#1E1E1E] mb-2 line-clamp-2">
                                        {{ step.title[currentLang] ?? '' }}
                                    </h3>
                                    <p class="text-[#1E1E1E]/70 text-sm line-clamp-4 px-2">
                                        {{ step.description[currentLang] ?? '' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                
            </div>
        </div>
    </section>

    <section v-if="isMobile"
             id="transaction-path"
            class="relative w-full mt-[174px] z-[1]">
        <div class="w-full bg-gradient-to-t from-[rgba(255,255,255,0.21)] to-[rgba(150,255,225,0.85)] rounded-tl-[100px] rounded-tr-[100px] flex flex-col px-2.5 pt-[62px]">
            <div class="w-full flex flex-col items-center justify-center text-center gap-2.5">
                <span class="font-bold text-[26px] text-[#0C2828]">
                    {{ settings.section_title[currentLang] ?? '' }}
                </span>
                <span class="text-[#0C2828] text[15px] font-medium">
                    {{ settings.section_description[currentLang] ?? '' }}
                </span>
            </div>
            <div class="mt-[35px] flex flex-col w-full gap-[18px]">
                <template v-for="(step, index) in settings.boxes" :key="step.id">
                    <!-- Step Card -->
                    <div :class="`relative ${index === settings.boxes.length - 1 ? 'z-[1]' : ''}`">
                        <div
                            class="p-[2.5px] rounded-[36px]"
                            :class="index % 2 === 0
                                ? 'bg-gradient-to-t from-[#DCEAE7] to-transparent'
                                : 'bg-gradient-to-b from-[#DCEAE7] to-transparent'
                            "
                        >
                            <!-- Inner Card -->
                            <div class="h-[380px] px-[30px] bg-[#F4FFFC] backdrop-blur-md rounded-[34px] flex flex-col items-center justify-center text-center">
                                <div class="w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                    <img :src="step.icon" :alt="step.title[currentLang]" loading="lazy" 
                                         width="256" height="256"
                                         class="w-32 h-32" />
                                </div>
                                <h3 class="text-lg font-bold text-[#1E1E1E] mb-2 line-clamp-2">{{ step.title[currentLang] ?? '' }}</h3>
                                <p class="text-[#1E1E1E]/70 text-sm line-clamp-3">{{ step.description[currentLang] ?? '' }}</p>
                            </div>
                        </div>

                    
                    </div>
                </template>

                <!-- Right Hand -->
                <!-- <img src="/images/landing/right-hand.svg" alt="Right Hand" loading="lazy"
                     class="block absolute w-[500px] -bottom-[167px] -right-[82px] z-0"
                /> -->

                <!-- Get Started Button -->
                <div class="justify-center mt-16 hidden">
                    <Link :href="route('login', { tab: 'register' })"
                          class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                        {{ lang?.landing?.transactionPath?.getStarted }}
                        <Icon name="arrow-right" size="xl" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
    <!-- Left Hand -->
    <!-- <img src="/images/landing/left-hand.svg" alt="Left Hand" loading="lazy"
         class="z-0 block absolute w-[500px] -rotate-[30deg] top-[50px] -left-[130px]"
    /> -->
</template>

<style scoped>
@media (min-width: 1200px) 
{
    .content-to-scale-down
    {
        scale: 0.8;
    }
}
@media (min-height: 600px) and (max-height: 700px)
{
    .content-to-scale-down
    {
        scale: 0.77;
    }

    .content-to-scale-down > div:first-child
    {
        padding-top: 0;
    }
}
</style>
