<script setup>
import { ref, provide } from 'vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';

const isCollapsed = ref(false);
provide('isCollapsed', isCollapsed);

const toggleCollapse = () => {
    isCollapsed.value = !isCollapsed.value;
};

const menuItems = [
    { name: 'Home', icon: 'Component', route: '/dashboard' },
    { name: 'Wallet', icon: 'Wallet-3', route: '/wallet' },
    { name: 'Transaction', icon: 'Swap', route: '/transaction' },
    { name: 'Chat', icon: 'Chat-3', route: '/chat' },
    { name: 'Profile', icon: 'Profile-3', route: '/profile' },
];
</script>

<template>
    <div class="min-h-screen bg-ex-black4">
        <!-- Desktop Sidebar - hidden on mobile and tablet -->
        <aside :class="[
            'fixed left-0 top-0 h-full bg-ex-black3 border-r border-ex-black2 transition-all duration-300 hidden lg:block',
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
                                <Icon :name="item.icon" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">{{ item.name }}</span>
                            </Link>
                        </li>
                        <li>
                            <Link href="/agreement" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="judge" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">User Agreement</span>
                            </Link>
                        </li>
                        <li>
                            <Link href="/privacy" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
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

        <!-- Mobile and Tablet Bottom Navigation -->
        <nav class="fixed bottom-4 left-4 right-4 dark:bg-ex-black3 border dark:border-ex-black2 rounded-2xl lg:hidden">
            <div class="flex justify-around items-center h-16 max-w-2xl mx-auto px-4">
                <Link v-for="item in menuItems"
                      :key="item.name"
                      :href="item.route"
                      class="flex flex-col items-center justify-center flex-1 h-full dark:text-ex-gray0 hover:text-ex-white">
                    <Icon :name="item.icon" size="2xl" />
                    <span class="text-xs mt-1 font-semibold">{{ item.name }}</span>
                </Link>
            </div>
        </nav>

        <!-- Main Content -->
        <main :class="[
            'transition-all duration-300 pb-24 lg:pb-0',
            'lg:ml-[280px]',
            { 'lg:ml-[100px]': isCollapsed }
        ]">
            <slot></slot>
        </main>
    </div>
</template>
