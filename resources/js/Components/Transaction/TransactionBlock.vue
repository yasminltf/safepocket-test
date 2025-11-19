<script setup>
import Icon from '@/Components/Icon.vue';
import ConfirmationStep from './Steps/ConfirmationStep.vue';
import PaymentStep from './Steps/PaymentStep.vue';
import ShippingStep from './Steps/ShippingStep.vue';
import DeliveryStep from './Steps/DeliveryStep.vue';
import ServiceExecutionStep from './Steps/ServiceExecutionStep.vue';
import ServiceDeliveryConfirmationStep from './Steps/ServiceDeliveryConfirmationStep.vue';

import DeliveryConfirmationPopup from '@/Components/Chat/Popups/DeliveryConfirmationPopup.vue';
import TransactionFilesPopup from '@/Components/Popups/Transaction/TransactionFilesPopup.vue';
import OpenDisputeModal from '@/Components/Modals/OpenDisputeModal.vue';
import TransactionHistoryModal from '@/Components/Modals/TransactionHistoryModal.vue';
import CreateTransactionModal from '@/Components/CreateTransactionModal.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { ref, onMounted, onUnmounted, watch, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';
const { showSuccess, showError } = useToast();

const { t } = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['transaction-updated']);

// Expansion states
const isExpanded = ref(false);
const expandedSteps = ref({
    1: false,
    2: false,
    3: false,
    4: false
});



// Modal state
const showDeliveryConfirmation = ref(false);
const showFilesPopup = ref(false);
const showOpenDisputeModal = ref(false);
const showTransactionHistory = ref(false);
const showCreateTransactionModal = ref(false);
const showMapModal = ref(false);
const deliveryConfirmationPopup = ref(null);

// Toggle main expansion
const toggleExpand = () => {
    isExpanded.value = !isExpanded.value;
};

// Toggle step expansion
const toggleStepExpand = (step) => {
    expandedSteps.value[step] = !expandedSteps.value[step];
};



// Handle transaction updates from step components
const handleTransactionUpdated = () => {
    emit('transaction-updated');
    refreshTransactionData();
};

// Refresh transaction data without page reload
const refreshTransactionData = async () => {
    try {
        console.log('Refreshing transaction data...');
        const response = await axios.get(route('api.transactions.show', props.transaction.reference_code || props.transaction.id));

        if (response.data && response.data.transaction) {
            // Update the transaction data in the parent component
            emit('transaction-updated', response.data.transaction);
            console.log('Transaction data refreshed successfully');
        }
    } catch (error) {
        console.error('Error refreshing transaction data:', error);
        // Fallback to page reload if refresh fails
    window.location.reload();
    }
};

// Action handlers
const startChat = () => {
    // Check if chat is allowed for this transaction status
    if (!canChat.value) {
        showError(t('transaction.tooltips.chatDisabled'));
        return;
    }

    // Redirect to chat for this transaction
    window.location.href = route('chat.transaction', props.transaction.reference_code);
};

const editTransaction = (event) => {
    console.log('Edit transaction called');
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    console.log('Current transaction status:', props.transaction.status);
    console.log('Transaction object:', props.transaction);

    // Only allow editing if transaction is before payment
    if (!['pending_join', 'waiting_confirmation', 'waiting_payment'].includes(props.transaction.status)) {
        console.log('Status check failed - not editable');
        alert(t('transaction.edit.notEditable'));
        return;
    }

    // Navigate to edit page using Inertia router
    console.log('Navigating to:', route('transaction.edit', props.transaction.reference_code));
    router.visit(route('transaction.edit', props.transaction.reference_code));
};

const replicateTransaction = async (event) => {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    try {
        // Check transaction limits before navigating
        const response = await axios.get('/api/user/transaction-limits');
        const requirements = response.data;

        if (!requirements.can_create) {
            // User cannot create transactions, show modal
            showCreateTransactionModal.value = true;
            return;
        }

        // User can create transactions, navigate to replicate page
        router.visit(route('transaction.replicate', props.transaction.reference_code));
    } catch (error) {
        console.error('Error checking transaction limits:', error);
        // Fallback: navigate anyway and let backend handle the error
        router.visit(route('transaction.replicate', props.transaction.reference_code));
    }
};

const closeTransaction = () => {
    console.log('Close transaction:', props.transaction.reference_code);

    // Show confirmation popup
    if (confirm(t('transaction.close.confirmation'))) {
        // Make API call to close transaction
        axios.post(route('transaction.close', props.transaction.reference_code))
            .then(response => {
                if (response.data.success) {
                    showSuccess(t('transaction.close.success'));
                    // Refresh transaction data
                    emit('transaction-updated');
                } else {
                    showError(response.data.message || t('transaction.close.error'));
                }
            })
            .catch(error => {
                console.error('Error closing transaction:', error);
                const errorMessage = error.response?.data?.message || t('transaction.close.error');
                showError(errorMessage);
            });
    }
};

