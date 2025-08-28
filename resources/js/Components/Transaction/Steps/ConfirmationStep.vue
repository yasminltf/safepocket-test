<script setup>
import Icon from '@/Components/Icon.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import DeliveryAddressPopup from '@/Components/Popups/Transaction/DeliveryAddressPopup.vue';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from '@/composables/useToast';
import { useI18n } from 'vue-i18n';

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

const showConfirmationModal = ref(false);
const showDeliveryAddressPopup = ref(false);
const selectedDeliveryAddress = ref(null);
const { showSuccess, showError } = useToast();
const { t } = useI18n();

// Get current user ID
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId ||
           props.transaction.auth?.user?.id ||
           page.props.auth?.user?.id ||
           window.Laravel?.user?.id;
});

// Check if this is a public transaction that needs delivery address
const isPublicTransactionNeedingAddress = computed(() => {
    return props.transaction.type === 'public' &&
           (!props.transaction.delivery_details || !props.transaction.delivery_details.street_line);
});

// Check if current user is the buyer in a public transaction
const isCurrentUserBuyerInPublicTransaction = computed(() => {
    const userId = currentUserId.value;
    return props.transaction.type === 'public' &&
           (props.transaction.buyer_id === userId || !props.transaction.buyer_id);
});

// Get countries list - this would typically come from props or API
const countries = computed(() => {
    // You might want to fetch this from a props or store
    return [
        { code: 'EE', name: 'Estonia' },
    ];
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
    if (status !== 'pending_join' && status !== 'waiting_confirmation' && status !== 'pending') {
        return false;
    }

    const userId = currentUserId.value;
    if (!userId) return false;

    const isCurrentUserCreator = userId === props.transaction.createdBy;

    // For public transactions, allow non-creators to join even if they're not part of the transaction yet
    if (props.transaction.type === 'public') {
        const isCurrentUserBuyer = props.transaction.buyer_id === userId;
        const isCurrentUserSeller = props.transaction.seller_id === userId;
        const isPartOfTransaction = isCurrentUserBuyer || isCurrentUserSeller;

        // Show button if user is not the creator and either:
        // 1. They're not part of the transaction yet (can join)
        // 2. They're part of the transaction but haven't confirmed yet
        if (!isCurrentUserCreator) {
            if (!isPartOfTransaction) {
                return true; // Can join the public transaction
            } else {
                return !isUserConfirmed(userId); // Part of transaction but not confirmed
            }
        }
        return false;
    }

    // For private transactions, only show if user is not the creator
    return !isCurrentUserCreator;
};

// Get deadline for confirmation step
const getStepDeadline = () => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.confirmation) {
        const deadline = props.transaction.deadlines.confirmation;
        if (deadline.is_expired) {
            return t('transaction.deadlines.expired');
        }
        return deadline.remaining_time;
    }

    // Fallback to old system
    return props.transaction.confirmation_deadline || '16:50';
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.confirmation) {
        const deadline = props.transaction.deadlines.confirmation;
        if (deadline.is_expired) {
            return t('transaction.deadlines.expired');
        }

        const deadlineDate = new Date(deadline.deadline);
        const now = new Date();
        const diffInHours = Math.floor((deadlineDate - now) / (1000 * 60 * 60));

        if (diffInHours < 24) {
            // Less than 24 hours: show time like "10:21 AM"
            return deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        } else if (diffInHours < 48) {
            // 1-2 days: show "Tomorrow at 10:21 AM"
            return t('transaction.deadlines.tomorrowAt', {
                time: deadlineDate.toLocaleTimeString([], {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                })
            });
        } else {
            // More than 2 days: show full date like "Friday, August 21st at 10:21 AM"
            return deadlineDate.toLocaleDateString([], {
                weekday: 'long',
                month: 'long',
                day: 'numeric'
            }) + ' ' + t('transaction.deadlines.at') + ' ' + deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }
    }

    // Fallback to old system
    return props.transaction.confirmation_deadline || '16:50';
};

