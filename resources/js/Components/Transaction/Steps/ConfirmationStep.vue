<script setup>
import Icon from '@/Components/Icon.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from '@/composables/useToast';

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

const showConfirmationModal = ref(false);
const { showSuccess, showError } = useToast();

// Get current user ID
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId || 
           props.transaction.auth?.user?.id || 
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
});

// Check if user has confirmed
const isUserConfirmed = (userId) => {
    const confirmedUsers = props.transaction.confirmedUsers || [];
    if (Array.isArray(confirmedUsers)) {
        return confirmedUsers.includes(userId);
    } else if (typeof confirmedUsers === 'object') {
        return Object.values(confirmedUsers).includes(userId);
    }
    return false;
};

// Check if user is the creator
const isCreator = (userId) => {
    return userId === props.transaction.createdBy;
};

// Check if user should show as confirmed
const shouldShowAsConfirmed = (userId) => {
    const confirmed = isUserConfirmed(userId);
    const creator = isCreator(userId);
    return confirmed || creator;
};

// Check if confirmation button should be shown
const shouldShowConfirmationButton = () => {
    const status = props.transaction.status;
    if (status !== 'pending_join' && status !== 'waiting_confirmation') {
        return false;
    }
    
    const userId = currentUserId.value;
    if (!userId) return false;
    
    const isCurrentUserCreator = userId === props.transaction.createdBy;
    return !isCurrentUserCreator;
};

// Get deadline for confirmation step
const getStepDeadline = () => {
    return props.transaction.confirmation_deadline || '16:50';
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
        const response = await axios.post(route('transaction.confirm', props.transaction.reference_code));
        
        if (response.data.success) {
            console.log('Transaction confirmed successfully');
            showSuccess('Transaction confirmed successfully');
            emit('transaction-updated');
        } else {
            console.error('Failed to confirm transaction:', response.data.message);
            showError(response.data.message || 'Failed to confirm transaction');
        }
    } catch (error) {
        console.error('Error confirming transaction:', error);
        
        // Handle Inertia response with session errors
        if (error.response?.data?.errors?.general) {
            const errorMessage = error.response.data.errors.general[0];
            console.log('Found general error:', errorMessage);
            showError(errorMessage);
        } else if (error.response?.data?.message) {
            console.log('Found message error:', error.response.data.message);
            showError(error.response.data.message);
        } else {
            console.log('No specific error found, showing generic error');
            showError('An error occurred while confirming the transaction.');
        }
    } finally {
        closeConfirmationModal();
    }
};

const handleRefuseTransaction = async () => {
    try {
        const response = await axios.post(route('transaction.refuse', props.transaction.reference_code));
        
        if (response.data.success) {
            console.log('Transaction refused successfully');
            showSuccess('Transaction refused successfully');
            emit('transaction-updated');
        } else {
            console.error('Failed to refuse transaction:', response.data.message);
            showError(response.data.message || 'Failed to refuse transaction');
        }
    } catch (error) {
        console.error('Error refusing transaction:', error);
        
        // Handle Inertia response with session errors
        if (error.response?.data?.errors?.general) {
            const errorMessage = error.response.data.errors.general[0];
            showError(errorMessage);
        } else if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else {
            showError('An error occurred while refusing the transaction.');
        }
    } finally {
        closeConfirmationModal();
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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.confirmation') }}</span>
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
                {{ $t('chat.steps.buyerAndSellerMustConfirmTransactionBy') }} {{ getStepDeadline() }}.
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
                                    <Icon name="verify" size="sm" />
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
                
                <!-- Buyer Action Buttons -->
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
                                    <Icon name="verify" size="sm" />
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
                
                <!-- Seller Action Buttons -->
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
    </div>
</template> 