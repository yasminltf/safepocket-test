<script setup>
import Icon from '@/Components/Icon.vue';
import ConfirmationStep from './Steps/ConfirmationStep.vue';
import PaymentStep from './Steps/PaymentStep.vue';
import ShippingStep from './Steps/ShippingStep.vue';
import DeliveryStep from './Steps/DeliveryStep.vue';
import DeliveryConfirmationPopup from '@/Components/Chat/Popups/DeliveryConfirmationPopup.vue';
import TransactionFilesPopup from '@/Components/Popups/Transaction/TransactionFilesPopup.vue';
import OpenDisputeModal from '@/Components/Modals/OpenDisputeModal.vue';
import TransactionHistoryModal from '@/Components/Modals/TransactionHistoryModal.vue';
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

// Check if user can open dispute
const canOpenDispute = computed(() => {
    // Can open dispute after both parties confirm (waiting_payment) until before buyer confirms receipt
    // Valid statuses: waiting_payment, payment_confirmed, waiting_shipping, shipped, delivered (but not successful/completed)
    const validStatuses = ['waiting_payment', 'payment_confirmed', 'waiting_shipping', 'shipped', 'delivered'];
    const isPartOfTransaction = props.transaction.buyer_id === props.transaction.currentUserId || 
                               props.transaction.seller_id === props.transaction.currentUserId;
    const noExistingDispute = props.transaction.status !== 'dispute';
    
    return validStatuses.includes(props.transaction.status) && isPartOfTransaction && noExistingDispute;
});

// Check if user can close transaction (only creator can close when status is below ACCEPTED)
const canCloseTransaction = computed(() => {
    // Only the creator can close the transaction
    const isCreator = props.transaction.createdBy === props.transaction.currentUserId;
    
    // Can only close when status is below ACCEPTED (pending_join or waiting_confirmation)
    const closableStatuses = ['pending_join', 'waiting_confirmation'];
    const isClosableStatus = closableStatuses.includes(props.transaction.status);
    
    return isCreator && isClosableStatus;
});

// Check if current user is the buyer
const isBuyer = computed(() => {
    return props.transaction.buyer_id === props.transaction.currentUserId;
});

// Check if current user is the seller
const isSeller = computed(() => {
    return props.transaction.seller_id === props.transaction.currentUserId;
});

