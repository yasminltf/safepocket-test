<script setup>
import Icon from '@/Components/Icon.vue';
import PaymentReceiptModal from '@/Components/Modals/PaymentReceiptModal.vue';
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';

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
            return t('payment.waiting');
        case 'payment_confirmed':
        case 'waiting_shipping':
        case 'shipped':
        case 'delivered':
        case 'successful':
            return `${t('currency.euro')}${props.transaction.product?.price || props.transaction.price} ${t('payment.paid')}`;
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
    // Use the new deadline system if available
    if (props.transaction.deadlines?.payment) {
        const deadline = props.transaction.deadlines.payment;
        if (deadline.is_expired) {
            return t('transaction.deadlines.expired');
        }
        return deadline.remaining_time;
    }

    // Fallback to old system - use payment_deadline for payment step, not confirmation_deadline
    return props.transaction.payment_deadline || '--:--';
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.payment) {
        const deadline = props.transaction.deadlines.payment;
        if (deadline.is_expired) {
            return t('transaction.deadlines.expired');
        }

        const deadlineDate = new Date(deadline.deadline);
        const now = new Date();
        const diffInHours = Math.floor((deadlineDate - now) / (1000 * 60 * 60));

        if (diffInHours < 24) {
            // Less than 24 hours: show time like "10:21 AM"
            return deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        } else if (diffInHours < 48) {
            // 1-2 days: show "Tomorrow at 10:21 AM"
            return t('transaction.deadlines.tomorrowAt', {
                time: deadlineDate.toLocaleTimeString([], {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                })
            });
        } else {
            // More than 2 days: show full date like "Friday, August 21st at 10:21 AM"
            return deadlineDate.toLocaleDateString([], {
                weekday: 'long',
                month: 'long',
                day: 'numeric'
            }) + ' ' + t('transaction.deadlines.at') + ' ' + deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }
    }

    // Fallback to old system - use payment_deadline for payment step, not confirmation_deadline
    if (props.transaction.payment_deadline) {
        const deadlineDate = new Date(props.transaction.payment_deadline);
        const now = new Date();
        const diffInHours = Math.floor((deadlineDate - now) / (1000 * 60 * 60));

        if (diffInHours < 24) {
            return deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        } else if (diffInHours < 48) {
            return t('transaction.deadlines.tomorrowAt', {
                time: deadlineDate.toLocaleTimeString([], {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                })
            });
        } else {
            return deadlineDate.toLocaleDateString([], {
                weekday: 'long',
                month: 'long',
                day: 'numeric'
            }) + ' ' + t('transaction.deadlines.at') + ' ' + deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }
    }

    return '--:--';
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
                    <span v-if="hasDeadline()" :class="getStepTextClass()" class="text-sm">{{ getUserFriendlyStepDeadline() }}</span>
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
                    {{ $t('chat.steps.buyerMustPay') }} {{ $t('currency.euro') }}{{ transaction.price }} {{ $t('chat.steps.by') }} {{ getUserFriendlyStepDeadline() }}.
                </div>

            <!-- Payment User -->
            <div class="flex items-center justify-between">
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
                                            {{ $t('chat.steps.pay') }} {{ $t('currency.euro') }}{{ transaction.price }}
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
