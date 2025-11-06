<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref, watch, computed, nextTick, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import SystemMessage from '@/Components/Chat/SystemMessage.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import AddressPopup from '@/Components/Chat/Popups/AddressPopup.vue';
import PaymentPopup from '@/Components/Chat/Popups/PaymentPopup.vue';
import DeliveryAddressPopup from '@/Components/Popups/Transaction/DeliveryAddressPopup.vue';
import BuyerPaymentPopup from '@/Components/Popups/Chat/BuyerPaymentPopup.vue';
import ShippingConfirmationPopup from '@/Components/Chat/Popups/ShippingConfirmationPopup.vue';
import ShippingReceiptPopup from '@/Components/Chat/Popups/ShippingReceiptPopup.vue';
import DeliveryConfirmationPopup from '@/Components/Chat/Popups/DeliveryConfirmationPopup.vue';
import WaitForShippingPopup from '@/Components/Chat/Popups/WaitForShippingPopup.vue';
import CloseTransactionPopup from '@/Components/Chat/Popups/CloseTransactionPopup.vue';
import ServiceExecutionPopup from '@/Components/Chat/Popups/ServiceExecutionPopup.vue';
import ServiceDeliveryConfirmationPopup from '@/Components/Chat/Popups/ServiceDeliveryConfirmationPopup.vue';
import FileUploadModal from '@/Components/Modals/FileUploadModal.vue';
import OpenDisputeModal from '@/Components/Modals/OpenDisputeModal.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { useI18n } from 'vue-i18n';
import ChatOptionsTooltip from "@/Components/Chat/ChatOptionsTooltip.vue";
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';
import { useChatPolling } from '@/composables/useChatPolling.js';
const { showError, showSuccess } = useToast();

const { t } = useI18n();

// Function to format message time based on user's system clock
const formatMessageTime = (timestamp, fallbackTime) => {
    if (!timestamp && !fallbackTime) return '--:--';
    
    try {
        let date;
        
        // Try to use the full timestamp first (ISO string from backend)
        if (timestamp && typeof timestamp === 'string') {
            date = new Date(timestamp);
        } else if (timestamp instanceof Date) {
            date = timestamp;
        } else if (fallbackTime && typeof fallbackTime === 'string') {
            // Fallback to formatted time string
            if (/^\d{1,2}:\d{2}$/.test(fallbackTime)) {
                const [hours, minutes] = fallbackTime.split(':');
                date = new Date();
                date.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            } else {
                date = new Date(fallbackTime);
            }
        } else {
            return '--:--';
        }
        
        // Check if date is valid
        if (isNaN(date.getTime())) {
            return '--:--';
        }
        
        const now = new Date();
        const isToday = date.toDateString() === now.toDateString();
        const isYesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000).toDateString() === date.toDateString();
        
        if (isToday) {
            // Format time based on user's locale and 24-hour format
            return date.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            });
        } else if (isYesterday) {
            return `Yesterday ${date.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            })}`;
        } else {
            return date.toLocaleDateString([], { 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit', 
                minute: '2-digit', 
                hour12: false 
            });
        }
    } catch (error) {
        console.error('Error formatting message time:', error, 'timestamp:', timestamp, 'fallback:', fallbackTime);
        return fallbackTime || '--:--';
    }
};

// Initialize chat polling
const {
    messages: polledMessages,
    transaction: polledTransaction,
    loading: pollingLoading,
    error: pollingError,
    isPolling,
    startPolling,
    stopPolling,
    fetchMessages,
    updateLastMessageId,
    reset
} = useChatPolling();

const props = defineProps({
    chat: {
        type: Object,
        default: () => ({
            
        })
    },
    messages: {
        type: Array,
        default: () => [
            
        ]
    },
    transaction: {
        type: Object,
        required: true
    }
});

// Use polled data if available, otherwise fall back to props
const currentMessages = computed(() => polledMessages.value.length > 0 ? polledMessages.value : props.messages);
const currentTransaction = computed(() => polledTransaction.value || props.transaction);

const isBuyer = computed(() => currentTransaction.value.type === 'buy');

// No explicit "Seen" text; double tick icon will reflect seen status only

// Determine if the target participant (the other party) is deleted or missing
const isTargetDeleted = computed(() => {
    const transaction = currentTransaction.value || {};
    const targetUser = isBuyer.value ? transaction.seller : transaction.buyer;
    // Consider user deleted if missing (null/undefined) or has deleted_at set
    return !targetUser || !!targetUser.deleted_at;
});

// Check if transaction is cancelled or expired
const isTransactionCancelled = computed(() => {
    const status = currentTransaction.value.status;
    const inactiveStatuses = [
        'canceled',
        'cancelled',
        'cancelled_by_seller',
        'cancelled_by_buyer',
        'cancelled_by_client',
        'cancelled_by_provider',
        'cancelled_by_admin',
        'cancelled_by_system',
        'expired'
    ];
    return inactiveStatuses.includes(status);
});

// Check if messaging should be disabled (either target deleted, transaction cancelled, or expired)
const isMessagingDisabled = computed(() => {
    return isTargetDeleted.value || isTransactionCancelled.value;
});

const newMessage = ref('');
const messagesContainer = ref(null);

const modalState = ref({
    confirmation: false,
    address: false,
    payment: false,
    buyerPayment: false,
    shipping: false,
    waitForShipping: false,
    shippingReceipt: false,
    deliveryConfirmation: false,
    closeTransaction: false,
    serviceExecution: false,
    serviceDeliveryConfirmation: false,
    fileUpload: false,
    imagePreview: false,
    openDispute: false,
    deliveryAddress: false
});

const selectedDeliveryAddress = ref(null);
const countries = ref([]);

// Image preview state
const imagePreviewData = ref({
    src: '',
    alt: '',
    fileName: '',
    filePath: ''
});

const addresses = [
    {
        id: 1,
        type: 'Office',
        name: 'Arash Shahnazi',
        phone: '+372 5811 1950',
        address: 'Usa, Arizona, Phoenix, 410 W Ce...'
    },
    {
        id: 2,
        type: 'Home',
        name: 'Arash Shahnazi',
        phone: '+372 5811 1950',
        address: 'Usa, Arizona, Phoenix, 410 W Ce...'
    }
];

// Scroll to bottom of messages container
const scrollToBottom = () => {
    nextTick(() => {
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
        }
    });
};

// Note: onMounted is defined above with countries fetching

// Stop polling when component unmounts
onUnmounted(() => {
    stopPolling();
});

// Watch for new messages and scroll to bottom
watch(() => currentMessages.value.length, () => {
    scrollToBottom();
}, { flush: 'post' });

// Watch for transaction status changes and redirect to dispute if needed
watch(() => currentTransaction.value.status, (newStatus) => {
    if (newStatus === 'dispute') {
        router.visit(route('dispute.show', currentTransaction.value.id));
    }
}, { immediate: false });

