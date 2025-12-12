<script setup>

    import {computed, inject, watch} from "vue";
    
    const gsap = inject('gsap');
    const lang = inject('lang');
    const isMobile = inject('isMobile');
    const currentLang = inject('currentLanguage');
    
    const props = defineProps(
        {
            settings: {
                type: Object,
                required: true,
            }
        }
    );
    
    let enterTimeline;
    let exitTimeline;
    
    const zIndex = 8;
    const element = '#payment-methods';
    
    const enterAnimations = () => {
    
        if (enterTimeline)
            return enterTimeline;
    
        enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});
    
        enterTimeline.fromTo('.secure-icon-bg', {x: '100%', opacity: 0}, {x: 0, opacity: 1, duration: 2}, '<');
        enterTimeline.fromTo('.secure-icon', {opacity: 0}, {opacity: 1, duration: 2}, '<');
        enterTimeline.fromTo(
            '.secure-icon-heading, .secure-icon-desc',
            {opacity: 0, y: '-100%', x: 100},
            {opacity: 1, y: 0, x: 0, duration: 2},
            '<'
        );
        enterTimeline.fromTo('.ok-hand', {x: '1000%', opacity: 0}, {x: 0, opacity: 1, duration: 2}, '<');
        enterTimeline.fromTo('.connector-line', {x: '100%', opacity: 0}, {x: 0, opacity: 1, duration: 2}, '<');
        enterTimeline.fromTo(
            '.payment-method-box1, .payment-method-box2, .payment-method-box3',
            {x: '100%', opacity: 0},
            {x: 0, opacity: 1, duration: 2},
            '<'
        );
    
        return enterTimeline;
    };
    
    const exitAnimations = () => {
    
        if (exitTimeline)
            return exitTimeline;
    
        exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});
    
        exitTimeline.fromTo(
            '.payment-method-box1, .payment-method-box2, .payment-method-box3',
            {y: 0, x: 0, opacity: 1},
            {y: '1000%', opacity: 0, duration: 2},
            '<'
        );
        exitTimeline.fromTo(
            '.secure-icon-heading, .secure-icon-desc, .secure-icon-bg',
            {opacity: 1, x: 0},
            {opacity: 0, x: '100%', duration: 2},
            '<'
        );
        exitTimeline.fromTo(
            '.ok-hand, .connector-line, .secure-icon',
            {opacity: 1},
            {opacity: 0, duration: 2},
            '<'
        );
        exitTimeline.fromTo('#payment-methods', {opacity: 1}, {opacity: 0, duration: 2}, '<');
        exitTimeline.fromTo('#payment-methods', {zIndex: 8}, {zIndex: 0}, '>');
    
        return exitTimeline;
    };
    
    defineExpose({enterAnimations, exitAnimations, zIndex, element});
    
    </script>
    
    <template>
        <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
                 v-if="!isMobile"
                 id="payment-methods"
                 class="min-h-screen z-[8] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:pb-20 md:pt-[120px] animate-on-scroll overflow-hidden">
            <div class="container h-full mx-auto relative flex justify-center">
                <div class="flex flex-col md:flex-row items-start gap-8 w-[75%]">
                    <!-- Left Side - Hand with Vector -->
                    <div class="ok-hand fixed left-[64px] w-full md:w-[300px] md:flex-shrink-0">
                        <img src="/images/landing/ok-hand.svg" alt="OK Hand"
                             class="w-[300px] md:w-[500px] mx-auto md:mx-0 md:absolute md:-left-16 md:-top-[100px] z-20" />
                    </div>
    
                    <span class="connector-line fixed w-full h-full top-[205px] -left-[90px] -z-[1]">
                        <svg width="1700" height="464" viewBox="0 0 1700 464" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <foreignObject x="-34" y="-34" width="1867.28" height="531.968"><div xmlns="http://www.w3.org/1999/xhtml" style="height:100%;width:100%"></div></foreignObject><path data-figma-bg-blur-radius="34" d="M1799.28 2.5L1567.81 2.5C1457.35 2.5 1367.81 92.0431 1367.81 202.5V276.339C1367.81 378.583 1284.93 461.468 1182.68 461.468H1171.4C1075.39 461.468 997.553 383.632 997.553 287.616C997.553 191.601 919.717 113.765 823.701 113.765H0" stroke="url(#paint0_linear_1823_63956)" stroke-width="5" stroke-dasharray="8 8"/>
                            <defs>
                            <linearGradient id="paint0_linear_1823_63956" x1="0" y1="231.984" x2="1799.28" y2="231.984" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#1DE8B5" stop-opacity="0.25"/>
                            <stop offset="0.499603" stop-color="#1DE8B5"/>
                            <stop offset="1" stop-color="#1DE8B5" stop-opacity="0.25"/>
                            </linearGradient>
                            </defs>
                        </svg>
                    </span>
    
                    <!-- Middle - Main Content Box -->
                    <div class="relative w-full md:w-[clamp(150px,23vw,400px)] md:flex-shrink-0">
                        <!-- Gradient Background -->
                        <div class="secure-icon-bg absolute inset-0 border-2 border-[#0E332E/12] backdrop-blur-md bg-gradient-to-b from-[#96FFE1D9]/85 via-white/20 via-60% to-white/20 rounded-[48px]"></div>
    
                        <!-- Content -->
                        <div class="relative z-10 py-[clamp(12px,1.5vw,48px)] px-[clamp(14px,1.5vw,48px)] flex flex-col justify-center">
                            <div class="secure-icon w-[clamp(120px,14vw,100%)] mx-auto h-auto">
                                <img :src="settings.main_card.icon" alt="Connecting Line"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h2 class="secure-icon-heading text-[clamp(20px,2vw,36px)] font-bold text-[#1E1E1E] mb-4 leading-[1.2]">
                                {{ settings.main_card.title[currentLang] ?? '' }}
                            </h2>
                            <p class="secure-icon-desc text-[clamp(14px,17px,20px)] text-[#121212]/70 pb-6">
                                {{ settings.main_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
    
                    <!-- Right Side - Payment Method Cards -->
                    <div class="flex-1 mt-8 md:mt-0">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-7 relative z-10">
                            
                            <!-- Top Row - BOX 1 (Bottom to Top Gradient) -->
                            <div
                                class="payment-method-box1 relative md:ml-14 
                                h-auto w-[clamp(200px,17vw,250px)]
                                bg-white/50 
                                backdrop-blur-[3px]
                                rounded-[40px]
                                overflow-hidden">
    
                                <div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]"
                                    style="
                                        padding: 2.5px;
                                        background: linear-gradient(to top, #DFEEEB, transparent);
                                        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                        -webkit-mask-composite: xor;
                                        mask-composite: exclude;
                                    ">
                                </div>
    
                                <div class="relative z-10 text-center py-[clamp(16px,2vw,36px)] px-[clamp(18px,1.75vw,34px)]">
                                    <div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto">
                                        <img :src="settings.top_card.icon" alt="Visa/Mastercard"
                                            class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">
                                        {{ settings.top_card.title[currentLang] ?? '' }}
                                    </h3>
                                    <p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">
                                        {{ settings.top_card.description[currentLang] ?? '' }}
                                    </p>
                                </div>
                            </div>
    
                            <!-- Top Row - BOX 2 (Bottom to Top Gradient) -->
                            <div
                                class="payment-method-box2 relative ml-auto mt-auto 
                                h-auto w-[clamp(200px,17vw,250px)]
                                bg-white/50 
                                backdrop-blur-[3px]
                                rounded-[40px]
                                overflow-hidden">
    
                                <div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]"
                                    style="
                                        padding: 2.5px;
                                        background: linear-gradient(to top, #DFEEEB, transparent);
                                        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                        -webkit-mask-composite: xor;
                                        mask-composite: exclude;
                                    ">
                                </div>
    
                                <div class="relative z-10 text-center py-[clamp(16px,2vw,36px)] px-[clamp(18px,1.75vw,34px)]">
                                    <div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto">
                                        <img :src="settings.middle_card.icon" alt="Payment By Invoice"
                                             class="w-full max-h-[80px] object-contain" />
                                    </div>
                                    <h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">
                                        {{ settings.middle_card.title[currentLang] ?? '' }}
                                    </h3>
                                    <p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">
                                        {{ settings.middle_card.description[currentLang] ?? '' }}
                                    </p>
                                </div>
                            </div>
    
                            <!-- Bottom Row - BOX 3 (Top to Bottom Gradient) -->
                            <div 
                                class="payment-method-box3 relative col-span-2 mx-auto 
                                w-[clamp(200px,17vw,250px)] min-h-[170px] h-[15vw]
                                bg-white/50
                                backdrop-blur-[3px] 
                                rounded-[40px]
                                overflow-hidden"
                                style="width: calc(38% - 1rem);">
    
                                <!-- BORDER LAYER BOX 3 (Top to Bottom) -->
                                <div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]"
                                    style="
                                        padding: 2.5px;
                                        background: linear-gradient(to bottom, #DFEEEB, transparent);
                                        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                        -webkit-mask-composite: xor;
                                        mask-composite: exclude;
                                    ">
                                </div>
                                
                                <!-- CONTENT LAYER BOX 3 -->
                                <div class="relative z-10 text-center py-[clamp(12px,1.5vw,32px)] px-[clamp(14px,1.75vw,32px)]">
                                    <div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto">
                                        <img :src="settings.bottom_card.icon" alt="Online Banking"
                                             class="w-full h-full object-contain" />
                                    </div>
                                    <h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">{{ settings.bottom_card.title[currentLang] ?? '' }}</h3>
                                    <p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">
                                        {{ settings.bottom_card.description[currentLang] ?? '' }}
                                    </p>
                                </div>
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <section v-if="isMobile"
                 id="payment-methods"
                class="relative w-full mt-[320px] z-[1]">
            <div class="w-full z-[1] relative bg-gradient-to-t from-[rgba(255,255,255,0.21)] to-[rgba(150,255,225,0.85)] rounded-tl-[100px] rounded-tr-[100px] flex flex-col px-2.5 pt-[62px]">
                <div class="flex items-center justify-center">
                    <img src="/images/landing/payment-methods/password.svg" alt="Connecting Line"
                         class="w-full h-full object-contain" />
                </div>
                <div class="flex flex-col gap-2.5 text-center mb-[43px]">
                    <h2 class="text-[26px] font-bold text-[#0C2828]">
                        {{ settings.main_card.title[currentLang] ?? '' }}
                    </h2>
                    <span class="text-[15px] font-medium text-[#0C2828]">
                        {{ settings.main_card.description[currentLang] ?? '' }}
                    </span>
                </div>
                <div class="flex flex-col gap-[35px]">
                    <!-- Top Row - BOX 1 (Bottom to Top Gradient) -->
                    <div
                        class="relative h-[324px] w-full bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden">
                        <div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]"
                            style="
                                padding: 2.5px;
                                background: linear-gradient(to top, #DFEEEB, transparent);
                                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                -webkit-mask-composite: xor;
                                mask-composite: exclude;
                            ">
                        </div>
                        <div class="relative z-10 text-center py-8 px-11 flex items-center justify-center flex-col h-full">
                            <div class="w-32 h-32 mb-6 mx-auto">
                                <img :src="settings.top_card.icon" alt="Visa/Mastercard"
                                    class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ settings.top_card.title[currentLang] ?? '' }}</h3>
                            <p class="text-[#1E1E1E]/70">
                                {{ settings.top_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
                    <!-- Top Row - BOX 2 (Bottom to Top Gradient) -->
                    <div
                        class="relative h-[324px] w-full bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden">
                        <div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]"
                            style="
                                padding: 2.5px;
                                background: linear-gradient(to top, #DFEEEB, transparent);
                                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                -webkit-mask-composite: xor;
                                mask-composite: exclude;
                            ">
                        </div>
                        <div class="relative z-10 text-center py-8 px-11 flex items-center justify-center flex-col h-full">
                            <div class="w-32 h-32 mb-6 mx-auto">
                                <img :src="settings.middle_card.icon" alt="Payment By Invoice"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ settings.middle_card.title[currentLang] ?? '' }}</h3>
                            <p class="text-[#1E1E1E]/70">
                                {{ settings.middle_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
                    <!-- Bottom Row - BOX 3 (Top to Bottom Gradient) -->
                    <div 
                        class="relative h-[324px] w-full bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden">
                        <div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]"
                            style="
                                padding: 2.5px;
                                background: linear-gradient(to bottom, #DFEEEB, transparent);
                                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                -webkit-mask-composite: xor;
                                mask-composite: exclude;
                            ">
                        </div>
                        <div class="relative z-10 text-center py-8 px-11 flex items-center justify-center flex-col h-full">
                            <div class="w-32 h-32 mb-6 mx-auto">
                                <img :src="settings.bottom_card.icon" alt="Online Banking"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ settings.bottom_card.title[currentLang] ?? '' }}</h3>
                            <p class="text-[#1E1E1E]/70">
                                {{ settings.bottom_card.description[currentLang] ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <img src="/images/landing/mobile-ok-hand.png" alt="OK Hand"
                 class="absolute z-0 -top-[250px] -left-[16px] " />
        </section>
    </template>
    
    <style scoped>
    
    </style>
    