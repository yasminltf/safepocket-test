import { ref, computed } from 'vue';
import axios from 'axios';

export function useTransactions() {
    const transactions = ref([]);
    const loading = ref(false);
    const error = ref(null);
    
    // Search and filter states
    const searchQuery = ref('');
    const filters = ref({
        status: '',
        type: '', // 'buy' or 'sell'
        dateRange: {
            from: null,
            to: null
        }
    });

    // Pagination
    const currentPage = ref(1);
    const perPage = ref(10);
    const totalPages = ref(0);
    const totalCount = ref(0);

    // Fetch transactions from API
    const fetchTransactions = async (params = {}) => {
        loading.value = true;
        error.value = null;
        
        try {
            const response = await axios.get(route('api.transactions.index'), {
                params: {
                    search: searchQuery.value,
                    status: filters.value.status,
                    type: filters.value.type,
                    date_from: filters.value.dateRange.from,
                    date_to: filters.value.dateRange.to,
                    page: currentPage.value,
                    per_page: perPage.value,
                    ...params
                }
            });

            transactions.value = response.data.data || response.data.transactions || [];
            totalPages.value = response.data.last_page || Math.ceil(response.data.total / perPage.value);
            totalCount.value = response.data.total || transactions.value.length;
            
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to fetch transactions';
            console.error('Error fetching transactions:', err);
            throw err;
        } finally {
            loading.value = false;
        }
    };

    // Fetch a single transaction
    const fetchTransaction = async (id) => {
        loading.value = true;
        error.value = null;
        
        try {
            const response = await axios.get(route('api.transactions.show', id));
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to fetch transaction';
            console.error('Error fetching transaction:', err);
            throw err;
        } finally {
            loading.value = false;
        }
    };

    // Search transactions
    const searchTransactions = async (query) => {
        searchQuery.value = query;
        currentPage.value = 1; // Reset to first page
        return await fetchTransactions();
    };

    // Apply filters
    const applyFilters = async (newFilters) => {
        filters.value = { ...filters.value, ...newFilters };
        currentPage.value = 1; // Reset to first page
        return await fetchTransactions();
    };

    // Clear filters
    const clearFilters = async () => {
        filters.value = {
            status: '',
            type: '',
            dateRange: {
                from: null,
                to: null
            }
        };
        searchQuery.value = '';
        currentPage.value = 1;
        return await fetchTransactions();
    };

    // Pagination functions
    const goToPage = async (page) => {
        if (page >= 1 && page <= totalPages.value) {
            currentPage.value = page;
            return await fetchTransactions();
        }
    };

    const nextPage = async () => {
        return await goToPage(currentPage.value + 1);
    };

    const previousPage = async () => {
        return await goToPage(currentPage.value - 1);
    };

    // Computed properties
    const hasTransactions = computed(() => transactions.value.length > 0);
    const hasNextPage = computed(() => currentPage.value < totalPages.value);
    const hasPreviousPage = computed(() => currentPage.value > 1);
    const isFiltered = computed(() => {
        return searchQuery.value || 
               filters.value.status || 
               filters.value.type || 
               filters.value.dateRange.from || 
               filters.value.dateRange.to;
    });

    // Transaction status helpers
    const getTransactionsByStatus = (status) => {
        return transactions.value.filter(transaction => transaction.status === status);
    };

    const getTransactionsByType = (type) => {
        return transactions.value.filter(transaction => transaction.type === type);
    };

    // Refresh current data
    const refresh = async () => {
        return await fetchTransactions();
    };

    return {
        // State
        transactions,
        loading,
        error,
        searchQuery,
        filters,
        currentPage,
        perPage,
        totalPages,
        totalCount,

        // Actions
        fetchTransactions,
        fetchTransaction,
        searchTransactions,
        applyFilters,
        clearFilters,
        goToPage,
        nextPage,
        previousPage,
        refresh,

        // Computed
        hasTransactions,
        hasNextPage,
        hasPreviousPage,
        isFiltered,

        // Helpers
        getTransactionsByStatus,
        getTransactionsByType
    };
} 