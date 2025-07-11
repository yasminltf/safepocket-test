<script setup>
import { ref, computed } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import PaymentPinModal from './PaymentPinModal.vue';
import PaymentConfirmModal from './PaymentConfirmModal.vue';
import axios from 'axios';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    transaction: {
        type: Object,
        required: true
    },
    userWalletBalance: {
        type: Number,
        default: 0
    }
});

const emit = defineEmits(['close', 'payment-success']);

const activeTab = ref('wallet');
const isProcessing = ref(false);
const showPinModal = ref(false);
const showConfirmModal = ref(false);

const totalAmount = computed(() => {
    return props.transaction.paymentBreakdown?.total || parseFloat(props.transaction.price || 0);
});

const formattedWalletBalance = computed(() => {
    return `€${props.userWalletBalance.toFixed(2)}`;
});

const formattedTotalAmount = computed(() => {
    return `€${totalAmount.value.toFixed(2)}`;
});

const canPayByWallet = computed(() => {
    return props.userWalletBalance >= totalAmount.value;
});

const handlePayByWallet = async () => {
    if (!canPayByWallet.value) {
        // Show insufficient balance message
        return;
    }

    // Show PIN verification modal
    showPinModal.value = true;
};

const handlePinVerified = () => {
    // Close PIN modal and show confirmation modal
    showPinModal.value = false;
    showConfirmModal.value = true;
};

const handlePinError = (error) => {
    console.error('PIN verification failed:', error);
    // PIN modal will show the error, no need to do anything else
};

const handlePaymentSuccess = (paymentData) => {
    showConfirmModal.value = false;
    emit('payment-success', paymentData);
    closeModal();
};

const handlePaymentError = (errorMessage) => {
    showConfirmModal.value = false;
    console.error('Payment failed:', errorMessage);
    alert(errorMessage);
};

const closeModal = () => {
    emit('close');
    activeTab.value = 'wallet';
    isProcessing.value = false;
    showPinModal.value = false;
    showConfirmModal.value = false;
};

const goToDeposit = () => {
    window.location.href = route('wallet.deposit');
};
</script>

