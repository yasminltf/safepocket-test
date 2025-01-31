<script setup>
import { ref, provide } from 'vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    hideBottomNav: {
        type: Boolean,
        default: false
    }
});

const isCollapsed = ref(false);
provide('isCollapsed', isCollapsed);

const toggleCollapse = () => {
    isCollapsed.value = !isCollapsed.value;
};

const menuItems = [
    { name: 'Home', icon: 'Home-2', route: route('dashboard'), url: '/dashboard', activeIcon: 'Component' },
    { name: 'Wallet', icon: 'Wallet-3', route: route('wallet.index'), url: '/wallet', activeIcon: 'Wallet' },
    { name: 'Transaction', icon: 'Swap-3', route: route('transaction.index'), url: '/transactions', activeIcon: 'Swap' },
    { name: 'Chat', icon: 'Chat-3', route: route('chat.index'), url: '/chat', activeIcon: 'Chat' },
    { name: 'Profile', icon: 'Profile-3', route: route('profile.index'), url: '/profile', activeIcon: 'Profile' },
];
</script>

<template>
    <div class="min-h-screen dark:bg-dark-ex-gray1 bg-ex-white z-50">
        <!-- Desktop Sidebar - hidden on mobile and tablet -->
        <aside :class="[
            'fixed left-0 top-0 h-full dark:bg-dark-ex-white border-r border-ex-black2 transition-all duration-300 hidden lg:block',
            isCollapsed ? 'w-[100px]' : 'w-[280px]'
        ]">
            <div class="flex flex-col h-full p-6">
                <div class="flex items-center space-x-3 mb-12">
                    <img src="/logo.svg" alt="Logo" class="w-10 h-10" />
                    <span v-if="!isCollapsed" class="text-ex-white text-xl font-semibold">SafePocket</span>
                </div>

                <nav class="flex-1">
                    <ul class="space-y-4">
                        <li v-for="item in menuItems" :key="item.name">
                            <Link :href="item.route" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">{{ item.name }}</span>
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('agreement')" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="judge" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">User Agreement</span>
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('privacy')" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="security" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Privacy and Policy</span>
                            </Link>
                        </li>
                    </ul>
                </nav>

                <button @click="toggleCollapse" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white mt-auto">
                    <Icon name="Arrow---Left" size="2xl" :class="{ 'rotate-180': isCollapsed }" />
                    <span v-if="!isCollapsed" class="ml-3">Collapse</span>
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main :class="[
            'transition-all duration-300',
            isCollapsed ? 'lg:ml-[100px]' : 'lg:ml-[280px]'
        ]">
            <slot></slot>
        </main>

        <!-- Mobile and Tablet Bottom Navigation -->
        <nav v-if="!hideBottomNav" class="fixed bottom-4 left-4 right-4 dark:bg-dark-ex-white bg-ex-white rounded-3xl lg:hidden shadow-[0_4px_20px_rgba(255,255,255,0.05)] z-50">
            <div class="flex justify-around items-center py-3">
                <Link :href="route('dashboard')" class="flex flex-col items-center" :class="{'dark:text-ex-gray0': $page.url === '/dashboard', 'dark:text-gray-500': $page.url !== '/dashboard'}">
                    <div class="flex flex-col items-center">
                        <Icon :name="$page.url === '/dashboard' ? 'Component' : 'Home-2'" size="2xl" />
                        <span class="text-xs mt-1">Home</span>
                        <div v-if="$page.url === '/dashboard'" class="absolute bottom-0 w-[60px] h-[2px] bg-ex-gray4"></div>
                    </div>
                </Link>
                <Link :href="route('wallet.index')" class="flex flex-col items-center" :class="{'dark:text-ex-gray0': $page.url.startsWith('/wallet'), 'dark:text-gray-500': !$page.url.startsWith('/wallet')}">
                    <div class="flex flex-col items-center">
                        <Icon :name="$page.url.startsWith('/wallet') ? 'Wallet' : 'Wallet-3'" size="2xl" />
                        <span class="text-xs mt-1">Wallet</span>
                        <div v-if="$page.url.startsWith('/wallet')" class="absolute bottom-0 w-[60px] h-[2px] bg-ex-gray4"></div>
                    </div>
                </Link>
                <Link :href="route('transaction.index')" class="flex flex-col items-center" :class="{'dark:text-ex-gray0': $page.url.startsWith('/transaction'), 'dark:text-gray-500': !$page.url.startsWith('/transaction')}">
                    <div class="flex flex-col items-center">
                        <Icon :name="$page.url.startsWith('/transactions') ? 'Swap' : 'Swap-3'" size="2xl" />
                        <span class="text-xs mt-1">Transactions</span>
                        <div v-if="$page.url.startsWith('/transactions')" class="absolute bottom-0 w-[60px] h-[2px] bg-ex-gray4"></div>
                    </div>
                </Link>
                <Link :href="route('chat.index')" class="flex flex-col items-center" :class="{'dark:text-ex-gray0': $page.url.startsWith('/chat'), 'dark:text-gray-500': !$page.url.startsWith('/chat')}">
                    <div class="flex flex-col items-center">
                        <Icon :name="$page.url.startsWith('/chat') ? 'Chat' : 'Chat-3'" size="2xl" />
                        <span class="text-xs mt-1">Chat</span>
                        <div v-if="$page.url.startsWith('/chat')" class="absolute bottom-0 w-[60px] h-[2px] bg-ex-gray4"></div>
                    </div>
                </Link>
                <Link :href="route('profile.index')" class="flex flex-col items-center" :class="{'dark:text-ex-gray0': $page.url.startsWith('/profile'), 'dark:text-gray-500': !$page.url.startsWith('/profile')}">
                    <div class="flex flex-col items-center">
                        <Icon :name="$page.url.startsWith('/profile') ? 'Profile' : 'Profile-3'" size="2xl" />
                        <span class="text-xs mt-1">Profile</span>
                        <div v-if="$page.url.startsWith('/profile')" class="absolute bottom-0 w-[60px] h-[2px] bg-ex-gray4"></div>
                    </div>
                </Link>
            </div>
        </nav>
    </div>
</template>
