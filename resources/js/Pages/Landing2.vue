<script setup>

    import { onMounted, ref, watch, provide, nextTick, onUnmounted, computed } from "vue";
    import gsap from "gsap";
    import { ScrollTrigger } from "gsap/ScrollTrigger";
    import enLang from "@/lang/en.js";
    import { Head } from "@inertiajs/vue3";
    import Navigation from "@/Components/Landing/Navigation.vue";
    import Hero from "@/Components/Landing/Hero.vue";
    import TransactionPath from "@/Components/Landing/TransactionPath.vue";
    import PaymentMethods from "@/Components/Landing/PaymentMethods.vue";
    import Features from "@/Components/Landing/Features.vue";
    import Faq from "@/Components/Landing/Faq.vue";
    import Final from "@/Components/Landing/Final.vue";
    import { useLanguageLoader } from "@/composables/useLanguageLoader.js";
    import Chatwoot from "@/Components/Chatwoot.vue";
    import { ScrollToPlugin } from "gsap/ScrollToPlugin";
    gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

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
        // Update schema when language changes
        updateSchemas();
    });

    const selectLanguage = (langCode) => {
        currentLanguage.value = langCode;
    };

    // --------- SEO SCHEMA (FAQ + VIDEO) ----------
    const faqSchema = computed(() => {
        try {
            const faqSettings = props.settings?.faq_section;
            if (!faqSettings || !faqSettings.faq || !Array.isArray(faqSettings.faqs)) {
                return "";
            }

            const langKey = currentLanguage.value || "en";

            const faqs = faqSettings.faqs
                .filter(f => f.question && f.answer)
                .map(f => ({
                    "@type": "Question",
                    "name": f.question[langKey] ?? f.question["en"] ?? "",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": f.answer[langKey] ?? f.answer["en"] ?? ""
                    }
                }))
                .filter(q => q.name && q.acceptedAnswer.text);

            if (!faqs.length) return "";

            const schema = {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": faqs
            };

            return JSON.stringify(schema);
        } catch (e) {
            return "";
        }
    });

    const faqVideoSchema = computed(() => {
        try {
            const faqSettings = props.settings?.faq_section;
            if (!faqSettings || !faqSettings.main_card) return "";

            const langKey = currentLanguage.value || "en";
            const file = faqSettings.main_card.file?.[langKey] ?? faqSettings.main_card.file?.["en"];
            if (!file) return "";

            const title =
                faqSettings.main_card.title?.[langKey] ??
                faqSettings.main_card.title?.["en"] ??
                "FAQ Video";

            const description =
                faqSettings.main_card.description?.[langKey] ??
                faqSettings.main_card.description?.["en"] ??
                "";

            const schema = {
                "@context": "https://schema.org",
                "@type": "VideoObject",
                "name": title,
                "description": description,
                "thumbnailUrl": [file],
                "contentUrl": file
            };

            return JSON.stringify(schema);
        } catch (e) {
            return "";
        }
    });

    const toggleFaq = (faqItem) => {
        faqItem.isOpen = !faqItem.isOpen;
    };

    // Function to inject/update JSON-LD schemas in document head
    const updateSchemas = () => {
        const existingFaqSchema = document.querySelector('script.faq-schema');
        const existingVideoSchema = document.querySelector('script.faq-video-schema');
        
        if (existingFaqSchema) existingFaqSchema.remove();
        if (existingVideoSchema) existingVideoSchema.remove();

        if (faqSchema.value) {
            const faqScript = document.createElement('script');
            faqScript.type = 'application/ld+json';
            faqScript.className = 'faq-schema';
            faqScript.textContent = faqSchema.value;
            document.head.appendChild(faqScript);
        }

        if (faqVideoSchema.value) {
            const videoScript = document.createElement('script');
            videoScript.type = 'application/ld+json';
            videoScript.className = 'faq-video-schema';
            videoScript.textContent = faqVideoSchema.value;
            document.head.appendChild(videoScript);
        }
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

    let masterTimeline;
    let shakeTimeline;
    let masterScrollTrigger = null;


    const setComponentsRef = (el, index) => {
        if (el) sections.value[index].object = el;
    };

    const scrollPerUnit = window.innerHeight * 1.5;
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
        if(index !== -1) {
            window.scrollTo({ top: getScrollPositionForSection(index), behavior: 'smooth' });
        }
    };

    const scrollToSection = (index) => {
    if (!masterScrollTrigger) return;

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
        await nextTick();
        
        if (isMobile.value) {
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

        // 2. MASTER SCROLL TIMELINE (Scrubbing)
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
                    currentIndex.value = Math.round(self.progress * (sections.value.length - 1));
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
            gsap.set(currentSection.object.element, { zIndex: section.zIndex });
            
            const enterAnim = currentSection.object.enterAnimations();
            const exitAnim = prevSection.object.exitAnimations();
            
            const isHeroToTransaction = (i === 1);
            const thisDuration = isHeroToTransaction ? 1.5 : transitionDuration * 1.2; 
            
            const enterDuration = enterAnim.duration() || 1;
            const exitDuration = exitAnim.duration() || 1;
            
            if (isHeroToTransaction) {
                exitAnim.timeScale(exitDuration / thisDuration * 1.6);
                enterAnim.timeScale(enterDuration / transitionDuration * 0.6); // Slower transition entry (60% speed)
            } else {
                enterAnim.timeScale(enterDuration / transitionDuration);
                exitAnim.timeScale(exitDuration / transitionDuration);
            }
   
            let position;
            if (i === 1) {
                position = 0; 
            } else {
                position = 2 + (i - 2) * transitionDuration;
            }
            
            masterTimeline.add(exitAnim, position);
            
            // For Hero->Transaction, delay the enter animation until Hero is mostly done
            if (isHeroToTransaction) {
                masterTimeline.add(enterAnim, position); // Increased delay from 1.1 to 1.8 for smoother transition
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
        const transactionVisibleStart = scrollPerUnit * 2; 
        const transactionVisibleEnd = scrollPerUnit * 2.5;
        
        const checkAndStartShake = () => {
            if (isInTransactionSection && shakeTimeline.paused()) {
                shakeTimeline.play();
            }
        };
        
        const resetShakeTimer = () => {
            if (!shakeTimeline.paused()) {
                shakeTimeline.pause();
            }
            
            if (shakeIdleTimer) {
                clearTimeout(shakeIdleTimer);
            }
            
            if (isInTransactionSection) {
                shakeIdleTimer = setTimeout(checkAndStartShake, 1500);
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
                gsap.to('.right-hand', { zIndex: 8, duration: 0.5 });
                resetShakeTimer();
            },
            onLeave: () => {
                isInTransactionSection = false;
                shakeTimeline.pause();
                // Reset left hand position when leaving
                gsap.to('.left-hand', { y: '-=50', duration: 0.3, ease: 'power2.in' });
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
                gsap.to('.left-hand', { y: '-=50', duration: 0.3, ease: 'power2.in' });
                if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
            },
            onUpdate: () => {
                if (isInTransactionSection) {
                    resetShakeTimer();
                }
            }
        });

        // Inject JSON-LD schemas into document head
        updateSchemas();
    });

    onUnmounted(() => {
        ScrollTrigger.getAll().forEach(t => t.kill());
        if(shakeTimeline) shakeTimeline.kill();
        if(masterTimeline) masterTimeline.kill();
        
        // Clean up schema scripts
        const existingFaqSchema = document.querySelector('script.faq-schema');
        const existingVideoSchema = document.querySelector('script.faq-video-schema');
        if (existingFaqSchema) existingFaqSchema.remove();
        if (existingVideoSchema) existingVideoSchema.remove();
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

            <img src="/images/landing/left-hand.webp" alt="Left Hand" loading="eager"
                 :class="isMobile 
                     ? 'left-hand z-[99999999] block fixed w-[140px] left-[-20px] bottom-[20px]' 
                     : 'left-hand z-[99999999] block fixed min-w-[175px] w-[31%] left-[20px] bottom-[20px]'"
            />

            <img src="/images/landing/right-hand.webp" alt="Right Hand" loading="eager"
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