// Get user-friendly deadline for popup display
const getUserFriendlyDeadline = () => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.confirmation) {
        const deadline = props.transaction.deadlines.confirmation;
        if (deadline.is_expired) {
            return t('transaction.deadlines.expired');
        }

        const deadlineDate = new Date(deadline.deadline);
        const now = new Date();
        const diffInHours = Math.floor((deadlineDate - now) / (1000 * 60 * 60));

        if (diffInHours < 24) {
            // Less than 24 hours: show time like "10:21 AM"
            return deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        } else if (diffInHours < 48) {
            // 1-2 days: show "Tomorrow at 10:21 AM"
            return t('transaction.deadlines.tomorrowAt', {
                time: deadlineDate.toLocaleTimeString([], {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                })
            });
        } else {
            // More than 2 days: show full date like "Friday, August 21st at 10:21 AM"
            return deadlineDate.toLocaleDateString([], {
                weekday: 'long',
                month: 'long',
                day: 'numeric'
            }) + ' ' + t('transaction.deadlines.at') + ' ' + deadlineDate.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }
    }

    // Fallback to old system
    return props.transaction.confirmation_deadline || '16:50';
};

// Handle confirmation modal
const openConfirmationModal = () => {
    showConfirmationModal.value = true;
};

// Handle joining as buyer in public transaction
const joinAsBuyer = () => {
    // For joining as buyer in public transaction, always show delivery address popup first
    if (props.transaction.type === 'public' && !props.transaction.buyer_id) {
        showDeliveryAddressPopup.value = true;
    } else {
        // Fallback to regular confirmation
        showConfirmationModal.value = true;
    }
};

// Handle joining as seller in public transaction
const joinAsSeller = () => {
    // For joining as seller, just show confirmation modal
    showConfirmationModal.value = true;
};

const closeConfirmationModal = () => {
    showConfirmationModal.value = false;
};

const handleDeliveryAddressSelect = async (data) => {
    selectedDeliveryAddress.value = data.address;
    showDeliveryAddressPopup.value = false;

    // For public transactions where user is joining as buyer (buyer_id is null), automatically confirm after selecting address
    if (props.transaction.type === 'public' && !props.transaction.buyer_id) {
        await handleConfirmTransaction();
    } else {
        // For other cases, show the confirmation modal
        showConfirmationModal.value = true;
    }
};

