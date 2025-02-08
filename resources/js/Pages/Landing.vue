<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const currentSlide = ref(0);
const slides = [
    {
        title: 'Successful Experience.',
        description: 'With Safepocket, Every Transaction Is A Successful Experience.',
        icon: '/images/landing/carousel/safe.svg'
    },
    {
        title: 'Secure Transactions',
        description: 'Your transactions are protected with our escrow service.',
        icon: '/images/landing/carousel/cash.svg'
    },
    {
        title: 'Easy Process',
        description: 'Simple and straightforward transaction process.',
        icon: '/images/landing/carousel/process.svg'
    }
];

const currentSectionIndex = ref(0);
const sections = ref([
    { id: 'hero', visible: true },
    { id: 'hands-together', visible: false },
    { id: 'transaction-path', visible: false },
    { id: 'payment-methods', visible: false },
    { id: 'features', visible: false },
    { id: 'final', visible: false }
]);

const handsPosition = ref('initial'); // 'initial', 'together', 'corners'
let carouselInterval;
let isTransitioning = ref(false);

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

const switchSection = (direction) => {
    if (isTransitioning.value) return;
    
    const newIndex = currentSectionIndex.value + direction;
    if (newIndex < 0 || newIndex >= sections.value.length) return;
    
    isTransitioning.value = true;
    currentSectionIndex.value = newIndex;
    
    // Update section visibility
    sections.value.forEach((section, index) => {
        section.visible = index === newIndex;
    });
    
    // Update hands position based on section
    if (newIndex === 0) handsPosition.value = 'initial';
    else if (newIndex === 1) handsPosition.value = 'together';
    else handsPosition.value = 'corners';
    
    setTimeout(() => {
        isTransitioning.value = false;
    }, 1000); // Match this with your transition duration
};

const handleScroll = (event) => {
    event.preventDefault();
    if (isTransitioning.value) return;
    
    const direction = event.deltaY > 0 ? 1 : -1;
    switchSection(direction);
};

const scrollToSection = (sectionId) => {
    const sectionIndex = sections.value.findIndex(section => section.id === sectionId);
    if (sectionIndex !== -1) {
        currentSectionIndex.value = sectionIndex;
        sections.value.forEach((section, index) => {
            section.visible = index === sectionIndex;
        });
    }
};

onMounted(() => {
    // Start carousel
    carouselInterval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % slides.length;
    }, 5000);

    // Add wheel event listener for section switching
    window.addEventListener('wheel', handleScroll, { passive: false });

    // Setup intersection observers for each section
    const observers = sections.value.map((section, index) => {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        // Add a small delay for a cascade effect
                        setTimeout(() => {
                            sections.value[index].visible = true;
                            
                            // Update hands position based on section
                            if (index === 0) handsPosition.value = 'initial';
                            else if (index === 1) handsPosition.value = 'together';
                            else handsPosition.value = 'corners';
                        }, index * 100);
                    } else {
                        // Optional: Hide sections when they're out of view
                        // sections.value[index].visible = false;
                    }
                });
            },
            {
                threshold: 0.2, // Trigger earlier
                rootMargin: '-10% 0px -10% 0px' // Add some margin to trigger slightly before the section is fully in view
            }
        );

        const element = document.getElementById(section.id);
        if (element) observer.observe(element);
        return observer;
    });

    // Cleanup
    onUnmounted(() => {
        clearInterval(carouselInterval);
        window.removeEventListener('wheel', handleScroll);
        observers.forEach(observer => observer.disconnect());
    });
});
</script>

