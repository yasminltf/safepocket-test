<script setup>

import {inject, ref, Teleport} from "vue";
import {Link} from "@inertiajs/vue3";
import Icon from "@/Components/Icon.vue";

const props = defineProps(
    {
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

const lang = inject('lang');
const currentLang = inject('currentLanguage');

const isMobileMenuOpen = ref(false);

const emit = defineEmits(['changeLang', 'jumpToSection', 'mobileMenuClick']);

const flagMap = {
    en: 'us-flag.svg',
    et: 'et-flag.svg',
    ru: 'ru-flag.svg',
    lv: 'lv-flag.svg',
    lt: 'lt-flag.svg',
};

function capitalize(str) {
  if (!str) return "";
  return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}

const active = ref('signin')

</script>

<template>
    <div id="lang-selector-dropdown" class="cursor-pointer z-[9999999999999999999] hidden md:block fixed right-[20px] top-[125px] p-[15px] bg-[#0B2526]/30 text-white px-5 py-4 rounded-bl-[15px] rounded-tl-[15px] font-mono font-semibold">
        <div class="relative flex items-center justify-center gap-x-2.5">
            <img
                :src="`/images/flags/${flagMap[currentLang]}`"
                :alt="`${lang.name} flag`"
                loading="eager"
                class="w-6 h-4 object-cover rounded-sm"
            />
            <span class="flex items-center justify-between text-[13px]">
                {{ languages[currentLang].name }}
            </span>
            <span class="flex items-center justify-between text-[13px]">
                <Icon name="chevron-down" class="text-white/60" />
            </span>
        </div>
        <div
            id="languages-dropdown-options"
            class="absolute hidden flex-col gap-y-2.5 bg-[#0B2526] text-white p-2.5 rounded-[7px] font-mono font-semibold" >
            <div
                v-for="(lang, code) in languages"
                :key="code"
                class="flex items-center gap-x-2 py-1.5 px-2 rounded-[5px] cursor-pointer transition"
                :class="[currentLang === code ? 'bg-[#2c62661c]' : 'hover:bg-[#2c62661c]']"
                @click="emit('changeLang', code)" >
                <!-- flags -->
                <img
                    :src="`/images/flags/${flagMap[code]}`"
                    loading="eager"
                    :alt="`${lang.name} flag`"
                    class="w-6 h-4 object-cover rounded-sm"
                />
                <!-- names-->
                <span class="text-[13px]">{{ lang.name }}</span>
            </div>
        </div>
    </div>

    <nav class="navigation fixed top-0 left-0 right-0 z-[100000000] pt-[42px] pb-[17px] max-lg:container mx-auto lg:mx-[50px] px-9 lg:px-0 flex items-center justify-between">
        <!-- Logo - Left Side on Mobile, Hidden on Desktop -->
        <div class="navigation-item flex lg:hidden items-center gap-2">
            <Link href="/" class="inline-flex items-center">
                <img src="/images/logo.svg" :alt="lang?.landing?.navigation?.logo" loading="eager" class="h-8"/>
                <div class="text-white font-bold min-[420px]:text-[3.5vw] logo-name text-[14px]">
                    {{ capitalize(lang?.landing?.footer?.safe) }}<span class="text-[#22D15E]">{{ capitalize(lang?.landing?.footer?.pocket) }}</span>
                </div>
            </Link>
        </div>

        <!-- Desktop Links -->
        <div class="hidden lg:flex items-center gap-6">
            <a @click.prevent="emit('jumpToSection', 0)" href="#hero" class="navigation-item text-white hover:!text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="navigation-item w-6 h-6 flex text-white items-center justify-center">
                        <Icon name="Home-2" size="xl" />
                    </div>
                    <span>{{ lang?.landing?.navigation?.home }}</span>
                </div>
            </a>
            <a @click.prevent="emit('jumpToSection', 1)" href="#transaction-path" class="navigation-item text-white hover:!text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex text-white items-center justify-center">
                        <Icon name="routing-2" size="xl" />
                    </div>
                    <span>{{ lang?.landing?.navigation?.transactionRoadmap }}</span>
                </div>
            </a>
            <a @click.prevent="emit('jumpToSection', 3)" href="#features" class="navigation-item text-white hover:!text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex text-white items-center justify-center">
                        <Icon name="star-6" size="xl" />
                    </div>
                    <span>{{ lang?.landing?.navigation?.features }}</span>
                </div>
            </a>
        </div>

        <!-- Center Logo - Desktop Only -->
        <div class="navigation-item hidden lg:flex items-center gap-2">
            <Link href="/" class="inline-flex items-center gap-2">
                <img src="/images/logo.svg" alt="SafePocket" loading="eager" class="h-10" />
                <div class="text-white font-bold text-lg logo-name">
                    {{ capitalize(lang?.landing?.footer?.safe) }}<span class="text-[#22D15E]">{{ capitalize(lang?.landing?.footer?.pocket) }}</span>
                </div>
            </Link>
        </div>

        <!-- Right Side Links -->
        <div class="hidden lg:flex items-center gap-6">
            <a @click.prevent="emit('jumpToSection', 4)" href="#faq" class="navigation-item text-white hover:!text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="message-question" size="xl" />
                    </div>
                    <span>{{ lang?.landing?.navigation?.faq }}</span>
                </div>
            </a>
            <a @click.prevent="emit('jumpToSection', 5)" href="#contactUs" class="navigation-item text-white hover:!text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="Call-3" size="xl" />
                    </div>
                    <span>{{ lang?.landing?.navigation?.contactUs }}</span>
                </div>
            </a>
            <div v-if="!props.user" class="border-2 border-[#22D15E80] rounded-xl p-1 flex items-center gap-2">
                <!-- SIGN UP -->
                <Link
                    :href="route('login', { tab: 'register' })"
                    @click="active = 'signup'"
                    :class="[
                        'px-3 flex items-center gap-2 rounded-xl transition-colors',
                        active === 'signup'
                            ? 'bg-ex-success text-white py-2'
                            : 'text-ex-success hover:!text-white'
                    ]"
                >
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="user-add-2" size="xl"/>
                    </div>
                    <span>{{ lang?.landing?.navigation?.signUp }}</span>
                </Link>

                <!-- SIGN IN -->
                <Link
                    :href="route('login')"
                    @click="active = 'signin'"
                    :class="[
                        'px-4 py-2 flex items-center gap-2 rounded-xl transition-colors',
                        active === 'signin'
                            ? 'bg-ex-success text-white'
                            : 'text-ex-success hover:!text-ex-gray2'
                    ]"
                >
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="Login-3" size="xl"/>
                    </div>
                    <span>{{ lang?.landing?.navigation?.signIn }}</span>
                </Link>
            </div>

            <template v-else>
                <Link :href="route('dashboard')"
                      class="bg-green-600 flex items-center gap-2 text-white px-3 py-2 rounded-xl hover:!text-ex-gray2 transition-colors"
                >
                    <div class="w-6 h-6 flex items-center justify-center mt-1">
                        <Icon name="Login-3" size="xl"/>
                    </div>
                    <span>{{ props.user.first_name }} {{ lang?.landing?.navigation?.dashboard }}</span>
                </Link>
            </template>
        </div>

        <!-- Mobile Right Side -->
        <div class="flex lg:hidden items-center gap-4">
            <template v-if="!props.user">
                <Link :href="route('login')"
                      class="bg-ex-success flex items-center gap-2 text-white pr-4 py-2 max-[400px]:text-[4vw] rounded-xl hover:bg-ex-success-dark transition-colors">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon class="max-[400px]:text-[5vw]" name="Login-3" size="xl"/>
                    </div>
                    <span>{{ lang?.landing?.navigation?.signIn }}</span>
                </Link>
            </template>
            <template v-else>
                <Link :href="route('dashboard')"
                      class="bg-green-600 flex items-center gap-2 text-white pr-4 py-2 max-[400px]:text-[4vw] rounded-xl hover:!text-ex-gray2 transition-colors"
                >
                    <div class="w-6 h-6 flex items-center justify-center mt-1">
                        <Icon name="Login-3" size="xl"/>
                    </div>
                    <span>{{ lang?.landing?.navigation?.dashboard }}</span>
                </Link>
            </template>
            <button @click="isMobileMenuOpen = !isMobileMenuOpen" aria-label="Toggle mobile menu" class="mobile-menu-icon text-white p-1.5 min-[365px]:p-2.5 border border-solid border-[#0000001A] rounded-[10px] flex items-center justify-enter">
                <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <mask id="mask0_2035_66239" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="25" height="25">
                        <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M21.9741 7.52863C21.9741 9.57414 20.3152 11.233 18.2697 11.233C16.2242 11.233 14.5662 9.57414 14.5662 7.52863C14.5662 5.48313 16.2242 3.82422 18.2697 3.82422C20.3152 3.82422 21.9741 5.48313 21.9741 7.52863Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2329 7.52863C11.2329 9.57414 9.57487 11.233 7.52846 11.233C5.48386 11.233 3.82495 9.57414 3.82495 7.52863C3.82495 5.48313 5.48386 3.82422 7.52846 3.82422C9.57487 3.82422 11.2329 5.48313 11.2329 7.52863Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M21.9741 18.2044C21.9741 20.2499 20.3152 21.9079 18.2697 21.9079C16.2242 21.9079 14.5662 20.2499 14.5662 18.2044C14.5662 16.1589 16.2242 14.5 18.2697 14.5C20.3152 14.5 21.9741 16.1589 21.9741 18.2044Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                        <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M11.2329 18.2044C11.2329 20.2499 9.57487 21.9079 7.52846 21.9079C5.48386 21.9079 3.82495 20.2499 3.82495 18.2044C3.82495 16.1589 5.48386 14.5 7.52846 14.5C9.57487 14.5 11.2329 16.1589 11.2329 18.2044Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                    </mask>
                    <g mask="url(#mask0_2035_66239)">
                        <rect width="24.2" height="24.2" transform="translate(0.800049 0.799805)" fill="white"/>
                    </g>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Overlay -->
        <Teleport to="body">
            <div v-if="isMobileMenuOpen" class="fixed inset-0 z-[9999999999] md:hidden">
                <!-- Full Screen Menu with Blur -->
                <div class="fixed inset-0 bg-[#0B3B2D]/95 backdrop-blur-sm p-4">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-2">
                            <img src="/images/logo.svg" alt="{{ lang?.landing?.navigation?.logo }}" loading="eager" class="h-8" />
                            <span class="text-white font-bold text-xl">{{ lang?.landing?.navigation?.logo }}</span>
                        </div>
                        <button @click="isMobileMenuOpen = false; emit('mobileMenuClick', 'hero')" class="text-white/80 hover:!text-white transition-colors">
                            <Icon name="close-circle" size="2xl" />
                        </button>
                    </div>

                    <!-- Menu Items -->
                    <div class="flex flex-col gap-8 mt-12">
                        <a href="#hero" @click="isMobileMenuOpen = false; emit('mobileMenuClick', 'hero')" class="text-white hover:!text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex text-white items-center justify-center">
                                    <Icon name="Home-2" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang?.landing?.navigation?.home }}</span>
                            </div>
                        </a>
                        <a href="#transaction-path" @click="isMobileMenuOpen = false; emit('mobileMenuClick', 'transaction-path')" class="text-white hover:!text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex text-white items-center justify-center">
                                    <Icon name="routing-2" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang?.landing?.navigation?.transactionRoadmap }}</span>
                            </div>
                        </a>
                        <a href="#features" @click="isMobileMenuOpen = false; emit('mobileMenuClick', 'features')" class="text-white hover:!text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex text-white items-center justify-center">
                                    <Icon name="star-6" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang?.landing?.navigation?.features }}</span>
                            </div>
                        </a>
                        <a href="#faq" @click="isMobileMenuOpen = false; emit('mobileMenuClick', 'faq')" class="text-white hover:!text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <Icon name="message-question" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang?.landing?.navigation?.faq }}</span>
                            </div>
                        </a>
                        <a href="#final" @click="isMobileMenuOpen = false; emit('mobileMenuClick', 'final')" class="text-white hover:!text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <Icon name="Call-3" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang?.landing?.navigation?.contactUs }}</span>
                            </div>
                        </a>
                        <template v-if="!props.user">
                            <Link :href="route('login', { tab: 'register' })" @click="isMobileMenuOpen = false"
                                  class="text-white hover:!text-ex-success transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 flex items-center justify-center">
                                        <Icon name="user-add-2" size="xl"/>
                                    </div>
                                    <span class="text-xl">{{ lang?.landing?.navigation?.signUp }}</span>
                                </div>
                            </Link>
                        </template>
                    </div>
                    <div class="flex flex-col gap-2.5 mt-8">
                        <div
                            v-for="(lang, code) in languages"
                            :key="code"
                            class="flex items-center text-white font-mono text-[18px] py-1.5 px-1 relative rounded-[5px]"
                            :class="{'active-lang': currentLang === code}"
                            @click="emit('changeLang', code)" >
                            <!-- flags -->
                            <img
                                :src="`/images/flags/${flagMap[code]}`"
                                loading="eager"
                                :alt="`${lang?.name} flag`"
                                class="w-6 h-4 object-cover rounded-sm mr-2"
                            />
                            <!-- names-->
                            <span>{{ lang?.name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </nav>
</template>

<style scoped>
#lang-selector-dropdown:hover #languages-dropdown-options
{
    display: flex;
    width: 100%;
    left: 0;
    right: 0;
}

.active-lang
{
    padding-left: 42px;
}

.active-lang::before
{
    content: '';
    width: 25px;
    height: 5px;
    display: block;
    position: absolute;
    left: 0;
    top: 15px;
    border-radius: 4px;
    background-color: white;
}

.active-lang
{
    font-weight: 600;
}

@media (min-width: 1024px) {
    .navigation {
        /* This prevents the shadow and background from sticking on Desktop */
        background-color: transparent !important;
        box-shadow: none !important;
        padding-top: 35px !important;
        padding-bottom: 20px !important;
    }
}
</style>