const sendMessage = () => {
    if (isMessagingDisabled.value) {
        if (isTransactionCancelled.value) {
            const status = currentTransaction.value.status;
            if (status === 'expired') {
                showError(t('chat.errors.transactionExpired') || 'Transaction has expired. Messaging disabled');
            } else {
                showError(t('chat.errors.transactionCancelled') || 'Transaction is cancelled. Messaging disabled');
            }
        } else if (isTargetDeleted.value) {
            showError(t('chat.errors.userDeleted') || 'User is deleted. Messaging disabled');
        }
        return;
    }
    if (!newMessage.value.trim()) return;
    
    // Store the message content and clear input immediately
    const messageContent = newMessage.value.trim();
    newMessage.value = '';
    
    console.log('Sending message:', messageContent);
    
    // Send message via API
    fetch(route('chat.send', props.chat.transaction_id), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: messageContent
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to send message');
        }
        return response.json();
    })
    .then(data => {
        if (data.message) {
            console.log('Message sent successfully:', data.message);
            // Update the last message ID to prevent polling from adding it again
            updateLastMessageId(data.message.id);
            // Scroll to bottom after sending message
            scrollToBottom();
        }
    })
    .catch(error => {
        console.error('Error sending message:', error);
        // Restore the message if sending failed
        newMessage.value = messageContent;
        showError(t('chat.errors.sendFailed'));
    });
};

const getStepClass = (step) => {
    if (step.active) {
        return 'text-ex-warning dark:text-dark-ex-warning';
    } else if (step.completed) {
        return 'text-ex-success dark:text-dark-ex-success';
    } else {
        return 'text-ex-gray4 dark:text-dark-ex-gray5';
    }
};

const steps = computed(() => {
    const status = currentTransaction.value.status;
    const isService = currentTransaction.value.transaction_type === 'service';
    
    if (isService) {
        // Service transaction steps
        // Status values: accepted -> in_progress -> completed -> successful
        return [
            {
                key: 'confirmation',
                title: t('chat.steps.confirmation'),
                active: status === 'waiting_confirmation',
                completed: !['pending_join', 'waiting_confirmation'].includes(status)
            },
            {
                key: 'payment',
                title: t('chat.steps.clientPayment'),
                active: status === 'waiting_payment',
                completed: !['pending_join', 'waiting_confirmation', 'waiting_payment'].includes(status)
            },
            {
                key: 'serviceExecution',
                title: t('chat.steps.serviceExecution.title'),
                active: status === 'accepted',
                completed: ['service_completed', 'successful'].includes(status)
            },
            {
                key: 'serviceDeliveryConfirmation',
                title: t('chat.steps.serviceDeliveryConfirmation.title'),
                active: status === 'service_completed',
                completed: status === 'successful'
            },
            {
                key: 'completed',
                title: t('chat.steps.completed'),
                active: false,
                completed: status === 'successful',
            }
        ];
    } else {
        // Product transaction steps (original)
        return [
            {
                key: 'confirmation',
                title: t('chat.steps.confirmation'),
                active: status === 'waiting_confirmation',
                completed: !['pending_join', 'waiting_confirmation'].includes(status)
            },
            {
                key: 'payment',
                title: t('chat.steps.buyerPayment'),
                active: status === 'waiting_payment',
                completed: !['pending_join', 'waiting_confirmation', 'waiting_payment'].includes(status)
            },
            {
                key: 'shipping',
                title: t('chat.steps.sellerSend'),
                active: status === 'waiting_shipping',
                completed: ['shipped', 'delivered', 'successful'].includes(status)
            },
            {
                key: 'delivery',
                title: t('chat.steps.buyerReceive'),
                active: status === 'shipped',
                completed: ['delivered', 'successful'].includes(status)
            },
            {
                key: 'completed',
                title: t('chat.steps.completed'),
                active: false,
                completed: status === 'delivered' || status === 'successful',
            }
        ];
    }
});

const isStepDisabled = (step) => {
    // If transaction is cancelled or expired, all buttons should be disabled
    if (isTransactionCancelled.value) {
        return true;
    }

    const isService = currentTransaction.value.transaction_type === 'service';

    switch (step.key) {
        case 'confirmation':
            // Disable if user is creator OR if transaction has moved past confirmation stage
            return isCreator.value || !step.active;
        case 'payment':
            const isPaymentCompletedOrActive = step.completed || step.active;
            if (!isPaymentCompletedOrActive) {
                return true; // Future steps are disabled
            }
            // If step is completed, disable for everyone (can't take action on completed step)
            if (step.completed) {
                return true;
            }
            // If step is active, only buyer/client can interact
            return !isBuyer.value;
        case 'shipping':
            // This is for product transactions only
            if (isService) return true;
            const isShippingCompletedOrActive = step.completed || step.active;
            if (!isShippingCompletedOrActive) {
                return true; // Future steps are disabled
            }
            // If step is completed, disable for everyone (can't take action on completed step)
            if (step.completed) {
                return true;
            }
            // If step is active, only seller can interact
            return isBuyer.value;
        case 'serviceExecution':
            // This is for service transactions only
            if (!isService) return true;
            const isServiceExecutionCompletedOrActive = step.completed || step.active;
            if (!isServiceExecutionCompletedOrActive) {
                return true; // Future steps are disabled
            }
            // If step is completed, disable for everyone (can't take action on completed step)
            if (step.completed) {
                return true;
            }
            // If step is active, only service provider (seller) can interact
            // For service transactions, service provider is the seller (not buyer)
            return isBuyer.value; // Disable for buyer (client), enable for seller (service provider)
        case 'delivery':
            // This is for product transactions only
            if (isService) return true;
            const isDeliveryCompletedOrActive = step.completed || step.active;
            if (!isDeliveryCompletedOrActive) {
                return true; // Future steps are disabled
            }
            // If step is completed, disable for everyone (can't take action on completed step)
            if (step.completed) {
                return true;
            }
            // If step is active, only buyer can interact
            return !isBuyer.value;
        case 'serviceDeliveryConfirmation':
            // This is for service transactions only
            if (!isService) return true;
            const isServiceDeliveryCompletedOrActive = step.completed || step.active;
            if (!isServiceDeliveryCompletedOrActive) {
                return true; // Future steps are disabled
            }
            // If step is completed, disable for everyone (can't take action on completed step)
            if (step.completed) {
                return true;
            }
            // If step is active, only client can interact
            return !isBuyer.value;
        case 'completed':
            return true; // Always disabled
        default:
            return false;
    }
};

// Check if current user is the creator of the transaction
const isCreator = computed(() => currentTransaction.value.createdBy && currentTransaction.value.createdBy === currentTransaction.value.currentUserId);

