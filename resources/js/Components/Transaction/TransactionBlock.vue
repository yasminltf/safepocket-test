<script setup>
import Icon from '@/Components/Icon.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import ShippingModal from '@/Components/Modals/ShippingModal.vue';
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    }
});



const isExpanded = ref(false);
const isStep1Expanded = ref(false);
const isStep2Expanded = ref(false);
const isStep3Expanded = ref(false);
const isStep4Expanded = ref(false);
const showConfirmationModal = ref(false);
const showShippingModal = ref(false);

const getStatusClass = (status) => {
    switch (status) {
        case 'successful':
        case 'delivered':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'waiting_payment':
        case 'pending_join':
        case 'waiting_confirmation':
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

const toggleExpand = () => {
    isExpanded.value = !isExpanded.value;
};

const toggleStepExpand = (step) => {
    if (step === 1) {
        isStep1Expanded.value = !isStep1Expanded.value;
    }
    if (step === 2) {
        isStep2Expanded.value = !isStep2Expanded.value;
    }
    if (step === 3) {
        isStep3Expanded.value = !isStep3Expanded.value;
    }
    if (step === 4) {
        isStep4Expanded.value = !isStep4Expanded.value;
    }
};

// Check if step needs action buttons based on transaction status
const shouldShowActionButtons = (step) => {
    const status = props.transaction.status;
    const userId = currentUserId.value;
    
    switch (step) {
        case 2: // Payment step - only show to buyer
            return status === 'waiting_payment' && userId === props.transaction.buyer.id;
        case 3: // Shipping step - only show to seller
            return (status === 'waiting_shipping' || status === 'payment_confirmed') && userId === props.transaction.seller.id;
        case 4: // Delivery step - only show to buyer
            return (status === 'shipped' || status === 'waiting_delivery_confirmation') && userId === props.transaction.buyer.id;
        default:
            return false;
    }
};

// Get current user ID consistently
const getCurrentUserId = () => {
    const page = usePage();
    return props.transaction.currentUserId || 
           props.transaction.auth?.user?.id || 
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
};

// Computed property for current user ID to make it reactive
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId || 
           props.transaction.auth?.user?.id || 
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
});

// Check if confirmation button should be shown
const shouldShowConfirmationButton = () => {
    const status = props.transaction.status;
    if (status !== 'pending_join' && status !== 'waiting_confirmation') {
        return false;
    }
    
    // Get current user ID from computed property
    const userId = currentUserId.value;
    if (!userId) return false;
    
    // Show confirmation button only for the user who didn't create the transaction
    const isCurrentUserCreator = userId === props.transaction.createdBy;
    
    return !isCurrentUserCreator;
};

// Check if user has confirmed
const isUserConfirmed = (userId) => {
    // This should come from backend - list of users who have confirmed
    const confirmedUsers = props.transaction.confirmedUsers || [];
    
    // Handle both array and object formats
    if (Array.isArray(confirmedUsers)) {
        return confirmedUsers.includes(userId);
    } else if (typeof confirmedUsers === 'object') {
        return Object.values(confirmedUsers).includes(userId);
    }
    
    return false;
};

// Check if user is the creator (using the correct createdBy field from backend)
const isCreator = (userId) => {
    return userId === props.transaction.createdBy;
};



// Check if user should show as confirmed
const shouldShowAsConfirmed = (userId) => {
    // User is confirmed if they're in the confirmedUsers array OR if they created the transaction
    const confirmed = isUserConfirmed(userId);
    const creator = isCreator(userId);
    
    return confirmed || creator;
};

// Handle confirmation modal
const openConfirmationModal = () => {
    showConfirmationModal.value = true;
};

const closeConfirmationModal = () => {
    showConfirmationModal.value = false;
};

const handleConfirmTransaction = async () => {
    try {
        const response = await axios.post(route('transaction.confirm', props.transaction.id));
        
        if (response.data.success) {
            // Show success message
            // You can use a toast notification here
            console.log('Transaction confirmed successfully');
            
            // Refresh the page to show updated data
            window.location.reload();
        } else {
            console.error('Failed to confirm transaction:', response.data.message);
            alert(response.data.message);
        }
    } catch (error) {
        console.error('Error confirming transaction:', error);
        if (error.response?.data?.message) {
            alert(error.response.data.message);
        } else {
            alert('An error occurred while confirming the transaction.');
        }
    } finally {
        closeConfirmationModal();
    }
};

