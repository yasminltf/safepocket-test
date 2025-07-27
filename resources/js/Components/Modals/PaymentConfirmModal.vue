<script setup>
import { ref, computed } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    amount: {
        type: Number,
        required: true
    },
    transaction: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['update:show', 'payment-success', 'payment-error']);

const isProcessing = ref(false);

const formattedAmount = computed(() => {
    return `${t('currency.euro')}${props.amount.toFixed(2)}`;
});

const handlePayment = async () => {
    isProcessing.value = true;
    
    try {
        const response = await axios.post(route('transaction.pay', props.transaction.reference_code), {
            method: 'wallet',
            amount: props.amount
        });
        
        if (response.data.success) {
            emit('payment-success', {
                method: 'wallet',
                amount: props.amount,
                transaction: response.data.transaction,
                receiptNumber: response.data.receiptNumber,
                email: response.data.email
            });
        } else {
            emit('payment-error', response.data.message);
        }
    } catch (error) {
        console.error('Payment failed:', error);
        const errorMessage = error.response?.data?.message || 'An error occurred while processing the payment.';
        emit('payment-error', errorMessage);
    } finally {
        isProcessing.value = false;
    }
};

const closeModal = () => {
    emit('update:show', false);
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="$t('payment.paymentByWallet')"
        @update:show="$emit('update:show', $event)"
        :closable="false"
    >
        <div class="space-y-6">
            <!-- Amount Display -->
            <div class="text-center">
                <div class="text-4xl font-bold text-ex-white dark:text-dark-ex-black3 mb-2">
                    -{{ formattedAmount }}
                </div>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">
                    {{ $t('payment.walletDeductionNote', { amount: formattedAmount }) }}
                </p>
            </div>

            <!-- Payment Button -->
            <button 
                @click="handlePayment"
                :disabled="isProcessing"
                :class="[
                    'w-full py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200',
                    isProcessing
                        ? 'bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray4 cursor-not-allowed'
                        : 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90'
                ]"
            >
                <div v-if="isProcessing" class="flex items-center justify-center gap-2">
                    <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    {{ $t('payment.processing') }}
                </div>
                <div v-else>
                    {{ $t('payment.pay') }} {{ formattedAmount }}
                </div>
            </button>
        </div>
    </BaseModal>
</template> 