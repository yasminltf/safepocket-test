<script setup>
import Icon from '@/Components/Icon.vue';
import PaymentReceiptModal from '@/Components/Modals/PaymentReceiptModal.vue';
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';
import { useCountdown } from '@/composables/useCountdown';
import { useCompletionTime } from '@/composables/useCompletionTime';

const { showSuccess, showError } = useToast();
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
    },
    isInDispute: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['toggle-expand', 'transaction-updated']);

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

// Determine viewer role
const isBuyer = computed(() => !!(props.transaction.buyer && currentUserId.value === props.transaction.buyer.id));
const isSeller = computed(() => !!(props.transaction.seller && currentUserId.value === props.transaction.seller.id));

// Amount to show based on viewer (buyer: total to pay, seller: net to receive)
const displayAmount = computed(() => {
    const pb = props.transaction.paymentBreakdown;

    // Buyer amount
    if (isBuyer.value) {
        if (pb && typeof pb.total === 'number') return pb.total;
        // Fallback
        return parseFloat(props.transaction.price || props.transaction.product?.price || 0);
    }

    // Seller amount
    if (isSeller.value) {
        if (pb) {
            // If buyer pays shipping, backend provides seller view total including shipping minus commission
            if (pb.shippingPaidBy === 'buyer' && typeof pb.total === 'number') return pb.total;
            // Otherwise, seller receives product price minus seller commission
            if (typeof pb.productPrice === 'number' && typeof pb.sellerCommission === 'number') {
                return pb.productPrice - pb.sellerCommission;
            }
        }
        // Fallback
        return parseFloat(props.transaction.product?.price || props.transaction.price || 0);
    }

    // Default for other viewers
    return parseFloat(props.transaction.price || props.transaction.product?.price || 0);
});

const formattedDisplayAmount = computed(() => {
    const amount = Number(displayAmount.value || 0);
    return amount.toFixed(2);
});

// Check if step needs action buttons - only show to buyer
const shouldShowActionButtons = () => {
    const status = props.transaction.status;
    const userId = currentUserId.value;
    return status === 'waiting_payment' && props.transaction.buyer && userId === props.transaction.buyer.id;
};

// Get payment status text
const getPaymentStatus = () => {
    const status = props.transaction.status;
    switch (status) {
        case 'waiting_payment':
            return t('payment.waiting');
        case 'payment_confirmed':
        case 'waiting_shipping':
        case 'shipped':
        case 'delivered':
        case 'successful':
        case 'in_progress': // Service transaction: payment completed, service in progress
        case 'service_completed': // Service transaction: service completed by provider
            return `${t('currency.euro')}${formattedDisplayAmount.value} ${t('payment.paid')}`;
        case 'canceled':
        case 'expired':
            return t('payment.cancelledToPay');
        default:
            return t('payment.waiting');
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
        case 'in_progress': // Service transaction: payment completed, service in progress
        case 'service_completed': // Service transaction: service completed by provider
            return 'text-ex-success dark:text-dark-ex-success';
        case 'canceled':
        case 'expired':
            return 'text-ex-error dark:text-dark-ex-error';
        default:
            return 'text-ex-warning dark:text-dark-ex-warning';
    }
};

// Setup countdown for payment deadline
const paymentDeadline = computed(() => {
    if (props.transaction.deadlines?.payment?.deadline) {
        return props.transaction.deadlines.payment.deadline;
    }
    return props.transaction.payment_deadline;
});

const originalPaymentDuration = computed(() => {
    if (props.transaction.deadlines?.payment?.original_duration_seconds) {
        return props.transaction.deadlines.payment.original_duration_seconds;
    }
    // Default to 24 hours (86400 seconds) if no original duration is provided
    return 86400;
});

const { 
    formattedCountdown: paymentCountdown, 
    countdownClass: paymentCountdownClass,
    isExpired: isPaymentExpired
} = useCountdown(paymentDeadline, originalPaymentDuration);

// Get completion time for payment
const paymentCompletedAt = computed(() => {
    return props.transaction.payment_completed_at;
});

const { 
    formattedCompletionTime: paymentCompletionTime, 
    completionClass: paymentCompletionClass 
} = useCompletionTime(paymentCompletedAt);

// Get deadline for payment step (legacy support)
const getStepDeadline = () => {
    if (isPaymentExpired.value) {
        return t('transaction.deadlines.expired');
    }
    return paymentCountdown.value;
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    return paymentCountdown.value;
};

// Handle payment receipt modal
const openPaymentReceiptModal = () => {
    showPaymentReceiptModal.value = true;
};

const closePaymentReceiptModal = () => {
    showPaymentReceiptModal.value = false;
};

