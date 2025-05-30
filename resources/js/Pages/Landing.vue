<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import {Link, usePage} from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import { Teleport } from 'vue';

const currentSlide = ref(0);
const animationState = ref('initial'); // 'initial', 'hands-entering', 'hands-meeting', 'hands-aside', 'content-visible'
const isMobileMenuOpen = ref(false);

// FAQ Data
const faqItems = ref([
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

const toggleFaq = (faqItem) => {
    faqItem.isOpen = !faqItem.isOpen;
};

const slides = [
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

const transactionSteps = [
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

const paymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Pay securely with your credit or debit card through our encrypted payment gateway.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Payment By Invoice',
        description: 'Receive a detailed invoice and pay through bank transfer or other methods.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Online Banking',
        description: 'Connect directly with your bank for seamless and secure transactions.',
        icon: '/images/landing/payment/bank.svg'
    }
];

const features = [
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

const languages = {
    'en': '🇺🇸 English',
    'et': '🇪🇪 Estonian',
    'ru': '🇷🇺 Russian'
};

var currentLanguage = ref(usePage().props.locale || 'en');
const isLangMenuHidden = true;

let carouselInterval;

onMounted(() => {
    // Start the animation sequence
    setTimeout(() => {
        animationState.value = 'hands-entering';
        setTimeout(() => {
            animationState.value = 'hands-aside';
            setTimeout(() => {
                animationState.value = 'content-visible';
            }, 800);
        }, 800);
    }, 500);

    // Start carousel
    carouselInterval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % slides.length;
    }, 5000);

    // Setup intersection observer for animations
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('slide-in');
                } else {
                    entry.target.classList.remove('slide-in');
                }
            });
        },
        {
            threshold: 0.2
        }
    );

    // Observe all animated sections
    document.querySelectorAll('.animate-on-scroll').forEach(section => {
        observer.observe(section);
    });

    // Cleanup
    onUnmounted(() => {
        clearInterval(carouselInterval);
        observer.disconnect();
    });
});
</script>

