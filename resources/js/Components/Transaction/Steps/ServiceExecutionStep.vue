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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.serviceExecution.title') }}</span>
                <div class="flex items-center gap-2">
                    <span v-if="hasDeadline()" :class="timeRemainingClass" class="text-sm font-mono">{{ getTimeRemaining() }}</span>
                    <div v-if="hasDeadline()" :class="timeRemainingClass">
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
                {{ getStepDescription() }}
            </div>

            <!-- Service Period -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-2">
                    <Icon name="calendar" size="lg" class="text-ex-success" />
                    <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                        {{ $t('chat.steps.serviceExecution.servicePeriod') }}
                    </span>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-ex-black3 dark:text-dark-ex-black3">
                            {{ $t('chat.steps.serviceExecution.startDate') }}:
                        </span>
                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                            {{ formatDate(transaction.service_start_date) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ex-black3 dark:text-dark-ex-black3">
                            {{ $t('chat.steps.serviceExecution.deadline') }}:
                        </span>
                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                            {{ formatDate(transaction.service_deadline) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ex-black3 dark:text-dark-ex-black3">
                            {{ $t('chat.steps.serviceExecution.timeRemaining') }}:
                        </span>
                        <span class="font-medium" :class="timeRemainingClass">
                            {{ getTimeRemaining() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Service Details -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-2">
                    <Icon name="document-text" size="lg" class="text-ex-success" />
                    <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                        {{ $t('chat.steps.serviceExecution.serviceDetails') }}
                    </span>
                </div>
                <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 leading-relaxed">
                    {{ transaction.service_details || $t('chat.steps.serviceExecution.noDetails') }}
                </p>
            </div>

            <!-- Provider Actions -->
            <div v-if="isServiceProvider && canMarkCompleted" class="space-y-3">
                <button @click.stop="openConfirmModal"
                        class="w-full bg-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-colors">
                    {{ $t('chat.steps.serviceExecution.markCompleted') }}
                </button>
                <p class="text-xs text-ex-black3 dark:text-dark-ex-black3 text-center">
                    {{ $t('chat.steps.serviceExecution.markCompletedHint') }}
                </p>
            </div>

            <!-- Client Actions -->
            <div v-if="isClient && transaction.status === 'completed'" class="space-y-3">
                <div class="flex gap-2">
                    <button @click.stop="confirmServiceDelivery"
                            class="flex-1 bg-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-colors">
                        {{ $t('chat.steps.serviceExecution.confirmDelivery') }}
                    </button>
                    <button @click.stop="reportProblem"
                            class="flex-1 bg-ex-warning text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-warning/90 transition-colors">
                        {{ $t('chat.steps.serviceExecution.reportProblem') }}
                    </button>
                </div>
                <p class="text-xs text-ex-black3 dark:text-dark-ex-black3 text-center">
                    {{ $t('chat.steps.serviceExecution.confirmDeliveryHint') }}
                </p>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <BaseModal
            :show="showConfirmModal"
            :title="$t('chat.popups.serviceExecution.title')"
            @update:show="(value) => showConfirmModal = value"
        >
            <div class="flex flex-col gap-6">
                <p class="text-ex-black dark:text-dark-ex-black text-center">
                    {{ $t('chat.popups.serviceExecution.message') }}
                </p>

                <div class="flex items-center justify-center gap-4">
                    <button
                        @click="showConfirmModal = false"
                        class="px-6 py-3 rounded-xl border border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 text-sm font-medium transition-colors hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1"
                    >
                        {{ $t('chat.popups.serviceExecution.cancel') }}
                    </button>
                    <button
                        @click="markServiceCompleted"
                        class="px-6 py-3 rounded-xl bg-ex-success dark:bg-dark-ex-success text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80"
                    >
                        {{ $t('chat.popups.serviceExecution.confirm') }}
                    </button>
                </div>
            </div>
        </BaseModal>
    </div>
</template>

<script setup>
import Icon from '@/Components/Icon.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';

const { t } = useI18n();
const { showSuccess, showError } = useToast();

// Modal state
const showConfirmModal = ref(false);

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
    return props.stepStatus === 'pending' && getTimeRemaining() !== '-';
};

const canExpandStep = () => {
    // Don't allow expansion if transaction is in dispute
    if (props.isInDispute) {
        return false;
    }
    return props.stepStatus === 'pending' || props.stepStatus === 'completed';
};

const isServiceProvider = computed(() => {
    return props.transaction.seller_id === props.transaction.currentUserId;
});

const isClient = computed(() => {
    return props.transaction.buyer_id === props.transaction.currentUserId;
});

const canMarkCompleted = computed(() => {
    return isServiceProvider.value && ['in_progress', 'accepted'].includes(props.transaction.status);
});

const timeRemainingClass = computed(() => {
    const timeRemaining = getTimeRemaining();
    if (timeRemaining.includes('expired') || timeRemaining.includes('overdue')) {
        return 'text-ex-error';
    }
    if (timeRemaining.includes('day') && parseInt(timeRemaining) <= 1) {
        return 'text-ex-warning';
    }
    return 'text-ex-success';
});

const getStepDescription = () => {
    if (props.transaction.status === 'in_progress') {
        return t('chat.steps.serviceExecution.inProgress');
    } else if (props.transaction.status === 'completed') {
        return t('chat.steps.serviceExecution.waitingClientConfirmation');
    } else if (props.transaction.status === 'successful') {
        return t('chat.steps.serviceExecution.completed');
    } else {
        return t('chat.steps.serviceExecution.waitingStart');
    }
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString();
};

const getTimeRemaining = () => {
    if (!props.transaction.service_deadline) return '-';
    
    const now = new Date();
    const deadline = new Date(props.transaction.service_deadline);
    const diffTime = deadline - now;
    
    if (diffTime < 0) {
        return t('chat.steps.serviceExecution.overdue');
    }
    
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 1) {
        return t('chat.steps.serviceExecution.oneDayRemaining');
    } else if (diffDays < 7) {
        return t('chat.steps.serviceExecution.daysRemaining', { days: diffDays });
    } else {
        const weeks = Math.ceil(diffDays / 7);
        return t('chat.steps.serviceExecution.weeksRemaining', { weeks });
    }
};

const openConfirmModal = () => {
    showConfirmModal.value = true;
};

const markServiceCompleted = async () => {
    showConfirmModal.value = false;
    
    try {
        const response = await axios.post(`/api/transactions/${props.transaction.id}/mark-service-completed`);
        
        if (response.data.success) {
            showSuccess(t('chat.steps.serviceExecution.markedCompleted'));
            emit('transaction-updated');
        } else {
            showError(response.data.message || t('chat.steps.serviceExecution.markCompletedError'));
        }
    } catch (error) {
        console.error('Error marking service completed:', error);
        showError(t('chat.steps.serviceExecution.markCompletedError'));
    }
};

const confirmServiceDelivery = async () => {
    try {
        const response = await axios.post(`/api/transactions/${props.transaction.id}/confirm-service-delivery`);
        
        if (response.data.success) {
            showSuccess(t('chat.steps.serviceExecution.deliveryConfirmed'));
            emit('transaction-updated');
        } else {
            showError(response.data.message || t('chat.steps.serviceExecution.confirmDeliveryError'));
        }
    } catch (error) {
        console.error('Error confirming service delivery:', error);
        showError(t('chat.steps.serviceExecution.confirmDeliveryError'));
    }
};

const reportProblem = () => {
    router.visit(route('support.create'), {
        data: { transaction_id: props.transaction.id }
    });
};
</script>
