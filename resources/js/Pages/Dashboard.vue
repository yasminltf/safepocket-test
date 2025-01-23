<script setup>
import { ref, inject } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import Icon from '@/Components/Icon.vue';

const isCollapsed = inject('isCollapsed');

const transactionStats = {
    total: 16,
    successful: 13,
    pending: 2,
    canceled: 1
};

const transactions = [
    {
        id: '501213',
        type: 'Buy',
        requestTo: 'Navidmj',
        phone: '+989336670092',
        amount: 999.00,
        product: 'MacBook Air 13-Inch With M2 Chip',
        category: 'Laptop',
        url: 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13-Inch-M2',
        status: 'Successful',
        avatar: '/path/to/avatar.jpg',
        steps: [
            {
                id: 1,
                title: 'Confirmation',
                status: 'Successful',
                time: '16:50'
            },
            {
                id: 2,
                title: 'Buyer Payment',
                status: 'Successful',
                time: '16:50'
            },
            {
                id: 3,
                title: 'Seller Send',
                status: 'Successful',
                time: '16:50'
            },
            {
                id: 4,
                title: 'Buyer Received',
                status: 'Successful',
                time: '16:50'
            }
        ]
    },
    {
        id: '501213',
        type: 'Buy',
        requestTo: 'Navidmj',
        phone: '+989336670092',
        amount: 999.00,
        product: 'MacBook Air 13-Inch With M2 Chip',
        category: 'Laptop',
        url: 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13-Inch-M2',
        status: 'Successful',
        avatar: '/path/to/avatar.jpg'
    },
    {
        id: '501213',
        type: 'Buy',
        requestTo: 'Navidmj',
        phone: '+989336670092',
        amount: 999.00,
        product: 'MacBook Air 13-Inch With M2 Chip',
        category: 'Laptop',
        url: 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13-Inch-M2',
        status: 'Successful',
        avatar: '/path/to/avatar.jpg'
    }
];

const expandedTransactions = ref(new Set());
const expandedSteps = ref(new Set());

const toggleTransaction = (id) => {
    if (expandedTransactions.value.has(id)) {
        expandedTransactions.value.delete(id);
        // Close all steps when transaction is collapsed
        transactions.find(t => t.id === id)?.steps.forEach(step => {
            expandedSteps.value.delete(`${id}-${step.id}`);
        });
    } else {
        expandedTransactions.value.add(id);
    }
};

const toggleStep = (transactionId, stepId) => {
    const stepKey = `${transactionId}-${stepId}`;
    if (expandedSteps.value.has(stepKey)) {
        expandedSteps.value.delete(stepKey);
    } else {
        expandedSteps.value.add(stepKey);
    }
};