const handleDeliveryConfirm = async (imageFile) => {
    console.log('handleDeliveryConfirm called with imageFile:', imageFile);

    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    if (imageFile) {
        formData.append('delivery_image', imageFile);
    }

    try {
        console.log('Sending delivery confirmation request...');
        const response = await axios.post(route('transaction.confirm-delivery', props.transaction.reference_code || props.transaction.id), formData);
        console.log('Response received:', response.data);

        if (response.data.success) {
            showSuccess('Transaction completed successfully!');
            showDeliveryConfirmation.value = false;
            refreshTransactionData();
        } else {
            showError(response.data.message || 'Something went wrong.');
            // Reset loading state in popup
            if (deliveryConfirmationPopup.value) {
                deliveryConfirmationPopup.value.isLoading = false;
            }
        }
    } catch (error) {
        console.error('Error in handleDeliveryConfirm:', error);
        showError(error.response?.data?.message || 'Something went wrong.');
        // Reset loading state in popup
        if (deliveryConfirmationPopup.value) {
            deliveryConfirmationPopup.value.isLoading = false;
        }
    }
};

// Get other party name for tooltip
const getOtherPartyName = () => {
    // For public transactions, check if we have both buyer and seller
    if (props.transaction.type === 'public') {
        if (!props.transaction.buyer || !props.transaction.seller) {
            return t('transaction.waitingForParty');
        }
    }
    return props.transaction.type === 'buy' ? props.transaction.seller?.name : props.transaction.buyer?.name;
};

// Check if transaction is public and missing a party
const isPublicWithMissingParty = computed(() => {
    return props.transaction.type === 'public' &&
           (!props.transaction.buyer || !props.transaction.seller);
});

// Helper to determine if a user is available (not deleted/disabled)
const isUserAvailable = (user) => {
    if (!user) return false;
    if (!user.id) return false;
    if (user.deleted_at) return false;
    if (user.is_deleted === true) return false;
    if (user.deleted === true) return false;
    if (user.status === 'deleted') return false;
    if (user.active === false || user.isActive === false) return false;
    return true;
};

// Check if both parties exist and are available (used to control chat availability)
const hasBothParties = computed(() => {
    return isUserAvailable(props.transaction.buyer) && isUserAvailable(props.transaction.seller);
});

// Get display name for missing party
const getMissingPartyDisplay = computed(() => {
    if (!isPublicWithMissingParty.value) return null;

    // If buyer is missing, show "Waiting for buyer"
    if (!props.transaction.buyer) {
        return {
            name: t('transaction.waitingForBuyer'),
            avatar: '/images/default-avatar.png' // You might want to use a default avatar
        };
    }

    // If seller is missing, show "Waiting for seller"
    if (!props.transaction.seller) {
        return {
            name: t('transaction.waitingForSeller'),
            avatar: '/images/default-avatar.png'
        };
    }

    return null;
});

// Check if transaction has files
const hasFiles = computed(() => {
    if (!props.transaction?.product?.description) return false;

    try {
        const description = props.transaction.product.description;
        const filesMatch = description.match(/Files: (\[.*\])/);
        return filesMatch !== null;
    } catch (error) {
        return false;
    }
});

// Check if user can open dispute - separated by transaction type
const canOpenDispute = computed(() => {
    const isPartOfTransaction = props.transaction.buyer_id === props.transaction.currentUserId ||
                               props.transaction.seller_id === props.transaction.currentUserId;
    const noExistingDispute = props.transaction.status !== 'dispute';

    if (isServiceTransaction.value) {
        // Service transaction dispute statuses
        const validServiceStatuses = ['waiting_payment', 'in_progress', 'service_completed'];
        return validServiceStatuses.includes(props.transaction.status) && isPartOfTransaction && noExistingDispute;
    } else {
        // Product transaction dispute statuses
        const validProductStatuses = ['waiting_payment', 'payment_confirmed', 'waiting_shipping', 'shipped', 'delivered'];
        return validProductStatuses.includes(props.transaction.status) && isPartOfTransaction && noExistingDispute;
    }
});

// Check if user can close transaction (only creator can close when status is below ACCEPTED)
const canCloseTransaction = computed(() => {
    // Only the creator can close the transaction
    const isCreator = props.transaction.createdBy && props.transaction.createdBy === props.transaction.currentUserId;

    // Can only close when status is below ACCEPTED (pending_join or waiting_confirmation)
    const closableStatuses = ['pending_join', 'waiting_confirmation'];
    const isClosableStatus = closableStatuses.includes(props.transaction.status);

    return isCreator && isClosableStatus;
});

