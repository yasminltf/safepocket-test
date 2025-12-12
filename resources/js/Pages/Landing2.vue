<script setup>

import {onMounted, ref, watch, provide, nextTick, onUnmounted } from "vue";
import gsap from "gsap";
import enLang from "@/lang/en.js";
import Navigation from "@/Components/Landing/Navigation.vue";
import Hero from "@/Components/Landing/Hero.vue";
import TransactionPath from "@/Components/Landing/TransactionPath.vue";
import PaymentMethods from "@/Components/Landing/PaymentMethods.vue";
import Features from "@/Components/Landing/Features.vue";
import Faq from "@/Components/Landing/Faq.vue";
import Final from "@/Components/Landing/Final.vue";
import {useLanguageLoader} from "@/composables/useLanguageLoader.js";
import Chatwoot from "@/Components/Chatwoot.vue";

provide('gsap', gsap);

const props = defineProps(
    {
        settings: {
            type: Object,
            required: true,
        },
        footerPages: {
          type: Object,
          required: true
        },
        languages: {
          type: Object,
          required: true
        },
        user: {
            type: Object,
            default: null
        }
    }
);

const componentMap = {
    Hero,
    TransactionPath,
    PaymentMethods,
    Features,
    Faq,
    Final
};

let languages = {};

props.languages.forEach((language) => {
    languages[language.key] = {
        name: language.name,
        active: language.active
    };
});

const langFiles = ref(null);

await useLanguageLoader(languages).then((data) => {
    langFiles.value = data;
});

const currentLanguage = ref(localStorage.getItem('language') || 'en');
provide('currentLanguage', currentLanguage);

const getLang = () => {
    return langFiles.value[currentLanguage.value];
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
        props: { settings: props.settings.hero_section },
        events: {},
        object: null,
        zIndex: 10
    },
    {
        component: 'TransactionPath',
        props: { settings: props.settings.transaction_section },
        events: {},
        object: null,
        zIndex: 9
    },
    {
        component: 'PaymentMethods',
        props: { settings: props.settings.payment_section },
        events: {},
        object: null,
        zIndex: 8
    },
    {
        component: 'Features',
        props: { settings: props.settings.features_section },
        events: {},
        object: null,
        zIndex: 7
    },
    {
        component: 'Faq',
        props: { settings: props.settings.faq_section },
        events: {toggleFaq},
        object: null,
        zIndex: 6
    },
    {
        component: 'Final',
        props: { settings: props.settings.contact_section, footerPages: props.footerPages, footerSettings: props.settings.footer_section },
        events: {},
        object: null,
        zIndex: 5
    }
]);

const currentIndex = ref(0);
const isAnimating = ref(false);
const totalSections = sections.value.length;

const jumpToSection = (targetIndex) => {

    if (isAnimating.value || targetIndex === currentIndex.value) return;

    if (Math.abs(targetIndex - currentIndex.value) === 1)
    {
        showSection(targetIndex);
        return;
    }

    isAnimating.value = true;

    const fromSection = sections.value[currentIndex.value];
    const toSection = sections.value[targetIndex];

    if (!fromSection || !toSection)
    {
        isAnimating.value = false;
        return;
    }

    const fromSectionObject = sections.value[currentIndex.value]?.object;
    const toSectionObject = sections.value[targetIndex]?.object;

    // from lower sections to higher ones
    if (targetIndex < currentIndex.value)
    {
        gsap.set(toSectionObject.element, { zIndex: toSection?.zIndex });

        const enterAnim = fromSectionObject.enterAnimations();
        const exitAnim = toSectionObject.exitAnimations();

        const masterTimeline = gsap.timeline(
        {
            defaults: {immediateRender: false},
            onReverseComplete: () => {
                currentIndex.value = targetIndex;
                isAnimating.value = false;

                if (targetIndex === 1)
                {
                    shakeHandLeft.play();
                    shakeHandRight.play();
                }
            },
        });

        masterTimeline
            .add(enterAnim)
            .add(exitAnim, '<');

        for (let i = currentIndex.value - 1; i > targetIndex ; i--)
            masterTimeline.add(sections.value[i]?.object.exitAnimations(), '<0.25');

        masterTimeline.reverse(0);
    }

    else
    {
        gsap.set(toSectionObject.element, { zIndex: fromSection?.zIndex - 1 });

        const enterAnim = toSectionObject.enterAnimations();
        const exitAnim = fromSectionObject.exitAnimations();

        const masterTimeline = gsap.timeline(
            {
                defaults: {immediateRender: false},
                onComplete: () => {

                    if (currentIndex.value === 0)
                    {
                        shakeHandLeft.pause();
                        shakeHandRight.pause();

                        gsap.to('.left-hand', {x: '-100%'});
                        gsap.to('.right-hand', {x: '100%'});
                    }

                    currentIndex.value = targetIndex;
                    isAnimating.value = false;
                    // Sync scroll position with section
                    window.scrollTo({
                        top: targetIndex * window.innerHeight,
                        behavior: 'smooth'
                    });

                    gsap.set(toSectionObject.element, { zIndex: toSectionObject?.zIndex });
                },
                onStart: () => {

                    if (currentIndex.value === 1)
                    {
                        shakeHandLeft.pause();
                        shakeHandRight.pause();
                    }
                },
            });

        masterTimeline.add(enterAnim);

        for (let i = currentIndex.value + 1; i < targetIndex ; i++)
            masterTimeline.add(sections.value[i]?.object.exitAnimations(), '<');

        masterTimeline.add(exitAnim, '<');
        masterTimeline.play();
    }
};

