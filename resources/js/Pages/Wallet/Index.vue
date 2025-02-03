<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import FilterModal from '@/Components/Modals/FilterModal.vue';
import PageHeader from '@/Components/PageHeader.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const balance = '450.00';
const showFilters = ref(false);

const handleFilter = (filters) => {
    // TODO: Implement filter logic
    console.log('Filters:', filters);
};

const pendingTransactions = [
    {
        id: 1,
        name: 'Arsin',
        phone: '+989336670092',
        date: '2024 29 December 21:54',
        amount: '450',
        type: 'deposit'
    },
    {
        id: 2,
        name: 'Arash',
        phone: '+989336670092',
        date: '2024 29 December 21:54',
        amount: '360',
        type: 'withdraw'
    }
];

const completedTransactions = [
    {
        id: 3,
        name: 'Ariyan',
        phone: '+989336670092',
        date: '2024 29 December 21:54',
        amount: '650',
        type: 'deposit'
    },
    {
        id: 4,
        name: 'Arash',
        phone: '+989336670092',
        date: '2024 29 December 21:54',
        amount: '999',
        type: 'withdraw'
    }
];

const toggleFilters = () => {
    showFilters.value = !showFilters.value;
};
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="$t('wallet.index.title')"
            :is-menu-collapsed="isCollapsed"
            @toggle-menu="toggleMenu"
        />

        <div class="p-6 pt-28 bg-ex-gray0 dark:bg-ex-black4 min-h-screen">
            <!-- Balance Card -->
            <div class="flex flex-col justify-center items-center bg-white dark:bg-dark-ex-white rounded-3xl p-6 mb-6 relative overflow-hidden">
                <div class="animated-gradients opacity-10">
                    <div class="gradient-circle blue"></div>
                    <div class="gradient-circle green"></div>
                    <div class="gradient-circle red"></div>
                </div>
                <div class="relative z-10">
                    <h1 class="text-4xl text-ex-success font-bold">{{ $t('currency.euro') }}{{ balance }}</h1>
                    <div class="flex items-center text-ex-black1 dark:text-ex-white mt-2 mb-6">
                        <div class="text-ex-gray4 mt-1">
                            <Icon name="Wallet" size="2xl" class="mr-2" />
                        </div>
                        <p>{{ $t('wallet.index.availableBalance') }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <button class="bg-white dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 text-ex-error py-2 px-4 rounded-xl flex items-center justify-center">
                            <Icon name="Arrow---Up" size="xl" class="mr-auto text-ex-error dark:text-white" />
                            <span class="ml-2">{{ $t('wallet.index.withdraw') }}</span>
                        </button>
                        <button class="bg-ex-success dark:bg-ex-success text-white py-2 px-4 rounded-xl flex items-center justify-center">
                            <Link :href="route('wallet.deposit')" class="flex items-center text-ex-white w-full">
                                <span>{{ $t('wallet.index.deposit') }}</span>
                                <Icon name="Arrow---Down" size="xl" class="ml-2 text-white" />
                            </Link>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Transactions Section -->
            <div class="bg-white dark:bg-dark-ex-white rounded-3xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex flex-row items-center justify-between w-full">
                        <div class="flex items-center">
                            <div class="text-ex-gray4 dark:text-ex-gray4">
                                <Icon name="Arrow---Up" size="xl" />
                            </div>
                            <div class="text-ex-black0 dark:text-ex-black0 mt-1">
                                <Icon name="Arrow---Down" size="xl" class="ml-[-9px]" />
                            </div>
                        </div>
                        <h2 class="text-ex-black1 dark:text-white text-lg">{{ $t('wallet.index.allTransactions') }}</h2>
                        <div class="text-ex-gray5 dark:text-ex-gray5">
                            <Icon @click="toggleFilters" name="Filter-21" size="xl" class="ml-2" />
                        </div>
                    </div>
                </div>

                <!-- Pending Transactions -->
                <div class="mb-6">
                    <h3 class="text-ex-warning mb-4">{{ $t('wallet.index.pendingTransactions') }}</h3>
                    <div class="space-y-3">
                        <div v-for="tx in pendingTransactions" :key="tx.id" 
                             class="bg-ex-gray1 dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 p-4 rounded-2xl flex items-center">
                            <span class="mr-4">
                                <div v-if="tx.type === 'deposit'" class="text-ex-warning">
                                    <Icon name="Arrow---Down" size="xl" />
                                </div>
                                <div v-else class="text-ex-warning">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                            </span>
                            <div class="flex-1">
                                <div class="text-ex-black1 dark:text-ex-gray1">{{ tx.name }} {{ tx.phone }}</div>
                                <div class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ tx.date }}</div>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-ex-gray5 dark:text-ex-gray5">
                                    {{ tx.type === 'deposit' ? '+' : '-' }} {{ $t('currency.euro') }}{{ tx.amount }}
                                </span>
                                <span class="text-ex-warning">{{ $t('wallet.index.pending') }}</span>
                            </div>                        
                        </div>
                    </div>
                </div>

                <!-- Completed Transactions -->
                <div>
                    <h3 class="text-ex-black1 dark:text-white mb-4">{{ $t('wallet.index.completedTransactions') }}</h3>
                    <div class="space-y-3">
                        <div v-for="tx in completedTransactions" :key="tx.id" 
                             class="bg-ex-gray1 dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 p-4 rounded-2xl flex items-center">
                            <span class="mr-4">
                                <div v-if="tx.type === 'deposit'" class="text-ex-success">
                                    <Icon name="Arrow---Down" size="xl" />
                                </div>
                                <div v-else class="text-ex-error">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                            </span>
                            <div class="flex-1">
                                <div class="text-ex-black1 dark:text-ex-gray1">{{ tx.name }} {{ tx.phone }}</div>
                                <div class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ tx.date }}</div>
                            </div>
                            <div class="text-ex-gray1">
                                {{ tx.type === 'deposit' ? '+' : '-' }} {{ $t('currency.euro') }}{{ tx.amount }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <FilterModal
            :show="showFilters"
            @update:show="showFilters = $event"
            @filter="handleFilter"
        />
    </AppLayout>
</template>

<style scoped>
.wallet-container {
    padding: 20px;
    background-color: #1a1a1a;
    min-height: 100vh;
    color: white;
}

.wallet-title {
    font-size: 24px;
    margin-bottom: 20px;
}

.balance-card {
    background-color: #242424;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
}

.balance {
    color: #2ecc71;
    font-size: 36px;
    margin-bottom: 5px;
}

.balance-label {
    color: #888;
    margin-bottom: 20px;
}

.action-buttons {
    display: flex;
    gap: 15px;
}

.withdraw-btn, .deposit-btn {
    flex: 1;
    padding: 15px;
    border-radius: 10px;
    border: none;
    font-size: 16px;
    cursor: pointer;
}

.withdraw-btn {
    background-color: #2c2c2c;
    color: #ff4757;
}

.deposit-btn {
    background-color: #2ecc71;
    color: white;
}

.transactions-container {
    background-color: #242424;
    border-radius: 15px;
    padding: 20px;
}

.transactions-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-title {
    color: #f1c40f;
    margin: 20px 0;
    font-size: 16px;
}

.transaction-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background-color: #2c2c2c;
    border-radius: 10px;
    margin-bottom: 10px;
}

.tx-icon {
    margin-right: 15px;
}

.tx-details {
    flex: 1;
}

.tx-date {
    color: #888;
    font-size: 14px;
}

.tx-amount {
    margin-right: 15px;
}

.tx-amount.deposit {
    color: #2ecc71;
}

.tx-amount.withdraw {
    color: #ff4757;
}

.tx-status {
    color: #f1c40f;
}
</style>