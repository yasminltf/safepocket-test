<script setup>
import { ref, onMounted, watch } from 'vue';
import { Link, useForm, Head } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PWAInstallPrompt from '@/Components/PWAInstallPrompt.vue';

// Add language imports
import enLang from '@/lang/en.js';
import etLang from '@/lang/et.js';
import ruLang from '@/lang/ru.js';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

// Language related refs
const currentLanguage = ref(localStorage.getItem('language') || 'en');
const showLanguageSelector = ref(false);
const languages = [
    { code: 'en', name: 'English', flag: '/images/flags/us-flag.svg' },
    { code: 'et', name: 'Estonian', flag: '/images/flags/et-flag.svg' },
    { code: 'ru', name: 'Russian', flag: '/images/flags/ru-flag.svg' }
];

// Get the current language object
const getLang = () => {
    switch (currentLanguage.value) {
        case 'et': return etLang;
        case 'ru': return ruLang;
        default: return enLang;
    }
};

const lang = ref(getLang());

// Update language when currentLanguage changes
watch(currentLanguage, (newLang) => {
    localStorage.setItem('language', newLang);
    lang.value = getLang();
});

// Function to select language
const selectLanguage = (langCode) => {
    currentLanguage.value = langCode;
    showLanguageSelector.value = false;
};

// Get the current language flag
const getCurrentLanguageFlag = () => {
    const language = languages.find(l => l.code === currentLanguage.value);
    return language ? language.flag : '/images/flags/us-flag.svg';
};

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onSuccess: () => {
            // Redirect to login on success
            window.location.href = route('login');
        },
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const togglePasswordVisibility = (inputId) => {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
};
</script>

<template>
    <Head title="Reset Password" />
    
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
                <Link href="/login" class="text-3xl text-ex-gray0">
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

        <!-- Reset Password Container with Rounded Top Corners -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-t-[32px] px-6 pt-6 pb-4 relative -mt-4 xs:w-full md:w-2/3 lg:w-1/3 mx-auto">
            <!-- Title -->
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-ex-black1 dark:text-ex-white mb-4">{{ lang.auth.resetPassword }}</h2>
                <p class="text-ex-gray5 text-lg">
                    {{ lang.auth.resetPasswordDescription }}
                </p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Email Field (Read-only) -->
                <div class="space-y-2">
                    <label class="block text-ex-black1 dark:text-ex-white text-lg">{{ lang.profile.email }}</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2">
                            <div class="text-ex-gray5">
                                <Icon name="Message-3" size="2xl" />
                            </div>
                        </div>
                        <input 
                            v-model="form.email" 
                            type="email" 
                            class="w-full bg-ex-gray1 dark:bg-dark-ex-gray1 text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-4 py-4 border border-ex-black1 cursor-not-allowed"
                            readonly
                        />
                    </div>
                    <div v-if="form.errors.email" class="text-ex-error text-sm mt-1">
                        {{ form.errors.email }}
                    </div>
                </div>

                <!-- New Password Field -->
                <div class="space-y-2">
                    <label class="block text-ex-black1 dark:text-ex-white text-lg">{{ lang.settings.newPassword }}</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2">
                            <div class="text-ex-gray5">
                                <Icon name="lock-7" size="2xl" />
                            </div>
                        </div>
                        <input 
                            v-model="form.password" 
                            type="password" 
                            :placeholder="lang.settings.enterNewPassword" 
                            class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-12 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info"
                            required
                            autofocus
                            autocomplete="new-password"
                            id="password"
                        />
                        <div class="absolute right-4 top-1/2 -translate-y-1/2">
                            <button 
                                type="button"
                                @click="togglePasswordVisibility('password')"
                                class="text-ex-gray5 hover:text-ex-black1"
                            >
                                <Icon name="eye" size="xl" />
                            </button>
                        </div>
                    </div>
                    <div v-if="form.errors.password" class="text-ex-error text-sm mt-1">
                        {{ form.errors.password }}
                    </div>
                </div>

                <!-- Confirm Password Field -->
                <div class="space-y-2">
                    <label class="block text-ex-black1 dark:text-ex-white text-lg">{{ lang.settings.confirmNewPassword }}</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2">
                            <div class="text-ex-gray5">
                                <Icon name="lock-7" size="2xl" />
                            </div>
                        </div>
                        <input 
                            v-model="form.password_confirmation" 
                            type="password" 
                            :placeholder="lang.settings.reEnterNewPassword" 
                            class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-12 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info"
                            required
                            autocomplete="new-password"
                            id="password_confirmation"
                        />
                        <div class="absolute right-4 top-1/2 -translate-y-1/2">
                            <button 
                                type="button"
                                @click="togglePasswordVisibility('password_confirmation')"
                                class="text-ex-gray5 hover:text-ex-black1"
                            >
                                <Icon name="eye" size="xl" />
                            </button>
                        </div>
                    </div>
                    <div v-if="form.errors.password_confirmation" class="text-ex-error text-sm mt-1">
                        {{ form.errors.password_confirmation }}
                    </div>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-ex-success text-ex-white rounded-2xl py-4 font-semibold mt-8 disabled:opacity-50"
                    :disabled="form.processing"
                >
                    {{ lang.auth.resetPassword }}
                </button>
            </form>

            <!-- Back to Login Link -->
            <div class="text-center mt-8">
                <Link href="/login" class="text-ex-info font-medium">
                    {{ lang.auth.backToLogin }}
                </Link>
            </div>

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

        <!-- Add PWA Install Prompt -->
        <PWAInstallPrompt />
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
    filter: blur(60px);
    animation: float 6s ease-in-out infinite;
}

.gradient-circle.blue {
    background: linear-gradient(45deg, #3B82F6, #1D4ED8);
    animation-delay: 0s;
}

.gradient-circle.green {
    background: linear-gradient(45deg, #10B981, #059669);
    animation-delay: 2s;
}

.gradient-circle.red {
    background: linear-gradient(45deg, #EF4444, #DC2626);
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