const isStepExpanded = (transactionId, stepId) => {
    return expandedSteps.value.has(`${transactionId}-${stepId}`);
};
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Home"
            :is-menu-collapsed="isCollapsed"
            @toggle-menu="toggleMenu"
        />

        <div class="p-6 pt-28 space-y-6">
            <!-- Transaction Progress Section -->
            <div class="bg-ex-black2 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-ex-black3 flex items-center justify-center">
                            <Icon name="handshake" class="w-6 h-6 text-ex-white" />
                        </div>
                        <div class="flex items-baseline gap-3">
                            <span class="text-4xl font-bold text-ex-white">{{ transactionStats.total }}</span>
                            <span class="text-xl text-ex-white">Transactions</span>
                        </div>
                    </div>
                    <a href="#" class="text-ex-gray0 hover:text-ex-white transition-colors">See Details</a>
                </div>

                <div class="flex h-2 rounded-full overflow-hidden mb-6">
                    <div class="bg-green-500" :style="{ width: (transactionStats.successful / transactionStats.total * 100) + '%' }"></div>
                    <div class="bg-yellow-500" :style="{ width: (transactionStats.pending / transactionStats.total * 100) + '%' }"></div>
                    <div class="bg-red-500" :style="{ width: (transactionStats.canceled / transactionStats.total * 100) + '%' }"></div>
                </div>

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-500"></div>
                        <span class="text-ex-white">{{ transactionStats.successful }} Successfully</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                        <span class="text-ex-white">{{ transactionStats.pending }} Pending</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-red-500"></div>
                        <span class="text-ex-white">{{ transactionStats.canceled }} Canceled</span>
                    </div>
                </div>

                <button class="w-full py-4 px-6 bg-gradient-to-r from-purple-600 to-blue-500 text-ex-white rounded-xl font-medium flex items-center justify-center gap-2">
                    <Icon name="plus" class="w-6 h-6" />
                    Create New Transaction
                </button>
            </div>

            <!-- Balance Card -->
            <div class="bg-ex-black2 rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center">
                            <Icon name="Wallet-3" size="2xl" class="w-6 h-6 text-ex-white" />
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl text-ex-white">My Wallet</span>
                            <span class="text-ex-gray0">Balance</span>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-ex-white">$450.00</div>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="bg-ex-black2 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-ex-black3 flex items-center justify-center">
                            <Icon name="history" class="w-6 h-6 text-ex-white" />
                        </div>
                        <span class="text-xl text-ex-white">Transaction History</span>
                    </div>
                    <a href="#" class="text-ex-gray0 hover:text-ex-white transition-colors">See Details</a>
                </div>

                <div class="space-y-4">
                    <div v-for="tx in transactions" :key="tx.id" class="bg-ex-black3 rounded-xl overflow-hidden">
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <img :src="tx.avatar" :alt="tx.requestTo" class="w-12 h-12 rounded-xl object-cover">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-blue-500">{{ tx.type }}</span>
                                            <span class="text-ex-white">Request To {{ tx.requestTo }}</span>
                                        </div>
                                        <div class="text-ex-gray0">{{ tx.phone }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-2xl font-bold text-ex-white">${{ tx.amount.toFixed(2) }}</span>
                                    <button class="p-2 hover:bg-ex-black2 rounded-xl">
                                        <Icon name="More-Square-3" size="2xl" class="w-6 h-6 text-ex-gray0" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="px-4 pb-4 border-t border-ex-black2">
                            <div class="flex items-end justify-between py-3">
                                <div>
                                    <h3 class="text-lg text-ex-white mb-1">{{ tx.product }}</h3>
                                    <div class="text-sm text-ex-gray0">ID: {{ tx.id }}</div>
                                    <div class="mt-4 flex items-center gap-1">
                                        <Icon name="Tick-Square-3" size="3xl" class="text-ex-success" />
                                        <span class="text-ex-success">Successful</span>
                                    </div>
                                </div>
                                <button @click="toggleTransaction(tx.id)"
                                        class="p-2 hover:bg-ex-black2 rounded-xl transition-transform"
                                        :class="{ 'rotate-180': expandedTransactions.has(tx.id) }">
                                    <Icon name="Arrow---Down-3" size="2xl" class="w-5 h-5 text-ex-gray0" />
                                </button>
                            </div>

                            <div v-if="expandedTransactions.has(tx.id)" class="pt-2">
                                <div class="flex gap-4 mb-4">
                                    <span class="px-3 py-1 bg-ex-black2 rounded-lg text-ex-gray0 text-sm">{{ tx.category }}</span>
                                    <a :href="tx.url" class="text-ex-gray0 text-sm hover:text-ex-white truncate">{{ tx.url }}</a>
                                </div>

                                <div class="space-y-2">
                                    <div v-for="step in tx.steps" :key="step.id"
                                         class="bg-ex-black2 rounded-xl overflow-hidden">
                                        <div class="flex items-center justify-between p-4">
                                            <div class="flex items-center gap-3">
                                                <Icon name="check-circle" class="text-green-500" />
                                                <span class="text-ex-white">{{ step.title }}</span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="text-ex-gray0">{{ step.time }}</span>
                                                <button @click="toggleStep(tx.id, step.id)"
                                                        class="p-2 hover:bg-ex-black3 rounded-xl transition-transform"
                                                        :class="{ 'rotate-180': isStepExpanded(tx.id, step.id) }">
                                                    <Icon name="Arrow---Down-3" class="w-5 h-5 text-ex-gray0" />
                                                </button>
                                            </div>
                                        </div>
                                        <div v-if="isStepExpanded(tx.id, step.id)"
                                             class="px-4 pb-4 border-t border-ex-black3">
                                            <div class="pt-3">
                                                <p class="text-ex-gray0">Step details will go here...</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
