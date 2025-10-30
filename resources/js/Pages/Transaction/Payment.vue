<script setup>
import { ref, computed } from 'vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import Icon from '@/Components/Icon.vue';
import PaymentModal from '@/Components/Modals/PaymentModal.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { router as $inertia } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useCompletionTime } from '@/composables/useCompletionTime';

const { t } = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    userWalletBalance: {
        type: Number,
        default: 0
    },
    pinEnabled: {
        type: Boolean,
        default: false
    }
});

// Define tabs for the layout (we'll just use one tab for payment)
const tabs = [
    { id: 'payment', name: t('payment.title'), icon: 'card' }
];

const activeTab = ref('payment');
const showPaymentModal = ref(false);
const showMapModal = ref(false);

const productPrice = computed(() => {
    return props.transaction.paymentBreakdown?.productPrice || parseFloat(props.transaction.price || 999.00);
});

const shippingCost = computed(() => {
    // Only show shipping cost if current user is paying for it
    if (!isCurrentUserPayingShipping.value) {
        return 0;
    }

    // Priority order: manual_shipping_cost (user-entered) > paymentBreakdown > other sources
    const cost = props.transaction.manual_shipping_cost !== null && props.transaction.manual_shipping_cost !== undefined
        ? parseFloat(props.transaction.manual_shipping_cost)
        : props.transaction.paymentBreakdown?.shippingCost ||
          props.transaction.shipping_cost ||
          props.transaction.delivery_details?.shipping_cost ||
          0;

    console.log('Payment.vue - Shipping cost:', {
        manualShippingCost: props.transaction.manual_shipping_cost,
        paymentBreakdown: props.transaction.paymentBreakdown?.shippingCost,
        transactionShippingCost: props.transaction.shipping_cost,
        deliveryDetails: props.transaction.delivery_details?.shipping_cost,
        finalCost: cost
    });

    return cost;
});

const fee = computed(() => {
    return props.transaction.paymentBreakdown?.buyerCommission || 0;
});

const originalFee = computed(() => {
    return props.transaction.paymentBreakdown?.originalBuyerCommission || 0;
});

const discount = computed(() => {
    return props.transaction.paymentBreakdown?.buyerDiscount || 0;
});

const discountPercent = computed(() => {
    return props.transaction.paymentBreakdown?.buyerDiscountPercent || 0;
});

const totalAmount = computed(() => {
    // Use paymentBreakdown total if available, otherwise calculate manually
    if (props.transaction.paymentBreakdown?.total !== undefined) {
        return props.transaction.paymentBreakdown.total;
    }
    
    // Manual calculation: product price + shipping cost (if user is paying) + fee
    let total = productPrice.value;
    
    // Add shipping cost only if current user is paying for it
    if (isCurrentUserPayingShipping.value) {
        total += shippingCost.value;
    }
    
    // Add fee
    total += fee.value;
    
    return total;
});

const timeLeftToConfirm = computed(() => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.confirmation) {
        const deadline = props.transaction.deadlines.confirmation;
        if (deadline.is_expired) {
            return '0h';
        }
        return deadline.remaining_time;
    }

    // Fallback to old system
    return props.transaction.timeLeftToConfirm || props.transaction.paymentBreakdown?.timeLeftToConfirm || '4h';
});

const deliveryTimeToPost = computed(() => {
    // Use the new deadline system if available
    if (props.transaction.deadlines?.shipping) {
        const deadline = props.transaction.deadlines.shipping;
        if (deadline.is_expired) {
            return '0h';
        }
        return deadline.remaining_time;
    }

    // Fallback to old system
    return props.transaction.deliveryTimeToPost || props.transaction.paymentBreakdown?.deliveryTimeToPost || '2h';
});

const shippingCostPayer = computed(() => {
    return props.transaction.shippingCostOn || props.transaction.paymentBreakdown?.shippingPaidBy || 'buyer';
});

// Get completion time for confirmation (last confirmed user)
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

// Check if transaction is confirmed (both parties confirmed)
const isTransactionConfirmed = computed(() => {
    return props.transaction.buyer_confirmed_at && props.transaction.seller_confirmed_at;
});

const isServiceTransaction = computed(() => {
    return props.transaction.transaction_type === 'service' || props.transaction.type === 'service';
});

const isCurrentUserPayingShipping = computed(() => {
    // Service transactions don't have shipping costs
    if (isServiceTransaction.value) {
        return false;
    }

    // For public transactions, we need to check if the current user is the buyer
    // For private transactions, check based on transaction type
    const currentUserId = props.transaction.currentUserId;
    const isBuyer = props.transaction.buyer_id === currentUserId;

    // If current user is buyer and shipping cost is on buyer, show shipping cost
    const shouldShow = isBuyer && shippingCostPayer.value === 'buyer';

    // Debug logging
    console.log('Payment.vue - Shipping cost logic:', {
        currentUserId,
        buyerId: props.transaction.buyer_id,
        isBuyer,
        shippingCostPayer: shippingCostPayer.value,
        shouldShow,
        transactionType: props.transaction.type,
        isServiceTransaction: isServiceTransaction.value
    });

    return shouldShow;
});

