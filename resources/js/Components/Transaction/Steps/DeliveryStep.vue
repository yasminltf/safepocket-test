<script setup>
import Icon from '@/Components/Icon.vue';
import { computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import axios from 'axios';
import { useI18n } from 'vue-i18n';
import { useCountdown } from '@/composables/useCountdown';
import { useCompletionTime } from '@/composables/useCompletionTime';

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

// Setup countdown for delivery deadline
const deliveryDeadline = computed(() => {
    if (props.transaction.deadlines?.delivery?.deadline) {
        return props.transaction.deadlines.delivery.deadline;
    }
    return null;
});

const originalDeliveryDuration = computed(() => {
    if (props.transaction.deadlines?.delivery?.original_duration_seconds) {
        return props.transaction.deadlines.delivery.original_duration_seconds;
    }
    // Default to 72 hours (259200 seconds) if no original duration is provided
    return 259200;
});

const { 
    formattedCountdown: deliveryCountdown, 
    countdownClass: deliveryCountdownClass,
    isExpired: isDeliveryExpired
} = useCountdown(deliveryDeadline, originalDeliveryDuration);

// Get completion time for delivery
const deliveryCompletedAt = computed(() => {
    return props.transaction.shipping?.delivered_at;
});

const { 
    formattedCompletionTime: deliveryCompletionTime, 
    completionClass: deliveryCompletionClass 
} = useCompletionTime(deliveryCompletedAt);

// Get deadline for delivery step (legacy support)
const getStepDeadline = () => {
    if (!deliveryDeadline.value) return null;
    if (isDeliveryExpired.value) {
        return t('transaction.deadlines.expired');
    }
    return deliveryCountdown.value;
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    if (!deliveryDeadline.value) return null;
    return deliveryCountdown.value;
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
                    <!-- Show completion time when completed -->
                    <span v-if="stepStatus === 'completed' && deliveryCompletionTime" :class="deliveryCompletionClass" class="text-sm font-mono">{{ deliveryCompletionTime }}</span>
                    <div v-if="stepStatus === 'completed' && deliveryCompletionTime" :class="deliveryCompletionClass">
                        <Icon name="tick-circle" size="xl" />
                    </div>
                    <!-- Show countdown when pending -->
                    <span v-else-if="hasDeadline()" :class="deliveryCountdownClass" class="text-sm font-mono">{{ getUserFriendlyStepDeadline() }}</span>
                    <div v-else-if="hasDeadline()" :class="deliveryCountdownClass">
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
            <div v-if="stepStatus === 'pending' && isBuyer" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                {{ $t('chat.steps.buyerDeliveryInstructions') }}
            </div>
            <div v-else-if="stepStatus === 'pending' && isSeller" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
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
