<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['update:show', 'save']);

const activeTab = ref('new');
const selectedAddress = ref(null);

const addresses = [
    {
        id: 1,
        type: 'Home',
        address: '123 Main Street, New York, NY 10001'
    },
    {
        id: 2,
        type: 'Office',
        address: '456 Business Ave, New York, NY 10002'
    }
];

const save = () => {
    if (selectedAddress.value) {
        emit('save', { address: selectedAddress.value });
        emit('update:show', false);
    }
};
</script>

<template>
    <BaseModal 
        :show="show" 
        title="Delivery Address"
        subtitle="Please Select The Buyer's Address."
        @update:show="$emit('update:show', $event)"
    >
        <div class="space-y-4">
            <div class="flex gap-4 bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                <button 
                    class="flex-1 py-3 rounded-xl text-center"
                    :class="activeTab === 'new' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                    @click="activeTab = 'new'"
                >
                    New Address
                </button>
                <button 
                    class="flex-1 py-3 rounded-xl text-center"
                    :class="activeTab === 'saved' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                    @click="activeTab = 'saved'"
                >
                    Saved Address
                </button>
            </div>

            <div class="space-y-3">
                <div v-for="address in addresses" :key="address.id"
                    class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                    :class="{ 'border-ex-success dark:border-dark-ex-success': selectedAddress?.id === address.id }"
                    @click="selectedAddress = address"
                >
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-ex-black2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray5 p-0.5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center">
                            <Icon name="Location" size="2xl" />
                        </div>
                        <div>
                            <div class="font-medium text-white">{{ address.type }}</div>
                            <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ address.address }}</div>
                        </div>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center"
                        :class="selectedAddress?.id === address.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-gray3'"
                    >
                        <Icon name="Tick-Square" size="2xl" />
                    </div>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedAddress"
        >
            Done
        </button>
    </BaseModal>
</template> 