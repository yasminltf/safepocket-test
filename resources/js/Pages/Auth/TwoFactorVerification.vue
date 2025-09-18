<script setup>
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';

// Add language imports
import enLang from '@/lang/en.js';
import etLang from '@/lang/et.js';
import ruLang from '@/lang/ru.js';
import lvLang from '@/lang/lv.js';
import ltLang from '@/lang/lt.js';

const props = defineProps({
    email: {
        type: String,
        required: true
    }
});

const verificationCode = ref('');
const isLoading = ref(false);
const isResending = ref(false);
const errorMessage = ref('');
const timeLeft = ref(300); // 10 minutes in seconds
const canResend = ref(false);

// Language related refs
const currentLanguage = ref(localStorage.getItem('language') || 'en');
const showLanguageSelector = ref(false);
const languages = [
    { code: 'en', name: 'English', flag: '/images/flags/us-flag.svg' },
    { code: 'et', name: 'Estonian', flag: '/images/flags/et-flag.svg' },
    { code: 'ru', name: 'Russian', flag: '/images/flags/ru-flag.svg' },
    { code: 'lv', name: 'Latvian', flag: '/images/flags/lv-flag.svg' },
    { code: 'lt', name: 'Lithuanian', flag: '/images/flags/lt-flag.svg' }
];

// Get the current language object
const getLang = () => {
    switch (currentLanguage.value) {
        case 'et': return etLang;
        case 'ru': return ruLang;
        case 'lv': return lvLang;
        case 'lt': return ltLang;
        default: return enLang;
    }
};

const lang = ref(getLang());

// Function to select language
const selectLanguage = (langCode) => {
    currentLanguage.value = langCode;
    localStorage.setItem('language', langCode);
    lang.value = getLang();
    showLanguageSelector.value = false;
};

// Get the current language flag
const getCurrentLanguageFlag = () => {
    const language = languages.find(l => l.code === currentLanguage.value);
    return language ? language.flag : '/images/flags/us-flag.svg';
};

const handleCodeInput = (event) => {
    // Only allow numbers and limit to 6 digits
    const value = event.target.value.replace(/\D/g, '').slice(0, 6);
    verificationCode.value = value;
    errorMessage.value = '';
};

const verifyCode = async () => {
    if (!verificationCode.value || verificationCode.value.length !== 6) {
        errorMessage.value = 'Please enter a valid 6-digit code';
        return;
    }

    isLoading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.post(route('login.2fa.verify'), {
            code: verificationCode.value,
            language: currentLanguage.value
        });

        if (response.data.redirect) {
            window.location.href = response.data.redirect;
        }
    } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = 'Network error. Please try again.';
        }
    } finally {
        isLoading.value = false;
    }
};

let resendTimer = null;

const resendCode = async () => {

    if (!canResend.value || isResending.value)
    {
        errorMessage.value = "can't resend right now!";
        return;
    }

    isResending.value = true;
    errorMessage.value = '';

    try {
        // Redirect back to login page to restart the process
        const response = await axios.post(route('login.2fa.regenerate'));

        if (response.status === 404)
        {
            errorMessage.value = 'Failed to resend code. Please try logging in again.';
            window.location.href = route('login');
        }

        else
        {
            timeLeft.value = 300;
            canResend.value = false;

            if (resendTimer) clearInterval(resendTimer); // clear old timer

            resendTimer = setInterval(() => {
                if (timeLeft.value > 0) {
                    timeLeft.value--;
                } else {
                    canResend.value = true;
                    clearInterval(resendTimer);
                    resendTimer = null;
                }
            }, 1000);
        }

    } catch (error) {
        errorMessage.value = 'Failed to resend code. Please try logging in again.';
    } finally {
        isResending.value = false;
    }
};

const formatTime = (seconds) => {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = seconds % 60;
    return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
};

onMounted(() => {
    const timer = setInterval(() => {
        if (timeLeft.value > 0) {
            timeLeft.value--;
        } else {
            canResend.value = true;
            clearInterval(timer);
        }
    }, 1000);
});
</script>

