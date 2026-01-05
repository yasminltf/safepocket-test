<script setup>

import {inject, ref, computed} from "vue";
import Icon from "@/Components/Icon.vue";
import { useForm } from '@inertiajs/vue3'

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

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
        footerSettings: {
            type: Object,
            required: true
        },
        reportIssueSettings: {
            type: Object,
            default: () => ({})
        }
    }
);

// Combine footer pages with report issue link and sort by position
const sortedFooterLinks = computed(() => {
    // Convert footer pages to array with type marker
    const pages = (props.footerPages || []).map((page, index) => ({
        type: 'page',
        slug: page.slug,
        label: page.label,
        position: page.position ?? index + 1
    }));

    // Add report issue link if enabled
    if (props.reportIssueSettings?.enabled) {
        pages.push({
            type: 'reportIssue',
            label: props.reportIssueSettings?.label || {},
            position: props.reportIssueSettings?.position ?? 999
        });
    }

    // Sort by position
    return pages.sort((a, b) => (a.position || 999) - (b.position || 999));
});

const subscriptionEmail = ref('');
const sendButtonText = ref('Send');
const successMessage = ref('');

const shouldDisable = ref(false);
const emailError = ref(null);

const form = useForm(
    {
        email: '',
        message: '',
    }
);

const validateEmail = (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(email)) {
        return lang?.value?.landing?.contact?.validationEmailInvalid || 'Please enter a valid email address.';
    }

    const parts = email.split('@');
    if (parts.length === 2) {
        const domain = parts[1];
        if (domain.length > 10) {
            return lang?.value?.landing?.contact?.validationDomainTooLong || 'Email domain is too long.';
        }
    }

    return null;
};

const isFormInvalid = computed(() => {
    if (shouldDisable.value) {
        return true;
    }

    if (!form.message) {
        return true;
    }

    if (!form.email) {
        emailError.value = null;
        return true;
    }

    const validationResult = validateEmail(form.email);
    emailError.value = validationResult;

    return validationResult !== null;
});

const submitContactUs = async () => {

    if (isFormInvalid.value) {

        return;
    }

    sendButtonText.value = 'Sending...';
    shouldDisable.value = true;

    try {
        await form.post('/contactus-message/send', {
            onSuccess: () => {
                sendButtonText.value = 'Message sent successfully!';
                shouldDisable.value = false;
                form.reset();
                emailError.value = null;
            },
            onError: () => {
                sendButtonText.value = 'Error 500!';
                shouldDisable.value = true;
            },
        });
    } catch (error) {
        sendButtonText.value = 'Error 500!';
        shouldDisable.value = true;
    }

    setTimeout(() => {
        sendButtonText.value = 'Send';
        shouldDisable.value = false;
    }, 3000);
};

let enterTimeline;
let exitTimeline;

const zIndex = 5;
const element = '#final';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    // Ensure Final is fully visible (no fading)
    enterTimeline.set('#final', {opacity: 1, zIndex: 5}, 0);
    
    enterTimeline.fromTo(
        '.contactus-box-animate',
        {x: '-30%'},
        {x: 0, duration: 1},
        0
    );
    enterTimeline.fromTo(
        '.contactus-fields-wrapper-animate',
        {y: '20%'},
        {y: 0, duration: 1},
        0.1
    );
    enterTimeline.fromTo(
        '.heart-left-hand-animate',
        {left: '-50vh'},
        {
            left: 0,
            display: 'block',
            duration: 1
        },
        0.3
    );
    enterTimeline.fromTo(
        '.heart-right-hand-animate',
        {right: '-50vh'},
        {
            right: 0,
            display: 'block',
            duration: 1
        },
        0.3
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false}});

    // Final section doesn't need aggressive exit since it's the last
    exitTimeline.to('#final', {opacity: 0, duration: 0.5}, 0);
    exitTimeline.set('#final', {zIndex: 0}, '>');

    return exitTimeline;
};