<template>
    <BaseModal :show="show" @close="closeModal" :title="$t('payment.paymentMethod')">
        <div class="space-y-6">
            <!-- Payment Method Tabs -->
            <div class="flex bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                <button 
                    @click="activeTab = 'wallet'"
                    :class="[
                        'flex-1 py-3 px-4 rounded-lg font-semibold transition-all duration-200',
                        activeTab === 'wallet' 
                            ? 'bg-ex-black dark:bg-dark-ex-white text-ex-white dark:text-dark-ex-black shadow-lg' 
                            : 'text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-black1 dark:hover:text-dark-ex-black1'
                    ]"
                >
                    {{ $t('payment.byWallet') }}
                </button>
                <button 
                    @click="activeTab = 'bank'"
                    :class="[
                        'flex-1 py-3 px-4 rounded-lg font-semibold transition-all duration-200',
                        activeTab === 'bank' 
                            ? 'bg-ex-black dark:bg-dark-ex-white text-ex-white dark:text-dark-ex-black shadow-lg' 
                            : 'text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-black1 dark:hover:text-dark-ex-black1'
                    ]"
                >
                    {{ $t('payment.byBank') }}
                </button>
            </div>

            <!-- Wallet Tab Content -->
            <div v-if="activeTab === 'wallet'" class="space-y-6">
                <!-- Wallet Balance -->
                <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="mt-1">
                                <Icon name="Wallet-3" size="2xl" class="text-white" />
                            </div>
                            <div>
                                <h3 class="text-ex-black1 dark:text-dark-ex-black1 font-semibold text-lg">
                                    {{ $t('payment.myWalletBalance') }}
                                </h3>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-ex-black1 dark:text-dark-ex-black1">
                            {{ formattedWalletBalance }}
                        </div>
                    </div>

                    <!-- Deposit Button -->
                    <button 
                        @click="goToDeposit"
                        class="w-full bg-transparent border-2 border-ex-success text-ex-success font-semibold py-3 px-4 rounded-xl hover:bg-ex-success hover:text-white transition-all duration-200"
                    >
                        <div class="flex items-center justify-center gap-2">
                            <Icon name="Plus-3" size="lg" />
                            {{ $t('payment.depositToWallet') }}
                        </div>
                    </button>
                </div>

                <!-- Payment Info -->
                <div class="rounded-xl p-4">
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm text-center">
                        {{ $t('payment.walletPaymentNote', { amount: formattedTotalAmount }) }}
                    </p>
                </div>

                <!-- Insufficient Balance Warning -->
                <div v-if="!canPayByWallet" class="bg-ex-error/10 border border-ex-error rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        <Icon name="warning-2" size="xl" class="text-ex-error" />
                        <div>
                            <p class="text-ex-error font-semibold">{{ $t('payment.insufficientBalance') }}</p>
                            <p class="text-ex-error text-sm">{{ $t('payment.pleaseDepositMore') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pay Button -->
                <button 
                    @click="handlePayByWallet"
                    :disabled="!canPayByWallet || isProcessing"
                    :class="[
                        'w-full py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200',
                        canPayByWallet && !isProcessing
                            ? 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90'
                            : 'bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray4 cursor-not-allowed'
                    ]"
                >
                    <div v-if="isProcessing" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('payment.processing') }}
                    </div>
                    <div v-else>
                        {{ $t('payment.pay') }}
                    </div>
                </button>
            </div>

            <!-- Bank Tab Content -->
            <div v-if="activeTab === 'bank'" class="space-y-6">
                <!-- Online Banking -->
                <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6 bg-ex-gray1 dark:bg-dark-ex-gray2 opacity-50 cursor-not-allowed">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="">
                                <Icon name="bank" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                {{ $t('payment.onlineBanking') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.fee') }}</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">€3</span>
                            <div class="w-6 h-6 rounded-full border-2 border-ex-gray3 dark:border-dark-ex-gray3"></div>
                        </div>
                    </div>
                </div>

                <!-- Visa/Mastercard -->
                <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6 bg-ex-gray1 dark:bg-dark-ex-gray2 opacity-50 cursor-not-allowed">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="mt-2">
                                <Icon name="master-card" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                {{ $t('payment.visaMastercard') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.fee') }}</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">€3</span>
                            <div class="w-6 h-6 rounded-full border-2 border-ex-gray3 dark:border-dark-ex-gray3"></div>
                        </div>
                    </div>
                </div>

                <!-- Payment by Invoice -->
                <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="">
                                <Icon name="receipt-2" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                {{ $t('payment.paymentByInvoice') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.fee') }}</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">€0</span>
                            <div class="w-6 h-6 rounded-full border-2 border-ex-gray3 dark:border-dark-ex-gray3"></div>
                        </div>
                    </div>
                </div>

                <button 
                    @click="handlePayByWallet"
                    :disabled="!canPayByWallet || isProcessing"
                    :class="[
                        'w-full py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200',
                        canPayByWallet && !isProcessing
                            ? 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90'
                            : 'bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray4 cursor-not-allowed'
                    ]"
                >
                    <div v-if="isProcessing" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('payment.processing') }}
                    </div>
                    <div v-else>
                        {{ $t('payment.totalAmount') }} {{ formattedTotalAmount }}
                    </div>
                </button>

                <!-- Total Amount -->
                <!-- <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-6">
                    <div class="text-center">
                        <h3 class="text-ex-white dark:text-dark-ex-black text-xl font-bold">
                            {{ $t('payment.totalAmount') }} {{ formattedTotalAmount }}
                        </h3>
                    </div>
                </div> -->

                <!-- Coming Soon Message -->
                <!-- <div class="bg-ex-warning/10 border border-ex-warning rounded-xl p-4">
                    <div class="text-center">
                        <p class="text-ex-warning font-semibold">{{ $t('payment.bankPaymentComingSoon') }}</p>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm mt-1">
                            {{ $t('payment.useWalletForNow') }}
                        </p>
                    </div>
                </div> -->
            </div>
        </div>

        <!-- PIN Verification Modal -->
        <PaymentPinModal
            :show="showPinModal"
            :amount="totalAmount"
            @update:show="showPinModal = $event"
            @pin-verified="handlePinVerified"
            @pin-error="handlePinError"
        />

        <!-- Payment Confirmation Modal -->
        <PaymentConfirmModal
            :show="showConfirmModal"
            :amount="totalAmount"
            :transaction="transaction"
            @update:show="showConfirmModal = $event"
            @payment-success="handlePaymentSuccess"
            @payment-error="handlePaymentError"
        />
    </BaseModal>
</template> 