// Check if user can open dispute
const canOpenDispute = computed(() => {
    // Can open dispute after both parties confirm (waiting_payment) until before buyer confirms receipt
    // Valid statuses: waiting_payment, payment_confirmed, waiting_shipping, shipped, delivered (but not successful/completed)
    const validStatuses = ['waiting_payment', 'payment_confirmed', 'waiting_shipping', 'shipped', 'delivered'];
    const currentStatus = currentTransaction.value.status;
    const isPartOfTransaction = currentTransaction.value.buyer_id === currentTransaction.value.currentUserId || 
                               currentTransaction.value.seller_id === currentTransaction.value.currentUserId;
    const noExistingDispute = currentStatus !== 'dispute';
    
    return validStatuses.includes(currentStatus) && isPartOfTransaction && noExistingDispute;
});

// Check if user can close transaction (only creator can close when status is below ACCEPTED)
const canCloseTransaction = computed(() => {
    // Only the creator can close the transaction
    const isCreator = currentTransaction.value.createdBy && currentTransaction.value.createdBy === currentTransaction.value.currentUserId;
    
    // Can only close when status is below ACCEPTED (pending_join or waiting_confirmation)
    const closableStatuses = ['pending_join', 'waiting_confirmation'];
    const isClosableStatus = closableStatuses.includes(currentTransaction.value.status);
    
    return isCreator && isClosableStatus;
});

// Check if current user has already confirmed the transaction
const isUserConfirmed = computed(() => {
    const currentUserId = currentTransaction.value.currentUserId;
    const confirmed = Array.isArray(currentTransaction.value.confirmedUsers) ? currentTransaction.value.confirmedUsers : [];
    return confirmed.includes(currentUserId);
});

// Check if this is a service transaction
const isServiceTransaction = computed(() => {
    return currentTransaction.value.transaction_type === 'service' || currentTransaction.value.product?.type === 'service';
});

// Check if buyer address is required for product transactions
const isBuyerAddressRequired = computed(() => {
    // Only check for product transactions (not services)
    if (isServiceTransaction.value) {
        return false;
    }

    // Check if shipping company requires address (same logic as ConfirmationStep)
    const shippingCompany = currentTransaction.value.shipping_company || 
                           currentTransaction.value.delivery_details?.shipping_company;
    const hasParcelMachine = !!(currentTransaction.value.parcel_machine || 
                                currentTransaction.value.delivery_details?.parcel_machine);
    
    // Address is required if shipping company requires it AND no parcel machine is selected
    // Handle both boolean true and numeric 1 from database
    // Use optional chaining to safely check requires_address
    return !!shippingCompany?.requires_address && !hasParcelMachine;
});

// Check if current user is the buyer
const isCurrentUserBuyer = computed(() => {
    const currentUserId = currentTransaction.value.currentUserId;
    return currentTransaction.value.buyer_id === currentUserId;
});

// Fetch countries on mount
onMounted(async () => {
    scrollToBottom();
    
    // Check if transaction is in dispute and redirect
    if (currentTransaction.value.status === 'dispute') {
        router.visit(route('dispute.show', currentTransaction.value.id));
        return;
    }
    
    // Start polling for new messages
    if (props.chat.transaction_id) {
        startPolling(props.chat.transaction_id);
    }
    
    // Fetch countries
    try {
        const response = await axios.get('/api/shipping/countries/active');
        if (response.data && response.data.countries && Array.isArray(response.data.countries)) {
            countries.value = response.data.countries;
        }
    } catch (error) {
        console.error('Error fetching countries:', error);
    }
});

// Only allow the party who has not confirmed yet and is not the creator to open the confirmation popup
const canShowConfirmationPopup = computed(() => {
    return !isUserConfirmed.value && !isCreator.value && currentTransaction.value.status === 'waiting_confirmation';
});

const handleStepClick = (step) => {
    if (isStepDisabled(step) && !step.active) return;
    if (step.key === 'confirmation' && !canShowConfirmationPopup.value) return;
    
    const isService = currentTransaction.value.transaction_type === 'service';
    
    switch (step.key) {
        case 'confirmation':
            // For product transactions, check if buyer needs to provide address BEFORE showing confirmation popup
            // Only show address popup if address is actually required
            if (!isServiceTransaction.value && isCurrentUserBuyer.value && isBuyerAddressRequired.value) {
                // Check if address already exists
                const hasAddress = !!(currentTransaction.value.delivery_details?.street_line || currentTransaction.value.delivery_address);
                
                if (!hasAddress) {
                    // Show delivery address popup if address is required and not provided
                    modalState.value.deliveryAddress = true;
                    return;
                }
            }
            // Proceed with confirmation popup (either address not required, or address already exists)
            modalState.value.confirmation = true;
            break;
        case 'payment':
            if (isBuyer.value && step.active) {
                modalState.value.buyerPayment = true; // Show buyer/client payment popup
            } else {
                modalState.value.payment = true; // Show details/status
            }
            break;
        case 'shipping':
            // This is for product transactions only
            if (!isService) {
                if (!isBuyer.value && step.active) {
                    modalState.value.shipping = true; // Seller opens shipping form
                } else {
                    modalState.value.waitForShipping = true; // Buyer sees wait message
                }
            }
            break;
        case 'serviceExecution':
            // This is for service transactions only
            if (isService) {
                if (!isBuyer.value && step.active) {
                    // Service provider marks service as completed
                    modalState.value.serviceExecution = true;
                } else {
                    // Client waits for service completion
                    modalState.value.waitForShipping = true;
                }
            }
            break;
        case 'delivery':
            // This is for product transactions only
            if (!isService && isBuyer.value && step.active) {
                modalState.value.deliveryConfirmation = true;
            }
            break;
        case 'serviceDeliveryConfirmation':
            // This is for service transactions only
            if (isService && isBuyer.value && step.active) {
                modalState.value.serviceDeliveryConfirmation = true;
            }
            break;
        // No default action
    }
};

const handleDeliveryAddressSelect = async (data) => {
    selectedDeliveryAddress.value = data.address;
    modalState.value.deliveryAddress = false;

    // Automatically confirm after selecting address for product transactions
    if (!isServiceTransaction.value && isCurrentUserBuyer.value) {
        await handleConfirmTransaction();
    } else {
        // For other cases, show the confirmation modal
        modalState.value.confirmation = true;
    }
};

const handleConfirmTransaction = async () => {
    try {
        let requestData = {};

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

        const response = await axios.post(route('transaction.confirm', currentTransaction.value.reference_code), requestData);
        if (response.data.success) {
            showSuccess(t('toast.transactionConfirmed'));
            modalState.value.confirmation = false;
            modalState.value.deliveryAddress = false;
            selectedDeliveryAddress.value = null;
            // Refresh only the transaction data without full page reload
            router.reload({ only: ['transaction'] });
        } else {
            showError(response.data.message || t('toast.genericError'));
            modalState.value.confirmation = false;
            modalState.value.deliveryAddress = false;
        }
    } catch (error) {
        // Handle Inertia response with session errors
        if (error.response?.data?.errors?.general) {
            const errorMessage = error.response.data.errors.general[0];
            showError(errorMessage);
        } else if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else {
            showError(t('toast.genericError'));
        }
        modalState.value.confirmation = false;
        modalState.value.deliveryAddress = false;
    }
};

