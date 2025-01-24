<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            address: null
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const currentTab = ref('saved'); // 'saved' or 'new'
const selectedAddress = ref(props.initialData.address);

const savedAddresses = [
    {
        id: 'home',
        name: 'Home',
        address: 'Estonia-Harju-4996 Jadewood Farms New',
        isDefault: true
    },
    {
        id: 'office',
        name: 'Office',
        address: 'Estonia-Harju-4996 Office Street',
        isDefault: false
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
    <BaseModal :show="show" title="Delivery Address" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <!-- Tab Buttons -->
            <div class="flex gap-4">
                <button 
                    class="flex-1 py-3 rounded-xl text-center"
                    :class="currentTab === 'new' ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                    @click="currentTab = 'new'"
                >
                    New Address
                </button>
                <button 
                    class="flex-1 py-3 rounded-xl text-center"
                    :class="currentTab === 'saved' ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                    @click="currentTab = 'saved'"
                >
                    Saved Address
                </button>
            </div>

            <!-- Saved Addresses -->
            <div v-if="currentTab === 'saved'" class="space-y-2">
                <div v-for="address in savedAddresses" :key="address.id"
                    class="bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between cursor-pointer"
                    :class="{ 'border-2 border-[#00FF85]': selectedAddress?.id === address.id }"
                    @click="selectedAddress = address"
                >
                    <div class="flex items-center gap-4">
                        <div class="w-6 h-6 rounded-full border-2 border-gray-400 flex items-center justify-center"
                            :class="{ 'bg-[#00FF85] border-[#00FF85]': selectedAddress?.id === address.id }"
                        >
                            <Icon v-if="selectedAddress?.id === address.id" name="Check" size="sm" class="text-black" />
                        </div>
                        <div>
                            <div class="font-medium text-white">{{ address.name }}</div>
                            <div class="text-sm text-gray-400">{{ address.address }}</div>
                        </div>
                    </div>
                    <button class="text-gray-400">
                        <Icon name="More" size="xl" />
                    </button>
                </div>
            </div>

            <!-- New Address Form -->
            <div v-else class="space-y-4">
                <!-- Add new address form fields here -->
                <div class="text-gray-400">New address form coming soon...</div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-[#00FF85] text-white rounded-xl py-4 mt-6 flex items-center justify-center"
            :disabled="!selectedAddress"
        >
            Done
        </button>
    </BaseModal>
</template> 