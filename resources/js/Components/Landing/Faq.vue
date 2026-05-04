<script setup>
    import Icon from "@/Components/Icon.vue";
    import { nextTick, inject, onMounted, ref, watch, computed } from "vue";
    import { PerfectScrollbar } from "vue3-perfect-scrollbar";
    import { Head } from "@inertiajs/vue3";
    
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

    const getLocalizedText = (value) => {
        if (!value) return '';
        const langKey = currentLang?.value || 'en';
        if (typeof value === 'string') return value;
        return value?.[langKey] ?? value?.['en'] ?? '';
    };

    const faqSchemaJson = computed(() => {
        const faqs = Array.isArray(props.settings?.faqs) ? props.settings.faqs : [];
        const schema = {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": faqs
                .map((faq) => {
                    const question = getLocalizedText(faq?.question);
                    const answer = getLocalizedText(faq?.answer);
                    if (!question || !answer) return null;
                    return {
                        "@type": "Question",
                        "name": question,
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": answer,
                        },
                    };
                })
                .filter(Boolean),
        };

        return JSON.stringify(schema);
    });
    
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
    
        // Ensure FAQ is fully visible (no fading)
        enterTimeline.set('#faq', {opacity: 1, zIndex: 6}, 0);
        
        enterTimeline.fromTo(
            '.faq-questions',
            {y: '20%'},
            {y: 0, duration: 1},
            0
        );
        enterTimeline.fromTo(
            '.faq-title-animate',
            {x: 20},
            {x: 0, duration: 1},
            0.1
        );
        enterTimeline.fromTo(
            '.faq-desc-animate',
            {x: 20, y: 10},
            {x: 0, y: 0, duration: 1},
            0.1
        );
        enterTimeline.fromTo(
            '.bottom-hand-animate',
            {y: '100%'},
            {
                y: 0,
                duration: 1,
                onComplete: () => {
                    bottomHandShake.play();
                },
                onReverseComplete: () => {
                    bottomHandShake.pause();
                },
            },
            0.1
        );
    
        return enterTimeline;
    };
    
    const exitAnimations = () => {
    
        if (exitTimeline)
            return exitTimeline;
    
        exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});
    
        // Lower z-index IMMEDIATELY so Final appears on top
        exitTimeline.set('#faq', {zIndex: 0}, 0);
        
        // Slide out animations
        exitTimeline.to(
            '.bottom-hand-animate, .faq-questions',
            {
                y: '-30%',
                duration: 1,
                onStart: () => {
                    bottomHandShake.pause();
                },
                onReverseComplete: () => {
                    bottomHandShake.play();
                },
            },
            0
        );
    
        return exitTimeline;
    };
    
    const isImage = (url) => {
        return /\.(jpeg|jpg|gif|png|webp|svg)$/i.test(url);
    };
    
    const isVideo = (url) => {
        return /\.(mp4|webm|ogg|mov|avi|mkv)$/i.test(url);
    };
    
    const faqScrollContainer = ref(null);
    const ps = ref(null);
    
    const scrollFaqUp = () => {
        if (ps.value && ps.value.$el) {
            ps.value.$el.scrollTop -= 100;
            ps.value.update();
        }
    };
    
    const scrollFaqDown = () => {
        if (ps.value && ps.value.$el) {
            ps.value.$el.scrollTop += 100;
            ps.value.update();
        }
    };
    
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
    
    // PerfectScrollbar options
    const scrollbarOptions = {
        wheelSpeed: 1,
        wheelPropagation: false,
        minScrollbarLength: 20,
        suppressScrollX: true
    };
</script>
    