const handleConfirmation = async (confirm) => {
    if (isUserConfirmed.value) return;
    if (confirm) {
        // For product transactions, check if buyer needs to provide address BEFORE confirming
        // Only check if address is actually required (not just any product transaction)
        if (!isServiceTransaction.value && isCurrentUserBuyer.value && isBuyerAddressRequired.value) {
            // Check if address already exists
            const hasAddress = !!(currentTransaction.value.delivery_details?.street_line || currentTransaction.value.delivery_address);
            
            if (!hasAddress) {
                // Show delivery address popup if address is required and not provided
                modalState.value.confirmation = false;
                // Use nextTick to ensure modal closes before opening address popup
                await nextTick();
                modalState.value.deliveryAddress = true;
                return;
            }
        }
        
        // Proceed with confirmation (either address not required, or address already exists)
        await handleConfirmTransaction();
    } else {
        try {
            const response = await axios.post(route('transaction.refuse', currentTransaction.value.reference_code));
            if (response.data.success) {
                showSuccess(t('toast.transactionCancelled'));
                modalState.value.confirmation = false;
                router.reload({ only: ['transaction'] });
            } else {
                showError(response.data.message || t('toast.genericError'));
                modalState.value.confirmation = false;
            }
        } catch (error) {
            // Handle Inertia response with session errors
            if (error.response?.data?.errors?.general) {
                const errorMessage = error.response.data.errors.general[0];
                showError(errorMessage);
            } else if (error.response?.data?.message) {
                showError(error.response.data.message);
            } else {
                showError(t('toast.genericError'));
            }
            modalState.value.confirmation = false;
        }
    }
};

const handleShippingSubmitted = () => {
    // The ShippingConfirmationPopup handles the API call internally
    // Just reload the transaction data to get the updated status
    router.reload({ only: ['transaction'] });
};

const handleDeliveryConfirm = (imageFile) => {
    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    if (imageFile) {
        formData.append('delivery_image', imageFile);
    }
    
    router.post(route('transaction.confirm-delivery', currentTransaction.value.reference_code), formData, {
        onSuccess: () => {
            modalState.value.deliveryConfirmation = false;
            router.reload({ only: ['transaction'] });
        },
        onError: (errors) => {
            console.error('Failed to confirm delivery', errors);
        }
    });
};

const handleBuyerPaymentPay = () => {
    modalState.value.buyerPayment = false;
            router.get(route('transaction.payment', currentTransaction.value.reference_code));
};

const handleBuyerPaymentRefuse = async () => {
    try {
        const response = await axios.post(route('transaction.refuse', currentTransaction.value.reference_code));
        if (response.data.success) {
            showSuccess(t('toast.transactionCancelled'));
            modalState.value.buyerPayment = false;
            router.reload({ only: ['transaction'] });
        } else {
            showError(response.data.message || t('toast.genericError'));
            modalState.value.buyerPayment = false;
        }
    } catch (error) {
        showError(error.response?.data?.message || t('toast.genericError'));
        modalState.value.buyerPayment = false;
    }
};

let isTooltipToggled = ref(false);

// ChatOptionsTooltip event handlers
const reportProblem = (chatId) => {
    // Create a support ticket for this transaction
    router.visit(route('support.create'), {
        data: {
            transaction_id: currentTransaction.value.id,
            chat_id: chatId
        }
    });
};

const editTransaction = () => {
    // Navigate to transaction edit page
    router.visit(route('transaction.edit', currentTransaction.value.reference_code));
};

// Navigation functions for product info section
const navigateToTransactionDetails = () => {
    // Navigate to transaction details page
    router.visit(route('transaction.show', currentTransaction.value.reference_code));
};

const navigateToTransactionEdit = () => {
    // Navigate to transaction edit page
    router.visit(route('transaction.edit', currentTransaction.value.reference_code));
};

const closeTransaction = () => {
    // Show confirmation popup
    modalState.value.closeTransaction = true;
    isTooltipToggled.value = false;
};

const openDispute = () => {
    // Show dispute modal
    modalState.value.openDispute = true;
    isTooltipToggled.value = false;
};

// Handle opening dispute
const handleOpenDispute = async (reason) => {
    try {
        const response = await axios.post(route('dispute.open', currentTransaction.value.reference_code), {
            reason: reason
        });

        if (response.data.success) {
            showSuccess('Dispute opened successfully');
            modalState.value.openDispute = false;
            
            // Redirect to dispute chat
            router.visit(response.data.chat_url);
        } else {
            showError(response.data.message || 'Failed to open dispute');
        }
    } catch (error) {
        showError(error.response?.data?.message || 'Failed to open dispute');
    }
};