<template>
    <div class="min-h-screen bg-ex-black4 text-ex-gray0">
        <!-- Back Button and Logo Section with Animation -->
        <div class="pb-8 relative">
            <!-- Animated Background -->
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="left: 70%; height: 50%; width: 50%;"></div>
                <div class="gradient-circle red" style="left: 45%; height: 50%; width: 50%;"></div>
            </div>
            <!-- Back Button -->
            <div class="p-4 relative z-10">
                <Link href="/" class="text-3xl text-ex-gray0">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <Icon name="Arrow---Left-3" size="2xl" />
                    </div>
                </Link>
            </div>

            <!-- Logo -->
            <div class="flex items-center flex-col mb-4 relative z-10">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="/logo.svg" alt="SafePocket" class="w-full h-full" />
                </div>
                <h1 class="text-3xl font-bold mt-1">
                    <span class="text-ex-success">Safe</span>Pocket
                </h1>
            </div>
        </div>

        <!-- 2FA Verification Container with Rounded Top Corners -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-t-[32px] px-6 pt-6 pb-4 relative -mt-4 xs:w-full md:w-2/3 lg:w-1/3 mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-ex-gray4 mb-4">
                    <Icon name="shield-tick" size="4xl" />
                </div>
                <h2 class="text-2xl font-bold text-ex-black1 dark:text-ex-white mb-2">
                    {{ lang.auth.twoFactorVerification }}
                </h2>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-base">
                    {{ lang.auth.enterCodeSentTo }}
                    <span class="text-ex-success font-semibold">{{ props.email }}</span>
                </p>
            </div>

            <!-- Timer -->
            <div class="text-center mb-6">
                <div class="text-ex-gray4 text-sm">
                    {{ lang.auth.codeExpiresIn }}:
                    <span class="font-mono text-ex-black3 dark:text-dark-ex-black3">
                        {{ formatTime(timeLeft) }}
                    </span>
                </div>
            </div>

            <!-- Code Input Form -->
            <form @submit.prevent="verifyCode" class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-ex-black1 dark:text-ex-white text-lg">{{ lang.settings.verificationCode }}</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2">
                            <div class="text-ex-gray5">
                                <Icon name="key-square" size="2xl" />
                            </div>
                        </div>
                        <input
                            v-model="verificationCode"
                            @input="handleCodeInput"
                            type="text"
                            maxlength="6"
                            placeholder="000000"
                            class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-4 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info text-center text-2xl font-mono"
                            :class="{ 'border-ex-error': errorMessage }"
                            autocomplete="one-time-code"
                            required
                        />
                    </div>
                    <div v-if="errorMessage" class="text-ex-error text-sm mt-1">
                        {{ errorMessage }}
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full bg-ex-success text-ex-white rounded-2xl py-4 font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="isLoading || verificationCode.length !== 6"
                >
                    <span v-if="isLoading" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ lang.common.verifying }}
                    </span>
                    <span v-else-if="isResending" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ lang.common.sending }}
                    </span>
                    <span v-else>{{ lang.common.verify }}</span>
                </button>

                <!-- Resend Code -->
                <div class="text-center">
                    <button
                        v-if="canResend"
                        type="button"
                        class="text-ex-info hover:text-ex-black1 dark:hover:text-ex-white text-sm"
                        @click="resendCode"
                        :disabled="isLoading"
                    >
                        {{ lang.settings.didntReceiveCode }}
                    </button>
                    <div v-else class="text-ex-gray4 text-sm">
                        {{ lang.auth.resendCodeIn }}: {{ formatTime(timeLeft) }}
                    </div>
                </div>

                <!-- Back to Login -->
                <div class="text-center pt-4 border-t border-ex-gray2 dark:border-dark-ex-gray2">
                    <Link
                        :href="route('login')"
                        class="text-ex-gray4 hover:text-ex-black1 dark:hover:text-ex-white text-sm"
                    >
                        {{ lang.auth.backToLogin }}
                    </Link>
                </div>
            </form>

            <!-- Language Selector -->
            <div class="flex justify-center items-center gap-1 mt-8 pb-4 relative">
                <span class="text-ex-black1 dark:text-ex-white">{{ lang.language.title }}</span>
                <div
                    @click="showLanguageSelector = !showLanguageSelector"
                    class="flex items-center gap-1 text-ex-black1 dark:text-ex-white cursor-pointer"
                >
                    <Icon name="arrow-down" />
                    <img :src="getCurrentLanguageFlag()" :alt="currentLanguage.toUpperCase()" class="w-6 h-4" />
                </div>

                <!-- Language Dropdown -->
                <div
                    v-if="showLanguageSelector"
                    class="absolute bottom-full mb-2 bg-ex-white dark:bg-dark-ex-white rounded-xl shadow-lg p-2 w-40 z-50"
                >
                    <div
                        v-for="language in languages"
                        :key="language.code"
                        @click="selectLanguage(language.code)"
                        class="flex items-center justify-between p-2 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 rounded-lg cursor-pointer"
                        :class="{'bg-ex-gray1 dark:bg-dark-ex-gray1': currentLanguage === language.code}"
                    >
                        <div class="flex items-center gap-2">
                            <img :src="language.flag" :alt="language.code.toUpperCase()" class="w-6 h-4" />
                            <span class="text-ex-black1 dark:text-ex-white">{{ language.name }}</span>
                        </div>
                        <div v-if="currentLanguage === language.code" class="w-3 h-3 bg-ex-success rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.animated-gradients {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    pointer-events: none;
}

.gradient-circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    animation: float 6s ease-in-out infinite;
}

.gradient-circle.blue {
    background: linear-gradient(45deg, #6184FF, #22D15E);
    animation-delay: 0s;
}

.gradient-circle.green {
    background: linear-gradient(45deg, #22D15E, #FF395D);
    animation-delay: 2s;
}

.gradient-circle.red {
    background: linear-gradient(45deg, #FF395D, #6184FF);
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    33% {
        transform: translateY(-20px) rotate(120deg);
    }
    66% {
        transform: translateY(10px) rotate(240deg);
    }
}
</style>
