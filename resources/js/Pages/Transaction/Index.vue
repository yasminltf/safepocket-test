<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import TransactionBlock from '@/Components/Transaction/TransactionBlock.vue';
import NewTransactionButton from '@/Components/NewTransactionButton.vue';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
const transactions = ref([
    {
        id: 501213,
        type: 'buy',
        status: 'waiting_payment',
        user: {
            name: 'Navidmj',
            phone: '+989336670092',
            avatar: '/path-to-avatar.jpg'
        },
        product: {
            name: 'MacBook Air 13-Inch With M2 Chip',
            category: 'Laptop',
            url: 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...'
        },
        price: '999.00'
    },
    {
        id: 501213,
        type: 'buy',
        status: 'successful',
        user: {
            name: 'Navidmj',
            phone: '+989336670092',
            avatar: '/path-to-avatar.jpg'
        },
        product: {
            name: 'MacBook Air 13-Inch With M2 Chip',
            category: 'Laptop',
            url: 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...'
        },
        price: '999.00'
    }
]);

const getStatusClass = (status) => {
    switch (status) {
        case 'successful':
            return 'text-ex-success';
        case 'waiting_payment':
            return 'text-ex-warning';
        case 'canceled':
            return 'text-ex-error';
        default:
            return 'text-ex-gray4';
    }
};

const getStatusIcon = (status) => {
    switch (status) {
        case 'successful':
            return 'tick-circle';
        case 'waiting_payment':
            return 'timer';
        case 'canceled':
            return 'close-circle';
        default:
            return 'info-circle';
    }
};
</script>

<template>
    <AppLayout>
        <!-- Header -->
        <div
            class="flex items-center justify-between mt-12 px-6 pb-6 pt-4 bg-ex-black dark:bg-dark-ex-white border-b dark:border-dark-ex-gray2 border-ex-black">
            <h1 class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl">{{ $t('transaction.title') }}</h1>
            <Link :href="route('transaction.create')">
                <NewTransactionButton icon="Plus-3" width="w-full sm:w-[300px]">
                    {{ $t('transaction.newTransaction') }}
                </NewTransactionButton>
            </Link>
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
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="space-y-4">
                <TransactionBlock v-for="transaction in transactions" :key="transaction.id"
                    :transaction="transaction" />
            </div>
        </div>
    </AppLayout>
</template>