const handleCloseTransactionConfirm = async () => {
    try {
        const response = await fetch(route('transaction.close', currentTransaction.value.reference_code), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const data = await response.json();

        if (data.success) {
            // Close the popup
            modalState.value.closeTransaction = false;
            
            // Refresh the page to show updated transaction status
            router.reload();
        } else {
            // Show error message
            alert(data.message || 'Failed to close transaction');
        }
    } catch (error) {
        console.error('Error closing transaction:', error);
        alert('An error occurred while closing the transaction');
    }
};

const handleServiceExecutionConfirm = async () => {
    try {
        const response = await axios.post(`/api/transactions/${currentTransaction.value.id}/mark-service-completed`);
        
        if (response.data.success) {
            showSuccess(t('chat.steps.serviceExecution.markedCompleted'));
            modalState.value.serviceExecution = false;
            router.reload({ only: ['transaction'] });
        } else {
            showError(response.data.message || t('toast.genericError'));
            modalState.value.serviceExecution = false;
        }
    } catch (error) {
        if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else {
            showError(t('toast.genericError'));
        }
        modalState.value.serviceExecution = false;
    }
};

const handleServiceDeliveryConfirm = async () => {
    try {
        const response = await axios.post(`/api/transactions/${currentTransaction.value.id}/confirm-service-delivery`);
        
        if (response.data.success) {
            showSuccess(t('chat.steps.serviceDeliveryConfirmation.deliveryConfirmed'));
            modalState.value.serviceDeliveryConfirmation = false;
            router.reload({ only: ['transaction'] });
        } else {
            showError(response.data.message || t('toast.genericError'));
            modalState.value.serviceDeliveryConfirmation = false;
        }
    } catch (error) {
        if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else {
            showError(t('toast.genericError'));
        }
        modalState.value.serviceDeliveryConfirmation = false;
    }
};

// Add debug watcher to see modal state changes
watch(modalState, (newState) => {
    console.log('Modal state changed:', newState);
}, { deep: true });

// Get confirmation deadline for the user who hasn't confirmed yet
const confirmationDeadline = computed(() => {
    return currentTransaction.value.confirmation_deadline || '--:--';
});

// File upload state
const uploadState = ref({
    isUploading: false,
    progress: 0,
    currentFile: '',
    totalFiles: 0,
    uploadedFiles: 0
});

// Handle file upload and send
const handleFileSend = async (files) => {
    if (!files || files.length === 0) return;
    
    // Check if messaging is disabled
    if (isMessagingDisabled.value) {
        if (isTransactionCancelled.value) {
            const status = currentTransaction.value.status;
            if (status === 'expired') {
                showError(t('chat.errors.transactionExpired') || 'Transaction has expired. File upload disabled');
            } else {
                showError(t('chat.errors.transactionCancelled') || 'Transaction is cancelled. File upload disabled');
            }
        } else if (isTargetDeleted.value) {
            showError(t('chat.errors.userDeleted') || 'User is deleted. File upload disabled');
        }
        return;
    }
    
    try {
        // Set upload state
        uploadState.value = {
            isUploading: true,
            progress: 0,
            currentFile: '',
            totalFiles: files.length,
            uploadedFiles: 0
        };
        
        const formData = new FormData();
        
        // Add files to form data
        files.forEach((file, index) => {
            formData.append('files[]', file);
        });
        
        // Add CSRF token
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        // Create XMLHttpRequest to track progress
        const xhr = new XMLHttpRequest();
        
        // Track upload progress
        xhr.upload.addEventListener('progress', (event) => {
            if (event.lengthComputable) {
                uploadState.value.progress = Math.round((event.loaded / event.total) * 100);
            }
        });
        
        // Track load progress (simulate file-by-file progress)
        xhr.addEventListener('load', () => {
            uploadState.value.uploadedFiles = files.length;
            uploadState.value.progress = 100;
        });
        
        // Send files via XMLHttpRequest
        xhr.open('POST', route('chat.send.files', props.chat.transaction_id));
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    
                    if (data.success) {
                        showSuccess(t('chat.fileUpload.filesSentSuccessfully', { count: files.length }));
                        modalState.value.fileUpload = false;
                        
                        // Update last message ID to prevent polling from adding it again
                        if (data.message) {
                            updateLastMessageId(data.message.id);
                        }
                        
                        // Scroll to bottom after sending files
                        scrollToBottom();
                    } else {
                        showError(data.message || t('toast.genericError'));
                    }
                } catch (parseError) {
                    showError(t('chat.errors.sendFailed'));
                }
            } else {
                showError(t('chat.errors.sendFailed'));
            }
            
            // Reset upload state
            uploadState.value = {
                isUploading: false,
                progress: 0,
                currentFile: '',
                totalFiles: 0,
                uploadedFiles: 0
            };
        };
        
        xhr.onerror = function() {
            showError(t('chat.errors.sendFailed'));
            uploadState.value = {
                isUploading: false,
                progress: 0,
                currentFile: '',
                totalFiles: 0,
                uploadedFiles: 0
            };
        };
        
        xhr.send(formData);
        
    } catch (error) {
        console.error('Error sending files:', error);
        showError(t('chat.errors.sendFailed'));
        
        // Reset upload state
        uploadState.value = {
            isUploading: false,
            progress: 0,
            currentFile: '',
            totalFiles: 0,
            uploadedFiles: 0
        };
    }
};

// Helper functions for file handling
const getMessageFiles = (message) => {
    if (message.type !== 'files') return [];
    
    // First try the files property (already parsed)
    if (message.files && Array.isArray(message.files)) {
        return message.files;
    }
    
    // Fallback to parsing metadata
    if (message.metadata) {
        try {
            return typeof message.metadata === 'string' ? JSON.parse(message.metadata) : message.metadata;
        } catch (e) {
            console.error('Error parsing message metadata:', e);
            return [];
        }
    }
    
    return [];
};

const getFileIcon = (mimeType) => {
    if (mimeType.startsWith('image/')) {
        return 'Image';
    } else if (mimeType === 'application/pdf') {
        return 'pdf';
    }
    return 'document';
};

