<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import TransactionBlock from '@/Components/Transaction/TransactionBlock.vue';
import NewTransactionButton from '@/Components/NewTransactionButton.vue';
import CreateTransactionModal from '@/Components/CreateTransactionModal.vue';
import FilterModal from '@/Components/Modals/FilterModal.vue';
import { ref, onMounted, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useTransactions } from '@/composables/useTransactions';
import { debounce } from 'lodash';
import PageHeader from '@/Components/PageHeader.vue';
import axios from 'axios'; // Added axios import

const props = defineProps({
    canCreateTransaction: Boolean,
    transactions: Array, // Initial transactions from server
    totalCount: {
        type: Number,
        default: 0
    }
});

// Use the transactions composable
const {
    transactions,
    loading,
    error,
    searchQuery,
    filters,
    currentPage,
    totalPages,
    totalCount,
    hasTransactions,
    hasNextPage,
    hasPreviousPage,
    isFiltered,
    fetchTransactions,
    searchTransactions,
    applyFilters,
    clearFilters,
    nextPage,
    previousPage,
    refresh
} = useTransactions();

// UI state
const showCreateTransactionModal = ref(false);
const showFilterModal = ref(false);

// Check if user can actually create a transaction (including limits)
const canActuallyCreateTransaction = ref(false);

// Check transaction limits when component mounts
onMounted(async () => {
    if (props.transactions && props.transactions.length > 0) {
        transactions.value = props.transactions;
        // Set initial pagination info for server-side data
        totalCount.value = props.totalCount || props.transactions.length;
        totalPages.value = 1;
        currentPage.value = 1;
    } else {
        await fetchTransactions();
    }
    
    // Check transaction limits
    try {
        const response = await axios.get('/api/user/transaction-limits');
        const requirements = response.data;
        canActuallyCreateTransaction.value = requirements.can_create;
    } catch (error) {
        console.error('Error checking transaction limits:', error);
        // Fallback to basic permission check
        canActuallyCreateTransaction.value = props.canCreateTransaction;
    }
});

// Debounced search function
const debouncedSearch = debounce(async (query) => {
    await searchTransactions(query);
}, 300);

// Handle search input changes
const handleSearchChange = (value) => {
    debouncedSearch(value);
};

// Handle filter application
const handleApplyFilters = async (newFilters) => {
    await applyFilters(newFilters);
    showFilterModal.value = false;
};

// Handle filter clearing
const handleClearFilters = async () => {
    await clearFilters();
    showFilterModal.value = false;
};

// Handle search from filter modal
const handleFilterSearch = async (query) => {
    await searchTransactions(query);
    showFilterModal.value = false;
};

// Handle transaction updates
const handleTransactionUpdated = async (updatedTransaction = null) => {
    if (updatedTransaction) {
        // Update the specific transaction in the list
        const index = transactions.value.findIndex(t => t.id === updatedTransaction.id);
        if (index !== -1) {
            transactions.value[index] = updatedTransaction;
            console.log('Transaction updated in index:', updatedTransaction.id);
        }
    } else {
        // Fallback to full refresh if no specific transaction data provided
        await refresh();
    }
};

// Modal handlers
const closeCreateTransactionModal = () => {
    showCreateTransactionModal.value = false;
};

const openFilterModal = () => {
    showFilterModal.value = true;
};

const closeFilterModal = () => {
    showFilterModal.value = false;
};

// Status helpers (moved from old component)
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
</script>