// Check if chat is allowed for this transaction status
const canChat = computed(() => {
    // Chat is disabled for expired, closed, canceled, and refunded transactions
    const disabledStatuses = ['expired', 'closed', 'canceled', 'refunded'];
    // Disable chat when either party is missing/unavailable
    if (!hasBothParties.value) {
        return false;
    }
    return !disabledStatuses.includes(props.transaction.status);
});

// Check if current user is the buyer
const isBuyer = computed(() => {
    return props.transaction.buyer_id === props.transaction.currentUserId;
});

// Check if current user is the seller
const isSeller = computed(() => {
    return props.transaction.seller_id === props.transaction.currentUserId;
});

// For service transactions: client (buyer) and service provider (seller)
const isClient = computed(() => {
    return isServiceTransaction.value ? isBuyer.value : isBuyer.value;
});

const isServiceProvider = computed(() => {
    return isServiceTransaction.value ? isSeller.value : isSeller.value;
});

// Check if transaction is in dispute
const isInDispute = computed(() => {
    return props.transaction.status === 'dispute' && props.transaction.dispute;
});

// Check if confirmation has passed
const hasPassedConfirmation = computed(() => {
    const status = props.transaction.status;
    if (isServiceTransaction.value) {
        // Service transaction: confirmation passed when status is beyond waiting_confirmation
        return !['pending_join', 'waiting_confirmation'].includes(status);
    } else {
        // Product transaction: confirmation passed when status is beyond waiting_confirmation
        return !['pending_join', 'waiting_confirmation'].includes(status);
    }
});

// Check if transaction is a service transaction
const isServiceTransaction = computed(() => {
    return props.transaction.transaction_type === 'service';
});

// Map enum status to frontend status
const mapEnumStatusToFrontend = (enumStatus) => {
    const statusMap = {
        0: 'pending_join',
        1: 'waiting_confirmation',
        2: 'waiting_payment',
        3: 'rejected',
        4: 'canceled',
        5: 'waiting_shipping',
        6: 'shipped',
        7: 'delivered',
        8: 'expired',
        9: 'dispute',
        10: 'refunded',
        11: 'canceled',
        12: 'canceled',
        13: 'canceled',
        14: 'canceled'
    };
    return statusMap[enumStatus] || 'pending_join';
};

// Get payment breakdown for display
const paymentBreakdown = computed(() => {
    // Show for buyers/clients always
    if (isBuyer.value && props.transaction.paymentBreakdown) {
        return props.transaction.paymentBreakdown;
    }

    // Show for sellers/service providers only when shipping is paid by buyer/client
    if (isSeller.value && props.transaction.paymentBreakdown && props.transaction.paymentBreakdown.shippingPaidBy === 'buyer') {
        return props.transaction.paymentBreakdown;
    }

    // Don't show for sellers/service providers when shipping is paid by seller/service provider
    return null;
});

