<script setup>

import {Link} from "@inertiajs/vue3";
import Icon from "@/Components/Icon.vue";
import {computed, inject, onMounted, onUnmounted, ref, defineExpose} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const roleSelector = ref(null);
let carouselInterval;

const currentSlide = ref(0);
const EnSlides = [
    {
        title: 'Deal With Real People only on SafePocket',
        description: 'Buy and Sell goods with Verified People, Not Marketplace Strangers.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Funds Are Protected Until the Deal Is Done Right',
        description: 'We hold the money in SafePocket escrow and release it once both sides are satisfied.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Smooth. Safe. Start to Finish',
        description: 'From payment to delivery, SafePocket keeps the process smooth and safe.',
        icon: '/images/landing/carousel/calculator.svg'
    }
];
const EtSlides = [
    {
        title: 'Tee tehinguid ainult päris inimestega SafePocketis',
        description: 'Osta ja müü kaupu ainult kontrollitud kasutajatega, mitte anonüümsete turuplatsi võõrastega.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Raha on kaitstud kuni tehing on korrektselt tehtud',
        description: 'Hoiame raha SafePocketi deposiidis ja vabastame selle alles siis, kui mõlemad pooled on rahul.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Sujuv. Turvaline. Algusest lõpuni.',
        description: 'Maksest kohaletoimetamiseni – SafePocket tagab sujuva ja turvalise tehingu igal sammul.',
        icon: '/images/landing/carousel/calculator.svg'
    }
];
const RuSlides = [
    {
        title: 'Совершайте сделки только с настоящими людьми на SafePocket',
        description: 'Покупайте и продавайте товары только проверенным пользователям, а не незнакомцам с маркетплейса.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Средства защищены, пока сделка не будет завершена правильно',
        description: 'Мы держим деньги в эскроу SafePocket и переводим их только после подтверждения обеих сторон.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Плавно. Безопасно. От начала до конца.',
        description: 'От оплаты до доставки — SafePocket делает процесс простым и безопасным.',
        icon: '/images/landing/carousel/calculator.svg'
    }
];

const enSectionTitle = 'Real People. Real Deals. Real Safety.';
const enSectionSubTitle = 'With SafePocket.';
const etSectionTitle = 'Päris inimesed. Päris pakkumised. Päris turvalisus.';
const etSectionSubTitle = 'SafePocketiga';
const ruSectionTitle = 'Настоящие люди. Настоящие предложения. Настоящая безопасность.';
const ruSectionSubTitle = 'С SafePocket.';

const enSectionTitleDesc = 'Verified users, secure payments, and built-in safety features so every trade is stress-free.';
const etSectionTitleDesc = 'Kontrollitud kasutajad, turvalised maksed ja sisseehitatud turvafunktsioonid – et iga tehing kulgeks';
const ruSectionTitleDesc = 'Проверенные пользователи, безопасные платежи и встроенные функции безопасности — чтобы каждая сделка проходила без стресса.';

const sectionTitleDesc = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etSectionTitleDesc;
        case 'ru': return ruSectionTitleDesc;
        default: return enSectionTitleDesc;
    }
});

const sectionSubTitle = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return etSectionSubTitle;
        case 'ru': return ruSectionSubTitle;
        default: return enSectionSubTitle;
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

const slides = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return EtSlides;
        case 'ru': return RuSlides;
        default: return EnSlides;
    }
});

const zIndex = 10;
const element = '#hero';