const openPaymentModal = () => {
    showPaymentModal.value = true;
};

const closePaymentModal = () => {
    showPaymentModal.value = false;
};

const handlePaymentSuccess = (paymentData) => {
    // Handle successful payment
    console.log('Payment successful:', paymentData);

    // Close the modal
    closePaymentModal();

    // Redirect to payment success page
    $inertia.visit(route('transaction.payment.success.show'), {
        method: 'get',
        data: {
            transactionId: props.transaction.id,
            amount: paymentData.amount,
            method: paymentData.method
        }
    });
};

const formatPrice = (price) => {
    return `€${price.toFixed(2)}`;
};

// Parcel machine related computed properties
const hasParcelMachine = computed(() => {
    return props.transaction.parcel_machine && props.transaction.parcel_machine.id;
});

const parcelMachine = computed(() => {
    return props.transaction.parcel_machine;
});

const showDeliveryAddress = computed(() => {
    return !hasParcelMachine.value;
});

const openMapModal = () => {
    showMapModal.value = true;
};

const closeMapModal = () => {
    showMapModal.value = false;
};

const openGoogleMaps = () => {
    if (parcelMachine.value && parcelMachine.value.x_coordinate && parcelMachine.value.y_coordinate) {
        const url = `https://www.google.com/maps?q=${parcelMachine.value.y_coordinate},${parcelMachine.value.x_coordinate}`;
        window.open(url, '_blank');
    }
};
</script>

