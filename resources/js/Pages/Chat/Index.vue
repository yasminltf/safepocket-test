<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref, onMounted, onUnmounted, watch } from 'vue';
import TextInput from '@/Components/TextInput.vue';
import FilterModal from '@/Components/Modals/FilterModal.vue';
import { Link, router } from '@inertiajs/vue3';
import ChatOptionsTooltip from "@/Components/Chat/ChatOptionsTooltip.vue";
import CloseTransactionPopup from "@/Components/Chat/Popups/CloseTransactionPopup.vue";
import PageHeader from '@/Components/PageHeader.vue';
import { useToast } from '@/composables/useToast.js';
import { useChats } from '@/composables/useChats.js';
import { debounce } from 'lodash';

const { showError, showSuccess } = useToast();

// Function to format message time with date context
const formatMessageTime = (timestamp, fallbackTime) => {
    if (!timestamp && !fallbackTime) return '--:--';
    
    try {
        let date;
        
        if (timestamp && typeof timestamp === 'string') {
            date = new Date(timestamp);
        } else if (timestamp instanceof Date) {
            date = timestamp;
        } else if (fallbackTime && typeof fallbackTime === 'string') {
            if (/^\d{1,2}:\d{2}$/.test(fallbackTime)) {
                const [hours, minutes] = fallbackTime.split(':');
                date = new Date();
                date.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            } else {
                date = new Date(fallbackTime);
            }
        } else {
            return '--:--';
        }
        
        if (isNaN(date.getTime())) {
            return '--:--';
        }
        
        const now = new Date();
        const isToday = date.toDateString() === now.toDateString();
        const isYesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000).toDateString() === date.toDateString();
        
        if (isToday) {
            return date.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            });
        } else if (isYesterday) {
            return `Yesterday ${date.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            })}`;
        } else {
            return date.toLocaleDateString([], { 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit', 
                minute: '2-digit', 
                hour12: false 
            });
        }
    } catch (error) {
        console.error('Error formatting message time:', error, 'timestamp:', timestamp, 'fallback:', fallbackTime);
        return fallbackTime || '--:--';
    }
};

const isCollapsed = ref(false);
const toggleMenu = () => {
    isCollapsed.value = !isCollapsed.value;
};

const props = defineProps({
    chats: {
        type: Array,
        default: () => []
    },
    totalCount: {
        type: Number,
        default: 0
    }
});

// Use the chats composable
const {
    chats,
    loading,
    error,
    searchQuery,
    filters,
    currentPage,
    totalPages,
    totalCount: composableTotalCount,
    hasChats,
    hasNextPage,
    hasPreviousPage,
    isFiltered,
    fetchChats,
    searchChats,
    applyFilters,
    clearFilters,
    nextPage,
    previousPage,
    refresh
} = useChats();

// UI state
const showFilterModal = ref(false);

// Initialize with server-side data if available
onMounted(async () => {
    if (props.chats && props.chats.length > 0) {
        chats.value = props.chats;
        // Set initial pagination info for server-side data
        composableTotalCount.value = props.totalCount || props.chats.length;
        totalPages.value = 1;
        currentPage.value = 1;
        
    } else {
        await fetchChats();
    }
});