// Handle cancel transaction
const cancelTransaction = async () => {
    if (confirm(t('chat.cancel.confirmation'))) {
        try {
            const response = await axios.post(route('transaction.cancel', props.transaction.reference_code));

            if (response.data.success) {
                showSuccess(t('chat.cancel.success'));
                emit('transaction-updated');
            } else {
                showError(response.data.message || t('chat.cancel.error'));
            }
        } catch (error) {
            console.error('Error cancelling transaction:', error);
            const errorMessage = error.response?.data?.message || t('chat.cancel.error');
            showError(errorMessage);
        }
    }
};

// Get step classes
const getStepIconClass = () => {
    switch (props.stepStatus) {
        case 'completed':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'pending':
            return 'text-ex-warning dark:text-dark-ex-warning';
        default:
            return 'text-ex-gray3 dark:text-dark-ex-gray3';
    }
};

const getStepTextClass = () => {
    switch (props.stepStatus) {
        case 'completed':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'pending':
            return 'text-ex-warning dark:text-dark-ex-warning';
        default:
            return 'text-ex-gray3 dark:text-dark-ex-gray3';
    }
};

const hasDeadline = () => {
    return props.stepStatus === 'pending' && getStepDeadline();
};

const canExpandStep = () => {
    // Don't allow expansion if transaction is in dispute
    if (props.isInDispute) {
        return false;
    }
    return props.stepStatus === 'pending' || props.stepStatus === 'completed';
};

// Check if this is a service transaction
const isServiceTransaction = computed(() => {
    return props.transaction.transaction_type === 'service' || props.transaction.product?.type === 'service';
});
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
                <span :class="getStepTextClass()" class="font-semibold">{{ isServiceTransaction ? $t('chat.steps.clientPayment') : $t('chat.steps.buyerPayment') }}</span>
                <div class="flex items-center gap-2">
                    <!-- Show completion time when completed -->
                    <span v-if="stepStatus === 'completed' && paymentCompletionTime" :class="paymentCompletionClass" class="text-sm font-mono">{{ paymentCompletionTime }}</span>
                    <div v-if="stepStatus === 'completed' && paymentCompletionTime" :class="paymentCompletionClass">
                        <Icon name="tick-circle" size="xl" />
                    </div>
                    <!-- Show countdown when pending -->
                    <span v-else-if="hasDeadline()" :class="paymentCountdownClass" class="text-sm font-mono">{{ getUserFriendlyStepDeadline() }}</span>
                    <div v-else-if="hasDeadline()" :class="paymentCountdownClass">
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
        <div v-if="isExpanded && canExpandStep()" class="ml-8 space-y-4" :class="{ 'pt-2': stepStatus !== 'pending' }">
            <!-- Only show description when pending -->
            <div v-if="stepStatus === 'pending'" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                {{ isServiceTransaction ? $t('chat.steps.clientMustPay') : $t('chat.steps.buyerMustPay') }} {{ $t('currency.euro') }}{{ formattedDisplayAmount }} {{ $t('chat.steps.by') }} <span :class="paymentCountdownClass" class="font-mono">{{ getUserFriendlyStepDeadline() }}</span>.
            </div>

            <!-- Payment User -->
            <div v-if="transaction.buyer" class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-10 h-10 rounded-full">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.buyer.name }}</span>
                            <div v-if="transaction.buyer.verified" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="verify" size="sm" />
                            </div>
                        </div>

                    </div>
                </div>
                <div class="font-semibold" :class="getPaymentStatusClass()">
                    {{ getPaymentStatus() }}
                </div>
            </div>

            <!-- Payment Buttons -->
            <div v-if="shouldShowActionButtons()" class="flex gap-2 justify-center mt-4">
                <Link :href="route('transaction.payment', transaction.reference_code)"
                      class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl text-center">
                    {{ $t('chat.steps.pay') }} {{ $t('currency.euro') }}{{ formattedDisplayAmount }}
                </Link>
                <button @click="cancelTransaction" class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl hover:bg-ex-error hover:text-white transition-colors">
                    {{ $t('common.cancel') }}
                </button>
            </div>

            <!-- Show Payment Receipt Button for completed payments -->
            <div v-if="stepStatus === 'completed'" class="text-center mt-4">
                <button @click="openPaymentReceiptModal" class="px-6 py-3 border-2 border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 font-semibold rounded-xl">
                    {{ $t('payment.showPaymentReceipt') }}
                </button>
            </div>
        </div>

        <!-- Payment Receipt Modal -->
        <PaymentReceiptModal
            :show="showPaymentReceiptModal"
            :transaction="transaction"
            @close="closePaymentReceiptModal"
        />
    </div>
</template>
