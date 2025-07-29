<script setup>
import { computed } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    title: {
        type: String,
        default: ''
    },
    message: {
        type: String,
        default: ''
    },
    email: {
        type: String,
        default: ''
    },
    invoiceNumber: {
        type: String,
        default: ''
    },
    receiptNumber: {
        type: String,
        default: ''
    },
    emailSent: {
        type: Boolean,
        default: true
    },
    type: {
        type: String,
        default: 'invoice', // 'invoice' or 'receipt'
        validator: (value) => ['invoice', 'receipt'].includes(value)
    }
});

const emit = defineEmits(['close']);

const closeModal = () => {
    emit('close');
};
</script>

<template>
    <BaseModal :show="show" @close="closeModal" :title="title">
        <div class="text-center space-y-6">
            <!-- Success Icon -->
            <div class="flex justify-center">
                <div class="w-20 h-20 bg-ex-success/10 rounded-full flex items-center justify-center">
                    <div class="text-ex-success">
                        <Icon name="check-circle" size="3xl" />
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div class="space-y-3">
                <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                    {{ type === 'receipt' ? $t('payment.receiptSuccess') : $t('payment.invoiceSuccess') }}
                </h3>
                <p class="text-ex-gray4 dark:text-dark-ex-gray4">
                    {{ message }}
                </p>
                <div v-if="type === 'invoice' && !emailSent" class="bg-ex-warning/10 border border-ex-warning/20 rounded-lg p-3">
                    <p class="text-ex-warning text-sm">
                        <Icon name="alert-triangle" size="sm" class="inline mr-1" />
                        Email delivery failed. Please check your spam folder or contact support if you don't receive the invoice.
                    </p>
                </div>
            </div>

            <!-- Invoice/Receipt Details -->
            <div v-if="invoiceNumber || receiptNumber || email" class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 space-y-2">
                <div v-if="type === 'receipt' && receiptNumber" class="flex items-center justify-between">
                    <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.receiptNumber') }}:</span>
                    <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ receiptNumber }}</span>
                </div>
                <div v-if="type === 'invoice' && invoiceNumber" class="flex items-center justify-between">
                    <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.invoiceNumber') }}:</span>
                    <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ invoiceNumber }}</span>
                </div>
                <div v-if="email" class="flex items-center justify-between">
                    <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                        {{ type === 'receipt' ? $t('payment.receiptSentToEmail') : $t('payment.sentToEmail') }}:
                    </span>
                    <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ email }}</span>
                </div>
            </div>

            <!-- Close Button -->
            <button 
                @click="closeModal"
                class="w-full py-4 px-6 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-semibold text-lg hover:bg-ex-success/90 transition-all duration-200"
            >
                {{ $t('common.ok') }}
            </button>
        </div>
    </BaseModal>
</template> 