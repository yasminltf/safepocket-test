<script setup>
import { ref, provide } from 'vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import { useDarkMode } from '@/composables/useDarkMode';
import { useI18n } from 'vue-i18n';
import UpdatePrompt from '@/Components/UpdatePrompt.vue';
import ToastContainer from '@/Components/ToastContainer.vue';

const { t } = useI18n();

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

// Initialize dark mode at the app layout level
const { isDark } = useDarkMode();

const menuItems = [
    { name: t('common.home'), icon: 'Home-2', route: route('dashboard'), url: '/dashboard', activeIcon: 'Component' },
    { name: t('common.wallet'), icon: 'Wallet-3', route: route('wallet.index'), url: '/wallet', activeIcon: 'Wallet' },
    { name: t('common.transaction'), icon: 'Swap-3', route: route('transaction.index'), url: '/transactions', activeIcon: 'Swap' },
    { name: t('common.chat'), icon: 'Chat-3', route: route('chat.index'), url: '/chat', activeIcon: 'Chat' },
    { name: t('common.profile'), icon: 'Profile-3', route: route('profile.index'), url: '/profile', activeIcon: 'Profile' }
];
</script>

<template>
    <div class="min-h-screen bg-ex-black dark:bg-dark-ex-gray1 z-50">
        <!-- Desktop Sidebar - hidden on mobile and tablet -->
        <aside :class="[
            'fixed left-0 top-0 h-full bg-white dark:bg-dark-ex-white border-r border-ex-gray2 dark:border-ex-black2 transition-all duration-300 hidden lg:block',
            isCollapsed ? 'w-[100px]' : 'w-[280px]'
        ]">
            <div class="flex flex-col h-full p-6">
                <div class="flex items-center space-x-3 mb-12">
                    <img src="/logo.svg" alt="Logo" class="w-10 h-10" />
                    <span v-if="!isCollapsed" class="text-ex-black1 dark:text-ex-white text-xl font-semibold">SafePocket</span>
                </div>

                <nav class="flex-1">
                    <ul class="space-y-4">
                        <li v-for="item in menuItems" :key="item.name">
                            <Link :href="item.route" 
                                class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white group">
                                <Icon :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">{{ item.name }}</span>
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('agreement')" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white group">
                                <Icon name="judge" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">{{ t('common.userAgreement') }}</span>
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('privacy')" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white group">
                                <Icon name="security" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">{{ t('common.privacyPolicy') }}</span>
                            </Link>
                        </li>
                    </ul>
                </nav>

                <button @click="toggleCollapse" 
                    class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white">
                    <Icon :name="isCollapsed ? 'arrow-right-2' : 'arrow-left-2'" size="2xl" />
                    <span v-if="!isCollapsed" class="ml-3">{{ t('common.collapse') }}</span>
                </button>
            </div>
        </aside>

        <!-- Mobile Bottom Navigation -->
        <nav v-if="!hideBottomNav" class="fixed bottom-4 left-4 right-4 dark:bg-dark-ex-white bg-ex-white rounded-3xl lg:hidden shadow-[0_4px_20px_rgba(255,255,255,0.05)] z-50">
            <div class="flex justify-around items-center h-16">
                <Link v-for="item in menuItems" :key="item.name" :href="item.route"
                    class="flex flex-col items-center justify-center flex-1 h-full text-ex-gray5 dark:text-ex-gray0"
                    :class="{ 'text-ex-black2 dark:text-ex-white': $page.url.startsWith(item.url) }">
                    <Icon :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon" size="2xl" />
                    <span class="text-xs mt-1 font-semibold">{{ item.name }}</span>
                </Link>
            </div>
        </nav>

        <!-- Main Content -->
        <main :class="[
            'transition-all duration-300 min-h-screen',
            { 'lg:ml-[280px]': !isCollapsed },
            { 'lg:ml-[100px]': isCollapsed },
            { 'pb-20': !hideBottomNav }
        ]">
            <slot></slot>
        </main>

        <UpdatePrompt />
        <ToastContainer />
    </div>
</template>