let enterTimeline;
let exitTimeline;

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo(
        '.animate-fade-entrance',
        {opacity: 0},
        {opacity: 1, duration: 2},
        '<'
    );
    enterTimeline.fromTo('.animate-slide-in-bottom', {y: '100%'}, {y: 0, duration: 2}, '<');
    enterTimeline.fromTo(
        '.left-hand',
        {x: '-100%'},
        {
            scale: 1,
            x: 0,
            duration: 2,
        },
        '<'
    );
    enterTimeline.fromTo(
        '.right-hand',
        {x: '100%'},
        {
            scale: 1,
            x: 0,
            duration: 2,
        },
        '<'
    );
    enterTimeline.fromTo(
        '#lang-selector-dropdown',
        {x: '100%'},
        {x: 0, duration: 2},
        '<'
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    exitTimeline.to('.hero-section-bg', { borderRadius: 0, duration: 3, margin: 0 }, '<');
    exitTimeline.to('#lang-selector-dropdown', {x: '2vw', duration: 3}, '<');
    exitTimeline.to('.navigation', { duration: 3, padding: 20 }, '<');
    exitTimeline.fromTo('.animate-fade-entrance', { y: 0 }, { y: '-1000%' }, '<');
    exitTimeline.fromTo('.animate-slide-in-bottom', { y: 0 }, { y: '1000%' }, '<');
    exitTimeline.fromTo(
        '.left-hand',
        {
            scale: 1,
            x: 0
        },
        {
            scale: 2,
            x: '14vw',
            y: '-13vh',
            duration: 2
        },
        '<'
    );
    exitTimeline.fromTo(
        '.right-hand',
        {
            scale: 1,
            x: 0
        },
        {
            scale: 2,
            x: '-14vw',
            y: '-13vh',
            duration: 2
        },
        '<'
    );
    exitTimeline.fromTo(
        '.left-hand',
        {x: '14vw', y: '-13vh', rotate: 0},
        {
            scale: 1,
            y: '-46vh',
            rotate: -30,
            x: () => {
                if (isMobile)
                    return '-100%';
                else
                    return -100;
            },
            duration: 1,
            delay: 1
        },
        '>1'
    );
    exitTimeline.fromTo(
            '.right-hand',
        {x: '-14vw', y: '-13vh', rotate: 0},
            {
                scale: 1,
                x: () => {
                    if (isMobile)
                        return '100%';
                    else
                        return 30;
                },
                y: '11vh',
                rotate: 0,
                duration: 1
            },
            '<'
        );
    exitTimeline.fromTo(
        '#hero',
        {opacity: 1, scale: 1 },
        {opacity: 0, scale: 0.5, duration: 1},
        '<'
    );
    exitTimeline.to('.hero-section-bg-wrapper', { backgroundColor: 'transparent' }, '<');
    exitTimeline.fromTo('.navigation-item, .navigation-item i, .logo-name', {color: 'white'}, {color: '#1E1E1E'}, '<');
    exitTimeline.fromTo('.mobile-menu-icon svg g rect', {fill: 'white'}, {fill: 'black'}, '<');

    if (isMobile)
    {
        exitTimeline.fromTo('.navigation', {backgroundColor: 'transparent', boxShadow: 'unset'}, {backgroundColor: '#D0FFF3', boxShadow: '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)'}, '<');
    }

    exitTimeline.fromTo('.navigation', {borderColor: '#FFFFFF1A'}, {borderColor: '#0000001A'}, '<');
    exitTimeline.fromTo('#hero', {zIndex: 10}, {zIndex: 0}, '>');

    return exitTimeline;
};

defineExpose({enterAnimations, exitAnimations, zIndex, element});

onMounted(() => {

    carouselInterval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % slides.value.length;
    }, 5000);

    const stars = document.querySelectorAll('.animated-stars-wrapper > div');

    stars.forEach((star, index) => {

        if (index <= 4)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 1000);

        if (index > 4 && index <= 8)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 10000);

        if (index > 8 && index <= 12)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 20000);

        if (index > 12 && index <= 16)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 30000);

        if (index > 16 && index < 18)
            setTimeout(() => { star.classList.add('animate-star-fade'); }, 400000);

    });
});

const selectedRole = ref('seller');
const roleSelectorClicked = ref(false);

const changeRole = (role) => {
    selectedRole.value =  role;
    roleSelectorClicked.value = false;
};

const toggleRoleSelector = () => {
  roleSelectorClicked.value = !roleSelectorClicked.value;
};

