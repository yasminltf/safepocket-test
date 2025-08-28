<script setup>
import Icon from '@/Components/Icon.vue';
import { computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import axios from 'axios';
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
    },
    isInDispute: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['toggle-expand', 'transaction-updated', 'show-delivery-confirmation']);

// Get current user ID
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId ||
           props.transaction.auth?.user?.id ||
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
});

// Check if current user is the buyer
const isBuyer = computed(() => {
    return currentUserId.value === props.transaction.buyer_id;
});

// Check if current user is the seller
const isSeller = computed(() => {
    return currentUserId.value === props.transaction.seller_id;
});

// Check if step needs action buttons - only show to buyer
const shouldShowActionButtons = () => {
    const status = props.transaction.status;
    const userId = currentUserId.value;
    return (status === 'shipped' || status === 'waiting_delivery_confirmation') && userId === props.transaction.buyer_id;
};

// Get deadline for delivery step
const getStepDeadline = () => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.delivery) {
        const deadline = props.transaction.deadlines.delivery;
        if (deadline.is_expired) {
            return t('transaction.deadlines.expired');
        }
        return deadline.remaining_time;
    }

    // Fallback to hardcoded value
    return '20:00';
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.delivery) {
        const deadline = props.transaction.deadlines.delivery;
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

    // Fallback to hardcoded value
    return '20:00';
};

// Handle delivery confirmation
const handleDeliveryConfirmation = () => {
    emit('show-delivery-confirmation');
};

// Handle report problem
const handleReportProblem = () => {
    router.visit(route('support.create'), {
        data: { transaction_id: props.transaction.id }
    });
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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.buyerReceive') }}</span>
                <div class="flex items-center gap-2">
                    <!-- <span v-if="hasDeadline()" :class="getStepTextClass()" class="text-sm">{{ getUserFriendlyStepDeadline() }}</span>
                    <div v-if="hasDeadline()" :class="getStepIconClass()">
                        <Icon name="timer" size="xl" />
                    </div> -->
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
            <!-- Different text for buyer and seller -->
            <div v-if="isBuyer" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                {{ $t('chat.steps.buyerDeliveryInstructions') }}
            </div>
            <div v-else-if="isSeller" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                {{ $t('chat.steps.sellerDeliveryInstructions') }}
            </div>

            <!-- Action buttons for delivery step -->
            <div v-if="shouldShowActionButtons()" class="flex gap-2 justify-center">
                <button @click="handleDeliveryConfirmation" class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                    {{ $t('chat.popups.deliveryConfirmation.confirm') }}
                </button>
                <button @click="handleReportProblem" class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl hover:bg-ex-error hover:text-white transition-colors">
                    {{ $t('chat.popups.deliveryConfirmation.reportProblem') }}
                </button>
            </div>
        </div>
    </div>
</template>
