<script setup>
import { ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

// Add language imports
import enLang from '@/lang/en.js';
import etLang from '@/lang/et.js';
import ruLang from '@/lang/ru.js';

const props = defineProps({
    status: {
        type: String,
        default: 'success'
    },
    message: {
        type: String,
        default: ''
    },
    email: {
        type: String,
        default: ''
    }
});

// Language related refs
const currentLanguage = ref(localStorage.getItem('language') || 'en');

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

const getStatusIcon = () => {
    switch (props.status) {
        case 'success':
            return 'check-circle';
        case 'error':
            return 'close-circle';
        case 'already_verified':
            return 'info-circle';
        default:
            return 'info-circle';
    }
};

const getStatusColor = () => {
    switch (props.status) {
        case 'success':
            return 'text-ex-success';
        case 'error':
            return 'text-ex-error';
        case 'already_verified':
            return 'text-ex-info';
        default:
            return 'text-ex-info';
    }
};
</script>

<template>
    <div class="min-h-screen bg-ex-black4 text-ex-gray0 flex items-center justify-center">
        <!-- Animated Background -->
        <div class="animated-gradients opacity-20 absolute inset-0">
            <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
            <div class="gradient-circle green" style="left: 70%; height: 50%; width: 50%;"></div>
            <div class="gradient-circle red" style="left: 45%; height: 50%; width: 50%;"></div>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-3xl p-8 max-w-md w-full mx-4 relative z-10">
            <!-- Logo -->
            <div class="flex items-center justify-center mb-8">
                <div class="w-16 h-16 flex items-center justify-center">
                    <img src="/logo.svg" alt="SafePocket" class="w-full h-full" />
                </div>
                <h1 class="text-2xl font-bold ml-3">
                    <span class="text-ex-success">Safe</span>Pocket
                </h1>
            </div>

            <!-- Status Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 flex items-center justify-center rounded-full bg-ex-gray1 dark:bg-dark-ex-gray1">
                    <div :class="getStatusColor()">
                        <Icon :name="getStatusIcon()" size="4xl" />
                    </div>
                </div>
            </div>

            <!-- Message -->
            <div class="text-center mb-8">
                <h2 class="text-xl font-semibold text-ex-black1 dark:text-ex-white mb-4">
                    {{ lang.auth.emailVerificationTitle }}
                </h2>
                <p class="text-ex-black1 dark:text-ex-white mb-2">
                    {{ message }}
                </p>
                <p v-if="email" class="text-ex-info text-sm">
                    {{ email }}
                </p>
            </div>

            <!-- Action Button -->
            <div class="text-center">
                <Link 
                    :href="route('login')" 
                    class="inline-flex items-center justify-center gap-2 bg-ex-success text-ex-white rounded-2xl py-4 px-8 font-semibold hover:bg-opacity-90 transition-all"
                >
                    <Icon name="arrow-right" size="lg" />
                    {{ lang.auth.goToLogin }}
                </Link>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <Link 
                    href="/" 
                    class="text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors"
                >
                    {{ lang.auth.backToHome }}
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-spin-slow {
    animation: spin 15s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style> 