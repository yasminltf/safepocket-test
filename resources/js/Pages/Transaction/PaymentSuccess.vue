<script setup>
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    paymentAmount: {
        type: Number,
        required: true
    }
});

const formattedAmount = computed(() => {
    return `$${props.paymentAmount.toFixed(2)}`;
});

const transactionDate = computed(() => {
    const date = props.transaction.created_at ? new Date(props.transaction.created_at) : new Date();
    return new Intl.DateTimeFormat('en-US', { 
        month: 'long', 
        day: 'numeric', 
        year: 'numeric',
    }).format(date) + ' - ' + new Intl.DateTimeFormat('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    }).format(date);
});

const transactionCreatedAtRelative = computed(() => {
    // This should ideally use a date library for proper relative time.
    // For now, we'll just display a formatted date/time.
    if (!props.transaction.created_at) return 'Yesterday, 16:50'; // Fallback for display
    return new Date(props.transaction.created_at).toLocaleDateString('en-US', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
});
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 relative overflow-hidden h-screen">
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="height: 60%; width: 60%;"></div>
                <div class="gradient-circle red" style="left: 40%; height: 20%; width: 20%;"></div>
            </div>
            
            <div class="relative z-10 h-full flex flex-col">
                <!-- Header -->
                <div class="p-6">
                    <div class="flex items-center gap-4">
                        <Link :href="route('dashboard')" class="text-ex-white dark:text-dark-ex-black">
                            <Icon name="arrow-left" size="xl" />
                        </Link>
                        <h1 class="text-ex-white dark:text-dark-ex-black font-bold text-xl">
                            {{ $t('common.home') }}
                        </h1>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="flex-grow p-6 flex items-center overflow-y-auto">
                    <div class="max-w-md mx-auto space-y-6 w-full">
                        
                        <!-- Success Icon -->
                        <div class="flex justify-center mb-8">
                            <img src="/images/check.svg" alt="Money" class="w-32 h-32">
                        </div>

                        <!-- Success Message -->
                        <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-4 text-center">
                            <h2 class="text-ex-success text-2xl font-bold">
                                {{ $t('payment.paymentWasSuccessful') }}
                            </h2>
                            <p class="text-ex-gray4 dark:text-dark-ex-gray4 mt-2">
                                {{ $t('payment.paymentSuccessDetail', { amount: formattedAmount }) }}
                            </p>
                        </div>

                        <!-- Transaction Details Card -->
                        <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-6">
                            <!-- Transaction Details Header -->
                            <Link :href="route('transaction.show', { id: transaction.id })" class="flex items-center gap-3 mb-6">
                                <div class="">
                                    <Icon name="box-tick" size="xl" class="text-ex-white dark:text-dark-ex-black" />
                                </div>
                                <div class="flex items-center justify-between flex-1">
                                    <span class="text-ex-white dark:text-dark-ex-black font-semibold text-lg">
                                        {{ $t('payment.transactionDetails') }}
                                    </span>
                                    <!-- <Icon name="arrow-right" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" /> -->
                                </div>
                            </Link>

                            <!-- Product Info -->
                            <div class="space-y-4">
                                <div>
                                    <h3 class="text-ex-white dark:text-dark-ex-black font-bold text-xl mb-2">
                                        {{ transaction.product?.name || 'MacBook Air 13-Inch With M2 Chip' }}
                                    </h3>
                                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm mb-4">
                                        {{ transactionCreatedAtRelative }}
                                    </p>
                                    
                                    <div class="flex items-center gap-4 mb-6">
                                        <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 px-3 py-1 rounded-xl">
                                            <span class="text-ex-white dark:text-dark-ex-black1 text-sm font-medium">
                                                {{ transaction.product?.category?.name || 'Laptop' }}
                                            </span>
                                        </div>
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm truncate">
                                            {{ transaction.product?.url || 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Payment Details -->
                                <div class="space-y-3 pt-4 border-t border-ex-gray2 dark:border-dark-ex-gray2">
                                    <!-- Amount -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.amount') }}:</span>
                                        <span class="text-ex-white dark:text-dark-ex-black font-bold text-lg">
                                            {{ formattedAmount }}
                                        </span>
                                    </div>

                                    <!-- Date -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.date') }}:</span>
                                        <span class="text-ex-white dark:text-dark-ex-black font-semibold">
                                            {{ transactionDate }}
                                        </span>
                                    </div>

                                    <!-- Product -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.product') }}:</span>
                                        <span class="text-ex-white dark:text-dark-ex-black font-semibold">
                                            {{ transaction.product?.name || 'MacBook Air 13-Inch With M2 Chip' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4">
                            <!-- Share Button -->
                            <button class="flex-1 bg-transparent border-2 border-ex-success text-ex-success font-semibold py-4 px-6 rounded-xl hover:bg-ex-success hover:text-white transition-all duration-200">
                                {{ $t('payment.share') }}
                            </button>
                            
                            <!-- Download Button -->
                            <button class="flex-1 bg-ex-black dark:bg-dark-ex-white text-ex-white dark:text-dark-ex-black font-semibold py-4 px-6 rounded-xl hover:bg-ex-black/90 dark:hover:bg-dark-ex-white/90 transition-all duration-200">
                                {{ $t('payment.download') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.animated-gradients {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 0;
}

.gradient-circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    animation: move 15s infinite alternate;
}

.gradient-circle.blue {
    background-color: #3b82f6;
    top: 10%;
    left: 5%;
    width: 30%;
    height: 30%;
    animation-duration: 20s;
}

.gradient-circle.green {
    background-color: #10b981;
    bottom: 10%;
    right: 5%;
    width: 40%;
    height: 40%;
    animation-duration: 25s;
}

.gradient-circle.red {
    background-color: #ef4444;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 20%;
    height: 20%;
    animation-duration: 18s;
}

@keyframes move {
    0% {
        transform: translateY(0) translateX(0) scale(1);
    }
    50% {
        transform: translateY(20px) translateX(10px) scale(1.1);
    }
    100% {
        transform: translateY(0) translateX(0) scale(1);
    }
}
</style> 