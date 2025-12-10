<script setup>

import Icon from "@/Components/Icon.vue";
import {nextTick, inject, onMounted, ref, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const emit = defineEmits(['faqToggle']);

const props = defineProps(
    {
        settings: {
            type: Object,
            required: true,
        }
    }
);

props.settings.faqs.forEach(faq => {
    faq.isOpen = false;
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

const isImage = (url) => {
    return /\.(jpeg|jpg|gif|png|webp|svg)$/i.test(url);
};

const isVideo = (url) => {
    return /\.(mp4|webm|ogg|mov|avi|mkv)$/i.test(url);
};

const faqScrollContainer = ref(null)

const scrollFaqUp = () => {
    faqScrollContainer.value.scrollBy({
        top: -100, // adjust as needed
        behavior: 'smooth'
    })
}

const scrollFaqDown = () => {
    faqScrollContainer.value.scrollBy({
        top: 100, // adjust as needed
        behavior: 'smooth'
    })
}

onMounted(() => {
    gsap.set('.bottom-hand-animate', { scale: 0.7 });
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

const videoPlayer = ref(null);

watch(currentLang, async (newFile, oldFile) => {
    if (videoPlayer.value) {
        videoPlayer.value.pause();
        videoPlayer.value.currentTime = 0;
        await nextTick();
        videoPlayer.value.load();
    }
});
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
                            <img v-if="isImage(settings.main_card.file[currentLang] ?? settings.main_card.file['en'] )" :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en'] " alt="Low Transaction Fees"
                                 class="w-full h-full object-cover" />
                            <video
                                ref="videoPlayer"
                                v-else-if="isVideo(settings.main_card.file[currentLang] ?? settings.main_card.file['en'])"
                                width="640"
                                height="360"
                                controls
                            >
                                <source :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en']" type="video/mp4" />
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <!-- Content -->
                        <div class="flex flex-col gap-4 justify-center items-center text-center">
                            <h2 class="faq-title-animate text-3xl font-bold text-[#1E1E1E] mb-4">
                                {{ settings.main_card.title[currentLang] ?? '' }}
                            </h2>
                            <p class="faq-desc-animate text-[#1E1E1E]/70 text-xs font-semibold">
                                {{ settings.main_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - FAQ Content -->
                <div
                    class="faq-questions relative hide-scrollbar md:col-span-7 h-[clamp(70vh,6vw,100vh)] overflow-y-auto bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[48px] p-8 md:p-12 border-2 border-[#00FFB73D]/30">
                    <div class="absolute right-0 flex flex-col items-center justify-center">
                        <button
                            @click="scrollFaqUp"
                            class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md text-black px-4 py-2 rounded-t w-full"
                        >
                            ↑ Scroll Up
                        </button>

                        <!-- Scroll Down Button -->
                        <button
                            @click="scrollFaqDown"
                            class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md text-black px-4 py-2 rounded-b w-full"
                        >
                            ↓ Scroll Down
                        </button>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                        {{ settings.faq.title[currentLang] ?? '' }}
                    </h2>
                    <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                        {{ settings.faq.subtitle[currentLang] ?? '' }}
                    </p>

                    <!-- FAQ Items -->
                    <div class="space-y-6 h-[85%] overflow-y-auto hide-scrollbar" ref="faqScrollContainer">
                        <div v-for="faq in settings.faqs" :key="faq.id" class="border-b border-[#1E1E1E]/10 pb-6">
                            <button @click="emit('toggleFaq', faq)"
                                    class="w-full flex items-center justify-between text-left group">
                                <span
                                    class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors">
                                    {{ faq.question[currentLang] ?? '' }}
                                </span>
                                <div
                                    :class="`${faq.isOpen ? '' : 'rotate-180'} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`">
                                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </button>
                            <div v-if="faq.isOpen" class="mt-4 text-[#1E1E1E]/70 transition-all">
                                {{ faq.answer[currentLang] ?? '' }}
                            </div>
                        </div>
                    </div>
                </div>
                <img alt="bottom-hand" src="/images/landing/bottom-hand.png" class="bottom-hand-animate absolute z-[1] -bottom-[30px] -left-[70px]">
            </div>
        </div>
    </section>

    <section v-if="isMobile"
             id="faq"
             class="relative w-full mt-[60px] z-[1]">
        <div class="relative rounded-[50px] z-[1] flex px-2.5 py-3.5 flex-col items-center backdrop-blur-md justify-center w-full text-center gap-4 bg-gradient-to-t from-[#c5ffef5c] to-[#51FFE2]">
            <span class="flex items-center justify-center w-full rounded-[50px]">
                <img v-if="isImage(settings.main_card.file[currentLang] ?? settings.main_card.file['en'] )" :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en'] " alt="Low Transaction Fees"
                     class="w-full h-full object-cover" />
                <video
                    ref="videoPlayer"
                    v-else-if="isVideo(settings.main_card.file[currentLang] ?? settings.main_card.file['en'])"
                    width="640"
                    height="360"
                    controls
                >
                    <source :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en'] " type="video/mp4" />
                    Your browser does not support the video tag.
                </video>
            </span>
            <div class="flex flex-col items-center w-full text-center">
                <h2 class="text-[26px] font-bold text-[#0C2828]">
                    {{ settings.main_card.title[currentLang] ?? '' }}
                </h2>
                <span class="text-[#0C2828] text-[15px] font-medium">
                    {{ settings.main_card.description[currentLang] ?? '' }}
                </span>
            </div>
        </div>
        <div class="bg-gradient-to-t from-white/20 text-center rounded-[50px] relative mt-[300px] to-[rgba(38,255,219)]/10 flex flex-col items-center justify-center px-[15px] pt-[51px] pb-[34px] rounded-[50px">
            <img src="/images/landing/bottom-hand.png"
                 alt="bottom-hand"
                 class="absolute bottom-[100%] -left-[98px]">
            <h2 class="text-[26px] font-bold text-[#0C2828]">
                {{ settings.faq.title[currentLang] ?? '' }}
            </h2>
            <span class="text-[18px] text-black font-normal">
                {{ settings.faq.subtitle[currentLang] ?? '' }}
            </span>
            <div class="p-[30px] ">
                <div v-for="faq in settings.faqs" :key="faq.id" class="border-b border-[#1E1E1E]/10 py-[15px]">
                    <div @click="emit('toggleFaq', faq)"
                         class="w-full flex items-start justify-between text-left group">
                        <span
                            class="text-[18px] font-bold text-[#202020] group-hover:text-[#22D15E] transition-colors">
                            {{ faq.question[currentLang] ?? '' }}
                        </span>
                        <div
                            :class="`${faq.isOpen ? '' : 'rotate-180'} transition-transform w-5 h-5 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`">
                            <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div v-if="faq.isOpen" class="mt-[13px] text-[15px] text-left font-normal text-black transition-all">
                        {{ faq.answer[currentLang] ?? '' }}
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
