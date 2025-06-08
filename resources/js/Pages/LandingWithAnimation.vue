<script setup>
import {ref, onMounted, watch, defineAsyncComponent, onBeforeUnmount} from 'vue';
import enLang from '@/lang/en.js';
import etLang from '@/lang/et.js';
import ruLang from '@/lang/ru.js';
import Navigation from "@/Components/Landing/Navigation.vue";

const currentLanguage = ref(localStorage.getItem('language') || 'en');

const getLang = () => {
    switch (currentLanguage.value)
    {
        case 'et': return etLang;
        case 'ru': return ruLang;
        default: return enLang;
    }
};

const lang = ref(getLang());

// Update language when currentLanguage changes
watch(currentLanguage, (newLang) => {
    localStorage.setItem('language', newLang);
    lang.value = getLang();
});

// Function to select language
const selectLanguage = (langCode) => {
    currentLanguage.value = langCode;
};

const toggleFaq = (faqItem) => {
    faqItem.isOpen = !faqItem.isOpen;
};

// Component registry
const componentMap = {
    hero: defineAsyncComponent(() => import('@/Components/Landing/Hero.vue')),
    features: defineAsyncComponent(() => import('@/Components/Landing/Features.vue')),
    faq: defineAsyncComponent(() => import('@/Components/Landing/Faq.vue')),
    final: defineAsyncComponent(() => import('@/Components/Landing/Final.vue')),
    paymentMethods: defineAsyncComponent(() => import('@/Components/Landing/PaymentMethods.vue')),
    transactionPath: defineAsyncComponent(() => import('@/Components/Landing/TransactionPath.vue')),
};

const sections = ref([
    {
        type: 'hero',
        props: {
            lang: lang,
            currentLang: currentLanguage
        },
        animation: 'idle'
    },
    {
        type: 'features',
        props: {
            lang: lang,
            currentLang: currentLanguage
        },
        animation: 'idle'
    },
    {
        type: 'faq',
        props: {
            lang: lang,
            currentLang: currentLanguage
        },
        events: {
            faqToggle: toggleFaq,
        },
        animation: 'idle'
    },
    {
        type: 'final',
        props: {
            lang: lang,
            currentLang: currentLanguage
        },
        animation: 'idle'
    },
    {
        type: 'paymentMethods',
        props: {
            lang: lang,
            currentLang: currentLanguage
        },
        animation: 'idle'
    },
    {
        type: 'transactionPath',
        props: {
            lang: lang,
            currentLang: currentLanguage
        },
        animation: 'idle'
    },
]);
const getComponent = (type) => componentMap[type];
const observer = ref(null);
const activeSection = ref(0);
const sliderContainer = ref(null);
let lastScrollTop = 0;
let scrollDir = 'down';

onMounted(() => {

    const container = sliderContainer.value;

    container.addEventListener('scroll', () => {
        const st = container.scrollTop;
        scrollDir = st > lastScrollTop ? 'down' : 'up';
        lastScrollTop = st <= 0 ? 0 : st;
    });

    observer.value = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            const index = [...sliderContainer.value.children].indexOf(entry.target);

            if (entry.isIntersecting && activeSection.value !== index)
            {
                const prev = activeSection.value;
                activeSection.value = index;

                // Trigger exit animation for previous section
                if (sections.value[prev])
                    sections.value[prev].animation = 'exit';

                // Trigger enter animation for current
                sections.value[index].animation = 'enter';
            }
        });
    }, {
        root: sliderContainer.value,
        threshold: 0.5,
    });

    // Observe all sections
    [...sliderContainer.value.children].forEach(child => {
        observer.value.observe(child);
    });
});

onBeforeUnmount(() => {
    if (observer.value)
        observer.value.disconnect();
});

const handTransitionActive = ref(false);

watch(activeSection, (newVal, oldVal) => {
    if (oldVal === 0 && newVal === 1)
    {
        handTransitionActive.value = true;
        // After hands reach, proceed
        setTimeout(() => handTransitionActive.value = false, 2000);
    }
});

</script>

<template>
    <div class="h-[100vh] overflow-y-scroll scroll-smooth">
        <div class="h-screen bg-[#0B3B2D]" ref="sliderContainer">
            <div
                v-for="(section, index) in sections"
                :key="index"
                class="h-[100vh] relative overflow-hidden"
            >
                <Navigation
                    :lang="lang"
                    :currentLang="currentLanguage"
                    @changeLang="selectLanguage" />

                <!-- Left Hand -->
                <img src="/images/landing/left-hand.svg" alt="Left Hand"
                     class="absolute animate_left-hand left-0 hidden md:block w-[500px] transform transition-all duration-1000" />

                <component
                    :is="getComponent(section.type)"
                    :animation="section.animation"
                    v-bind="section.props || {}"
                    v-on="section.events || {}"
                />

                <!-- Right Hand -->
                <img src="/images/landing/right-hand.svg" alt="Right Hand"
                     class="animate_right-hand hidden md:block absolute right-0 w-[500px] transform transition-all duration-1000" />
            </div>
        </div>
    </div>
</template>

<style scoped>

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

</style>
