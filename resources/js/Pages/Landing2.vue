<script setup>

import {onMounted, ref, watch, provide, nextTick} from "vue";
import etLang from "@/lang/et.js";
import ruLang from "@/lang/ru.js";
import enLang from "@/lang/en.js";
import gsap from "gsap";
import Navigation from "@/Components/Landing/Navigation.vue";
import Hero from "@/Components/Landing/Hero.vue";
import TransactionPath from "@/Components/Landing/TransactionPath.vue";
import PaymentMethods from "@/Components/Landing/PaymentMethods.vue";
import Features from "@/Components/Landing/Features.vue";
import Faq from "@/Components/Landing/Faq.vue";
import Final from "@/Components/Landing/Final.vue";

provide('gsap', gsap);

const componentMap = {
    Hero,
    TransactionPath,
    PaymentMethods,
    Features,
    Faq,
    Final
};

const languages = {
    'en': '🇺🇸 English',
    'et': '🇪🇪 Estonian',
    'ru': '🇷🇺 Russian'
};

const currentLanguage = ref(localStorage.getItem('language') || 'en');

provide('currentLanguage', currentLanguage);

const getLang = () => {
    switch (currentLanguage.value)
    {
        case 'et': return etLang;
        case 'ru': return ruLang;
        default: return enLang;
    }
};

const lang = ref(getLang());

provide('lang', lang);

watch(currentLanguage, (newLang) => {
    localStorage.setItem('language', newLang);
    lang.value = getLang();
});

const selectLanguage = (langCode) => {
    currentLanguage.value = langCode;
};

const toggleFaq = (faqItem) => {
    faqItem.isOpen = !faqItem.isOpen;
};

const sections = ref([
    {
        component: 'Hero',
        props: {},
        events: {},
        object: null
    },
    {
        component: 'TransactionPath',
        props: {},
        events: {},
        object: null
    },
    {
        component: 'PaymentMethods',
        props: {},
        events: {},
        object: null
    },
    {
        component: 'Features',
        props: {},
        events: {},
        object: null
    },
    {
        component: 'Faq',
        props: {},
        events: {toggleFaq},
        object: null
    },
    {
        component: 'Final',
        props: {},
        events: {},
        object: null
    }
]);

const currentIndex = ref(0);
const isAnimating = ref(false);

const jumpToSection = (targetIndex) => {
    return;
    if (isAnimating.value || targetIndex === currentIndex.value) return;

    isAnimating.value = true;

    const fromSection = sections.value[currentIndex.value];
    const toSection = sections.value[targetIndex];

    if (!fromSection || !toSection)
    {
        isAnimating.value = false;
        return;
    }

    const exitTimeline = fromSection.object?.exitAnimations();
    const enterTimeline = toSection.object?.enterAnimations();

    if (!exitTimeline || !enterTimeline)
    {
        isAnimating.value = false;
        console.warn('Could not retrieve animation timelines for jump.');
        return;
    }

    if (targetIndex > currentIndex)
        gsap.set(toSection.object?.element, { zIndex: fromSection.object?.zIndex - 1 });
    else
        gsap.set(fromSection.object?.element, { zIndex: toSection.object?.zIndex });

    const masterTimeline = gsap.timeline(
        {
            onComplete: () => {
                currentIndex.value = targetIndex;
                isAnimating.value = false;
            }
        }
    );

    masterTimeline.add(exitTimeline);
    masterTimeline.add(enterTimeline, "<0.5");
};

const setComponentsRef = (el, index) => {
    if (el)
        sections.value[index].object = el;
};

const screenWidth = ref(window.outerWidth);
let isMobile = screenWidth.value < 1024;
provide('isMobile', isMobile);

onMounted(async () => {
    await nextTick();

    let lastScrollY = window.scrollY;
    const totalSections = sections.value.length;

    const showSection = (index) => {
        if (index < 0 || index >= totalSections) return;

        isAnimating.value = true;

        // exit current
        const prev = sections.value[currentIndex.value];
        const next = sections.value[index];

        const goingForward = index > currentIndex.value;

        if (!next || !prev)
            return;

        if (isMobile && currentIndex.value === 0 && index === 1)
        {
            prev.object?.exitAnimations().play().eventCallback('onComplete', () => {
                currentIndex.value = index;
                isAnimating.value = false;
            });
        }

        else if (!isMobile)
        {
            if (goingForward)
            {
                prev.object?.exitAnimations().play();
                next.object?.enterAnimations().play().eventCallback('onComplete', () => {
                    currentIndex.value = index;
                    isAnimating.value = false;
                });
            }

            else
            {
                prev.object?.enterAnimations().reverse();
                next.object?.exitAnimations().reverse().eventCallback('onReverseComplete', () => {
                    currentIndex.value = index;
                    isAnimating.value = false;
                });
            }
        }
    }

    // initially show first section
    sections.value[0].object?.enterAnimations().play();

    let scrollTimeout;

    window.addEventListener('scroll', () => {

        if (isAnimating.value) return;

        clearTimeout(scrollTimeout);

        scrollTimeout = setTimeout(() => {
            const delta = window.scrollY - lastScrollY;

            if (delta > 0 && currentIndex.value < totalSections - 1)
                showSection(currentIndex.value + 1);

            else if (delta < 0 && currentIndex.value > 0)
                showSection(currentIndex.value - 1);

            lastScrollY = window.scrollY;
        }, 50);
    });
});

</script>

<template>

    <div class="container mx-auto px-4 overflow-hidden bg-[#D0FFF3]">
        <Navigation
            @changeLang="selectLanguage"
            @jumpToSection="jumpToSection"
        />

        <!-- Left Hand -->
        <img src="/images/landing/left-hand.svg" alt="Left Hand"
             class="left-hand z-[99999999] block fixed min-w-[175px] w-[31%] max-[550px]:bottom-[28px] left-[20px] bottom-[20px]"
        />

        <!-- Right Hand -->
        <img src="/images/landing/right-hand.svg" alt="Right Hand"
             class="z-[999999] right-hand block fixed min-w-[175px] w-[31%] max-[550px]:bottom-[28px] right-[20px] bottom-[20px]"
        />

        <div :class="`${isMobile ? 'h-auto' : 'h-[700vh]'}`">
            <Component
                v-for="(section, index) in sections"
                :key="index"
                :is="componentMap[section.component]"
                v-bind="section.props || {}"
                v-on="section.events || {}"
                :ref="(el) => setComponentsRef(el, index)"
            />
        </div>
    </div>
</template>

<style scoped>
html {
    scroll-behavior: smooth;
}

body
{
    background-color: #D0FFF3;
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
