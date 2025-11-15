<script setup>
import Icon from '@/Components/Icon.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import DeliveryAddressPopup from '@/Components/Popups/Transaction/DeliveryAddressPopup.vue';
import ShippingPopup from '@/Components/Popups/Transaction/ShippingPopup.vue';
import { ref, computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from '@/composables/useToast';
import { useI18n } from 'vue-i18n';
import { useCountdown } from '@/composables/useCountdown';
import { useCompletionTime } from '@/composables/useCompletionTime';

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
const showShippingPopup = ref(false);
const selectedDeliveryAddress = ref(null);
const selectedShippingDetails = ref(null);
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

// Get countries list from API
const countries = ref([]);

// Fetch countries on mount
onMounted(async () => {
    try {
        const response = await axios.get('/api/shipping/countries/active');
        if (response.data && response.data.countries && Array.isArray(response.data.countries)) {
            countries.value = response.data.countries;
        }
    } catch (error) {
        console.error('Error fetching countries:', error);
    }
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
    return props.transaction.createdBy && userId === props.transaction.createdBy;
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

    const isCurrentUserCreator = props.transaction.createdBy && userId === props.transaction.createdBy;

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

// Setup countdown for confirmation deadline
const confirmationDeadline = computed(() => {
    if (props.transaction.deadlines?.confirmation?.deadline) {
        return props.transaction.deadlines.confirmation.deadline;
    }
    return props.transaction.confirmation_deadline;
});

const originalConfirmationDuration = computed(() => {
    if (props.transaction.deadlines?.confirmation?.original_duration_seconds) {
        return props.transaction.deadlines.confirmation.original_duration_seconds;
    }
    // Default to 24 hours (86400 seconds) if no original duration is provided
    return 86400;
});

const { 
    formattedCountdown: confirmationCountdown, 
    countdownClass: confirmationCountdownClass,
    isExpired: isConfirmationExpired
} = useCountdown(confirmationDeadline, originalConfirmationDuration);

// Get completion time (last confirmed user)
const confirmationCompletedAt = computed(() => {
    // Return the later of buyer_confirmed_at and seller_confirmed_at
    const buyerTime = props.transaction.buyer_confirmed_at;
    const sellerTime = props.transaction.seller_confirmed_at;
    
    if (!buyerTime && !sellerTime) return null;
    if (!buyerTime) return sellerTime;
    if (!sellerTime) return buyerTime;
    
    return new Date(buyerTime) > new Date(sellerTime) ? buyerTime : sellerTime;
});

const { 
    formattedCompletionTime: confirmationCompletionTime, 
    completionClass: confirmationCompletionClass 
} = useCompletionTime(confirmationCompletedAt);

// Get deadline for confirmation step (legacy support)
const getStepDeadline = () => {
    if (isConfirmationExpired.value) {
        return t('transaction.deadlines.expired');
    }
    return confirmationCountdown.value;
};

// Get user-friendly deadline for step display
const getUserFriendlyStepDeadline = () => {
    return confirmationCountdown.value;
};

// Get user-friendly deadline for popup display
const getUserFriendlyDeadline = () => {
    return confirmationCountdown.value;
};

// Check if buyer address is required for product transactions
const isBuyerAddressRequired = computed(() => {
    // Only check for product transactions (not services)
    if (isServiceTransaction.value) {
        return false;
    }

    // Check if shipping company requires address
    const shippingCompany = props.transaction.shipping_company || props.transaction.delivery_details?.shipping_company;
    const hasParcelMachine = !!(props.transaction.parcel_machine || props.transaction.delivery_details?.parcel_machine);
    
    // Address is required if shipping company requires it AND no parcel machine is selected
    // Handle both boolean true and numeric 1 from database
    return !!shippingCompany?.requires_address && !hasParcelMachine;
});

// Check if shipping is TBD (to be determined by buyer)
const isShippingTBD = computed(() => {
    return props.transaction.type === 'public' && 
           props.transaction.transaction_type === 'product' &&
           !props.transaction.shipping_company_id;
});

// Handle confirmation modal
const openConfirmationModal = () => {
    showConfirmationModal.value = true;
};

// Handle buyer confirmation (for existing buyers)
const confirmAsBuyer = () => {
    // For product transactions, check if address is required
    if (!isServiceTransaction.value && isBuyerAddressRequired.value) {
        // Check if address already exists
        const hasAddress = !!(props.transaction.delivery_details?.street_line || props.transaction.delivery_address);
        
        if (!hasAddress) {
            // Show delivery address popup if address is required and not provided
            showDeliveryAddressPopup.value = true;
        } else {
            // Address exists, proceed with confirmation
            showConfirmationModal.value = true;
        }
    } else {
        // No address required, proceed with confirmation
        showConfirmationModal.value = true;
    }
};

// Handle joining as buyer in public transaction
const joinAsBuyer = () => {
    // For joining as buyer in public PRODUCT transaction
    if (props.transaction.type === 'public' && !props.transaction.buyer_id && !isServiceTransaction.value) {
        // Check if shipping is TBD first - buyer needs to select shipping details
        if (isShippingTBD.value) {
            showShippingPopup.value = true;
            return;
        }
        
        // Otherwise check if address is required
        if (isBuyerAddressRequired.value) {
            // Show delivery address popup if address is required
            showDeliveryAddressPopup.value = true;
        } else {
            // Skip delivery address popup and go straight to confirmation
            showConfirmationModal.value = true;
        }
    } else {
        // Fallback to regular confirmation
        showConfirmationModal.value = true;
    }
};

// Handle joining as seller in public transaction
const joinAsSeller = () => {
    // Check if shipping is TBD first - seller needs to select shipping details
    if (isShippingTBD.value) {
        showShippingPopup.value = true;
        return;
    }
    
    // Otherwise, just show confirmation modal
    showConfirmationModal.value = true;
};

const closeConfirmationModal = () => {
    showConfirmationModal.value = false;
};

const handleDeliveryAddressSelect = async (data) => {
    selectedDeliveryAddress.value = data.address;
    showDeliveryAddressPopup.value = false;

    // For public PRODUCT transactions where user is joining as buyer (buyer_id is null), automatically confirm after selecting address
    // For existing buyers confirming, also automatically confirm after selecting address
    // For SERVICE transactions, just show the confirmation modal
    const isJoiningAsBuyer = props.transaction.type === 'public' && !props.transaction.buyer_id;
    const isBuyerConfirming = props.transaction.buyer && currentUserId.value === props.transaction.buyer.id;
    
    if (!isServiceTransaction.value && (isJoiningAsBuyer || isBuyerConfirming)) {
        await handleConfirmTransaction();
    } else {
        // For other cases, show the confirmation modal
        showConfirmationModal.value = true;
    }
};

const handleShippingDetailsSelect = async (data) => {
    selectedShippingDetails.value = data;
    showShippingPopup.value = false;
    
    // After shipping selection, check if address is needed
    if (data.provider?.requires_address && !data.address) {
        showDeliveryAddressPopup.value = true;
    } else {
        // Proceed to confirmation
        await handleConfirmTransaction();
    }
};

const handleConfirmTransaction = async () => {
    try {
        let requestData = {};

        // Include shipping details if TBD and user is joining (buyer or seller)
        if (selectedShippingDetails.value && isShippingTBD.value) {
            requestData.shipping_details = {
                shipping_company_id: selectedShippingDetails.value.provider.id,
                package_size_id: selectedShippingDetails.value.packageSize?.id,
                parcel_machine_id: selectedShippingDetails.value.parcelMachine?.id,
                shipping_cost: selectedShippingDetails.value.manualCost,
                shipping_cost_on: selectedShippingDetails.value.payer,
                shipping_time: selectedShippingDetails.value.timeToPost,
                buyer_country_id: selectedShippingDetails.value.buyerCountry,
            };
        }

        // If we have a selected delivery address, include it in the request
        if (selectedDeliveryAddress.value) {
            // Normalize address format to match backend expectations
            const address = selectedDeliveryAddress.value;
            requestData.delivery_address = {
                title: address.title || '',
                recipient: address.recipient || '',
                phone: address.phone || '',
                street_line: address.street_line || address.streetLine || '',
                city: address.city || '',
                state: address.state || '',
                zip: address.zip || address.zipCode || address.zip_code || '',
                country: address.country || address.country_id || '',
            };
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

// Check if this is a service transaction
const isServiceTransaction = computed(() => {
    return props.transaction.transaction_type === 'service' || props.transaction.product?.type === 'service';
});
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
                    <!-- Show completion time when completed -->
                    <span v-if="stepStatus === 'completed' && confirmationCompletionTime" :class="confirmationCompletionClass" class="text-sm font-mono">{{ confirmationCompletionTime }}</span>
                    <div v-if="stepStatus === 'completed' && confirmationCompletionTime" :class="confirmationCompletionClass">
                        <Icon name="tick-circle" size="xl" />
                    </div>
                    <!-- Show countdown when pending -->
                    <span v-else-if="hasDeadline()" :class="confirmationCountdownClass" class="text-sm font-mono">{{ getUserFriendlyStepDeadline() }}</span>
                    <div v-else-if="hasDeadline()" :class="confirmationCountdownClass">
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
                {{ isServiceTransaction ? $t('chat.steps.clientAndServiceProviderMustConfirmTransactionBy') : $t('chat.steps.buyerAndSellerMustConfirmTransactionBy') }} <span :class="confirmationCountdownClass" class="font-mono">{{ getUserFriendlyStepDeadline() }}</span>.
            </div>

            <!-- Confirmation Users with Details -->
            <div class="space-y-3">
                <!-- Buyer/Client -->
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
                                    <span class="text-ex-gray5 dark:text-dark-ex-gray5 font-medium">{{ isServiceTransaction ? $t('transaction.waitingForClient') : $t('transaction.waitingForBuyer') }}</span>
                                </div>
                                <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ $t('transaction.publicTransaction') }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-if="transaction.buyer && shouldShowAsConfirmed(transaction.buyer.id)"
                         class="text-ex-success dark:text-dark-ex-success font-semibold">
                        {{ $t('common.confirmed2') }}
                    </div>
                    <div v-else-if="!transaction.buyer"
                         class="text-ex-warning dark:text-dark-ex-warning font-semibold">
                        {{ $t('common.pending') }}
                    </div>
                </div>

                <!-- Buyer/Client Action Buttons -->
                <div v-if="transaction.buyer && !shouldShowAsConfirmed(transaction.buyer.id) && shouldShowConfirmationButton() && currentUserId === transaction.buyer.id"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="confirmAsBuyer"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('common.confirmed2') }}
                    </button>
                    <button @click="handleRefuseTransaction"
                            class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                        {{ $t('common.cancel') }}
                    </button>
                </div>

                <!-- Join as Buyer/Client Button for Public Transactions -->
                <div v-if="!transaction.buyer && transaction.type === 'public' && shouldShowConfirmationButton()"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="joinAsBuyer"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ isServiceTransaction ? $t('transaction.joinAsClient') : $t('transaction.joinAsBuyer') }}
                    </button>
                </div>

                <!-- Seller/Service Provider -->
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
                                    <span class="text-ex-gray4 dark:text-dark-ex-gray4 font-medium">{{ isServiceTransaction ? $t('transaction.waitingForServiceProvider') : $t('transaction.waitingForSeller') }}</span>
                                </div>
                                <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ $t('transaction.publicTransaction') }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-if="transaction.seller && shouldShowAsConfirmed(transaction.seller.id)"
                         class="text-ex-success dark:text-dark-ex-success font-semibold">
                        {{ $t('common.confirmed2') }}
                    </div>
                    <div v-else-if="!transaction.seller"
                         class="text-ex-gray4 dark:text-dark-ex-gray4 font-semibold">
                        {{ $t('common.pending') }}
                    </div>
                </div>

                <!-- Seller/Service Provider Action Buttons -->
                <div v-if="transaction.seller && !shouldShowAsConfirmed(transaction.seller.id) && shouldShowConfirmationButton() && currentUserId === transaction.seller.id"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="openConfirmationModal"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ $t('common.confirmed2') }}
                    </button>
                    <button @click="handleRefuseTransaction"
                            class="px-6 py-3 border-2 border-ex-error text-ex-error font-semibold rounded-xl">
                        {{ $t('common.cancel') }}
                    </button>
                </div>

                <!-- Join as Seller/Service Provider Button for Public Transactions -->
                <div v-if="!transaction.seller && transaction.type === 'public' && shouldShowConfirmationButton()"
                     class="flex gap-2 ml-13 justify-center">
                    <button @click="joinAsSeller"
                            class="px-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl">
                        {{ isServiceTransaction ? $t('transaction.joinAsServiceProvider') : $t('transaction.joinAsSeller') }}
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
            :transaction-id="transaction.id"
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

        <!-- Shipping Popup for TBD Shipping -->
        <ShippingPopup
            v-if="isShippingTBD && countries.length > 0"
            :show="showShippingPopup"
            :initial-data="{
                buyerCountry: transaction.buyer_country?.id || transaction.buyer_country_id || null,
                payer: transaction.shipping_cost_on || 'buyer',
                timeToPost: transaction.shipping_time || '2d'
            }"
            :role="transaction.buyer_id === currentUserId ? 'buyer' : 'seller'"
            :countries="countries"
            :parties-data="{ buyer: transaction.buyer, seller: transaction.seller, isPublic: true }"
            :transaction-type="'product'"
            :is-buyer-joining="true"
            @close="showShippingPopup = false"
            @save="handleShippingDetailsSelect"
        />
    </div>
</template>
