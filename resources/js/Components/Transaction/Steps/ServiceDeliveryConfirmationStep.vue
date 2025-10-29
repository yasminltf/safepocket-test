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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.serviceDeliveryConfirmation.title') }}</span>
                <div class="flex items-center gap-2">
                    <!-- Show completion time when completed -->
                    <span v-if="stepStatus === 'completed' && serviceConfirmationCompletionTime" :class="serviceConfirmationCompletionClass" class="text-sm font-mono">{{ serviceConfirmationCompletionTime }}</span>
                    <div v-if="stepStatus === 'completed' && serviceConfirmationCompletionTime" :class="serviceConfirmationCompletionClass">
                        <Icon name="tick-circle" size="xl" />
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
                {{ getStepDescription() }}
            </div>

            <!-- Service Completion Info -->
            <div v-if="isServiceProvider && stepStatus === 'service_completed'" class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-2">
                    <Icon name="info-circle" size="lg" class="text-ex-success" />
                    <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                        {{ $t('chat.steps.serviceDeliveryConfirmation.completionInfo') }}
                    </span>
                </div>
                <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 leading-relaxed">
                    {{ $t('chat.steps.serviceDeliveryConfirmation.completionDescription') }}
                </p>
            </div>

            <!-- Client Actions -->
            <div v-if="isClient && transaction.status === 'service_completed'" class="space-y-3">
                <div class="flex gap-2">
                    <button @click.stop="openConfirmModal"
                            class="flex-1 bg-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-colors">
                        {{ $t('chat.steps.serviceDeliveryConfirmation.confirmDelivery') }}
                    </button>
                    <button @click.stop="reportProblem"
                            class="flex-1 bg-ex-warning text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-warning/90 transition-colors">
                        {{ $t('chat.steps.serviceDeliveryConfirmation.reportProblem') }}
                    </button>
                </div>
                <p class="text-xs text-ex-black3 dark:text-dark-ex-black3 text-center">
                    {{ $t('chat.steps.serviceDeliveryConfirmation.confirmDeliveryHint') }}
                </p>
            </div>

            <!-- Service Provider Info -->
            <div v-if="isServiceProvider" class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-2">
                    <Icon name="info-circle" size="lg" class="text-ex-info" />
                    <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">
                        {{ $t('chat.steps.serviceDeliveryConfirmation.providerInfo') }}
                    </span>
                </div>
                <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 leading-relaxed">
                    {{ $t('chat.steps.serviceDeliveryConfirmation.providerDescription') }}
                </p>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <BaseModal
            :show="showConfirmModal"
            :title="$t('chat.popups.serviceDeliveryConfirmation.title')"
            @update:show="(value) => showConfirmModal = value"
        >
            <div class="flex flex-col gap-6">
                <p class="text-ex-black dark:text-dark-ex-black text-center">
                    {{ $t('chat.popups.serviceDeliveryConfirmation.message') }}
                </p>

                <div class="flex items-center justify-center gap-4">
                    <button
                        @click="showConfirmModal = false"
                        class="px-6 py-3 rounded-xl border border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 text-sm font-medium transition-colors hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1"
                    >
                        {{ $t('chat.popups.serviceDeliveryConfirmation.cancel') }}
                    </button>
                    <button
                        @click="confirmServiceDelivery"
                        class="px-6 py-3 rounded-xl bg-ex-success dark:bg-dark-ex-success text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80"
                    >
                        {{ $t('chat.popups.serviceDeliveryConfirmation.confirm') }}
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
import { useCompletionTime } from '@/composables/useCompletionTime';

const { t } = useI18n();
const { showSuccess, showError } = useToast();

// Modal state
const showConfirmModal = ref(false);

// Get completion time for service confirmation
const serviceConfirmedAt = computed(() => {
    return props.transaction.service_confirmed_at;
});

const { 
    formattedCompletionTime: serviceConfirmationCompletionTime, 
    completionClass: serviceConfirmationCompletionClass 
} = useCompletionTime(serviceConfirmedAt);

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

const getStepDescription = () => {
    if (props.transaction.status === 'service_completed') {
        return t('chat.steps.serviceDeliveryConfirmation.waitingClientConfirmation');
    } else if (props.transaction.status === 'successful') {
        return t('chat.steps.serviceDeliveryConfirmation.completed');
    } else {
        return t('chat.steps.serviceDeliveryConfirmation.waitingStart');
    }
};

const openConfirmModal = () => {
    showConfirmModal.value = true;
};

const confirmServiceDelivery = async () => {
    showConfirmModal.value = false;
    
    try {
        const response = await axios.post(`/api/transactions/${props.transaction.id}/confirm-service-delivery`);
        
        if (response.data.success) {
            showSuccess(t('chat.steps.serviceDeliveryConfirmation.deliveryConfirmed'));
            emit('transaction-updated');
        } else {
            showError(response.data.message || t('chat.steps.serviceDeliveryConfirmation.confirmDeliveryError'));
        }
    } catch (error) {
        console.error('Error confirming service delivery:', error);
        showError(t('chat.steps.serviceDeliveryConfirmation.confirmDeliveryError'));
    }
};

const reportProblem = () => {
    router.visit(route('support.create'), {
        data: { transaction_id: props.transaction.id }
    });
};
</script>
