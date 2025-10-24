<script setup>
import Icon from '@/Components/Icon.vue';
import ShippingModal from '@/Components/Modals/ShippingModal.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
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

const emit = defineEmits(['toggle-expand', 'transaction-updated']);

const showShippingModal = ref(false);
const showShippingReceiptModal = ref(false);
const showAddressModal = ref(false);
const showMapModal = ref(false);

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
    return (status === 'waiting_shipping' || status === 'payment_confirmed') && props.transaction.seller && userId === props.transaction.seller.id;
};

// Check if cancel button should be shown - not if payment is confirmed
const shouldShowCancelButton = () => {
    const status = props.transaction.status;
    return !['payment_confirmed', 'waiting_shipping', 'shipped', 'delivered', 'successful'].includes(status);
};

// Get shipping status text
const getShippingStatus = () => {
    const status = props.transaction.status;
    switch (status) {
        case 'waiting_shipping':
        case 'payment_confirmed':
            return t('shippingStep.status.waiting');
        case 'shipped':
        case 'delivered':
        case 'successful':
            return t('shippingStep.status.sent');
        case 'canceled':
        case 'expired':
            return t('shippingStep.status.cancelled');
        default:
            return t('shippingStep.status.waiting');
    }
};

// Get shipping status color
const getShippingStatusClass = () => {
    const status = props.transaction.status;
    switch (status) {
        case 'shipped':
        case 'delivered':
        case 'successful':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'waiting_shipping':
        case 'payment_confirmed':
            return 'text-ex-warning dark:text-dark-ex-warning';
        case 'canceled':
        case 'expired':
            return 'text-ex-error dark:text-dark-ex-error';
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
    }
};

// Check if recipient address should show arrow
const shouldShowAddressArrow = () => {
    const status = props.transaction.status;
    return ['shipped', 'delivered', 'successful', 'canceled', 'expired'].includes(status);
};

// Setup countdown for shipping deadline
const shippingDeadline = computed(() => {
    if (props.transaction.deadlines?.shipping?.deadline) {
        return props.transaction.deadlines.shipping.deadline;
    }
    return null;
});

const originalShippingDuration = computed(() => {
    if (props.transaction.deadlines?.shipping?.original_duration_seconds) {
        return props.transaction.deadlines.shipping.original_duration_seconds;
    }
    // Default to 48 hours (172800 seconds) if no original duration is provided
    return 172800;
});

const { 
    formattedCountdown: shippingCountdown, 
    countdownClass: shippingCountdownClass,
    isExpired: isShippingExpired
} = useCountdown(shippingDeadline, originalShippingDuration);

// Get completion time for shipping
const shippingCompletedAt = computed(() => {
    return props.transaction.shipping?.shipped_at;
});

const { 
    formattedCompletionTime: shippingCompletionTime, 
    completionClass: shippingCompletionClass 
} = useCompletionTime(shippingCompletedAt);

