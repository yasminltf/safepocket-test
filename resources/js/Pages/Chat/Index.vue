<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref } from 'vue';
import TextInput from '@/Components/TextInput.vue';
import { Link } from '@inertiajs/vue3';
import ChatOptionsTooltip from "@/Components/Chat/ChatOptionsTooltip.vue";
const isCollapsed = ref(false);
const toggleMenu = () => {
    isCollapsed.value = !isCollapsed.value;
};

const props = defineProps({
    chats: {
        type: Array,
        default: () => []
    }
});

const getStatusClass = (status) => {
    if (!status || typeof status !== 'string') {
        return 'text-ex-gray4';
    }
    
    switch (status.toLowerCase()) {
        case 'successful':
        case 'delivered':
            return 'text-ex-success'
        case 'canceled':
        case 'expired':
            return 'text-ex-error'
        default:
            return 'text-ex-gray4'
    }
}

let activeChatTooltip = ref(null);

const reportProblem = (chatId) => {
    location.href = route('chat.show', chatId);
};

const openChat = (chatId) => {
    location.href = route('chat.show', chatId);
};

const closeTransaction = () => {
    console.log('close transaction');
};
</script>

<template>
    <AppLayout>
        <!-- Header -->
        <div
            class="dark:bg-dark-ex-white bg-ex-black flex items-center mt-12 px-6 pb-12 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black">
            <h1 class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl ml-4">{{ $t('chat.title') }}</h1>
        </div>

        <div class="dark:bg-dark-ex-gray1 bg-ex-black h-screen">
            <div class="top-[88px] left-0 right-0 px-6 py-6 bg-ex-black dark:bg-dark-ex-white">
                <!-- Search Bar -->
                <div class="relative flex items-center justify-between">
                    <TextInput :placeholder="$t('chat.searchPlaceholder')" icon="Search-3" icon-size="xl" :label="$t('chat.searchPlaceholder')" class="w-full" />
                    <button
                        class="ml-4 border border-ex-gray2 dark:border-ex-black1 text-ex-black1 dark:text-dark-ex-black4 rounded-xl p-3"
                        :title="$t('chat.filter')">
                        <Icon name="Filter-3" size="xl" />
                    </button>
                </div>
            </div>

            <!-- Chat List -->
            <div class="flex-1 overflow-y-auto px-4 mt-4">
                <div v-if="props.chats.length === 0" class="text-center py-8">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-lg">
                        {{ $t('chat.noChats') }}
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mt-2">
                        {{ $t('chat.noChatsDescription') }}
                    </div>
                </div>
                <div v-for="chat in props.chats" :key="chat.id">
                    <Link :href="route('chat.show', chat.id)"
                          class="mb-4 bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 flex gap-2 border border-ex-gray2 dark:border-dark-ex-gray2 relative">
                        <!-- Left Side -->
                        <div class="flex flex-col items-center mt-2">
                            <img :src="chat.avatar" class="w-8 h-8 rounded-full" :alt="chat.name" />
                            <div class="border-l-2 border-dotted border-ex-gray4 dark:border-dark-ex-gray3 h-full"></div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="package-box-01" size="xl"/>
                            </div>
                        </div>

                        <!-- Middle Section -->
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="text-ex-black1 dark:text-dark-ex-black3 font-semibold text-sm">{{ chat.name }}</span>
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
                                      @click.prevent="activeChatTooltip === chat.id ? activeChatTooltip = null : activeChatTooltip = chat.id"/>
                            </div>
                            <div class="flex items-center gap-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="tick-double" size="xl" />
                                <span class="font-semibold">{{ chat.time }}</span>
                            </div>
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 font-semibold mt-2">${{ chat.price }}</span>
                        </div>

                        <ChatOptionsTooltip
                        :show="activeChatTooltip === chat.id"
                        :username="chat.name"
                        @report="reportProblem(chat.id)"
                        @open="openChat(chat.id)"
                        @closeTransaction="closeTransaction"/>
                    </Link>
                </div>
            </div>
        </div>

    </AppLayout>
</template>

<style scoped>
.router-link-active {
    color: theme('colors.ex-info');
}
</style>
