<template>
    <!-- Backdrop with blur effect -->
    <div v-if="showPrompt" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50"
         @click="dismissPrompt"></div>

    <!-- Prompt -->
    <div v-if="showPrompt"
         class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-ex-white dark:bg-dark-ex-white rounded-2xl shadow-xl border border-ex-gray2 dark:border-ex-black2 p-6 z-50 max-w-lg w-full mx-4">
        <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
                <div class="w-16 h-16 rounded-full flex items-center justify-center">
                    <Icon name="Notification-3" size="2xl" class="text-white"/>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-base font-semibold text-ex-black1 dark:text-ex-white mb-2">
                    {{ $t('notifications.enablePush') }}
                </h3>
                <p class="text-sm text-ex-gray5 dark:text-ex-gray5 mb-4 leading-relaxed">
                    {{ $t('notifications.enablePushDescription') }}
                </p>
                <div class="flex space-x-3">
                    <button
                        @click="enableNotifications"
                        class="flex-1 bg-ex-success text-white text-sm font-semibold py-3 px-4 rounded-xl hover:bg-ex-success-dark transition-colors duration-200"
                    >
                        {{ $t('notifications.enable') }}
                    </button>
                    <button
                        @click="dismissPrompt"
                        class="flex-1 bg-ex-gray1 dark:bg-ex-black2 text-ex-gray5 dark:text-ex-gray5 text-sm font-semibold py-3 px-4 rounded-xl hover:bg-ex-gray2 dark:hover:bg-ex-black3 transition-colors duration-200"
                    >
                        {{ $t('notifications.later') }}
                    </button>
                </div>
            </div>
            <button
                @click="dismissPrompt"
                class="flex-shrink-0 text-ex-gray5 dark:text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors duration-200"
            >
                <Icon name="close" size="lg"/>
            </button>
        </div>
    </div>
</template>

<script setup>
import {ref, onMounted} from 'vue';
import {usePushNotifications} from '@/composables/usePushNotifications';
import Icon from '@/Components/Icon.vue';
import {useToast} from '@/composables/useToast';
import {useI18n} from "vue-i18n";


const { t } = useI18n();
const showPrompt = ref(false);
const {isSupported, isPermissionGranted, requestPermission} = usePushNotifications();
const {showSuccess} = useToast();

const enableNotifications = async () => {
    const granted = await requestPermission();
    if (granted) {
        showSuccess(t('toast.allowNotification'))
        localStorage.setItem('push-notification-prompt-dismissed', 'true');
    }
    showPrompt.value = false;
};

const dismissPrompt = () => {
    showPrompt.value = false;
    localStorage.setItem('push-notification-prompt-dismissed', 'true');
};

onMounted(() => {
    // Show prompt if:
    // 1. Push notifications are supported
    // 2. Permission not granted
    // 3. User hasn't dismissed the prompt before
    const hasBeenDismissed = localStorage.getItem('push-notification-prompt-dismissed') === 'true';

    if (isSupported.value && !isPermissionGranted.value && !hasBeenDismissed) {
        // Show prompt after a short delay
        setTimeout(() => {
            showPrompt.value = true;
        }, 3000);
    }
});
</script>