const setComponentsRef = (el, index) => {
    if (el)
        sections.value[index].object = el;
};

const screenWidth = ref(window.outerWidth);
let isMobile = screenWidth.value < 1024;
provide('isMobile', isMobile);

let shakeHandLeft;
let shakeHandRight;

let lastScrollY = window.scrollY;
let isScrolling = false;

// Handle scroll events for scrollbar dragging
const handleScroll = () => {
    if (isAnimating.value || isScrolling) return;
    
    isScrolling = true;
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const sectionHeight = window.innerHeight;
    const targetSection = Math.round(scrollTop / sectionHeight);
    
    if (targetSection !== currentIndex.value && targetSection >= 0 && targetSection < totalSections) {
        showSection(targetSection);
    }
    
    setTimeout(() => {
        isScrolling = false;
    }, 100);
};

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
        prev.object?.exitAnimations().eventCallback('onComplete', () => {
            currentIndex.value = index;
            isAnimating.value = false;
        }).play();
    }

    else if (!isMobile)
    {
        if (goingForward)
        {
            const exitAnim = prev?.object.exitAnimations();
            const enterAnim = next?.object.enterAnimations();

            const masterTimeline = gsap.timeline(
                {
                    onComplete: () => {

                        if (index === 1 && currentIndex.value === 0)
                        {
                            shakeHandLeft.play();
                            shakeHandRight.play();
                        }

                        currentIndex.value = index;
                        isAnimating.value = false;
                        // Sync scroll position with section
                        window.scrollTo({
                            top: index * window.innerHeight,
                            behavior: 'smooth'
                        });
                    },
                    onStart: () => {
                        if (currentIndex.value === 1)
                        {
                            shakeHandLeft.pause();
                            shakeHandRight.pause();
                        }
                    },
                });

            masterTimeline
                .add(exitAnim)
                .add(enterAnim, '<');
        }

        else
        {
            const exitAnim = next?.object.exitAnimations();
            const enterAnim = prev?.object.enterAnimations();

            const masterTimeline = gsap.timeline(
                {
                    onReverseComplete: () => {

                        if (index === 1)
                        {
                            shakeHandLeft.play();
                            shakeHandRight.play();
                        }

                        currentIndex.value = index;
                        isAnimating.value = false;
                        // Sync scroll position with section
                        window.scrollTo({
                            top: index * window.innerHeight,
                            behavior: 'smooth'
                        });
                    }
                });

            masterTimeline
                .add(enterAnim)
                .add(exitAnim, '<');

            masterTimeline.reverse(0);

            if (index === 0 && currentIndex.value === 1)
            {
                shakeHandRight.pause();
                shakeHandLeft.pause();
            }
        }
    }
}

let isHeroSectionVisible = true;

const mobileMenuItemsClick = (section) => {
    if (section === 'hero')
    {
        if (!isHeroSectionVisible)
        {
            sections.value[0].object?.exitAnimations().eventCallback('onReverseComplete', () => {
                isHeroSectionVisible = true;
                window.scrollTo(0, 0);
                document.body.style.overflowY = '';
                document.body.style.overflowX = '';
            }).reverse();
        }
    }

    else
    {
        if (isHeroSectionVisible)
        {
            sections.value[0].object?.exitAnimations().eventCallback('onComplete', () => {
                isHeroSectionVisible = false;

                const element = document.getElementById(section);

                if (element)
                    element.scrollIntoView({ behavior: 'smooth' });

                document.body.style.overflowY = '';
                document.body.style.overflowX = '';
            }).play();
        }

        else
        {
            const element = document.getElementById(section);

            if (element)
                element.scrollIntoView({ behavior: 'smooth' });
        }
    }
};

