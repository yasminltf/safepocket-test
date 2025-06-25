<script setup>

import {inject, ref, Teleport} from "vue";
import {Link} from "@inertiajs/vue3";
import Icon from "@/Components/Icon.vue";

const lang = inject('lang');
const currentLang = inject('currentLanguage');

const isMobileMenuOpen = ref(false);
const languages = {
    'en': '🇺🇸 English',
    'et': '🇪🇪 Estonian',
    'ru': '🇷🇺 Russian'
};

const emit = defineEmits(['changeLang', 'jumpToSection']);

</script>

<template>
    <div id="lang-selector-dropdown" class="cursor-pointer z-[9999999999999999999] fixed right-[20px] top-[105px] p-[15px] bg-[#0B2526]/30 text-white px-5 py-4 rounded-bl-[15px] rounded-tl-[15px] font-mono font-semibold">
        <div class="relative flex items-center justify-center gap-x-2.5">
            <span class="flex items-center justify-between text-[13px]">
                {{ languages[currentLang] }}
            </span>
            <span class="flex items-center justify-between text-[13px]">
                <Icon name="chevron-down" class="text-white/60" />
            </span>
        </div>
        <div id="languages-dropdown-options" class="absolute hidden flex-col gap-y-2.5 bg-[#0B2526] text-white p-2.5 rounded-[7px] font-mono font-semibold">
            <span :class="`flex items-center justify-between text-[13px] py-1.5 px-1 ${currentLang == langCode ? 'bg-[#2c62661c]' : 'hover:bg-[#2c62661c]'} rounded-[5px]`"
                  v-for="(langName, langCode) in languages"
                  :key="langCode"
                  @click="emit('changeLang', langCode)">
                {{ langName }}
            </span>
        </div>
    </div>

    <nav class="navigation fixed top-0 left-0 right-0 z-50 pt-[42px] pb-[17px] mx-[50px] flex items-center justify-between border-b border-solid border-white/10">
        <!-- Logo - Left Side on Mobile, Hidden on Desktop -->
        <div class="navigation-item flex lg:hidden items-center gap-2">
            <img src="/images/logo.svg" alt="{{ lang.landing.navigation.logo }}" class="h-8" />
        </div>

        <!-- Desktop Links -->
        <div class="hidden lg:flex items-center gap-6">
            <a @click.prevent="emit('jumpToSection', 0)" href="#hero" class="navigation-item text-white hover:text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="navigation-item w-6 h-6 flex text-white items-center justify-center">
                        <Icon name="Home-2" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.home }}</span>
                </div>
            </a>
            <a @click.prevent="emit('jumpToSection', 1)" href="#transaction-path" class="navigation-item text-white hover:text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex text-white items-center justify-center">
                        <Icon name="routing-2" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.transactionRoadmap }}</span>
                </div>
            </a>
            <a @click.prevent="emit('jumpToSection', 3)" href="#features" class="navigation-item text-white hover:text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex text-white items-center justify-center">
                        <Icon name="star-6" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.features }}</span>
                </div>
            </a>
        </div>

        <!-- Center Logo - Desktop Only -->
        <div class="navigation-item hidden lg:flex absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 items-center gap-2">
            <img src="/images/logo.svg" alt="SafePocket" class="h-8" />
            <div class="text-white font-bold text-xl logo-name">
                {{ lang.landing.footer.safe }}<span class="text-[#22D15E]">{{ lang.landing.footer.pocket }}</span>
            </div>
        </div>

        <!-- Right Side Links -->
        <div class="hidden lg:flex items-center gap-4">
            <a @click.prevent="emit('jumpToSection', 4)" href="#" class="navigation-item text-white hover:text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="message-question" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.faq }}</span>
                </div>
            </a>
            <a @click.prevent="emit('jumpToSection', 5)" href="#" class="navigation-item text-white hover:text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="Call-3" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.contactUs }}</span>
                </div>
            </a>
            <Link :href="route('login', { tab: 'register' })" class="navigation-item text-white hover:text-ex-success transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <Icon name="user-add-2" size="xl" />
                    </div>
                    <span>{{ lang.landing.navigation.signUp }}</span>
                </div>
            </Link>
            <Link :href="route('login')"
                  class="bg-ex-success flex items-center gap-2 text-white px-6 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                <div class="w-6 h-6 flex items-center justify-center mt-1">
                    <Icon name="Login-3" size="xl" />
                </div>
                <span>{{ lang.landing.navigation.signIn }}</span>
            </Link>
        </div>

        <!-- Mobile Right Side -->
        <div class="flex lg:hidden items-center gap-4">
            <Link :href="route('login')"
                  class="bg-ex-success flex items-center gap-2 text-white px-4 py-2 rounded-xl hover:bg-ex-success-dark transition-colors">
                <div class="w-6 h-6 flex items-center justify-center">
                    <Icon name="Login-3" size="xl" />
                </div>
            </Link>
            <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="text-white">
                <Icon name="menu" size="2xl" />
            </button>
        </div>

        <!-- Mobile Menu Overlay -->
        <Teleport to="body">
            <div v-if="isMobileMenuOpen" class="fixed inset-0 z-[9999999999999999999999999999999999999999] md:hidden">
                <!-- Full Screen Menu with Blur -->
                <div class="fixed inset-0 bg-[#0B3B2D]/95 backdrop-blur-sm p-4">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-2">
                            <img src="/images/logo.svg" alt="{{ lang.landing.navigation.logo }}" class="h-8" />
                            <span class="text-white font-bold text-xl">{{ lang.landing.navigation.logo }}</span>
                        </div>
                        <button @click="isMobileMenuOpen = false" class="text-white/80 hover:text-white transition-colors">
                            <Icon name="close-circle" size="2xl" />
                        </button>
                    </div>

                    <!-- Menu Items -->
                    <div class="flex flex-col gap-8 mt-12">
                        <a href="#hero" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex text-white items-center justify-center">
                                    <Icon name="Home-2" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang.landing.navigation.home }}</span>
                            </div>
                        </a>
                        <a href="#transaction-path" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex text-white items-center justify-center">
                                    <Icon name="roadmap" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang.landing.navigation.transactionRoadmap }}</span>
                            </div>
                        </a>
                        <a href="#features" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex text-white items-center justify-center">
                                    <Icon name="star-6" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang.landing.navigation.features }}</span>
                            </div>
                        </a>
                        <Link :href="route('login')" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <Icon name="Faq" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang.landing.navigation.faq }}</span>
                            </div>
                        </Link>
                        <Link :href="route('login')" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <Icon name="Call-3" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang.landing.navigation.contactUs }}</span>
                            </div>
                        </Link>
                        <Link :href="route('login', { tab: 'register' })" @click="isMobileMenuOpen = false" class="text-white hover:text-ex-success transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <Icon name="user-add-2" size="xl" />
                                </div>
                                <span class="text-xl">{{ lang.landing.navigation.signUp }}</span>
                            </div>
                        </Link>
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
</style>