// Debounced search function
const debouncedSearch = debounce(async (query) => {
    await searchChats(query);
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
    await searchChats(query);
    showFilterModal.value = false;
};

// Check if user can close transaction (only creator can close when status is below ACCEPTED)
const canCloseTransaction = (chat) => {
    // Only the creator can close the transaction
    const isCreator = chat.createdBy === chat.currentUserId;
    
    // Can only close when status is below ACCEPTED (pending_join or waiting_confirmation)
    const closableStatuses = ['pending_join', 'waiting_confirmation'];
    const isClosableStatus = closableStatuses.includes(chat.status);
    
    return isCreator && isClosableStatus;
};

// Modal handlers
const openFilterModal = () => {
    showFilterModal.value = true;
};

const closeFilterModal = () => {
    showFilterModal.value = false;
};

const getStatusClass = (status) => {
    if (!status || typeof status !== 'string') {
        return 'text-ex-gray4';
    }
    
    switch (status.toLowerCase()) {
        case 'delivered':
            return 'text-ex-success'
        case 'canceled':
        case 'cancelled':
        case 'expired':
        case 'refunded':
        case 'rejected':
            return 'text-ex-error'
        case 'shipped':
        case 'waiting_shipping':
        case 'waiting_payment':
        case 'waiting_confirmation':
        case 'pending_join':
            return 'text-ex-warning dark:text-dark-ex-warning'
        case 'dispute':
            return 'text-ex-error'
        default:
            return 'text-ex-gray4'
    }
}

let activeChatTooltip = ref(null);
let showCloseTransactionPopup = ref(false);
let selectedTransactionId = ref(null);

const reportProblem = (chatId) => {
    // Navigate to support ticket creation with chat context
    router.visit(route('support.create', { chat_id: chatId }));
};

const openChat = (chatId) => {
    // Check if this is a dispute chat
    const chat = chats.value.find(c => c.id === chatId);
    
    if (!chat) {
        showError('Chat not found');
        return;
    }
    
    // Use transaction_id consistently (chatId and transaction_id should be the same based on ChatController)
    const transactionId = chat.transaction_id || chatId;
    
    if (chat.is_dispute) {
        // Navigate to dispute conversation using transaction ID
        router.visit(route('dispute.show', transactionId));
    } else {
        // Navigate to regular chat conversation using transaction ID  
        router.visit(route('chat.show', transactionId));
    }
};

const editTransaction = (chatId) => {
    // Find the chat to get transaction ID
    const chat = chats.value.find(c => c.id === chatId);
    if (chat && chat.transaction_id) {
        // Check if this is a dispute - disputes cannot be edited
        if (chat.is_dispute) {
            showError('Disputes cannot be edited. Please resolve the dispute first.');
            return;
        }
        
        // Check if transaction is in an editable state
        const editableStatuses = ['pending_join', 'waiting_confirmation', 'waiting_payment'];
        if (editableStatuses.includes(chat.status)) {
            // Transaction is editable, navigate to edit page
            router.visit(route('transaction.edit', chat.transaction_id));
        } else {
            // Transaction is not editable, show toast message
            showError('This transaction cannot be edited. Only transactions that are pending, waiting for confirmation, or waiting for payment can be edited.');
        }
    }
};

const closeTransaction = (chatId) => {
    // Find the chat to get transaction ID
    const chat = chats.value.find(c => c.id === chatId);
    if (chat && chat.transaction_id) {
        // Check if this is a dispute - disputes cannot be closed normally
        if (chat.is_dispute) {
            showError('Disputes cannot be closed normally. Please resolve the dispute first.');
            return;
        }
        
        selectedTransactionId.value = chat.transaction_id;
        showCloseTransactionPopup.value = true;
    }
};

const handleCloseTransaction = async () => {
    if (!selectedTransactionId.value) return;
    
    try {
        const response = await fetch(route('transaction.close', selectedTransactionId.value), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            showSuccess('Transaction closed successfully');
            // Refresh the page to update the chat list
            window.location.reload();
        } else {
            const data = await response.json();
            showError(data.message || 'Failed to close transaction');
        }
    } catch (error) {
        showError('An error occurred while closing the transaction');
    }
    
    showCloseTransactionPopup.value = false;
    selectedTransactionId.value = null;
};

const handleMenuAction = (action, chatId) => {
    switch (action) {
        case 'report':
            reportProblem(chatId);
            break;
        case 'open':
            openChat(chatId);
            break;
        case 'editTransaction':
            editTransaction(chatId);
            break;
        case 'closeTransaction':
            closeTransaction(chatId);
            break;
    }
    // Close the tooltip
    activeChatTooltip.value = null;
};

// Click outside handler to close tooltip
const handleClickOutside = (event) => {
    if (activeChatTooltip.value && !event.target.closest('.chat-tooltip-container')) {
        activeChatTooltip.value = null;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <AppLayout>
        <!-- Filter Modal -->
        <FilterModal
            :show="showFilterModal"
            :current-filters="filters"
            filter-type="chat"
            @apply="handleApplyFilters"
            @clear="handleClearFilters"
            @close="closeFilterModal"
            @search="handleFilterSearch"
        />

        <PageHeader 
                :title="$t('chat.title')" 
                :is-menu-collapsed="isCollapsed" 
                :unread-count="$page.props.unreadNotificationsCount || 0" 
                @toggle-menu="toggleMenu" 
            />

        <div class="dark:bg-dark-ex-gray1 bg-ex-black h-screen mt-16">
            <div class="top-[88px] left-0 right-0 px-6 py-6 bg-ex-black dark:bg-dark-ex-white">
                <!-- Search Bar -->
                <div class="relative flex items-center justify-between">
                    <TextInput 
                        :model-value="searchQuery"
                        @update:model-value="handleSearchChange"
                        :placeholder="$t('chat.searchPlaceholder')" 
                        icon="Search-3" 
                        icon-size="xl" 
                        :label="$t('chat.searchPlaceholder')" 
                        class="w-full" 
                    />
                    <button
                        @click="openFilterModal"
                        class="ml-4 border border-ex-gray2 dark:border-ex-black1 text-ex-black1 dark:text-dark-ex-black4 rounded-xl p-3 relative"
                        :title="$t('chat.filter')">
                        <Icon name="Filter-3" size="xl" />
                        <!-- Filter indicator -->
                        <div v-if="isFiltered" class="absolute -top-1 -right-1 w-3 h-3 bg-ex-info rounded-full"></div>
                    </button>
                </div>

                <!-- Active Filters Display -->
                <div v-if="isFiltered" class="mt-4 flex items-center gap-2 flex-wrap">
                    <span class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('chat.activeFilters') }}:</span>
                    
                    <span v-if="searchQuery" class="inline-flex items-center gap-1 px-2 py-1 bg-ex-info text-white text-sm rounded-lg">
                        Search: "{{ searchQuery }}"
                        <button @click="searchChats('')" class="hover:bg-white hover:bg-opacity-20 rounded">
                            <Icon name="close" size="sm" />
                        </button>
                    </span>
                    
                    <span v-if="filters.status" class="inline-flex items-center gap-1 px-2 py-1 bg-ex-info text-white text-sm rounded-lg">
                        Status: {{ $t(`chat.status.${filters.status}`) }}
                        <button @click="applyFilters({ status: '' })" class="hover:bg-white hover:bg-opacity-20 rounded">
                            <Icon name="close" size="sm" />
                        </button>
                    </span>
                    
                    <span v-if="filters.role" class="inline-flex items-center gap-1 px-2 py-1 bg-ex-info text-white text-sm rounded-lg">
                        Role: {{ $t(`chat.${filters.role}`) }}
                        <button @click="applyFilters({ role: '' })" class="hover:bg-white hover:bg-opacity-20 rounded">
                            <Icon name="close" size="sm" />
                        </button>
                    </span>
                    
                    <button @click="handleClearFilters" class="text-ex-error hover:underline text-sm">
                        {{ $t('common.clearAll') }}
                    </button>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex-1 overflow-y-auto px-4 mt-4">
                <div class="flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-ex-info"></div>
                    <span class="ml-3 text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('common.loading') }}...</span>
                </div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="flex-1 overflow-y-auto px-4 mt-4">
                <div class="flex flex-col items-center justify-center py-12">
                    <Icon name="warning-2" size="3xl" class="text-ex-error mb-4" />
                    <p class="text-ex-error mb-4">{{ error }}</p>
                    <button @click="refresh" class="px-4 py-2 bg-ex-info text-white rounded-lg hover:bg-ex-info-dark">
                        {{ $t('common.retry') }}
                    </button>
                </div>
            </div>

            <!-- Chat List -->
            <div v-else class="flex-1 overflow-y-auto px-4 mt-4 pb-24">
                <div v-if="!hasChats" class="text-center py-8">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-lg">
                        {{ isFiltered ? $t('chat.noFilteredResults') : $t('chat.noChats') }}
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mt-2">
                        {{ isFiltered ? $t('chat.noFilteredResultsDescription') : $t('chat.noChatsDescription') }}
                    </div>
                    <div v-if="isFiltered" class="mt-4">
                        <button @click="handleClearFilters" class="px-4 py-2 bg-ex-info text-white rounded-lg hover:bg-ex-info-dark">
                            {{ $t('chat.clearFiltersAndShowAll') }}
                        </button>
                    </div>
                </div>
                
                <!-- All Chats -->
                <div v-for="chat in chats" :key="chat.id">
                    <div :class="[
                        'mb-4 rounded-xl p-4 flex gap-2 border relative cursor-pointer transition-all duration-200',
                        chat.is_dispute 
                            ? 'bg-red-100 dark:bg-red-900/30 border-red-300 dark:border-red-700 hover:bg-red-200 dark:hover:bg-red-900/40 shadow-lg' 
                            : 'bg-ex-gray1 dark:bg-dark-ex-white border-ex-gray2 dark:border-dark-ex-gray2 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3'
                    ]" @click="openChat(chat.id)">
                        <!-- Left Side -->
                        <div class="flex flex-col items-center mt-2">
                            <img :src="chat.avatar" class="w-8 h-8 rounded-full" :alt="chat.name" />
                            <div class="border-l-2 border-dotted border-ex-gray4 dark:border-dark-ex-gray3 h-full"></div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon v-if="chat.is_dispute" name="warning-2" size="xl" class="text-red-600 dark:text-red-400"/>
                                <Icon v-else name="package-box-01" size="xl"/>
                            </div>
                        </div>

                        <!-- Middle Section -->
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-ex-black1 dark:text-dark-ex-black3 font-semibold text-sm">{{ chat.name }}</span>
                                        <span v-if="chat.is_dispute" class="px-3 py-1 bg-red-500 text-white text-xs rounded-full font-bold shadow-sm">
                                            ⚠️ {{ $t('dispute.dispute') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1 font-bold text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                        <span>{{ $t('chat.' + chat.role.toLowerCase()) }}</span>
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray3">|</span>
                                        <span>{{ chat.phone }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1 mt-1">
                                {{ chat.message }}
                            </div>
                            <div v-if="chat.is_dispute && chat.dispute_reason" class="text-red-700 dark:text-red-300 text-xs mt-1 italic font-medium">
                                🔍 {{ $t('dispute.reason') }}: {{ chat.dispute_reason }}
                            </div>
                            <div class="border-b border-ex-gray4 dark:border-dark-ex-gray2 my-2"></div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-semibold">
                                {{ chat.product }}
                            </div>
                        </div>

                        <!-- Right Side -->
                        <div class="flex flex-col items-end justify-between">
                            <div class="flex items-center gap-3 text-ex-gray4 dark:text-dark-ex-gray5">
                                <span v-if="chat.status && typeof chat.status === 'string'" :class="getStatusClass(chat.status)" class="text-sm font-semibold">
                                    {{ $t('chat.status.' + chat.status.toLowerCase(), chat.status) }}
                                </span>
                                <Icon name="more-square" size="xl"
                                      @click.stop="activeChatTooltip === chat.id ? activeChatTooltip = null : activeChatTooltip = chat.id"/>
                            </div>
                            <div class="flex items-center gap-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="tick-double" size="xl" />
                                <span class="font-semibold">{{ formatMessageTime(chat.created_at, chat.time) }}</span>
                            </div>
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 font-semibold mt-2">{{ $t('currency.euro') }}{{ chat.price }}</span>
                        </div>

                        <div class="chat-tooltip-container">
                            <ChatOptionsTooltip
                            :show="activeChatTooltip === chat.id"
                            :username="chat.name"
                            :transactionStatus="chat.status"
                            :isDispute="chat.is_dispute"
                            :canCloseTransaction="canCloseTransaction(chat)"
                            @report="handleMenuAction('report', chat.id)"
                            @open="handleMenuAction('open', chat.id)"
                            @editTransaction="handleMenuAction('editTransaction', chat.id)"
                            @closeTransaction="handleMenuAction('closeTransaction', chat.id)"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <CloseTransactionPopup
            :show="showCloseTransactionPopup"
            :transactionId="selectedTransactionId"
            @close="showCloseTransactionPopup = false; selectedTransactionId = null"
            @confirm="handleCloseTransaction"
        />

    </AppLayout>
</template>

<style scoped>
.router-link-active {
    color: theme('colors.ex-info');
}
</style>
