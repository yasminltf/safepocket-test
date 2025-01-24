<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['update:show', 'save']);

const searchQuery = ref('');
const selectedUser = ref(null);

// Mock data for recent transactions
const recentUsers = [
    {
        id: 1,
        name: 'Emma Stone',
        username: '@Emmastone',
        avatar: '/path-to-avatar',
        verified: true
    },
    {
        id: 2,
        name: 'Diana Andreson',
        username: '@Emmastone',
        avatar: '/path-to-avatar',
        verified: true
    },
    {
        id: 3,
        name: 'Rrebeca Swy',
        username: '@Emmastone',
        avatar: '/path-to-avatar',
        verified: true
    }
];

const save = () => {
    if (selectedUser.value) {
        emit('save', { user: selectedUser.value });
        emit('update:show', false);
    }
};
</script>

<template>
    <BaseModal :show="show" title="Add Buyer User" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <div class="relative">
                <Icon name="Search" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" size="xl" />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Email, Username Or Phone Number"
                    class="w-full bg-[#1E1E1E] text-white rounded-xl pl-12 pr-4 py-4 placeholder-gray-500"
                />
                <button v-if="searchQuery" @click="searchQuery = ''" class="absolute right-4 top-1/2 -translate-y-1/2">
                    <Icon name="Close" size="xl" class="text-gray-400" />
                </button>
            </div>

            <div class="mt-6">
                <div class="flex items-center gap-2 mb-4">
                    <Icon name="Clock" size="xl" class="text-gray-400" />
                    <span class="text-gray-400">People You Have Transaction With Recently.</span>
                </div>

                <div class="space-y-2">
                    <div v-for="user in recentUsers" :key="user.id"
                        class="bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between cursor-pointer"
                        :class="{ 'border-2 border-[#00FF85]': selectedUser?.id === user.id }"
                        @click="selectedUser = user"
                    >
                        <div class="flex items-center gap-4">
                            <img :src="user.avatar" :alt="user.name" class="w-12 h-12 rounded-full bg-gray-700" />
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-white">{{ user.name }}</span>
                                    <Icon v-if="user.verified" name="Verified" size="sm" class="text-[#00FF85]" />
                                </div>
                                <div class="text-sm text-gray-400">{{ user.username }}</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 border-gray-400 flex items-center justify-center"
                            :class="{ 'bg-[#00FF85] border-[#00FF85]': selectedUser?.id === user.id }"
                        >
                            <Icon v-if="selectedUser?.id === user.id" name="Check" size="sm" class="text-black" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-[#00FF85] text-white rounded-xl py-4 mt-6 flex items-center justify-center"
            :disabled="!selectedUser"
        >
            Done
        </button>
    </BaseModal>
</template> 