const isImage = (mimeType) => {
    return mimeType.startsWith('image/');
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const previewChatFile = (file) => {
    if (isImage(file.mime_type)) {
        // Use the image-specific route for better performance
        const fileUrl = route('chat.files.image', encodeURIComponent(file.path));
        imagePreviewData.value = {
            src: fileUrl,
            alt: file.name,
            fileName: file.name,
            filePath: file.path
        };
        modalState.value.imagePreview = true;
        
        // Add keyboard event listener
        document.addEventListener('keydown', handleImagePreviewKeydown);
    }
};

const closeImagePreview = () => {
    modalState.value.imagePreview = false;
    imagePreviewData.value = {
        src: '',
        alt: '',
        fileName: '',
        filePath: ''
    };
    
    // Remove keyboard event listener
    document.removeEventListener('keydown', handleImagePreviewKeydown);
};

const handleImagePreviewKeydown = (event) => {
    if (event.key === 'Escape') {
        closeImagePreview();
    }
};

const downloadChatFile = (file) => {
    const fileUrl = route('chat.files.get', encodeURIComponent(file.path)) + '?download=1';
    const link = document.createElement('a');
    link.href = fileUrl;
    link.download = file.name;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

const getSystemMessageTitle = (message) => {
    // If message has a title property, use it (for regular system messages)
    if (message.title) {
        return message.title;
    }
    
    // For dispute system messages, check metadata
    if (message.metadata) {
        try {
            const metadata = typeof message.metadata === 'string' ? JSON.parse(message.metadata) : message.metadata;
            if (metadata.title) {
                return metadata.title;
            }
        } catch (e) {
            console.error('Error parsing message metadata:', e);
        }
    }
    
    // Fallback: try to determine title from message content
    if (message.content) {
        if (message.content.includes('Dispute opened:')) {
            return 'Dispute Opened';
        } else if (message.content.includes('Dispute cancelled by')) {
            return 'Dispute Cancelled';
        } else if (message.content.includes('Admin') && message.content.includes('joined the dispute')) {
            return 'Admin Joined';
        }
    }
    
    return 'System Message';
};

// Tour steps for Chat Conversation page
const chatConversationTourSteps = [
    {
        key: 'chatHeader',
        selector: '.chat-header',
        position: 'bottom'
    },
    {
        key: 'productInfo',
        selector: '.product-info',
        position: 'bottom'
    },
    {
        key: 'chatMessages',
        selector: '.chat-messages',
        position: 'top'
    },
    {
        key: 'progressSteps',
        selector: '.progress-steps',
        position: 'top'
    },
    {
        key: 'messageInput',
        selector: '.message-input',
        position: 'top'
    }
];
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="relative">
            <!-- Wrapper for entire content -->
            <div class="flex flex-col h-screen bg-ex-black dark:bg-dark-ex-white">
                <!-- Header -->
                <div class="chat-header dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-12 px-6 pb-4 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
                    <div class="flex items-center">
                        <Link :href="route('chat.index')" class="mr-4">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="arrow-left" size="xl" />
                            </div>
                        </Link>
                        <div class="flex items-center">
                            <img :src="chat.avatar" class="w-10 h-10 rounded-full mr-3" :alt="chat.name" />
                            <div>
                                <h2 class="text-ex-black1 dark:text-dark-ex-black3 font-bold">{{ chat.name }}</h2>
                                <div class="flex items-center gap-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                    <span>{{ $t('chat.' + chat.role.toLowerCase()) }}</span>
                                    <span>|</span>
                                    <span>{{ chat.phone }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-ex-black1 dark:text-dark-ex-black1">
                        <Icon name="more-square" size="xl" @click.prevent="isTooltipToggled = !isTooltipToggled" />
                    </div>

                    <ChatOptionsTooltip
                        :show="isTooltipToggled"
                        :canOpenDispute="canOpenDispute"
                        :canCloseTransaction="canCloseTransaction"
                        @report="reportProblem(chat.id)"
                        @editTransaction="editTransaction"
                        @closeTransaction="closeTransaction"
                        @openDispute="openDispute"/>
                </div>

                <!-- Product Info -->
                <div class="product-info bg-ex-black dark:bg-dark-ex-white px-6 py-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 cursor-pointer" @click="navigateToTransactionDetails">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="package-box-01" size="xl" />
                            </div>
                            <div>
                                <div class="text-ex-black1 dark:text-dark-ex-black3 font-semibold hover:text-ex-success dark:hover:text-dark-ex-success transition-colors">{{ chat.product }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 font-semibold">{{ $t('currency.euro') }}{{ chat.price }}</div>
                            <div class="text-ex-success mt-1 cursor-pointer hover:text-ex-warning transition-colors" @click="navigateToTransactionEdit">
                                <Icon name="Edit-Square-3" size="xl" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Messages Area -->
                <div ref="messagesContainer" class="chat-messages flex-1 overflow-y-auto px-6 py-4 bg-ex-gray1 dark:bg-dark-ex-gray1">
                    <template v-for="message in currentMessages" :key="message.id">
                        <!-- System Message -->
                        <SystemMessage
                            v-if="message.type === 'system'"
                            :title="getSystemMessageTitle(message)"
                            :message="message.content || message.message"
                            :metadata="message.metadata"
                            :user-locale="$page.props.auth.user.locale || 'en'"
                        />

                        <!-- Regular Message -->
                        <div v-else class="mb-8">
                            <div :class="[
                                'flex flex-col',
                                message.is_mine ? 'items-end' : 'items-start'
                            ]">
                                <!-- User Avatar and Name -->
                                <div class="flex items-center gap-2 mb-2">
                                    <template v-if="!message.is_mine">
                                        <img
                                            v-if="message.is_admin_message"
                                            src="/images/logo.svg"
                                            class="w-8 h-8 rounded-full bg-white p-1"
                                            alt="Safepocket Agent"
                                        />
                                        <img
                                            v-else
                                            :src="chat.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="chat.name"
                                        />
                                        <span class="text-sm font-medium" :class="[
                                            message.is_admin_message 
                                                ? 'text-ex-warning dark:text-dark-ex-warning' 
                                                : 'text-ex-black1 dark:text-dark-ex-black3'
                                        ]">
                                            {{ message.is_admin_message ? 'Safepocket Agent' : chat.name }}
                                        </span>
                                        <Icon v-if="message.is_admin_message" name="Shield-Done" size="sm" class="text-ex-warning dark:text-dark-ex-warning"/>
                                    </template>
                                    <template v-else>
                                        <span class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black3">
                                            {{ $page.props.auth.user.name }}
                                        </span>
                                        <img
                                            :src="$page.props.auth.user.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="$page.props.auth.user.name"
                                        />
                                    </template>
                                </div>

                                <!-- Message Bubble -->
                                <div :class="[
                                    'max-w-[70%] rounded-2xl p-4',
                                    message.is_mine
                                        ? 'bg-ex-success'
                                        : (message.is_admin_message ? 'bg-ex-warning dark:bg-ex-warning' : 'bg-ex-black1 dark:bg-dark-ex-white')
                                ]">
                                    <!-- Text Message -->
                                    <div v-if="message.type === 'message'" class="flex flex-row items-center gap-2">
                                        <div :class="[
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                        ]">
                                            {{ message.content }}
                                        </div>
                                        <div :class="[
                                            'text-xs text-right mt-1',
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-white dark:text-dark-ex-black3')
                                        ]">
                                            {{ formatMessageTime(message.created_at, message.time) }}
                                            <Icon v-if="message.is_mine && (message.seen || message.is_read)" name="tick-double" size="sm" class="ml-1" />
                                        </div>
                                    </div>

                                    <!-- Files Message -->
                                    <div v-else-if="message.type === 'files'" class="space-y-3">
                                        <div :class="[
                                            'text-sm',
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                        ]">
                                            {{ message.content }}
                                        </div>
                                        
                                        <!-- File List -->
                                        <div v-if="getMessageFiles(message).length > 0" class="space-y-2">
                                            <div
                                                v-for="(file, index) in getMessageFiles(message)"
                                                :key="index"
                                                class="flex items-center gap-3 p-2 bg-black bg-opacity-10 rounded-lg"
                                                :class="{ 'cursor-pointer hover:bg-black hover:bg-opacity-20 transition-colors': isImage(file.mime_type) }"
                                                @click="isImage(file.mime_type) ? previewChatFile(file) : null"
                                            >
                                                <!-- File Icon/Thumbnail -->
                                                <div class="flex-shrink-0">
                                                    <div v-if="isImage(file.mime_type)" class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden">
                                                        <img 
                                                            :src="route('chat.files.image', encodeURIComponent(file.path))" 
                                                            :alt="file.name"
                                                            class="w-full h-full object-cover"
                                                        />
                                                    </div>
                                                    <div v-else :class="[
                                                        'text-lg',
                                                        message.is_mine 
                                                            ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                            : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                                    ]">
                                                        <Icon :name="getFileIcon(file.mime_type)" size="lg" />
                                                    </div>
                                                </div>
                                                
                                                <!-- File Info -->
                                                <div class="flex-1 min-w-0">
                                                    <p :class="[
                                                        'font-medium text-xs truncate',
                                                        message.is_mine 
                                                            ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                            : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                                    ]">
                                                        {{ file.name }}
                                                    </p>
                                                    <p :class="[
                                                        'text-xs',
                                                        message.is_mine 
                                                            ? 'text-ex-black3 dark:text-dark-ex-black3 opacity-80' 
                                                            : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3 opacity-80' : 'text-ex-gray1 dark:text-dark-ex-black3 opacity-80')
                                                    ]">
                                                        {{ formatFileSize(file.size) }}
                                                    </p>
                                                </div>
                                                
                                                <!-- Action Buttons -->
                                                <div class="flex items-center gap-1">
                                                    <!-- Preview Button for Images -->
                                                    <button
                                                        v-if="isImage(file.mime_type)"
                                                        @click="previewChatFile(file)"
                                                        :class="[
                                                            'p-1 rounded transition-colors',
                                                            message.is_mine 
                                                                ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' 
                                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' : 'text-ex-gray1 dark:text-dark-ex-black3 hover:bg-white hover:bg-opacity-20')
                                                        ]"
                                                    >
                                                        <Icon name="eye" size="sm" />
                                                    </button>
                                                    
                                                    <!-- Download Button -->
                                                    <button
                                                        @click="downloadChatFile(file)"
                                                        :class="[
                                                            'p-1 rounded transition-colors',
                                                            message.is_mine 
                                                                ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' 
                                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' : 'text-ex-gray1 dark:text-dark-ex-black3 hover:bg-white hover:bg-opacity-20')
                                                        ]"
                                                    >
                                                        <Icon name="Download" size="sm" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Time -->
                                        <div :class="[
                                            'text-xs text-right',
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-white dark:text-dark-ex-black3')
                                        ]">
                                            {{ formatMessageTime(message.created_at, message.time) }}
                                            <Icon v-if="message.is_mine && (message.seen || message.is_read)" name="tick-double" size="sm" class="ml-1" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Fixed Bottom Sections -->
                <div class="bg-ex-black dark:bg-dark-ex-gray1 mt-auto">
                    <!-- Progress Steps -->
                    <div class="progress-steps px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="overflow-x-auto scrollbar-hide">
                            <div class="flex items-center min-w-max gap-2">
                                <template v-for="(step, index) in steps" :key="index">
                                                                    <button
                                    @click="handleStepClick(step)"
                                    class="flex items-center gap-2 px-4 py-2 rounded-xl transition-colors bg-ex-black1 dark:bg-dark-ex-white text-ex-black1"
                                    :class="[
                                        getStepClass(step),
                                        isStepDisabled(step) || isTransactionCancelled 
                                            ? 'opacity-50 cursor-not-allowed' 
                                            : 'cursor-pointer hover:bg-opacity-80'
                                    ]"
                                    :disabled="isStepDisabled(step) || isTransactionCancelled"
                                >
                                        <span class="text-xs whitespace-nowrap">{{ step.title }}</span>
                                    </button>
                                    <div v-if="index < steps.length - 1" class="text-ex-gray4 dark:text-dark-ex-gray5">
                                        <Icon name="right-arrow" size="sm" />
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Progress -->
                    <div v-if="uploadState.isUploading" class="px-6 py-3 border-t dark:border-dark-ex-gray2 border-ex-black bg-ex-gray1 dark:bg-dark-ex-gray1">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-ex-success rounded-full flex items-center justify-center">
                                    <Icon name="attachment" size="lg" class="text-ex-white" />
                                </div>
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black3">
                                        {{ $t('chat.fileUpload.uploading') }} {{ uploadState.uploadedFiles }}/{{ uploadState.totalFiles }}
                                    </span>
                                    <span class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                        {{ uploadState.progress }}%
                                    </span>
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="w-full bg-ex-gray2 dark:bg-dark-ex-gray2 rounded-full h-2">
                                    <div 
                                        class="bg-ex-success h-2 rounded-full transition-all duration-300 ease-out"
                                        :style="{ width: uploadState.progress + '%' }"
                                    ></div>
                                </div>
                                
                                <p class="text-xs text-ex-gray4 dark:text-dark-ex-gray5 mt-1">
                                    {{ $t('chat.fileUpload.pleaseWait') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="message-input px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="flex items-center gap-4">
                            <div class="relative flex-1">
                                <input
                                    v-model="newMessage"
                                    type="text"
                                    :placeholder="$t('chat.messagePlaceholder')"
                                    @keyup.enter="sendMessage"
                                    class="w-full px-4 py-2.5 pl-12 pr-4 rounded-lg border-2 border-ex-gray2 dark:border-dark-ex-gray2 focus:ring-ex-gray3 dark:focus:ring-dark-ex-gray2 focus:border-ex-gray3 dark:focus:border-dark-ex-gray2 bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 placeholder-ex-gray4 dark:placeholder-dark-ex-gray3 transition-colors duration-200"
                                    :disabled="isMessagingDisabled"
                                />
                                
                                <!-- Attachment Button -->
                                <button
                                    @click="!isMessagingDisabled && (modalState.fileUpload = true)"
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center text-ex-gray4 dark:text-dark-ex-gray5 hover:text-ex-success dark:hover:text-dark-ex-success transition-colors"
                                    type="button"
                                    :disabled="isMessagingDisabled"
                                >
                                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 hover:text-ex-success dark:hover:text-dark-ex-success transition-colors">
                                        <Icon name="attachment" size="2xl" />
                                    </div>
                                </button>
                            </div>
                            
                            <button
                                @click="sendMessage"
                                class="text-ex-black1 dark:text-dark-ex-black1 rotate-45"
                                :disabled="isMessagingDisabled"
                            >
                                <Icon name="Send" size="xl" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Move modals to the end of AppLayout -->
        </div>

        <!-- Modals -->
        <ConfirmationPopup
            :show="modalState.confirmation"
            @close="modalState.confirmation = false"
            @confirm="handleConfirmation(true)"
            @refuse="handleConfirmation(false)"
            :time="confirmationDeadline"
            :title="$t('chat.popups.confirmation.title')"
            :message="$t('chat.popups.confirmation.message', { time: confirmationDeadline })"
            :confirm-text="$t('chat.popups.confirmation.confirm')"
            :refuse-text="$t('chat.popups.confirmation.refuse')"
            :is-user-confirmed="isUserConfirmed"
            :confirmation-deadline="confirmationDeadline"
            :transaction-id="currentTransaction.id"
        />

        <PaymentPopup
            :show="modalState.payment"
            @close="modalState.payment = false"
            @pay="() => {
                router.get(route('transaction.payment', currentTransaction.reference_code));
                modalState.payment = false;
            }"
            @refuse="modalState.payment = false"
            :price="chat.price"
            :title="$t('chat.popups.payment.title')"
            :message="$t('chat.popups.payment.message', { time: '16:50', price: chat.price })"
            :pay-text="$t('chat.popups.payment.pay')"
            :refuse-text="$t('chat.popups.payment.refuse')"
        />

        <BuyerPaymentPopup
            :show="modalState.buyerPayment"
            :transaction="currentTransaction"
            :price="currentTransaction.price"
            :payment-deadline="currentTransaction.payment_deadline || '--:--'"
            @close="modalState.buyerPayment = false"
            @pay="handleBuyerPaymentPay"
            @refuse="handleBuyerPaymentRefuse"
        />

        <ShippingConfirmationPopup
            :show="modalState.shipping"
            @close="modalState.shipping = false"
            @shipped="handleShippingSubmitted"
            :transaction="currentTransaction"
        />

        <WaitForShippingPopup
            :show="modalState.waitForShipping"
            @close="modalState.waitForShipping = false"
            :title="$t('chat.popups.waitForShipping.title')"
            :message="$t('chat.popups.waitForShipping.message', { sellerName: currentTransaction.seller?.name || 'Deleted User' })"
        />

        <ShippingReceiptPopup
            :show="modalState.shippingReceipt"
            @close="modalState.shippingReceipt = false"
            :tracking-code="currentTransaction.shipping?.tracking_code"
            :receipt-image="currentTransaction.shipping?.receipt_path"
            :title="$t('chat.popups.shippingReceipt.title')"
            :tracking-label="$t('chat.popups.shippingReceipt.trackingCode')"
            :view-receipt-text="$t('chat.popups.shippingReceipt.viewReceipt')"
        />

        <DeliveryConfirmationPopup
            :show="modalState.deliveryConfirmation"
            @close="modalState.deliveryConfirmation = false"
            @confirm="handleDeliveryConfirm"
            @report-problem="() => {
                modalState.deliveryConfirmation = false;
                router.visit(route('support.create'), {
                    data: { transaction_id: currentTransaction.id }
                });
            }"
            :title="$t('chat.popups.deliveryConfirmation.title')"
            :message="$t('chat.popups.deliveryConfirmation.message')"
            :confirm-text="$t('chat.popups.deliveryConfirmation.confirm')"
            :report-problem-text="$t('chat.popups.deliveryConfirmation.reportProblem')"
            :upload-file-text="$t('chat.popups.deliveryConfirmation.uploadFile')"
        />

        <CloseTransactionPopup
            :show="modalState.closeTransaction"
            :transaction-id="currentTransaction.id"
            @close="modalState.closeTransaction = false"
            @confirm="handleCloseTransactionConfirm"
        />

        <ServiceExecutionPopup
            :show="modalState.serviceExecution"
            :title="$t('chat.popups.serviceExecution.title')"
            :message="$t('chat.popups.serviceExecution.message')"
            :confirm-text="$t('chat.popups.serviceExecution.confirm')"
            :cancel-text="$t('chat.popups.serviceExecution.cancel')"
            @close="modalState.serviceExecution = false"
            @confirm="handleServiceExecutionConfirm"
        />

        <ServiceDeliveryConfirmationPopup
            :show="modalState.serviceDeliveryConfirmation"
            :title="$t('chat.popups.serviceDeliveryConfirmation.title')"
            :message="$t('chat.popups.serviceDeliveryConfirmation.message')"
            :confirm-text="$t('chat.popups.serviceDeliveryConfirmation.confirm')"
            :cancel-text="$t('chat.popups.serviceDeliveryConfirmation.cancel')"
            @close="modalState.serviceDeliveryConfirmation = false"
            @confirm="handleServiceDeliveryConfirm"
        />

        <FileUploadModal
            :show="modalState.fileUpload"
            :is-uploading="uploadState.isUploading"
            :upload-progress="uploadState.progress"
            @close="modalState.fileUpload = false"
            @send="handleFileSend"
        />

        <OpenDisputeModal
            :show="modalState.openDispute"
            @close="modalState.openDispute = false"
            @submit="handleOpenDispute"
        />

        <DeliveryAddressPopup
            :show="modalState.deliveryAddress"
            :initial-data="{ address: selectedDeliveryAddress }"
            :role="'buyer'"
            :parties-id="currentTransaction.currentUserId?.toString() || ''"
            :buyer-id="currentTransaction.buyer_id?.toString() || currentTransaction.currentUserId?.toString() || ''"
            :is-current-user-buyer="isCurrentUserBuyer"
            :countries="countries"
            :parcel-machine="currentTransaction.parcel_machine || currentTransaction.delivery_details?.parcel_machine"
            @close="modalState.deliveryAddress = false"
            @save="handleDeliveryAddressSelect"
        />

        <!-- Image Preview Modal -->
        <Transition
            enter-active-class="transition-all duration-150 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-all duration-100 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="modalState.imagePreview"
                class="fixed inset-0 z-50 bg-black bg-opacity-90 flex items-center justify-center p-4"
                @click="closeImagePreview"
            >
                <Transition
                    enter-active-class="transition-all duration-150 ease-out"
                    enter-from-class="scale-75 opacity-0"
                    enter-to-class="scale-100 opacity-100"
                    leave-active-class="transition-all duration-100 ease-in"
                    leave-from-class="scale-100 opacity-100"
                    leave-to-class="scale-75 opacity-0"
                >
                    <div class="relative max-w-4xl max-h-full" @click.stop>
                        <img
                            :src="imagePreviewData.src"
                            :alt="imagePreviewData.alt"
                            class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                        />
                        
                        <!-- Close Button -->
                        <button
                            @click="closeImagePreview"
                            class="absolute top-4 right-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors"
                        >
                            <Icon name="Close-Square-3" size="lg" />
                        </button>
                        
                        <!-- Download Button -->
                        <button
                            @click="downloadChatFile({ name: imagePreviewData.fileName, path: imagePreviewData.filePath })"
                            class="absolute top-4 left-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors"
                        >
                            <Icon name="Download" size="lg" />
                        </button>
                        
                        <!-- File Name -->
                        <div class="absolute bottom-4 left-4 right-4 text-center">
                            <p class="text-white bg-black bg-opacity-60 px-4 py-2 rounded-lg backdrop-blur-sm">
                                {{ imagePreviewData.fileName }}
                            </p>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>

        <!-- Chat Conversation Tour -->
        <OnboardingTour
            tour-name="chatConversation"
            :steps="chatConversationTourSteps"
            :auto-start="true"
            @tour-completed="() => console.log('Chat conversation tour completed')"
            @tour-skipped="() => console.log('Chat conversation tour skipped')"
            @tour-closed="() => console.log('Chat conversation tour closed')"
        />
    </AppLayout>
</template>

<style scoped>
.router-link-active {
    color: theme('colors.ex-info');
}

/* Hide scrollbar but keep functionality */
.scrollbar-hide {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;  /* Chrome, Safari and Opera */
}
</style>
