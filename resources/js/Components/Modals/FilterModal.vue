<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['update:show', 'filter']);

const searchQuery = ref('');
const fromDate = ref('');
const toDate = ref('');
const transactionType = ref('all');

const dateOptions = [
    { value: 'today', label: 'Today' },
    { value: 'yesterday', label: 'Yesterday' },
    { value: 'last_week', label: 'Last Week' },
    { value: 'last_month', label: 'Last Month' }
];

const transactionTypes = [
    { value: 'all', label: 'All' },
    { value: 'deposit', label: 'Deposit' },
    { value: 'withdraw', label: 'Withdraw' }
];

const handleFilter = () => {
    emit('filter', {
        searchQuery: searchQuery.value,
        fromDate: fromDate.value,
        toDate: toDate.value,
        transactionType: transactionType.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-white text-xl font-bold">Filters</h2>
            </div>

            <!-- Users Filter -->
            <div class="mb-6">
                <!-- <label class="block text-gray-400 mb-2">Users</label> -->
                <TextInput
                    v-model="searchQuery"
                    placeholder="Search users"
                    icon="user-search"
                    label="Users"
                />
            </div>

            <div class="h-px bg-ex-gray0 dark:bg-dark-ex-gray2 my-3"></div>

            <!-- Date Filter -->
            <div class="mb-6">
                <label class="block text-gray-400 mb-4">Date</label>
                <div class="space-y-4">
                    <Dropdown
                        v-model="fromDate"
                        :options="dateOptions"
                        label="From Date"
                        placeholder="Select from date"
                        icon="Calendar-3"
                    />
                    <Dropdown
                        v-model="toDate"
                        :options="dateOptions"
                        label="To Date"
                        placeholder="Select to date"
                        icon="Calendar-3"
                    />
                </div>
            </div>

            <div class="h-px bg-ex-gray0 dark:bg-dark-ex-gray2 my-3"></div>

            <!-- Transaction Type Filter -->
            <div class="mb-6">
                <label class="block text-ex-gray0 dark:text-ex-gray1 mb-4">Transaction Type</label>
                <Dropdown
                    v-model="transactionType"
                    :options="transactionTypes"
                    label="type"
                    placeholder="Select transaction type"
                    icon="Calendar-3"
                />
            </div>

            <!-- Search Button -->
            <div class="flex flex-row gap-2">
                <button @click="$emit('update:show', false)" class="w-full bg-ex-black4 text-white py-3 px-4 rounded-2xl hover:bg-green-600 transition-colors">Close</button>
                <button
                @click="handleFilter"
                class="w-full bg-ex-success text-white py-3 px-4 rounded-2xl hover:bg-green-600 transition-colors"
            >
                Search
            </button>
            </div>
        </div>
    </BaseModal>
</template>