<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const goBack = () => {
    window.history.back();
};

const props = defineProps({
    compact: {
        type: Boolean,
        default: false
    }
});
</script>

<template>
    <div class="min-h-screen bg-ex-gray1 dark:bg-dark-ex-gray1">
        <!-- Back Button -->
        <div class="fixed top-4 left-4 z-50">
            <button 
                @click="goBack"
                class="flex items-center text-ex-gray5 dark:text-dark-ex-gray5 hover:text-ex-black1 dark:hover:text-dark-ex-black1 transition-colors bg-ex-white dark:bg-dark-ex-white rounded-full p-3 shadow-lg"
            >
                <Icon name="arrow-left" size="lg" />
            </button>
        </div>

        <!-- Header -->
        <div class="pt-20 pb-8 px-6" :class="{ 'pt-[16px]': compact }">
            <div class="max-w-4xl mx-auto">
                <!-- Logo -->
                <div class="flex justify-center mb-8" :class="{ 'mb-[2px]': compact }" id="logo">
                    <Link href="/" class="inline-block">
                        <img src="/images/logo.svg" alt="SafePocket" class="h-16 w-16">
                    </Link>
                </div>

                <!-- Page Content -->
                <slot />
            </div>
        </div>
    </div>
</template> 