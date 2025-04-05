<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';

const props = defineProps({
    show: Boolean,
    role: String
});

const emit = defineEmits(['update:show', 'save']);

const searchQuery = ref('');
const selectedUser = ref(null);

const recentUsers = ref([]);
const loading = ref(false);

watch(searchQuery, () => {
    if (searchQuery.value.length > 3) {
        fetchRecentUsers();
    }

    if (searchQuery.value.length === 0) {
        fetchRecentUsers();
    }
});

const fetchRecentUsers = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/transactions/recent-users', {
            params: {
                search: searchQuery.value
            }
        });
        recentUsers.value = response.data;
    } catch (error) {
        console.error('Error fetching recent users:', error);
        recentUsers.value = [];
    } finally {
        loading.value = false;
    }
};

fetchRecentUsers();

const save = () => {
    if (selectedUser.value) {
        emit('save', {
            user: {
                ...selectedUser.value,
                role: props.role.toLowerCase()
            }
        });
        emit('update:show', false);
    }
};
</script>

<template>
    <BaseModal :show="show" :title="`Add ${role} User`" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <div class="relative">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <Icon name="Search" class="text-gray-400" size="xl" />
                </div>
                <TextInput v-model="searchQuery" placeholder="Email, Username Or Phone Number"
                    label="Search by Email, Username Or Phone Number" icon="Search-3" class="w-full mt-1" />
            </div>

            <div class="mt-6">
                <div v-if="searchQuery.length <= 3" class="flex items-center gap-2 mb-6 text-ex-black1 dark:text-dark-ex-black1">
                    <div>
                        <Icon name="time--quarter" size="xl" />
                    </div>
                    <span>{{ $t('transaction.recent_transactions') }}</span>
                </div>

                <div class="space-y-3">
                    <div v-if="loading" class="flex justify-center items-center h-full">
                        <div
                            class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success dark:border-dark-ex-success">
                        </div>
                    </div>
                    <div v-else v-for="user in recentUsers" :key="user.id"
                        class="bg-ex-black dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                        :class="{ 'border-ex-success dark:border-dark-ex-success': selectedUser?.id === user.id }"
                        @click="selectedUser = user">
                        <div class="flex items-center gap-4">
                            <img :src="user.avatar" :alt="user.name" class="w-12 h-12 rounded-full" />
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-white">{{ user.name }}</span>
                                    <div class="text-ex-success dark:text-dark-ex-success mt-1">
                                        <Icon v-if="user.verified" name="verify" size="lg" />
                                    </div>
                                </div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ user.username }}</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 flex items-center justify-center"
                            :class="selectedUser?.id === user.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedUser">
            Done
        </button>
    </BaseModal>
</template>

<style scoped>
.dark-theme {
    background: #121212;
}
</style>