<template>
    <div class="h-screen overflow-hidden relative bg-[#0B3B2D]">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 p-4 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <button @click="scrollToSection('hero')" class="flex items-center gap-2">
                    <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
                    <span class="text-white font-bold text-xl">SafePocket</span>
                </button>
                <div class="flex items-center gap-6">
                    <button @click="scrollToSection('transaction-path')" class="text-white hover:text-ex-success transition-colors">
                        <div class="flex items-center gap-2">
                            <Icon name="roadmap" size="xl" />
                            Transaction Roadmap
                        </div>
                    </button>
                    <button @click="scrollToSection('features')" class="text-white hover:text-ex-success transition-colors">
                        <div class="flex items-center gap-2">
                            <Icon name="features" size="xl" />
                            Features
                        </div>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button @click="scrollToSection('final')" class="text-white hover:text-ex-success transition-colors">
                    <Icon name="faq" size="xl" />
                </button>
                <button @click="scrollToSection('final')" class="text-white hover:text-ex-success transition-colors">
                    <Icon name="contact" size="xl" />
                </button>
                <Link :href="route('login')" class="text-white hover:text-ex-success transition-colors">
                    Sign Up
                </Link>
                <Link :href="route('login')" 
                    class="bg-ex-success text-white px-6 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                    Sign In
                </Link>
            </div>
        </nav>

        <!-- Sections Container -->
        <div class="relative h-full">
            <!-- Hero Section -->
            <section id="hero" 
                class="absolute inset-0 flex items-center justify-center transition-all duration-1000 bg-[#DCFFF5]"
                :class="{
                    'opacity-100 translate-y-0': sections[0].visible,
                    'opacity-0': !sections[0].visible,
                    'translate-y-full': currentSectionIndex > 0,
                    '-translate-y-full': currentSectionIndex < 0
                }"
            >
                <!-- Background Bubble -->
                <div 
                    class="absolute transition-all duration-1000 bg-[#0B3B2D] rounded-[48px] overflow-hidden"
                    :class="{
                        'inset-8': sections[0].visible && currentSectionIndex === 0,
                        'inset-0 rounded-none': !sections[0].visible || currentSectionIndex !== 0
                    }"
                >
                    <!-- Sparkle Effects -->
                    <div class="absolute top-4 right-4 w-2 h-2 bg-white rounded-full opacity-30"></div>
                    <div class="absolute top-8 right-8 w-1 h-1 bg-white rounded-full opacity-20"></div>
                    <div class="absolute top-12 left-12 w-2 h-2 bg-white rounded-full opacity-25"></div>
                </div>

                <!-- Hands Container -->
                <div class="absolute inset-0 flex items-center justify-between pointer-events-none overflow-hidden">
                    <!-- Left Hand -->
                    <img 
                        src="/images/landing/left-hand.svg" 
                        alt="Left Hand"
                        class="w-[45%] transform transition-transform duration-1000 -translate-y-16 opacity-90"
                        :class="{
                            'translate-x-[-60%]': handsPosition === 'initial',
                            'translate-x-0': handsPosition === 'together',
                            'translate-x-[-150%]': handsPosition === 'corners'
                        }"
                    />
                    <!-- Right Hand -->
                    <img 
                        src="/images/landing/right-hand.svg" 
                        alt="Right Hand"
                        class="w-[45%] transform transition-transform duration-1000 translate-y-16 opacity-90"
                        :class="{
                            'translate-x-[60%]': handsPosition === 'initial',
                            'translate-x-0': handsPosition === 'together',
                            'translate-x-[150%]': handsPosition === 'corners'
                        }"
                    />
                </div>

                <!-- Hero Content -->
                <div class="relative z-10 flex flex-col items-center justify-center h-full max-w-4xl mx-auto px-8">
                    <div class="text-center mb-16">
                        <h1 class="text-7xl font-bold text-white mb-16 leading-tight tracking-tight">
                            Never Buy Or Sell Online<br/>Without Using SafePocket
                        </h1>
                        <div class="flex items-center gap-4 justify-center">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white/5 backdrop-blur-md rounded-2xl"></div>
                                <select class="relative bg-transparent border border-white/10 text-white px-6 py-3 rounded-2xl appearance-none pr-12 w-44 font-medium">
                                    <option value="seller">I'm Seller</option>
                                    <option value="buyer">I'm Buyer</option>
                                </select>
                                <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white/60">
                                    <Icon name="chevron-down" />
                                </div>
                            </div>
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white/5 backdrop-blur-md rounded-2xl"></div>
                                <input 
                                    type="text" 
                                    placeholder="Goods Name"
                                    class="relative bg-transparent border border-white/10 text-white px-6 py-3 rounded-2xl placeholder-white/60 w-64 font-medium"
                                />
                            </div>
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white/5 backdrop-blur-md rounded-2xl"></div>
                                <div class="relative flex items-center border border-white/10 rounded-2xl px-6 py-3 text-white">
                                    <span class="text-white/60 mr-2 font-medium">For €</span>
                                    <input 
                                        type="number" 
                                        placeholder="800"
                                        class="bg-transparent w-20 focus:outline-none placeholder-white/60 font-medium"
                                    />
                                </div>
                            </div>
                            <button class="relative group">
                                <div class="absolute inset-0 bg-[#00D632] rounded-2xl opacity-90 group-hover:opacity-100 transition-opacity"></div>
                                <div class="relative flex items-center gap-2 px-6 py-3 text-white font-medium">
                                    <Icon name="timer" />
                                    <span>Create Transaction</span>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- Carousel -->
                    <div class="absolute bottom-24 left-1/2 transform -translate-x-1/2 z-10 w-full max-w-[600px]">
                        <div class="relative px-12">
                            <!-- Navigation Arrows -->
                            <button @click="currentSlide = (currentSlide - 1 + slides.length) % slides.length" 
                                class="absolute left-0 top-1/2 transform -translate-y-1/2 text-white/60 hover:text-white transition-colors">
                                <Icon name="arrow-left" size="2xl" />
                            </button>
                            <button @click="currentSlide = (currentSlide + 1) % slides.length"
                                class="absolute right-0 top-1/2 transform -translate-y-1/2 text-white/60 hover:text-white transition-colors">
                                <Icon name="arrow-right" size="2xl" />
                            </button>

                            <div class="overflow-hidden rounded-3xl">
                                <div class="flex transition-transform duration-500"
                                    :style="{ transform: `translateX(-${currentSlide * 100}%)` }">
                                    <div v-for="slide in slides" :key="slide.title"
                                        class="w-full flex-shrink-0">
                                        <div class="bg-white/5 backdrop-blur-md rounded-3xl p-8 text-center border border-white/10">
                                            <img :src="slide.icon" :alt="slide.title" class="w-20 h-20 mx-auto mb-6" />
                                            <h3 class="text-2xl font-bold text-[#00D632] mb-3">{{ slide.title }}</h3>
                                            <p class="text-white/80 text-lg">{{ slide.description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Carousel Navigation -->
                            <div class="flex justify-center mt-6 gap-3">
                                <button v-for="(_, index) in slides" :key="index"
                                    @click="currentSlide = index"
                                    class="w-2.5 h-2.5 rounded-full transition-colors"
                                    :class="currentSlide === index ? 'bg-[#00D632]' : 'bg-white/30'" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Transaction Path Section -->
            <section id="transaction-path" 
                class="absolute inset-0 bg-[#E7DBFF] transition-all duration-1000"
                :class="{
                    'opacity-100 translate-y-0': sections[2].visible,
                    'opacity-0': !sections[2].visible,
                    'translate-y-full': currentSectionIndex > 2,
                    '-translate-y-full': currentSectionIndex < 2
                }"
            >
                <!-- Hands -->
                <div class="absolute inset-0 pointer-events-none">
                    <img 
                        src="/images/landing/left-hand.svg" 
                        alt="Left Hand"
                        class="absolute left-0 top-0 w-1/4 transform transition-transform duration-1000"
                        :class="{ 'opacity-50': sections[2].visible }"
                    />
                </div>

                <div class="container mx-auto px-4 py-20">
                    <div class="max-w-3xl">
                        <h2 class="text-5xl font-bold text-[#1E1E1E] mb-4">
                            A transparent and secure path for buying and selling transactions
                        </h2>
                        <p class="text-[#1E1E1E] text-lg mb-16">
                            Escrow.Com Is The World's Most Secure Payment Method From A Counterparty Risk Perspective - Safeguarding Both Buyer And Seller, All Funds Transacted Using Escrow Are Kept In Trust.
                        </p>
                    </div>

                    <div class="flex flex-col gap-8 relative">
                        <!-- Steps Connection Line -->
                        <div class="absolute left-[39px] top-12 bottom-12 w-0.5 bg-[#00D632] opacity-20"></div>

                        <!-- Steps -->
                        <div v-for="(step, index) in transactionSteps" :key="step.id"
                            class="flex items-start gap-6 relative"
                            :class="{ 'opacity-0 translate-y-4': !sections[2].visible }"
                            :style="{ 
                                transition: `all 0.5s ease ${index * 0.2}s`,
                                transform: sections[2].visible ? 'none' : 'translateY(20px)'
                            }"
                        >
                            <!-- Step Number -->
                            <div class="w-20 h-20 rounded-2xl bg-white/80 backdrop-blur flex items-center justify-center flex-shrink-0">
                                <img :src="step.icon" :alt="step.title" class="w-12 h-12" />
                            </div>

                            <!-- Step Content -->
                            <div class="flex-1 bg-white/80 backdrop-blur rounded-2xl p-6">
                                <h3 class="text-xl font-bold text-[#1E1E1E] mb-2">{{ step.title }}</h3>
                                <p class="text-[#1E1E1E]/80">{{ step.description }}</p>
                            </div>

                            <!-- Arrow to next step -->
                            <div v-if="index < transactionSteps.length - 1" 
                                class="absolute -bottom-6 left-10 text-[#00D632]">
                                <Icon name="arrow-down" size="xl" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment Methods Section -->
            <section id="payment-methods" 
                class="absolute inset-0 bg-white transition-all duration-1000"
                :class="{
                    'opacity-100 translate-y-0': sections[3].visible,
                    'opacity-0': !sections[3].visible,
                    'translate-y-full': currentSectionIndex > 3,
                    '-translate-y-full': currentSectionIndex < 3
                }"
            >
                <!-- Right Hand -->
                <div class="absolute right-0 top-0 pointer-events-none">
                    <img 
                        src="/images/landing/right-hand.svg" 
                        alt="Right Hand"
                        class="w-1/4 transform transition-transform duration-1000"
                        :class="{ 'opacity-50': sections[3].visible }"
                    />
                </div>

                <div class="container mx-auto px-4">
                    <div class="max-w-3xl">
                        <h2 class="text-5xl font-bold text-[#1E1E1E] mb-4">
                            Multiple Payment Methods For Your Convenience
                        </h2>
                        <p class="text-[#1E1E1E] text-lg mb-16">
                            Choose from a variety of secure payment options to complete your transactions with ease and confidence.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-8 relative">
                        <!-- Lock Icon in Center -->
                        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 bg-[#E7DBFF] rounded-full flex items-center justify-center">
                            <div class="text-[#8C52FF]">
                                <Icon name="lock" size="4xl" />
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div v-for="(method, index) in paymentMethods" :key="method.id"
                            class="bg-white rounded-3xl p-8 shadow-lg border border-[#E7DBFF] transform transition-all duration-500"
                            :class="{ 
                                'opacity-0 translate-y-4': !sections[3].visible,
                                'hover:scale-105': sections[3].visible
                            }"
                            :style="{ 
                                transitionDelay: `${index * 0.2}s`,
                                transform: sections[3].visible ? 'none' : 'translateY(20px)'
                            }"
                        >
                            <div class="w-16 h-16 rounded-2xl bg-[#E7DBFF] flex items-center justify-center mb-6">
                                <img :src="method.icon" :alt="method.title" class="w-8 h-8" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-4">{{ method.title }}</h3>
                            <p class="text-[#1E1E1E]/80">{{ method.description }}</p>
                        </div>
                    </div>

                    <!-- Connecting Lines -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none" style="z-index: -1">
                        <path 
                            d="M300,300 L500,300 M700,300 L900,300" 
                            stroke="#00D632" 
                            stroke-width="2" 
                            stroke-dasharray="4 4"
                            fill="none" 
                        />
                    </svg>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" 
                class="absolute inset-0 bg-[#0B3B2D] transition-all duration-1000"
                :class="{
                    'opacity-100 translate-y-0': sections[4].visible,
                    'opacity-0': !sections[4].visible,
                    'translate-y-full': currentSectionIndex > 4,
                    '-translate-y-full': currentSectionIndex < 4
                }"
            >
                <!-- Left Hand -->
                <div class="absolute left-0 top-0 pointer-events-none">
                    <img 
                        src="/images/landing/left-hand.svg" 
                        alt="Left Hand"
                        class="w-1/4 transform transition-transform duration-1000"
                        :class="{ 'opacity-50': sections[4].visible }"
                    />
                </div>

                <div class="container mx-auto px-4">
                    <div class="max-w-3xl">
                        <h2 class="text-5xl font-bold text-white mb-4">
                            Why Choose SafePocket For Your Transactions?
                        </h2>
                        <p class="text-white/80 text-lg mb-16">
                            Experience the most secure and convenient way to handle your online transactions with our comprehensive features.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-8">
                        <div v-for="(feature, index) in features" :key="feature.id"
                            class="bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 transform transition-all duration-500"
                            :class="{ 
                                'opacity-0 translate-y-4': !sections[4].visible,
                                'hover:bg-white/10': sections[4].visible
                            }"
                            :style="{ 
                                transitionDelay: `${index * 0.1}s`,
                                transform: sections[4].visible ? 'none' : 'translateY(20px)'
                            }"
                        >
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6"
                                :style="{ backgroundColor: feature.color + '20' }">
                                <div :style="{ color: feature.color }">
                                    <Icon :name="feature.icon" size="2xl" />
                                </div>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-4">{{ feature.title }}</h3>
                            <p class="text-white/60">{{ feature.description }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Final Call-to-Action Section -->
            <section id="final" 
                class="absolute inset-0 bg-gradient-to-b from-[#0B3B2D] to-[#E7DBFF] transition-all duration-1000"
                :class="{
                    'opacity-100 translate-y-0': sections[5].visible,
                    'opacity-0': !sections[5].visible,
                    'translate-y-full': currentSectionIndex > 5,
                    '-translate-y-full': currentSectionIndex < 5
                }"
            >
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <!-- Heart-shaped Hands -->
                    <div class="relative w-[600px] h-[600px]">
                        <!-- Left Hand -->
                        <img 
                            src="/images/landing/left-hand.svg" 
                            alt="Left Hand"
                            class="absolute left-0 top-1/2 -translate-y-1/2 w-1/2 transform transition-transform duration-1000 rotate-[30deg]"
                            :class="{ 
                                'translate-x-[25%]': sections[5].visible,
                                'translate-x-[-100%]': !sections[5].visible
                            }"
                        />
                        <!-- Right Hand -->
                        <img 
                            src="/images/landing/right-hand.svg" 
                            alt="Right Hand"
                            class="absolute right-0 top-1/2 -translate-y-1/2 w-1/2 transform transition-transform duration-1000 -rotate-[30deg]"
                            :class="{ 
                                'translate-x-[-25%]': sections[5].visible,
                                'translate-x-[100%]': !sections[5].visible
                            }"
                        />
                    </div>
                </div>

                <div class="container mx-auto px-4 relative z-10">
                    <div class="max-w-4xl mx-auto text-center">
                        <h2 class="text-6xl font-bold text-white mb-8 transform transition-all duration-500"
                            :class="{ 
                                'opacity-100 translate-y-0': sections[5].visible,
                                'opacity-0 translate-y-8': !sections[5].visible
                            }"
                        >
                            Start Your Safe Transaction Journey Today
                        </h2>
                        <p class="text-white/80 text-xl mb-12 transform transition-all duration-500 delay-100"
                            :class="{ 
                                'opacity-100 translate-y-0': sections[5].visible,
                                'opacity-0 translate-y-8': !sections[5].visible
                            }"
                        >
                            Join thousands of satisfied users who trust SafePocket for their online transactions.
                            Experience the most secure way to buy and sell online.
                        </p>

                        <div class="flex items-center justify-center gap-6 transform transition-all duration-500 delay-200"
                            :class="{ 
                                'opacity-100 translate-y-0': sections[5].visible,
                                'opacity-0 translate-y-8': !sections[5].visible
                            }"
                        >
                            <Link 
                                :href="route('register')"
                                class="bg-ex-success hover:bg-ex-success-dark text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2"
                            >
                                <Icon name="profile-add" size="xl" />
                                Create Account
                            </Link>
                            <Link 
                                :href="route('transaction.create')"
                                class="bg-white hover:bg-white/90 text-[#1E1E1E] px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2"
                            >
                                <Icon name="timer" size="xl" />
                                Create Transaction
                            </Link>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="mt-20 grid grid-cols-3 gap-8 transform transition-all duration-500 delay-300"
                            :class="{ 
                                'opacity-100 translate-y-0': sections[5].visible,
                                'opacity-0 translate-y-8': !sections[5].visible
                            }"
                        >
                            <div class="text-center">
                                <div class="text-4xl font-bold text-white mb-2">100K+</div>
                                <div class="text-white/60">Active Users</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-white mb-2">€10M+</div>
                                <div class="text-white/60">Transaction Volume</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-white mb-2">99.9%</div>
                                <div class="text-white/60">Success Rate</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="absolute bottom-0 left-0 right-0 py-8 bg-black/10 backdrop-blur-sm">
                    <div class="container mx-auto px-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-8">
                                <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
                                <div class="text-white/60">© 2024 SafePocket. All rights reserved.</div>
                            </div>
                            <div class="flex items-center gap-6">
                                <Link href="#" class="text-white/60 hover:text-white transition-colors">
                                    Privacy Policy
                                </Link>
                                <Link href="#" class="text-white/60 hover:text-white transition-colors">
                                    Terms of Service
                                </Link>
                                <Link href="#" class="text-white/60 hover:text-white transition-colors">
                                    Contact Us
                                </Link>
                            </div>
                        </div>
                    </div>
                </footer>
            </section>
        </div>
    </div>
</template>

<style scoped>
.slide-enter-active,
.slide-leave-active {
    transition: all 0.5s ease;
}

.slide-enter-from {
    opacity: 0;
    transform: translateX(100%);
}

.slide-leave-to {
    opacity: 0;
    transform: translateX(-100%);
}

.backdrop-blur {
    backdrop-filter: blur(8px);
}

.shadow-lg {
    box-shadow: 0 10px 30px rgba(140, 82, 255, 0.1);
}

/* Section transition styles */
section {
    will-change: transform, opacity;
}

.translate-y-full {
    transform: translateY(100%);
}

.-translate-y-full {
    transform: translateY(-100%);
}

.opacity-0 {
    opacity: 0;
}

.opacity-100 {
    opacity: 1;
}
</style> 