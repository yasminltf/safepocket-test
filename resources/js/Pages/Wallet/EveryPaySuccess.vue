<script setup>
import { ref, onMounted, computed } from 'vue';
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

// Determine if this is a transaction payment
const isTransactionPayment = computed(() => {
    return props.payment.type === 'transaction_payment' && props.payment.transaction;
});

// Check if payment is actually successful
const isPaymentSuccessful = computed(() => {
    return props.payment.status === 'completed' || props.payment.status === 'settled';
});

const pageTitle = computed(() => {
    if (!isPaymentSuccessful.value) {
        return isTransactionPayment.value 
            ? t('payment.everypayFailure.title')
            : t('wallet.deposit.everypayFailure.title');
    }
    return isTransactionPayment.value 
        ? t('payment.everypaySuccess.title')
        : t('wallet.deposit.everypaySuccess.title');
});

const successMessage = computed(() => {
    if (!isPaymentSuccessful.value) {
        return isTransactionPayment.value 
            ? t('payment.everypayFailure.paymentFailed')
            : t('wallet.deposit.everypayFailure.paymentFailed');
    }
    return isTransactionPayment.value 
        ? t('payment.everypaySuccess.paymentReceived')
        : t('wallet.deposit.everypaySuccess.paymentReceived');
});

const thankYouMessage = computed(() => {
    if (!isPaymentSuccessful.value) {
        return isTransactionPayment.value 
            ? t('payment.everypayFailure.tryAgain')
            : t('wallet.deposit.everypayFailure.tryAgain');
    }
    return isTransactionPayment.value 
        ? t('payment.everypaySuccess.thankYou')
        : t('wallet.deposit.everypaySuccess.thankYou');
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

const goToTransaction = () => {
    if (isTransactionPayment.value && props.payment.transaction?.reference_code) {
        window.location.href = route('transaction.show', props.payment.transaction.reference_code);
    }
};

const retryPayment = () => {
    if (isTransactionPayment.value) {
        window.location.href = route('transaction.payment', props.payment.transaction.reference_code);
    } else {
        window.location.href = route('wallet.deposit');
    }
};
</script>

<template>
    <AppLayout :hideBottomNav="true">
        <ProfileLayout :title="pageTitle">
            <div class="p-1 space-y-2 pb-24">
                <!-- Success/Failure Message Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-2">
                    <div class="flex items-center justify-center">
                        <div v-if="isPaymentSuccessful" class="bg-ex-success dark:bg-dark-ex-success rounded-full p-4">
                            <Icon name="check" size="2xl" class="text-white" />
                        </div>
                        <div v-else class="bg-ex-error dark:bg-dark-ex-error rounded-full p-4">
                            <Icon name="times" size="2xl" class="text-white" />
                        </div>
                    </div>
                    
                    <div class="text-center space-y-2">
                        <h1 class="text-ex-black1 dark:text-ex-white text-2xl font-bold">
                            {{ successMessage }}
                        </h1>
                        <p class="text-ex-gray5 dark:text-ex-gray5 text-lg">
                            {{ thankYouMessage }}
                        </p>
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
                                <template v-if="isPaymentSuccessful">
                                    {{ isTransactionPayment ? $t('payment.everypaySuccess.whatHappensNext') : $t('wallet.deposit.everypaySuccess.whatHappensNext') }}
                                </template>
                                <template v-else>
                                    {{ isTransactionPayment ? $t('payment.everypayFailure.whatHappened') : $t('wallet.deposit.everypayFailure.whatHappened') }}
                                </template>
                            </h3>
                            <p class="text-ex-gray5 dark:text-ex-gray5 text-sm">
                                <template v-if="isPaymentSuccessful">
                                    {{ isTransactionPayment ? $t('payment.everypaySuccess.nextStepsDescription') : $t('wallet.deposit.everypaySuccess.nextStepsDescription') }}
                                </template>
                                <template v-else>
                                    {{ isTransactionPayment ? $t('payment.everypayFailure.failureDescription') : $t('wallet.deposit.everypayFailure.failureDescription') }}
                                </template>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="p-4 bg-white dark:bg-dark-ex-white space-y-3">
                    <!-- Transaction Payment Actions -->
                    <template v-if="isTransactionPayment">
                        <template v-if="isPaymentSuccessful">
                            <button
                                @click="goToTransaction"
                                class="w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-medium text-lg transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('payment.everypaySuccess.goToTransaction') }}
                            </button>
                            
                            <Link
                                :href="route('transaction.index')"
                                class="block w-full py-4 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0 rounded-xl font-medium text-lg text-center transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('payment.everypaySuccess.goToTransactions') }}
                            </Link>
                        </template>
                        <template v-else>
                            <button
                                @click="retryPayment"
                                class="w-full py-4 bg-ex-primary dark:bg-dark-ex-primary text-white rounded-xl font-medium text-lg transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('payment.everypayFailure.retryPayment') }}
                            </button>
                            
                            <button
                                @click="goToTransaction"
                                class="w-full py-4 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0 rounded-xl font-medium text-lg transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('payment.everypayFailure.goToTransaction') }}
                            </button>
                            
                            <Link
                                :href="route('transaction.index')"
                                class="block w-full py-4 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0 rounded-xl font-medium text-lg text-center transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('payment.everypayFailure.goToTransactions') }}
                            </Link>
                        </template>
                    </template>
                    
                    <!-- Wallet Deposit Actions -->
                    <template v-else>
                        <template v-if="isPaymentSuccessful">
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
                        </template>
                        <template v-else>
                            <button
                                @click="retryPayment"
                                class="w-full py-4 bg-ex-primary dark:bg-dark-ex-primary text-white rounded-xl font-medium text-lg transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('wallet.deposit.everypayFailure.retryPayment') }}
                            </button>
                            
                            <button
                                @click="goToWallet"
                                class="w-full py-4 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0 rounded-xl font-medium text-lg transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('wallet.deposit.everypayFailure.goToWallet') }}
                            </button>
                            
                            <Link
                                :href="route('dashboard')"
                                class="block w-full py-4 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0 rounded-xl font-medium text-lg text-center transition-all duration-200 hover:bg-opacity-90"
                            >
                                {{ $t('wallet.deposit.everypayFailure.goToDashboard') }}
                            </Link>
                        </template>
                    </template>
                </div>

                <!-- Payment Details Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-4">
                    <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">
                        {{ isTransactionPayment ? $t('payment.everypaySuccess.paymentDetails') : $t('wallet.deposit.everypaySuccess.paymentDetails') }}
                    </h2>
                    
                    <div class="space-y-3">
                        <!-- Transaction details for transaction payments -->
                        <div v-if="isTransactionPayment && payment.transaction" class="py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-1 sm:space-y-0">
                                <span class="text-ex-gray5 dark:text-ex-gray5">{{ $t('payment.everypaySuccess.transactionCode') }}</span>
                                <span class="text-ex-black1 dark:text-ex-white font-mono text-sm break-all sm:text-right sm:max-w-xs lg:max-w-md">
                                    {{ payment.transaction.reference_code }}
                                </span>
                            </div>
                        </div>
                        
                        <div v-if="isTransactionPayment && payment.transaction" class="flex justify-between items-center py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ $t('payment.everypaySuccess.product') }}</span>
                            <span class="text-ex-black1 dark:text-ex-white">
                                {{ payment.transaction.product_title }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ isTransactionPayment ? $t('payment.everypaySuccess.amount') : $t('wallet.deposit.everypaySuccess.amount') }}</span>
                            <span class="text-ex-black1 dark:text-ex-white font-medium">
                                {{ $t('currency.euro') }}{{ payment.amount }}
                            </span>
                        </div>
                        
                        <div class="py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-1 sm:space-y-0">
                                <span class="text-ex-gray5 dark:text-ex-gray5">{{ isTransactionPayment ? $t('payment.everypaySuccess.reference') : $t('wallet.deposit.everypaySuccess.reference') }}</span>
                                <span class="text-ex-black1 dark:text-ex-white font-mono text-sm break-all sm:text-right sm:max-w-xs lg:max-w-md">
                                    {{ payment.reference }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-ex-gray2 dark:border-ex-black2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ isTransactionPayment ? $t('payment.everypaySuccess.status') : $t('wallet.deposit.everypaySuccess.status') }}</span>
                            <span v-if="isPaymentSuccessful" class="text-ex-success dark:text-dark-ex-success font-medium">
                                {{ isTransactionPayment ? $t('payment.everypaySuccess.completed') : $t('wallet.deposit.everypaySuccess.completed') }}
                            </span>
                            <span v-else class="text-ex-error dark:text-dark-ex-error font-medium">
                                {{ isTransactionPayment ? $t('payment.everypayFailure.failed') : $t('wallet.deposit.everypayFailure.failed') }}
                            </span>
                        </div>
                        
                        <!-- <div class="flex justify-between items-center py-2">
                            <span class="text-ex-gray5 dark:text-ex-gray5">{{ isTransactionPayment ? $t('payment.everypaySuccess.date') : $t('wallet.deposit.everypaySuccess.date') }}</span>
                            <span class="text-ex-black1 dark:text-ex-white">
                                {{ new Date(payment.created_at).toLocaleDateString() }}
                            </span>
                        </div> -->
                    </div>
                </div>

                
            </div>
        </ProfileLayout>
    </AppLayout>
</template>
