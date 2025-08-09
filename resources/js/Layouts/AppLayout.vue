<script setup>
import {ref, provide, onMounted, onUnmounted, watch} from 'vue';
import Icon from '@/Components/Icon.vue';
import {Link, router, usePage} from '@inertiajs/vue3';
import {useDarkMode} from '@/composables/useDarkMode';
import {useI18n} from 'vue-i18n';
import {usePushNotifications} from '@/composables/usePushNotifications';
import {useNotificationPolling} from '@/composables/useNotificationPolling';
import {useCsrfToken} from '@/composables/useCsrfToken';
import UpdatePrompt from '@/Components/UpdatePrompt.vue';
import ToastContainer from '@/Components/ToastContainer.vue';
import PushNotificationPrompt from '@/Components/PushNotificationPrompt.vue';
import NotificationPopup from '@/Components/NotificationPopup.vue';

const {t} = useI18n();
const $page = usePage();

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
const {isDark} = useDarkMode();

// Initialize push notifications
const {isSupported, isPermissionGranted, initialize} = usePushNotifications();

const staticPages = ref([]);

// Initialize notification polling
const {
    showPopup,
    currentNotification,
    startPolling,
    stopPolling,
    closePopup
} = useNotificationPolling();
const {getValidCsrfToken} = useCsrfToken();

const currentLanguage = ref(localStorage.getItem('language') || 'en');

