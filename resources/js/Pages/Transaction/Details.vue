<script setup>
import {ref, computed, watch, onMounted} from 'vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import Icon from '@/Components/Icon.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import ConfirmationStep from '@/Components/Transaction/Steps/ConfirmationStep.vue';
import PaymentStep from '@/Components/Transaction/Steps/PaymentStep.vue';
import ShippingStep from '@/Components/Transaction/Steps/ShippingStep.vue';
import DeliveryStep from '@/Components/Transaction/Steps/DeliveryStep.vue';
import ServiceExecutionStep from '@/Components/Transaction/Steps/ServiceExecutionStep.vue';
import ServiceDeliveryConfirmationStep from '@/Components/Transaction/Steps/ServiceDeliveryConfirmationStep.vue';
import DeliveryConfirmationPopup from '@/Components/Chat/Popups/DeliveryConfirmationPopup.vue';
import UserReviewModal from '@/Components/Modals/UserReviewModal.vue';
import TransactionFilesPopup from '@/Components/Popups/Transaction/TransactionFilesPopup.vue';
import OpenDisputeModal from '@/Components/Modals/OpenDisputeModal.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import {router, usePage} from '@inertiajs/vue3';
import {useI18n} from 'vue-i18n';
import axios from 'axios';
import {useToast} from '@/composables/useToast.js';
import {useTransactionPolling} from '@/composables/useTransactionPolling.js';
import { useCountdown } from '@/composables/useCountdown';

const {showSuccess, showError} = useToast();

const {t} = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    activeTab: {
        type: String,
        default: 'product'
    }
});

// Setup transaction polling for automatic updates
const handleTransactionUpdate = (updatedTransaction) => {
    Object.assign(props.transaction, updatedTransaction);
};

const { startTemporaryPolling } = useTransactionPolling(
    props.transaction.reference_code,
    handleTransactionUpdate
);