// Get deadline for shipping step (legacy support)
const getStepDeadline = () => {
    if (!shippingDeadline.value) return '18:30';
    if (isShippingExpired.value) {
        return t('transaction.deadlines.expired');
    }
    return shippingCountdown.value;
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    if (!shippingDeadline.value) return '18:30';
    return shippingCountdown.value;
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

// Handle shipping receipt modal
const openShippingReceiptModal = () => {
    showShippingReceiptModal.value = true;
};

const closeShippingReceiptModal = () => {
    showShippingReceiptModal.value = false;
};

// Handle address modal
const openAddressModal = () => {
    showAddressModal.value = true;
};

const closeAddressModal = () => {
    showAddressModal.value = false;
};

// Handle map modal
const openMapModal = () => {
    showMapModal.value = true;
};

const closeMapModal = () => {
    showMapModal.value = false;
};

const openGoogleMaps = () => {
    if (props.transaction.parcel_machine && props.transaction.parcel_machine.x_coordinate && props.transaction.parcel_machine.y_coordinate) {
        const url = `https://www.google.com/maps?q=${props.transaction.parcel_machine.y_coordinate},${props.transaction.parcel_machine.x_coordinate}`;
        window.open(url, '_blank');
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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.sellerSend') }}</span>
                <div class="flex items-center gap-2">
                    <!-- Show completion time when completed -->
                    <span v-if="stepStatus === 'completed' && shippingCompletionTime" :class="shippingCompletionClass" class="text-sm font-mono">{{ shippingCompletionTime }}</span>
                    <div v-if="stepStatus === 'completed' && shippingCompletionTime" :class="shippingCompletionClass">
                        <Icon name="tick-circle" size="xl" />
                    </div>
                    <!-- Show countdown when pending -->
                    <span v-else-if="hasDeadline()" :class="shippingCountdownClass" class="text-sm font-mono">{{ getUserFriendlyStepDeadline() }}</span>
                    <div v-else-if="hasDeadline()" :class="shippingCountdownClass">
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
                {{ $t('chat.steps.lastChanceToPost') }} <span :class="shippingCountdownClass" class="font-mono">{{ getUserFriendlyStepDeadline() }}</span>
            </div>

            <!-- Seller Info -->
            <div v-if="transaction.seller" class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img :src="transaction.seller.avatar" :alt="transaction.seller.name" class="w-10 h-10 rounded-full">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.seller.name }}</span>
                            <div v-if="transaction.seller.verified" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="verify" size="sm" />
                            </div>
                        </div>

                    </div>
                </div>
                <div class="font-semibold" :class="getShippingStatusClass()">
                    {{ getShippingStatus() }}
                </div>
            </div>

            <!-- Recipient Address Button -->
            <div class="mt-4 flex justify-center">
                <button @click="openAddressModal" class="w-full sm:w-auto sm:px-8 py-3 px-4 border border-ex-black1 dark:border-dark-ex-black1 rounded-xl flex items-center justify-center gap-2 text-ex-black1 dark:text-dark-ex-black1">
                    <Icon name="Location" size="lg" />
                    <span>{{ $t('chat.steps.recipientAddress') }}</span>
                    <Icon v-if="shouldShowAddressArrow()" name="arrow-right" size="lg" class="ml-auto" />
                </button>
            </div>

            <!-- Action buttons for shipping step - Only for seller -->
            <div v-if="shouldShowActionButtons()" class="flex flex-col sm:flex-row gap-3 mt-4 sm:justify-center">
                <button @click="openShippingModal" class="w-full sm:w-auto sm:px-8 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                    <Icon name="truck-time" size="lg" class="mr-1" />
                    {{ $t('chat.steps.iSent') }}
                </button>
                <button v-if="shouldShowCancelButton()" class="w-full sm:w-auto sm:px-8 py-3 border border-ex-error dark:border-dark-ex-error text-ex-error dark:text-dark-ex-error font-semibold rounded-xl">
                    {{ $t('common.cancel') }}
                </button>
            </div>

            <!-- Show Shipping Receipt Button for completed shipments -->
            <div v-if="stepStatus === 'completed'" class="text-center mt-4">
                <button @click="openShippingReceiptModal" class="px-6 py-3 border-2 border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 font-semibold rounded-xl">
                    {{ $t('shippingStep.showReceipt') }}
                </button>
            </div>

            <!-- Shipping details for completed step -->
            <!-- <div v-if="stepStatus === 'completed' && transaction.shipping" class="mt-4 p-3 bg-ex-gray2 dark:bg-dark-ex-gray3 rounded-xl">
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
                            <img :src="transaction.shipping.receipt_path.startsWith('shipping-receipts/') ? route('shipping.receipts.get', encodeURIComponent(transaction.shipping.receipt_path)) : (transaction.shipping.receipt_path && !transaction.shipping.receipt_path.startsWith('/storage/') && !transaction.shipping.receipt_path.startsWith('http') ? route('shipping.receipts.get', encodeURIComponent('shipping-receipts/' + transaction.shipping.receipt_path)) : `/storage/${transaction.shipping.receipt_path}`)"
                                 alt="Shipping receipt"
                                 class="max-w-full h-32 object-cover rounded-lg border border-ex-gray3 dark:border-dark-ex-gray4">
                        </div>
                    </div>
                </div>
            </div> -->
        </div>

        <!-- Shipping Modal -->
        <ShippingModal
            :show="showShippingModal"
            :transaction="transaction"
            @close="closeShippingModal"
            @shipped="handleShippingSubmitted"
        />

        <!-- Shipping Receipt Modal -->
        <BaseModal
            :show="showShippingReceiptModal"
            :title="$t('shippingStep.receiptTitle')"
            @close="closeShippingReceiptModal"
        >
            <div class="space-y-4">
                <!-- Shipping Details -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                    <div class="text-center mb-4">
                        <div class="text-ex-success dark:text-dark-ex-success mb-2">
                            <Icon name="truck-time" size="3xl" />
                        </div>
                        <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-1">
                            {{ $t('shippingStep.packageShipped') }}
                        </h3>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                            {{ $t('shippingStep.transactionIdLabel') }}: {{ transaction.reference_code || transaction.id }}
                        </p>
                    </div>

                    <!-- Shipping Details -->
                    <div class="space-y-3" v-if="transaction.shipping">
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('shippingStep.trackingCodeLabel') }}:</span>
                            <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                                {{ transaction.shipping.tracking_code || 'N/A' }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center" v-if="transaction.shipping.website">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('shippingStep.websiteLabel') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.shipping.website }}</span>
                        </div>

                        <div v-if="transaction.seller" class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('shippingStep.shippedByLabel') }}:</span>
                            <div class="flex items-center gap-2">
                                <img :src="transaction.seller.avatar" :alt="transaction.seller.name" class="w-6 h-6 rounded-full">
                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.seller.name }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center" v-if="transaction.shipping.shipped_at">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('shippingStep.shippingDateLabel') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">
                                {{ new Date(transaction.shipping.shipped_at).toLocaleDateString() }}
                            </span>
                        </div>

                        <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray3 my-3"></div>

                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('shippingStep.productLabel') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.product?.name || 'Product' }}</span>
                        </div>

                        <div class="flex justify-between items-center" v-if="transaction.shipping.description">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('shippingStep.descriptionLabel') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1">{{ transaction.shipping.description }}</span>
                        </div>

                        <!-- Shipping Receipt Image -->
                        <div v-if="transaction.shipping.receipt_path" class="mt-4">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm block mb-2">{{ $t('shippingStep.receiptLabel') }}:</span>
                            <img :src="transaction.shipping.receipt_path.startsWith('shipping-receipts/') ? route('shipping.receipts.get', encodeURIComponent(transaction.shipping.receipt_path)) : (transaction.shipping.receipt_path && !transaction.shipping.receipt_path.startsWith('/storage/') && !transaction.shipping.receipt_path.startsWith('http') ? route('shipping.receipts.get', encodeURIComponent('shipping-receipts/' + transaction.shipping.receipt_path)) : `/storage/${transaction.shipping.receipt_path}`)"
                                 alt="Shipping receipt"
                                 class="w-full max-h-96 object-contain rounded-lg border border-ex-gray3 dark:border-dark-ex-gray4">
                        </div>
                    </div>
                </div>

                <!-- Close Button -->
                <div class="text-center">
                    <button @click="closeShippingReceiptModal"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('common.close') }}
                    </button>
                </div>
            </div>
        </BaseModal>

        <!-- Address Modal -->
        <BaseModal
            :show="showAddressModal"
            :title="$t('shippingStep.addressTitle')"
            @close="closeAddressModal"
        >
            <div class="space-y-4">
                <!-- Address Details -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                    <div class="text-center mb-4">
                        <div class="text-ex-primary dark:text-dark-ex-primary mb-2">
                            <Icon name="location" size="3xl" />
                        </div>
                        <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-1">
                            {{ $t('shippingStep.deliveryAddress') }}
                        </h3>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                            {{ $t('shippingStep.transactionIdLabel') }}: {{ transaction.reference_code || transaction.id }}
                        </p>
                    </div>

                    <!-- Parcel Machine Information (Priority) -->
                    <div v-if="transaction.parcel_machine" class="space-y-4">
                        <div class="text-center mb-4">
                            <div class="text-ex-primary dark:text-dark-ex-primary mb-2">
                                <Icon name="Location-3" size="3xl" />
                            </div>
                            <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-1">
                                {{ $t('transaction.parcelMachine') }}
                            </h3>
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('transaction.parcelMachine') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                                    {{ transaction.parcel_machine.name }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('transaction.address') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">
                                    {{ transaction.parcel_machine.address }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('transaction.city') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">
                                    {{ transaction.parcel_machine.city }}
                                </span>
                            </div>
                            <div class="text-center mt-3">
                                <button 
                                    @click="openMapModal"
                                    class="text-ex-success dark:text-dark-ex-success text-sm font-medium hover:underline"
                                >
                                    {{ $t('payment.showOnMap') }}
                                </button>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray3"></div>

                        <!-- Shipping Information -->
                        <div class="space-y-3">
                            <!-- Shipping Company -->
                            <div v-if="transaction.shipping_company" class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('chat.steps.shippingCompany') }}:</span>
                                <div class="flex items-center gap-2">
                                    <img v-if="transaction.shipping_company.image"
                                         :src="`/storage/${transaction.shipping_company.image}`"
                                         :alt="transaction.shipping_company.name"
                                         class="w-6 h-6 object-contain">
                                    <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                                        {{ transaction.shipping_company.name }}
                                        <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                            ({{ transaction.shipping_package_size.name }})
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <!-- Buyer Country -->
                            <div v-if="transaction.buyer_country" class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('transaction.buyerCountry') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">
                                    {{ transaction.buyer_country.name }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">
                                    {{ $t('chat.steps.shippingCost') }}
                                    <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                        ({{ transaction.shipping_package_size.name }})
                                    </span>:
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">
                                    €{{ transaction.manual_shipping_cost || transaction.shipping_cost || 0 }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Address Details (Traditional Address) -->
                    <div v-else-if="transaction.delivery_details" class="space-y-4">
                        <!-- Recipient Information -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('profile.addressDetails.recipient') }}:</span>
                                <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                                    {{ transaction.delivery_details.recipient_name }}
                                </span>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray3"></div>

                        <!-- Address Information -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-center" v-if="transaction.delivery_details.address_title">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('profile.addressDetails.title') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">
                                    {{ transaction.delivery_details.address_title }}
                                </span>
                            </div>

                            <div class="text-center">
                                <div class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                                    {{ transaction.delivery_details.formatted_address }}
                                </div>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray3"></div>

                        <!-- Shipping Information -->
                        <div class="space-y-3" v-if="transaction.delivery_details.shipping_company">
                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('chat.steps.shippingCompany') }}:</span>
                                <div class="flex items-center gap-2">
                                    <img v-if="transaction.delivery_details.shipping_company.image"
                                         :src="`/storage/${transaction.delivery_details.shipping_company.image}`"
                                         :alt="transaction.delivery_details.shipping_company.name"
                                         class="w-6 h-6 object-contain">
                                    <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                                        {{ transaction.delivery_details.shipping_company.name }}
                                        <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                            ({{ transaction.shipping_package_size.name }})
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <!-- Buyer Country -->
                            <div v-if="transaction.buyer_country" class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('transaction.buyerCountry') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">
                                    {{ transaction.buyer_country.name }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">
                                    {{ $t('chat.steps.shippingCost') }}
                                    <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                        ({{ transaction.shipping_package_size.name }})
                                    </span>:
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">
                                    €{{ transaction.manual_shipping_cost || transaction.shipping_cost || transaction.delivery_details?.shipping_company?.price || 0 }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('chat.steps.shippingPaidBy') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 capitalize">
                                    {{ transaction.delivery_details.shipping_cost_on }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center" v-if="transaction.delivery_details.shipping_company.website">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('chat.steps.shippingWebsite') }}:</span>
                                <a :href="transaction.delivery_details.shipping_company.website"
                                   target="_blank"
                                   class="text-ex-primary dark:text-dark-ex-primary hover:underline">
                                    {{ transaction.delivery_details.shipping_company.website }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Fallback to old delivery address -->
                    <div v-else-if="transaction.delivery_address" class="space-y-3">
                        <div class="text-center">
                            <div class="text-ex-black1 dark:text-dark-ex-black1 font-medium text-lg">
                                {{ transaction.delivery_address }}
                            </div>
                        </div>
                    </div>

                    <!-- No Address Available -->
                    <div v-else class="text-center py-4">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 mb-2">
                            <Icon name="location" size="xl" />
                        </div>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray4">
                            {{ $t('chat.steps.noDeliveryAddress') }}
                        </p>
                    </div>
                </div>

                <!-- Close Button -->
                <div class="text-center">
                    <button @click="closeAddressModal"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('common.close') }}
                    </button>
                </div>
            </div>
        </BaseModal>

        <!-- Map Modal -->
        <BaseModal
            :show="showMapModal"
            :title="$t('payment.parcelMachineLocation')"
            @close="closeMapModal"
        >
            <div class="p-6">
                <div class="text-center mb-6">
                    <Icon name="Location-3" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ transaction.parcel_machine.name }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                        {{ transaction.parcel_machine.address }}<br>
                        {{ transaction.parcel_machine.city }}
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <button
                        @click="openGoogleMaps"
                        class="flex-1 bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-all duration-200 flex items-center justify-center gap-2"
                    >
                        <Icon name="map-gps-navigation-03" size="lg" />
                        {{ $t('payment.openInGoogleMaps') }}
                    </button>
                    <button
                        @click="closeMapModal"
                        class="flex-1 bg-ex-gray2 dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 font-semibold py-3 px-4 rounded-xl hover:bg-ex-gray2/90 transition-all duration-200"
                    >
                        {{ $t('common.close') }}
                    </button>
                </div>
            </div>
        </BaseModal>
    </div>
</template>
