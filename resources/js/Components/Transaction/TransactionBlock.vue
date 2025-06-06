<script setup>
import Icon from '@/Components/Icon.vue';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    }
});

const isExpanded = ref(false);

const getStatusClass = (status) => {
    switch (status) {
        case 'successful':
        case 'delivered':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'waiting_payment':
        case 'pending_join':
        case 'shipped':
            return 'text-ex-warning dark:text-dark-ex-warning';
        case 'canceled':
        case 'expired':
        case 'refunded':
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
            return 'time-quarter-past';
        case 'shipped':
            return 'truck-time';
        case 'canceled':
        case 'expired':
            return 'close-circle';
        case 'refunded':
            return 'wallet-minus';
        case 'dispute':
            return 'warning-2';
        default:
            return 'info-circle';
    }
};

const toggleExpand = () => {
    isExpanded.value = !isExpanded.value;
};
</script>

<template>
    <div class="bg-ex-black dark:bg-dark-ex-white rounded-xl overflow-hidden">
        <!-- Main Transaction Info -->
        <Link :href="route('transaction.show', transaction.id)" class="block">
            <div class="p-4">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4 border-b border-ex-gray2 dark:border-dark-ex-gray2 pb-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center gap-2 rounded-full overflow-hidden p-[2px] border border-ex-gray2 dark:border-dark-ex-gray3">
                            <img :src="transaction.buyer.avatar" :alt="transaction.buyer.name" class="w-8 h-8 rounded-full">
                            <img :src="transaction.seller.avatar" :alt="transaction.seller.name"
                                class="w-8 h-8 rounded-full ml-[-20px]">
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex">
                                <span class="text-ex-black1 dark:text-dark-ex-black3">
                                    <span class="text-ex-info dark:text-dark-ex-info font-semibold mr-1">
                                        {{ transaction.type === 'buy' ? 'Buy' : 'Sell' }}
                                    </span>
                                    <span class="text-ex-black1 dark:text-dark-ex-black3 mr-1">
                                        {{ $t('transaction.requestTo') }}
                                    </span>
                                    <span class="text-ex-black1 dark:text-dark-ex-black3">
                                        {{ transaction.buyer.name }}
                                    </span>
                                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                        {{ transaction.buyer.phone }}
                                    </div>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-md font-semibold" :class="transaction.status === 'successful' ? 'text-ex-black3 dark:text-dark-ex-black3' : ' text-ex-black1 dark:text-dark-ex-gray4'">
                            {{ $t('currency.euro') }}
                            {{ transaction.price }}
                        </span>
                        <div class="text-ex-black1 dark:text-dark-ex-black1 mt-1">
                            <Icon name="more-square" size="xl" />
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                            {{ transaction.product.name }}
                        </div>
                        <div class="text-xs font-semibold text-ex-gray4 dark:text-dark-ex-gray5">
                            ID: {{ transaction.id }}
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div
                            class="bg-ex-gray1 dark:bg-dark-ex-gray2 px-2 rounded-xl text-ex-black1 dark:text-dark-ex-black1">
                            {{ transaction.product.category }}
                        </div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ transaction.product.url }}
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="flex items-center justify-between mt-4 border-t border-ex-gray2 dark:border-dark-ex-gray2 pt-4">
                    <div class="flex items-center gap-2" :class="getStatusClass(transaction.status)">
                        <Icon :name="getStatusIcon(transaction.status)" size="xl" />
                        <span class="font-semibold">
                            {{ $t(`transaction.status.${transaction.status === 'waiting_payment' ? 'waitingPayment' :
                                transaction.status}`) }}
                        </span>
                    </div>
                    <button @click.stop.prevent="toggleExpand"
                        class="text-ex-black1 dark:text-dark-ex-black3 transform transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded }">
                        <Icon name="arrow-down" size="xl" />
                    </button>
                </div>
            </div>
        </Link>

        <!-- Expandable Steps Section -->
        <div class="overflow-hidden transition-all duration-200"
            :class="{ 'h-0': !isExpanded, 'border-t border-ex-gray2 dark:border-dark-ex-gray2': isExpanded }">
            <div class="p-4 relative">
                <!-- Vertical Line -->
                <div class="absolute left-8 top-0 bottom-0 w-px bg-ex-gray4 dark:bg-dark-ex-gray4 opacity-20"></div>

                <!-- Steps -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-4 h-4 rounded-full bg-ex-success flex-shrink-0">
                            <Icon name="tick-circle" size="xl" class="text-ex-success" />
                        </div>
                        <div class="flex items-center justify-between flex-1">
                            <span class="text-ex-success font-semibold">{{ $t('chat.steps.confirmation') }}</span>
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5">16:50</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-4 h-4 rounded-full bg-ex-warning flex-shrink-0"></div>
                        <div class="flex items-center justify-between flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-ex-warning font-semibold">{{ $t('chat.steps.buyerPayment') }}</span>
                                <Icon name="timer" size="xl" class="text-ex-warning" />
                            </div>
                            <span class="text-ex-warning">16:50</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div
                            class="w-4 h-4 rounded-full border-2 border-ex-gray4 dark:border-dark-ex-gray4 flex-shrink-0">
                        </div>
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4 font-semibold">{{ $t('chat.steps.sellerSend')
                            }}</span>
                    </div>

                    <div class="flex items-center gap-4">
                        <div
                            class="w-4 h-4 rounded-full border-2 border-ex-gray4 dark:border-dark-ex-gray4 flex-shrink-0">
                        </div>
                        <span class="text-ex-gray4 dark:text-dark-ex-gray4 font-semibold">{{
                            $t('chat.steps.buyerReceive') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>