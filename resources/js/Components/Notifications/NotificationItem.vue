<script setup>
import { ref, computed, onMounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import DeliveryAddressPopup from '@/Components/Popups/Transaction/DeliveryAddressPopup.vue';
import { useToast } from '@/composables/useToast';

const props = defineProps({
    notification: {
        type: Object,
        required: true
    }
});

const { showToast } = useToast();
const loading = ref(false);
const transactionDetails = ref(null);
const dynamicActionButtons = ref([]);
const showConfirmationPopup = ref(false);
const showDeliveryAddressPopup = ref(false);
const selectedDeliveryAddress = ref(null);

const hasActionButtons = computed(() => {
    const dynamicHas = Array.isArray(dynamicActionButtons.value) && dynamicActionButtons.value.length > 0;
    const staticHas = Array.isArray(props.notification.action_buttons) && props.notification.action_buttons.length > 0;
    return dynamicHas || staticHas;
});

// Get current user ID
const currentUserId = computed(() => {
    const page = usePage();
    return page.props.auth?.user?.id || window.Laravel?.user?.id;
});

// Check if this is a service transaction
const isServiceTransaction = computed(() => {
    if (!transactionDetails.value) return false;
    return transactionDetails.value.transaction_type === 'service' || transactionDetails.value.product?.type === 'service';
});

// Check if buyer address is required for product transactions
const isBuyerAddressRequired = computed(() => {
    if (!transactionDetails.value) return false;
    
    // Only check for product transactions (not services)
    if (isServiceTransaction.value) {
        return false;
    }

    // Check if shipping company requires address
    const shippingCompany = transactionDetails.value.shipping_company || transactionDetails.value.delivery_details?.shipping_company;
    const hasParcelMachine = !!(transactionDetails.value.parcel_machine || transactionDetails.value.delivery_details?.parcel_machine);
    
    // Address is required if shipping company requires it AND no parcel machine is selected
    // Handle both boolean true and numeric 1 from database
    return !!shippingCompany?.requires_address && !hasParcelMachine;
});

// Check if current user is the buyer
const isCurrentUserBuyer = computed(() => {
    if (!transactionDetails.value || !currentUserId.value) return false;
    return transactionDetails.value.buyer_id === currentUserId.value;
});

// Get countries list - this would typically come from props or API
const countries = computed(() => {
    return [
        { code: 'EE', name: 'Estonia' },
    ];
});

const isTransactionNotification = computed(() => {
    return props.notification.metadata?.transaction_id && 
           ['transaction_request', 'buy_request', 'payment_success', 'transaction_success', 'shipping', 'delivery_confirmation', 'review_request'].includes(props.notification.type);
});

const shouldShowAvatar = computed(() => {
    if (!isTransactionNotification.value) return false;
    
    const avatarTypes = [
        'transaction_request',
        'buy_request', 
        'transaction_confirmed',
        'payment_received',
        'shipping',
        'delivery_confirmation',
        'review_request'
    ];
    
    return avatarTypes.includes(props.notification.type) && 
           props.notification.metadata && 
           (props.notification.metadata.creator_name || 
            props.notification.metadata.confirmer_name || 
            props.notification.metadata.buyer_name || 
            props.notification.metadata.seller_name ||
            props.notification.metadata.other_party_name);
});

const getNotificationAvatar = computed(() => {
    if (!shouldShowAvatar.value) return null;
    
    // Get the other party's avatar URL from metadata
    const otherPartyAvatar = props.notification.metadata?.creator_avatar || 
                            props.notification.metadata?.confirmer_avatar || 
                            props.notification.metadata?.buyer_avatar || 
                            props.notification.metadata?.seller_avatar ||
                            props.notification.metadata?.other_party_avatar;
    
    if (otherPartyAvatar) {
        return otherPartyAvatar;
    }
    
    // Fallback to generated avatar if no avatar URL
    const otherPartyName = props.notification.metadata?.creator_name || 
                          props.notification.metadata?.confirmer_name || 
                          props.notification.metadata?.buyer_name || 
                          props.notification.metadata?.seller_name ||
                          props.notification.metadata?.other_party_name;
    
    if (otherPartyName) {
        return `https://ui-avatars.com/api/?name=${encodeURIComponent(otherPartyName)}&background=22D15E&color=fff&size=40`;
    }
    
    return null;
});

const getNotificationAvatarAlt = computed(() => {
    return props.notification.metadata?.creator_name || 
           props.notification.metadata?.confirmer_name || 
           props.notification.metadata?.buyer_name || 
           props.notification.metadata?.seller_name ||
           props.notification.metadata?.other_party_name ||
           'User';
});

const getNotificationIcon = computed(() => {
    // Use custom icon if provided, otherwise use default based on type
    if (props.notification.icon) {
        return props.notification.icon;
    }

    switch (props.notification.type) {
        case 'welcome':
        case 'support':
            return 'info-circle';
        case 'transaction_request':
            return 'swap';
        case 'buy_request':
        case 'payment_success':
            return 'handshake';
        case 'transaction_success':
            return 'tick-circle';
        case 'chat_message':
            return 'profile';
        default:
            return 'info-circle';
    }
});

const getButtonClasses = (style) => {
    switch (style) {
        case 'primary':
            return 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90 dark:hover:bg-dark-ex-success/90';
        case 'danger':
            return 'border border-ex-error text-ex-error hover:bg-ex-error hover:text-white dark:hover:bg-ex-error/90';
        default:
            return 'bg-ex-gray2 dark:bg-ex-black3 text-ex-black1 dark:text-white hover:bg-ex-gray1 dark:hover:bg-ex-black2';
    }
};



const formatTime = (timestamp) => {
    const date = new Date(timestamp);
    const now = new Date();
    const diffInMinutes = Math.floor((now - date) / (1000 * 60));

    if (diffInMinutes < 1) {
        return 'Just now';
    } else if (diffInMinutes < 60) {
        return `${diffInMinutes}m ago`;
    } else if (diffInMinutes < 1440) {
        const hours = Math.floor(diffInMinutes / 60);
        return `${hours}h ago`;
    } else {
        const days = Math.floor(diffInMinutes / 1440);
        return `${days}d ago`;
    }
};

const fetchTransactionDetails = async () => {
    if (!isTransactionNotification.value) return;
    
    try {
        loading.value = true;
        const params = new URLSearchParams({
            transaction_id: props.notification.metadata.transaction_id,
            notification_type: props.notification.type,
            notification_title: props.notification.title
        });
        
        const response = await fetch(`/api/notifications/transaction-details?${params}`, {
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                transactionDetails.value = data.transaction;
                dynamicActionButtons.value = data.action_buttons;
            }
        }
    } catch (error) {
        console.error('Error fetching transaction details:', error);
    } finally {
        loading.value = false;
    }
};

const handleAction = async (button) => {
    // For transaction confirm actions, check if delivery address is needed first
    if (button.action === 'transaction_confirm' && transactionDetails.value) {
        // Check if user is buyer and address is required
        if (isCurrentUserBuyer.value && !isServiceTransaction.value && isBuyerAddressRequired.value) {
            // Check if address already exists
            const hasAddress = !!(transactionDetails.value.delivery_details?.street_line || transactionDetails.value.delivery_address);
            
            if (!hasAddress) {
                // Show delivery address popup if address is required and not provided
                showDeliveryAddressPopup.value = true;
                return;
            }
        }
        
        // If no address needed or address exists, show confirmation popup
        showConfirmationPopup.value = true;
        return;
    }
    
    // Handle navigation actions directly
    if (button.action === 'navigate') {
        if (button.route === 'wallet.index') {
            router.visit('/wallet');
        } else if (button.route === 'transaction.show') {
            if (button.params && button.params.referenceCode) {
                router.visit(`/transaction/${button.params.referenceCode}`);
            } else {
                console.error('Missing reference code for transaction route');
            }
        } else if (button.route === 'chat.show') {
            if (button.params && button.params.transactionId) {
                router.visit(`/chat/${button.params.transactionId}`);
            } else {
                console.error('Missing transaction ID for chat route');
            }
        } else if (button.route === 'dispute.show') {
            if (button.params && button.params.transactionId) {
                router.visit(`/dispute/${button.params.transactionId}`);
            } else {
                console.error('Missing transaction ID for dispute route');
            }
        } else {
            console.error('Unknown navigation route:', button.route);
        }
        return;
    }
    
    // Handle other actions via API
    try {
        loading.value = true;
        const response = await fetch('/api/notifications/action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                notification_id: props.notification.id,
                action: button.action
            })
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('Response is not JSON');
        }

        const data = await response.json();

        if (data.success) {
            if (data.redirect) {
                router.visit(data.redirect);
            } else {
                showToast('success', data.message || 'Action completed successfully');
                // Refresh transaction details after action
                await fetchTransactionDetails();
            }
        } else {
            showToast('error', data.message || 'Action failed');
        }
    } catch (error) {
        console.error('Error handling notification action:', error);
        showToast('error', 'Failed to perform action');
    } finally {
        loading.value = false;
    }
};