<template>
    <Head>
        <component :is="'script'" type="application/ld+json" v-html="faqSchemaJson" />
    </Head>

    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                v-if="!isMobile"
                id="faq"
                class="min-h-screen z-[6] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden">
        <div class="container h-full mx-auto px-4 z-10">
            <div class="max-w-[1100px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Left Side - Low Transaction Fees -->
                <div class="md:col-span-5">
                    <div
                        class="left-side-animate shadow-sm bg-gradient-to-b from-[#96FFE1D9]/85 via-white/20 via-60% to-white/20 backdrop-blur-md rounded-[48px] p-3 h-full">
                        <!-- Image Container -->
                        <div class="rounded-[32px] w-full h-1/2 overflow-hidden mb-2 aspect-[4/3]">
                            <img v-if="isImage(settings.main_card.file[currentLang] ?? settings.main_card.file['en'] )" :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en'] " alt="Low Transaction Fees" loading="lazy"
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
                            <h2 class="faq-title-animate text-3xl font-bold text-[#1E1E1E] mb-0">
                                {{ settings.main_card.title[currentLang] ?? '' }}
                            </h2>
                            <p class="faq-desc-animate text-[#1E1E1E]/70 text-md px-4">
                                {{ settings.main_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - FAQ Content -->
                <div
                    class="faq-questions gradient-border-container relative md:col-span-7 h-[clamp(70vh,6vw,100vh)]  bg-gradient-to-b from-[#fff] to-transparent backdrop-blur-md rounded-[48px] p-8 md:p-12">
                    <div class="gradient-border-mask gradient-border--top-to-bottom"></div>
                    <!-- <div class="absolute top-[120px] left-0 flex flex-col items-center justify-between h-[70%] z-10">
                        <button
                            @click="scrollFaqUp"
                            class="p-2 w-full"
                        >
                            <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g filter="url(#filter0_f_1838_68025)">
                                <rect x="11.0835" y="11.084" width="37.3333" height="37.3333" rx="7" fill="#22D15E" fill-opacity="0.25"/>
                                </g>
                                <g filter="url(#filter1_f_1838_68025)">
                                <rect x="6.41675" y="6.41699" width="37.3333" height="37.3333" rx="7" fill="#22D15E" fill-opacity="0.25"/>
                                </g>
                                <rect x="8.75" y="8.75" width="37.3333" height="37.3333" rx="7" fill="#22D15E"/>
                                <path d="M31.743 35.997C31.3703 36.1266 30.9937 36.1875 30.6133 36.1797C30.2328 36.172 29.864 36.0786 29.5069 35.8997L23.1388 32.9345L23.5763 31.9622C23.7384 31.6382 23.9652 31.375 24.2569 31.1728C24.5486 30.9706 24.8726 30.8529 25.2291 30.8199L26.8819 30.6984L24.1597 23.2365C24.0624 22.9773 24.0705 22.73 24.184 22.4947C24.2974 22.2595 24.4837 22.0935 24.743 21.997C25.0023 21.9004 25.2492 21.9085 25.4838 22.0213C25.7185 22.134 25.8847 22.3204 25.9826 22.5803L28.3159 28.9727L29.2395 28.6324L28.243 25.8859C28.1458 25.6266 28.1539 25.3793 28.2673 25.144C28.3807 24.9088 28.5671 24.7428 28.8263 24.6463C29.0856 24.5497 29.3325 24.5578 29.5672 24.6706C29.8018 24.7834 29.968 24.9697 30.0659 25.2296L31.0624 27.9761L31.9618 27.6359L31.3055 25.8129C31.2083 25.5537 31.2164 25.3067 31.3298 25.0721C31.4432 24.8375 31.6296 24.6712 31.8888 24.5734C32.1481 24.4755 32.395 24.4836 32.6297 24.5977C32.8643 24.7117 33.0305 24.8981 33.1284 25.1567L33.7847 26.9796L34.7083 26.6393C34.6111 26.3801 34.6192 26.1331 34.7326 25.8985C34.846 25.6639 35.0324 25.4976 35.2916 25.3997C35.5509 25.3019 35.7978 25.31 36.0324 25.424C36.2671 25.5381 36.4333 25.7245 36.5312 25.9831L37.868 29.6289C38.2407 30.6497 38.2041 31.6424 37.7581 32.6068C37.3122 33.5713 36.5792 34.2395 35.559 34.6115L31.743 35.997ZM21.7048 29.3615C20.8784 28.3245 20.2465 27.1821 19.809 25.9345C19.3715 24.6868 19.1527 23.3986 19.1527 22.0699C19.1527 21.6324 19.177 21.1949 19.2256 20.7574C19.2743 20.3199 19.3472 19.8824 19.4444 19.4449L17.743 21.1463L16.7222 20.1254L20.1249 16.7227L23.5277 20.1254L22.5069 21.1463L20.927 19.5907C20.8136 19.9958 20.7326 20.4048 20.684 20.8177C20.6354 21.2305 20.6111 21.6479 20.6111 22.0699C20.6111 23.2041 20.7935 24.3021 21.1584 25.3638C21.5233 26.4254 22.0538 27.4093 22.7499 28.3154L21.7048 29.3615Z" fill="white"/>
                                <defs>
                                <filter id="filter0_f_1838_68025" x="4.66683" y="4.66732" width="50.1666" height="50.1663" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="3.20833" result="effect1_foregroundBlur_1838_68025"/>
                                </filter>
                                <filter id="filter1_f_1838_68025" x="8.10623e-05" y="0.000325203" width="50.1666" height="50.1663" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="3.20833" result="effect1_foregroundBlur_1838_68025"/>
                                </filter>
                                </defs>
                            </svg>
                        </button>

                        <button
                            @click="scrollFaqDown"
                            class="p-2 w-full"
                        >
                            <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g filter="url(#filter0_f_1838_68032)">
                                <rect width="37.3333" height="37.3333" rx="7" transform="matrix(1 0 0 -1 11.0835 43.75)" fill="#22D15E" fill-opacity="0.25"/>
                                </g>
                                <g filter="url(#filter1_f_1838_68032)">
                                <rect width="37.3333" height="37.3333" rx="7" transform="matrix(1 0 0 -1 6.41675 48.417)" fill="#22D15E" fill-opacity="0.25"/>
                                </g>
                                <rect width="37.3333" height="37.3333" rx="7" transform="matrix(1 0 0 -1 8.75 46.084)" fill="#22D15E"/>
                                <path d="M31.743 18.837C31.3703 18.7074 30.9937 18.6465 30.6133 18.6542C30.2328 18.662 29.864 18.7554 29.5069 18.9342L23.1388 21.8995L23.5763 22.8717C23.7384 23.1958 23.9652 23.459 24.2569 23.6612C24.5486 23.8634 24.8726 23.981 25.2291 24.0141L26.8819 24.1356L24.1597 31.5974C24.0624 31.8567 24.0705 32.104 24.184 32.3392C24.2974 32.5745 24.4837 32.7404 24.743 32.837C25.0023 32.9336 25.2492 32.9255 25.4838 32.8127C25.7185 32.6999 25.8847 32.5136 25.9826 32.2537L28.3159 25.8613L29.2395 26.2016L28.243 28.9481C28.1458 29.2074 28.1539 29.4547 28.2673 29.6899C28.3807 29.9252 28.5671 30.0911 28.8263 30.1877C29.0856 30.2843 29.3325 30.2762 29.5672 30.1634C29.8018 30.0506 29.968 29.8643 30.0659 29.6044L31.0624 26.8579L31.9618 27.1981L31.3055 29.021C31.2083 29.2803 31.2164 29.5273 31.3298 29.7619C31.4432 29.9965 31.6296 30.1628 31.8888 30.2606C32.1481 30.3585 32.395 30.3504 32.6297 30.2363C32.8643 30.1223 33.0305 29.9359 33.1284 29.6773L33.7847 27.8544L34.7083 28.1947C34.6111 28.4539 34.6192 28.7009 34.7326 28.9355C34.846 29.1701 35.0324 29.3364 35.2916 29.4342C35.5509 29.5321 35.7978 29.524 36.0324 29.4099C36.2671 29.2959 36.4333 29.1095 36.5312 28.8509L37.868 25.2051C38.2407 24.1842 38.2041 23.1916 37.7581 22.2272C37.3122 21.2627 36.5792 20.5945 35.559 20.2224L31.743 18.837ZM21.7048 25.4724C20.8784 26.5095 20.2465 27.6518 19.809 28.8995C19.3715 30.1472 19.1527 31.4354 19.1527 32.7641C19.1527 33.2016 19.177 33.6391 19.2256 34.0766C19.2743 34.5141 19.3472 34.9516 19.4444 35.3891L17.743 33.6877L16.7222 34.7086L20.1249 38.1113L23.5277 34.7086L22.5069 33.6877L20.927 35.2433C20.8136 34.8382 20.7326 34.4292 20.684 34.0163C20.6354 33.6035 20.6111 33.186 20.6111 32.7641C20.6111 31.6298 20.7935 30.5319 21.1584 29.4702C21.5233 28.4086 22.0538 27.4247 22.7499 26.5185L21.7048 25.4724Z" fill="white"/>
                                <defs>
                                <filter id="filter0_f_1838_68032" x="4.66683" y="0.000325203" width="50.1666" height="50.1663" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="3.20833" result="effect1_foregroundBlur_1838_68032"/>
                                </filter>
                                <filter id="filter1_f_1838_68032" x="8.10623e-05" y="4.66732" width="50.1666" height="50.1663" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="3.20833" result="effect1_foregroundBlur_1838_68032"/>
                                </filter>
                                </defs>
                            </svg>
                        </button>
                    </div> -->
                    <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                        {{ settings.faq.title[currentLang] ?? '' }}
                    </h2>
                    <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                        {{ settings.faq.subtitle[currentLang] ?? '' }}
                    </p>

                    <!-- FAQ Items with PerfectScrollbar -->
                    <PerfectScrollbar
                        ref="ps"
                        :options="scrollbarOptions"
                        class="space-y-6 h-[85%] pr-[25px]"
                    >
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
                    </PerfectScrollbar>
                    
                </div>
                <img alt="bottom-hand" src="/images/landing/bottom-hand.webp" loading="eager" fetchpriority="high" width="400" height="400" class="bottom-hand-animate absolute z-[1] -bottom-[40px] -left-[120px]">
            </div>
        </div>
    </section>

    <section v-if="isMobile"
                id="faq"
                class="relative w-full mt-[60px] z-[1]">
        <div class="relative rounded-[50px] z-[1] flex px-2.5 py-3.5 flex-col items-center backdrop-blur-md justify-center w-full text-center gap-4 bg-gradient-to-t from-[#c5ffef5c] to-[#51FFE2]">
            <span class="flex items-center justify-center w-full rounded-[50px]">
                <img v-if="isImage(settings.main_card.file[currentLang] ?? settings.main_card.file['en'] )" :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en'] " alt="Low Transaction Fees" loading="lazy"
                        class="w-full h-full object-cover" />
                <!-- <video
                    ref="videoPlayer"
                    v-else-if="isVideo(settings.main_card.file[currentLang] ?? settings.main_card.file['en'])"
                    width="640"
                    height="360"
                    controls
                >
                    <source :src="settings.main_card.file[currentLang] ?? settings.main_card.file['en'] " type="video/mp4" />
                    Your browser does not support the video tag.
                </video> -->
                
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
            <img src="/images/landing/bottom-hand.webp" loading="eager"
                    alt="bottom-hand"
                    width="400" height="400"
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
    .faq-questions {
    overflow-x: visible !important;
    overflow-y: hidden; /* still managed by PS */
}
/* Scrollbar rail (track) - always visible */
:deep(.ps__rail-y) {
    z-index: 999;
    opacity: 1 !important;
    background-color: rgba(34, 209, 94, 0.1) !important;
    width: 8px !important;
    border-radius: 4px !important;
    margin-top: 0px !important;
    right: 0px !important;
}

:deep(.ps__rail-y:hover) {
    background-color: rgba(34, 209, 94, 0.15) !important;
    width: 10px !important;
}

/* Scrollbar thumb (draggable part) */
:deep(.ps__thumb-y) {
    background-color: #22d15eba !important;
    width: 8px !important;
    border-radius: 4px !important;
    right: 0 !important;
    opacity: 0.8 !important;
}

:deep(.ps__thumb-y:hover) {
    background-color: #22d15fe4 !important;
    width: 10px !important;
    opacity: 1 !important;
}

/* Ensure it's always visible */
:deep(.ps--active-y > .ps__rail-y) {
    display: block !important;
}
</style>     
    