// Handle opening dispute
const handleOpenDispute = async (reason) => {
    try {
        const response = await axios.post(route('dispute.open', props.transaction.reference_code), {
            reason: reason
        });

        if (response.data.success) {
            showSuccess('Dispute opened successfully');
            showOpenDisputeModal.value = false;

            // Redirect to dispute chat
            router.visit(response.data.chat_url);
        } else {
            showError(response.data.message || 'Failed to open dispute');
        }
    } catch (error) {
        showError(error.response?.data?.message || 'Failed to open dispute');
    }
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



// Get step status based on transaction status
const getStepStatus = (step) => {
    // If transaction is in dispute, use the previous_status to show step colors
    let status = props.transaction.status;
    if (isInDispute.value && props.transaction.dispute?.previous_status !== undefined) {
        // Map the enum value to frontend status
        status = mapEnumStatusToFrontend(props.transaction.dispute.previous_status);
    }

    if (isServiceTransaction.value) {
        // Service transaction steps
        switch (step) {
            case 1: // Confirmation
                if (['pending_join', 'waiting_confirmation'].includes(status)) return 'pending';
                if (['accepted', 'in_progress', 'service_completed', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 2: // Payment
                if (status === 'waiting_payment') return 'pending';
                if (['accepted', 'in_progress', 'service_completed', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 3: // Service Execution
                if (['in_progress'].includes(status)) return 'pending';
                if (['service_completed', 'successful'].includes(status)) return 'completed';
                if (['accepted'].includes(status)) return 'pending';
                return 'inactive';
            case 4: // Service Delivery Confirmation
                if (['service_completed'].includes(status)) return 'pending';
                if (['successful'].includes(status)) return 'completed';
                return 'inactive';
            default:
                return 'inactive';
        }
    } else {
        // Product transaction steps
        switch (step) {
            case 1: // Confirmation
                if (['pending_join', 'waiting_confirmation'].includes(status)) return 'pending';
                if (['waiting_payment', 'payment_confirmed', 'waiting_shipping', 'shipped', 'delivered', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 2: // Payment
                if (status === 'waiting_payment') return 'pending';
                if (['payment_confirmed', 'waiting_shipping', 'shipped', 'delivered', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 3: // Shipping
                if (['waiting_shipping', 'payment_confirmed'].includes(status)) return 'pending';
                if (['shipped', 'delivered', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 4: // Delivery
                if (['shipped', 'waiting_delivery_confirmation'].includes(status)) return 'pending';
                if (['delivered', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            default:
                return 'inactive';
        }
    }
};

// Status display helpers - separated by transaction type to avoid conflicts
const getStatusClass = (status) => {
    if (isServiceTransaction.value) {
        // Service transaction statuses
        switch (status) {
            case 'successful':
            case 'service_completed':
                return 'text-ex-success dark:text-dark-ex-success';
            case 'waiting_payment':
            case 'pending_join':
            case 'waiting_confirmation':
            case 'in_progress':
                return 'text-ex-warning dark:text-dark-ex-warning';
            case 'canceled':
            case 'expired':
            case 'refunded':
                return 'text-ex-error dark:text-dark-ex-error';
            case 'dispute':
                return 'text-orange-500 dark:text-orange-400';
            default:
                return 'text-ex-gray4 dark:text-dark-ex-gray4';
        }
    } else {
        // Product transaction statuses
        switch (status) {
            case 'successful':
            case 'delivered':
                return 'text-ex-success dark:text-dark-ex-success';
            case 'waiting_payment':
            case 'pending_join':
            case 'waiting_confirmation':
            case 'waiting_shipping':
            case 'shipped':
                return 'text-ex-warning dark:text-dark-ex-warning';
            case 'canceled':
            case 'expired':
            case 'refunded':
                return 'text-ex-error dark:text-dark-ex-error';
            case 'dispute':
                return 'text-orange-500 dark:text-orange-400';
            default:
                return 'text-ex-gray4 dark:text-dark-ex-gray4';
        }
    }
};

const getStatusIcon = (status) => {
    if (isServiceTransaction.value) {
        // Service transaction statuses
        switch (status) {
            case 'successful':
            case 'service_completed':
                return 'tick-circle';
            case 'waiting_payment':
            case 'pending_join':
            case 'waiting_confirmation':
            case 'in_progress':
                return 'time-quarter-past';
            case 'canceled':
            case 'expired':
                return 'close-circle';
            case 'refunded':
                return 'wallet-minus';
            case 'dispute':
                return 'warning-2';
            default:
                return 'info-circle';
        }
    } else {
        // Product transaction statuses
        switch (status) {
            case 'successful':
            case 'delivered':
                return 'tick-circle';
            case 'waiting_payment':
            case 'pending_join':
            case 'waiting_confirmation':
                return 'time-quarter-past';
            case 'shipped':
                return 'truck-time';
            case 'canceled':
            case 'expired':
                return 'close-circle';
            case 'refunded':
                return 'wallet-minus';
            case 'dispute':
                return 'warning-2';
            default:
                return 'info-circle';
        }
    }
};

// Get status translation key for proper i18n handling - separated by transaction type
const getStatusTranslationKey = (status) => {
    if (isServiceTransaction.value) {
        // Service transaction statuses
        switch (status) {
            case 'waiting_payment':
                return 'serviceWaitingPayment';
            case 'in_progress':
                return 'serviceInProgress';
            case 'service_completed':
                return 'serviceCompleted';
            default:
                return status;
        }
    } else {
        // Product transaction statuses
        switch (status) {
            case 'waiting_payment':
                return 'waitingPayment';
            case 'waiting_shipping':
                return 'waitingShipping';
            case 'shipped':
                return 'delivered';
            case 'delivered':
                return 'completed';
            default:
                return status;
        }
    }
};

// Check if the logged-in user needs to take an action
const needsUserAction = computed(() => {
    const status = props.transaction.status;
    const isCreator = props.transaction.createdBy && props.transaction.createdBy === props.transaction.currentUserId;

    // Don't show action needed for completed, canceled, expired, refunded, or disputed transactions
    if (['successful', 'canceled', 'expired', 'refunded', 'dispute', 'closed', 'rejected'].includes(status)) {
        return false;
    }

    if (isServiceTransaction.value) {
        // Service transaction actions
        switch (status) {
            case 'waiting_payment':
                // Buyer/client needs to pay
                return isBuyer.value;
            case 'in_progress':
                // Service provider needs to complete service
                return isServiceProvider.value;
            case 'service_completed':
                // Client needs to confirm delivery
                return isClient.value;
            case 'waiting_confirmation':
                // The other party (not creator) needs to confirm
                return !isCreator;
            default:
                return false;
        }
    } else {
        // Product transaction actions
        switch (status) {
            case 'waiting_payment':
                // Buyer needs to pay
                return isBuyer.value;
            case 'waiting_shipping':
            case 'payment_confirmed':
                // Seller needs to ship
                return isSeller.value;
            case 'shipped':
            case 'waiting_delivery_confirmation':
                // Buyer needs to confirm delivery
                return isBuyer.value;
            case 'waiting_confirmation':
                // The other party (not creator) needs to confirm
                return !isCreator;
            default:
                return false;
        }
    }
});
</script>

<template>
    <div class="bg-ex-gray2 dark:bg-dark-ex-white rounded-xl overflow-hidden">
        <!-- Main Transaction Info -->
        <Link :href="route('transaction.show', transaction.reference_code || transaction.id)" class="block">
            <div class="p-2 lg:p-4">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4 border-b border-ex-gray2 dark:border-dark-ex-gray2 pb-4">
                    <div class="flex items-center gap-2 lg:gap-3">
                        <!-- Avatar section for public transactions with missing party -->
                        <div v-if="isPublicWithMissingParty" class="flex items-center gap-2 rounded-full overflow-hidden p-[2px] border border-ex-gray2 dark:border-dark-ex-gray3">
                            <img v-if="transaction.buyer" :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="lg:w-8 lg:h-8 w-6 h-6 rounded-full">
                            <img v-if="transaction.seller" :src="transaction.seller.avatar" :alt="transaction.seller.name" class="lg:w-8 lg:h-8 w-6 h-6 rounded-full">
                            <!-- Show placeholder for missing party -->
                            <div class="lg:w-8 lg:h-8 w-4 h-4 rounded-full bg-ex-gray3 dark:bg-dark-ex-gray3 flex items-center justify-center" :class="{ 'ml-[-20px]': transaction.buyer || transaction.seller }">
                                <Icon name="Profile" size="sm" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                            </div>
                        </div>
                        <!-- Normal avatar section for complete transactions -->
                        <div v-else class="flex items-center gap-2 rounded-full overflow-hidden p-[2px] border border-ex-gray2 dark:border-dark-ex-gray3">
                            <img v-if="transaction.buyer" :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="lg:w-8 lg:h-8 w-6 h-6 rounded-full">
                            <img v-if="transaction.seller" :src="transaction.seller.avatar" :alt="transaction.seller.name" class="lg:w-8 lg:h-8 w-6 h-6 rounded-full ml-[-20px]">
                        </div>
                        <div class="flex items-center gap-2 text-sm lg:text-md">
                            <div class="flex">
                                <span class="text-ex-black1 dark:text-dark-ex-black3">
                                    <!-- Service Transaction Display -->
                                    <template v-if="isServiceTransaction">
                                        <span class="text-ex-info dark:text-dark-ex-info font-semibold mr-1">
                                            {{ $t('transaction.serviceRequest') }}
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                            -
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                            {{ transaction.buyer?.name || 'N/A' }}
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                            -
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3">
                                            {{ transaction.seller?.name || 'N/A' }}
                                        </span>
                                    </template>
                                    
                                    <!-- Product Transaction Display -->
                                    <template v-else>
                                        <span class="text-ex-info dark:text-dark-ex-info font-semibold mr-1">
                                            {{ $t('transaction.productRequest') }}
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                            -
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                            {{ transaction.buyer?.name || 'N/A' }}
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                            -
                                        </span>
                                        <span class="text-ex-black1 dark:text-dark-ex-black3">
                                            {{ transaction.seller?.name || 'N/A' }}
                                        </span>
                                    </template>
                                    
                                    <div v-if="isPublicWithMissingParty" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                        {{ $t('transaction.publicTransaction') }}
                                    </div>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 lg:flex-row flex-col">
                        <span class="text-md font-semibold" :class="transaction.status === 'successful' ? 'text-ex-black3 dark:text-dark-ex-black3' : ' text-ex-black1 dark:text-dark-ex-black1'">
                            {{ $t('currency.euro') }}{{ transaction.price }}
                        </span>
                        <div class="flex items-center gap-1 lg:flex-row flex-col">
                            <!-- Chat Button -->
                            <button
                                @click.stop.prevent="startChat"
                                :disabled="!canChat"
                                :class="[
                                    'px-2 py-1 rounded transition-colors flex items-center gap-1 w-full lg:w-auto',
                                    canChat
                                        ? 'hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3'
                                        : 'cursor-not-allowed opacity-50'
                                ]"
                                :title="canChat ? `${$t('transaction.tooltips.chatWith')} ${getOtherPartyName()}` : $t('transaction.tooltips.chatDisabled')"
                            >
                                <div :class="[canChat ? 'text-ex-black1 dark:text-dark-ex-black3' : 'text-ex-gray4 dark:text-dark-ex-gray5', 'order-2 lg:order-1']">
                                    <Icon name="Chat-3" size="xl" />
                                </div>
                                <span class="text-xs font-medium text-ex-black1 dark:text-dark-ex-black3 order-1 lg:order-2 whitespace-nowrap ml-auto lg:ml-0" :class="!canChat ? 'text-ex-gray4 dark:text-dark-ex-gray5' : ''">
                                    {{$t('chat.title')}}
                                </span>
                            </button>

                            <!-- Edit Transaction Button -->
                            <button @click.stop.prevent="editTransaction" class="px-2 py-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors flex items-center gap-1 w-full lg:w-auto" :title="$t('chat.tooltips.edit')">
                                <div class="text-ex-black1 dark:text-dark-ex-black3 order-2 lg:order-1">
                                    <Icon name="Edit-3" size="xl" />
                                </div>
                                <span class="text-xs font-medium text-ex-black1 dark:text-dark-ex-black3 order-1 lg:order-2 whitespace-nowrap ml-auto lg:ml-0">
                                    {{$t('chat.tooltips.edit')}}
                                </span>
                            </button>

                            <!-- Replicate Transaction Button -->
                            <button @click.stop.prevent="replicateTransaction" class="px-2 py-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors flex items-center gap-1 w-full lg:w-auto" :title="$t('chat.tooltips.replicate')">
                                <div class="text-ex-black1 dark:text-dark-ex-black3 order-2 lg:order-1">
                                    <Icon name="copy" size="xl" />
                                </div>
                                <span class="text-xs font-medium text-ex-black1 dark:text-dark-ex-black3 order-1 lg:order-2 whitespace-nowrap ml-auto lg:ml-0">
                                    {{$t('chat.tooltips.replicate')}}
                                </span>
                            </button>

                            <!-- Transaction History Button -->
                            <button @click.stop.prevent="showTransactionHistory = true" class="px-2 py-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors flex items-center gap-1 w-full lg:w-auto" :title="$t('chat.tooltips.history')">
                                <div class="text-ex-black1 dark:text-dark-ex-black3 order-2 lg:order-1">
                                    <Icon name="clock" size="xl" />
                                </div>
                                <span class="text-xs font-medium text-ex-black1 dark:text-dark-ex-black3 order-1 lg:order-2 whitespace-nowrap ml-auto lg:ml-0">
                                    {{$t('chat.tooltips.history')}}
                                </span>
                            </button>

                            <!-- Close Transaction Button (if available) -->
                            <button v-if="canCloseTransaction" @click.stop.prevent="closeTransaction" class="px-2 py-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors flex items-center gap-1 w-full lg:w-auto" :title="$t('chat.tooltips.close')">
                                <div class="text-ex-error dark:text-dark-ex-error order-2 lg:order-1">
                                    <Icon name="close-circle" size="xl" />
                                </div>
                                <span class="text-xs font-medium text-ex-error dark:text-dark-ex-error order-1 lg:order-2 whitespace-nowrap ml-auto lg:ml-0">
                                    {{$t('chat.tooltips.close')}}
                                </span>
                            </button>

                            <!-- Open Dispute Button (if available) -->
                            <button v-if="canOpenDispute" @click.stop.prevent="showOpenDisputeModal = true" class="px-2 py-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors flex items-center gap-1 w-full lg:w-auto" :title="$t('chat.tooltips.openDispute')">
                                <div class="text-ex-warning dark:text-dark-ex-warning order-2 lg:order-1">
                                    <Icon name="warning" size="xl" />
                                </div>
                                <span class="text-xs font-medium text-ex-warning dark:text-dark-ex-warning order-1 lg:order-2 whitespace-nowrap ml-auto lg:ml-0">
                                    {{$t('chat.tooltips.openDispute')}}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                            {{ transaction.product.name }}
                        </div>
                        <div class="text-xs font-semibold text-ex-gray4 dark:text-dark-ex-gray5">
                            ID: {{ transaction.reference_code || transaction.id }}
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 px-2 rounded-xl text-ex-black1 dark:text-dark-ex-black1">
                            {{ transaction.product.category }}
                        </div>
                        <div class="flex items-center gap-2">
                        <a
                            v-if="transaction.product.fullUrl && transaction.product.fullUrl !== 'N/A'"
                            :href="transaction.product.fullUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm hover:underline"
                            @click.stop
                        >
                            {{ transaction.product.url }}
                        </a>
                        <div
                            v-else
                            class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm"
                        >
                            {{ transaction.product.url }}
                            </div>
                        </div>
                    </div>
                    <!-- Description Button -->
                    <div v-if="hasFiles" class="flex items-center gap-2">
                        <button
                            @click.stop.prevent="showFilesPopup = true"
                            class="flex items-center gap-1 px-2 py-1 rounded-lg bg-ex-gray4 dark:bg-dark-ex-gray3 text-ex-gray1 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors text-xs"
                            :title="$t('transaction.files.viewFiles')"
                        >
                            <Icon name="Document" size="xs" />
                            <span>{{ $t('transaction.description') }} & {{ $t('transaction.files.title') }}</span>
                        </button>
                    </div>



                    <!-- Payment Summary (For buyers/clients and sellers/service providers when shipping is paid by buyer/client) -->
                    <div v-if="paymentBreakdown" class="mt-3 p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-lg">
                        <div class="text-xs font-semibold text-ex-gray4 dark:text-dark-ex-gray5 mb-2">
                            {{ isBuyer ? $t('payment.paymentSummary') : $t('payment.receiptSummary') }}
                        </div>
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.productPrice') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">€{{ paymentBreakdown.productPrice.toFixed(2) }}</span>
                            </div>
                            <div v-if="paymentBreakdown.shippingCost > 0" class="flex justify-between text-xs">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ $t('payment.shippingCost') }}
                                    <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                        ({{ transaction.shipping_package_size.name }})
                                    </span>
                                    <span v-if="transaction.parcel_machine?.name" class="text-ex-info dark:text-dark-ex-info">
                                        ({{ transaction.parcel_machine.name }})
                                    </span>
                                    <span v-if="isBuyer">
                                        <span v-if="paymentBreakdown.shippingPaidBy === 'buyer'" class="text-ex-success dark:text-dark-ex-success">({{ $t('payment.me') }})</span>
                                        <span v-else class="text-ex-error dark:text-dark-ex-error">({{ $t('payment.seller') }})</span>
                                    </span>
                                    <span v-else class="text-ex-success dark:text-dark-ex-success">({{ $t('payment.buyer') }})</span>:
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">€{{ paymentBreakdown.shippingCost.toFixed(2) }}</span>
                            </div>
                            <!-- Parcel Machine Details -->
                            <div v-if="transaction.parcel_machine" class="mt-2 p-2 bg-ex-gray2 dark:bg-dark-ex-gray3 rounded-lg">
                                <div class="flex items-center gap-2 mb-1">
                                    <img v-if="transaction.shipping_company?.logo" :src="transaction.shipping_company.logo" :alt="transaction.shipping_company.name" class="w-4 h-4 object-contain">
                                    <span class="text-xs font-medium text-ex-black1 dark:text-dark-ex-black1">
                                        {{ transaction.shipping_company?.name || 'Parcel Machine' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                        {{ transaction.parcel_machine.address }}
                                    </div>
                                    <button 
                                        v-if="transaction.parcel_machine.x_coordinate && transaction.parcel_machine.y_coordinate"
                                        @click.stop.prevent="openMapModal"
                                        class="text-xs text-ex-success dark:text-dark-ex-success hover:underline ml-2"
                                    >
                                        {{ $t('payment.showOnMap') }}
                                    </button>
                                </div>
                                <!-- Buyer Mobile Number (shown after confirmation) -->
                                <div v-if="hasPassedConfirmation && transaction.buyer?.phone" class="mt-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ $t('transaction.buyer') }}: {{ transaction.buyer.country_code }}{{ transaction.buyer.phone }}
                                </div>
                            </div>
                            <div v-if="isBuyer && paymentBreakdown.buyerCommission > 0" class="flex justify-between text-xs">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">€{{ paymentBreakdown.buyerCommission.toFixed(2) }}</span>
                            </div>
                            <div v-if="isSeller && paymentBreakdown.sellerCommission > 0" class="flex justify-between text-xs">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">€{{ paymentBreakdown.sellerCommission.toFixed(2) }}</span>
                            </div>
                            <div class="flex justify-between text-xs font-semibold border-t border-ex-gray2 dark:border-dark-ex-gray2 pt-1 mt-1">
                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ isBuyer ? $t('payment.totalAmount') : $t('payment.totalReceipt') }}:</span>
                                <span class="text-ex-success dark:text-dark-ex-success">€{{ paymentBreakdown.total.toFixed(2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div @click.stop.prevent="toggleExpand" class="flex items-center justify-between mt-4 border-t border-ex-gray2 dark:border-dark-ex-gray2 pt-4">
                    <div class="flex items-center gap-2" :class="getStatusClass(transaction.status)">
                        <Icon :name="getStatusIcon(transaction.status)" size="xl" />
                        <span class="font-semibold">
                            {{ $t(`transaction.status.${getStatusTranslationKey(transaction.status)}`) }}
                        </span>
                        <!-- Blinking red dot for user action needed -->
                        <div
                            v-if="needsUserAction"
                            class="w-2 h-2 bg-ex-error dark:bg-dark-ex-error rounded-full animate-blink"
                        ></div>
                    </div>
                    <button
                        class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded }">
                        <Icon name="arrow-down" size="xl" />
                    </button>
                </div>
            </div>
        </Link>

        <!-- Expandable Steps Section -->
        <div class="overflow-hidden transition-all duration-200"
            :class="{ 'h-0': !isExpanded, 'border-t border-ex-gray2 dark:border-dark-ex-gray2': isExpanded }">
            <div class="p-4 relative">
                <!-- Vertical Line -->
                <div class="absolute z-1 left-6 top-0 bottom-0 w-px bg-ex-gray4 dark:bg-dark-ex-gray4 opacity-20"></div>

                <!-- Steps -->
                <div class="space-y-6">
                    <!-- Step 1: Confirmation (same for both) -->
                    <ConfirmationStep
                        :transaction="transaction"
                        :step-status="getStepStatus(1)"
                        :is-expanded="expandedSteps[1]"
                        :is-in-dispute="isInDispute"
                        @toggle-expand="() => !isInDispute && toggleStepExpand(1)"
                        @transaction-updated="handleTransactionUpdated"
                    />

                    <!-- Step 2: Payment (same for both) -->
                    <PaymentStep
                        :transaction="transaction"
                        :step-status="getStepStatus(2)"
                        :is-expanded="expandedSteps[2]"
                        :is-in-dispute="isInDispute"
                        @toggle-expand="() => !isInDispute && toggleStepExpand(2)"
                    />

                    <!-- Service Transaction Steps -->
                    <template v-if="isServiceTransaction">
                        <!-- Step 3: Service Execution -->
                        <ServiceExecutionStep
                            :transaction="transaction"
                            :step-status="getStepStatus(3)"
                            :is-expanded="expandedSteps[3]"
                            :is-in-dispute="isInDispute"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(3)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 4: Service Delivery Confirmation -->
                        <ServiceDeliveryConfirmationStep
                            :transaction="transaction"
                            :step-status="getStepStatus(4)"
                            :is-expanded="expandedSteps[4]"
                            :is-in-dispute="isInDispute"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(4)"
                            @transaction-updated="handleTransactionUpdated"
                        />
                    </template>

                    <!-- Product Transaction Steps -->
                    <template v-else>
                        <!-- Step 3: Shipping -->
                        <ShippingStep
                            :transaction="transaction"
                            :step-status="getStepStatus(3)"
                            :is-expanded="expandedSteps[3]"
                            :is-in-dispute="isInDispute"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(3)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 4: Delivery -->
                        <DeliveryStep
                            :transaction="transaction"
                            :step-status="getStepStatus(4)"
                            :is-expanded="expandedSteps[4]"
                            :is-in-dispute="isInDispute"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(4)"
                            @transaction-updated="handleTransactionUpdated"
                            @show-delivery-confirmation="showDeliveryConfirmation = true"
                            :is-service="false"
                        />
                    </template>
                </div>
            </div>
        </div>

        <!-- Delivery Confirmation Popup -->
        <DeliveryConfirmationPopup
            :show="showDeliveryConfirmation"
            @close="showDeliveryConfirmation = false"
            @confirm="handleDeliveryConfirm"
            @report-problem="() => {
                showDeliveryConfirmation = false;
                router.visit(route('support.create'), {
                    data: { transaction_id: transaction.id }
                });
            }"
            :title="$t('chat.popups.deliveryConfirmation.title')"
            :message="$t('chat.popups.deliveryConfirmation.message')"
            :confirm-text="$t('chat.popups.deliveryConfirmation.confirm')"
            :report-problem-text="$t('chat.popups.deliveryConfirmation.reportProblem')"
            :upload-file-text="$t('chat.popups.deliveryConfirmation.uploadFile')"
            ref="deliveryConfirmationPopup"
        />

        <!-- Transaction Files Popup -->
        <TransactionFilesPopup
            :show="showFilesPopup"
            :transaction="transaction"
            @close="showFilesPopup = false"
        />

        <!-- Open Dispute Modal -->
        <OpenDisputeModal
            :show="showOpenDisputeModal"
            :transaction="transaction"
            @close="showOpenDisputeModal = false"
            @submit="handleOpenDispute"
        />

        <!-- Transaction History Modal -->
        <TransactionHistoryModal
            :show="showTransactionHistory"
            :transaction-id="transaction.reference_code || transaction.id"
            @close="showTransactionHistory = false"
        />

        <!-- Create Transaction Modal (for limits) -->
        <CreateTransactionModal
            :show="showCreateTransactionModal"
            @close="showCreateTransactionModal = false"
        />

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

<style scoped>
@keyframes blink {
    0%, 50% {
        opacity: 1;
    }
    51%, 100% {
        opacity: 0;
    }
}

.animate-blink {
    animation: blink 1s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