// Get payment breakdown for display
const paymentBreakdown = computed(() => {
    // Show for buyers always
    if (isBuyer.value && props.transaction.paymentBreakdown) {
        return props.transaction.paymentBreakdown;
    }
    
    // Show for sellers only when shipping is paid by buyer
    if (isSeller.value && props.transaction.paymentBreakdown && props.transaction.paymentBreakdown.shippingPaidBy === 'buyer') {
        return props.transaction.paymentBreakdown;
    }
    
    // Don't show for sellers when shipping is paid by seller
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



// Get step status based on transaction status
const getStepStatus = (step) => {
    const status = props.transaction.status;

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
};

// Status display helpers
const getStatusClass = (status) => {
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
};

const getStatusIcon = (status) => {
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
};
</script>

<template>
    <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl overflow-hidden">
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
                                    <span class="text-ex-info dark:text-dark-ex-info font-semibold mr-1">
                                        {{ transaction.type === 'buy' ? $t('transaction.buy') : $t('transaction.sell') }}
                                    </span>
                                    <span v-if="isPublicWithMissingParty" class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                        -
                                    </span>
                                    <span v-if="!isPublicWithMissingParty" class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                        {{ $t('transaction.requestTo') }}
                                    </span>
                                    <span class="text-ex-black1 dark:text-dark-ex-black3">
                                        {{ isPublicWithMissingParty ? getMissingPartyDisplay.name : (transaction.buyer?.name || 'N/A') }}
                                    </span>
                                    <div v-if="isPublicWithMissingParty" class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                        {{ $t('transaction.publicTransaction') }}
                                    </div>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 lg:flex-row flex-col">
                        <span class="text-md font-semibold" :class="transaction.status === 'successful' ? 'text-ex-black3 dark:text-dark-ex-black3' : ' text-ex-black1 dark:text-dark-ex-gray4'">
                            {{ $t('currency.euro') }}{{ transaction.price }}
                        </span>
                        <div class="flex items-center gap-1 lg:flex-row flex-col">
                            <!-- Chat Button -->
                            <button @click.stop.prevent="startChat" class="p-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors" :title="`${$t('transaction.tooltips.chatWith')} ${getOtherPartyName()}`">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_722_41997" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">
                                        <path d="M14.6105 11.3778H14.6187" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.9347 11.3778H10.9429" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7.2589 11.3778H7.26715" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M17.4805 17.4809C14.68 20.2827 10.5308 20.888 7.13615 19.318C6.635 19.1162 3.3914 20.0145 2.68759 19.3116C1.98379 18.6077 2.88289 15.3636 2.68115 14.8624C1.11047 11.4682 1.71663 7.31755 4.51805 4.51667C8.09421 0.939105 13.9043 0.939105 17.4805 4.51667C21.064 8.09976 21.0566 13.9042 17.4805 17.4809Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </mask>
                                    <g mask="url(#mask0_722_41997)">
                                        <rect width="22" height="22" fill="white"/>
                                    </g>
                                </svg>
                            </button>

                            <!-- Edit Transaction Button -->
                            <button @click.stop.prevent="editTransaction" class="p-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors" :title="$t('transaction.tooltips.edit')">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.75 2.75H7.66992C4.66992 2.75 2.75 4.89 2.75 7.92V16.09C2.75 19.09 4.63992 21.25 7.66992 21.25H16.33C19.33 21.25 21.25 19.11 21.25 16.09V10.93" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.2973 3.41373L20.8576 7.98401M9.92662 9.73563L17.397 2.26517C18.3038 1.35621 19.8516 1.34723 20.7673 2.26517L21.9874 3.47525C22.9026 4.39809 22.9026 5.93262 21.9874 6.85546L14.4769 14.3559C14.0717 14.7634 13.5215 14.9936 12.9468 14.996H9.22656L9.31659 11.2157C9.32287 10.6624 9.54121 10.1327 9.92662 9.73563Z" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <!-- Open Dispute Button (if available) -->
                            <button v-if="canOpenDispute" @click.stop.prevent="showOpenDisputeModal = true" class="p-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors" :title="$t('dispute.openDispute')">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 7.3335V11.9168" stroke="#FF395D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.9961 14.6665H11.0043" stroke="#FF395D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.9987 20.1668C16.0404 20.1668 20.1654 16.0418 20.1654 11.0002C20.1654 5.9585 16.0404 1.8335 10.9987 1.8335C5.95703 1.8335 1.83203 5.9585 1.83203 11.0002C1.83203 16.0418 5.95703 20.1668 10.9987 20.1668Z" stroke="#FF395D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <!-- Transaction History Button -->
                            <button @click.stop.prevent="showTransactionHistory = true" class="p-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors" :title="$t('transaction.tooltips.history')">
                                <div class="text-ex-black1 dark:text-dark-ex-black3 mt-1">
                                    <Icon name="clock" size="2xl" />
                                </div>
                            </button>

                            <!-- Close Transaction Button (if available) -->
                            <button v-if="canCloseTransaction" @click.stop.prevent="closeTransaction" class="p-1 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 rounded transition-colors" :title="$t('transaction.tooltips.close')">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_3271_76447" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6796 8.3083C13.9481 8.57678 13.9481 9.01208 13.6796 9.28057L9.28692 13.6732C9.01843 13.9417 8.58313 13.9417 8.31465 13.6732C8.04616 13.4047 8.04616 12.9694 8.31465 12.701L12.7073 8.3083C12.9758 8.03981 13.4111 8.03981 13.6796 8.3083Z" fill="#717375"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.31465 8.3083C8.58313 8.03981 9.01843 8.03981 9.28692 8.3083L13.6869 12.7083C13.9554 12.9768 13.9554 13.4121 13.6869 13.6806C13.4184 13.9491 12.9831 13.9491 12.7146 13.6806L8.31465 9.28057C8.04616 9.01208 8.04616 8.57678 8.31465 8.3083Z" fill="#717375"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.88838 3.88985C5.41718 2.36105 7.78111 1.8335 10.9987 1.8335C14.2163 1.8335 16.5802 2.36105 18.109 3.88985C19.6378 5.41865 20.1654 7.78257 20.1654 11.0002C20.1654 14.2178 19.6378 16.5817 18.109 18.1105C16.5802 19.6393 14.2163 20.1668 10.9987 20.1668C7.78111 20.1668 5.41718 19.6393 3.88838 18.1105C2.35959 16.5817 1.83203 14.2178 1.83203 11.0002C1.83203 7.78257 2.35959 5.41865 3.88838 3.88985ZM4.86066 4.86212C3.7396 5.98318 3.20703 7.85884 3.20703 11.0002C3.20703 14.1415 3.7396 16.0171 4.86066 17.1382C5.98172 18.2593 7.85737 18.7918 10.9987 18.7918C14.14 18.7918 16.0157 18.2593 17.1367 17.1382C18.2578 16.0171 18.7904 14.1415 18.7904 11.0002C18.7904 7.85884 18.2578 5.98318 17.1367 4.86212C16.0157 3.74106 14.14 3.2085 10.9987 3.2085C7.85737 3.2085 5.98172 3.74106 4.86066 4.86212Z" fill="#717375"/>
                                    </mask>
                                    <g mask="url(#mask0_3271_76447)">
                                        <rect width="22" height="22" fill="#FF395D"/>
                                    </g>
                                </svg>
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
                    <div class="flex items-center gap-2">
                        <button
                            @click.stop.prevent="showFilesPopup = true"
                            class="flex items-center gap-1 px-2 py-1 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors text-xs"
                            :title="$t('transaction.files.viewFiles')"
                        >
                            <Icon name="Document" size="xs" />
                            <span>{{ $t('transaction.description') }} & {{ $t('transaction.files.title') }}</span>
                        </button>
                    </div>

                    <!-- Payment Summary (For buyers and sellers when shipping is paid by buyer) -->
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
                                    <span v-if="isBuyer">
                                        <span v-if="paymentBreakdown.shippingPaidBy === 'buyer'" class="text-ex-success dark:text-dark-ex-success">({{ $t('payment.me') }})</span>
                                        <span v-else class="text-ex-error dark:text-dark-ex-error">({{ $t('payment.seller') }})</span>
                                    </span>
                                    <span v-else class="text-ex-success dark:text-dark-ex-success">({{ $t('payment.buyer') }})</span>:
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1">€{{ paymentBreakdown.shippingCost.toFixed(2) }}</span>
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
                <div class="flex items-center justify-between mt-4 border-t border-ex-gray2 dark:border-dark-ex-gray2 pt-4">
                    <div class="flex items-center gap-2" :class="getStatusClass(transaction.status)">
                        <Icon :name="getStatusIcon(transaction.status)" size="xl" />
                        <span class="font-semibold">
                            {{ $t(`transaction.status.${transaction.status === 'waiting_payment' ? 'waitingPayment' : transaction.status === 'waiting_shipping' ? 'waitingShipping' : transaction.status}`) }}
                        </span>
                    </div>
                    <button @click.stop.prevent="toggleExpand"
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
                    <!-- Step 1: Confirmation -->
                    <ConfirmationStep
                        :transaction="transaction"
                        :step-status="getStepStatus(1)"
                        :is-expanded="expandedSteps[1]"
                        @toggle-expand="toggleStepExpand(1)"
                        @transaction-updated="handleTransactionUpdated"
                    />

                    <!-- Step 2: Payment -->
                    <PaymentStep
                        :transaction="transaction"
                        :step-status="getStepStatus(2)"
                        :is-expanded="expandedSteps[2]"
                        @toggle-expand="toggleStepExpand(2)"
                    />

                    <!-- Step 3: Shipping -->
                    <ShippingStep
                        :transaction="transaction"
                        :step-status="getStepStatus(3)"
                        :is-expanded="expandedSteps[3]"
                        @toggle-expand="toggleStepExpand(3)"
                        @transaction-updated="handleTransactionUpdated"
                    />

                    <!-- Step 4: Delivery -->
                    <DeliveryStep
                        :transaction="transaction"
                        :step-status="getStepStatus(4)"
                        :is-expanded="expandedSteps[4]"
                        @toggle-expand="toggleStepExpand(4)"
                        @transaction-updated="handleTransactionUpdated"
                        @show-delivery-confirmation="showDeliveryConfirmation = true"
                    />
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
            @close="showOpenDisputeModal = false"
            @submit="handleOpenDispute"
        />

        <!-- Transaction History Modal -->
        <TransactionHistoryModal
            :show="showTransactionHistory"
            :transaction-id="transaction.reference_code || transaction.id"
            @close="showTransactionHistory = false"
        />
    </div>
</template>
