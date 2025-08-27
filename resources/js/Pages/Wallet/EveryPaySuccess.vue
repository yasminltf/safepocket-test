<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import { useI18n } from 'vue-i18n';
import { useToast } from '@/composables/useToast';

const { t } = useI18n();
const { showSuccess, showError } = useToast();

const props = defineProps({
    payment: {
        type: Object,
        required: true
    }
});

const isLoading = ref(true);
const paymentStatus = ref('');

onMounted(async () => {
    // Check payment status after a short delay
    setTimeout(() => {
        checkPaymentStatus();
    }, 2000);
});

const checkPaymentStatus = async () => {
    try {
        // You can implement a status check here if needed
        isLoading.value = false;
    } catch (error) {
        console.error('Status check error:', error);
        isLoading.value = false;
    }
};

const goToWallet = () => {
    window.location.href = route('wallet.index');
};
</script>

<template>
    <AppLayout :hideBottomNav="true">
        <ProfileLayout :title="$t('wallet.deposit.everypaySuccess.title')">
            <div class="p-2 space-y-6 pb-24">
                <!-- Success Message Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-center">
                        <div class="w-20 h-20 bg-ex-success dark:bg-dark-ex-success rounded-full flex items-center justify-center">
                            <Icon name="check" size="3xl" class="text-white" />
                        </div>
                    </div>
                    
                    <div class="text-center space-y-2">
                        <h1 class="text-ex-black1 dark:text-ex-white text-2xl font-bold">
                            {{ $t('wallet.deposit.everypaySuccess.paymentReceived') }}
                        </h1>
                        <p class="text-ex-gray5 dark:text-ex-gray5 text-lg">
                            {{ $t('wallet.deposit.everypaySuccess.thankYou') }}
                        </p>
                    </div>
                </div>

                <!-- Payment Details Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-4">
                    <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">
                        {{ $t('wallet.deposit.everypaySuccess.paymentDetails') }}
                    </h2>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ $t('wallet.deposit.everypaySuccess.amount') }}</span>
                            <span class="text-ex-black1 dark:text-ex-white font-medium">
                                {{ $t('currency.euro') }}{{ payment.amount }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ $t('wallet.deposit.everypaySuccess.reference') }}</span>
                            <span class="text-ex-black1 dark:text-ex-white font-mono text-sm">
                                {{ payment.reference }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ $t('wallet.deposit.everypaySuccess.status') }}</span>
                            <span class="text-ex-success dark:text-dark-ex-success font-medium">
                                {{ $t('wallet.deposit.everypaySuccess.completed') }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ $t('wallet.deposit.everypaySuccess.date') }}</span>
                            <span class="text-ex-black1 dark:text-ex-white">
                                {{ new Date(payment.created_at).toLocaleDateString() }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Information Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="text-ex-info dark:text-dark-ex-info">
                            <Icon name="info-circle" size="xl" />
                        </div>
                        <div>
                            <h3 class="text-ex-black1 dark:text-ex-white font-medium">
                                {{ $t('wallet.deposit.everypaySuccess.whatHappensNext') }}
                            </h3>
                            <p class="text-ex-gray5 dark:text-ex-gray5 text-sm">
                                {{ $t('wallet.deposit.everypaySuccess.nextStepsDescription') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="p-4 bg-white dark:bg-dark-ex-white space-y-3">
                    <button
                        @click="goToWallet"
                        class="w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-medium text-lg transition-all duration-200 hover:bg-opacity-90"
                    >
                        {{ $t('wallet.deposit.everypaySuccess.goToWallet') }}
                    </button>
                    
                    <Link
                        :href="route('dashboard')"
                        class="block w-full py-4 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0 rounded-xl font-medium text-lg text-center transition-all duration-200 hover:bg-opacity-90"
                    >
                        {{ $t('wallet.deposit.everypaySuccess.goToDashboard') }}
                    </Link>
                </div>
            </div>
        </ProfileLayout>
    </AppLayout>
</template>