<template>
    <ProfileLayoutWithTabs
        :title="$t('payment.title')"
        :active-tab="activeTab"
        :back-button-route="route('transaction.show', transaction.reference_code)"
        :clickable-tabs="false"
    >
        <!-- Payment Modal -->
        <PaymentModal
            :show="showPaymentModal"
            :transaction="transaction"
            :user-wallet-balance="userWalletBalance"
            :pin-enabled="pinEnabled"
            @close="closePaymentModal"
            @payment-success="handlePaymentSuccess"
        />

        <!-- Payment Tab Content -->
        <div class="space-y-4 p-4 bg-ex-gray1 dark:bg-dark-ex-gray1">
            <!-- Product Summary Section -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="box-tick" size="lg" />
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('payment.productSummary') }}
                    </span>
                </div>

                <!-- divider -->
                <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>

                <!-- Transaction Details -->
                <div class="space-y-4">
                    <!-- Product Info -->
                    <div>
                        <h2 class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-xl mb-2">
                            {{ transaction.product?.name || 'MacBook Air 13-Inch With M2 Chip' }}
                        </h2>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-4">
                            {{ transaction.created_at || 'Yesterday, 16:50' }}
                        </p>

                        <div class="flex items-center gap-4 mb-6">
                            <div class="bg-ex-gray3 dark:bg-dark-ex-gray3 px-2 py-1 rounded text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ transaction.product?.category || 'Laptop' }}
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ transaction.product?.url || 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...' }}
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Breakdown -->
                    <div class="space-y-4">
                        <!-- Product Price -->
                        <div class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.price') }}:</span>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-xl">
                                {{ formatPrice(productPrice) }}
                            </span>
                        </div>

                        <!-- Shipping Cost (Only show if buyer is paying AND cost > 0) -->
                        <div v-if="isCurrentUserPayingShipping && shippingCost > 0" class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">
                                {{ $t('payment.shippingCost') }}
                                <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                    ({{ transaction.shipping_package_size.name }})
                                </span>:
                            </span>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-xl">
                                {{ formatPrice(shippingCost) }}
                            </span>
                        </div>

                        <!-- Fee (Only show if greater than 0) -->
                        <div v-if="originalFee > 0 || fee > 0" class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.fee') }}:</span>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-xl">
                                <span v-if="discount > 0" class="line-through text-ex-gray4 dark:text-dark-ex-gray5 text-lg">{{ formatPrice(originalFee) }}</span>
                                <span :class="discount > 0 ? 'ml-2' : ''">{{ formatPrice(fee) }}</span>
                            </span>
                        </div>

                        <!-- Total -->
                        <div class="border-t border-ex-gray3 dark:border-dark-ex-gray3 pt-4">
                            <div class="flex items-center justify-between">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('payment.total') }}:</span>
                                <span class="text-ex-gray5 dark:text-dark-ex-black4 font-bold text-2xl">
                                    {{ formatPrice(totalAmount) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Details Section (Only for Product Transactions) -->
            <div v-if="!isServiceTransaction" class="bg-ex-gray1 dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="truck-time" size="lg" />
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('payment.deliveryDetails') }}
                    </span>
                </div>

                <!-- divider -->
                <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>

                <div class="space-y-4">
                    <!-- Delivery Address or Parcel Machine -->
                    <div v-if="showDeliveryAddress" class="flex items-start gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="map-gps-navigation-03" size="lg" />
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('payment.deliveryAddress') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 text-sm">
                                {{ transaction.delivery_address }}<br>
                                {{ transaction.delivery_city }}
                            </div>
                        </div>
                    </div>

                    <!-- Parcel Machine Details -->
                    <div v-else class="flex items-start gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Location-3" size="lg" />
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('payment.parcelMachine') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 text-sm mb-2">
                                <div class="font-semibold">{{ parcelMachine.name }}</div>
                                <div>{{ parcelMachine.address }}</div>
                                <div>{{ parcelMachine.city }}</div>
                            </div>
                            <button 
                                v-if="parcelMachine.x_coordinate && parcelMachine.y_coordinate"
                                @click="openMapModal"
                                class="text-ex-success dark:text-dark-ex-success text-sm font-medium hover:underline"
                            >
                                {{ $t('payment.showOnMap') }}
                            </button>
                        </div>
                    </div>

                    <!-- Confirmation Time -->
                    <div class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="timer-pause" size="lg" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ isTransactionConfirmed ? $t('payment.confirmedAt') : $t('payment.timeLeftToConfirm') }}
                            </div>
                            <span v-if="isTransactionConfirmed" class="text-ex-gray5 dark:text-dark-ex-black4 font-medium font-mono">
                                {{ confirmationCompletionTime }}
                            </span>
                            <span v-else class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ timeLeftToConfirm }}
                            </span>
                        </div>
                    </div>

                    <!-- Shipping Details -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="truck-tick" size="lg" />
                            </div>
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 font-medium">
                                {{ $t('payment.shippingPost') }}
                            </span>
                        </div>

                        <!-- Shipping Provider -->
                        <div class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ $t('payment.shippingDelivery') }}
                            </span>
                            <div class="flex items-center gap-2">
                                <img v-if="transaction.shipping_company?.image"
                                     :src="`/storage/${transaction.shipping_company.image}`"
                                     :alt="transaction.shipping_company.name"
                                     class="w-6 h-6 object-contain">
                                <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                    {{ transaction.shippingCompanyName || transaction.shipping_company?.name || 'Omniva' }}
                                    <span v-if="transaction.shipping_package_size?.name" class="text-ex-info dark:text-dark-ex-info">
                                        ({{ transaction.shipping_package_size.name }})
                                    </span>
                                </span>
                            </div>
                        </div>

                        <!-- Delivery Time -->
                        <div class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ $t('payment.deliveryTimeToPost') }}
                            </span>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ deliveryTimeToPost }}
                            </span>
                        </div>

                        <!-- Shipping Cost Responsibility -->
                        <div class="flex items-center justify-between border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ $t('payment.shippingCostQuestion') }}
                            </span>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ shippingCostPayer === 'buyer' ? $t('payment.buyer') : $t('payment.seller') }}
                                {{ isCurrentUserPayingShipping ? ` (${$t('payment.me')})` : '' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service Details Section (Only for Service Transactions) -->
            <div v-if="isServiceTransaction" class="bg-ex-gray1 dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon name="setting-2" size="lg" />
                    </div>
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                        {{ $t('payment.serviceDetails') }}
                    </span>
                </div>

                <!-- divider -->
                <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>

                <div class="space-y-4">
                    <!-- Service Description -->
                    <div v-if="transaction.service_details" class="flex items-start gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="document-text" size="lg" />
                        </div>
                        <div class="flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">
                                {{ $t('payment.serviceDescription') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-dark-ex-black4 text-sm">
                                {{ transaction.service_details }}
                            </div>
                        </div>
                    </div>

                    <!-- Service Start Date -->
                    <div v-if="transaction.service_start_date" class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="timer" size="lg" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ $t('payment.serviceStartDate') }}
                            </div>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ new Date(transaction.service_start_date).toLocaleDateString() }}
                            </span>
                        </div>
                    </div>

                    <!-- Service Deadline -->
                    <div v-if="transaction.service_deadline" class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="timer" size="lg" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ $t('payment.serviceDeadline') }}
                            </div>
                            <span class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ new Date(transaction.service_deadline).toLocaleDateString() }}
                            </span>
                        </div>
                    </div>

                    <!-- Confirmation Time -->
                    <div class="flex items-center gap-3 border border-ex-gray3 dark:border-dark-ex-gray3 p-2 rounded-2xl">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="timer-pause" size="lg" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ isTransactionConfirmed ? $t('payment.confirmedAt') : $t('payment.timeLeftToConfirm') }}
                            </div>
                            <span v-if="isTransactionConfirmed" class="text-ex-gray5 dark:text-dark-ex-black4 font-medium font-mono">
                                {{ confirmationCompletionTime }}
                            </span>
                            <span v-else class="text-ex-gray5 dark:text-dark-ex-black4 font-medium">
                                {{ timeLeftToConfirm }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Continue to Pay Button -->
            <div class="mt-6">
                <button
                    @click="openPaymentModal"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-4 px-6 rounded-xl hover:bg-ex-success/90 transition-all duration-200"
                >
                    {{ $t('payment.continueToPay') }}
                </button>
            </div>
        </div>
    </ProfileLayoutWithTabs>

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
                    {{ parcelMachine.name }}
                </h3>
                <p class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                    {{ parcelMachine.address }}<br>
                    {{ parcelMachine.city }}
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
</template>