const handleRefuseTransaction = async () => {
    try {
        const response = await axios.post(route('transaction.refuse', props.transaction.id));
        
        if (response.data.success) {
            // Show success message
            console.log('Transaction refused successfully');
            
            // Refresh the page to show updated data
            window.location.reload();
        } else {
            console.error('Failed to refuse transaction:', response.data.message);
            alert(response.data.message);
        }
    } catch (error) {
        console.error('Error refusing transaction:', error);
        if (error.response?.data?.message) {
            alert(error.response.data.message);
        } else {
            alert('An error occurred while refusing the transaction.');
        }
    } finally {
        closeConfirmationModal();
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

const getStepIcon = (step) => {
    // Always return Tick-Square for all steps
    return 'Tick-Square';
};

const getStepIconClass = (step) => {
    const stepStatus = getStepStatus(step);
    switch (stepStatus) {
        case 'completed':
            return 'text-ex-success dark:text-dark-ex-success'; // Green for completed
        case 'pending':
            return 'text-ex-warning dark:text-dark-ex-warning'; // Orange for active
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4'; // Gray for inactive
    }
};

const getStepTextClass = (step) => {
    const stepStatus = getStepStatus(step);
    switch (stepStatus) {
        case 'completed':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'pending':
            return 'text-ex-warning dark:text-dark-ex-warning';
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
    }
};

// Check if step should be visible (show all steps)
const shouldShowStep = (step) => {
    return true; // Show all steps always
};

// Check if step can be expanded (current step OR completed steps with details)
const canExpandStep = (step) => {
    const stepStatus = getStepStatus(step);
    return stepStatus === 'pending' || stepStatus === 'completed';
};

// Get deadline for each step
const getStepDeadline = (step) => {
    switch (step) {
        case 1:
            return props.transaction.confirmation_deadline || '16:50';
        case 2:
            return props.transaction.confirmation_deadline || '16:50';
        case 3:
            return '18:00'; // This would come from shipping deadline
        case 4:
            return '20:00'; // This would come from delivery deadline
        default:
            return '';
    }
};

// Check if step has deadline
const hasDeadline = (step) => {
    const stepStatus = getStepStatus(step);
    return stepStatus === 'pending' && getStepDeadline(step);
};

// Handle shipping modal
const openShippingModal = () => {
    showShippingModal.value = true;
};

const closeShippingModal = () => {
    showShippingModal.value = false;
};

const handleShippingSubmitted = (updatedTransaction) => {
    // Handle successful shipping submission
    // You can emit an event or refresh the page
    window.location.reload();
};

// Handle delivery confirmation
const handleDeliveryConfirmation = async () => {
    try {
        const response = await axios.post(route('transaction.confirm-delivery', props.transaction.id));
        
        if (response.data.success) {
            // Show success message
            console.log('Delivery confirmed successfully');
            
            // Refresh the page to show updated data
            window.location.reload();
        } else {
            console.error('Failed to confirm delivery:', response.data.message);
            alert(response.data.message);
        }
    } catch (error) {
        console.error('Error confirming delivery:', error);
        if (error.response?.data?.message) {
            alert(error.response.data.message);
        } else {
            alert('An error occurred while confirming delivery.');
        }
    }
};
</script>

<template>
    <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl overflow-hidden">
        <!-- Main Transaction Info -->
        <Link :href="route('transaction.show', transaction.id)" class="block">
            <div class="p-4">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4 border-b border-ex-gray2 dark:border-dark-ex-gray2 pb-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center gap-2 rounded-full overflow-hidden p-[2px] border border-ex-gray2 dark:border-dark-ex-gray3">
                            <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-8 h-8 rounded-full">
                            <img :src="transaction.seller.avatar" :alt="transaction.seller.name"
                                class="w-8 h-8 rounded-full ml-[-20px]">
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex">
                                <span class="text-ex-black1 dark:text-dark-ex-black3">
                                    <span class="text-ex-info dark:text-dark-ex-info font-semibold mr-1">
                                        {{ transaction.type === 'buy' ? 'Buy' : 'Sell' }}
                                    </span>
                                    <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                        {{ $t('transaction.requestTo') }}
                                    </span>
                                    <span class="text-ex-black1 dark:text-dark-ex-black3">
                                        {{ transaction.buyer.name }}
                                    </span>
                                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                        {{ transaction.buyer.phone }}
                                    </div>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-md font-semibold" :class="transaction.status === 'successful' ? 'text-ex-black3 dark:text-dark-ex-black3' : ' text-ex-black1 dark:text-dark-ex-gray4'">
                            {{ $t('currency.euro') }}
                            {{ transaction.price }}
                        </span>
                        <div class="text-ex-black1 dark:text-dark-ex-black1 mt-1">
                            <Icon name="more-square" size="xl" />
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
                            ID: {{ transaction.id }}
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div
                            class="bg-ex-gray1 dark:bg-dark-ex-gray2 px-2 rounded-xl text-ex-black1 dark:text-dark-ex-black1">
                            {{ transaction.product.category }}
                        </div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ transaction.product.url }}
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
                    <div v-if="shouldShowStep(1)" class="flex items-center gap-4">
                        <div class="w-4 h-4 z-2 rounded-full flex-shrink-0" style="z-index: 2 !important;">
                            <div :class="getStepIconClass(1)">
                                <Icon :name="getStepIcon(1)" size="xl" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span :class="getStepTextClass(1)" class="font-semibold">{{ $t('chat.steps.confirmation') }}</span>
                            <div class="flex items-center gap-2">
                                <span v-if="hasDeadline(1)" :class="getStepTextClass(1)" class="text-sm">{{ getStepDeadline(1) }}</span>
                                <div v-if="hasDeadline(1)" :class="getStepIconClass(1)">
                                    <Icon name="timer" size="xl" />
                                </div>
                                <button v-if="canExpandStep(1)" @click.stop.prevent="toggleStepExpand(1)"
                                    class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                                    :class="{ 'rotate-180': isStep1Expanded }">
                                    <Icon name="arrow-down" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 1 Content -->
                    <div v-if="isStep1Expanded && canExpandStep(1)" class="ml-8 space-y-4">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                            {{ $t('chat.steps.buyerAndSellerMustConfirmTransactionBy') }} {{ getStepDeadline(1) }}.
                        </div>
                        
                        <!-- Confirmation Users with Details -->
                        <div class="space-y-3">
                            <!-- Buyer -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-10 h-10 rounded-full">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.buyer.name }}</span>
                                            <div v-if="transaction.buyer.verified" class="text-ex-success dark:text-dark-ex-success">
                                                <Icon name="tick-circle" size="sm" />
                                            </div>
                                        </div>
                                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ transaction.buyer.phone }}</div>
                                    </div>
                                </div>
                                <div v-if="shouldShowAsConfirmed(transaction.buyer.id)" 
                                     class="text-ex-success dark:text-dark-ex-success font-semibold">
                                    {{ $t('common.confirmed') }}
                                </div>
                            </div>
                            
                            <!-- Buyer Action Buttons (if not confirmed and needs confirmation) -->
                            <div v-if="!shouldShowAsConfirmed(transaction.buyer.id) && shouldShowConfirmationButton() && currentUserId === transaction.buyer.id" 
                                 class="flex gap-2 ml-13 justify-center">
                                <button @click="openConfirmationModal" 
                                        class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                                    {{ $t('common.confirmed') }}
                                </button>
                                <button @click="handleRefuseTransaction" 
                                        class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                                    {{ $t('common.cancel') }}
                                </button>
                            </div>
                            
                            <!-- Seller -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img :src="transaction.seller.avatar" :alt="transaction.seller.name" class="w-10 h-10 rounded-full">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.seller.name }}</span>
                                            <div v-if="transaction.seller.verified" class="text-ex-success dark:text-dark-ex-success">
                                                <Icon name="tick-circle" size="sm" />
                                            </div>
                                        </div>
                                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ transaction.seller.phone }}</div>
                                    </div>
                                </div>
                                <div v-if="shouldShowAsConfirmed(transaction.seller.id)" 
                                     class="text-ex-success dark:text-dark-ex-success font-semibold">
                                    {{ $t('common.confirmed') }}
                                </div>
                            </div>
                            
                            <!-- Seller Action Buttons (if not confirmed and needs confirmation) -->
                            <div v-if="!shouldShowAsConfirmed(transaction.seller.id) && shouldShowConfirmationButton() && currentUserId === transaction.seller.id" 
                                 class="flex gap-2 ml-13 justify-center">
                                <button @click="openConfirmationModal" 
                                        class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                                    {{ $t('common.confirmed') }}
                                </button>
                                <button @click="handleRefuseTransaction" 
                                        class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                                    {{ $t('common.cancel') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Buyer Payment -->
                    <div v-if="shouldShowStep(2)" class="flex items-center gap-4">
                        <div class="w-4 h-4 z-2 rounded-full flex-shrink-0" style="z-index: 2 !important;">
                            <div :class="getStepIconClass(2)">
                                <Icon :name="getStepIcon(2)" size="xl" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span :class="getStepTextClass(2)" class="font-semibold">{{ $t('chat.steps.buyerPayment') }}</span>
                            <div class="flex items-center gap-2">
                                <span v-if="hasDeadline(2)" :class="getStepTextClass(2)" class="text-sm">{{ getStepDeadline(2) }}</span>
                                <div v-if="hasDeadline(2)" :class="getStepIconClass(2)">
                                    <Icon name="timer" size="xl" />
                                </div>
                                <button v-if="canExpandStep(2)" @click.stop.prevent="toggleStepExpand(2)"
                                    class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                                    :class="{ 'rotate-180': isStep2Expanded }">
                                    <Icon name="arrow-down" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 Content -->
                    <div v-if="isStep2Expanded && canExpandStep(2)" class="ml-8 space-y-4">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                            {{ $t('chat.steps.buyerMustPay') }} ${{ transaction.price }} {{ $t('chat.steps.by') }} {{ getStepDeadline(2) }}.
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
                            <div v-if="shouldShowActionButtons(2)" class="flex gap-2 justify-center">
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

                    <!-- Step 3: Seller Send -->
                    <div v-if="shouldShowStep(3)" class="flex items-center gap-4">
                        <div class="w-4 h-4 z-2 rounded-full flex-shrink-0" style="z-index: 2 !important;">
                            <div :class="getStepIconClass(3)">
                                <Icon :name="getStepIcon(3)" size="xl" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span :class="getStepTextClass(3)" class="font-semibold">{{ $t('chat.steps.sellerSend') }}</span>
                            <div class="flex items-center gap-2">
                                <span v-if="hasDeadline(3)" :class="getStepTextClass(3)" class="text-sm">{{ getStepDeadline(3) }}</span>
                                <div v-if="hasDeadline(3)" :class="getStepIconClass(3)">
                                    <Icon name="timer" size="xl" />
                                </div>
                                <button v-if="canExpandStep(3)" @click.stop.prevent="toggleStepExpand(3)"
                                    class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                                    :class="{ 'rotate-180': isStep3Expanded }">
                                    <Icon name="arrow-down" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3 Content -->
                    <div v-if="isStep3Expanded && canExpandStep(3)" class="ml-8 space-y-4">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                            {{ $t('chat.steps.lastChanceToPost') }} {{ getStepDeadline(3) }}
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
                            <div v-if="shouldShowActionButtons(3)" class="flex gap-2 justify-center">
                                <button @click="openShippingModal" class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                                    {{ $t('chat.steps.iSent') }}
                                </button>
                                <button class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                                    {{ $t('common.cancel') }}
                                </button>
                            </div>
                            
                            <!-- Shipping details for completed step -->
                            <div v-if="getStepStatus(3) === 'completed' && transaction.shipping" class="mt-4 p-3 bg-ex-gray2 dark:bg-dark-ex-gray3 rounded-xl">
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

                    <!-- Step 4: Buyer Receive -->
                    <div v-if="shouldShowStep(4)" class="flex items-center gap-4">
                        <div class="w-4 h-4 z-2 rounded-full flex-shrink-0" style="z-index: 2 !important;">
                            <div :class="getStepIconClass(4)">
                                <Icon :name="getStepIcon(4)" size="xl" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span :class="getStepTextClass(4)" class="font-semibold">{{ $t('chat.steps.buyerReceive') }}</span>
                            <div class="flex items-center gap-2">
                                <span v-if="hasDeadline(4)" :class="getStepTextClass(4)" class="text-sm">{{ getStepDeadline(4) }}</span>
                                <div v-if="hasDeadline(4)" :class="getStepIconClass(4)">
                                    <Icon name="timer" size="xl" />
                                </div>
                                <button v-if="canExpandStep(4)" @click.stop.prevent="toggleStepExpand(4)"
                                    class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                                    :class="{ 'rotate-180': isStep4Expanded }">
                                    <Icon name="arrow-down" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4 Content -->
                    <div v-if="isStep4Expanded && canExpandStep(4)" class="ml-8 space-y-4">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                            {{ $t('chat.steps.confirmDeliveryReceived') }}
                        </div>
                        
                        <!-- Action buttons for delivery step -->
                        <div v-if="shouldShowActionButtons(4)" class="flex gap-2 justify-center">
                            <button @click="handleDeliveryConfirmation" class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                                {{ $t('chat.popups.deliveryConfirmation.confirm') }}
                            </button>
                            <button class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                                {{ $t('chat.popups.deliveryConfirmation.reportProblem') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <ConfirmationPopup
            :show="showConfirmationModal"
            :time="transaction.confirmation_deadline || '16:50'"
            :title="$t('chat.popups.confirmation.title')"
            :message="$t('chat.popups.confirmation.message', { time: transaction.confirmation_deadline || '16:50' })"
            :confirm-text="$t('chat.popups.confirmation.confirm')"
            :refuse-text="$t('chat.popups.confirmation.refuse')"
            @close="closeConfirmationModal"
            @confirm="handleConfirmTransaction"
            @refuse="handleRefuseTransaction"
        />

        <!-- Shipping Modal -->
        <ShippingModal
            :show="showShippingModal"
            :transaction="transaction"
            @close="closeShippingModal"
            @shipped="handleShippingSubmitted"
        />
    </div>
</template>