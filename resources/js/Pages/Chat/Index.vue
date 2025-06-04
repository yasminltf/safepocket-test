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

const chats = ref([
    {
        id: 1,
        name: 'Arash',
        role: 'Buyer',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=1',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'Hi Arash! Please Pay The Amount S...',
    },
    {
        id: 2,
        name: 'Sina',
        role: 'Buyer',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=2',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'I Have Confirmed The Transacti...',
    },
    {
        id: 3,
        name: 'David',
        role: 'Buyer',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=3',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'Hi Arash! Please Pay The Amou...',
        status: 'Completed'
    },
    {
        id: 4,
        name: 'Hamed',
        role: 'Seller',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=4',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'Hi Arash! Please Pay The Amount S...',
        status: 'Canceled'
    },
    {
        id: 5,
        name: 'Mohammad',
        role: 'Buyer',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=5',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'Hi Arash! Please Pay The Amount S...',
        status: 'Completed'
    },
    {
        id: 6,
        name: 'Ali',
        role: 'Seller',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=6',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'Hi Arash! Please Pay The Amount S...',
        status: 'Canceled'
    },
    {
        id: 7,
        name: 'Reza',
        role: 'Seller',
        phone: '+989336670092',
        time: '16:50',
        avatar: 'https://i.pravatar.cc/150?img=7',
        product: 'MacBook Air 13-Inch With M2 Chip',
        price: '999.00',
        message: 'Hi Arash! Please Pay The Amount S...',
        status: 'Completed'
    },
])

const getStatusClass = (status) => {
    switch (status.toLowerCase()) {
        case 'completed':
            return 'text-ex-success'
        case 'canceled':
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
                <div v-for="chat in chats" :key="chat.id">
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
                                <span v-if="chat.status" :class="getStatusClass(chat.status)" class="text-sm font-semibold">
                                    {{ $t('chat.status.' + chat.status.toLowerCase()) }}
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
