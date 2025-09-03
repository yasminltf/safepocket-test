<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import FilterModal from '@/Components/Modals/FilterModal.vue';
import PageHeader from '@/Components/PageHeader.vue';
import WalletTransactionPopup from '@/Components/Popups/WalletTransactionPopup.vue';
import WithdrawalRequirementsModal from '@/Components/Modals/WithdrawalRequirementsModal.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useToast } from '@/composables/useToast.js';
import axios from 'axios';

const props = defineProps({
    balance: Number,
    transactions: Array,
    canWithdraw: {
        type: Boolean,
        default: false
    }
});

const { showError } = useToast();

const balance = props.balance;

// Tour configuration
const walletTourSteps = [
    {
        key: 'balance',
        selector: '[data-tour="wallet-balance"]',
        position: 'bottom'
    },
    {
        key: 'deposit',
        selector: '[data-tour="deposit-button"]',
        position: 'bottom'
    },
    {
        key: 'withdraw',
        selector: '[data-tour="withdraw-button"]',
        position: 'bottom'
    },
    {
        key: 'transactions',
        selector: '[data-tour="wallet-transactions"]',
        position: 'top'
    }
];
const showFilters = ref(false);
const showTransactionPopup = ref(false);
const showWithdrawalRequirementsModal = ref(false);
const selectedTransaction = ref(null);
const withdrawalRequirements = ref(null);
const isLoadingRequirements = ref(false);

const handleFilter = (filters) => {
    console.log('Filters:', filters);
};

const pendingTransactions = props.transactions.filter(tx => tx.status === 'pending');
const completedTransactions = props.transactions.filter(tx => tx.status === 'completed');

// const pendingTransactions = [
//     {
//         id: 1,
//         name: 'Arsin',
//         phone: '+989336670092',
//         date: '2024 29 December 21:54',
//         amount: '450',
//         type: 'deposit'
//     },
//     {
//         id: 2,
//         name: 'Arash',
//         phone: '+989336670092',
//         date: '2024 29 December 21:54',
//         amount: '360',
//         type: 'withdraw'
//     }
// ];

// const completedTransactions = [
//     {
//         id: 3,
//         name: 'Ariyan',
//         phone: '+989336670092',
//         date: '2024 29 December 21:54',
//         amount: '650',
//         type: 'deposit'
//     },
//     {
//         id: 4,
//         name: 'Arash',
//         phone: '+989336670092',
//         date: '2024 29 December 21:54',
//         amount: '999',
//         type: 'withdraw'
//     }
// ];

const toggleFilters = () => {
    showFilters.value = !showFilters.value;
};

const handleWithdrawClick = async () => {
    if (!props.canWithdraw) {
        // Get detailed withdrawal requirements
        try {
            isLoadingRequirements.value = true;
            const response = await axios.get('/api/withdrawal-requirements');
            withdrawalRequirements.value = response.data.requirements;
            showWithdrawalRequirementsModal.value = true;
        } catch (error) {
            console.error('Error fetching withdrawal requirements:', error);
            showError('Withdrawal requires advanced verification level. Please upgrade your account to withdraw funds.');
        } finally {
            isLoadingRequirements.value = false;
        }
        return;
    }
    // If can withdraw, navigate to withdraw page
    window.location.href = route('wallet.withdraw');
};

const handleTransactionClick = (transaction) => {
    selectedTransaction.value = transaction;
    showTransactionPopup.value = true;
};
</script>

