<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import TransactionBlock from '@/Components/Transaction/TransactionBlock.vue';
import NewTransactionButton from '@/Components/NewTransactionButton.vue';
import CreateTransactionModal from '@/Components/CreateTransactionModal.vue';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    canCreateTransaction: Boolean,
    transactions: Array,
});

const transactions = ref(props.transactions || []);

const getStatusClass = (status) => {
    switch (status) {
        case 'successful':
        case 'delivered':
            return 'text-ex-success';
        case 'waiting_payment':
        case 'pending_join':
        case 'shipped':
            return 'text-ex-warning';
        case 'canceled':
        case 'expired':
        case 'refunded':
            return 'text-ex-error';
        case 'dispute':
            return 'text-orange-500';
        default:
            return 'text-ex-gray4';
    }
};

const getStatusIcon = (status) => {
    switch (status) {
        case 'successful':
        case 'delivered':
            return 'tick-circle';
        case 'waiting_payment':
        case 'pending_join':
            return 'timer';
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

const showCreateTransactionModal = ref(false);

const closeCreateTransactionModal = () => {
    showCreateTransactionModal.value = false;
};
</script>

<template>
    <AppLayout>
        <CreateTransactionModal 
            :show="showCreateTransactionModal"
            @close="closeCreateTransactionModal"
        />
        <!-- Header -->
        <div
            class="flex items-center justify-between mt-12 px-6 pb-6 pt-4 bg-ex-black dark:bg-dark-ex-white border-b dark:border-dark-ex-gray2 border-ex-black">
            <h1 class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl">{{ $t('transaction.title') }}</h1>
            <Link v-if="canCreateTransaction" :href="route('transaction.create')">
                <NewTransactionButton icon="Plus-3" width="w-full sm:w-[300px]">
                    {{ $t('transaction.newTransaction') }}
                </NewTransactionButton>
            </Link>
            <NewTransactionButton 
                v-if="!canCreateTransaction"
                @click="showCreateTransactionModal = true"
                icon="Plus-3"
                width="w-full sm:w-[300px]"
            >
                {{ $t('dashboard.transactions.createNew') }}
            </NewTransactionButton>

        </div>

        <!-- Search Section -->
        <div class="bg-ex-black dark:bg-dark-ex-white px-6 py-6">
            <div class="flex items-center gap-4">
                <TextInput :placeholder="$t('transaction.search')" :label="$t('transaction.search')" icon="Search-3" icon-size="xl" class="flex-1" />
                <div class="border border-ex-gray2 dark:border-dark-ex-gray2 p-3 rounded-xl"
                    :title="$t('transaction.filter')">
                    <Icon name="Filter" size="xl" class="text-ex-black1 dark:text-dark-ex-black4" />
                </div>
            </div>
        </div>

        <!-- Transactions List -->
        <div v-if="transactions.length > 0" class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="space-y-4">
                <TransactionBlock v-for="transaction in transactions" :key="transaction.id"
                    :transaction="transaction" />
            </div>
        </div>
        <div v-else class="p-4 flex flex-col gap-4 items-center justify-center text-ex-gray5 rounded-xl">
                        <p>{{ $t('dashboard.transactions.noTransactions') }}</p>
                        <i>
                            <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M75 150C116.421 150 150 116.421 150 75C150 33.5786 116.421 0 75 0C33.5786 0 0 33.5786 0 75C0 116.421 33.5786 150 75 150Z" fill="#6184FF" fill-opacity="0.1"/>
                                <path d="M120 150H30V53C34.242 52.9952 38.3089 51.308 41.3084 48.3085C44.308 45.3089 45.9952 41.242 46 37H104C103.996 39.1014 104.408 41.1828 105.213 43.1238C106.018 45.0648 107.2 46.8268 108.691 48.308C110.172 49.7991 111.934 50.9816 113.875 51.787C115.817 52.5924 117.898 53.0047 120 53V150Z" fill="#1A1A1A"/>
                                <path d="M75 102C88.2548 102 99 91.2548 99 78C99 64.7452 88.2548 54 75 54C61.7452 54 51 64.7452 51 78C51 91.2548 61.7452 102 75 102Z" fill="#6184FF"/>
                                <path d="M83.4853 89.3139L75 80.8286L66.5147 89.3139L63.6863 86.4854L72.1716 78.0002L63.6863 69.5149L66.5147 66.6865L75 75.1717L83.4853 66.6865L86.3137 69.5149L77.8284 78.0002L86.3137 86.4854L83.4853 89.3139Z" fill="#1A1A1A"/>
                                <path d="M88 108H62C60.3431 108 59 109.343 59 111C59 112.657 60.3431 114 62 114H88C89.6569 114 91 112.657 91 111C91 109.343 89.6569 108 88 108Z" fill="#6184FF"/>
                                <path d="M97 120H53C51.3431 120 50 121.343 50 123C50 124.657 51.3431 126 53 126H97C98.6569 126 100 124.657 100 123C100 121.343 98.6569 120 97 120Z" fill="#6184FF"/>
                            </svg>
                        </i>
                    </div>
    </AppLayout>
</template>