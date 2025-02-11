<template>
    <div class="min-h-screen bg-white dark:bg-dark-ex-gray1 flex flex-col items-center justify-center p-4">
        <div class="text-center">
            <div class="mb-6">
                <div class="flex justify-center">
                    <Icon name="wifi-off" class="text-ex-warning" size="4xl" />
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                You're Offline
            </h1>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Please check your internet connection and try again
            </p>
            <button
                @click="retryConnection"
                class="inline-flex items-center px-4 py-2 bg-ex-blue text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                <div class="mr-2">
                    <Icon name="refresh-2" size="lg" />
                </div>
                Try Again
            </button>
        </div>
    </div>
</template>

<script setup>
import { defineComponent } from 'vue';
import Icon from '@/Components/Icon.vue';

const retryConnection = () => {
    window.location.reload();
};
</script> 