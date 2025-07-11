<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import PaymentModal from '@/Components/Modals/PaymentModal.vue';
import { router as $inertia } from '@inertiajs/vue3';

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    userWalletBalance: {
        type: Number,
        default: 0
    }
});

const showPaymentModal = ref(false);

const productPrice = computed(() => {
    return props.transaction.paymentBreakdown?.productPrice || parseFloat(props.transaction.price || 999.00);
});

const shippingCost = computed(() => {
    // Only show shipping cost if current user is paying for it
    if (!isCurrentUserPayingShipping.value) {
        return 0;
    }
    return props.transaction.paymentBreakdown?.shippingCost || 0;
});

const fee = computed(() => {
    return props.transaction.paymentBreakdown?.commission || 0;
});

const totalAmount = computed(() => {
    return props.transaction.paymentBreakdown?.total || (productPrice.value + shippingCost.value + fee.value);
});

const timeLeftToConfirm = computed(() => {
    return props.transaction.timeLeftToConfirm || '4h';
});

const deliveryTimeToPost = computed(() => {
    return props.transaction.deliveryTimeToPost || '2h';
});

const shippingCostPayer = computed(() => {
    return props.transaction.shippingCostOn || 'buyer';
});

const isCurrentUserPayingShipping = computed(() => {
    // If current user is buyer and shipping cost is on buyer, or if current user is seller and shipping cost is on seller
    const userType = props.transaction.type; // 'buy' means current user is buyer, 'sell' means current user is seller
    return (userType === 'buy' && shippingCostPayer.value === 'buyer') || 
           (userType === 'sell' && shippingCostPayer.value === 'seller');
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
    $inertia.visit(route('transaction.payment.success'), {
        method: 'post',
        data: {
            transactionId: props.transaction.id,
            amount: paymentData.amount,
            method: paymentData.method
        }
    });
};

const formatPrice = (price) => {
    return `$${price.toFixed(2)}`;
};
</script>

<template>
    <AppLayout>
        <!-- Payment Modal -->
        <PaymentModal
            :show="showPaymentModal"
            :transaction="transaction"
            :user-wallet-balance="userWalletBalance"
            @close="closePaymentModal"
            @payment-success="handlePaymentSuccess"
        />

        <!-- Header -->
        <div class="bg-ex-black dark:bg-dark-ex-white">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <button @click="$router.back()" class="text-ex-white dark:text-dark-ex-black">
                        <Icon name="arrow-left" size="xl" />
                    </button>
                    <h1 class="text-ex-white dark:text-dark-ex-black font-bold text-xl">
                        {{ $t('payment.title') }}
                    </h1>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-black dark:bg-dark-ex-white min-h-screen">
            <div class="max-w-md mx-auto">
                
                <!-- Product Summary Section -->
                <div class="p-6 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="mt-2">
                        <Icon name="box-tick" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                    </div>
                    <div class="flex items-center justify-between flex-1">
                        <span class="text-ex-white dark:text-dark-ex-black font-semibold text-lg">
                            {{ $t('payment.productSummary') }}
                        </span>
                        <!-- <Icon name="arrow-right" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" /> -->
                    </div>
                </div>

                 <!-- divider -->
                 <div class="h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2 mt-6"></div>

                <!-- Transaction Details -->
                <div class="p-6 space-y-6 mt-6">
                    <!-- Product Info -->
                    <div>
                        <h2 class="text-ex-white dark:text-dark-ex-black font-bold text-xl mb-2">
                            {{ transaction.product?.name || 'MacBook Air 13-Inch With M2 Chip' }}
                        </h2>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm mb-4">
                            {{ transaction.created_at || 'Yesterday, 16:50' }}
                        </p>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 px-3 py-1 rounded-xl">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm font-medium">
                                    {{ transaction.product?.category || 'Laptop' }}
                                </span>
                            </div>
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                {{ transaction.product?.url || 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...' }}
                            </span>
                        </div>
                    </div>

                    <!-- Pricing Breakdown -->
                    <div class="space-y-4">
                        <!-- Product Price -->
                        <div class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.price') }}:</span>
                            <span class="text-ex-info dark:text-dark-ex-info font-bold text-xl">
                                {{ formatPrice(productPrice) }}
                            </span>
                        </div>

                        <!-- Shipping Cost -->
                        <div class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.shippingCost') }}:</span>
                            <span class="text-ex-info dark:text-dark-ex-info font-bold text-xl">
                                {{ formatPrice(shippingCost) }}
                            </span>
                        </div>

                        <!-- Fee -->
                        <div class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.fee') }}:</span>
                            <span class="text-ex-info dark:text-dark-ex-info font-bold text-xl">
                                {{ formatPrice(fee) }}
                            </span>
                        </div>

                        <!-- Total -->
                        <div class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.total') }}:</span>
                            <span class="text-ex-info dark:text-dark-ex-info font-bold text-2xl">
                                {{ formatPrice(totalAmount) }}
                            </span>
                        </div>
                    </div>
                </div>
                </div>

                <!-- Delivery Details Section -->
                <div class="mt-3 p-6 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="mt-2">
                            <Icon name="box-tick" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span class="text-ex-white dark:text-dark-ex-black font-semibold text-lg">
                                {{ $t('payment.deliveryDetails') }}
                            </span>
                            <!-- <Icon name="arrow-right" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" /> -->
                        </div>
                    </div>

                    <!-- divider -->
                    <div class="h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2"></div>

                    <div class="space-y-4 mt-6">
                        <!-- Delivery Address -->
                        <div class="flex items-start gap-3">
                            <div class="">
                                <Icon name="map-gps-navigation-03" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <div>
                                <h4 class="text-ex-gray4 dark:text-dark-ex-gray4 font-semibold mb-1">
                                    {{ $t('payment.deliveryAddress') }}
                                </h4>
                                <p class="text-ex-white dark:text-dark-ex-black text-sm">
                                    {{ transaction.delivery_address || 'Estonia-Harju-4996 Jadewood Farms' }}<br>
                                    {{ transaction.delivery_city || 'New Brunswick, Nj 08901' }}
                                </p>
                            </div>
                        </div>

                        <!-- Time Left to Confirm -->
                        <div class="flex items-start gap-3">
                            <div class="">
                                <Icon name="timer-pause" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <div class="flex items-center justify-between flex-1">
                                <div>
                                    <h4 class="text-ex-gray4 dark:text-dark-ex-gray4 font-semibold mb-1">
                                        {{ $t('payment.timeLeftToConfirm') }}
                                    </h4>
                                </div>
                                <span class="text-ex-white dark:text-dark-ex-black font-bold">
                                    {{ timeLeftToConfirm }}
                                </span>
                            </div>
                        </div>

                        <!-- divider -->
                        <div class="h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2"></div>

                        <!-- Shipping Details -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="">
                                    <Icon name="truck-tick" size="2xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                                </div>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ $t('payment.shippingPost') }}
                                </span>
                            </div>

                            <!-- Shipping Provider -->
                            <div class="flex items-center justify-between border border-ex-gray2 dark:border-dark-ex-gray2 p-3 rounded-xl">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ $t('payment.shippingDelivery') }}
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ transaction.shippingCompanyName || transaction.shipping_company?.name || 'Omniva' }}
                                </span>
                            </div>

                            <!-- Delivery Time -->
                            <div class="flex items-center justify-between border border-ex-gray2 dark:border-dark-ex-gray2 p-3 rounded-xl">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ $t('payment.deliveryTimeToPost') }}
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ deliveryTimeToPost }}
                                </span>
                            </div>

                            <!-- Shipping Cost Responsibility -->
                            <div class="flex items-center justify-between border border-ex-gray2 dark:border-dark-ex-gray2 p-3 rounded-xl">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ $t('payment.shippingCostQuestion') }}
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ shippingCostPayer === 'buyer' ? $t('payment.buyer') : $t('payment.seller') }}
                                    {{ isCurrentUserPayingShipping ? `(${$t('payment.me')})` : '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue to Pay Button -->
                <div class="p-6">
                    <button 
                        @click="openPaymentModal"
                        class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-4 px-6 rounded-xl hover:bg-ex-success/90 transition-all duration-200"
                    >
                        {{ $t('payment.continueToPay') }}
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template> 