<template>
    <AppLayout>
        <PageHeader 
            :title="$t('wallet.index.title')" 
            :is-menu-collapsed="isCollapsed" 
            :unread-count="$page.props.unreadNotificationsCount || 0"
            @toggle-menu="toggleMenu" 
        />

        <!-- Onboarding Tour -->
        <OnboardingTour
            tour-name="wallet"
            :steps="walletTourSteps"
        />

        <div class="p-4 sm:p-6 pt-24 sm:pt-28 bg-ex-gray0 dark:bg-ex-black4 min-h-screen">
            <!-- Balance Card -->
            <div
                data-tour="wallet-balance"
                class="flex flex-col justify-center items-center bg-white dark:bg-dark-ex-white rounded-3xl p-4 sm:p-6 mb-4 sm:mb-6 relative overflow-hidden">
                <div class="animated-gradients opacity-10">
                    <div class="gradient-circle blue"></div>
                    <div class="gradient-circle green"></div>
                    <div class="gradient-circle red"></div>
                </div>
                <div class="relative z-10">
                    <div class="flex flex-col items-center justify-center">
                        <h1 class="text-3xl sm:text-4xl text-ex-success font-bold">{{ $t('currency.euro') }}{{ balance }}</h1>
                        <div class="flex items-center text-ex-black1 dark:text-ex-white mt-2 mb-4 sm:mb-6">
                            <div class="text-ex-gray4 mt-1">
                                <Icon name="Wallet" size="2xl" class="mr-2" />
                            </div>
                            <p class="text-sm sm:text-base">{{ $t('wallet.index.availableBalance') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div @click="handleWithdrawClick" 
                            data-tour="withdraw-button"
                            :class="[
                                canWithdraw ? 'bg-white dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 text-ex-error cursor-pointer hover:bg-ex-gray1 dark:hover:bg-ex-black2' : 'bg-ex-gray2 dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 text-ex-gray5 cursor-pointer hover:bg-ex-gray3 dark:hover:bg-ex-black1',
                                'py-2 px-3 sm:px-4 rounded-xl flex items-center justify-center transition-colors duration-200',
                                { 'opacity-50 cursor-not-allowed': isLoadingRequirements }
                            ]">
                            <Icon v-if="isLoadingRequirements" name="Loading-3" size="xl" class="mr-auto text-ex-gray5 animate-spin" />
                            <Icon v-else name="Arrow---Up" size="xl" :class="canWithdraw ? 'mr-auto text-ex-error dark:text-white' : 'mr-auto text-ex-gray5'" />
                            <span class="ml-2 text-sm sm:text-base">{{ $t('wallet.index.withdraw') }}</span>
                            <Icon v-if="!canWithdraw && !isLoadingRequirements" name="lock-7" size="sm" class="ml-2 text-ex-gray5" />
                        </div>
                        <Link :href="route('wallet.deposit')"
                            data-tour="deposit-button"
                            class="bg-ex-success dark:bg-ex-success text-white py-2 px-3 sm:px-4 rounded-xl flex items-center justify-center">
                        <span class="text-sm sm:text-base">{{ $t('wallet.index.deposit') }}</span>
                        <Icon name="Arrow---Down" size="xl" class="ml-2 text-white" />
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Transactions Section -->
            <div v-if="transactions.length > 0" data-tour="wallet-transactions" class="bg-white dark:bg-dark-ex-white rounded-3xl p-4 sm:p-6">
                <div class="flex justify-between items-center mb-4 sm:mb-6">
                    <div class="flex flex-row items-center justify-between w-full">
                        <h2 class="text-ex-black1 dark:text-white text-base sm:text-lg">{{ $t('wallet.index.allTransactions') }}</h2>
                        <div class="text-ex-gray5 dark:text-ex-gray5 mt-1">
                            <Icon @click="toggleFilters" name="Filter-21" size="xl" class="ml-2" />
                        </div>
                    </div>
                </div>

                <!-- Pending Transactions -->
                <div v-if="pendingTransactions.length > 0" class="mb-4 sm:mb-6">
                    <h3 class="text-ex-warning mb-3 sm:mb-4 text-sm sm:text-base">{{ $t('wallet.index.pendingTransactions') }}</h3>
                    <div class="space-y-2 sm:space-y-3">
                        <div v-for="tx in pendingTransactions" :key="tx.id"
                            @click="handleTransactionClick(tx)"
                            class="bg-ex-gray1 dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 p-3 sm:p-4 rounded-2xl flex items-center cursor-pointer hover:bg-ex-gray2 dark:hover:bg-ex-black2 transition-colors duration-200">
                            <span class="mr-3 sm:mr-4">
                                <div v-if="tx.type === 'deposit' || tx.type === 'payment_received' || tx.type === 'transaction_refund'" class="text-ex-warning">
                                    <Icon name="Arrow---Down" size="xl" />
                                </div>
                                <div v-else-if="tx.type === 'withdraw'" class="text-ex-warning">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                                <div v-else-if="tx.type === 'deal_payment'" class="text-ex-warning">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                                <div v-else-if="tx.type === 'transaction_invoice'" class="text-ex-warning">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                                <div v-else class="text-ex-warning">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                            </span>
                            <div class="flex-1">
                                <div class="text-ex-black1 dark:text-ex-gray1 font-semibold text-sm sm:text-base">{{ tx.name }}</div>
                                <div class="text-ex-gray5 dark:text-ex-gray5 text-xs sm:text-sm">{{ tx.date }}</div>
                                
                                <!-- Enhanced transaction details -->
                                <div v-if="tx.transaction_ref" class="text-ex-gray4 dark:text-ex-gray4 text-xs mt-1">
                                    {{ $t('wallet.index.transactionRef') }}: #{{ tx.transaction_ref }}
                                </div>
                                <div v-if="tx.product_name" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.product') }}: {{ tx.product_name }}
                                </div>
                                <div v-if="tx.category && tx.category !== 'N/A'" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.category') }}: {{ tx.category }}
                                </div>
                                <div v-if="tx.bank_details" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.bank') }}: {{ tx.bank_details }} ({{ tx.iban_last4 }})
                                </div>
                                <div v-if="tx.payment_method" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.paymentMethod') }}: {{ tx.payment_method }}
                                </div>
                                <div v-if="tx.expires_at" class="text-ex-warning text-xs">
                                    {{ $t('wallet.index.expiresAt') }}: {{ tx.expires_at }}
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-ex-gray5 dark:text-ex-gray5 text-sm sm:text-base">
                                    {{ (tx.type === 'deposit' || tx.type === 'payment_received' || tx.type === 'transaction_refund') ? '+' : '-' }} {{ $t('currency.euro') }}{{ Math.abs(parseFloat(tx.amount.replace(',', ''))) }}
                                </span>
                                <span class="text-ex-warning text-xs sm:text-sm">{{ $t('wallet.index.pending') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="p-3 sm:p-4 flex flex-col gap-3 sm:gap-4 items-center justify-center text-ex-gray5 rounded-xl">
                    <p class="text-sm sm:text-base">{{ $t('wallet.index.noPendingTransactions') }}</p>
                </div>

                <!-- Completed Transactions -->
                <div v-if="completedTransactions.length > 0">
                    <h3 class="text-ex-black1 dark:text-white mb-3 sm:mb-4 text-sm sm:text-base">{{ $t('wallet.index.completedTransactions') }}</h3>
                    <div class="space-y-2 sm:space-y-3">
                        <div v-for="tx in completedTransactions" :key="tx.id"
                            @click="handleTransactionClick(tx)"
                            class="bg-ex-gray1 dark:bg-ex-black3 border border-ex-gray2 dark:border-ex-black1 p-3 sm:p-4 rounded-2xl flex items-center cursor-pointer hover:bg-ex-gray2 dark:hover:bg-ex-black2 transition-colors duration-200">
                            <span class="mr-3 sm:mr-4">
                                <div v-if="tx.type === 'deposit' || tx.type === 'payment_received' || tx.type === 'withdrawal_refund' || tx.type === 'transaction_refund'" class="text-ex-success">
                                    <Icon name="Arrow---Down" size="xl" />
                                </div>
                                <div v-else-if="tx.type === 'withdraw'" class="text-ex-error">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                                <div v-else-if="tx.type === 'transaction_payment'" class="text-ex-error">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                                <div v-else class="text-ex-error">
                                    <Icon name="Arrow---Up" size="xl" />
                                </div>
                            </span>
                            <div class="flex-1">
                                <div class="text-ex-black1 dark:text-ex-gray1 font-semibold text-sm sm:text-base">{{ tx.name }}</div>
                                <div class="text-ex-gray5 dark:text-ex-gray5 text-xs sm:text-sm">{{ tx.date }}</div>
                                
                                <!-- Enhanced transaction details -->
                                <div v-if="tx.transaction_ref" class="text-ex-gray4 dark:text-ex-gray4 text-xs mt-1">
                                    {{ $t('wallet.index.transactionRef') }}: #{{ tx.transaction_ref }}
                                </div>
                                <div v-if="tx.product_name" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.product') }}: {{ tx.product_name }}
                                </div>
                                <div v-if="tx.category && tx.category !== 'N/A'" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.category') }}: {{ tx.category }}
                                </div>
                                <div v-if="tx.bank_details" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.bank') }}: {{ tx.bank_details }} ({{ tx.iban_last4 }})
                                </div>
                                <div v-if="tx.payment_method" class="text-ex-gray4 dark:text-ex-gray4 text-xs">
                                    {{ $t('wallet.index.paymentMethod') }}: {{ tx.payment_method }}
                                </div>
                            </div>
                            <div class="text-ex-black1 dark:text-ex-gray1 text-sm sm:text-base">
                                {{ (tx.type === 'deposit' || tx.type === 'payment_received' || tx.type === 'withdrawal_refund' || tx.type === 'transaction_refund') ? '+' : '-' }} {{ $t('currency.euro') }}{{ Math.abs(parseFloat(tx.amount.replace(',', ''))) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="p-3 sm:p-4 flex flex-col gap-3 sm:gap-4 items-center justify-center text-ex-gray5 rounded-xl">
                    <p class="text-sm sm:text-base">{{ $t('wallet.index.noCompletedTransactions') }}</p>
                </div>
            </div>
            <div v-else class="p-3 sm:p-4 flex flex-col gap-3 sm:gap-4 items-center justify-center text-ex-gray5 rounded-xl">
                        <p class="text-sm sm:text-base">{{ $t('wallet.index.noTransactions') }}</p>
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
        </div>

        <FilterModal :show="showFilters" @update:show="showFilters = $event" @filter="handleFilter" />
        
        <!-- Transaction Details Popup -->
        <WalletTransactionPopup 
            :show="showTransactionPopup" 
            :transaction="selectedTransaction"
            @update:show="showTransactionPopup = $event" 
        />

        <!-- Withdrawal Requirements Modal -->
        <WithdrawalRequirementsModal 
            v-model:show="showWithdrawalRequirementsModal" 
            :requirements="withdrawalRequirements" 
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

.withdraw-btn,
.deposit-btn {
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