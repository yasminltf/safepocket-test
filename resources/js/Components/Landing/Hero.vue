<script setup>

import {Link} from "@inertiajs/vue3";
import Icon from "@/Components/Icon.vue";
import {computed, onMounted, ref, watch} from "vue";
import Navigation from "@/Components/Landing/Navigation.vue";

const props = defineProps({
    lang: Object,
    currentLang: Object,
    animateIn: Boolean,
    isSecondHero: Boolean
});

const animatedStars = ref(null);
const emit = defineEmits(['changeLang']);
const currentSlide = ref(0);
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

const slides = computed(() => {
    switch (props.currentLang)
    {
        case 'et': return EtSlides;
        case 'ru': return RuSlides;
        default: return EnSlides;
    }
});

onMounted(() => {
    const stars = document.querySelectorAll('.animated-stars-wrapper > div');

    stars.forEach((star, index) => {

        if (index < 4)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 500);

        if (index > 4 && index < 8)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 1500);

        if (index > 8 && index < 12)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 2500);

        if (index > 12 && index < 16)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 4000);

    });
});

</script>

<template>
    <div :class="`${animateIn ? 'hero-do-animate' : ''} ${isSecondHero ? 'do-shake-hands' : ''} bg-[#A4F6E1] w-full h-screen p-[15px]`">
        <div class="relative rounded-[50px] overflow-y-auto bg-gradient-to-b from-[#145442] h-full to-[#0B2526] w-full px-[40px] hide-scrollbar">
            <section id="hero" class="h-fit">

                <!-- Main Content -->
                <div class="z-10 mt-10 container mx-auto px-4 h-full flex flex-col items-center justify-center transition-all duration-500">
                    <div class="text-center mb-16">
                        <h1 class="text-4xl md:text-7xl font-bold text-white mb-8 md:mb-16 leading-tight tracking-tight animate-fade-entrance">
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

                                <div class="relative w-full md:w-auto md:flex-shrink-0 animated-stars-wrapper">
                                    <!-- Animated Stars -->
                                    <!-- Top star -->
                                    <div class="absolute -top-8 left-[68px] opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <div class="absolute -top-6 left-[88px] opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Right star -->
                                    <div class="absolute top-[67px] -right-6 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute top-1/2 -left-6 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute top-[43px] -left-8 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Bottom star -->
                                    <div class="absolute -bottom-6 left-1/2 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Top star -->
                                    <div class="absolute -top-8 left-1/2 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Right star -->
                                    <div class="absolute top-1/2 -right-6 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Right star -->
                                    <div class="absolute top-[50px] -right-6 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Right star -->
                                    <div class="absolute -top-[30px] -right-1 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute top-[80px] -left-6 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute -top-[20px] -left-6 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute -top-[20px] left-9 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Left star -->
                                    <div class="absolute -top-[20px] left-3 opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Bottom star -->
                                    <div class="absolute -bottom-6 -left-[43px] opacity-0">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Bottom star -->
                                    <div class="absolute -bottom-6 left-[20px] opacity-0">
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
                        <div class="w-full">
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
                                                        <p class="text-white/80 text-base md:text-lg font-bold">{{ slide.description }}</p>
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
        </div>
    </div>
</template>

<style scoped>
/* Transition utilities */
.transition-all
{
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes star-fade
{
    0% {
        opacity: 0;
        rotate: 360deg;
    }

    100% {
        opacity: 1;
    }
}

@keyframes left-hand-moving
{
    0%
    {
        transform: translateY(-25px) translateX(0px) rotate(0);
    }

    50%
    {
        transform: translateY(25px) translateX(-25px) rotate(10deg);
    }

    100%
    {
        transform: translateY(-25px) translateX(-25px) rotate(5deg);
    }
}

@keyframes right-hand-moving
{
    0%
    {
        transform: translateX(25px) rotate(5deg);
    }

    100%
    {
        transform: translateX(0) rotate(0);
    }
}

@keyframes fade-in-entrance
{
    0%
    {
        opacity: 0;
    }

    100%
    {
        opacity: 1;
    }
}

@keyframes slide-in-bottom
{
    0%
    {
        transform: translateY(1000px);
        opacity: 0;
    }

    100%
    {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes slide-in-right
{
    0%
    {
        transform: translateX(1000px);
        opacity: 0;
    }

    100%
    {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slide-in-left
{
    0%
    {
        transform: translateX(-1000px);
        opacity: 0;
    }

    100%
    {
        transform: translateX(0);
        opacity: 1;
    }
}

.hero-do-animate .animate_left-hand
{
    animation:
    slide-in-left 2s cubic-bezier(0.250, 0.460, 0.450, 0.940) both,
    left-hand-moving 7s infinite alternate;
}

.hero-do-animate .animate_right-hand
{
    animation:
    slide-in-right 2s cubic-bezier(0.250, 0.460, 0.450, 0.940) both,
    right-hand-moving 5s infinite alternate-reverse;
}

.hero-do-animate .animate-fade-entrance
{
    animation: fade-in-entrance 2s cubic-bezier(0.390, 0.575, 0.565, 1.000) both;
}

.hero-do-animate .animate-slide-in-bottom
{
    animation: slide-in-bottom 0.5s cubic-bezier(0.250, 0.460, 0.450, 0.940) both;
}

.hero-do-animate .animate-slide-in-left
{
    animation: slide-in-left 0.5s cubic-bezier(0.250, 0.460, 0.450, 0.940) both;
}

.hero-do-animate .animate-slide-in-right
{
    animation: slide-in-right 0.5s cubic-bezier(0.250, 0.460, 0.450, 0.940) both;
}

.animate-star-fade
{
    transition: opacity 0.3s;
    opacity: 1;
    animation: star-fade 2s infinite alternate-reverse;
}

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
</style>
