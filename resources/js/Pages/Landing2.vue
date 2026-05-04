<script setup>

    import { onMounted, ref, watch, provide, nextTick, onUnmounted, defineAsyncComponent } from "vue";    
    import gsap from "gsap";
    import { ScrollTrigger } from "gsap/ScrollTrigger";
    import { ScrollToPlugin } from "gsap/ScrollToPlugin";
    import { Head } from "@inertiajs/vue3";
    const Navigation = defineAsyncComponent(() => import("@/Components/Landing/Navigation.vue"));
    const Hero = defineAsyncComponent(() => import("@/Components/Landing/Hero.vue"));
    const TransactionPath = defineAsyncComponent(() => import("@/Components/Landing/TransactionPath.vue"));
    const PaymentMethods = defineAsyncComponent(() => import("@/Components/Landing/PaymentMethods.vue"));
    const Features = defineAsyncComponent(() => import("@/Components/Landing/Features.vue"));
    const Faq = defineAsyncComponent(() => import("@/Components/Landing/Faq.vue"));
    const Final = defineAsyncComponent(() => import("@/Components/Landing/Final.vue"));
    import { useLanguageLoader } from "@/composables/useLanguageLoader.js";
    import Chatwoot from "@/Components/Chatwoot.vue";
    
    // Only register GSAP plugins and provide gsap in browser (not SSR)
    if (typeof window !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);
        provide('gsap', gsap);
    } else {
        // Provide a mock object during SSR to prevent errors in child components
        provide('gsap', {});
    }

    const props = defineProps({
        settings: { type: Object, required: true },
        footerPages: { type: Object, required: true },
        languages: { type: Object, required: true },
        user: { type: Object, default: null }
    });

    const componentMap = { Hero, TransactionPath, PaymentMethods, Features, Faq, Final };

    let languages = {};
    props.languages.forEach((language) => {
        languages[language.key] = {
            name: language.name,
            active: language.active
        };
    });

    const langFiles = ref(null);
    // await useLanguageLoader(languages).then((data) => {
    //     langFiles.value = data;
    // });

    const currentLanguage = ref('en');
    provide('currentLanguage', currentLanguage);

    const getLang = () => {
        if (!langFiles.value || !langFiles.value[currentLanguage.value]) {
            return langFiles.value?.['en'] || {};
        }
        return langFiles.value[currentLanguage.value];
    };

    const lang = ref(getLang());
    provide('lang', lang);

    watch(currentLanguage, (newLang) => {
        if (typeof window !== 'undefined') {
            localStorage.setItem('language', newLang);
        }
        lang.value = getLang();
    });

    const selectLanguage = (langCode) => {
        currentLanguage.value = langCode;
    };

    const toggleFaq = (faqItem) => {
        faqItem.isOpen = !faqItem.isOpen;
    };


    const sections = ref([
        { component: 'Hero', props: { settings: props.settings.hero_section }, events: {}, object: null, zIndex: 10 },
        { component: 'TransactionPath', props: { settings: props.settings.transaction_section }, events: {}, object: null, zIndex: 9 },
        { component: 'PaymentMethods', props: { settings: props.settings.payment_section }, events: {}, object: null, zIndex: 8 },
        { component: 'Features', props: { settings: props.settings.features_section }, events: {}, object: null, zIndex: 7 },
        { component: 'Faq', props: { settings: props.settings.faq_section }, events: { toggleFaq }, object: null, zIndex: 6 },
        { component: 'Final', props: { settings: props.settings.contact_section, footerPages: props.footerPages, footerSettings: props.settings.footer_section, reportIssueSettings: props.settings.report_issue_settings }, events: {}, object: null, zIndex: 5 }
    ]);


    const currentIndex = ref(0);
    // const screenWidth = ref(typeof window !== 'undefined' ? window.outerWidth : 1920);
    const screenWidth = ref(1920)
    // Default to false for SSR, will be updated in onMounted
    const isMobile = ref(false);
    // Provide the ref itself, not the value, so it's reactive
    provide('isMobile', isMobile);

    let masterTimeline;
    let shakeTimeline;
    let masterScrollTrigger = null;


    const setComponentsRef = (el, index) => {
        if (el) sections.value[index].object = el;
    };

    const scrollPerUnit = (typeof window !== 'undefined' ? window.innerHeight : 1080) * 1.5;
    const heroToTransactionUnits = 1.1;
    
    const getScrollPositionForSection = (index) => {
        if (index === 0) return 0;
        if (index === 1) return scrollPerUnit;
        if (index === 2) return (heroToTransactionUnits + (index - 1)) * scrollPerUnit * 0.8;
        if (index === 3) return (heroToTransactionUnits + (index - 1)) * scrollPerUnit; 
        return (heroToTransactionUnits + (index - 1)) * scrollPerUnit;

    };


    const mobileMenuItemsClick = (section) => {
        const index = sections.value.findIndex(s => s.component.toLowerCase() === section);
        if(index !== -1 && typeof window !== 'undefined') {
            window.scrollTo({ top: getScrollPositionForSection(index), behavior: 'smooth' });
        }
    };

    const scrollToSection = (index) => {
    if (!masterScrollTrigger || typeof window === 'undefined') return;

    const sectionCount = sections.value.length - 1;

    const targetProgress = index / sectionCount;
    let scrollOffset = 1;
    if (index === 1) {
        scrollOffset = 1.2;
    }
    else if (index === 3) {
        scrollOffset = 0.75;
    }
    const targetScroll =
        masterScrollTrigger.start +
        targetProgress * scrollOffset * (masterScrollTrigger.end - masterScrollTrigger.start);

        const distance = Math.abs(window.scrollY - targetScroll);
        const duration = gsap.utils.clamp(
            0.6,
            3,
            distance / 1200
        );

        gsap.to(window, {
            scrollTo: targetScroll,
            duration,
            ease: "power3.out",
            overwrite: "auto"
        });
    };


    const jumpToSection = (index) => {
        scrollToSection(index);
    };

    onMounted(async () => {
    if (typeof window !== 'undefined') {
        currentLanguage.value = localStorage.getItem('language') || 'en';
        screenWidth.value = window.innerWidth;
        isMobile.value = screenWidth.value < 1024;
    }

    // 2. Load translations
    const data = await useLanguageLoader(languages);
    langFiles.value = data;
    lang.value = getLang();
    
    // Wait for DOM to render after language load
    await nextTick();
    
    // -----------------------------------------------------------------
    // MOBILE GSAP LOGIC (Simple pins, no master timeline)
    // -----------------------------------------------------------------
    if (isMobile.value) {
        const heroSection = sections.value[0];
        if (heroSection?.object) {
            const heroExitAnim = heroSection.object.exitAnimations();
            
            gsap.timeline({
                scrollTrigger: {
                    trigger: '#hero',
                    start: 'top top',
                    end: '+=100%', 
                    scrub: 1,
                    pin: true,
                    anticipatePin: 1,
                    onLeave: () => {
                        gsap.to('.left-hand', { autoAlpha: 0, x: '-100%', duration: 0.5 });
                        gsap.to('.right-hand', { autoAlpha: 0, x: '100%', duration: 0.5 });
                    },
                    onEnterBack: () => {
                        gsap.to('.left-hand', { autoAlpha: 1, x: 0, duration: 0.5 });
                        gsap.to('.right-hand', { autoAlpha: 1, x: 0, duration: 0.5 });
                    }
                }
            }).add(heroExitAnim.timeScale(2), 0);
        }
        return; // Exit early so desktop logic doesn't run
    }
    
    // -----------------------------------------------------------------
    // DESKTOP GSAP LOGIC (Master Pinning Timeline)
    // -----------------------------------------------------------------
    
    // Setup Hands Idle Animation
    shakeTimeline = gsap.timeline({ paused: true, repeat: -1, yoyo: true });
    shakeTimeline
        .to('.left-hand', {
            x: '-=3', y: '+=3', rotate: -14, 
            ease: 'sine.inOut', duration: 2
        }, 0)
        .to('.right-hand', {
            x: '-=8', y: '-=5', rotate: 5, 
            ease: 'sine.inOut', duration: 2
        }, 0);

    const otherTransitionsUnits = sections.value.length - 2;
    const totalScrollDistance = (heroToTransactionUnits + otherTransitionsUnits) * scrollPerUnit;
    
    masterTimeline = gsap.timeline({
        scrollTrigger: {
            trigger: ".section-container",
            start: "top top",
            end: "+=" + totalScrollDistance,
            scrub: 1,
            pin: true,
            onUpdate: (self) => {
                const newIndex = Math.round(self.progress * (sections.value.length - 1));
                if (newIndex !== currentIndex.value) {
                    currentIndex.value = newIndex;
                }
            },
            onRefresh(self) {
                masterScrollTrigger = self;
            }
        }
    });

    const transitionDuration = 1.5; 
    
    sections.value.forEach((section, i) => {
        if (i === 0) return;
        const prevSection = sections.value[i - 1];
        const currentSection = sections.value[i];

        // Ensure we target the desktop ID we created earlier
        const targetElement = currentSection.object.element;
        gsap.set(targetElement, { zIndex: section.zIndex });
        
        const enterAnim = currentSection.object.enterAnimations();
        const exitAnim = prevSection.object.exitAnimations();
        
        const isHeroToTransaction = (i === 1);
        const thisDuration = isHeroToTransaction ? 1.5 : transitionDuration * 1.2; 
        
        const enterDuration = enterAnim.duration() || 1;
        const exitDuration = exitAnim.duration() || 1;
        
        if (isHeroToTransaction) {
            exitAnim.timeScale(exitDuration / thisDuration * 1.6);
            enterAnim.timeScale(enterDuration / transitionDuration * 0.6); 
        } else {
            enterAnim.timeScale(enterDuration / transitionDuration);
            exitAnim.timeScale(exitDuration / transitionDuration);
        }

        let position = (i === 1) ? 0 : 2 + (i - 2) * transitionDuration;
        
        masterTimeline.add(exitAnim, position);
        masterTimeline.add(enterAnim, position);

        // --- HANDS VISIBILITY LOGIC ---
        // Only hide hands after the Transaction section (Index 1) is finished
        if (i === 2) {
            masterTimeline.to('.left-hand', { x: '-200%', autoAlpha: 0, duration: transitionDuration }, position + 0.5);
            masterTimeline.to('.right-hand', { x: '200%', autoAlpha: 0, duration: transitionDuration }, position + 0.5);
        }
    });

    // Handle Idle Shake in Transaction Section
    let shakeIdleTimer = null;
    let isInTransactionSection = false;
    
    const transactionVisibleStart = scrollPerUnit * 2; 
    const transactionVisibleEnd = scrollPerUnit * 2.5;
    
    const checkAndStartShake = () => {
        if (isInTransactionSection && shakeTimeline.paused()) {
            shakeTimeline.play();
        }
    };
    
    const resetShakeTimer = () => {
        if (!shakeTimeline.paused()) shakeTimeline.pause();
        if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
        if (isInTransactionSection) {
            shakeIdleTimer = setTimeout(checkAndStartShake, 1500);
        }
    };
    
    ScrollTrigger.create({
        trigger: "body",
        start: () => transactionVisibleStart + "px top",
        end: () => transactionVisibleEnd + "px top",
        onEnter: () => {
            isInTransactionSection = true;
            gsap.to('.left-hand', { y: '+=50', duration: 0.5, ease: 'power2.out' });
            gsap.to('.right-hand', { zIndex: 8, duration: 0.5 });
            resetShakeTimer();
        },
        onLeave: () => {
            isInTransactionSection = false;
            shakeTimeline.pause();
            gsap.to('.left-hand', { y: '-=50', duration: 0.3, ease: 'power2.in' });
            gsap.to('.right-hand', { zIndex: 999999, duration: 0 });
            if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
        },
        onEnterBack: () => {
            isInTransactionSection = true;
            gsap.to('.left-hand', { y: '+=50', duration: 0.5, ease: 'power2.out' });
            resetShakeTimer();
        },
        onLeaveBack: () => {
            isInTransactionSection = false;
            shakeTimeline.pause();
            gsap.to('.left-hand', { y: '-=50', duration: 0.3, ease: 'power2.in' });
            if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
        },
        onUpdate: () => {
            if (isInTransactionSection) resetShakeTimer();
        }
    });
    setTimeout(() => {
        ScrollTrigger.refresh();
    }, 200);
});

    onUnmounted(() => {
        ScrollTrigger.getAll().forEach(t => t.kill());
        if(shakeTimeline) shakeTimeline.kill();
        if(masterTimeline) masterTimeline.kill();
    });
    </script>

    <template>
        <Head title="SafePocket - Escrow Transactions & FAQ" />
        <div class="main-wrapper bg-[#D0FFF3]">
            <Navigation
                @changeLang="selectLanguage"
                @jumpToSection="jumpToSection"
                @mobileMenuClick="mobileMenuItemsClick"
                :languages="languages"
                :user="user"
                class="fixed top-0 left-0 w-full z-[100]"
            />

            <!-- <img src="/images/landing/left-hand.webp" alt="Left Hand" loading="eager"
                 :class="isMobile 
                     ? 'left-hand z-[99999999] block fixed w-[140px] left-[-20px] bottom-[20px]' 
                     : 'left-hand z-[99999999] block fixed min-w-[175px] w-[31%] left-[20px] bottom-[20px]'"
            />

            <img src="/images/landing/right-hand.webp" alt="Right Hand" loading="eager"
                 :class="isMobile 
                     ? 'right-hand z-[999999] block fixed w-[140px] right-[-20px] bottom-[20px]' 
                     : 'z-[999999] right-hand block fixed min-w-[175px] w-[31%] right-[0px] bottom-[10px]'"
            /> -->

            <img src="/images/landing/left-hand.webp" 
                alt="Left Hand" 
                width="350" 
                height="400"
                loading="lazy"
                decoding="async"
                class="left-hand z-[99999999] fixed min-w-[175px] w-[31%] left-[20px] bottom-[20px]" 
            />

            <img src="/images/landing/right-hand.webp" 
                alt="Right Hand" 
                class="right-hand z-[999999] fixed min-w-[175px] w-[31%] right-[0px] bottom-[10px]" 
            />

            <div :class="isMobile ? 'mobile-sections' : 'section-container relative w-full h-screen overflow-hidden'">
                <Component
                    v-for="(section, index) in sections"
                    :key="index"
                    :is="componentMap[section.component]"
                    v-bind="section.props || {}"
                    v-on="section.events || {}"
                    :ref="(el) => setComponentsRef(el, index)"
                    :class="isMobile ? '' : 'absolute top-0 left-0 w-full h-full'"
                />
            </div>
        </div>
        <Chatwoot />
    </template>

<style scoped>
html, body {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    max-width: 100vw;
}

.section-container {
    width: 100%;
    height: 100vh;
}

.mobile-sections {
    width: 100%;
    max-width: 100vw;
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
}

.main-wrapper {
    overflow-x: hidden;
    max-width: 100vw;
}
</style>

<style>
/* Global styles to prevent horizontal scroll on mobile */
html, body {
    overflow-x: hidden !important;
    max-width: 100vw !important;
}
</style> 
