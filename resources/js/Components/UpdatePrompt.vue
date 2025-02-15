<template>
    <div v-if="showUpdatePrompt" class="fixed bottom-4 right-4 p-4 bg-white dark:bg-dark-ex-gray0 shadow-lg rounded-lg border border-gray-200 dark:border-dark-ex-gray2 max-w-sm">
        <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
                <Icon name="refresh-2" class="text-ex-success" size="xl" />
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                    {{ t('update.title') }}
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ t('update.message') }}
                </p>
            </div>
        </div>
        <div class="mt-4 flex justify-end space-x-3">
            <button
                @click="hidePrompt"
                class="px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-500"
            >
                {{ t('update.later') }}
            </button>
            <button
                @click="updateApp"
                class="px-3 py-1.5 text-sm font-medium text-white bg-ex-success rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
                {{ t('update.update_now') }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import Icon from '@/Components/Icon.vue';

const { t } = useI18n();
const showUpdatePrompt = ref(false);
const registration = ref(null);
const waitingWorker = ref(null);

onMounted(() => {
    if ('serviceWorker' in navigator) {
        // Listen for the custom event from service worker
        window.addEventListener('swUpdated', (event) => {
            registration.value = event.detail.registration;
            waitingWorker.value = event.detail.waitingWorker;
            showUpdatePrompt.value = true;
        });

        // Check for updates every 60 minutes
        setInterval(() => {
            checkForUpdates();
        }, 60 * 60 * 1000);
    }
});

const checkForUpdates = async () => {
    if (!registration.value) {
        const reg = await navigator.serviceWorker.getRegistration();
        if (reg) {
            registration.value = reg;
            reg.update();
        }
    } else {
        registration.value.update();
    }
};

const updateApp = () => {
    if (waitingWorker.value) {
        // Send message to service worker to skip waiting
        waitingWorker.value.postMessage({ type: 'SKIP_WAITING' });
        
        // Reload once the new service worker takes over
        waitingWorker.value.addEventListener('statechange', (e) => {
            if (e.target.state === 'activated') {
                window.location.reload();
            }
        });
    }
    hidePrompt();
};

const hidePrompt = () => {
    showUpdatePrompt.value = false;
};
</script> 