<template>
    <AppLayout>
        <!-- Create Transaction Modal -->
        <CreateTransactionModal 
            :show="showCreateTransactionModal"
            @close="closeCreateTransactionModal"
        />

        <!-- Filter Modal -->
        <FilterModal
            :show="showFilterModal"
            :current-filters="filters"
            @apply="handleApplyFilters"
            @clear="handleClearFilters"
            @close="closeFilterModal"
            @search="handleFilterSearch"
        />

        <PageHeader 
                :title="$t('transaction.title')" 
                :is-menu-collapsed="isCollapsed" 
                :unread-count="$page.props.unreadNotificationsCount || 0" 
                @toggle-menu="toggleMenu" 
            />

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mt-16 px-6 pb-6 pt-4 bg-ex-black dark:bg-dark-ex-white border-b dark:border-dark-ex-gray2 border-ex-black gap-4">
            <h1 class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl"></h1>
            <Link v-if="canActuallyCreateTransaction" :href="route('transaction.create')" class="w-full sm:w-auto">
                <NewTransactionButton icon="Plus-3" width="w-full sm:w-[300px]">
                    {{ $t('transaction.newTransaction') }}
                </NewTransactionButton>
            </Link>
            <NewTransactionButton 
                v-if="!canActuallyCreateTransaction"
                @click="showCreateTransactionModal = true"
                icon="Plus-3"
                width="w-full sm:w-[300px]"
            >
                {{ $t('dashboard.transactions.createNew') }}
            </NewTransactionButton>
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-ex-black dark:bg-dark-ex-white px-6 py-6">
            <div class="flex items-center gap-4">
                <TextInput 
                    :model-value="searchQuery"
                    @update:model-value="handleSearchChange"
                    :placeholder="$t('transaction.search')" 
                    :label="$t('transaction.search')" 
                    icon="Search-3" 
                    icon-size="xl" 
                    class="flex-1" 
                />
                <button 
                    @click="openFilterModal"
                    class="border border-ex-gray2 dark:border-dark-ex-gray2 p-3 rounded-xl relative"
                    :title="$t('transaction.filter')"
                >
                    <Icon name="Filter" size="xl" class="text-ex-black1 dark:text-dark-ex-black4" />
                    <!-- Filter indicator -->
                    <div v-if="isFiltered" class="absolute -top-1 -right-1 w-3 h-3 bg-ex-info rounded-full"></div>
                </button>
            </div>

            <!-- Active Filters Display -->
            <div v-if="isFiltered" class="mt-4 flex items-center gap-2 flex-wrap">
                <span class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('transaction.activeFilters') }}:</span>
                
                <span v-if="searchQuery" class="inline-flex items-center gap-1 px-2 py-1 bg-ex-info text-white text-sm rounded-lg">
                    Search: "{{ searchQuery }}"
                    <button @click="searchTransactions('')" class="hover:bg-white hover:bg-opacity-20 rounded">
                        <Icon name="close" size="sm" />
                    </button>
                </span>
                
                <span v-if="filters.status" class="inline-flex items-center gap-1 px-2 py-1 bg-ex-info text-white text-sm rounded-lg">
                    Status: {{ $t(`transaction.status.${filters.status}`) }}
                    <button @click="applyFilters({ status: '' })" class="hover:bg-white hover:bg-opacity-20 rounded">
                        <Icon name="close" size="sm" />
                    </button>
                </span>
                
                <span v-if="filters.type" class="inline-flex items-center gap-1 px-2 py-1 bg-ex-info text-white text-sm rounded-lg">
                    Type: {{ $t(`transaction.role.${filters.type}`) }}
                    <button @click="applyFilters({ type: '' })" class="hover:bg-white hover:bg-opacity-20 rounded">
                        <Icon name="close" size="sm" />
                    </button>
                </span>
                
                <button @click="handleClearFilters" class="text-ex-error hover:underline text-sm">
                    {{ $t('common.clearAll') }}
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="flex items-center justify-center py-12">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-ex-info"></div>
                <span class="ml-3 text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('common.loading') }}...</span>
            </div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="flex flex-col items-center justify-center py-12">
                <Icon name="warning-2" size="3xl" class="text-ex-error mb-4" />
                <p class="text-ex-error mb-4">{{ error }}</p>
                <button @click="refresh" class="px-4 py-2 bg-ex-info text-white rounded-lg hover:bg-ex-info-dark">
                    {{ $t('common.retry') }}
                </button>
            </div>
        </div>

        <!-- Transactions List -->
        <div v-else-if="hasTransactions" class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <!-- Results Summary -->
            <div class="mb-4 text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                {{ $t('transaction.showingResults', { 
                    from: (currentPage - 1) * 10 + 1, 
                    to: Math.min(currentPage * 10, totalCount), 
                    total: totalCount 
                }) }}
            </div>

            <!-- Transaction Blocks -->
            <div class="space-y-4">
                <TransactionBlock 
                    v-for="transaction in transactions" 
                    :key="transaction.id"
                    :transaction="transaction"
                    @transaction-updated="handleTransactionUpdated"
                />
            </div>

            <!-- Pagination -->
            <div v-if="totalPages > 1" class="flex items-center justify-center gap-4 mt-8">
                <button 
                    @click="previousPage"
                    :disabled="!hasPreviousPage"
                    class="px-4 py-2 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2"
                >
                    {{ $t('common.previous') }}
                </button>
                
                <span class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                    {{ $t('common.pageOf', { current: currentPage, total: totalPages }) }}
                </span>
                
                <button 
                    @click="nextPage"
                    :disabled="!hasNextPage"
                    class="px-4 py-2 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2"
                >
                    {{ $t('common.next') }}
                </button>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="bg-ex-gray1 dark:bg-dark-ex-gray1 min-h-screen p-6">
            <div class="p-4 flex flex-col gap-4 items-center justify-center text-ex-gray5 rounded-xl">
                <p>{{ isFiltered ? $t('transaction.noFilteredResults') : $t('dashboard.transactions.noTransactions') }}</p>
                <i>
                    <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M75 150C116.421 150 150 116.421 150 75C150 33.5786 116.421 0 75 0C33.5786 0 0 33.5786 0 75C0 116.421 33.5786 150 75 150Z" fill="#6184FF" fill-opacity="0.1"/>
                        <path d="M120 150H30V53C34.242 52.9952 38.3089 51.308 41.3084 48.3085C44.308 45.3089 45.9952 41.242 46 37H104C103.996 39.1014 104.408 41.1828 105.213 43.1238C106.018 45.0648 107.2 46.8268 108.691 48.308C110.172 49.7991 111.934 50.9816 113.875 51.787C115.817 52.5924 117.898 53.0047 120 53V150Z" fill="#1A1A1A"/>
                        <path d="M75 102C88.2548 102 99 91.2548 99 78C99 64.7452 88.2548 54 75 54C61.7452 54 51 64.7452 51 78C51 91.2548 61.7452 102 75 102Z" fill="#6184FF"/>
                        <path d="M83.4853 89.3139L75 80.8286L66.5147 89.3139L63.6863 86.4854L72.1716 78.0002L63.6863 69.5149L66.5147 66.6865L75 75.1717L83.4853 66.6865L86.3137 69.5149L77.8284 78.0002L86.3137 86.4854L83.4853 89.3139Z" fill="#1A1A1A"/>
                        <path d="M88 108H62C60.3431 108 59 109.343 59 111C59 112.657 60.3431 114 62 114H88C89.6569 114 91 112.657 91 111C91 109.343 89.6569 108 88 108Z" fill="#6184FF"/>
                    </svg>
                </i>
                <div v-if="isFiltered" class="mt-4">
                    <button @click="handleClearFilters" class="px-4 py-2 bg-ex-info text-white rounded-lg hover:bg-ex-info-dark">
                        {{ $t('transaction.clearFiltersAndShowAll') }}
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>