<script setup>
import Icon from '@/Components/Icon.vue';
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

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

// Get deadline for payment step
const getStepDeadline = () => {
    return props.transaction.confirmation_deadline || '16:50';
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
            <div class="p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-10 h-10 rounded-full">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.buyer.name }}</span>
                                <div v-if="transaction.buyer.verified" class="text-ex-success dark:text-dark-ex-success">
                                    <Icon name="tick-circle" size="lg" />
                                </div>
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ transaction.buyer.phone }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Buttons -->
                <div v-if="shouldShowActionButtons()" class="flex gap-2 justify-center">
                    <Link :href="route('transaction.payment', transaction.id)" 
                          class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl text-center">
                        {{ $t('chat.steps.pay') }} ${{ transaction.price }}
                    </Link>
                    <button class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                        {{ $t('common.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template> 