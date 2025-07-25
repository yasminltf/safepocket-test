<script setup>

import {inject, onMounted, ref} from "vue";
import TextInput from "@/Components/TextInput.vue";
import Icon from "@/Components/Icon.vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const email = ref('');
const message = ref('');
const subscriptionEmail = ref('');

const submitContactUs = () => {
    console.log(message+' '+email);
};

let enterTimeline;
let exitTimeline;

const zIndex = 5;
const element = '#final';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo(
        '.contactus-box-animate',
        {x: '-100%', opacity: 0},
        {x: 0, opacity: 1, duration: 2}
    );
    enterTimeline.fromTo(
        '.contactus-fields-wrapper-animate',
        {opacity: 0},
        {opacity: 1, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.heart-left-hand-animate',
        {left: '-100vh'},
        {
            left: () => {
                if (window.outerWidth <= 1279)
                    return '-29%';
                else
                    return '-18%';
            },
            display: 'block',
            duration: 2
        },
        '>'
    );
    enterTimeline.fromTo(
        '.heart-right-hand-animate',
        {right: '-100vh'},
        {
            right: () => {
                if (window.outerWidth <= 1279)
                    return '-29%';
                else
                    return '-18%';
            },
            display: 'block',
            duration: 2
        },
        '<'
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false}});

    exitTimeline.fromTo('#final', {opacity: 1}, {opacity: 0, duration: 2});
    exitTimeline.fromTo('#final', {zIndex: 5}, {zIndex: 0}, '>');

    return exitTimeline;
};

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             v-if="!isMobile"
             id="final"
             class="min-h-screen z-[5] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5]">
        <!-- Main Content -->
        <div class="container mx-auto px-4 pt-12 md:pt-20 pb-32">
            <div class="max-w-[1200px] mx-auto flex h-full items-center justify-between gap-8">
                <!-- Left Side - Contact Form -->
                <div class="md:col-span-6 contactus-fields-wrapper-animate">
                    <div class="bg-white/80 flex flex-col md:flex-row gap-6 backdrop-blur-md rounded-[48px] p-[clamp(12px,2vw,48px)] mb-[150px]">
                        <!-- Contact Info -->
                        <div class="flex flex-col gap-4">
                            <!-- Phone -->
                            <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                <div class="w-6 h-6 text-black flex items-center justify-center">
                                    <Icon name="Call-3" size="xl" />
                                </div>
                                <span class="text-[#1E1E1E] font-medium">+372 5550 6004</span>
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
                        <form @submit.prevent="submitContactUs" class="space-y-4 flex-1">
                            <input
                                type="email"
                                v-model="email"
                                :placeholder="lang.landing.contact.formEmailPlaceholder"
                                class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                            />
                            <textarea
                                :placeholder="lang.landing.contact.formMessagePlaceholder"
                                v-model="message"
                                rows="6"
                                class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60 resize-none"
                            ></textarea>
                            <button type="submit" class="w-full bg-[#22D15E] text-white rounded-2xl py-4 font-semibold hover:bg-[#1bb850] transition-colors">
                                {{ lang.landing.contact.sendButton }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Side - Contact Info -->
                <div class="md:col-span-6 mt-8 h-full md:mt-0 contactus-box-animate">
                    <div class="relative overflow-hidden bg-gradient-to-b from-[#51FFE2] to-[#51FFE2]/30 backdrop-blur-md rounded-t-full min-h-[calc(100vh-8rem)] flex flex-col items-center justify-start pt-12 text-center">
                        <h2 class="text-[clamp(36px,3.7vw,48px)] font-bold text-[#1E1E1E] mb-4">{{ lang.landing.contact.contactTitle }}</h2>
                        <p class="text-[#1E1E1E]/70 max-w-[80%] mb-8">
                            {{ lang.landing.contact.contactDescription }}
                        </p>
                        <div class="relative w-full overflow-hidden h-[400px]">
                            <img
                                src="/images/landing/hands-showing-heart-sign-left.png"
                                alt="Contact"
                                class="heart-left-hand-animate absolute hidden bottom-0"
                            />
                            <img
                                src="/images/landing/hands-showing-heart-sign-right.png"
                                alt="Contact"
                                class="heart-right-hand-animate absolute hidden bottom-0"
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
                <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row items-center justify-between gap-8 md:gap-0">
                    <!-- Left Side - Logo and Text -->
                    <div class="flex items-center gap-4 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:pr-8">
                        <img src="/images/logo.svg" alt="SafePocket" class="h-12" />
                        <div>
                            <div class="text-[#1E1E1E] font-bold text-xl">
                                {{ lang.landing.footer.safe }}<span class="text-[#22D15E]">{{ lang.landing.footer.pocket }}</span>
                            </div>
                            <div class="text-[#1E1E1E]/60 text-sm">
                                {{ lang.landing.footer.tagline }}
                            </div>
                        </div>
                    </div>

                    <!-- Middle - Newsletter -->
                    <div class="flex flex-col items-center gap-6 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:px-8">
                        <div class="relative">
                            <Label>
                                <span class="text-[#1E1E1E] font-semibold">{{ lang.landing.footer.newsletter }}</span>
                                <span class="text-[#1E1E1E]/60 text-sm ml-2">{{ lang.landing.footer.newsletterSubtext }}</span>
                            </Label>
                            <input
                                type="email"
                                :placeholder="lang.landing.footer.newsletterPlaceholder"
                                class="w-[300px] mt-2 border border-[#1E1E1E]/10 rounded-2xl pl-6 pr-32 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                            />
                            <button class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#FF9900] text-white rounded-xl px-6 py-2 font-semibold hover:bg-[#e68a00] transition-colors">
                                {{ lang.landing.footer.subscribe }}
                            </button>
                        </div>
                    </div>

                    <!-- Right Side - Links -->
                    <div class="flex items-center gap-6 px-8">
                        <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.support }}</a>
                        <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.terms }}</a>
                        <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.about }}</a>
                    </div>
                </div>

                <div class="h-[1px] my-6 bg-[#1E1E1E]/10 w-full"></div>
                <!-- Powered By -->
                <div class="text-center text-[#1E1E1E]/60 text-sm">
                    {{ lang.landing.footer.poweredBy }}
                </div>
            </div>
        </footer>
    </section>

    <section v-if="isMobile">
        <div class="bg-gradient-to-t pt-[51px] border border-solid border-[#00FFB73D] from-[#C5FFEF] rounded-tl-full rounded-tr-full rounded-bl-[500px] rounded-br-[500px] to-[#51FFE2] relative flex flex-col items-center text-center">
            <h2 class="text-[26px] font-bold text-[#0C2828]">
                {{ lang.landing.contact.contactTitle }}
            </h2>
            <span class="font-medium text-[15px] text-[#0C2828]">
                {{ lang.landing.contact.contactDescription }}
            </span>
            <div class="relative w-full md:w-[94%] overflow-hidden h-[400px]">
                <img
                    src="/images/landing/hands-showing-heart-sign-left.png"
                    alt="Contact"
                    class="absolute -left-[119px] md:left-0 -bottom-[63px] scale-[0.8] md:scale-100"
                />
                <img
                    src="/images/landing/hands-showing-heart-sign-right.png"
                    alt="Contact"
                    class="absolute -right-[109px] md:right-0 -bottom-[63px] scale-[0.8] md:scale-100"
                />
            </div>
        </div>
        <div class="bg-white/90 border w-full border-solid border-[#00FFB73D] rounded-[57px] px-5 py-[51px] backdrop-blur-[34px] flex flex-col gap-10">
            <div class="flex flex-col w-full gap-5">
                <span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <span class="flex items-center justify-center pr-[15px] border-r border-solid border-[#121212] mr-[11px]">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67288" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.3352 14.8038C17.9891 19.4564 19.0449 14.0738 22.0081 17.0349C24.8648 19.8909 25.2028 21.4793 22.8873 24.0815C22.4339 24.4459 19.5534 28.8293 9.43019 18.7089C-0.694234 8.58733 3.68667 5.70385 4.05112 5.25061C7.11598 2.95988 8.44373 3.88499 11.0984 6.12955C14.0616 9.09191 8.68126 10.1511 13.3352 14.8038Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </mask>
                            <g mask="url(#mask0_2037_67288)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="grow text-[20px] font-medium text-[#121212]">
                        +372 5550 6004
                    </span>
                </span>
                <span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <span class="flex items-center justify-center pr-[15px] border-r border-solid border-[#121212] mr-[11px]">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67292" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.89761 6.62262C4.43213 8.0254 3.737 10.367 3.737 14.3003C3.737 18.233 4.43212 20.5747 5.89763 21.9776C7.37445 23.3914 9.84845 24.0616 13.9731 24.0616C18.0978 24.0616 20.5718 23.3914 22.0486 21.9776C23.5141 20.5747 24.2092 18.233 24.2092 14.3003C24.2092 10.367 23.5141 8.0254 22.0486 6.62262C20.5718 5.209 18.0978 4.53906 13.9731 4.53906C9.84837 4.53906 7.3744 5.209 5.89761 6.62262ZM4.6875 5.35843C6.68293 3.44837 9.76452 2.78906 13.9731 2.78906C18.1817 2.78906 21.2633 3.44837 23.2587 5.35843C25.2655 7.27934 25.9592 10.2558 25.9592 14.3003C25.9592 18.3443 25.2655 21.3207 23.2587 23.2417C21.2633 25.152 18.1818 25.8116 13.9731 25.8116C9.76444 25.8116 6.68288 25.152 4.68748 23.2417C2.68077 21.3207 1.987 18.3443 1.987 14.3003C1.987 10.2558 2.68075 7.27934 4.6875 5.35843ZM19.7982 10.2986C20.1076 9.92752 20.6592 9.87739 21.0304 10.1867C21.4017 10.496 21.4519 11.0478 21.1425 11.419L20.4703 10.8589C21.1425 11.419 21.1427 11.4189 21.1425 11.419L21.1382 11.4242L21.1285 11.4358L21.0931 11.4774C21.0627 11.5131 21.0185 11.5644 20.962 11.6289C20.8489 11.7579 20.6856 11.9404 20.4816 12.1587C20.0745 12.5942 19.4998 13.1775 18.833 13.7635C18.1693 14.3468 17.3953 14.9496 16.5895 15.4108C15.7976 15.864 14.8924 16.2287 13.9861 16.2287C13.0806 16.2287 12.1733 15.8643 11.3785 15.4117C10.5693 14.951 9.79054 14.3488 9.1218 13.7659C8.44994 13.1802 7.87018 12.5972 7.45922 12.1619C7.25322 11.9437 7.08835 11.7612 6.97413 11.6323C6.91699 11.5679 6.87244 11.5167 6.84168 11.481L6.80599 11.4394L6.79615 11.4279L6.79237 11.4234C6.79224 11.4232 6.7918 11.4227 7.46095 10.8589L6.79237 11.4234C6.48099 11.0538 6.52759 10.5012 6.89715 10.1898C7.26664 9.87844 7.81853 9.92554 8.12994 10.2949C8.12992 10.2949 8.12996 10.295 8.12994 10.2949L8.13125 10.2965L8.1378 10.3042L8.16662 10.3378C8.19266 10.3679 8.23216 10.4133 8.28392 10.4718C8.3875 10.5887 8.53989 10.7574 8.73172 10.9605C9.11641 11.368 9.65456 11.9087 10.2717 12.4467C10.892 12.9874 11.5734 13.5089 12.2444 13.891C12.9297 14.2812 13.5226 14.4787 13.9861 14.4787C14.4494 14.4787 15.0395 14.2815 15.7202 13.8919C16.3869 13.5104 17.0629 12.9894 17.6778 12.449C18.2896 11.9114 18.8224 11.371 19.2031 10.9637C19.393 10.7606 19.5437 10.592 19.6461 10.4752C19.6973 10.4168 19.7363 10.3715 19.762 10.3413L19.7905 10.3078L19.7969 10.3002L19.7982 10.2986Z" fill="#717375"/>
                            </mask>
                            <g mask="url(#mask0_2037_67292)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="grow text-[20px] font-medium text-[#121212]">
                        info@safepocket.com
                    </span>
                </span>
                <span class="w-full flex rounded-[10px] items-center justify-center gap-[50px] py-5 px-[30px] border border-solid border-[#E6E7EA]">
                    <span class="flex items-center justify-center">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67297" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.18793 6.52454C4.76113 7.95134 4.08331 10.3385 4.08331 14.3366C4.08331 18.3346 4.76113 20.7218 6.18793 22.1486C7.61473 23.5754 10.0019 24.2533 14 24.2533C17.998 24.2533 20.3852 23.5754 21.812 22.1486C23.2388 20.7218 23.9166 18.3346 23.9166 14.3366C23.9166 10.3385 23.2388 7.95134 21.812 6.52454C20.3852 5.09773 17.998 4.41992 14 4.41992C10.0019 4.41992 7.61473 5.09773 6.18793 6.52454ZM4.95049 5.2871C6.89623 3.34136 9.90486 2.66992 14 2.66992C18.0951 2.66992 21.1037 3.34136 23.0495 5.2871C24.9952 7.23284 25.6666 10.2415 25.6666 14.3366C25.6666 18.4317 24.9952 21.4403 23.0495 23.3861C21.1037 25.3318 18.0951 26.0033 14 26.0033C9.90486 26.0033 6.89623 25.3318 4.95049 23.3861C3.00475 21.4403 2.33331 18.4317 2.33331 14.3366C2.33331 10.2415 3.00475 7.23284 4.95049 5.2871Z" fill="#717375"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.9999 11.1395C12.2345 11.1395 10.8033 12.5707 10.8033 14.3362C10.8033 16.1017 12.2345 17.5329 13.9999 17.5329C15.7654 17.5329 17.1966 16.1017 17.1966 14.3362C17.1966 12.5707 15.7654 11.1395 13.9999 11.1395ZM9.05327 14.3362C9.05327 11.6042 11.268 9.38953 13.9999 9.38953C16.7319 9.38953 18.9466 11.6042 18.9466 14.3362C18.9466 17.0682 16.7319 19.2829 13.9999 19.2829C11.268 19.2829 9.05327 17.0682 9.05327 14.3362Z" fill="#717375"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M19.8763 8.22885C19.7313 8.22885 19.6138 8.34635 19.6138 8.49134C19.6138 8.63634 19.7313 8.75385 19.8763 8.75385C20.0212 8.75385 20.1387 8.63634 20.1387 8.49134C20.1387 8.34635 20.0212 8.22885 19.8763 8.22885ZM18.7388 8.49134C18.7388 7.86314 19.248 7.35385 19.8763 7.35385C20.5045 7.35385 21.0137 7.86314 21.0137 8.49134C21.0137 9.11955 20.5045 9.62885 19.8763 9.62885C19.248 9.62885 18.7388 9.11955 18.7388 8.49134Z" fill="#717375"/>
                            </mask>
                            <g mask="url(#mask0_2037_67297)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="flex items-center justify-center">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67299" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7241 2.66992H24.5496L16.0859 12.263L24.6541 23.5652C25.0843 24.1327 24.6792 24.947 23.9676 24.947C20.963 24.947 18.1317 23.5399 16.3174 21.1448L12.7068 16.3785L5.56538 24.41V24.9653H2.7298L11.6296 14.9564L3.38175 4.06859C2.95235 3.50175 3.35601 2.68701 4.0684 2.68701C7.06573 2.68701 9.89021 4.09016 11.7009 6.47871L15.0074 10.8403L21.7241 3.22733V2.66992ZM17.6845 20.1093L5.96088 4.63307C7.68695 5.06116 9.23724 6.06767 10.3343 7.51477L22.0746 23.0014C20.3416 22.5726 18.7852 21.5623 17.6845 20.1093Z" fill="#717375"/>
                            </mask>
                            <g mask="url(#mask0_2037_67299)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="flex items-center justify-center">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67301" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path d="M18.0568 11.2133C19.1034 11.2069 19.9552 12.0535 19.9552 13.1001V13.9426C19.9552 14.9904 19.1058 15.8399 18.0579 15.8399V15.8399C17.01 15.8399 16.1606 16.6893 16.1606 17.7372L16.1606 23.9154C16.1606 24.5844 15.6183 25.1268 14.9493 25.1268H12.4502C11.7827 25.1268 11.2415 24.5857 11.2415 23.9181L11.2415 17.5481C11.2415 16.616 10.4858 15.8603 9.55369 15.8604V15.8604C8.62156 15.8604 7.86591 15.1048 7.86591 14.1726V12.9022C7.86591 11.978 8.61516 11.2287 9.53944 11.2287V11.2287C10.4637 11.2286 11.213 10.4793 11.213 9.55507V8.04361C11.1789 7.4356 11.2735 6.82726 11.4907 6.25832C11.7078 5.68939 12.0425 5.17267 12.473 4.74194C13.3921 3.92767 14.5952 3.50849 15.8213 3.57527H18.0892C19.2136 3.57527 20.1251 4.48673 20.1251 5.61107L20.1251 6.03688C20.1251 6.92606 19.4042 7.64688 18.5151 7.64688V7.64688C17.9416 7.60089 17.3722 7.75443 16.9017 8.07777C16.7838 8.15876 16.6789 8.25783 16.5932 8.37229C16.4536 8.55856 16.344 8.76601 16.2688 8.98718C16.1704 9.27627 16.1328 9.58258 16.1584 9.88688V9.88688C16.1584 10.6246 16.7588 11.2213 17.4965 11.2168L18.0568 11.2133Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </mask>
                            <g mask="url(#mask0_2037_67301)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                    <span class="flex items-center justify-center">
                        <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2037_67303" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29">
                            <path d="M14 26.0033C20.4433 26.0033 25.6667 20.7799 25.6667 14.3366C25.6667 7.89327 20.4433 2.66992 14 2.66992C7.55669 2.66992 2.33334 7.89327 2.33334 14.3366C2.33334 16.0999 2.72455 17.7719 3.4249 19.2705L2.55633 24.6277C2.44681 25.3032 3.03285 25.8867 3.70784 25.7742L9.01813 24.8891C10.5289 25.6036 12.2178 26.0033 14 26.0033Z" stroke="#717375" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="round"/>
                            <path d="M18.6666 17.9662V17.4573C18.6666 16.8252 18.2818 16.2567 17.6949 16.0219L17.1506 15.8042C16.5421 15.5608 15.8486 15.8245 15.5555 16.4107C15.5555 16.4107 14.2592 16.1514 13.2222 15.1144C12.1852 14.0773 11.9259 12.781 11.9259 12.781C12.5121 12.4879 12.7757 11.7945 12.5323 11.186L12.3146 10.6417C12.0799 10.0548 11.5114 9.66992 10.8793 9.66992H10.3704C9.79761 9.66992 9.33331 10.1342 9.33331 10.707C9.33331 15.2889 13.0477 19.0033 17.6296 19.0033C18.2023 19.0033 18.6666 18.539 18.6666 17.9662Z" fill="#717375"/>
                            </mask>
                            <g mask="url(#mask0_2037_67303)">
                            <rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020"/>
                            </g>
                        </svg>
                    </span>
                </span>
            </div>
            <form @submit.prevent="submitContactUs" class="flex w-full flex-col gap-[25px]">
                <span class="w-full border border-solid border-[#E6E7EA] rounded-3xl px-6 py-4">
                    <input :placeholder="lang.landing.footer.newsletterPlaceholder"
                           v-model="email"
                           class="w-full focus-visible:border-none focus:border-none text-[#949494] border-none grow font-medium text-[14px]" />
                </span>
                <span class="w-full border border-solid border-[#E6E7EA] rounded-3xl px-6 py-4">
                    <textarea
                        :placeholder="lang.landing.contact.formMessagePlaceholder"
                        v-model="message"
                        rows="6"
                        class="w-full border-none rounded-3xl text-[#949494] grow font-medium text-[14px] placeholder-[#1E1E1E]/60 resize-none"
                    ></textarea>
                </span>
                <button class="w-full text-center h-[55px] flex justify-center items-center rounded-[10px] bg-[#22D15E] text-white text-[14px] font-bold" type="submit">
                    {{ lang.landing.contact.sendButton }}
                </button>
            </form>
        </div>
        <div class="py-[30px] px-5 flex flex-col gap-[30px] w-full">
            <div class="flex flex-col gap-5 w-full">
                <div class="flex flex-col gap-2.5 w-full items-start">
                    <span class="flex items-center justify-center">
                        <img src="/images/logo.svg" alt="SafePocket" class="h-12" />
                    </span>
                    <span class="text-[17px] font-bold text-black">
                        <span class="text-ex-success">SAFE</span>POCKET
                    </span>
                    <span class="text-[12px] font-medium text-black">
                        Have a Safe Transaction
                    </span>
                </div>
                <div class="flex flex-col gap-5 w-full">
                    <span class="flex items-center justify-start gap-2.5">
                        <span class="text-[16px] font-bold text-black">Newsletter</span>
                        <span class="text-[12px] font-medium text-black">No Spam. No Junk. No Joke.</span>
                    </span>
                    <form @submit.prevent class="flex items-center justify-between w-full gap-5">
                        <TextInput id="subscription-message" type="text" v-model="subscriptionEmail" :label="lang.landing.contact.formMessagePlaceholder" />
                        <button type="submit" class="flex w-[113px] h-[55px] items-center justify-center bg-[linear-gradient(0deg,#F4AB0B,#F4AB0B),linear-gradient(0deg,#F4970B,#F4970B)] rounded-[10px] text-white font-bold text-[14px]">{{ lang.landing.footer.subscribe }}</button>
                    </form>
                </div>
                <div class="flex items-center justify-start gap-5">
                    <a href="#" class="text-[12px] font-normal text-black">{{ lang.landing.footer.support }}</a>
                    <a href="#" class="text-[12px] font-normal text-black">{{ lang.landing.footer.terms }}</a>
                    <a href="#" class="text-[12px] font-normal text-black">{{ lang.landing.footer.about }}</a>
                </div>
            </div>
            <div class="flex items-end justify-center w-full font-medium text-[12px] text-black">
                {{ lang.landing.footer.poweredBy }}
            </div>
        </div>
    </section>
</template>

<style scoped>
input:focus-visible,
input:focus,
input:focus-within
{
    border: none !important;
    border-color: initial;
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
</style>