const markAsRead = async () => {
    try {
        const response = await fetch('/api/notifications/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ notification_id: props.notification.id })
        });

        if (response.ok) {
            // Emit event to parent to update the notification
            emit('markAsRead', props.notification.id);

            // If there are no action buttons, navigate to target_link if available
            if (!hasActionButtons.value && props.notification.target_link) {
                router.visit(props.notification.target_link);
            }
        }
    } catch (error) {
        console.error('Error marking notification as read:', error);
    }
};

const closeConfirmationPopup = () => {
    showConfirmationPopup.value = false;
    // Refresh transaction details after popup is closed
    fetchTransactionDetails();
};

const handleDeliveryAddressSelect = async (data) => {
    selectedDeliveryAddress.value = data.address;
    showDeliveryAddressPopup.value = false;

    // For buyers confirming product transactions, automatically confirm after selecting address
    if (!isServiceTransaction.value && isCurrentUserBuyer.value) {
        await handleConfirm();
    } else {
        // For other cases, show the confirmation modal
        showConfirmationPopup.value = true;
    }
};

const handleConfirm = async () => {
    try {
        loading.value = true;
        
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
        
        const response = await fetch(`/transaction/${transactionDetails.value.reference_code}/confirm`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(requestData)
        });

        if (response.ok) {
            showToast('success', 'Transaction confirmed successfully');
            closeConfirmationPopup();
            
            // Close delivery address popup if open
            showDeliveryAddressPopup.value = false;
            
            // Reset selected delivery address
            selectedDeliveryAddress.value = null;
            
            // Refresh the page or navigate to transaction
            router.visit(`/transaction/${transactionDetails.value.reference_code}`);
        } else {
            const data = await response.json();
            showToast('error', data.message || 'Failed to confirm transaction');
        }
    } catch (error) {
        console.error('Error confirming transaction:', error);
        
        // Handle error response with session errors
        if (error.response?.data?.errors?.general) {
            const errorMessage = error.response.data.errors.general[0];
            showToast('error', errorMessage);
        } else if (error.response?.data?.message) {
            showToast('error', error.response.data.message);
        } else {
            showToast('error', 'Failed to confirm transaction');
        }
    } finally {
        loading.value = false;
        selectedDeliveryAddress.value = null; // Reset the selected address
    }
};