const screenHeight = computed(() => {
    return typeof window !== 'undefined' ? window.screen.height : 1080;
});

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             v-if="!isMobile"
             id="final"
             class="min-h-screen z-[5] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5]">
        <!-- Main Content -->
        <div class="container mx-auto px-4  md:pt-20 pb-32">
            <div class="max-w-[1200px] mx-auto flex flex-col lg:flex-row h-full items-center justify-between gap-8 final-section-content-scale">
                <!-- Left Side - Contact Form -->
                <div class="lg:col-span-7 contactus-fields-wrapper-animate">
                    <div class="lg:grid grid-cols-2 gap-8 bg-[#F4FFFC] backdrop-blur-md rounded-[48px] p-[clamp(12px,2vw,48px)] mb-[150px] relative fading-true-border">
                       
                        <!-- Contact Info -->
                        <div class="flex flex-col gap-4 contactus-address-fields-desktop">
                            <!-- Phone -->
                            <div class="flex md:w-full items-center gap-3 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]">
                                <div class="w-6 h-6 text-[#22D15E] flex items-center justify-center pr-4 border-r-2 border-[#F2F3F3]">
                                    <Icon name="Call-3" size="xl" />
                                </div>
                                <span class="text-[#1E1E1E] font-medium">{{ settings.phone_number }}</span>
                            </div>

                            <!-- Email -->
                            <div class="flex md:w-full items-center gap-3 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]">
                                <div class="w-6 h-6 text-[#22D15E] flex items-center justify-center pr-4 border-r-2 border-[#F2F3F3]">
                                    <Icon name="Message-3" size="xl" />
                                </div>
                                <span class="text-[#1E1E1E] font-medium">{{ settings.email }}</span>
                            </div>

                            <!-- Address -->
                            <div class="flex items-center gap-3 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]">
                                <div class="flex items-center justify-center border-r-2 border-[#F2F3F3]">
                                <svg
                                    class="w-6 h-6 text-[#22D15E] mr-1"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                    d="M11.9989 13.4295C13.722 13.4295 15.1189 12.0326 15.1189 10.3095C15.1189 8.58633 13.722 7.18945 11.9989 7.18945C10.2758 7.18945 8.87891 8.58633 8.87891 10.3095C8.87891 12.0326 10.2758 13.4295 11.9989 13.4295Z"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    />
                                    <path
                                    d="M3.62166 8.49C5.59166 -0.169998 18.4217 -0.159997 20.3817 8.5C21.5317 13.58 18.3717 17.88 15.6017 20.54C13.5917 22.48 10.4117 22.48 8.39166 20.54C5.63166 17.88 2.47166 13.57 3.62166 8.49Z"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    />
                                </svg>
                                </div>
                                <span class="text-[#1E1E1E] font-medium leading-[1.15]">{{ settings.address }}</span>
                            </div>

                            <!-- Social Media -->
                            <div class="flex items-center gap-6 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]">
                                <a v-for="(social, index) in settings.socials" :key="index" :href="social.link" class="w-6 h-6 flex justify-between text-[#22D15E] items-center hover:text-[#22D15E] transition-colors">
                                    <img :src="social.icon" alt="Social Icon" loading="lazy" class="w-6 h-6" />
                                </a>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <form @submit.prevent="submitContactUs" class="space-y-4 flex-1">
                            <input
                                type="email"
                                v-model="form.email"
                                :placeholder="lang?.landing?.contact?.formEmailPlaceholder"
                                class="text-[14px] w-full bg-[#F3FFFC] rounded-2xl px-6 py-4 text-[#949494] placeholder-[#949494]  border-2 border-[#D9E3E0]
                                focus:outline-none focus:ring-0 focus:border focus:border-white/20"
                                @input="emailError = null" />
                            <p v-if="emailError" class="text-red-500 text-sm mt-1 -mb-2 px-6">{{ emailError }}</p>

                            <textarea
                                :placeholder="lang?.landing?.contact?.formMessagePlaceholder"
                                v-model="form.message"
                                :rows="screenHeight <= 768 ? 2 : 4"
                                class="text-[14px] w-full bg-[#F3FFFC] rounded-2xl px-6 py-4 text-[#949494] placeholder-[#949494] resize-none border-2 border-[#D9E3E0]"
                            ></textarea>
                            <button :disabled="isFormInvalid" type="submit" class="w-full bg-[#22D15E] text-white rounded-2xl py-4 font-semibold hover:bg-[#1bb850] transition-colors">
                                {{ sendButtonText }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Side - Contact Info -->
                <div class="lg:col-span-5 mt-8 h-full md:mt-0 contactus-box-animate self-start">
                    <div class="lg:w-[440px] relative overflow-hidden bg-gradient-to-b from-[#96FFE1]/95 via-white/20 via-60% to-white/20 shadow-sm backdrop-blur-md rounded-t-full xl:min-h-[calc(100vh-8rem)] flex flex-col items-center justify-start pt-12 text-center">
                        <h2 class="text-[clamp(36px,3.7vw,48px)] font-bold text-[#1E1E1E] mb-4 w-[80%] leading-[56px]">{{ settings.title[currentLang] ?? '' }}</h2>
                        <p class="text-[#1E1E1E]/70 max-w-[77%] mb-8 text-justify" v-html="settings.description[currentLang] ?? ''">
                        </p>
                        <div class="relative w-full overflow-hidden h-[400px] md:h-[370px] desktop-hands">
                            <img
                                src="/images/landing/hands-showing-heart-sign-left.webp"
                                alt="Contact"
                                loading="lazy"
                                class="heart-left-hand-animate absolute hidden bottom-0 w-[230px]"
                            />
                            <img
                                src="/images/landing/hands-showing-heart-sign-right.webp"
                                alt="Contact"
                                loading="lazy"
                                class="heart-right-hand-animate absolute hidden bottom-0 w-[220px]"
                            />
                            <div class="w-full h-full bottom-0 opacity-30 absolute bg-[#51FFE2]/30"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="absolute bottom-0 left-0 right-0 backdrop-blur-xl pb-2.5 z-10">
            <div class="container mx-auto px-4">
                <div class="mx-auto flex flex-col md:flex-row items-center justify-center gap-8 md:gap-0">
                    <!-- Left Side - Logo and Text -->
                    <div class="flex items-center gap-4 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:pr-8">
                        <img src="/images/logo.svg" alt="SafePocket" loading="lazy" class="h-12" />
                        <div>
                            <div class="text-[#1E1E1E] font-bold text-xl">
                                {{ lang?.landing?.footer?.safe }}<span class="text-[#22D15E]">{{ lang?.landing?.footer?.pocket }}</span>
                            </div>
                            <div class="text-[#1E1E1E]/60 text-sm">
                                {{ lang?.landing?.footer?.tagline }}
                            </div>
                        </div>
                    </div>

                    <!-- Middle - Newsletter -->
<!--                    <div class="flex flex-col items-center gap-6 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:px-8">-->
<!--                        <div class="relative">-->
<!--                            <div>-->
<!--                                <span class="text-[#1E1E1E] font-semibold">{{ lang.landing.footer.newsletter }}</span>-->
<!--                                <span class="text-[#1E1E1E]/60 text-sm ml-2">{{ lang.landing.footer.newsletterSubtext }}</span>-->
<!--                            </div>-->
<!--                            <div class="flex items-center justify-between">-->
<!--                                <input-->
<!--                                    type="email"-->
<!--                                    :placeholder="lang.landing.footer.newsletterPlaceholder"-->
<!--                                    class="w-[300px] mt-2 border border-[#1E1E1E]/10 rounded-2xl pl-6 pr-32 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"-->
<!--                                />-->
<!--                                <button class="bg-[#FF9900] text-white ml-[30px] rounded-xl px-6 py-2 font-semibold hover:bg-[#e68a00] transition-colors">-->
<!--                                  {{ lang.landing.footer.subscribe }}-->
<!--                                </button>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->

                    <!-- Right Side - Links -->
                    <div class="flex items-center gap-6 px-8 flex-wrap">
                        <template v-for="link in sortedFooterLinks" :key="link.type === 'page' ? link.slug : 'report-issue'">
                            <a  v-if="link.type === 'page'"
                                :href="route('page', {slug: link.slug})"
                                class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">
                              {{ link.label[currentLang] ?? '' }}
                            </a>
                            <a  v-else
                                :href="route('report-problem.index')"
                                class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">
                              {{ link.label?.[currentLang] ?? lang?.reportIssue?.footerLabel ?? 'Report an Issue' }}
                            </a>
                        </template>
                    </div>
                </div>

                <div class="h-[1px] mt-6 bg-[#1E1E1E]/10 w-full"></div>
                <div class="flex items-center justify-center my-2.5 gap-4 pb-4 md:pb-0 md:px-8">
                    <img v-for="(paymentLogo, index) in props.footerSettings.payments" :key="index"
                         :src="paymentLogo.image" alt="SafePocket" loading="lazy" 
                         width="150" height="150"
                         class="h-9 w-auto" />
                </div>
                <!-- Powered By -->
                <div class="text-center text-[#1E1E1E]/60 text-sm">
                    {{ lang?.landing?.footer?.poweredBy }}
                </div>
            </div>
        </footer>
    </section>

    <section v-if="isMobile" id="final">
        <div class="bg-gradient-to-b pt-[51px] border border-solid border-[#00FFB73D] from-[#96FFE1]/95 via-white/20 via-60% to-white/20 rounded-tl-full rounded-tr-full rounded-bl-[500px] rounded-br-[500px] relative flex flex-col items-center text-center">
            <h2 class="text-[26px] font-bold text-[#0C2828]">
                {{ settings.title[currentLang] ?? '' }}
            </h2>
            <span class="font-medium text-lg w-[78%] md:w-[65%]  mt-4 px-3 lg:w-full lg:px-[30px] text-[#0C2828]/80">
                {{ settings.description[currentLang] ?? '' }}
                
            </span>
            <div class="relative w-full md:w-[86%] lg:w-[94%] overflow-hidden h-[400px]">
                <img
                    src="/images/landing/hands-showing-heart-sign-left.webp"
                    alt="Contact"
                    loading="lazy"
                    class="absolute left-0 bottom-0 w-[51%]"
                />
                <img
                    src="/images/landing/hands-showing-heart-sign-right.webp"
                    alt="Contact"
                    loading="lazy"
                    class="absolute right-0 bottom-0 w-[49.5%]"
                />
            </div>
        </div>
        <div class="bg-white/90 border w-full border-solid border-[#00FFB73D] rounded-[57px] px-5 py-[51px] backdrop-blur-[34px] flex flex-col gap-10">
            <div class="flex flex-col w-full gap-5">
                <span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <span class="flex items-center justify-center pr-[15px] w-[40px] border-r border-solid border-[#121212] mr-[11px]">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67288" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.3352 14.8038C17.9891 19.4564 19.0449 14.0738 22.0081 17.0349C24.8648 19.8909 25.2028 21.4793 22.8873 24.0815C22.4339 24.4459 19.5534 28.8293 9.43019 18.7089C-0.694234 8.58733 3.68667 5.70385 4.05112 5.25061C7.11598 2.95988 8.44373 3.88499 11.0984 6.12955C14.0616 9.09191 8.68126 10.1511 13.3352 14.8038Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </mask>
                            <g mask="url(#mask0_2037_67288)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="grow text-[14px] font-medium text-[#121212]">
                        {{ settings.phone_number }}
                    </span>
                </span>
                <span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <span class="flex items-center justify-center pr-[15px] w-[40px] border-r border-solid border-[#121212] mr-[11px]">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67292" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.89761 6.62262C4.43213 8.0254 3.737 10.367 3.737 14.3003C3.737 18.233 4.43212 20.5747 5.89763 21.9776C7.37445 23.3914 9.84845 24.0616 13.9731 24.0616C18.0978 24.0616 20.5718 23.3914 22.0486 21.9776C23.5141 20.5747 24.2092 18.233 24.2092 14.3003C24.2092 10.367 23.5141 8.0254 22.0486 6.62262C20.5718 5.209 18.0978 4.53906 13.9731 4.53906C9.84837 4.53906 7.3744 5.209 5.89761 6.62262ZM4.6875 5.35843C6.68293 3.44837 9.76452 2.78906 13.9731 2.78906C18.1817 2.78906 21.2633 3.44837 23.2587 5.35843C25.2655 7.27934 25.9592 10.2558 25.9592 14.3003C25.9592 18.3443 25.2655 21.3207 23.2587 23.2417C21.2633 25.152 18.1818 25.8116 13.9731 25.8116C9.76444 25.8116 6.68288 25.152 4.68748 23.2417C2.68077 21.3207 1.987 18.3443 1.987 14.3003C1.987 10.2558 2.68075 7.27934 4.6875 5.35843ZM19.7982 10.2986C20.1076 9.92752 20.6592 9.87739 21.0304 10.1867C21.4017 10.496 21.4519 11.0478 21.1425 11.419L20.4703 10.8589C21.1425 11.419 21.1427 11.4189 21.1425 11.419L21.1382 11.4242L21.1285 11.4358L21.0931 11.4774C21.0627 11.5131 21.0185 11.5644 20.962 11.6289C20.8489 11.7579 20.6856 11.9404 20.4816 12.1587C20.0745 12.5942 19.4998 13.1775 18.833 13.7635C18.1693 14.3468 17.3953 14.9496 16.5895 15.4108C15.7976 15.864 14.8924 16.2287 13.9861 16.2287C13.0806 16.2287 12.1733 15.8643 11.3785 15.4117C10.5693 14.951 9.79054 14.3488 9.1218 13.7659C8.44994 13.1802 7.87018 12.5972 7.45922 12.1619C7.25322 11.9437 7.08835 11.7612 6.97413 11.6323C6.91699 11.5679 6.87244 11.5167 6.84168 11.481L6.80599 11.4394L6.79615 11.4279L6.79237 11.4234C6.79224 11.4232 6.7918 11.4227 7.46095 10.8589L6.79237 11.4234C6.48099 11.0538 6.52759 10.5012 6.89715 10.1898C7.26664 9.87844 7.81853 9.92554 8.12994 10.2949C8.12992 10.2949 8.12996 10.295 8.12994 10.2949L8.13125 10.2965L8.1378 10.3042L8.16662 10.3378C8.19266 10.3679 8.23216 10.4133 8.28392 10.4718C8.3875 10.5887 8.53989 10.7574 8.73172 10.9605C9.11641 11.368 9.65456 11.9087 10.2717 12.4467C10.892 12.9874 11.5734 13.5089 12.2444 13.891C12.9297 14.2812 13.5226 14.4787 13.9861 14.4787C14.4494 14.4787 15.0395 14.2815 15.7202 13.8919C16.3869 13.5104 17.0629 12.9894 17.6778 12.449C18.2896 11.9114 18.8224 11.371 19.2031 10.9637C19.393 10.7606 19.5437 10.592 19.6461 10.4752C19.6973 10.4168 19.7363 10.3715 19.762 10.3413L19.7905 10.3078L19.7969 10.3002L19.7982 10.2986Z" fill="#717375"/>
                            </mask>
                            <g mask="url(#mask0_2037_67292)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="grow text-[14px] font-medium text-[#121212]">
                        {{ settings.email }}
                    </span>
                </span>
                <span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <span class="flex items-center justify-center pr-[15px] w-[40px] border-r border-solid border-[#121212] mr-[11px]">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.9989 13.4295C13.722 13.4295 15.1189 12.0326 15.1189 10.3095C15.1189 8.58633 13.722 7.18945 11.9989 7.18945C10.2758 7.18945 8.87891 8.58633 8.87891 10.3095C8.87891 12.0326 10.2758 13.4295 11.9989 13.4295Z" stroke="#000000" stroke-width="1.5"/>
                            <path d="M3.62166 8.49C5.59166 -0.169998 18.4217 -0.159997 20.3817 8.5C21.5317 13.58 18.3717 17.88 15.6017 20.54C13.5917 22.48 10.4117 22.48 8.39166 20.54C5.63166 17.88 2.47166 13.57 3.62166 8.49Z" stroke="#000000" stroke-width="1.5"/>
                        </svg>
                    </span>
                    <span class="grow text-[14px] font-medium text-[#121212]">
                        {{ settings.address }}
                    </span>
                </span>
                <span class="w-full flex rounded-[10px] items-center justify-center gap-[50px] py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <a v-for="(social, index) in settings.socials" :key="index" :href="social.link" class="flex items-center justify-center">
                        <img :src="social.icon" alt="Social Icon" loading="lazy" class="w-6 h-6" />
                    </a>
                </span>
            </div>
            <form @submit.prevent="submitContactUs" class="flex w-full flex-col gap-[25px]">
                <span class="w-full border border-solid border-[#E6E7EA] rounded-3xl px-6 py-4">
                    <input :placeholder="lang?.landing?.contact?.formEmailPlaceholder" v-model="form.email"
                           class="w-full focus-visible:border-none focus:border-none text-[#949494] border-none grow font-medium text-[14px]"
                           @input="emailError = null" />
                </span>
                <p v-if="emailError" class="text-red-500 text-sm mt-1 -mb-2 px-6">{{ emailError }}</p>
                <span class="w-full border border-solid border-[#E6E7EA] rounded-3xl px-6 py-4">
                    <textarea
                        :placeholder="lang?.landing?.contact?.formMessagePlaceholder"
                        v-model="form.message"
                        rows="6"
                        class="w-full border-none rounded-3xl text-[#949494] grow font-medium text-[14px] placeholder-[#1E1E1E]/60 resize-none"
                    ></textarea>
                </span>
                            <button :disabled="isFormInvalid" class="w-full text-center h-[55px] flex justify-center items-center rounded-[10px] bg-[#22D15E] text-white text-[14px] font-bold" type="submit">
                                {{ sendButtonText }}
                            </button>
            </form>
        </div>
        <div class="py-[30px] px-5 flex flex-col gap-[30px] w-full">
            <div class="flex flex-col gap-5 w-full">
                <div class="flex flex-col gap-2.5 w-full items-start">
                    <span class="flex items-center justify-center">
                        <img src="/images/logo.svg" alt="SafePocket" loading="lazy" class="h-12" />
                    </span>
                    <span class="text-[17px] font-bold text-black">
                        <span class="text-ex-success">SAFE</span>POCKET
                    </span>
                    <span class="text-[12px] font-medium text-black">
                        Have a Safe Transaction
                    </span>
                </div>

<!--                <div class="flex flex-col gap-5 w-full">-->
<!--                    <span class="flex items-center justify-start gap-2.5">-->
<!--                        <span class="text-[16px] font-bold text-black">Newsletter</span>-->
<!--                        <span class="text-[12px] font-medium text-black">No Spam. No Junk. No Joke.</span>-->
<!--                    </span>-->
<!--                    <form @submit.prevent class="flex items-center justify-between w-full gap-5">-->
<!--                        <TextInput id="subscription-message" type="text" v-model="subscriptionEmail" :label="lang.landing.contact.formMessagePlaceholder" />-->
<!--                        <button type="submit" class="flex w-[113px] h-[55px] items-center justify-center bg-[linear-gradient(0deg,#F4AB0B,#F4AB0B),linear-gradient(0deg,#F4970B,#F4970B)] rounded-[10px] text-white font-bold text-[14px]">{{ lang.landing.footer.subscribe }}</button>-->
<!--                    </form>-->
<!--                </div>-->
                <div class="flex items-center justify-start gap-5 flex-wrap">
                    <template v-for="link in sortedFooterLinks" :key="link.type === 'page' ? link.slug : 'report-issue'">
                        <a  v-if="link.type === 'page'"
                            :href="route('page', {slug: link.slug})"
                            class="text-[12px] font-normal text-black">
                          {{ link.label[currentLang] ?? '' }}
                        </a>
                        <a  v-else
                            :href="route('report-problem.index')"
                            class="text-[12px] font-normal text-black">
                          {{ link.label?.[currentLang] ?? lang?.reportIssue?.footerLabel ?? 'Report an Issue' }}
                        </a>
                    </template>
                </div>
            </div>
            <div class="flex gap-2.5 w-full items-start flex-wrap">
                <span v-for="(paymentLogo, index) in props.footerSettings.payments" :key="index"
                      class="flex items-center justify-center">
                    <img :src="paymentLogo.image" alt="SafePocket" loading="lazy" 
                         width="150" height="150"
                         class="h-9 w-auto" />
                </span>
            </div>
            <div class="flex items-end justify-center w-full font-medium text-[12px] text-black">
                {{ lang?.landing?.footer?.poweredBy }}
            </div>
        </div>
    </section>
</template>

<style scoped>
input:focus-visible,
input:focus,
input:focus-within,
textarea:focus-visible,
textarea:focus,
textarea:focus-within
{
    border: none unset !important;
    outline: unset !important;
    box-shadow: none;
}

#subscription-message input
{
    border-color: #E6E7EA;
}

#subscription-message input
{
    background-color: transparent;
}

#subscription-message label
{
    background-color: #D0FFF3;
}

@media (max-width: 1280px)
{
    .final-section-content-scale
    {
        scale: 0.8;
        margin-top: -20px;
    }

    .contactus-address-fields-desktop
    {
        width: 100%;
    }

    .desktop-hands
    {
        margin-top: auto;
    }
}

@media (max-height: 768px) {
    .desktop-hands
    {
        height: 260px;
    }
}

.fading-true-border {
  /* The parent must be relative and have the correct background color 
    and border-radius to serve as the canvas. 
    It must NOT have a border property itself.
  */
  position: relative;
  z-index: 1; /* Keep content layered above the border effect */
}

.fading-true-border::before {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;

  background: linear-gradient(
    to bottom,
    rgba(40, 152, 140, 0.1),
    rgba(217, 227, 224, 0) 100% 
  );
  
  border-radius: 48px;
  
  -webkit-mask: 
    linear-gradient(#fff 0 0) content-box,
    linear-gradient(#fff 0 0);
  mask: 
    linear-gradient(#fff 0 0) content-box,
    linear-gradient(#fff 0 0);

  -webkit-mask-composite: xor;
  mask-composite: exclude;
  -webkit-mask-clip: content-box, padding-box;
  mask-clip: content-box, padding-box;
  padding: 2px;
  z-index: -1; 
}


</style>
