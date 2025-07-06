<script setup>
import Icon from '@/Components/Icon.vue';
import ShippingModal from '@/Components/Modals/ShippingModal.vue';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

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

const emit = defineEmits(['toggle-expand', 'transaction-updated']);

const showShippingModal = ref(false);

// Get current user ID
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId || 
           props.transaction.auth?.user?.id || 
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
});

// Check if step needs action buttons - only show to seller
const shouldShowActionButtons = () => {
    const status = props.transaction.status;
    const userId = currentUserId.value;
    return (status === 'waiting_shipping' || status === 'payment_confirmed') && userId === props.transaction.seller.id;
};

// Get deadline for shipping step
const getStepDeadline = () => {
    return '18:00'; // This would come from shipping deadline
};

// Handle shipping modal
const openShippingModal = () => {
    showShippingModal.value = true;
};

const closeShippingModal = () => {
    showShippingModal.value = false;
};

const handleShippingSubmitted = (updatedTransaction) => {
    emit('transaction-updated');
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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.sellerSend') }}</span>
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
                {{ $t('chat.steps.lastChanceToPost') }} {{ getStepDeadline() }}
            </div>
            
            <!-- Seller Info -->
            <div class="p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <img :src="transaction.seller.avatar" :alt="transaction.seller.name" class="w-10 h-10 rounded-full">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.seller.name }}</span>
                                <div v-if="transaction.seller.verified" class="text-ex-success dark:text-dark-ex-success">
                                    <Icon name="tick-circle" size="lg" />
                                </div>
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ transaction.seller.phone }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Recipient Address Button -->
                <button class="w-full mb-4 py-3 px-4 border-2 border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl flex items-center justify-center gap-2 text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="location" size="lg" />
                    {{ $t('chat.steps.recipientAddress') }}
                </button>
                
                <!-- Action buttons for shipping step -->
                <div v-if="shouldShowActionButtons()" class="flex gap-2 justify-center">
                    <button @click="openShippingModal" class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('chat.steps.iSent') }}
                    </button>
                    <button class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                        {{ $t('common.cancel') }}
                    </button>
                </div>
                
                <!-- Shipping details for completed step -->
                <div v-if="stepStatus === 'completed' && transaction.shipping" class="mt-4 p-3 bg-ex-gray2 dark:bg-dark-ex-gray3 rounded-xl">
                    <div class="text-ex-black1 dark:text-dark-ex-black3 font-semibold mb-2">
                        {{ $t('shipping.details') }}
                    </div>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('shipping.trackingCode') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.shipping.tracking_code }}</span>
                        </div>
                        <div v-if="transaction.shipping.website" class="flex justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('shipping.website') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black3">{{ transaction.shipping.website }}</span>
                        </div>
                        <div v-if="transaction.shipping.description" class="flex justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('shipping.description') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black3">{{ transaction.shipping.description }}</span>
                        </div>
                        <div v-if="transaction.shipping.shipped_at" class="flex justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('shipping.shippedAt') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black3">{{ transaction.shipping.shipped_at }}</span>
                        </div>
                        <div v-if="transaction.shipping.receipt_path" class="mt-3">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ $t('shipping.receipt') }}:</span>
                            <div class="mt-1">
                                <img :src="`/storage/${transaction.shipping.receipt_path}`" 
                                     alt="Shipping receipt" 
                                     class="max-w-full h-32 object-cover rounded-lg border border-ex-gray3 dark:border-dark-ex-gray4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Modal -->
        <ShippingModal
            :show="showShippingModal"
            :transaction="transaction"
            @close="closeShippingModal"
            @shipped="handleShippingSubmitted"
        />
    </div>
</template> 