onUnmounted(() => {
    clearInterval(carouselInterval);
});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             id="hero"
             class="min-h-screen z-10 top-0 left-0 right-0 bottom-0 fixed w-full overflow-hidden">
        <!-- Background with rounded corners -->
        <div class="absolute inset-0 transition-all duration-1000 hero-section-bg-wrapper bg-[#A4F6E1]">
            <div class="absolute inset-0 bg-gradient-to-b from-[#145442] to-[#0B2526] m-5 rounded-[50px] lg:rounded-[20px] hero-section-bg"></div>
        </div>

        <!-- Main Content -->
        <div class="relative z-10 mt-10 container mx-auto px-4 h-full flex flex-col items-center justify-start md:justify-center transition-all duration-500">
            <div class="text-center mb-16 h-full max-[430px]:w-[86%]">
                <h1 :class="`text-[20px] ${currentLang === 'en' ? 'min-[380px]:text-[clamp(26px,5.3vw,72px)]' : 'min-[380px]:text-[clamp(26px,4vw,72px)]'} mt-[clamp(68px,12vw,120px)] font-bold text-white mb-[clamp(18px,2vw,50px)] leading-tight tracking-tight animate-fade-entrance`">
                    {{ sectionTitle }}<br /> {{ sectionSubTitle }}
                </h1>
                <!-- Transaction Box -->
                <div class="relative animate-fade-entrance flex items-center justify-center">
                    <!-- Transaction Form -->
                    <div class="max-[400px]:gap-[10px] max-[400px]:py-0 max-[400px]:px-[14px] flex flex-col w-max min-[800px]:flex-row min-[800px]::items-center gap-5 min-[800px]::gap-3.5 px-[clamp(12px,1vw,20px)] py-[clamp(10px,1vw,16px)] bg-black/10 backdrop-blur-sm p-3 rounded-[32px]">
                        <div class="relative w-full md:w-auto flex items-center gap-3.5 md:flex-shrink-0">
                            <span class="max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)] font-medium text-white">{{ lang.landing.hero.im }}</span>
                            <div class="flex cursor-pointer items-center justify-between gap-[2px] relative">
                                <span @click.stop="toggleRoleSelector" class="w-max bg-none appearance-none bg-transparent max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)] text-white p-0 font-bold border-none">
                                    {{ selectedRole === 'seller' ? lang.landing.hero.sellerOption : lang.landing.hero.buyerOption }}
                                </span>
                                <div v-if="roleSelectorClicked" class="absolute rounded-[8px] py-2.5 lg:w-[10vw] w-[100px] z-[99] top-[38px] flex flex-col gap-[5px] bg-[#0B2526]">
                                    <span @click="changeRole('seller')" class="max-[400px]:text-[14px] cursor-pointer hover:bg-[#0B2526]/30 text-[clamp(14px,1.4vw,22px)] text-white font-bold">{{ lang.landing.hero.sellerOption }}</span>
                                    <span @click="changeRole('buyer')" class="max-[400px]:text-[14px] cursor-pointer hover:bg-[#0B2526]/30 text-[clamp(14px,1.4vw,22px)] text-white font-bold">{{ lang.landing.hero.buyerOption }}</span>
                                </div>
                                <input type="hidden" v-model="selectedRole" />
                                <svg @click.stop="toggleRoleSelector" width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_3501_58612" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="22">
                                        <g clip-path="url(#clip0_3501_58612)">
                                            <path d="M10.3799 15.2257C10.2123 15.0973 10.0514 14.9604 9.89774 14.8156C8.38818 13.2573 7.14344 11.4629 6.21274 9.5031C6.03562 9.21088 5.94113 8.87606 5.93936 8.53436C5.93758 8.19265 6.02858 7.85687 6.20265 7.56282C6.37672 7.26877 6.62733 7.02748 6.92776 6.86468C7.22819 6.70187 7.56718 6.62366 7.90857 6.63838C9.06196 6.47219 10.2268 6.39813 11.3919 6.41691C12.5225 6.4065 13.6526 6.47183 14.7745 6.61248C15.1884 6.68465 15.596 6.78917 15.9936 6.92507C16.2632 7.05934 16.4905 7.26532 16.6506 7.52038C16.8107 7.77543 16.8973 8.06968 16.9011 8.3708V8.42258C16.83 8.8411 16.7037 9.24831 16.5252 9.6335C15.5994 11.5497 14.3706 13.304 12.8862 14.8289C12.4914 15.2303 11.9764 15.4916 11.4194 15.5733C11.0417 15.5906 10.6712 15.4667 10.3799 15.2257Z" fill="#717375"/>
                                        </g>
                                    </mask>
                                    <g mask="url(#mask0_3501_58612)">
                                        <rect width="22" height="22" transform="translate(0.400024)" fill="white"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_3501_58612">
                                            <rect width="22" height="22" fill="white" transform="translate(0.400024)"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            <input type="text" :placeholder="lang.landing.hero.goodsPlaceholder"
                                   class="w-[clamp(153px,14vw,235px)] grow md:flex-1 bg-transparent text-white border-t-0 border-r-0 border-l-0 pl-2.5 pb-2.5 border-b border-solid border-white/10 placeholder-white/60 max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)] font-bold" />
                        </div>

                        <div class="relative w-full md:w-auto md:flex-shrink-0 flex items-center gap-3.5">
                            <span class="text-white font-bold max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)]">{{ lang.landing.hero.pricePlaceholder }}</span>
                            <input type="number" placeholder="800"
                                   class="w-[clamp(153px,12vw,183px)] flex-grow border-b border-t-0 border-r-0 border-l-0 border-solid border-white/10 bg-transparent text-white pl-2.5 pb-2.5 placeholder-white/60 font-bold max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)]" />
                        </div>

                        <div class="relative w-full md:w-auto md:flex-shrink-0 animated-stars-wrapper">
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
                            <div class="absolute top-[80%] -translate-y-1/2 -right-4 w-3.5 h-3.5 animate-float-2">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <div class="absolute -bottom-4 left-[35%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <div class="absolute top-[80%] -translate-y-1/2 -left-4 w-3.5 h-3.5 animate-float-3">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <!-- Bottom star -->
                            <div class="absolute -bottom-6 left-[15%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <div class="absolute -top-5 left-[85%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <!-- Right star -->
                            <!-- Right star -->
                            <div class="absolute top-0 -translate-y-1/2 -right-3 w-3.5 h-3.5 animate-float-2">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <!-- Right star -->
                            <div class="absolute top-[110%] -translate-y-1/2 right-0 w-3.5 h-3.5 animate-float-2">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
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
                            <div class="absolute top-[110%] -translate-y-1/2 left-0 w-3.5 h-3.5 animate-float-3">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <div class="absolute top-0 -translate-y-1/2 -left-3 w-3.5 h-3.5 animate-float-3">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <!-- Left star -->
                            <div class="absolute -top-4 left-[35%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1">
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
                            <div class="absolute -top-6 left-[65%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <!-- Bottom star -->
                            <div class="absolute -bottom-6 left-[65%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <!-- Bottom star -->
                            <div class="absolute -bottom-5 left-[85%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>
                            <div class="absolute -top-6 left-[15%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                        fill="#22D15E" />
                                </svg>
                            </div>

                            <Link :href="route('login')"
                                  class="max-[400px]:text-[14px] w-full bg-gradient-to-r from-[#42FF8A] to-[#00E7B1] hover:opacity-90 transition-opacity rounded-[20px] px-[clamp(12px,1.5vw,20px)] py-[clamp(10px,2vh,16px)] text-white font-semibold flex items-center justify-center gap-2">
                                <Icon name="add-circle" class="text-xl" />
                                <span class="text-[clamp(14px,1.4vw,22px)]">{{ lang.landing.hero.createTransaction }}</span>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Carousel Section with Hands -->
                <div class="relative w-screen -mx-[calc((100vw-100%)/2)] -z-[1]">
                    <div class="flex items-center justify-center px-4 md:px-8">

                        <!-- Carousel -->
                        <div class="w-full lg:w-[32%] min-[901px]:w-1/2 relative z-10 animate-slide-in-bottom">
                            <!-- Left Arrow -->
                            <button @click="currentSlide = (currentSlide - 1 + slides.length) % slides.length"
                                    class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 md:-translate-x-12 z-10 carousel-button">
                                <div class="text-white/80 hover:text-white transition-colors">
                                    <Icon name="arrow-left-1" size="2xl" />
                                </div>
                            </button>

                            <!-- Right Arrow -->
                            <button @click="currentSlide = (currentSlide + 1) % slides.length"
                                    class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 md:translate-x-12 z-10 carousel-button">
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
                                                    class="max-[400px]:text-[18px] text-[clamp(18px,2vw,30px)] font-extrabold text-[#22D15E] mb-2 md:mb-3">
                                                    {{ slide.title }}</h3>
                                                <p class="max-[400px]:text-[14px] text-white/80 text-[clamp(14px,1vw,18px)] font-bold">{{ slide.description }}</p>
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
</template>

<style scoped>

.animate-star-fade
{
    transition: opacity 0.3s;
    opacity: 1;
    animation: star-fade 2s ease-in-out infinite alternate-reverse;
}

.animated-stars-wrapper > div
{
    opacity: 0;
}

@keyframes star-fade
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
