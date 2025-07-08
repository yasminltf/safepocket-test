<script setup>
import Icon from '@/Components/Icon.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    stepStatus: {
        type: String,
        required: true
    },
    isExpanded: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['toggle-expand']);

// Modal state
const showPaymentReceiptModal = ref(false);

// Get current user ID
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId || 
           props.transaction.auth?.user?.id || 
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
});

// Check if step needs action buttons - only show to buyer
const shouldShowActionButtons = () => {
    const status = props.transaction.status;
    const userId = currentUserId.value;
    return status === 'waiting_payment' && userId === props.transaction.buyer.id;
};

// Get payment status text
const getPaymentStatus = () => {
    const status = props.transaction.status;
    switch (status) {
        case 'waiting_payment':
            return 'Waiting';
        case 'payment_confirmed':
        case 'waiting_shipping':
        case 'shipped':
        case 'delivered':
        case 'successful':
            return `$${props.transaction.product?.price || props.transaction.price}.00 Payed`;
        case 'canceled':
        case 'expired':
            return 'Cancelled To Pay';
        default:
            return 'Waiting';
    }
};

// Get payment status color
const getPaymentStatusClass = () => {
    const status = props.transaction.status;
    switch (status) {
        case 'payment_confirmed':
        case 'waiting_shipping':
        case 'shipped':
        case 'delivered':
        case 'successful':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'canceled':
        case 'expired':
            return 'text-ex-error dark:text-dark-ex-error';
        default:
            return 'text-ex-warning dark:text-dark-ex-warning';
    }
};

// Get deadline for payment step
const getStepDeadline = () => {
    return props.transaction.confirmation_deadline || '16:50';
};

// Handle payment receipt modal
const openPaymentReceiptModal = () => {
    showPaymentReceiptModal.value = true;
};

const closePaymentReceiptModal = () => {
    showPaymentReceiptModal.value = false;
};

// Get step classes
const getStepIconClass = () => {
    switch (props.stepStatus) {
        case 'completed':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'pending':
            return 'text-ex-warning dark:text-dark-ex-warning';
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
    }
};

const getStepTextClass = () => {
    switch (props.stepStatus) {
        case 'completed':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'pending':
            return 'text-ex-warning dark:text-dark-ex-warning';
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
    }
};

const hasDeadline = () => {
    return props.stepStatus === 'pending' && getStepDeadline();
};

const canExpandStep = () => {
    return props.stepStatus === 'pending' || props.stepStatus === 'completed';
};
</script>

<template>
    <div>
        <!-- Step Header -->
        <div class="flex items-center gap-4">
            <div class="w-4 h-4 z-2 rounded-full flex-shrink-0" style="z-index: 2 !important;">
                <div :class="getStepIconClass()">
                    <Icon name="Tick-Square" size="xl" />
                </div>
            </div>
            <div class="flex items-center justify-between flex-1">
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.buyerPayment') }}</span>
                <div class="flex items-center gap-2">
                    <span v-if="hasDeadline()" :class="getStepTextClass()" class="text-sm">{{ getStepDeadline() }}</span>
                    <div v-if="hasDeadline()" :class="getStepIconClass()">
                        <Icon name="timer" size="xl" />
                    </div>
                    <button v-if="canExpandStep()" @click.stop.prevent="$emit('toggle-expand')"
                        class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded }">
                        <Icon name="arrow-down" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Step Content -->
        <div v-if="isExpanded && canExpandStep()" class="ml-8 space-y-4">
            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                {{ $t('chat.steps.buyerMustPay') }} ${{ transaction.price }} {{ $t('chat.steps.by') }} {{ getStepDeadline() }}.
            </div>
            
            <!-- Payment User -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-10 h-10 rounded-full">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.buyer.name }}</span>
                            <div v-if="transaction.buyer.verified" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="tick-circle" size="sm" />
                            </div>
                        </div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ transaction.buyer.phone }}</div>
                    </div>
                </div>
                <div class="font-semibold" :class="getPaymentStatusClass()">
                    {{ getPaymentStatus() }}
                </div>
            </div>
            
            <!-- Payment Buttons -->
            <div v-if="shouldShowActionButtons()" class="flex gap-2 justify-center mt-4">
                <Link :href="route('transaction.payment', transaction.id)" 
                      class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl text-center">
                    {{ $t('chat.steps.pay') }} ${{ transaction.price }}
                </Link>
                <button class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                    {{ $t('common.cancel') }}
                </button>
            </div>

            <!-- Show Payment Receipt Button for completed payments -->
            <div v-if="stepStatus === 'completed'" class="text-center mt-4">
                <button @click="openPaymentReceiptModal" class="px-6 py-3 border-2 border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 font-semibold rounded-xl">
                    Show Payment Receipt
                </button>
            </div>
        </div>

        <!-- Payment Receipt Modal -->
        <BaseModal 
            :show="showPaymentReceiptModal" 
            title="Payment Receipt"
            @close="closePaymentReceiptModal"
        >
            <div class="space-y-4">
                <!-- Transaction Details -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                    <div class="text-center mb-4">
                        <div class="text-ex-success dark:text-dark-ex-success mb-2">
                            <Icon name="tick-circle" size="3xl" />
                        </div>
                        <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-1">
                            Payment Successful
                        </h3>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                            Transaction ID: {{ transaction.id }}
                        </p>
                    </div>
                    
                    <!-- Payment Details -->
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">Amount Paid:</span>
                            <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                                ${{ transaction.product?.price || transaction.price }}.00
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">Payment Method:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">Wallet</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">Paid By:</span>
                            <div class="flex items-center gap-2">
                                <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-6 h-6 rounded-full">
                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.buyer.name }}</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">Payment Date:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">
                                {{ new Date().toLocaleDateString() }}
                            </span>
                        </div>
                        
                        <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray3 my-3"></div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">Product:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.product?.name || 'Product' }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Close Button -->
                <div class="text-center">
                    <button @click="closePaymentReceiptModal" 
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        Close
                    </button>
                </div>
            </div>
        </BaseModal>
    </div>
</template> 