// Wheel handler removed - using scroll event instead for better scrollbar support

// Stores the initial Y position of a touch
let touchStartY = 0;
// Defines the minimum pixel distance to qualify as a swipe
const sensitivity = 50;

const handleTouchStart = (event) => {
    // Guard against new touches if an animation is already running
    if (isAnimating.value)
    {
        event.preventDefault();
        return;
    }

    // Record the starting Y position from the first touch point
    touchStartY = event.touches[0].clientY;
};

const handleTouchMove = (event) => {
    // The most important guard: do nothing if an animation is playing
    if (isAnimating.value)
    {
        event.preventDefault();
        return;
    }

    const currentY = event.touches[0].clientY;
    const deltaY = touchStartY - currentY;

    // Check if the user has swiped up (scrolling down)
    if (isHeroSectionVisible)
    {
        if (deltaY > sensitivity)
        {
            sections.value[0].object?.exitAnimations().eventCallback('onComplete', () => {
                isHeroSectionVisible = false;
                window.scrollTo(0, 0);
                document.body.style.overflowY = '';
                document.body.style.overflowX = '';
            }).play();
        }
    }

    else
    {
        // Check for a "swipe down" gesture ONLY when at the top of the page
        if (window.scrollY === 0 && deltaY < -sensitivity)
        {
            isAnimating.value = true;
            document.body.style.overflowY = 'scroll';
            document.body.style.overflowX = 'hidden';

            // Get the animation and play it in reverse
            const heroExitAnim = sections.value[0].object?.exitAnimations();
            heroExitAnim?.eventCallback('onReverseComplete', () => {
                isHeroSectionVisible = true; 
                isAnimating.value = false;
            }).reverse();
        }
    }

    if (Math.abs(deltaY) > sensitivity)
        touchStartY = currentY;
};

onMounted(async () => {
    await nextTick();

    sections.value[0].object?.enterAnimations().play();

    // Create scrollable content height (each section = 100vh)
    const scrollHeight = totalSections * window.innerHeight;
    document.documentElement.style.height = `${scrollHeight}px`;
    document.body.style.height = `${scrollHeight}px`;
    document.body.style.overflowY = 'scroll';
    document.body.style.overflowX = 'hidden';
    
    window.scrollTo(0, currentIndex.value * window.innerHeight);
    
    window.addEventListener('scroll', handleScroll, { passive: true });

    if (isMobile)
    {
        window.addEventListener('touchstart', handleTouchStart, { passive: false });
        window.addEventListener('touchmove', handleTouchMove, { passive: false });
    }


    shakeHandLeft = gsap.to(
        '.left-hand',
        {
            x: -120,
            y: '-48vh',
            rotate: -35,
            repeat: -1,
            delay: 2,
            ease: 'none',
            immediateRender: false,
            duration: 2,
            paused: true,
            yoyo: true
        }
    );

    shakeHandRight = gsap.to(
        '.right-hand',
        {
            x: 30,
            y: 50,
            rotate: 8,
            repeat: -1,
            paused: true,
            delay: 3,
            ease: 'none',
            immediateRender: false,
            duration: 3,
            yoyo: true
        }
    );
});

onUnmounted(() => {
    window.removeEventListener('touchstart', handleTouchStart);
    window.removeEventListener('touchmove', handleTouchMove);
    window.removeEventListener('scroll', handleScroll);
    document.body.style.overflowY = '';
    document.body.style.overflowX = '';
    document.body.style.height = '';
    document.documentElement.style.height = '';
});

</script>

<template>

    <div class="container mx-auto px-4 overflow-hidden bg-[#D0FFF3]">
        <Navigation
            @changeLang="selectLanguage"
            @jumpToSection="jumpToSection"
            @mobileMenuClick="mobileMenuItemsClick"
            :languages="languages"
            :user="user"
        />

        <!-- Left Hand -->
        <img src="/images/landing/left-hand.png" alt="Left Hand"
             class="left-hand z-[99999999] block fixed min-w-[175px] w-[31%] max-[550px]:bottom-[28px] left-[20px] bottom-[20px]"
        />

        <!-- Right Hand -->
        <img src="/images/landing/right-hand.png" alt="Right Hand"
             class="z-[999999] right-hand block fixed min-w-[175px] w-[31%] max-[550px]:bottom-[28px] right-[0px] bottom-[10px]"
        />

        <div class="section-container">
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

    <!--load chat system-->
    <Chatwoot />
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
