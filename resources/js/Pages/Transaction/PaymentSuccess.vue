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

const currentDate = computed(() => {
    return new Date().toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
});
</script>

<template>
    <AppLayout>
        <!-- Header -->
        <div class="bg-ex-black dark:bg-dark-ex-white">
            <div class="flex items-center justify-between p-6">
                <div class="flex items-center gap-4">
                    <Link :href="route('transaction.index')" class="text-ex-white dark:text-dark-ex-black">
                        <Icon name="arrow-left" size="xl" />
                    </Link>
                    <h1 class="text-ex-white dark:text-dark-ex-black font-bold text-xl">
                        {{ $t('common.home') }}
                    </h1>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="max-w-md mx-auto space-y-8">
                
                <!-- Success Icon -->
                <div class="flex justify-center mt-12">
                    <div class="w-32 h-32 bg-ex-success rounded-3xl flex items-center justify-center">
                        <Icon name="tick" size="4xl" class="text-white" />
                    </div>
                </div>

                <!-- Success Message -->
                <div class="text-center">
                    <h2 class="text-ex-success text-2xl font-bold mb-4">
                        {{ $t('payment.paymentSuccessful') }}
                    </h2>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4">
                        {{ $t('payment.paymentSuccessMessage', { amount: formattedAmount }) }}
                    </p>
                </div>

                <!-- Transaction Details Card -->
                <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl p-6">
                    <!-- Transaction Details Header -->
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 p-3 rounded-xl">
                            <Icon name="box" size="xl" class="text-ex-black1 dark:text-dark-ex-black1" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span class="text-ex-white dark:text-dark-ex-black font-semibold text-lg">
                                {{ $t('payment.transactionDetails') }}
                            </span>
                            <Icon name="arrow-right" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray4" />
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-ex-white dark:text-dark-ex-black font-bold text-xl mb-2">
                                {{ transaction.product?.name || 'MacBook Air 13-Inch With M2 Chip' }}
                            </h3>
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

                        <!-- Payment Details -->
                        <div class="space-y-3 pt-4 border-t border-ex-gray2 dark:border-dark-ex-gray2">
                            <!-- Amount -->
                            <div class="flex items-center justify-between">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.amount') }}:</span>
                                <span class="text-ex-info dark:text-dark-ex-info font-bold text-xl">
                                    {{ formattedAmount }}
                                </span>
                            </div>

                            <!-- Date -->
                            <div class="flex items-center justify-between">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('payment.date') }}:</span>
                                <span class="text-ex-white dark:text-dark-ex-black font-semibold">
                                    {{ currentDate }}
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

                <!-- Back to Transactions -->
                <div class="text-center pt-8">
                    <Link :href="route('transaction.index')" 
                          class="text-ex-info dark:text-dark-ex-info font-semibold hover:underline">
                        {{ $t('payment.backToTransactions') }}
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template> 