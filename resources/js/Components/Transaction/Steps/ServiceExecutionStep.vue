<template>
    <div class="flex items-start gap-4 relative z-10 cursor-pointer" 
         @click="isClickable && $emit('toggle-expand')">
        
        <!-- Status Icon -->
        <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center"
             :class="statusClasses">
            <Icon :name="statusIcon" :size="stepStatus === 'completed' ? 'lg' : 'xl'" 
                  class="text-white" />
        </div>

        <!-- Content -->
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1">
                        {{ $t('transaction.steps.serviceExecution.title') }}
                    </h3>
                    <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 mt-1">
                        {{ getStepDescription() }}
                    </p>
                </div>
                
                <!-- Expand Arrow -->
                <div v-if="isClickable" 
                     class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                     :class="{ 'rotate-180': isExpanded }">
                    <Icon name="arrow-down" size="xl" />
                </div>
            </div>

            <!-- Expandable Details -->
            <div v-if="isExpanded" class="mt-4 space-y-4">
                
                <!-- Service Period -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <Icon name="calendar" size="lg" class="text-ex-success" />
                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                            {{ $t('transaction.steps.serviceExecution.servicePeriod') }}
                        </span>
                    </div>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-ex-black3 dark:text-dark-ex-black3">
                                {{ $t('transaction.steps.serviceExecution.startDate') }}:
                            </span>
                            <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                                {{ formatDate(transaction.service_start_date) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ex-black3 dark:text-dark-ex-black3">
                                {{ $t('transaction.steps.serviceExecution.deadline') }}:
                            </span>
                            <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                                {{ formatDate(transaction.service_deadline) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ex-black3 dark:text-dark-ex-black3">
                                {{ $t('transaction.steps.serviceExecution.timeRemaining') }}:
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
                            {{ $t('transaction.steps.serviceExecution.serviceDetails') }}
                        </span>
                    </div>
                    <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 leading-relaxed">
                        {{ transaction.service_details || $t('transaction.steps.serviceExecution.noDetails') }}
                    </p>
                </div>

                <!-- Provider Actions -->
                <div v-if="isServiceProvider && canMarkCompleted" class="space-y-3">
                    <button @click.stop="markServiceCompleted"
                            class="w-full bg-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-colors">
                        {{ $t('transaction.steps.serviceExecution.markCompleted') }}
                    </button>
                    <p class="text-xs text-ex-black3 dark:text-dark-ex-black3 text-center">
                        {{ $t('transaction.steps.serviceExecution.markCompletedHint') }}
                    </p>
                </div>

                <!-- Client Actions -->
                <div v-if="isClient && transaction.status === 'service_completed'" class="space-y-3">
                    <div class="flex gap-2">
                        <button @click.stop="confirmServiceDelivery"
                                class="flex-1 bg-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-colors">
                            {{ $t('transaction.steps.serviceExecution.confirmDelivery') }}
                        </button>
                        <button @click.stop="reportProblem"
                                class="flex-1 bg-ex-warning text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-warning/90 transition-colors">
                            {{ $t('transaction.steps.serviceExecution.reportProblem') }}
                        </button>
                    </div>
                    <p class="text-xs text-ex-black3 dark:text-dark-ex-black3 text-center">
                        {{ $t('transaction.steps.serviceExecution.confirmDeliveryHint') }}
                    </p>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import Icon from '@/Components/Icon.vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';

const { t } = useI18n();
const { showSuccess, showError } = useToast();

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

const isClickable = computed(() => !props.isInDispute && props.stepStatus !== 'inactive');

const statusClasses = computed(() => {
    switch (props.stepStatus) {
        case 'completed':
            return 'bg-ex-success';
        case 'pending':
            return 'bg-ex-warning';
        default:
            return 'bg-ex-gray3 dark:bg-dark-ex-gray3';
    }
});

const statusIcon = computed(() => {
    switch (props.stepStatus) {
        case 'completed':
            return 'tick-circle';
        case 'pending':
            return 'clock';
        default:
            return 'briefcase';
    }
});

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
        return t('transaction.steps.serviceExecution.inProgress');
    } else if (props.transaction.status === 'service_completed') {
        return t('transaction.steps.serviceExecution.waitingClientConfirmation');
    } else if (props.transaction.status === 'successful') {
        return t('transaction.steps.serviceExecution.completed');
    } else {
        return t('transaction.steps.serviceExecution.waitingStart');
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
        return t('transaction.steps.serviceExecution.overdue');
    }
    
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 1) {
        return t('transaction.steps.serviceExecution.oneDayRemaining');
    } else if (diffDays < 7) {
        return t('transaction.steps.serviceExecution.daysRemaining', { days: diffDays });
    } else {
        const weeks = Math.ceil(diffDays / 7);
        return t('transaction.steps.serviceExecution.weeksRemaining', { weeks });
    }
};

const markServiceCompleted = async () => {
    try {
        const response = await axios.post(`/api/transactions/${props.transaction.id}/mark-service-completed`);
        
        if (response.data.success) {
            showSuccess(t('transaction.steps.serviceExecution.markedCompleted'));
            emit('transaction-updated');
        } else {
            showError(response.data.message || t('transaction.steps.serviceExecution.markCompletedError'));
        }
    } catch (error) {
        console.error('Error marking service completed:', error);
        showError(t('transaction.steps.serviceExecution.markCompletedError'));
    }
};

const confirmServiceDelivery = async () => {
    try {
        const response = await axios.post(`/api/transactions/${props.transaction.id}/confirm-service-delivery`);
        
        if (response.data.success) {
            showSuccess(t('transaction.steps.serviceExecution.deliveryConfirmed'));
            emit('transaction-updated');
        } else {
            showError(response.data.message || t('transaction.steps.serviceExecution.confirmDeliveryError'));
        }
    } catch (error) {
        console.error('Error confirming service delivery:', error);
        showError(t('transaction.steps.serviceExecution.confirmDeliveryError'));
    }
};

const reportProblem = () => {
    router.visit(route('support.create'), {
        data: { transaction_id: props.transaction.id }
    });
};
</script>
