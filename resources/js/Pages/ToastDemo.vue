<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useToast } from '@/Composables/useToast';
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const { showSuccess, showError, showWarning, showInfo } = useToast();

const positions = [
    'top-right',
    'top-left',
    'top-center',
    'bottom-right',
    'bottom-left',
    'bottom-center'
];

const selectedPosition = ref('top-right');
const customTitle = ref('');
const customMessage = ref('');
const customDuration = ref(3000);

const showSuccessToast = () => {
    showSuccess(t('toast.phoneVerificationSuccess'), undefined, {
        position: selectedPosition.value,
        duration: customDuration.value
    });
};

const showErrorToast = () => {
    showError(t('toast.phoneVerificationError'), undefined, {
        position: selectedPosition.value,
        duration: customDuration.value
    });
};

const showWarningToast = () => {
    showWarning(t('profile.verificationPending'), undefined, {
        position: selectedPosition.value,
        duration: customDuration.value
    });
};

const showInfoToast = () => {
    showInfo(t('profile.verificationInfo'), undefined, {
        position: selectedPosition.value,
        duration: customDuration.value
    });
};

const showCustomToast = () => {
    if (!customMessage.value) return;
    
    showSuccess(customMessage.value, customTitle.value || undefined, {
        position: selectedPosition.value,
        duration: customDuration.value
    });
};
</script>

<template>
    <Head title="Toast Demo" />
    
    <AppLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-dark-ex-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-semibold text-ex-black3 dark:text-dark-ex-black3 mb-6">Toast Demo</h1>
                        
                        <div class="mb-8">
                            <h2 class="text-lg font-medium text-ex-black2 dark:text-dark-ex-black2 mb-4">Toast Position</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div v-for="position in positions" :key="position" class="flex items-center">
                                    <input 
                                        type="radio" 
                                        :id="position" 
                                        :value="position" 
                                        v-model="selectedPosition"
                                        class="mr-2"
                                    />
                                    <label :for="position" class="text-ex-black1 dark:text-dark-ex-black1">{{ position }}</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-8">
                            <h2 class="text-lg font-medium text-ex-black2 dark:text-dark-ex-black2 mb-4">Toast Duration</h2>
                            <input 
                                type="range" 
                                v-model="customDuration" 
                                min="1000" 
                                max="10000" 
                                step="1000"
                                class="w-full max-w-md"
                            />
                            <p class="text-ex-black1 dark:text-dark-ex-black1 mt-2">{{ customDuration / 1000 }} seconds</p>
                        </div>
                        
                        <div class="mb-8">
                            <h2 class="text-lg font-medium text-ex-black2 dark:text-dark-ex-black2 mb-4">Predefined Toasts</h2>
                            <div class="flex flex-wrap gap-4">
                                <button 
                                    @click="showSuccessToast" 
                                    class="px-4 py-2 bg-ex-success text-white rounded-lg hover:bg-opacity-90"
                                >
                                    Success Toast
                                </button>
                                <button 
                                    @click="showErrorToast" 
                                    class="px-4 py-2 bg-ex-danger text-white rounded-lg hover:bg-opacity-90"
                                >
                                    Error Toast
                                </button>
                                <button 
                                    @click="showWarningToast" 
                                    class="px-4 py-2 bg-ex-warning text-white rounded-lg hover:bg-opacity-90"
                                >
                                    Warning Toast
                                </button>
                                <button 
                                    @click="showInfoToast" 
                                    class="px-4 py-2 bg-ex-info text-white rounded-lg hover:bg-opacity-90"
                                >
                                    Info Toast
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-8">
                            <h2 class="text-lg font-medium text-ex-black2 dark:text-dark-ex-black2 mb-4">Custom Toast</h2>
                            <div class="space-y-4 max-w-md">
                                <div>
                                    <label for="customTitle" class="block text-ex-black1 dark:text-dark-ex-black1 mb-1">Title (optional)</label>
                                    <input 
                                        id="customTitle" 
                                        v-model="customTitle" 
                                        type="text" 
                                        class="w-full px-4 py-2 border border-ex-gray2 dark:border-ex-black2 rounded-lg bg-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1"
                                        placeholder="Enter toast title"
                                    />
                                </div>
                                <div>
                                    <label for="customMessage" class="block text-ex-black1 dark:text-dark-ex-black1 mb-1">Message</label>
                                    <input 
                                        id="customMessage" 
                                        v-model="customMessage" 
                                        type="text" 
                                        class="w-full px-4 py-2 border border-ex-gray2 dark:border-ex-black2 rounded-lg bg-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1"
                                        placeholder="Enter toast message"
                                    />
                                </div>
                                <button 
                                    @click="showCustomToast" 
                                    class="px-4 py-2 bg-ex-primary text-white rounded-lg hover:bg-opacity-90"
                                >
                                    Show Custom Toast
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template> 