// Start polling when component mounts (only if user is authenticated)
onMounted(async () => {
    if ($page.props.auth?.user) {
        // Add a delay to ensure authentication is complete
        setTimeout(async () => {
            await startPolling();
        }, 1000);
    }

    // Wait 50 seconds for Ziggy routes to be properly generated before fetching static pages
    setTimeout(async () => {
        try {
            const csrfToken = await getValidCsrfToken();
            if (!csrfToken) {
                console.error('CSRF token not found');
                return;
            }

            const formData = new FormData();
            formData.append('_token', csrfToken);

            const response = await fetch(route('pages.index', {show: 'app'}), {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                const data = await response.json();

                if (data.length > 0) {
                    data.forEach((page) => {
                        const item = {
                            label: page.label,
                            icon: 'paper',
                            slug: page.slug
                        };

                        staticPages.value.push(item);
                    });
                }
            }
        } catch (error) {
            console.error('Error fetching static pages:', error);
        }
    }, 50000); // 50 seconds delay
});

// Watch for authentication changes
watch(() => $page.props.auth?.user, async (user) => {
    if (user) {
        // Add a delay to ensure authentication is complete
        setTimeout(async () => {
            await startPolling();
        }, 1000);
    } else {
        stopPolling();
    }
});

// Stop polling when component unmounts
onUnmounted(() => {
    stopPolling();
});

const menuItems = [
    {
        name: t('common.home'),
        icon: 'Home-2',
        route: route('dashboard'),
        url: '/dashboard',
        activeIcon: 'Component',
        showOnMobile: true,
        showOnDesktop: true
    },
    {
        name: t('common.wallet'),
        icon: 'Wallet-3',
        badge: $page.props.badges?.wallet || 0,
        route: route('wallet.index'),
        url: '/wallet',
        activeIcon: 'Wallet',
        showOnMobile: true,
        showOnDesktop: true
    },
    {
        name: t('common.transaction'),
        icon: 'Swap-3',
        badge: $page.props.badges?.transactions || 0,
        route: route('transaction.index'),
        url: '/transactions',
        activeIcon: 'Swap',
        showOnMobile: true,
        showOnDesktop: true
    },
    {
        name: t('common.chat'),
        icon: 'Chat-3',
        badge: $page.props.badges?.chat || 0,
        route: route('chat.index'),
        url: '/chat',
        activeIcon: 'Chat',
        showOnMobile: true,
        showOnDesktop: true
    },
    {
        name: t('common.profile'),
        icon: 'Profile-3',
        route: route('profile.index'),
        url: '/profile',
        activeIcon: 'Profile',
        showOnMobile: true,
        showOnDesktop: false
    },
    {
        name: t('menu.settings'),
        icon: 'Setting-3',
        route: route('profile.settings'),
        url: '/settings',
        activeIcon: 'Setting',
        showOnMobile: false,
        showOnDesktop: true
    }
];

const DesktopMenuItems = menuItems.filter(item => item.showOnDesktop);
const MobileMenuItems = menuItems.filter(item => item.showOnMobile);

const handleLogout = async () => {
    try {
        // Get valid CSRF token
        const csrfToken = await getValidCsrfToken();
        if (!csrfToken) {
            console.error('CSRF token not found');
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('_token', csrfToken);

        // Make AJAX request
        const response = await fetch(route('logout'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData
        });

        if (response.ok) {
            // Success - redirect to login
            const data = await response.json();
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.href = route('login');
            }
        } else {
            console.error('Logout failed:', response.status);
            // Fallback to direct redirect
            window.location.href = route('login');
        }
    } catch (error) {
        console.error('Logout error:', error);
        // Fallback to direct redirect
        window.location.href = route('login');
    }
};

</script>

<template>
    <div class="min-h-screen bg-ex-black dark:bg-dark-ex-gray1 z-50">
        <!-- Desktop Sidebar - hidden on mobile and tablet -->
        <aside :class="[
            'fixed left-0 top-0 h-full bg-white dark:bg-dark-ex-white border-r border-ex-gray2 dark:border-ex-black2 transition-all duration-300 hidden lg:block',
            isCollapsed ? 'w-[100px]' : 'w-[280px]'
        ]">
            <div class="flex flex-col h-full p-2">
                <div class="flex items-center space-x-3 mb-12">
                    <img src="/logo.svg" alt="Logo" class="w-10 h-10"/>
                    <span v-if="!isCollapsed" class="text-ex-black1 dark:text-ex-white text-xl font-semibold"><span
                        class="text-ex-success">Safe</span>Pocket</span>
                </div>

                <nav class="flex-1">
                    <ul class="space-y-4">
                        <li v-for="item in DesktopMenuItems" :key="item.name">
                            <Link :href="item.route"
                                  class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white group">
                                <div class="flex items-center">
                                    <Icon :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon"
                                          size="2xl"/>
                                    <span v-if="!isCollapsed" class="ml-3">{{ item.name }}</span>
                                </div>
                                <span v-if="item.badge && item.badge > 0"
                                      class="ml-3 bg-ex-error text-ex-white px-2 py-1 rounded-full text-xs">
                                    <span v-if="item.badge > 2">+2</span>
                                    <span v-else>{{ item.badge }}</span>
                                </span>
                            </Link>
                        </li>
                    </ul>
                </nav>

                <div class="flex flex-col space-y-4">
                    <Link :href="route('profile.index')"
                          class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white group">
                        <Icon name="Profile-3" size="2xl"/>
                        <span v-if="!isCollapsed" class="ml-3">{{ t('common.profile') }}</span>
                    </Link>
                    <Link v-for="page in staticPages" :key="page.slug"
                          :href="route('page', {slug: page.slug})"
                          class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white group">
                        <Icon name="notepad" size="2xl"/>
                        <span v-if="!isCollapsed" class="ml-3">{{ page.label[currentLanguage] }}</span>
                    </Link>
                    <Link @click="handleLogout"
                          class="flex text-ex-error dark:text-ex-error items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 dark:text-ex-error hover:text-ex-black1 dark:hover:text-ex-error group">
                        <Icon name="Logout-3" size="2xl"/>
                        <span v-if="!isCollapsed" class="ml-3">{{ t('signOut.signOut') }}</span>
                    </Link>

                    <button @click="toggleCollapse"
                            class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-gray1 dark:hover:bg-ex-black2 text-ex-gray5 dark:text-ex-gray0 hover:text-ex-black1 dark:hover:text-ex-white">
                        <Icon :name="isCollapsed ? 'arrow-right-2' : 'arrow-left-2'" size="2xl"/>
                        <span v-if="!isCollapsed" class="ml-3">{{ t('common.collapse') }}</span>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Mobile Bottom Navigation -->
        <nav v-if="!hideBottomNav"
             class="fixed bottom-4 left-4 right-4 dark:bg-dark-ex-white bg-ex-white rounded-3xl lg:hidden shadow-[0_4px_20px_rgba(255,255,255,0.05)] z-50">
            <div class="flex justify-around items-center h-16">
                <Link v-for="item in MobileMenuItems" :key="item.name" :href="item.route"
                      class="flex flex-col items-center justify-center flex-1 h-full text-ex-gray5 dark:text-ex-gray0"
                      :class="{ 'text-ex-black2 dark:text-ex-white': $page.url.startsWith(item.url) }">
                    <Icon :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon" size="2xl"/>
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

        <UpdatePrompt/>
        <ToastContainer/>
        <PushNotificationPrompt/>

        <!-- Notification Popup -->
        <NotificationPopup
            :show="showPopup"
            :notification="currentNotification"
            @close="closePopup"
        />
    </div>
</template>
