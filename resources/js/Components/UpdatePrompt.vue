<template>
    <BasePopup 
        :show="showUpdatePrompt" 
        :title="t('update.title')"
        :subtitle="t('update.message')"
        @close="hidePrompt"
    >
        <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
                <Icon name="refresh-2" class="text-ex-success" size="xl" />
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ t('update.message') }}
                </p>
            </div>
        </div>

        <template #footer>
            <div class="flex justify-end space-x-3">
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
        </template>
    </BasePopup>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import Icon from '@/Components/Icon.vue';
import BasePopup from './Popups/BasePopup.vue';

const { t } = useI18n();
const showUpdatePrompt = ref(false);
const registration = ref(null);
const waitingWorker = ref(null);

onMounted(() => {
    if ('serviceWorker' in navigator) {
        // Listen for the custom event from service worker
        window.addEventListener('swUpdated', (event) => {
            if (event.detail) {
                registration.value = event.detail.registration;
                waitingWorker.value = event.detail.waitingWorker;
                
                // Check if enough time has passed since last dismissal (4 hours)
                const lastDismissed = localStorage.getItem('updatePromptDismissedAt');
                const fourHoursInMs = 4 * 60 * 60 * 1000;
                
                if (!lastDismissed || (Date.now() - parseInt(lastDismissed)) > fourHoursInMs) {
                    showUpdatePrompt.value = true;
                }
            }
        });
    }
});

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
    // Store timestamp when user clicks "Later"
    localStorage.setItem('updatePromptDismissedAt', Date.now().toString());
};
</script>