const handleConfirmTransaction = async () => {
    try {
        let requestData = {};

        // If we have a selected delivery address, include it in the request
        if (selectedDeliveryAddress.value) {
            requestData.delivery_address = selectedDeliveryAddress.value;
        }

        const response = await axios.post(route('transaction.confirm', props.transaction.reference_code), requestData);

        if (response.data.success) {
            showSuccess('Transaction confirmed successfully');

            // Close any open modals
            showConfirmationModal.value = false;
            showDeliveryAddressPopup.value = false;

            // Reset selected delivery address
            selectedDeliveryAddress.value = null;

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
        selectedDeliveryAddress.value = null; // Reset the selected address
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
                <span :class="getStepTextClass()" class="font-semibold">{{ $t('chat.steps.confirmation') }}</span>
                <div class="flex items-center gap-2">
                    <span v-if="hasDeadline()" :class="getStepTextClass()" class="text-sm">{{ getUserFriendlyStepDeadline() }}</span>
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
                    {{ $t('chat.steps.buyerAndSellerMustConfirmTransactionBy') }} {{ getUserFriendlyStepDeadline() }}.
                </div>

            <!-- Confirmation Users with Details -->
            <div class="space-y-3">
                <!-- Buyer -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div v-if="transaction.buyer" class="flex items-center gap-3">
                            <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-8 h-8 lg:w-10 lg:h-10 rounded-full">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.buyer.name }}</span>
                                    <div v-if="transaction.buyer.verified" class="text-ex-success dark:text-dark-ex-success">
                                        <Icon name="verify" size="sm" />
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- Anonymous buyer for public transactions -->
                        <div v-else class="flex items-center gap-3">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-full bg-ex-gray3 dark:bg-dark-ex-gray3 flex items-center justify-center">
                                <Icon name="Profile" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-ex-gray5 dark:text-dark-ex-gray5 font-medium">{{ $t('transaction.waitingForBuyer') }}</span>
                                </div>
                                <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ $t('transaction.publicTransaction') }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-if="transaction.buyer && shouldShowAsConfirmed(transaction.buyer.id)"
                         class="text-ex-success dark:text-dark-ex-success font-semibold">
                        {{ $t('common.confirmed') }}
                    </div>
                    <div v-else-if="!transaction.buyer"
                         class="text-ex-warning dark:text-dark-ex-warning font-semibold">
                        {{ $t('common.pending') }}
                    </div>
                </div>

                <!-- Buyer Action Buttons -->
                <div v-if="transaction.buyer && !shouldShowAsConfirmed(transaction.buyer.id) && shouldShowConfirmationButton() && currentUserId === transaction.buyer.id"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="transaction.type === 'public' ? joinAsBuyer() : openConfirmationModal()"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('common.confirmed') }}
                    </button>
                    <button @click="handleRefuseTransaction"
                            class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                        {{ $t('common.cancel') }}
                    </button>
                </div>

                <!-- Join as Buyer Button for Public Transactions -->
                <div v-if="!transaction.buyer && transaction.type === 'public' && shouldShowConfirmationButton()"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="joinAsBuyer"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('transaction.joinAsBuyer') }}
                    </button>
                </div>

                <!-- Seller -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div v-if="transaction.seller" class="flex items-center gap-3">
                            <img :src="transaction.seller.avatar" :alt="transaction.seller.name" class="w-8 h-8 lg:w-10 lg:h-10 rounded-full">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-ex-black1 dark:text-dark-ex-black3 font-medium">{{ transaction.seller.name }}</span>
                                    <div v-if="transaction.seller.verified" class="text-ex-success dark:text-dark-ex-success">
                                        <Icon name="verify" size="sm" />
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- Anonymous seller for public transactions -->
                        <div v-else class="flex items-center gap-3">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-full bg-ex-gray3 dark:bg-dark-ex-gray3 flex items-center justify-center">
                                <Icon name="Profile" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-ex-gray4 dark:text-dark-ex-gray4 font-medium">{{ $t('transaction.waitingForSeller') }}</span>
                                </div>
                                <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ $t('transaction.publicTransaction') }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-if="transaction.seller && shouldShowAsConfirmed(transaction.seller.id)"
                         class="text-ex-success dark:text-dark-ex-success font-semibold">
                        {{ $t('common.confirmed') }}
                    </div>
                    <div v-else-if="!transaction.seller"
                         class="text-ex-gray4 dark:text-dark-ex-gray4 font-semibold">
                        {{ $t('common.pending') }}
                    </div>
                </div>

                <!-- Seller Action Buttons -->
                <div v-if="transaction.seller && !shouldShowAsConfirmed(transaction.seller.id) && shouldShowConfirmationButton() && currentUserId === transaction.seller.id"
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

                <!-- Join as Seller Button for Public Transactions -->
                <div v-if="!transaction.seller && transaction.type === 'public' && shouldShowConfirmationButton()"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="joinAsSeller"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('transaction.joinAsSeller') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <ConfirmationPopup
            :show="showConfirmationModal"
            :time="getUserFriendlyDeadline()"
            :title="$t('chat.popups.confirmation.title')"
            :message="$t('chat.popups.confirmation.message', { time: getUserFriendlyDeadline() })"
            :confirm-text="$t('chat.popups.confirmation.confirm')"
            :refuse-text="$t('chat.popups.confirmation.refuse')"
            @close="closeConfirmationModal"
            @confirm="handleConfirmTransaction"
            @refuse="handleRefuseTransaction"
        />

        <!-- Delivery Address Popup -->
        <DeliveryAddressPopup
            :show="showDeliveryAddressPopup"
            :initial-data="{ address: selectedDeliveryAddress }"
            :role="'buyer'"
            :parties-id="currentUserId?.toString() || ''"
            :buyer-id="currentUserId?.toString() || ''"
            :is-current-user-buyer="true"
            :countries="countries"
            @close="showDeliveryAddressPopup = false"
            @save="handleDeliveryAddressSelect"
        />
    </div>
</template>
