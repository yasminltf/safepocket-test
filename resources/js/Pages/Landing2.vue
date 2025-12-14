<script setup>

    import { onMounted, ref, watch, provide, nextTick, onUnmounted } from "vue";
    import gsap from "gsap";
    import { ScrollTrigger } from "gsap/ScrollTrigger";
    import enLang from "@/lang/en.js";
    import Navigation from "@/Components/Landing/Navigation.vue";
    import Hero from "@/Components/Landing/Hero.vue";
    import TransactionPath from "@/Components/Landing/TransactionPath.vue";
    import PaymentMethods from "@/Components/Landing/PaymentMethods.vue";
    import Features from "@/Components/Landing/Features.vue";
    import Faq from "@/Components/Landing/Faq.vue";
    import Final from "@/Components/Landing/Final.vue";
    import { useLanguageLoader } from "@/composables/useLanguageLoader.js";
    import Chatwoot from "@/Components/Chatwoot.vue";

    gsap.registerPlugin(ScrollTrigger);

    provide('gsap', gsap);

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
        { component: 'Hero', props: { settings: props.settings.hero_section }, events: {}, object: null, zIndex: 10 },
        { component: 'TransactionPath', props: { settings: props.settings.transaction_section }, events: {}, object: null, zIndex: 9 },
        { component: 'PaymentMethods', props: { settings: props.settings.payment_section }, events: {}, object: null, zIndex: 8 },
        { component: 'Features', props: { settings: props.settings.features_section }, events: {}, object: null, zIndex: 7 },
        { component: 'Faq', props: { settings: props.settings.faq_section }, events: { toggleFaq }, object: null, zIndex: 6 },
        { component: 'Final', props: { settings: props.settings.contact_section, footerPages: props.footerPages, footerSettings: props.settings.footer_section }, events: {}, object: null, zIndex: 5 }
    ]);


    const currentIndex = ref(0);
    const screenWidth = ref(window.outerWidth);
    const isMobile = ref(screenWidth.value < 1024);
    provide('isMobile', isMobile.value);

    // References for the timelines so we can kill them on unmount
    let masterTimeline;
    let shakeTimeline;

    const setComponentsRef = (el, index) => {
        if (el) sections.value[index].object = el;
    };

    // Scroll distance calculation (must match the values in onMounted)
    const scrollPerUnit = window.innerHeight * 1.5;
    const heroToTransactionUnits = 1.1;
    
    const getScrollPositionForSection = (index) => {
        if (index === 0) return 0;
        if (index === 1) return scrollPerUnit;
        if (index === 2) return (heroToTransactionUnits + (index - 1)) * scrollPerUnit * 0.8;
        if (index === 3) return (heroToTransactionUnits + (index - 1)) * scrollPerUnit * 0.85; 
        return (heroToTransactionUnits + (index - 1)) * scrollPerUnit;

    };

    const mobileMenuItemsClick = (section) => {
        const index = sections.value.findIndex(s => s.component.toLowerCase() === section);
        if(index !== -1) {
            window.scrollTo({ top: getScrollPositionForSection(index), behavior: 'smooth' });
        }
    };

    const jumpToSection = (index) => {
        window.scrollTo({ top: getScrollPositionForSection(index), behavior: 'smooth' });
    };

    onMounted(async () => {
        await nextTick();
        
        // Mobile: Use same Hero animation as desktop, then allow normal scroll
        if (isMobile.value) {
            // Get Hero component ref
            const heroSection = sections.value[0];
            if (heroSection?.object) {
                const heroExitAnim = heroSection.object.exitAnimations();
                
                // Create pinned Hero with same animation as desktop
                gsap.timeline({
                    scrollTrigger: {
                        trigger: '#hero',
                        start: 'top top',
                        end: '+=100%', // Pin for exactly 1 viewport height
                        scrub: 1,
                        pin: true,
                        anticipatePin: 1,
                        onLeave: () => {
                            // Hide hands when leaving Hero
                            gsap.to('.left-hand', { autoAlpha: 0, x: '-100%', duration: 0.5 });
                            gsap.to('.right-hand', { autoAlpha: 0, x: '100%', duration: 0.5 });
                        },
                        onEnterBack: () => {
                            // Show hands when scrolling back to Hero
                            gsap.to('.left-hand', { autoAlpha: 1, x: 0, duration: 0.5 });
                            gsap.to('.right-hand', { autoAlpha: 1, x: 0, duration: 0.5 });
                        }
                    }
                }).add(heroExitAnim.timeScale(2), 0); // Speed up animation to fit in shorter scroll
            }
            
            return;
        }
        
        // 1. SETUP SHAKE ANIMATION (Paused initially)
        // Subtle shake - small movements only, hands stay in their positions
        shakeTimeline = gsap.timeline({ paused: true, repeat: -1, yoyo: true });

        shakeTimeline
            .to('.left-hand', {
                x: '-=3', y: '+=3', rotate: -14, // Clockwise rotation
                ease: 'sine.inOut', duration: 2
            }, 0)
            .to('.right-hand', {
                x: '-=8', y: '-=5', rotate: 5, // Counter-clockwise (mirrored)
                ease: 'sine.inOut', duration: 2
            }, 0);

        // 2. MASTER SCROLL TIMELINE (Scrubbing)
        // We have (sections.length - 1) transitions
        // Hero->Transaction gets 2 units (extra time for hand animation)
        // Other transitions get 1 unit each
        // Total units = 2 + (sections.length - 2) = sections.length
        const otherTransitionsUnits = sections.value.length - 2; // Remaining transitions
        const totalScrollDistance = (heroToTransactionUnits + otherTransitionsUnits) * scrollPerUnit;
        
        masterTimeline = gsap.timeline({
            scrollTrigger: {
                trigger: ".section-container",
                start: "top top",
                end: "+=" + totalScrollDistance,
                scrub: 1,
                pin: true,
                onUpdate: (self) => {
                    currentIndex.value = Math.round(self.progress * (sections.value.length - 1));
                }
            }
        });

        // Each section transition takes 1 unit in the timeline
        // Hero -> Transaction gets extra time (2 units) for the hand meeting/separating animation
        const transitionDuration = 1;
        
        sections.value.forEach((section, i) => {
            if (i === 0) return;
            const prevSection = sections.value[i - 1];
            const currentSection = sections.value[i];
            gsap.set(currentSection.object.element, { zIndex: section.zIndex });
            
            const enterAnim = currentSection.object.enterAnimations();
            const exitAnim = prevSection.object.exitAnimations();
            
            // Hero -> Transaction transition (i === 1) needs more time for hand animations
            // Other transitions use normal duration
            const isHeroToTransaction = (i === 1);
            const thisDuration = isHeroToTransaction ? 2 : transitionDuration;
            
            // Normalize animation durations
            const enterDuration = enterAnim.duration() || 1;
            const exitDuration = exitAnim.duration() || 1;
            
            // For Hero exit, use less aggressive timeScale to see full animation
            if (isHeroToTransaction) {
                // Hero exit should play at half speed to see hands meet and separate
                exitAnim.timeScale(exitDuration / thisDuration *1.2);
                // Transaction enter waits until Hero exit is mostly done
                enterAnim.timeScale(enterDuration / transitionDuration);
            } else {
                enterAnim.timeScale(enterDuration / transitionDuration);
                exitAnim.timeScale(exitDuration / transitionDuration);
            }
   
            // Calculate position - Hero->Transaction starts at 0 and takes 2 units
            // Transaction->Payment starts at 2, then each subsequent at +1
            let position;
            if (i === 1) {
                position = 0; // Hero->Transaction starts at 0
            } else {
                // After Hero->Transaction (2 units), each transition is 1 unit
                // i=2 (Transaction->Payment) starts at 2
                // i=3 starts at 3, etc.
                position = 2 + (i - 2) * transitionDuration;
            }
            
            // Add exit animation of previous section
            masterTimeline.add(exitAnim, position);
            
            // For Hero->Transaction, delay the enter animation until Hero is mostly done
            if (isHeroToTransaction) {
                masterTimeline.add(enterAnim, position + 1.1);
            } else {
                masterTimeline.add(enterAnim, position);
            }

            // --- HANDS VISIBILITY LOGIC ---
            // If we are transitioning FROM Transaction (Index 1) TO Payment (Index 2)
            // We want the hands to disappear scrub-style.
            // But delay this so hands are visible during Transaction section
            if (i === 2) {
                // Hands hide AFTER Transaction is fully visible (position + 0.5)
                masterTimeline.to('.left-hand', { x: '-200%', autoAlpha: 0, duration: transitionDuration }, position + 0.5);
                masterTimeline.to('.right-hand', { x: '200%', autoAlpha: 0, duration: transitionDuration }, position + 0.5);
            }
        });

        // 3. SHAKE TRIGGER LOGIC
        // Shake starts only when:
        // - Transaction section is fully visible
        // - User has stopped scrolling for 2 seconds
        
        let shakeIdleTimer = null;
        let isInTransactionSection = false;
        
        // Define the scroll range where Transaction is fully visible (and hands are visible)
        // Hands are visible from position 2 until they start hiding at position 2.5
        const transactionVisibleStart = scrollPerUnit * 2; // After Hero->Transaction completes
        const transactionVisibleEnd = scrollPerUnit * 2.5; // When hands start hiding
        
        const checkAndStartShake = () => {
            if (isInTransactionSection && shakeTimeline.paused()) {
                shakeTimeline.play();
            }
        };
        
        const resetShakeTimer = () => {
            // Pause shake when scrolling
            if (!shakeTimeline.paused()) {
                shakeTimeline.pause();
            }
            
            // Clear existing timer
            if (shakeIdleTimer) {
                clearTimeout(shakeIdleTimer);
            }
            
            // Start new timer - shake starts after 2 seconds of no scrolling
            if (isInTransactionSection) {
                shakeIdleTimer = setTimeout(checkAndStartShake, 2000);
            }
        };
        
        // Track when we're in the Transaction section
        ScrollTrigger.create({
            trigger: "body",
            start: () => transactionVisibleStart + "px top",
            end: () => transactionVisibleEnd + "px top",
            onEnter: () => {
                isInTransactionSection = true;
                // Move left hand a little lower for Transaction section
                gsap.to('.left-hand', { y: '+=50', duration: 0.5, ease: 'power2.out' });
                // Lower right hand z-index so cards show above it
                gsap.to('.right-hand', { zIndex: 8, duration: 0.5 });
                resetShakeTimer();
            },
            onLeave: () => {
                isInTransactionSection = false;
                shakeTimeline.pause();
                // Reset left hand position when leaving
                gsap.to('.left-hand', { y: '-=50', duration: 0.3, ease: 'power2.in' });
                 // Restore right hand z-index
        gsap.to('.right-hand', { zIndex: 999999, duration: 0 });
                if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
            },
            onEnterBack: () => {
                isInTransactionSection = true;
                // Move left hand a little lower for Transaction section
                gsap.to('.left-hand', { y: '+=50', duration: 0.5, ease: 'power2.out' });
                resetShakeTimer();
            },
            onLeaveBack: () => {
                isInTransactionSection = false;
                shakeTimeline.pause();
                // Reset left hand position when leaving
                gsap.to('.left-hand', { y: '-=50', duration: 0.3, ease: 'power2.in' });
                if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
            },
            onUpdate: () => {
                // Reset timer on any scroll while in section
                if (isInTransactionSection) {
                    resetShakeTimer();
                }
            }
        });

    });

    onUnmounted(() => {
        ScrollTrigger.getAll().forEach(t => t.kill());
        if(shakeTimeline) shakeTimeline.kill();
        if(masterTimeline) masterTimeline.kill();
    });
    </script>

    <template>
        <div class="main-wrapper bg-[#D0FFF3]">
            <Navigation
                @changeLang="selectLanguage"
                @jumpToSection="jumpToSection"
                @mobileMenuClick="mobileMenuItemsClick"
                :languages="languages"
                :user="user"
                class="fixed top-0 left-0 w-full z-[100]"
            />

            <img src="/images/landing/left-hand.png" alt="Left Hand"
                 :class="isMobile 
                     ? 'left-hand z-[99999999] block fixed w-[140px] left-[-20px] bottom-[20px]' 
                     : 'left-hand z-[99999999] block fixed min-w-[175px] w-[31%] left-[20px] bottom-[20px]'"
            />

            <img src="/images/landing/right-hand.png" alt="Right Hand"
                 :class="isMobile 
                     ? 'right-hand z-[999999] block fixed w-[140px] right-[-20px] bottom-[20px]' 
                     : 'z-[999999] right-hand block fixed min-w-[175px] w-[31%] right-[0px] bottom-[10px]'"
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