// Define tabs based on transaction type
const tabs = computed(() => {
    if (isServiceTransaction.value) {
        return [
            {id: 'service', name: t('transaction.tabs.service'), icon: 'briefcase'},
            {id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user'},
            {id: 'details', name: t('transaction.tabs.details'), icon: 'document-text'}
        ];
    } else {
        return [
            {id: 'product', name: t('transaction.tabs.product'), icon: 'box-tick'},
            {id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user'},
            {id: 'delivery', name: t('transaction.tabs.delivery'), icon: 'truck-time'}
        ];
    }
});

// Active tab - use the prop from the controller
const activeTab = ref(props.activeTab);

// Watch for tab changes and update the URL
watch(activeTab, (newTab) => {
    router.get(route('transaction.show', props.transaction.reference_code), {tab: newTab}, {
        preserveState: true,
        replace: true
    });
});

// Handle tab change from ProfileLayoutWithTabs
const handleTabChange = (tabId) => {
    activeTab.value = tabId;
};

// Check if this is a service transaction
const isServiceTransaction = computed(() => {
    return props.transaction.transaction_type === 'service' || props.transaction.product?.type === 'service';
});

// Computed properties
const isCreator = computed(() => props.transaction.creator.isMe);
const otherParty = computed(() => isCreator.value ? 'buyer' : 'seller');
const myRole = computed(() => isCreator.value ? 'seller' : 'buyer');

// Check if current user is part of the transaction
const isCurrentUserPartOfTransaction = computed(() => {
    // For public transactions, check if user is actually assigned as buyer or seller
    const page = usePage();
    const currentUserId = props.transaction.currentUserId ||
                         props.transaction.auth?.user?.id ||
                         page.props.auth?.user?.id ||
                         window.Laravel?.user?.id;

    return props.transaction.buyer_id === currentUserId || props.transaction.seller_id === currentUserId;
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

// Get the other party's name for chat
const otherPartyName = computed(() => {
    // Only show other party name if current user is part of the transaction
    if (!isCurrentUserPartOfTransaction.value) {
        return '';
    }

    if (isCreator.value) {
        return isUserAvailable(props.transaction.buyer) ? (props.transaction.buyer?.name || '') : '';
    } else {
        return isUserAvailable(props.transaction.seller) ? (props.transaction.seller?.name || '') : '';
    }
});

// Check if chat is allowed for this transaction status
const canChat = computed(() => {
    // Chat is disabled for expired, closed, canceled, and refunded transactions
    const disabledStatuses = ['expired', 'closed', 'canceled', 'refunded'];
    // Disable chat when either party is missing/unavailable
    const hasBothParties = isUserAvailable(props.transaction.buyer) && isUserAvailable(props.transaction.seller);
    if (!hasBothParties) {
        return false;
    }
    return !disabledStatuses.includes(props.transaction.status);
});

// Format currency
const formatCurrency = (amount) => {
    return `€${parseFloat(amount).toFixed(2)}`;
};

// Format user ID (5000 + id)
const formatUserId = (userId) => {
    return userId ? (5000 + parseInt(userId)).toString() : 'N/A';
};

// Steps logic from TransactionBlock
const expandedSteps = ref({
    1: false,
    2: false,
    3: false,
    4: false
});

// Modal state
const showDeliveryConfirmation = ref(false);
const showReviewModal = ref(false);
const showFilesPopup = ref(false);
const showOpenDisputeModal = ref(false);
const showMapModal = ref(false);
const reviewSubjects = ref([]);
const otherPartyForReview = ref(null);


// Toggle step expansion - fix the step number handling
const toggleStepExpand = (stepNumber) => {
    expandedSteps.value[stepNumber] = !expandedSteps.value[stepNumber];
};

// Handle transaction updates from step components
const handleTransactionUpdated = async (updatedTransaction = null) => {
    if (updatedTransaction) {
        // Update the transaction data in the component
        Object.assign(props.transaction, updatedTransaction);
    } else {
        // Start temporary polling to catch updates (poll for 2 seconds)
        startTemporaryPolling(2000);
    }
};

// Refresh transaction data without page reload
const refreshTransactionData = async () => {
    try {
        console.log('Refreshing transaction data in details...');
        const response = await axios.get(route('api.transactions.show', props.transaction.reference_code || props.transaction.id));

        if (response.data && response.data.transaction) {
            // Update the transaction data in the component
            Object.assign(props.transaction, response.data.transaction);
            console.log('Transaction data refreshed successfully in details');
        } else {
            console.error('Invalid response format when refreshing transaction data');
            // Fallback to page reload if API response is invalid
            window.location.reload();
        }
    } catch (error) {
        console.error('Error refreshing transaction data in details:', error);
        // Fallback to page reload if refresh fails
        window.location.reload();
    }
};

// Handle delivery confirmation
const handleDeliveryConfirm = async (imageFile) => {
    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    if (imageFile) {
        formData.append('delivery_image', imageFile);
    }
    try {
        const response = await axios.post(route('transaction.confirm-delivery', props.transaction.reference_code), formData);
        if (response.data.success) {
            showSuccess('Transaction completed successfully!');
            showDeliveryConfirmation.value = false;

            // Refresh transaction data to get updated status
            await refreshTransactionData();

            // Check if user can review and show review modal
            await checkAndShowReviewModal();
        } else {
            showError(response.data.message || 'Something went wrong.');
        }
    } catch (error) {
        showError(error.response?.data?.message || 'Something went wrong.');
    }
};

// Check if user can review and show review modal
const checkAndShowReviewModal = async () => {
    try {
        const response = await axios.get(`/api/transactions/${props.transaction.reference_code}/can-review`);
        if (response.data.success) {
            if (response.data.can_review) {
                // Get review subjects
                const subjectsResponse = await axios.get('/api/review-subjects');
                if (subjectsResponse.data.success) {
                    reviewSubjects.value = subjectsResponse.data.data;
                    otherPartyForReview.value = response.data.other_party;
                    showReviewModal.value = true;
                }
            } else {
                // User has already reviewed this transaction
                showError(response.data.message || t('review.alreadySubmitted'));
            }
        }
    } catch (error) {
        console.error('Error checking review eligibility:', error);
        showError(t('review.errorChecking'));
    }
};

// Check if user has already submitted a review
const hasSubmittedReview = ref(false);
const checkReviewStatus = async () => {
    try {
        const response = await axios.get(`/api/transactions/${props.transaction.reference_code}/can-review`);
        if (response.data.success) {
            hasSubmittedReview.value = !response.data.can_review;
        }
    } catch (error) {
        console.error('Error checking review status:', error);
    }
};

// Handle review submission
const handleReviewSubmitted = () => {
    showSuccess(t('review.submitted'));
    showReviewModal.value = false;
    // Update review status after submission
    hasSubmittedReview.value = true;
};

// Map enum status to frontend status
const mapEnumStatusToFrontend = (enumStatus) => {
    if (isServiceTransaction.value) {
        // Service transaction status mapping
        const serviceStatusMap = {
            0: 'pending_join',
            1: 'waiting_confirmation',
            2: 'waiting_payment',
            3: 'in_progress',
            4: 'service_completed',
            5: 'successful',
            6: 'rejected',
            7: 'canceled',
            8: 'expired',
            9: 'dispute',
            10: 'refunded',
            11: 'canceled',
            12: 'canceled',
            13: 'canceled',
            14: 'canceled',
            15: 'reported'
        };
        return serviceStatusMap[enumStatus] || 'pending_join';
    } else {
        // Product transaction status mapping
        const productStatusMap = {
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
        return productStatusMap[enumStatus] || 'pending_join';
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

    // Handle service transactions
    if (isServiceTransaction.value) {
        switch (step) {
            case 1: // Confirmation
                if (['pending_join', 'waiting_confirmation'].includes(status)) return 'pending';
                if (['waiting_payment', 'in_progress', 'service_completed', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 2: // Payment
                if (status === 'waiting_payment') return 'pending';
                if (['in_progress', 'service_completed', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 3: // Service Execution
                if (status === 'in_progress') return 'pending';
                if (['service_completed', 'successful'].includes(status)) return 'completed';
                return 'inactive';
            case 4: // Delivery Confirmation
                if (status === 'service_completed') return 'pending';
                if (status === 'successful') return 'completed';
                return 'inactive';
            default:
                return 'inactive';
        }
    }

    // Handle product transactions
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
        case 'shipped':
        case 'in_progress':
        case 'service_completed':
            return 'text-ex-warning dark:text-dark-ex-warning';
        case 'canceled':
        case 'expired':
        case 'refunded':
        case 'reported':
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
            return 'timer';
        case 'shipped':
            return 'truck-time';
        case 'in_progress':
            return 'clock';
        case 'service_completed':
            return 'briefcase';
        case 'canceled':
        case 'expired':
            return 'close-circle';
        case 'refunded':
            return 'wallet-minus';
        case 'reported':
            return 'warning-2';
        case 'dispute':
            return 'warning-2';
        default:
            return 'info-circle';
    }
};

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

// Check review status when component mounts
onMounted(() => {
    // Check review status for completed transactions
    if (props.transaction.status === 'delivered' || props.transaction.status === 'successful') {
        checkReviewStatus();
    }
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

// Copy to clipboard functionality
const copyToClipboard = async (text, successMessage) => {
    try {
        await navigator.clipboard.writeText(text);
        showSuccess(successMessage);
    } catch (error) {
        console.error('Failed to copy to clipboard:', error);
        showError('Failed to copy to clipboard');
    }
};

// Copy transaction link
const copyTransactionLink = () => {
    // Use short code if available, otherwise use current URL
    const url = props.transaction.short_code
        ? `${window.location.origin}/t/${props.transaction.short_code}`
        : window.location.href;
    copyToClipboard(url, t('common.copiedToClipboard'));
};

// Copy parcel machine address
const copyParcelAddress = () => {
    if (props.transaction.parcel_machine?.address) {
        copyToClipboard(props.transaction.parcel_machine.address, t('common.copiedToClipboard'));
    }
};

// Copy buyer phone number
const copyBuyerPhone = () => {
    if (props.transaction.buyer?.phone && props.transaction.buyer?.country_code) {
        const fullPhoneNumber = `${props.transaction.buyer.country_code}${props.transaction.buyer.phone}`;
        copyToClipboard(fullPhoneNumber, t('common.copiedToClipboard'));
    }
};

// Check if user can open dispute
const canOpenDispute = computed(() => {
    // Can open dispute after both parties confirm (waiting_payment) until before buyer confirms receipt
    // Valid statuses for products: waiting_payment, payment_confirmed, waiting_shipping, shipped, delivered (but not successful/completed)
    // Valid statuses for services: waiting_payment, in_progress, service_completed (but not successful/completed)
    const productValidStatuses = ['waiting_payment', 'payment_confirmed', 'waiting_shipping', 'shipped', 'delivered'];
    const serviceValidStatuses = ['waiting_payment', 'in_progress', 'service_completed', 'successful'];
    const validStatuses = isServiceTransaction.value ? serviceValidStatuses : productValidStatuses;

    const isPartOfTransaction = isCurrentUserPartOfTransaction.value;
    const noExistingDispute = props.transaction.status !== 'dispute';

    return validStatuses.includes(props.transaction.status) && isPartOfTransaction && noExistingDispute;
});

// Check if current user is the buyer
const isBuyer = computed(() => {
    return props.transaction.buyer_id === props.transaction.currentUserId;
});

// Check if current user is the seller
const isSeller = computed(() => {
    return props.transaction.seller_id === props.transaction.currentUserId;
});

// Check if transaction is in dispute
const isInDispute = computed(() => {
    return props.transaction.status === 'dispute' && props.transaction.dispute;
});

// Current user id helper
const currentUserId = computed(() => {
    const page = usePage();
    return props.transaction.currentUserId ||
        props.transaction.auth?.user?.id ||
        page.props.auth?.user?.id ||
        window.Laravel?.user?.id;
});

// Check if current user opened the dispute
const isDisputeOpener = computed(() => {
    if (!props.transaction.dispute) return false;
    // In transaction payload, `initiated_by` may be 'me' | 'other_party'. Prefer that first.
    if (props.transaction.dispute.initiated_by === 'me') return true;
    // Fallback to comparing ids if backend provided `initiated_by_id`
    const me = currentUserId.value ? Number(currentUserId.value) : currentUserId.value;
    if (props.transaction.dispute.initiated_by_id && me) {
        return Number(props.transaction.dispute.initiated_by_id) === me;
    }
    return false;
});

// Can cancel dispute
const canCancelDispute = computed(() => {
    return props.transaction.status === 'dispute'
        && !!props.transaction.dispute
        && isDisputeOpener.value
        && (props.transaction.dispute.status === 'open' || !props.transaction.dispute.status);
});

// Handle cancel dispute
const handleCancelDispute = async () => {
    try {
        const response = await axios.post(route('dispute.cancel', props.transaction.id));
        if (response.data?.success) {
            showSuccess('Dispute cancelled successfully');
            await refreshTransactionData();
        } else {
            showError(response.data?.message || 'Failed to cancel dispute');
        }
    } catch (error) {
        showError(error.response?.data?.message || 'Failed to cancel dispute');
    }
};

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

// Setup countdown for confirmation deadline in delivery tab
const confirmationDeadlineForDelivery = computed(() => {
    if (props.transaction.deadlines?.confirmation?.deadline) {
        return props.transaction.deadlines.confirmation.deadline;
    }
    return props.transaction.confirmation_deadline;
});

const originalConfirmationDurationForDelivery = computed(() => {
    if (props.transaction.deadlines?.confirmation?.original_duration_seconds) {
        return props.transaction.deadlines.confirmation.original_duration_seconds;
    }
    // Default to 24 hours (86400 seconds) if no original duration is provided
    return 86400;
});

const {
    formattedCountdown: confirmationCountdownForDelivery,
    countdownClass: confirmationCountdownClassForDelivery,
    isExpired: isConfirmationExpiredForDelivery
} = useCountdown(confirmationDeadlineForDelivery, originalConfirmationDurationForDelivery);

// Tour configuration for each tab
const productTabTourSteps = computed(() => {
    const steps = [
        {
            key: 'transactionInfo',
            selector: '.transaction-info-block',
            position: 'bottom'
        },
        {
            key: 'chatButton',
            selector: '.chat-button',
            position: 'bottom'
        },
        {
            key: 'priceInfo',
            selector: '.price-section',
            position: 'bottom'
        },
        {
            key: 'paymentBreakdown',
            selector: '.payment-breakdown',
            position: 'bottom'
        }
    ];

    // Add transaction steps based on transaction type
    if (isServiceTransaction.value) {
        steps.push(
            {
                key: 'transactionSteps',
                selector: '.transaction-steps-service',
                position: 'top'
            },
            {
                key: 'stepConfirmation',
                selector: '.confirmation-step',
                position: 'right'
            },
            {
                key: 'stepPayment',
                selector: '.payment-step',
                position: 'right'
            },
            {
                key: 'stepShipping',
                selector: '.service-execution-step',
                position: 'right'
            },
            {
                key: 'stepDelivery',
                selector: '.service-delivery-confirmation-step',
                position: 'right'
            }
        );
    } else {
        steps.push(
            {
                key: 'transactionSteps',
                selector: '.transaction-steps-product',
                position: 'top'
            },
            {
                key: 'stepConfirmation',
                selector: '.confirmation-step',
                position: 'right'
            },
            {
                key: 'stepPayment',
                selector: '.payment-step',
                position: 'right'
            },
            {
                key: 'stepShipping',
                selector: '.shipping-step',
                position: 'right'
            },
            {
                key: 'stepDelivery',
                selector: '.delivery-step',
                position: 'right'
            }
        );
    }

    // Add conditional steps
    if (hasFiles.value) {
        steps.push({
            key: 'filesButton',
            selector: '.files-button',
            position: 'bottom'
        });
    }

    if (props.transaction.status === 'dispute' && props.transaction.dispute) {
        steps.push({
            key: 'disputeWarning',
            selector: '.dispute-warning',
            position: 'bottom'
        });
    }

    if (props.transaction.status === 'delivered' || props.transaction.status === 'successful') {
        steps.push({
            key: 'reviewSection',
            selector: '.review-section',
            position: 'bottom'
        });
    }

    if (canOpenDispute.value) {
        steps.push({
            key: 'disputeSection',
            selector: '.dispute-section',
            position: 'bottom'
        });
    }

    return steps;
});

const partiesTabTourSteps = computed(() => {
    return [
        {
            key: 'partiesTab',
            selector: '.parties-tab-content',
            position: 'bottom'
        },
        {
            key: 'buyerInfo',
            selector: '.buyer-info',
            position: 'right'
        },
        {
            key: 'sellerInfo',
            selector: '.seller-info',
            position: 'right'
        }
    ];
});

const deliveryTabTourSteps = computed(() => {
    return [
        {
            key: 'deliveryTab',
            selector: '.delivery-tab-content',
            position: 'bottom'
        },
        {
            key: 'deliveryAddress',
            selector: '.delivery-address',
            position: 'right'
        },
        {
            key: 'shippingInfo',
            selector: '.shipping-info',
            position: 'right'
        },
        {
            key: 'confirmationDeadline',
            selector: '.confirmation-deadline',
            position: 'right'
        }
    ];
});

const serviceDetailsTabTourSteps = computed(() => {
    return [
        {
            key: 'serviceDetails',
            selector: '.service-details',
            position: 'bottom'
        }
    ];
});

// Get current tour steps based on active tab
const currentTourSteps = computed(() => {
    switch (activeTab.value) {
        case 'product':
        case 'service':
            return productTabTourSteps.value;
        case 'parties':
            return partiesTabTourSteps.value;
        case 'delivery':
            return deliveryTabTourSteps.value;
        case 'details':
            return serviceDetailsTabTourSteps.value;
        default:
            return productTabTourSteps.value;
    }
});

// Get current tour name based on active tab
const currentTourName = computed(() => {
    switch (activeTab.value) {
        case 'product':
            return 'transactionDetail.productTab';
        case 'service':
            return 'transactionDetail.serviceTab';
        case 'parties':
            return 'transactionDetail.partiesTab';
        case 'delivery':
            return 'transactionDetail.deliveryTab';
        case 'details':
            return 'transactionDetail.serviceDetailsTab';
        default:
            return 'transactionDetail.productTab';
    }
});
</script>

<template>
    <div class="transaction-details-page">
        <!-- Onboarding Tour -->
        <OnboardingTour
            :key="currentTourName"
            :tour-name="currentTourName"
            :steps="currentTourSteps"
            :auto-start="true"
            @tour-completed="() => console.log('Transaction details tour completed')"
            @tour-skipped="() => console.log('Transaction details tour skipped')"
            @tour-closed="() => console.log('Transaction details tour closed')"
        />

        <ProfileLayoutWithTabs
            :title="$t('transaction.details')"
            :tabs="tabs"
            :active-tab="activeTab"
            :back-button-route="route('transaction.index')"
            :clickable-tabs="true"
            @tab-change="handleTabChange"
        >
        <!-- Product Tab Content -->
        <div v-if="activeTab === 'product'" class="space-y-4">
            <!-- Transaction Info Block -->
            <div class="transaction-info-block bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <!-- Transaction ID -->
                <div class="flex flex-row flex-wrap gap-2 w-full justify-center items-center mb-3">
                    <div class="text-ex-success dark:text-dark-ex-success text-sm font-medium">
                        ID: {{ transaction.reference_code || transaction.id }}
                    </div>
                    <!-- Chat Button -->
                    <button
                        v-if="otherPartyName && canChat"
                        @click="router.visit(route('chat.show', transaction.id))"
                        class="chat-button flex items-center gap-2 px-3 py-2 rounded-lg bg-ex-info dark:bg-ex-info text-white hover:bg-opacity-90 transition-colors duration-200 text-sm"
                    >
                        <div class="flex items-center justify-center">
                            <Icon name="Chat-3" size="sm"/>
                        </div>
                        <span>{{ $t('transaction.tooltips.chatWith') }} {{ otherPartyName }}</span>
                    </button>

                    <!-- Disabled Chat Button -->
                    <button
                        v-if="otherPartyName && !canChat"
                        disabled
                        class="flex items-center gap-2 px-3 py-2 rounded-lg bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-dark-ex-gray5 cursor-not-allowed opacity-50 text-sm"
                        :title="$t('transaction.tooltips.chatDisabled')"
                    >
                        <div class="flex items-center justify-center">
                            <Icon name="Chat-3" size="sm"/>
                        </div>
                        <span>{{ $t('transaction.tooltips.chatWith') }} {{ otherPartyName }}</span>
                    </button>
                </div>

                <!-- Product Name -->
                <div class="flex items-center gap-2 mb-3">
                    <div class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl flex-1">
                        {{ transaction.product.name }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.copyLink') }}
                        </span>
                        <button
                            @click="copyTransactionLink"
                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors duration-200"
                            :title="$t('common.copy')"
                        >
                            <Icon name="copy" size="sm"/>
                        </button>
                    </div>
                </div>

                <!-- Type and Created Date -->
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-ex-gray5 dark:text-dark-ex-black4 text-sm">
                        {{ $t('transaction.condition.title') }}: {{ $t(`transaction.condition.${transaction.product.condition}`) }}
                    </span>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">|</span>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                        {{ $t('transaction.createdDate') }}: {{ transaction.created_at }}
                    </span>
                </div>

                <!-- Category and URL on same line -->
                <div class="flex flex-row flex-wrap gap-2 w-full items-center mb-4">
                    <div
                        class="bg-ex-gray2 dark:bg-dark-ex-gray3 px-2 py-1 rounded text-ex-gray5 dark:text-dark-ex-gray5 text-sm">
                        {{ transaction.product.category }}
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ transaction.product.url }}
                        </div>
                        <!-- Description Button -->
                        <button
                            v-if="hasFiles"
                            @click="showFilesPopup = true"
                            class="files-button flex items-center gap-1 px-2 py-1 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors text-xs"
                            :title="$t('transaction.files.viewFiles')"
                        >
                            <Icon name="Document" size="xs"/>
                            <span>{{ $t('transaction.description') }} & {{ $t('transaction.files.title') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Price -->
                <div class="price-section border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-4">
                    <div class="flex items-center justify-between">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                            {{ $t('transaction.price') }}:
                        </span>
                        <span class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-xl">
                            {{ $t('currency.euro') }}{{ transaction.product.price || transaction.price }}
                        </span>
                    </div>
                </div>

                <!-- Payment Summary (For buyers and sellers when shipping is paid by buyer) -->
                <div v-if="paymentBreakdown" class="payment-breakdown border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-4 mt-4">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-semibold mb-3">
                        {{ isBuyer ? $t('payment.paymentSummary') : $t('payment.receiptSummary') }}
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.productPrice') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black4">€{{ paymentBreakdown.productPrice.toFixed(2) }}</span>
                        </div>
                        <div v-if="paymentBreakdown.shippingCost > 0" class="flex justify-between text-sm">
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
                            <span class="text-ex-black1 dark:text-dark-ex-black4">€{{ paymentBreakdown.shippingCost.toFixed(2) }}</span>
                        </div>
                        <!-- Parcel Machine Details -->
                        <div v-if="transaction.parcel_machine" class="mt-2 p-2 bg-ex-gray2 dark:bg-dark-ex-gray3 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <img v-if="transaction.shipping_company?.logo" :src="transaction.shipping_company.logo" :alt="transaction.shipping_company.name" class="w-4 h-4 object-contain">
                                <span class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black1">
                                    {{ transaction.shipping_company?.name || 'Parcel Machine' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ transaction.parcel_machine.address }}
                                </div>
                                <button
                                    @click.stop.prevent="copyParcelAddress"
                                    class="flex items-center justify-center w-7 h-7 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors duration-200"
                                    :title="$t('common.copy')"
                                >
                                    <Icon name="copy" size="sm"/>
                                </button>
                                <button
                                    v-if="transaction.parcel_machine.x_coordinate && transaction.parcel_machine.y_coordinate"
                                    @click.stop.prevent="openMapModal"
                                    class="text-sm text-ex-success dark:text-dark-ex-success hover:underline ml-2"
                                >
                                    {{ $t('payment.showOnMap') }}
                                </button>
                            </div>
                            <!-- Buyer Mobile Number (shown after confirmation) -->
                            <div v-if="hasPassedConfirmation && transaction.buyer?.phone" class="mt-1 flex items-center gap-2">
                                <div class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ $t('transaction.buyer') }}: {{ transaction.buyer.country_code }}{{ transaction.buyer.phone }}
                                </div>
                                <button
                                    @click.stop.prevent="copyBuyerPhone"
                                    class="flex items-center justify-center w-7 h-7 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors duration-200"
                                    :title="$t('common.copy')"
                                >
                                    <Icon name="copy" size="sm"/>
                                </button>
                            </div>
                        </div>
                        <div v-if="isBuyer && (paymentBreakdown.originalBuyerCommission > 0 || paymentBreakdown.buyerCommission > 0)" class="flex justify-between text-sm">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black4">
                                <span v-if="paymentBreakdown.buyerDiscount > 0" class="line-through text-ex-gray4 dark:text-dark-ex-gray5">€{{ paymentBreakdown.originalBuyerCommission.toFixed(2) }}</span>
                                <span :class="paymentBreakdown.buyerDiscount > 0 ? 'ml-2' : ''">€{{ paymentBreakdown.buyerCommission.toFixed(2) }}</span>
                            </span>
                        </div>
                        <div v-if="isSeller && (paymentBreakdown.originalSellerCommission > 0 || paymentBreakdown.sellerCommission > 0)" class="flex justify-between text-sm">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black4">
                                <span v-if="paymentBreakdown.sellerDiscount > 0" class="line-through text-ex-gray4 dark:text-dark-ex-gray5">€{{ paymentBreakdown.originalSellerCommission.toFixed(2) }}</span>
                                <span :class="paymentBreakdown.sellerDiscount > 0 ? 'ml-2' : ''">€{{ paymentBreakdown.sellerCommission.toFixed(2) }}</span>
                            </span>
                        </div>
                        <div class="flex justify-between text-sm font-semibold border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-2 mt-2">
                            <span class="text-ex-gray4 dark:text-dark-ex-black4">{{ isBuyer ? $t('payment.totalAmount') : $t('payment.totalReceipt') }}:</span>
                            <span class="text-ex-success dark:text-dark-ex-success">€{{ paymentBreakdown.total.toFixed(2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dispute Warning (only shown when transaction is in dispute) -->
            <div v-if="transaction.status === 'dispute' && transaction.dispute" class="dispute-warning bg-ex-warning bg-opacity-10 dark:bg-ex-warning dark:bg-opacity-10 border-2 border-ex-warning border-opacity-50 p-4 rounded-xl mb-4">
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center text-ex-warning dark:text-ex-warning mt-1">
                        <Icon name="warning-2" size="lg"/>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-ex-warning dark:text-ex-warning font-bold text-lg mb-2">
                            {{ $t('dispute.transactionInDispute.title') }}
                        </h3>
                        <p class="text-ex-warning dark:text-ex-warning font-medium mb-3">
                            {{ $t('dispute.transactionInDispute.message') }}
                        </p>
                        <div v-if="canCancelDispute" class="flex justify-end mt-2">
                            <button
                                @click="handleCancelDispute"
                                class="flex items-center gap-2 px-4 py-2 rounded-lg bg-ex-error text-white hover:bg-opacity-90 transition-colors duration-200"
                            >
                                <div class="flex items-center justify-center">
                                    <Icon name="close-circle" size="sm"/>
                                </div>
                                <span>{{ $t('dispute.cancel') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Status Steps (only for product transactions) -->
            <div v-if="!isServiceTransaction" class="transaction-steps-product bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('transaction.status.latestTransactionStatus') }}
                </div>

                <div class="relative">
                    <!-- Vertical Line -->
                    <div
                        class="absolute z-1 left-2 top-0 bottom-0 w-px bg-ex-gray4 dark:bg-dark-ex-gray4 opacity-20"></div>

                    <!-- Steps -->
                    <div class="space-y-6">
                        <!-- Step 1: Confirmation -->
                        <ConfirmationStep
                            :transaction="transaction"
                            :step-status="getStepStatus(1)"
                            :is-expanded="expandedSteps[1]"
                            :is-in-dispute="isInDispute"
                            class="confirmation-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(1)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 2: Payment -->
                        <PaymentStep
                            :transaction="transaction"
                            :step-status="getStepStatus(2)"
                            :is-expanded="expandedSteps[2]"
                            :is-in-dispute="isInDispute"
                            class="payment-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(2)"
                        />

                        <!-- Step 3: Shipping -->
                        <ShippingStep
                            :transaction="transaction"
                            :step-status="getStepStatus(3)"
                            :is-expanded="expandedSteps[3]"
                            :is-in-dispute="isInDispute"
                            class="shipping-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(3)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 4: Delivery -->
                        <DeliveryStep
                            :transaction="transaction"
                            :step-status="getStepStatus(4)"
                            :is-expanded="expandedSteps[4]"
                            :is-in-dispute="isInDispute"
                            class="delivery-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(4)"
                            @transaction-updated="handleTransactionUpdated"
                            @show-delivery-confirmation="showDeliveryConfirmation = true"
                        />
                    </div>
                </div>
            </div>

            <!-- Review Button for Completed Transactions -->
            <div v-if="transaction.status === 'delivered' || transaction.status === 'successful'"
                 class="review-section bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('review.title') }}
                </div>

                <!-- Show button if review not submitted -->
                <div v-if="!hasSubmittedReview">
                    <button
                        @click="checkAndShowReviewModal"
                        class="w-full bg-ex-success dark:bg-ex-success text-white py-3 px-4 rounded-lg hover:bg-opacity-90 transition-colors duration-200 flex items-center justify-center gap-2"
                    >
                        <Icon name="Star-3" size="lg"/>
                        <span>{{ $t('review.submit') }}</span>
                    </button>
                </div>

                <!-- Show message if review already submitted -->
                <div v-else class="bg-ex-gray2 dark:bg-dark-ex-gray3 p-4 rounded-lg">
                    <div class="flex items-center justify-center gap-2 text-ex-success dark:text-dark-ex-success">
                        <Icon name="tick-circle" size="lg"/>
                        <span class="font-medium">{{ $t('review.alreadySubmitted') }}</span>
                    </div>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm text-center mt-2">
                        {{ $t('review.alreadySubmittedDesc') }}
                    </p>
                </div>
            </div>

            <!-- Open Dispute Button -->
            <div v-if="canOpenDispute" class="dispute-section bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('dispute.title') }}
                </div>

                <div class="bg-ex-warning bg-opacity-10 dark:bg-ex-warning dark:bg-opacity-10 border border-ex-warning border-opacity-30 rounded-lg p-3 mb-4">
                    <div class="flex items-start gap-2">
                        <div class="text-ex-warning dark:text-ex-warning mt-0.5">
                            <Icon name="warning-2" size="sm"/>
                        </div>
                        <p class="text-ex-warning dark:text-ex-warning font-medium text-sm">
                            {{ $t('dispute.infoMessage') }}
                        </p>
                    </div>
                </div>

                <button
                    @click="showOpenDisputeModal = true"
                    class="w-full bg-ex-error text-white py-3 px-4 rounded-lg hover:bg-opacity-90 transition-colors duration-200 flex items-center justify-center gap-2"
                >
                    <Icon name="warning" size="lg"/>
                    <span>{{ $t('dispute.openDispute') }}</span>
                </button>
            </div>
        </div>

        <!-- Service Tab Content -->
        <div v-if="activeTab === 'service'" class="space-y-4">
            <!-- Service Info Block -->
            <div class="transaction-info-block bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <!-- Transaction ID -->
                <div class="flex flex-row flex-wrap gap-2 w-full justify-center items-center mb-3">
                    <div class="text-ex-success dark:text-dark-ex-success text-sm font-medium">
                        ID: {{ transaction.reference_code || transaction.id }}
                    </div>
                    <!-- Chat Button -->
                    <button
                        v-if="otherPartyName && canChat"
                        @click="router.visit(route('chat.show', transaction.id))"
                        class="chat-button flex items-center gap-2 px-3 py-2 rounded-lg bg-ex-info dark:bg-ex-info text-white hover:bg-opacity-90 transition-colors duration-200 text-sm"
                    >
                        <div class="flex items-center justify-center">
                            <Icon name="Chat-3" size="sm"/>
                        </div>
                        <span>{{ $t('transaction.tooltips.chatWith') }} {{ otherPartyName }}</span>
                    </button>

                    <!-- Disabled Chat Button -->
                    <button
                        v-if="otherPartyName && !canChat"
                        disabled
                        class="flex items-center gap-2 px-3 py-2 rounded-lg bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-dark-ex-gray5 cursor-not-allowed opacity-50 text-sm"
                        :title="$t('transaction.tooltips.chatDisabled')"
                    >
                        <div class="flex items-center justify-center">
                            <Icon name="Chat-3" size="sm"/>
                        </div>
                        <span>{{ $t('transaction.tooltips.chatWith') }} {{ otherPartyName }}</span>
                    </button>
                </div>

                <!-- Service Name -->
                <div class="flex items-center gap-2 mb-3">
                    <div class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl flex-1">
                        {{ transaction.product.name }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.copyLink') }}
                        </span>
                        <button
                            @click="copyTransactionLink"
                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors duration-200"
                            :title="$t('common.copy')"
                        >
                            <Icon name="copy" size="sm"/>
                        </button>
                    </div>
                </div>

                <!-- Type and Created Date -->
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-ex-gray5 dark:text-dark-ex-black4 text-sm">
                        {{ $t('transaction.type.title') }}: {{ $t('transaction.type.service') }}
                    </span>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">|</span>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                        {{ $t('transaction.createdDate') }}: {{ transaction.created_at }}
                    </span>
                </div>

                <!-- Category and URL on same line -->
                <div class="flex flex-row flex-wrap gap-2 w-full items-center mb-4">
                    <div
                        class="bg-ex-gray2 dark:bg-dark-ex-gray3 px-2 py-1 rounded text-ex-gray5 dark:text-dark-ex-gray5 text-sm">
                        {{ transaction.product.category }}
                    </div>
                    <div class="flex items-center gap-2">
                        <!-- <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ transaction.product.url }}
                        </div> -->
                        <!-- Description Button -->
                        <button
                            v-if="hasFiles"
                            @click="showFilesPopup = true"
                            class="files-button flex items-center gap-1 px-2 py-1 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors text-xs"
                            :title="$t('transaction.files.viewFiles')"
                        >
                            <Icon name="Document" size="xs"/>
                            <span>{{ $t('transaction.description') }} & {{ $t('transaction.files.title') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Service Details -->
                <div v-if="transaction.service_details" class="bg-ex-gray2 dark:bg-dark-ex-gray3 p-3 rounded-lg mb-4">
                    <div class="flex items-center gap-2 mb-2">
                        <Icon name="document-text" size="lg" class="text-ex-success"/>
                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black4">
                            {{ $t('chat.steps.serviceExecution.serviceDetails') }}
                        </span>
                    </div>
                    <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 leading-relaxed">
                        {{ transaction.service_details }}
                    </p>
                </div>


                <!-- Price -->
                <div class="price-section border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-4">
                    <div class="flex items-center justify-between">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                            {{ $t('transaction.price') }}:
                        </span>
                        <span class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-xl">
                            {{ $t('currency.euro') }}{{ transaction.product.price || transaction.price }}
                        </span>
                    </div>
                </div>

                <!-- Payment Summary (For clients and service providers when applicable) -->
                <div v-if="paymentBreakdown" class="payment-breakdown border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-4 mt-4">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-semibold mb-3">
                        {{ isBuyer ? $t('payment.paymentSummary') : $t('payment.receiptSummary') }}
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.servicePrice') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black4">€{{ paymentBreakdown.productPrice.toFixed(2) }}</span>
                        </div>
                        <div v-if="isBuyer && (paymentBreakdown.originalBuyerCommission > 0 || paymentBreakdown.buyerCommission > 0)" class="flex justify-between text-sm">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black4">
                                <span v-if="paymentBreakdown.buyerDiscount > 0" class="line-through text-ex-gray4 dark:text-dark-ex-gray5">€{{ paymentBreakdown.originalBuyerCommission.toFixed(2) }}</span>
                                <span :class="paymentBreakdown.buyerDiscount > 0 ? 'ml-2' : ''">€{{ paymentBreakdown.buyerCommission.toFixed(2) }}</span>
                            </span>
                        </div>
                        <div v-if="isSeller && (paymentBreakdown.originalSellerCommission > 0 || paymentBreakdown.sellerCommission > 0)" class="flex justify-between text-sm">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black4">
                                <span v-if="paymentBreakdown.sellerDiscount > 0" class="line-through text-ex-gray4 dark:text-dark-ex-gray5">€{{ paymentBreakdown.originalSellerCommission.toFixed(2) }}</span>
                                <span :class="paymentBreakdown.sellerDiscount > 0 ? 'ml-2' : ''">€{{ paymentBreakdown.sellerCommission.toFixed(2) }}</span>
                            </span>
                        </div>
                        <div class="flex justify-between text-sm font-semibold border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-2 mt-2">
                            <span class="text-ex-gray4 dark:text-dark-ex-black4">{{ isBuyer ? $t('payment.totalAmount') : $t('payment.totalReceipt') }}:</span>
                            <span class="text-ex-success dark:text-dark-ex-success">€{{ paymentBreakdown.total.toFixed(2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dispute Warning (only shown when transaction is in dispute) -->
            <div v-if="transaction.status === 'dispute' && transaction.dispute" class="dispute-warning bg-ex-warning bg-opacity-10 dark:bg-ex-warning dark:bg-opacity-10 border-2 border-ex-warning border-opacity-50 p-4 rounded-xl mb-4">
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center text-ex-warning dark:text-ex-warning mt-1">
                        <Icon name="warning-2" size="lg"/>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-ex-warning dark:text-ex-warning font-bold text-lg mb-2">
                            {{ $t('dispute.transactionInDispute.title') }}
                        </h3>
                        <p class="text-ex-warning dark:text-ex-warning font-medium mb-3">
                            {{ $t('dispute.transactionInDispute.message') }}
                        </p>
                        <div v-if="canCancelDispute" class="flex justify-end mt-2">
                            <button
                                @click="handleCancelDispute"
                                class="flex items-center gap-2 px-4 py-2 rounded-lg bg-ex-error text-white hover:bg-opacity-90 transition-colors duration-200"
                            >
                                <div class="flex items-center justify-center">
                                    <Icon name="close-circle" size="sm"/>
                                </div>
                                <span>{{ $t('dispute.cancel') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Status Steps (only for service transactions) -->
            <div v-if="isServiceTransaction" class="transaction-steps-service bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('transaction.status.latestTransactionStatus') }}
                </div>

                <div class="relative">
                    <!-- Vertical Line -->
                    <div
                        class="absolute z-1 left-2 top-0 bottom-0 w-px bg-ex-gray4 dark:bg-dark-ex-gray4 opacity-20"></div>

                    <!-- Steps -->
                    <div class="space-y-6">
                        <!-- Step 1: Confirmation -->
                        <ConfirmationStep
                            :transaction="transaction"
                            :step-status="getStepStatus(1)"
                            :is-expanded="expandedSteps[1]"
                            :is-in-dispute="isInDispute"
                            class="confirmation-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(1)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 2: Payment -->
                        <PaymentStep
                            :transaction="transaction"
                            :step-status="getStepStatus(2)"
                            :is-expanded="expandedSteps[2]"
                            :is-in-dispute="isInDispute"
                            class="payment-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(2)"
                        />

                        <!-- Step 3: Service Execution -->
                        <ServiceExecutionStep
                            :transaction="transaction"
                            :step-status="getStepStatus(3)"
                            :is-expanded="expandedSteps[3]"
                            :is-in-dispute="isInDispute"
                            class="service-execution-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(3)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 4: Service Delivery Confirmation -->
                        <ServiceDeliveryConfirmationStep
                            :transaction="transaction"
                            :step-status="getStepStatus(4)"
                            :is-expanded="expandedSteps[4]"
                            :is-in-dispute="isInDispute"
                            class="service-delivery-confirmation-step"
                            @toggle-expand="() => !isInDispute && toggleStepExpand(4)"
                            @transaction-updated="handleTransactionUpdated"
                        />
                    </div>
                </div>
            </div>

            <!-- Review Button for Completed Transactions -->
            <div v-if="transaction.status === 'delivered' || transaction.status === 'successful'"
                 class="review-section bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('review.title') }}
                </div>

                <!-- Show button if review not submitted -->
                <div v-if="!hasSubmittedReview">
                    <button
                        @click="checkAndShowReviewModal"
                        class="w-full bg-ex-success dark:bg-ex-success text-white py-3 px-4 rounded-lg hover:bg-opacity-90 transition-colors duration-200 flex items-center justify-center gap-2"
                    >
                        <Icon name="Star-3" size="lg"/>
                        <span>{{ $t('review.submit') }}</span>
                    </button>
                </div>

                <!-- Show message if review already submitted -->
                <div v-else class="bg-ex-gray2 dark:bg-dark-ex-gray3 p-4 rounded-lg">
                    <div class="flex items-center justify-center gap-2 text-ex-success dark:text-dark-ex-success">
                        <Icon name="tick-circle" size="lg"/>
                        <span class="font-medium">{{ $t('review.alreadySubmitted') }}</span>
                    </div>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm text-center mt-2">
                        {{ $t('review.alreadySubmittedDesc') }}
                    </p>
                </div>
            </div>

            <!-- Open Dispute Button -->
            <div v-if="canOpenDispute" class="dispute-section bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('dispute.title') }}
                </div>

                <div class="bg-ex-warning bg-opacity-10 dark:bg-ex-warning dark:bg-opacity-10 border border-ex-warning border-opacity-30 rounded-lg p-3 mb-4">
                    <div class="flex items-start gap-2">
                        <div class="text-ex-warning dark:text-ex-warning mt-0.5">
                            <Icon name="warning-2" size="sm"/>
                        </div>
                        <p class="text-ex-warning dark:text-ex-warning font-medium text-sm">
                            {{ $t('dispute.infoMessage') }}
                        </p>
                    </div>
                </div>

                <button
                    @click="showOpenDisputeModal = true"
                    class="w-full bg-ex-error text-white py-3 px-4 rounded-lg hover:bg-opacity-90 transition-colors duration-200 flex items-center justify-center gap-2"
                >
                    <Icon name="warning" size="lg"/>
                    <span>{{ $t('dispute.openDispute') }}</span>
                </button>
            </div>
        </div>

        <!-- Parties Tab Content -->
        <div v-if="activeTab === 'parties'" class="parties-tab-content space-y-4">
            <!-- Buyer/Client Section -->
            <div class="buyer-info bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="Edit-Square-3" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ isServiceTransaction ? $t('transaction.client') : $t('transaction.buyer') }}
                    </span>
                </div>
                <!-- divider -->
                <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>
                <div class="flex items-center justify-between">
                    <div v-if="transaction.buyer" class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray3 p-1 overflow-hidden">
                            <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name"
                                 class="w-full h-full rounded-full object-cover"/>
                        </div>
                        <div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium text-base">
                                {{ transaction.buyer.name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-success dark:text-dark-ex-success text-sm">
                                    ID: {{ formatUserId(transaction.buyer.id) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <!-- Anonymous buyer for public transactions -->
                    <div v-else class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-ex-gray3 dark:bg-dark-ex-gray3 flex items-center justify-center border border-ex-gray3 dark:border-dark-ex-gray3">
                            <Icon name="Profile" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                        </div>
                        <div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-medium text-base">
                                {{ isServiceTransaction ? $t('transaction.waitingForClient') : $t('transaction.waitingForBuyer') }}
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                    {{ $t('transaction.publicTransaction') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div v-if="transaction.buyer?.isMe" class="">
                        <span class="text-ex-black1 dark:text-dark-ex-black4 text-sm font-medium">
                            {{ $t('transaction.me') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Seller/Service Provider Section -->
            <div class="seller-info bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="Edit-Square-3" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ isServiceTransaction ? $t('transaction.serviceProvider') : $t('transaction.seller') }}
                    </span>
                </div>
                <!-- divider -->
                <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>
                <div class="flex items-center justify-between">
                    <div v-if="transaction.seller" class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray3 p-1 overflow-hidden">
                            <img :src="transaction.seller.avatar" :alt="transaction.seller.name"
                                 class="w-full h-full rounded-full object-cover"/>
                        </div>
                        <div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium text-base">
                                {{ transaction.seller.name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-success dark:text-dark-ex-success text-sm">
                                    ID: {{ formatUserId(transaction.seller.id) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <!-- Anonymous seller for public transactions -->
                    <div v-else class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-ex-gray3 dark:bg-dark-ex-gray3 flex items-center justify-center border border-ex-gray3 dark:border-dark-ex-gray3">
                            <Icon name="Profile" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                        </div>
                        <div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-medium text-base">
                                {{ isServiceTransaction ? $t('transaction.waitingForServiceProvider') : $t('transaction.waitingForSeller') }}
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                    {{ $t('transaction.publicTransaction') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div v-if="transaction.seller?.isMe" class="">
                        <span class="text-ex-black1 dark:text-dark-ex-black4 text-sm font-medium">
                            {{ $t('transaction.me') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Tab Content (for service transactions) -->
        <div v-if="activeTab === 'details'" class="space-y-4">
            <!-- Service Details -->
            <div class="service-details bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="document-text" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('chat.steps.serviceExecution.serviceDetails') }}
                    </span>
                </div>
                <div class="bg-ex-gray2 dark:bg-dark-ex-gray3 p-3 rounded-lg">
                    <p class="text-sm text-ex-black3 dark:text-dark-ex-black3 leading-relaxed">
                        {{ transaction.service_details || $t('chat.steps.serviceExecution.noDetails') }}
                    </p>
                </div>
            </div>

            <!-- Service Period -->
            <div v-if="transaction.service_start_date || transaction.service_deadline" class="bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="calendar" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('chat.steps.serviceExecution.servicePeriod') }}
                    </span>
                </div>
                <div class="space-y-3">
                    <div v-if="transaction.service_start_date" class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('chat.steps.serviceExecution.startDate') }}:
                        </span>
                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black4">
                            {{ new Date(transaction.service_start_date).toLocaleDateString() }}
                        </span>
                    </div>
                    <div v-if="transaction.service_deadline" class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('chat.steps.serviceExecution.deadline') }}:
                        </span>
                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black4">
                            {{ new Date(transaction.service_deadline).toLocaleDateString() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Service Status -->
            <!-- <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="timer" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('transaction.status.currentStatus') }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                        {{ $t('transaction.status.status') }}:
                    </span>
                    <span :class="getStatusClass(transaction.status)" class="font-medium">
                        {{ $t(`transaction.status.${transaction.status}`) }}
                    </span>
                </div>
            </div> -->
        </div>

        <!-- Delivery Tab Content -->
        <div v-if="activeTab === 'delivery'" class="delivery-tab-content space-y-4">
            <!-- Parcel Machine Details (if parcel machine is used) -->
            <div v-if="transaction.parcel_machine" class="delivery-address bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="truck-time" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('payment.parcelMachineLocation') }}
                    </span>
                </div>

                <!-- Parcel Machine Details -->
                <div class="space-y-4 p-2">
                    <!-- Shipping Company -->
                    <div v-if="transaction.shipping_company" class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center">
                            <img v-if="transaction.shipping_company.logo" :src="transaction.shipping_company.logo" :alt="transaction.shipping_company.name" class="w-8 h-8 object-contain">
                            <Icon v-else name="truck-time" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray5"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.shippingDelivery') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.shipping_company.name }}
                            </div>
                        </div>
                    </div>

                    <!-- Parcel Machine Name -->
                    <div class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="box-tick" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('payment.parcelMachine') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.parcel_machine.name }}
                            </div>
                        </div>
                    </div>

                    <!-- Parcel Machine Address -->
                    <div class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.deliveryAddress') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.parcel_machine.address }}
                            </div>
                        </div>
                        <button
                            @click.stop.prevent="copyParcelAddress"
                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors duration-200"
                            :title="$t('common.copy')"
                        >
                            <Icon name="copy" size="sm"/>
                        </button>
                    </div>

                    <!-- City (if available) -->
                    <div v-if="transaction.parcel_machine.city" class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.city') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.parcel_machine.city }}
                            </div>
                        </div>
                    </div>

                    <!-- Map Button -->
                    <div v-if="transaction.parcel_machine.x_coordinate && transaction.parcel_machine.y_coordinate" class="flex justify-center pt-2">
                        <button
                            @click.stop.prevent="openMapModal"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-ex-success dark:bg-dark-ex-success text-white hover:bg-opacity-90 transition-colors duration-200"
                        >
                            <Icon name="Location-3" size="sm"/>
                            <span>{{ $t('payment.showOnMap') }}</span>
                        </button>
                    </div>

                    <!-- Buyer Mobile Number (shown after confirmation) -->
                    <div v-if="hasPassedConfirmation && transaction.buyer?.phone" class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Call-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.buyer') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.buyer.country_code }}{{ transaction.buyer.phone }}
                            </div>
                        </div>
                        <button
                            @click.stop.prevent="copyBuyerPhone"
                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors duration-200"
                            :title="$t('common.copy')"
                        >
                            <Icon name="copy" size="sm"/>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Regular Delivery Address (if no parcel machine) -->
            <div v-else class="delivery-address bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="truck-time" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('transaction.deliveryAddress') }}
                    </span>
                </div>

                <!-- Address Fields -->
                <div class="space-y-4 p-2">
                    <!-- Recipient's Full Name -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="profile-circle" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.recipientFullName') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.recipient_name || transaction.buyer?.name || 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- Recipient's Mobile Number -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Call-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.recipientMobileNumber') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.recipient_phone || transaction.buyer?.phone || 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- Country -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.country') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.country || 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- State -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.state') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.state || 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- City -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.city') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.city || 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- Zip/Postal Code -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.zipPostalCode') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.zip_code || 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- Street Line -->
                    <div
                        class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg"/>
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('transaction.streetLine') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ transaction.delivery_details?.street_line || transaction.delivery.address || 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Time Left To Confirm Invitation - Hide for public transactions -->
            <div v-if="transaction.type !== 'public'" class="confirmation-deadline bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="timer" size="lg"/>
                        </div>
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                            {{ $t('transaction.timeLeftToConfirmInvitation') }}
                        </span>
                    </div>
                    <span :class="confirmationCountdownClassForDelivery" class="font-medium text-lg font-mono">
                        {{ confirmationCountdownForDelivery || 'N/A' }}
                    </span>
                </div>
            </div>

            <!-- Shipping/Post -->
            <div class="shipping-info bg-ex-gray1 dark:bg-dark-ex-gray2 p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="truck-time" size="lg"/>
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('transaction.shippingPost') }}
                    </span>
                </div>

                <!-- Content -->
                <div class="space-y-4 p-2">
                    <!-- Shipping Delivery -->
                    <div
                        class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.shippingDelivery') }}
                        </span>
                        <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                            {{
                                transaction.delivery_details?.shipping_company?.name || transaction.shipping_company?.name || 'N/A'
                            }}
                        </span>
                    </div>

                    <!-- Delivery Time To Post -->
                    <div
                        class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.deliveryTimeToPost') }}
                        </span>
                        <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                            {{
                                transaction.delivery_details?.shipping_time_hours ? transaction.delivery_details.shipping_time_hours + 'h' : 'N/A'
                            }}
                        </span>
                    </div>

                    <!-- Shipping Cost -->
                    <div
                        class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.shippingCostQuestion') }}
                        </span>
                        <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                            <span v-if="transaction.paymentBreakdown">
                                {{
                                    transaction.paymentBreakdown.shippingPaidBy === 'buyer' ? $t('transaction.buyer') : $t('transaction.seller')
                                }}
                            </span>
                            <span v-else>-</span>
                        </span>
                    </div>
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
        />

        <!-- User Review Modal -->
        <UserReviewModal
            v-if="showReviewModal && otherPartyForReview && reviewSubjects.length > 0"
            :show="showReviewModal"
            :transaction="transaction"
            :other-party="otherPartyForReview"
            :review-subjects="reviewSubjects"
            @close="showReviewModal = false"
            @submitted="handleReviewSubmitted"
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
        </ProfileLayoutWithTabs>
    </div>
</template>
