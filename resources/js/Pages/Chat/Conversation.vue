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
import BuyerPaymentPopup from '@/Components/Popups/Chat/BuyerPaymentPopup.vue';
import ShippingPopup from '@/Components/Chat/Popups/ShippingPopup.vue';
import ShippingReceiptPopup from '@/Components/Chat/Popups/ShippingReceiptPopup.vue';
import DeliveryConfirmationPopup from '@/Components/Chat/Popups/DeliveryConfirmationPopup.vue';
import WaitForShippingPopup from '@/Components/Chat/Popups/WaitForShippingPopup.vue';
import CloseTransactionPopup from '@/Components/Chat/Popups/CloseTransactionPopup.vue';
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
        
        // Format time based on user's locale and 24-hour format
        return date.toLocaleTimeString([], { 
            hour: '2-digit', 
            minute: '2-digit',
            hour12: false 
        });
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
            id: 1,
            name: 'Arash',
            role: 'Buyer',
            phone: '+989336670092',
            avatar: 'https://i.pravatar.cc/150?img=1',
            product: 'MacBook Air 13-Inch With M2 Chip',
            price: '999.00',
            status: 'pending'
        })
    },
    messages: {
        type: Array,
        default: () => [
            {
                id: 1,
                type: 'system',
                title: 'Do you accept the transaction?',
                message: 'You Have Until 16:50 To Confirm The Transaction. Otherwise, The Transaction Will Be Automatically Canceled After The Specified Time.'
            },
            {
                id: 2,
                type: 'message',
                content: 'Hi Arash! Please Confirm The Transaction.',
                sender_id: 2,
                time: '16:50'
            },
            {
                id: 3,
                type: 'message',
                content: 'Hi David! Okay, I\'ll Confirm Now.',
                sender_id: 1,
                time: '16:50'
            }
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

const newMessage = ref('');
const messagesContainer = ref(null);

const modalState = ref({
    confirmation: false,
    address: false,
    payment: false,
    buyerPayment: false,
    shipping: false,
    waitForShipping: false, // New modal state
    shippingReceipt: false,
    deliveryConfirmation: false,
    closeTransaction: false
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

// Auto-scroll to bottom when component mounts
onMounted(() => {
    scrollToBottom();
    
    // Start polling for new messages
    if (props.chat.transaction_id) {
        startPolling(props.chat.transaction_id);
    }
});

// Stop polling when component unmounts
onUnmounted(() => {
    stopPolling();
});

// Watch for new messages and scroll to bottom
watch(() => currentMessages.value.length, () => {
    scrollToBottom();
}, { flush: 'post' });

const sendMessage = () => {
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
});

const isStepDisabled = (step) => {
    // If transaction is canceled, all buttons should be disabled
    if (currentTransaction.value.status === 'canceled') {
        return true;
    }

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
            // If step is active, only buyer can interact
            return !isBuyer.value;
        case 'shipping':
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
        case 'delivery':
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
        case 'completed':
            return true; // Always disabled
        default:
            return false;
    }
};

// Check if current user is the creator of the transaction
const isCreator = computed(() => currentTransaction.value.createdBy === currentTransaction.value.currentUserId);

// Check if current user has already confirmed the transaction
const isUserConfirmed = computed(() => {
    const currentUserId = currentTransaction.value.currentUserId;
    const confirmed = Array.isArray(currentTransaction.value.confirmedUsers) ? currentTransaction.value.confirmedUsers : [];
    return confirmed.includes(currentUserId);
});

// Only allow the party who has not confirmed yet and is not the creator to open the confirmation popup
const canShowConfirmationPopup = computed(() => {
    return !isUserConfirmed.value && !isCreator.value && currentTransaction.value.status === 'waiting_confirmation';
});

const handleStepClick = (step) => {
    if (isStepDisabled(step) && !step.active) return;
    if (step.key === 'confirmation' && !canShowConfirmationPopup.value) return;
    switch (step.key) {
        case 'confirmation':
            modalState.value.confirmation = true;
            break;
        case 'payment':
            if (isBuyer.value && step.active) {
                modalState.value.buyerPayment = true; // Show buyer payment popup
            } else {
                modalState.value.payment = true; // Show details/status
            }
            break;
        case 'shipping':
            if (!isBuyer.value && step.active) {
                modalState.value.shipping = true; // Seller opens shipping form
            } else {
                modalState.value.waitForShipping = true; // Buyer sees wait message
            }
            break;
        case 'delivery':
             if (isBuyer.value && step.active) {
                modalState.value.deliveryConfirmation = true;
            }
            break;
        // No default action
    }
};

const handleConfirmation = async (confirm) => {
    if (isUserConfirmed.value) return;
    if (confirm) {
        try {
            const response = await axios.post(route('transaction.confirm', currentTransaction.value.reference_code));
            if (response.data.success) {
                showSuccess(t('toast.transactionConfirmed'));
                modalState.value.confirmation = false;
                // Refresh only the transaction data without full page reload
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

const handleShippingSubmit = (formData) => {
    router.post(route('transaction.ship', currentTransaction.value.reference_code), formData, {
        onSuccess: () => {
            modalState.value.shipping = false;
            router.reload({ only: ['transaction'] });
        },
        onError: (errors) => {
            console.error('Failed to submit shipping details', errors);
        }
    });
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

// Add debug watcher to see modal state changes
watch(modalState, (newState) => {
    console.log('Modal state changed:', newState);
}, { deep: true });

// Get confirmation deadline for the user who hasn't confirmed yet
const confirmationDeadline = computed(() => {
    return currentTransaction.value.confirmation_deadline || '--:--';
});
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="relative">
            <!-- Wrapper for entire content -->
            <div class="flex flex-col h-screen bg-ex-black dark:bg-dark-ex-white">
                <!-- Header -->
                <div class="dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-12 px-6 pb-4 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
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
                        @report="reportProblem(chat.id)"
                        @editTransaction="editTransaction"
                        @closeTransaction="closeTransaction"/>
                </div>

                <!-- Product Info -->
                <div class="bg-ex-black dark:bg-dark-ex-white px-6 py-2">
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
                <div ref="messagesContainer" class="flex-1 overflow-y-auto px-6 py-4 bg-ex-gray1 dark:bg-dark-ex-gray1">
                    <template v-for="message in currentMessages" :key="message.id">
                        <!-- System Message -->
                        <SystemMessage
                            v-if="message.type === 'system'"
                            :title="message.title"
                            :message="message.message"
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
                                            :src="chat.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="chat.name"
                                        />
                                        <span class="text-sm text-ex-black1 dark:text-dark-ex-black3">
                                            {{ chat.name }}
                                        </span>
                                    </template>
                                    <template v-else>
                                        <span class="text-sm text-ex-black1 dark:text-dark-ex-black3">
                                            You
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
                                    'max-w-[70%] rounded-2xl p-4 flex flex-row items-center gap-2',
                                    message.is_mine
                                        ? 'bg-ex-success'
                                        : 'bg-ex-black1 dark:bg-dark-ex-white'
                                ]">
                                    <div :class="[
                                        message.is_mine ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3'
                                    ]">
                                        {{ message.content }}
                                    </div>
                                    <div :class="[
                                        'text-xs text-right mt-1',
                                        message.is_mine ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-white dark:text-dark-ex-black3'
                                    ]">
                                        {{ formatMessageTime(message.created_at, message.time) }}
                                        <Icon v-if="message.is_mine" name="tick-double" size="sm" class="ml-1" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Fixed Bottom Sections -->
                <div class="bg-ex-black dark:bg-dark-ex-gray1 mt-auto">
                    <!-- Progress Steps -->
                    <div class="px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="overflow-x-auto scrollbar-hide">
                            <div class="flex items-center min-w-max gap-2">
                                <template v-for="(step, index) in steps" :key="index">
                                                                    <button
                                    @click="handleStepClick(step)"
                                    class="flex items-center gap-2 px-4 py-2 rounded-xl transition-colors bg-ex-black1 dark:bg-dark-ex-white text-ex-black1"
                                    :class="[
                                        getStepClass(step),
                                        isStepDisabled(step) || transaction.status === 'canceled' 
                                            ? 'opacity-50 cursor-not-allowed' 
                                            : 'cursor-pointer hover:bg-opacity-80'
                                    ]"
                                    :disabled="isStepDisabled(step) || currentTransaction.status === 'canceled'"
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

                    <!-- Message Input -->
                    <div class="px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="flex items-center gap-4">
                            <TextInput
                                v-model="newMessage"
                                type="text"
                                class="flex-1"
                                label="Message"
                                icon="attachment"
                                :placeholder="$t('chat.messagePlaceholder')"
                                @keyup.enter="sendMessage"
                            />
                            <button
                                @click="sendMessage"
                                class="text-ex-black1 dark:text-dark-ex-black1 rotate-45"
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

        <ShippingPopup
            :show="modalState.shipping"
            @close="modalState.shipping = false"
            @submit="handleShippingSubmit"
            :seller-name="currentTransaction.seller.name"
            :title="$t('chat.popups.shipping.title')"
            :message="$t('chat.popups.shipping.message', { sellerName: currentTransaction.seller.name, time: currentTransaction.deliveryTimeToPost || currentTransaction.delivery_details?.shipping_time_hours + 'h' || '--:--' })"
        />

        <WaitForShippingPopup
            :show="modalState.waitForShipping"
            @close="modalState.waitForShipping = false"
            :title="$t('chat.popups.waitForShipping.title')"
            :message="$t('chat.popups.waitForShipping.message', { sellerName: currentTransaction.seller.name })"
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
