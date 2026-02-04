<script setup>
import { ref, watch, computed } from 'vue';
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

const isValidEmail = computed(() => {
    const email = (searchQuery.value || '').trim();
    // Simple email regex; backend will validate strictly
    return /[^@\s]+@[^@\s]+\.[^@\s]+/.test(email);
});

watch(searchQuery, () => {
    if (searchQuery.value.length > 0) {
        fetchRecentUsers();
    } else {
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

const refreshUsers = () => {
    fetchRecentUsers();
};

fetchRecentUsers();

const save = async () => {
    if (selectedUser.value) {
        emit('save', {
            user: {
                ...selectedUser.value,
                role: props.role.toLowerCase()
            }
        });
        emit('update:show', false);
        return;
    }

    // When no user selected but valid email entered, check if email exists in system
    if (isValidEmail.value) {
        const email = searchQuery.value.trim();

        try {
            // Check if email exists in our system
            const response = await axios.post('/api/transactions/check-email', { email });

            if (response.data.user) {
                // User exists - emit user data from database
                emit('save', {
                    user: {
                        ...response.data.user,
                        role: props.role.toLowerCase()
                    }
                });
            } else {
                // User doesn't exist - emit email for invite
                emit('save', {
                    user: {
                        id: null,
                        name: email,
                        username: email,
                        email,
                        avatar: null,
                        verified: false,
                        role: props.role.toLowerCase(),
                        is_external: true,
                    }
                });
            }
            emit('update:show', false);
        } catch (error) {
            console.error('Error checking email:', error);
            // Fallback to email-only behavior on error
            emit('save', {
                user: {
                    id: null,
                    name: email,
                    username: email,
                    email,
                    avatar: null,
                    verified: false,
                    role: props.role.toLowerCase(),
                    is_external: true,
                }
            });
            emit('update:show', false);
        }
    }
};
</script>

<template>
    <BaseModal :show="show" :title="`Add ${role} User`" :scrollable="false" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col h-full max-h-[80vh]">
            <!-- Fixed Search Section -->
            <div class="flex-shrink-0 space-y-4">
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2">
                        <Icon name="Search" class="text-gray-400" size="xl" />
                    </div>
                    <TextInput v-model="searchQuery" placeholder="Email, Username Or Phone Number"
                        label="Search by Email, Username Or Phone Number" icon="Search-3" class="w-full mt-1" />
                </div>

                <!-- Header section with refresh icon -->
                <div v-if="searchQuery.length === 0"
                    class="flex items-center gap-2 mb-6 text-ex-black1 dark:text-dark-ex-black1">
                    <div class="text-ex-black1 dark:text-dark-ex-black1">
                        <Icon name="time--quarter" size="xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-dark-ex-black1">{{ $t('transaction.recent_transactions')
                        }}</span>
                </div>

                <!-- Search results header -->
                <div v-else class="flex items-center gap-2 mb-6 text-ex-black1 dark:text-dark-ex-black1">
                    <div class="text-ex-black1 dark:text-dark-ex-black1">
                        <Icon name="Search" size="xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-dark-ex-black1">{{ $t('transaction.searchResults') }}</span>
                </div>
            </div>

            <!-- Scrollable Users List -->
            <div class="flex-1 overflow-y-auto min-h-0 mt-2">
                <div class="space-y-3">
                    <div v-if="loading" class="flex justify-center items-center h-full">
                        <div
                            class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success dark:border-dark-ex-success">
                        </div>
                    </div>
                    <div v-else-if="recentUsers.length === 0" class="text-center py-8">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5 mb-4">
                            <Icon name="Profile" size="4xl" />
                        </div>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5">
                            {{ searchQuery.length === 0 ? $t('transaction.noRecentTransactions') :
                                $t('transaction.noSearchResults') }}
                        </p>
                    </div>
                    <div v-else v-for="user in recentUsers" :key="user.id"
                        class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                        :class="{ 'border-ex-success dark:border-dark-ex-success bg-ex-gray1 dark:bg-dark-ex-gray1': selectedUser?.id === user.id }"
                        @click="selectedUser = user">
                        <div class="flex items-center gap-4">
                            <img :src="user.avatar" :alt="user.name"
                                class="w-12 h-12 rounded-full border border-ex-black1 dark:border-dark-ex-gray2 p-0.5" />
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">{{ user.name
                                        }}</span>
                                    <div class="text-ex-success dark:text-dark-ex-success">
                                        <Icon v-if="user.verified" name="verify" size="sm" />
                                    </div>
                                </div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ user.username }}</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 flex items-center justify-center"
                            :class="selectedUser?.id === user.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fixed Footer -->
            <div class="flex-shrink-0 mt-6">
                <button @click="save"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 flex items-center justify-center text-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="!selectedUser && !isValidEmail">
                    Done
                </button>
            </div>
        </div>
    </BaseModal>
</template>

<style scoped>
.dark-theme {
    background: #121212;
}
</style>
