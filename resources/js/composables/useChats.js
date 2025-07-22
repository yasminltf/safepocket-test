import { ref, computed } from 'vue';
import axios from 'axios';

export function useChats() {
    const chats = ref([]);
    const loading = ref(false);
    const error = ref(null);
    
    // Search and filter states
    const searchQuery = ref('');
    const filters = ref({
        status: '',
        role: '', // 'buyer' or 'seller'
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

    // Fetch chats from API
    const fetchChats = async (params = {}) => {
        loading.value = true;
        error.value = null;
        
        try {
            const response = await axios.get(route('api.chats.index'), {
                params: {
                    search: searchQuery.value,
                    status: filters.value.status,
                    role: filters.value.role,
                    date_from: filters.value.dateRange.from,
                    date_to: filters.value.dateRange.to,
                    page: currentPage.value,
                    per_page: perPage.value,
                    ...params
                }
            });

            chats.value = response.data.data || response.data.chats || [];
            totalPages.value = response.data.last_page || Math.ceil(response.data.total / perPage.value);
            totalCount.value = response.data.total || chats.value.length;
            
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to fetch chats';
            console.error('Error fetching chats:', err);
            throw err;
        } finally {
            loading.value = false;
        }
    };

    // Search chats
    const searchChats = async (query) => {
        searchQuery.value = query;
        currentPage.value = 1; // Reset to first page
        return await fetchChats();
    };

    // Apply filters
    const applyFilters = async (newFilters) => {
        filters.value = { ...filters.value, ...newFilters };
        currentPage.value = 1; // Reset to first page
        return await fetchChats();
    };

    // Clear filters
    const clearFilters = async () => {
        filters.value = {
            status: '',
            role: '',
            dateRange: {
                from: null,
                to: null
            }
        };
        searchQuery.value = '';
        currentPage.value = 1;
        return await fetchChats();
    };

    // Pagination functions
    const goToPage = async (page) => {
        if (page >= 1 && page <= totalPages.value) {
            currentPage.value = page;
            return await fetchChats();
        }
    };

    const nextPage = async () => {
        return await goToPage(currentPage.value + 1);
    };

    const previousPage = async () => {
        return await goToPage(currentPage.value - 1);
    };

    // Computed properties
    const hasChats = computed(() => chats.value.length > 0);
    const hasNextPage = computed(() => currentPage.value < totalPages.value);
    const hasPreviousPage = computed(() => currentPage.value > 1);
    const isFiltered = computed(() => {
        return searchQuery.value || 
               filters.value.status || 
               filters.value.role || 
               filters.value.dateRange.from || 
               filters.value.dateRange.to;
    });

    // Chat status helpers
    const getChatsByStatus = (status) => {
        return chats.value.filter(chat => chat.status === status);
    };

    const getChatsByRole = (role) => {
        return chats.value.filter(chat => chat.role.toLowerCase() === role);
    };

    // Refresh current data
    const refresh = async () => {
        return await fetchChats();
    };

    return {
        // State
        chats,
        loading,
        error,
        searchQuery,
        filters,
        currentPage,
        perPage,
        totalPages,
        totalCount,

        // Actions
        fetchChats,
        searchChats,
        applyFilters,
        clearFilters,
        goToPage,
        nextPage,
        previousPage,
        refresh,

        // Computed
        hasChats,
        hasNextPage,
        hasPreviousPage,
        isFiltered,

        // Helpers
        getChatsByStatus,
        getChatsByRole
    };
} 