const handleRefuse = async () => {
    try {
        loading.value = true;
        const response = await fetch(`/transaction/${transactionDetails.value.reference_code}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            showToast('success', 'Transaction cancelled successfully');
            closeConfirmationPopup();
            // Refresh the page or navigate to transaction
            router.visit(`/transaction/${transactionDetails.value.reference_code}`);
        } else {
            const data = await response.json();
            showToast('error', data.message || 'Failed to cancel transaction');
        }
    } catch (error) {
        console.error('Error cancelling transaction:', error);
        showToast('error', 'Failed to cancel transaction');
    } finally {
        loading.value = false;
    }
};

const emit = defineEmits(['markAsRead']);

onMounted(() => {
    if (isTransactionNotification.value) {
        fetchTransactionDetails();
    }
});
</script>

<template>
    <div 
        class="bg-white dark:bg-dark-ex-white rounded-3xl p-4 transition-all duration-200 cursor-pointer"
        :class="[
            notification.read_at ? 'opacity-100' : 'opacity-100',
            'hover:bg-ex-gray1 dark:hover:bg-ex-black3'
        ]"
        @click="markAsRead"
    >
        <!-- Notification header -->
        <div class="flex items-start gap-3 mb-3">
            <!-- Icon or Avatar -->
            <div class="flex-shrink-0">
                <div v-if="shouldShowAvatar" class="w-10 h-10 rounded-full overflow-hidden">
                    <img 
                        :src="getNotificationAvatar" 
                        :alt="getNotificationAvatarAlt"
                        class="w-full h-full object-cover"
                        @error="(event) => {
                            const name = event.target.alt || 'User';
                            event.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=22D15E&color=fff&size=40`;
                        }"
                    />
                </div>
                <div v-else class="w-10 h-10 rounded-full bg-ex-gray2 dark:bg-ex-black3 flex items-center justify-center">
                    <div class="text-ex-black1 dark:text-white">
                        <Icon 
                            :name="getNotificationIcon" 
                            size="lg" 
                        />
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-sm font-semibold text-ex-black1 dark:text-white truncate">
                        {{ notification.title }}
                    </h3>
                    <span class="text-xs text-ex-gray3 dark:text-ex-gray3 ml-2">
                        {{ formatTime(notification.created_at) }}
                    </span>
                </div>
                <p class="text-sm text-ex-gray4 dark:text-ex-gray4 leading-relaxed">
                    {{ notification.message }}
                </p>
            </div>
        </div>

        <!-- Action buttons -->
        <div v-if="(dynamicActionButtons && dynamicActionButtons.length > 0) || (notification.action_buttons && notification.action_buttons.length > 0)" class="mt-4">
            <div class="flex gap-2 flex-wrap">
                <button
                    v-for="(button, index) in (dynamicActionButtons.length > 0 ? dynamicActionButtons : notification.action_buttons)"
                    :key="index"
                    @click.stop="handleAction(button)"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 flex items-center gap-2"
                    :class="getButtonClasses(button.style)"
                    :disabled="loading"
                >
                    <Icon 
                        v-if="button.icon" 
                        :name="button.icon" 
                        size="sm" 
                    />
                    {{ button.text }}
                    <Icon 
                        v-if="button.style === 'primary' && !button.icon" 
                        name="Arrow-Right-2" 
                        size="sm" 
                    />
                </button>
            </div>
        </div>

        <!-- Loading state for transaction details -->
        <div v-if="loading && isTransactionNotification" class="mt-4 flex justify-center">
            <div class="animate-spin w-5 h-5 border-2 border-ex-success border-t-transparent rounded-full"></div>
        </div>

        <!-- Transaction Confirmation Popup -->
        <ConfirmationPopup
            v-if="transactionDetails"
            :show="showConfirmationPopup"
            :time="'48h'"
            :title="$t('chat.popups.confirmation.title')"
            :message="$t('chat.popups.confirmation.message', { 
                product: transactionDetails.product?.name || 'the product',
                deadline: transactionDetails.confirmation_deadline ? new Date(transactionDetails.confirmation_deadline).toLocaleString() : '48 hours',
                time: transactionDetails.confirmation_deadline ? new Date(transactionDetails.confirmation_deadline).toLocaleString() : '48 hours'
            })"
            :confirm-text="$t('chat.popups.confirmation.confirm')"
            :refuse-text="$t('chat.popups.confirmation.refuse')"
            :is-user-confirmed="false"
            :confirmation-deadline="transactionDetails.confirmation_deadline"
            :transaction-id="transactionDetails.id"
            @close="closeConfirmationPopup"
            @confirm="handleConfirm"
            @refuse="handleRefuse"
        />

        <!-- Delivery Address Popup -->
        <DeliveryAddressPopup
            v-if="transactionDetails"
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
