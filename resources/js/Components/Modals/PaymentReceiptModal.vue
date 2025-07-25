<script setup>
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    transaction: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close']);

const closeModal = () => {
    emit('close');
};

// Format date for display
const formatDate = (date) => {
    return new Date(date || new Date()).toLocaleDateString();
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="$t('payment.paymentReceipt')"
        @close="closeModal"
    >
        <div class="space-y-4">
            <!-- Transaction Details -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                <div class="text-center mb-4">
                    <div class="text-ex-success dark:text-dark-ex-success mb-2">
                        <Icon name="tick-circle" size="3xl" />
                    </div>
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-1">
                        {{ $t('payment.paymentSuccessful') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                        {{ $t('transaction.id') }}: {{ transaction.reference_code || transaction.id }}
                    </p>
                </div>
                
                <!-- Payment Details -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.amountPaid') }}:</span>
                        <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                            {{ $t('currency.euro') }}{{ transaction.product?.price || transaction.price }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.paymentMethod') }}:</span>
                        <span class="text-ex-black1 dark:text-dark-ex-black1">{{ $t('payment.wallet') }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.paidBy') }}:</span>
                        <div class="flex items-center gap-2">
                            <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-6 h-6 rounded-full">
                            <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.buyer.name }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.paymentDate') }}:</span>
                        <span class="text-ex-black1 dark:text-dark-ex-black1">
                            {{ formatDate() }}
                        </span>
                    </div>
                    
                    <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray3 my-3"></div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.product') }}:</span>
                        <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.product?.name || $t('payment.product') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Close Button -->
            <div class="text-center">
                <button @click="closeModal" 
                        class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                    {{ $t('common.close') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template> 