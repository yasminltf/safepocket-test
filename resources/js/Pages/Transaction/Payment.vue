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
    return parseFloat(props.transaction.price || 999.00);
});

const shippingCost = computed(() => {
    return parseFloat(props.transaction.shippingCost || 3.20);
});

const fee = computed(() => {
    return parseFloat(props.transaction.fee || 4.00);
});

const totalAmount = computed(() => {
    return productPrice.value + shippingCost.value + fee.value;
});

const timeLeftToConfirm = computed(() => {
    // This should come from backend calculation
    return '4h';
});

const deliveryTimeToPost = computed(() => {
    // This should come from backend
    return '2h';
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
                        {{ $t('payment.payment') }}
                    </h1>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="max-w-md mx-auto space-y-6">
                
                <!-- Product Summary Section -->
                <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 p-3 rounded-xl">
                            <Icon name="box" size="xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span class="text-ex-white dark:text-dark-ex-black font-semibold text-lg">
                                {{ $t('payment.productSummary') }}
                            </span>
                            <Icon name="arrow-right" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                        </div>
                    </div>
                </div>

                <!-- Transaction Details -->
                <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-6 space-y-6">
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

                        <!-- Divider -->
                        <hr class="border-ex-gray2 dark:border-dark-ex-gray2">

                        <!-- Total -->
                        <div class="flex items-center justify-between">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.total') }}:</span>
                            <span class="text-ex-info dark:text-dark-ex-info font-bold text-2xl">
                                {{ formatPrice(totalAmount) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Delivery Details Section -->
                <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 p-3 rounded-xl">
                            <Icon name="box" size="xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span class="text-ex-white dark:text-dark-ex-black font-semibold text-lg">
                                {{ $t('payment.deliveryDetails') }}
                            </span>
                            <Icon name="arrow-right" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Delivery Address -->
                        <div class="flex items-start gap-3">
                            <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 p-2 rounded-lg">
                                <Icon name="location" size="lg" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <div>
                                <h4 class="text-ex-white dark:text-dark-ex-black font-semibold mb-1">
                                    {{ $t('payment.deliveryAddress') }}
                                </h4>
                                <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ transaction.delivery_address || 'Estonia-Harju-4996 Jadewood Farms' }}<br>
                                    {{ transaction.delivery_city || 'New Brunswick, Nj 08901' }}
                                </p>
                            </div>
                        </div>

                        <!-- Time Left to Confirm -->
                        <div class="flex items-start gap-3">
                            <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 p-2 rounded-lg">
                                <Icon name="timer" size="lg" class="text-ex-black1 dark:text-dark-ex-black1" />
                            </div>
                            <div class="flex items-center justify-between flex-1">
                                <div>
                                    <h4 class="text-ex-white dark:text-dark-ex-black font-semibold mb-1">
                                        {{ $t('payment.timeLeftToConfirmInvitation') }}
                                    </h4>
                                </div>
                                <span class="text-ex-white dark:text-dark-ex-black font-bold">
                                    {{ timeLeftToConfirm }}
                                </span>
                            </div>
                        </div>

                        <!-- Shipping Details -->
                        <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 rounded-xl p-4 space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="bg-ex-black dark:bg-dark-ex-white p-2 rounded-lg">
                                    <Icon name="truck" size="lg" class="text-ex-white dark:text-dark-ex-black" />
                                </div>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ $t('payment.shippingPost') }}
                                </span>
                            </div>

                            <!-- Shipping Provider -->
                            <div class="flex items-center justify-between">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ $t('payment.shippingDelivery') }}
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ transaction.shipping_company?.name || 'Omniva' }}
                                </span>
                            </div>

                            <!-- Delivery Time -->
                            <div class="flex items-center justify-between">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ $t('payment.deliveryTimeToPost') }}
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ deliveryTimeToPost }}
                                </span>
                            </div>

                            <!-- Shipping Cost Responsibility -->
                            <div class="flex items-center justify-between">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                    {{ $t('payment.shippingCostQuestion') }}
                                </span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ $t('payment.buyer') }} ({{ $t('payment.me') }})
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue to Pay Button -->
                <button 
                    @click="openPaymentModal"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-4 px-6 rounded-xl hover:bg-ex-success/90 transition-all duration-200"
                >
                    {{ $t('payment.continueToPay') }}
                </button>
            </div>
        </div>
    </AppLayout>
</template> 