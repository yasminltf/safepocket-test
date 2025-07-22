<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
import { useI18n } from 'vue-i18n';
import { debounce } from 'lodash';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    currentFilters: {
        type: Object,
        default: () => ({
            status: '',
            type: '',
            role: '',
            dateRange: {
                from: null,
                to: null
            }
        })
    },
    filterType: {
        type: String,
        default: 'transaction', // 'transaction' or 'chat'
        validator: (value) => ['transaction', 'chat'].includes(value)
    }
});

const emit = defineEmits(['close', 'apply', 'clear', 'search']);

const searchQuery = ref('');
const fromDate = ref('');
const toDate = ref('');
const transactionType = ref('all');
const transactionStatus = ref('all');
const roleType = ref('all');

// Debounced search function
const debouncedSearch = debounce((query) => {
    if (query) {
        emit('search', query);
    }
}, 300);

const dateOptions = [
    { value: 'today', label: t('common.today') },
    { value: 'yesterday', label: t('common.yesterday') },
    { value: 'last_week', label: t('common.lastWeek') },
    { value: 'last_month', label: t('common.lastMonth') }
];

const transactionTypes = [
    { value: 'all', label: t('common.all') },
    { value: 'buy', label: t('transaction.role.buyer') },
    { value: 'sell', label: t('transaction.role.seller') }
];

const roleOptions = [
    { value: 'all', label: t('common.all') },
    { value: 'buyer', label: t('chat.buyer') },
    { value: 'seller', label: t('chat.seller') }
];

const statusOptions = [
    { value: 'all', label: t('common.all') },
    { value: 'pending_join', label: t('transaction.status.pendingJoin') },
    { value: 'waiting_confirmation', label: t('transaction.status.waitingConfirmation') },
    { value: 'waiting_payment', label: t('transaction.status.waitingPayment') },
    { value: 'payment_confirmed', label: t('transaction.status.paymentConfirmed') },
    { value: 'waiting_shipping', label: t('transaction.status.waitingShipping') },
    { value: 'shipped', label: t('transaction.status.shipped') },
    { value: 'delivered', label: t('transaction.status.delivered') },
    { value: 'successful', label: t('transaction.status.successful') },
    { value: 'canceled', label: t('transaction.status.canceled') },
    { value: 'expired', label: t('transaction.status.expired') },
    { value: 'refunded', label: t('transaction.status.refunded') },
    { value: 'dispute', label: t('transaction.status.dispute') }
];

// Watch for show prop changes to reset state
watch(() => props.show, (newValue) => {
    if (newValue) {
        // Initialize with current filters
        searchQuery.value = '';
        fromDate.value = props.currentFilters.dateRange?.from || '';
        toDate.value = props.currentFilters.dateRange?.to || '';
        transactionType.value = props.currentFilters.type || 'all';
        transactionStatus.value = props.currentFilters.status || 'all';
        roleType.value = props.currentFilters.role || 'all';
    }
});

const handleApply = () => {
    const filters = {
        status: transactionStatus.value === 'all' ? '' : transactionStatus.value,
        type: transactionType.value === 'all' ? '' : transactionType.value,
        role: roleType.value === 'all' ? '' : roleType.value,
        dateRange: {
            from: fromDate.value || null,
            to: toDate.value || null
        }
    };
    
    // Also emit the search query
    if (searchQuery.value) {
        emit('search', searchQuery.value);
    }
    
    emit('apply', filters);
};

const handleClear = () => {
    searchQuery.value = '';
    fromDate.value = '';
    toDate.value = '';
    transactionType.value = 'all';
    transactionStatus.value = 'all';
    roleType.value = 'all';
    
    emit('clear');
};

const handleClose = () => {
    emit('close');
};

// Handle search input changes
const handleSearchChange = (value) => {
    searchQuery.value = value;
    // Use debounced search
    debouncedSearch(value);
};
</script>

<template>
    <BaseModal :show="show" @update:show="handleClose" :title="t('transaction.filter')">
        <div class="p-6">
            <!-- Search Filter -->
            <div class="mb-6">
                <TextInput
                    :model-value="searchQuery"
                    @update:model-value="handleSearchChange"
                    :placeholder="t('transaction.search')"
                    icon="Search-3"
                    :label="t('transaction.search')"
                />
            </div>

            <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray2 my-3"></div>

            <!-- Status Filter -->
            <div class="mb-6">
                <label class="block text-ex-gray4 dark:text-dark-ex-gray5 mb-4">{{ t('transaction.status.title') }}</label>
                <Dropdown
                    v-model="transactionStatus"
                    :options="statusOptions"
                    :label="t('transaction.status.title')"
                    :placeholder="t('transaction.status.title')"
                    icon="info-circle"
                />
            </div>

            <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray2 my-3"></div>

            <!-- Transaction Type Filter -->
            <div v-if="filterType === 'transaction'" class="mb-6">
                <label class="block text-ex-gray4 dark:text-dark-ex-gray5 mb-4">{{ t('transaction.role.title') }}</label>
                <Dropdown
                    v-model="transactionType"
                    :options="transactionTypes"
                    :label="t('transaction.role.title')"
                    :placeholder="t('transaction.role.title')"
                    icon="profile-2user"
                />
            </div>

            <!-- Role Filter for Chats -->
            <div v-if="filterType === 'chat'" class="mb-6">
                <label class="block text-ex-gray4 dark:text-dark-ex-gray5 mb-4">{{ t('chat.role.title') }}</label>
                <Dropdown
                    v-model="roleType"
                    :options="roleOptions"
                    :label="t('chat.role.title')"
                    :placeholder="t('chat.role.title')"
                    icon="profile-2user"
                />
            </div>

            <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray2 my-3"></div>

            <!-- Date Filter -->
            <div class="mb-6">
                <label class="block text-ex-gray4 dark:text-dark-ex-gray5 mb-4">{{ t('common.date') }}</label>
                <div class="space-y-4">
                    <Dropdown
                        v-model="fromDate"
                        :options="dateOptions"
                        :label="t('common.fromDate')"
                        :placeholder="t('common.fromDate')"
                        icon="Calendar-3"
                    />
                    <Dropdown
                        v-model="toDate"
                        :options="dateOptions"
                        :label="t('common.toDate')"
                        :placeholder="t('common.toDate')"
                        icon="Calendar-3"
                    />
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-row gap-2">
                <button 
                    @click="handleClear" 
                    class="w-full bg-ex-error text-white py-3 px-4 rounded-2xl hover:bg-ex-error-dark transition-colors"
                >
                    {{ t('common.clearAll') }}
                </button>
                <button 
                    @click="handleClose" 
                    class="w-full bg-ex-gray4 dark:bg-dark-ex-gray4 text-white py-3 px-4 rounded-2xl hover:bg-ex-gray5 dark:hover:bg-dark-ex-gray5 transition-colors"
                >
                    {{ t('common.close') }}
                </button>
                <button
                    @click="handleApply"
                    class="w-full bg-ex-info text-white py-3 px-4 rounded-2xl hover:bg-ex-info-dark transition-colors"
                >
                    {{ t('common.apply') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template>