<template>
    <div class="min-h-screen bg-[#0B3B2D]">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 p-4 flex items-center justify-between bg-[#0B3B2D]/80 backdrop-blur">
            <!-- Logo - Left Side on Mobile, Hidden on Desktop -->
            <div class="flex md:hidden items-center gap-2">
                <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
            </div>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-6">
                <a href="#hero" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex text-white items-center justify-center">
                            <Icon name="Home-2" size="xl" />
                        </div>
                        <span>Home</span>
                    </div>
                </a>
                <a href="#transaction-path" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex text-white items-center justify-center">
                            <Icon name="roadmap" size="xl" />
                        </div>
                        <span>Transaction Roadmap</span>
                    </div>
                </a>
                <a href="#features" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex text-white items-center justify-center">
                            <Icon name="star-6" size="xl" />
                        </div>
                        <span>Features</span>
                    </div>
                </a>
            </div>

            <!-- Center Logo - Desktop Only -->
            <div class="hidden md:flex absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 items-center gap-2">
                <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
                <span class="text-white font-bold text-xl">SafePocket</span>
            </div>

            <!-- Right Side Links -->
            <div class="hidden md:flex items-center gap-4">
                <div id="lang-selector-dropdown" class="relative cursor-pointer bg-[#0B2526]/30 text-white px-5 py-4 rounded-[20px] font-mono font-semibold">
                    <div class="relative flex items-center justify-center gap-x-2.5">
                        <span class="flex items-center justify-between text-[13px]">
                            {{ languages[currentLanguage] }}
                        </span>
                        <span class="flex items-center justify-between text-[13px]">
                            <Icon name="chevron-down" class="text-white/60" />
                        </span>
                    </div>
                    <div id="languages-dropdown-options" class="absolute hidden flex flex-col gap-y-2.5 bg-[#0B2526] text-white p-2.5 rounded-[7px] font-mono font-semibold">
                        <span :class="`flex items-center justify-between text-[13px] py-1.5 px-1 ${currentLanguage == langCode ? 'bg-[#2c62661c]' : 'hover:bg-[#2c62661c]'} rounded-[5px]`"
                              v-for="(langName, langCode) in languages"
                              :key="langCode"
                              @click="currentLanguage = langCode">
                            {{ langName }}
                        </span>
                    </div>
                </div>
                <Link :href="route('login')" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <Icon name="Faq" size="xl" />
                        </div>
                        <span>FAQ</span>
                    </div>
                </Link>
                <Link :href="route('login')" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <Icon name="Call-3" size="xl" />
                        </div>
                        <span>Contact Us</span>
                    </div>
                </Link>
                <Link :href="route('login', { tab: 'register' })" class="text-white hover:text-ex-success transition-colors">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <Icon name="user-add-2" size="xl" />
                        </div>
                        <span>Sign Up</span>
                    </div>
                </Link>
                <Link :href="route('login')"
                    class="bg-ex-success flex items-center gap-2 text-white px-6 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                    <div class="w-6 h-6 flex items-center justify-center mt-1">
                        <Icon name="Login-3" size="xl" />
                    </div>
                    <span>Sign In</span>
                </Link>
            </div>

            <!-- Mobile Right Side -->
            <div class="flex md:hidden items-center gap-4">
                <Link :href="route('login')"
                    class="bg-ex-success flex items-center gap-2 text-white px-4 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="Login-3" size="xl" />
                    </div>
                </Link>
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="text-white">
                    <Icon name="menu" size="2xl" />
                </button>
            </div>

            <!-- Mobile Menu Overlay -->
            <Teleport to="body">
                <div v-if="isMobileMenuOpen" class="fixed inset-0 z-[9999] md:hidden">
                    <!-- Full Screen Menu with Blur -->
                    <div class="fixed inset-0 bg-[#0B3B2D]/95 backdrop-blur-sm p-4">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-2">
                                <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
                                <span class="text-white font-bold text-xl">SafePocket</span>
                            </div>
                            <button @click="isMobileMenuOpen = false" class="text-white/80 hover:text-white transition-colors">
                                <Icon name="close-circle" size="2xl" />
                            </button>
                        </div>

                        <!-- Menu Items -->
                        <div class="flex flex-col gap-8 mt-12">
                            <a href="#hero" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex text-white items-center justify-center">
                                        <Icon name="Home-2" size="xl" />
                                    </div>
                                    <span class="text-xl">Home</span>
                                </div>
                            </a>
                            <a href="#transaction-path" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex text-white items-center justify-center">
                                        <Icon name="roadmap" size="xl" />
                                    </div>
                                    <span class="text-xl">Transaction Roadmap</span>
                                </div>
                            </a>
                            <a href="#features" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex text-white items-center justify-center">
                                        <Icon name="star-6" size="xl" />
                                    </div>
                                    <span class="text-xl">Features</span>
                                </div>
                            </a>
                            <Link :href="route('login')" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="Faq" size="xl" />
                                    </div>
                                    <span class="text-xl">FAQ</span>
                                </div>
                            </Link>
                            <Link :href="route('login')" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="Call-3" size="xl" />
                                    </div>
                                    <span class="text-xl">Contact Us</span>
                                </div>
                            </Link>
                            <Link :href="route('login', { tab: 'register' })" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="user-add-2" size="xl" />
                                    </div>
                                    <span class="text-xl">Sign Up</span>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </Teleport>
        </nav>

        <!-- Main Content -->
        <div class="pt-20">
            <!-- Hero Section -->
            <section id="hero" class="min-h-screen relative overflow-hidden">
                <!-- Background with rounded corners -->
                <div class="absolute inset-0 transition-all duration-1000" :class="{
                    'scale-95 rounded-[48px]': animationState === 'initial',
                    'scale-100 rounded-none': animationState !== 'initial'
                }">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#145442] to-[#0B2526]"></div>
                </div>

                <!-- Main Content -->
                <div class="relative z-10 mt-10 container mx-auto px-4 h-full flex flex-col items-center justify-center transition-all duration-500"
                    :class="{
                        'opacity-0 translate-y-8': animationState !== 'content-visible',
                        'opacity-100 translate-y-0': animationState === 'content-visible'
                    }">
                    <div class="text-center mb-16">
                        <h1 class="text-4xl md:text-7xl font-bold text-white mb-8 md:mb-16 leading-tight tracking-tight">
                            Never Buy Or Sell Online<br />Without Using SafePocket
                        </h1>
                        <!-- Transaction Box -->
                        <div class="relative max-w-4xl mx-auto mb-12 md:mb-24">
                            <!-- Transaction Form -->
                            <div class="flex flex-col md:flex-row items-center gap-4 bg-[#0B2526]/50 backdrop-blur-sm p-3 rounded-[32px]">
                                <div class="relative w-full md:w-auto md:flex-shrink-0">
                                    <select
                                        class="w-full md:w-44 appearance-none bg-[#0B2526]/30 text-white px-6 py-4 rounded-[20px] font-semibold border-none">
                                        <option value="seller">I'm Seller</option>
                                        <option value="buyer">I'm Buyer</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                        <Icon name="chevron-down" class="text-white/60" />
                                    </div>
                                </div>

                                <input type="text" placeholder="Goods Name"
                                    class="w-full md:flex-1 bg-[#0B2526]/30 text-white px-6 py-4 rounded-[20px] placeholder-white/60 font-semibold border-none" />

                                <div class="relative w-full md:w-auto md:flex-shrink-0 flex items-center">
                                    <span class="text-white/60 font-semibold absolute left-6">For €</span>
                                    <input type="number" placeholder="800"
                                        class="w-full md:w-32 bg-[#0B2526]/30 text-white pl-16 pr-6 py-4 rounded-[20px] placeholder-white/60 font-semibold border-none" />
                                </div>

                                <div class="relative w-full md:w-auto md:flex-shrink-0">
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
                                    <div class="absolute top-1/2 -translate-y-1/2 -left-6 w-3.5 h-3.5 animate-float-3">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z"
                                                fill="#22D15E" />
                                        </svg>
                                    </div>
                                    <!-- Bottom star -->
                                    <div
                                        class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-3.5 h-3.5 animate-float-4">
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
                                        <span>Create Transaction</span>
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Carousel Section with Hands -->
                        <div class="relative w-screen -mx-[calc((100vw-100%)/2)] mt-8">
                            <div class="flex items-center justify-between px-4 md:px-8">
                                <!-- Left Hand -->
                                <img src="/images/landing/left-hand.svg" alt="Left Hand"
                                    class="hidden md:block relative w-[500px] transform transition-all duration-1000 -translate-x-1/4"
                                    :class="{
                                        'opacity-0 -translate-x-full': animationState === 'initial',
                                        'opacity-100 -translate-x-1/4': animationState === 'hands-entering',
                                        'opacity-90 -translate-x-1/4': animationState === 'hands-aside',
                                        'opacity-90 -translate-x-1/4': animationState === 'content-visible'
                                    }" />

                                <!-- Carousel -->
                                <div class="w-full md:w-[500px] relative z-10">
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
                                                        <p class="text-white/80 text-base md:text-lg font-bold">{{
                                                            slide.description }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Hand -->
                                <img src="/images/landing/right-hand.svg" alt="Right Hand"
                                    class="hidden md:block relative w-[500px] transform transition-all duration-1000 translate-x-1/4"
                                    :class="{
                                        'opacity-0 translate-x-full': animationState === 'initial',
                                        'opacity-100 translate-x-1/4': animationState === 'hands-entering',
                                        'opacity-90 translate-x-1/4': animationState === 'hands-aside',
                                        'opacity-90 translate-x-1/4': animationState === 'content-visible'
                                    }" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Transaction Path Section -->
            <section id="transaction-path" class="min-h-screen bg-[#E1FFF5] py-12 md:py-20 animate-on-scroll relative overflow-hidden">
                <!-- Top Left Hand -->
                <img src="/images/landing/left-hand.svg" alt="Left Hand"
                    class="absolute top-20 left-0 w-[400px] transform -rotate-[25deg] -translate-x-24 -translate-y-24 opacity-80" />

                <!-- Bottom Right Hand -->
                <img src="/images/landing/right-hand.svg" alt="Right Hand"
                    class="absolute bottom-20 right-0 w-[400px] transform translate-x-24 translate-y-24 opacity-80" />

                <div class="container mx-auto px-4 relative">
                    <!-- Gradient Background -->
                    <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

                    <!-- Content -->
                    <div class="relative z-10">
                        <div class="max-w-3xl mx-auto text-center mb-12 md:mb-20">
                            <h2 class="text-3xl md:text-5xl font-bold text-[#1E1E1E] mb-4">
                                A transparent and secure path for buying and selling transactions
                            </h2>
                            <p class="text-base md:text-lg text-[#1E1E1E]/80">
                                Escrow.Com Is The World's Most Secure Payment Method From A Counterparty Risk
                                Perspective - Safeguarding Both Buyer And Seller, All Funds Transacted Using Escrow Are
                                Kept In Trust.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 md:gap-2 max-w-[1400px] mx-auto px-4">
                            <template v-for="(step, index) in transactionSteps" :key="step.id">
                                <!-- Step Card -->
                                <div class="relative">
                                    <div class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30">
                                        <div class="w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                            <img :src="step.icon" :alt="step.title" class="w-32 h-32" />
                                        </div>
                                        <h3 class="text-lg font-bold text-[#1E1E1E] mb-2 line-clamp-2">{{ step.title }}</h3>
                                        <p class="text-[#1E1E1E]/70 text-sm line-clamp-3">{{ step.description }}</p>
                                    </div>

                                    <!-- Arrow (except for last item) -->
                                    <div v-if="index < transactionSteps.length - 1" class="hidden md:block absolute top-1/2 -right-5 transform -translate-y-1/2 z-10">
                                        <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                            <Icon name="arrow-right" class="text-white text-lg" />
                                        </div>
                                    </div>
                                    <!-- Mobile Arrow -->
                                    <div v-if="index < transactionSteps.length - 1" class="md:hidden flex justify-center mt-4">
                                        <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                            <Icon name="arrow-down" class="text-white text-lg" />
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Get Started Button -->
                        <div class="flex justify-center mt-16">
                            <Link :href="route('login', { tab: 'register' })"
                                class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                                Get Started Now
                                <Icon name="arrow-right" size="xl" />
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment Methods Section -->
            <section id="payment-methods" class="min-h-screen bg-[#E1FFF5] py-12 md:py-20 animate-on-scroll relative overflow-hidden">
                <div class="container mx-auto relative">
                    <div class="flex flex-col md:flex-row items-start gap-8">
                        <!-- Left Side - Hand with Vector -->
                        <div class="relative w-full md:w-[300px] md:flex-shrink-0">
                            <img src="/images/landing/ok-hand.svg" alt="OK Hand"
                                class="w-[300px] md:w-[500px] mx-auto md:mx-0 md:absolute md:-left-16 md:top-1/2 z-20" />
                        </div>

                        <!-- Middle - Main Content Box -->
                        <div class="relative w-full md:w-[400px] md:flex-shrink-0">
                            <!-- Gradient Background -->
                            <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

                            <!-- Content -->
                            <div class="relative z-10 p-8 md:p-12 flex flex-col items-center justify-center">
                                <div class="w-48 h-48 md:w-64 md:h-64">
                                    <img src="/images/landing/payment-methods/password.svg" alt="Connecting Line"
                                        class="w-full h-full object-contain" />
                                </div>
                                <h2 class="text-3xl md:text-4xl font-bold text-[#1E1E1E] mb-4 text-center">
                                    Various and secure payment methods
                                </h2>
                                <p class="text-base md:text-lg text-[#1E1E1E]/80 text-center">
                                    Either the buyer or the seller can create the transaction. Either the buyer or the seller can
                                    create the transaction.
                                </p>
                            </div>
                        </div>

                        <!-- Right Side - Payment Method Cards -->
                        <div class="flex-1 mt-8 md:mt-0">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                                <!-- Top Row - Two Cards -->
                                <div
                                    class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30">
                                    <div class="w-32 h-32 mx-auto mb-6">
                                        <img src="/images/landing/payment-methods/visa.svg" alt="Visa/Mastercard"
                                            class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">Visa/Mastercard</h3>
                                    <p class="text-[#1E1E1E]/70">The seller must ship the order after payment.</p>
                                </div>

                                <div
                                    class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30">
                                    <div class="w-32 h-32 mx-auto mb-6">
                                        <img src="/images/landing/payment-methods/invoice.svg" alt="Payment By Invoice"
                                            class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">Payment By Invoice</h3>
                                    <p class="text-[#1E1E1E]/70">The seller must ship the order after payment.</p>
                                </div>

                                <!-- Bottom Row - Centered Card -->
                                <div class="col-span-2 mx-auto min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30"
                                    style="width: calc(50% - 1rem);">
                                    <div class="w-32 h-32 mx-auto mb-6">
                                        <img src="/images/landing/payment-methods/payment.svg" alt="Online Banking"
                                            class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">Online Banking</h3>
                                    <p class="text-[#1E1E1E]/70">The seller must ship the order after payment.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="min-h-screen bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll relative overflow-hidden">
                <div class="container mx-auto px-4 relative">
                    <!-- Three Connected Boxes -->
                    <div class="relative grid grid-cols-1 md:grid-cols-12 gap-8 z-10">
                        <!-- Chat Box -->
                        <div class="md:col-span-4 md:mt-16">
                            <div
                                class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30 relative">
                                <div class="flex items-center gap-4 mb-2">
                                    <img src="https://i.pravatar.cc/150?img=1" alt="User"
                                        class="w-8 h-8 rounded-full" />
                                    <span class="text-[#1E1E1E] font-semibold">Jiji</span>
                                </div>
                                <div
                                    class="bg-[#22D15E] transform -rotate-2 flex items-center justify-between text-white p-4 rounded-2xl mb-4 max-w-[80%]">
                                    <span>Hi Arash! Please Confirm The Transaction.</span>
                                    <span class="text-sm ml-auto">16:50</span>
                                </div>
                                <div class="flex items-center gap-4 mb-2 justify-end">
                                    <span class="text-[#1E1E1E] font-semibold">Lana</span>
                                    <img src="https://i.pravatar.cc/150?img=2" alt="User"
                                        class="w-8 h-8 rounded-full" />
                                </div>
                                <div
                                    class="bg-white transform rotate-2 flex items-center justify-between text-[#1E1E1E] p-4 rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                                    <span>Hi David! Okay, I'll Confirm Now.</span>
                                    <span class="text-sm ml-auto">16:50</span>
                                </div>
                                <h3 class="text-5xl font-bold text-[#1E1E1E] mt-8 mb-4">chat</h3>
                                <p class="text-[#1E1E1E]/70">
                                    The seller must ship the order after payment. The seller must ship the order after
                                    payment. The
                                    seller must ship the order after payment.
                                </p>
                            </div>
                        </div>

                        <!-- Wallet Box -->
                        <div class="md:col-span-4">
                            <div
                                class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30 relative">
                                <div
                                    class="bg-white transform rotate-2 rounded-2xl p-4 flex flex-col items-center justify-center mb-2">
                                    <div class="text-5xl font-bold text-[#1E1E1E] mb-4">€450.00</div>
                                    <div class="flex items-center gap-2 text-black mb-2">
                                        <Icon name="Wallet" />
                                        Available Funds
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 mb-8">
                                    <div
                                        class="flex-1 transform rotate-2 text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                                        ↑ Withdraw
                                    </div>
                                    <div
                                        class="flex-1 transform -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                                        Deposit ↓
                                    </div>
                                </div>
                                <h3 class="text-5xl font-bold text-[#1E1E1E] mb-4">wallet</h3>
                                <p class="text-[#1E1E1E]/70">
                                    The seller must ship the order after payment. The seller must ship the order after
                                    payment. The
                                    seller must ship the order after payment.
                                </p>
                            </div>
                        </div>

                        <!-- Features Box -->
                        <div class="md:col-span-4">
                            <div
                                class="bg-gradient-to-b from-[#51FFE2] to-[#C5FFEF]/10 backdrop-blur-md rounded-full aspect-square p-12 relative flex flex-col items-center justify-center">
                                <!-- Features Icon -->
                                <div class="w-32 h-32 mb-2">
                                    <img src="/images/landing/features/hand-safe.svg" alt="Features Icon"
                                        class="w-full h-full object-contain" />
                                </div>
                                <span class="text-3xl font-bold text-[#1E1E1E] mb-4">features</span>
                                <p class="text-[#1E1E1E]/70 text-center text-xs">
                                    Either The Buyer Or The Seller Can Create The Transaction.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ Section -->
            <section id="faq" class="min-h-screen bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll relative overflow-hidden">
                <div class="container mx-auto px-4 z-10">
                    <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                        <!-- Left Side - Low Transaction Fees -->
                        <div class="md:col-span-5">
                            <div
                                class="bg-gradient-to-b from-[#51FFE2]/80 to-[#C5FFEF]/0 backdrop-blur-md rounded-[48px] p-3 h-full">
                                <!-- Image Container -->
                                <div class="rounded-[32px] overflow-hidden mb-8 aspect-[4/3]">
                                    <img src="/images/landing/faq.png" alt="Low Transaction Fees"
                                        class="w-full h-full object-cover" />
                                </div>

                                <!-- Content -->
                                <div class="flex flex-col gap-4 justify-center items-center text-center">
                                    <h2 class="text-3xl font-bold text-[#1E1E1E] mb-4">
                                        Low transaction Fees
                                    </h2>
                                    <p class="text-[#1E1E1E]/70 text-xs font-semibold">
                                        Either The Buyer Or The Seller Can Create The Transaction. Either The Buyer Or
                                        The Seller
                                        Can Create The Transaction.Either The Buyer Or The Seller Can Create The
                                        Transaction.Either
                                        The Buyer Or The Seller Can Create The Transaction.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - FAQ Content -->
                        <div
                            class="md:col-span-7 bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[48px] p-8 md:p-12 border-2 border-[#00FFB73D]/30">
                            <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                                Frequently Asked Questions
                            </h2>
                            <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                                Questions that most users may have
                            </p>

                            <!-- FAQ Items -->
                            <div class="space-y-6">
                                <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 pb-6">
                                    <button @click="toggleFaq(faq)"
                                        class="w-full flex items-center justify-between text-left group">
                                        <span
                                            class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors">
                                            {{ faq.question }}
                                        </span>
                                        <div
                                            class="w-8 h-8 rounded-full flex items-center justify-center bg-[#E1FFF5] group-hover:bg-[#22D15E] transition-colors">
                                            <Icon name="arrow-down"
                                                class="text-[#1E1E1E] group-hover:text-white transform transition-transform"
                                                :class="{ 'rotate-180': faq.isOpen }" />
                                        </div>
                                    </button>
                                    <div v-if="faq.isOpen" class="mt-4 text-[#1E1E1E]/70 transition-all">
                                        {{ faq.answer }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Final Section -->
            <section id="final" class="min-h-screen bg-[#E1FFF5] relative">
                <!-- Main Content -->
                <div class="container mx-auto px-4 pt-12 md:pt-20 pb-32">
                    <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                        <!-- Left Side - Contact Form -->
                        <div class="md:col-span-6">
                            <div class="bg-white/80 flex flex-col md:flex-row gap-6 backdrop-blur-md rounded-[48px] p-8 md:p-12">
                                <!-- Contact Info -->
                                <div class="flex flex-col justify-between gap-4 md:gap-0">
                                    <!-- Phone -->
                                    <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                        <div class="w-6 h-6 text-black flex items-center justify-center">
                                            <Icon name="Call-3" size="xl" />
                                        </div>
                                        <span class="text-[#1E1E1E] font-medium">+98216624754</span>
                                    </div>

                                    <!-- Email -->
                                    <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                        <div class="w-6 h-6 text-black flex items-center justify-center">
                                            <Icon name="Message-3" size="xl" />
                                        </div>
                                        <span class="text-[#1E1E1E] font-medium">info@safepocket.com</span>
                                    </div>

                                    <!-- Social Media -->
                                    <div class="flex justify-between items-center gap-6 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                        <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                            <Icon name="instagram" size="xl" />
                                        </a>
                                    </div>
                                </div>

                                <!-- Contact Form -->
                                <form @submit.prevent class="space-y-4 flex-1">
                                    <input
                                        type="email"
                                        placeholder="Email Address*"
                                        class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                                    />
                                    <textarea
                                        placeholder="Text Message*"
                                        rows="6"
                                        class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60 resize-none"
                                    ></textarea>
                                    <button class="w-full bg-[#22D15E] text-white rounded-2xl py-4 font-semibold hover:bg-[#1bb850] transition-colors">
                                        SEND
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Right Side - Contact Info -->
                        <div class="md:col-span-6 mt-8 md:mt-0">
                            <div class="bg-gradient-to-b from-[#51FFE2] to-[#51FFE2]/30 backdrop-blur-md rounded-t-full min-h-[calc(100vh-8rem)] flex flex-col items-center justify-start pt-12 text-center relative">
                                <h2 class="text-4xl md:text-5xl font-bold mt-12 md:mt-20 text-[#1E1E1E] mb-4">Contact us</h2>
                                <p class="text-[#1E1E1E]/70 max-w-[80%] mb-8">
                                    You can use the following methods to contact us. Share your comments and suggestions with us
                                </p>
                                <img
                                    src="/images/landing/contact-hands.png"
                                    alt="Contact"
                                    class="w-[80%] absolute bottom-0"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="absolute bottom-0 left-0 right-0 backdrop-blur-xl py-8 z-10">
                    <div class="container mx-auto px-4">
                        <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row items-center justify-between gap-8 md:gap-0">
                            <!-- Left Side - Logo and Text -->
                            <div class="flex items-center gap-4 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:pr-8">
                                <img src="/images/logo.svg" alt="SafePocket" class="h-12" />
                                <div>
                                    <div class="text-[#1E1E1E] font-bold text-xl">
                                        SAFE<span class="text-[#22D15E]">POCKET</span>
                                    </div>
                                    <div class="text-[#1E1E1E]/60 text-sm">
                                        HAVE A SAFE TRANSACTION
                                    </div>
                                </div>
                            </div>

                            <!-- Middle - Newsletter -->
                            <div class="flex flex-col items-center gap-6 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:px-8">
                                <div class="relative">
                                    <Label>
                                        <span class="text-[#1E1E1E] font-semibold">NEWSLETTER</span>
                                        <span class="text-[#1E1E1E]/60 text-sm ml-2">NO SPAM. NO JUNK. NO JOKE.</span>
                                    </Label>
                                    <input
                                        type="email"
                                        placeholder="Email Address*"
                                        class="w-[300px] mt-2 border border-[#1E1E1E]/10 rounded-2xl pl-6 pr-32 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                                    />
                                    <button class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#FF9900] text-white rounded-xl px-6 py-2 font-semibold hover:bg-[#e68a00] transition-colors">
                                        SUBSCRIBE
                                    </button>
                                </div>
                            </div>

                            <!-- Right Side - Links -->
                            <div class="flex items-center gap-6 px-8">
                                <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">SUPPORT</a>
                                <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">TERMS & CONDITIONS</a>
                                <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">ABOUT US</a>
                            </div>
                        </div>

                        <div class="h-[1px] my-6 bg-[#1E1E1E]/10 w-full"></div>
                        <!-- Powered By -->
                        <div class="text-center text-[#1E1E1E]/60 text-sm">
                            POWERED BY SAFEPOCKET TEAM
                        </div>
                    </div>
                </footer>
            </section>
        </div>
    </div>
</template>

<style scoped>
/* Animation classes */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-in {
    opacity: 1;
    transform: translateY(0);
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Transition utilities */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes float-1 {
    0% {
        transform: translate(0, 0) scale(1) rotate(0deg);
    }

    25% {
        transform: translate(8px, -8px) scale(1.2) rotate(90deg);
    }

    50% {
        transform: translate(0, -16px) scale(1) rotate(180deg);
    }

    75% {
        transform: translate(-8px, -8px) scale(1.2) rotate(270deg);
    }

    100% {
        transform: translate(0, 0) scale(1) rotate(360deg);
    }
}

@keyframes float-2 {
    0% {
        transform: translate(0, 0) scale(1) rotate(0deg);
    }

    25% {
        transform: translate(16px, 0) scale(1.2) rotate(-90deg);
    }

    50% {
        transform: translate(8px, 8px) scale(1) rotate(-180deg);
    }

    75% {
        transform: translate(0, 16px) scale(1.2) rotate(-270deg);
    }

    100% {
        transform: translate(0, 0) scale(1) rotate(-360deg);
    }
}

@keyframes float-3 {
    0% {
        transform: translate(0, 0) scale(1) rotate(0deg);
    }

    25% {
        transform: translate(-16px, 0) scale(1.2) rotate(90deg);
    }

    50% {
        transform: translate(-8px, 8px) scale(1) rotate(180deg);
    }

    75% {
        transform: translate(0, 16px) scale(1.2) rotate(270deg);
    }

    100% {
        transform: translate(0, 0) scale(1) rotate(360deg);
    }
}

@keyframes float-4 {
    0% {
        transform: translate(0, 0) scale(1) rotate(0deg);
    }

    25% {
        transform: translate(-8px, -8px) scale(1.2) rotate(-90deg);
    }

    50% {
        transform: translate(0, -16px) scale(1) rotate(-180deg);
    }

    75% {
        transform: translate(8px, -8px) scale(1.2) rotate(-270deg);
    }

    100% {
        transform: translate(0, 0) scale(1) rotate(-360deg);
    }
}

.animate-float-1 {
    animation: float-1 4s infinite ease-in-out;
}

.animate-float-2 {
    animation: float-2 4s infinite ease-in-out;
    animation-delay: -1s;
}

.animate-float-3 {
    animation: float-3 4s infinite ease-in-out;
    animation-delay: -2s;
}

.animate-float-4 {
    animation: float-4 4s infinite ease-in-out;
    animation-delay: -3s;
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

#lang-selector-dropdown:hover #languages-dropdown-options
{
    display: flex;
    width: 100%;
    left: 0;
    right: 0;
}
</style>
