<script setup>
import {ref, provide, onMounted, onUnmounted, watch} from 'vue';
import Icon from '@/Components/Icon.vue';
import {Link, router, usePage} from '@inertiajs/vue3';
import {useDarkMode} from '@/composables/useDarkMode';
import {useI18n} from 'vue-i18n';
// import {usePushNotifications} from '@/composables/usePushNotifications';
import {useNotificationPolling} from '@/composables/useNotificationPolling';
import {useCsrfToken} from '@/composables/useCsrfToken';
import UpdatePrompt from '@/Components/UpdatePrompt.vue';
import ToastContainer from '@/Components/ToastContainer.vue';
import PushNotificationPrompt from '@/Components/PushNotificationPrompt.vue';
import NotificationPopup from '@/Components/NotificationPopup.vue';
import EmailRequiredModal from "@/Components/Modals/EmailRequiredModal.vue";
import axios from 'axios';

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
// const {isSupported, isPermissionGranted, initialize} = usePushNotifications();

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

// Set up axios interceptors to handle device termination
const setupAxiosInterceptors = () => {
    // Response interceptor to handle device termination
    axios.interceptors.response.use(
        (response) => response,
        (error) => {
            if (error.response?.status === 401 && error.response?.data?.logout) {
                // Device has been terminated, redirect to login
                console.log('Device session terminated, redirecting to login');
                window.location.href = route('login');
                return Promise.reject(error);
            }
            return Promise.reject(error);
        }
    );
};

// Start polling when component mounts (only if user is authenticated)
onMounted(async () => {
    if ($page.props.auth?.user) {
        // Add a delay to ensure authentication is complete
        setTimeout(async () => {
            await startPolling();
        }, 1000);
    }

    // Set up global axios interceptor to handle device termination
    setupAxiosInterceptors();

    // Fetch static pages immediately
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
        icon: 'arrange-square-2',
        badge: $page.props.badges?.transactions || 0,
        route: route('transaction.index'),
        url: '/transactions',
        activeIcon: 'arrange-square-2',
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

            // Remove extra localStorage Item
            localStorage.removeItem('is_pwa_local');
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

const svgColor = ref(localStorage.getItem('theme') === 'light' ? '#717375' : '#ffffff');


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
                                    <svg v-if="$page.url.startsWith('/transaction') && item.url === '/transactions'" width="24" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2ZM10.93 17.15C10.93 17.25 10.91 17.34 10.87 17.44C10.79 17.62 10.65 17.77 10.46 17.85C10.37 17.89 10.27 17.91 10.17 17.91C10.07 17.91 9.98 17.89 9.88 17.85C9.79 17.81 9.71 17.76 9.64 17.69L6.6 14.65C6.31 14.36 6.31 13.88 6.6 13.59C6.89 13.3 7.37 13.3 7.66 13.59L9.42 15.35V6.85C9.42 6.44 9.76 6.1 10.17 6.1C10.58 6.1 10.92 6.44 10.92 6.85V17.15H10.93ZM17.39 10.42C17.24 10.57 17.05 10.64 16.86 10.64C16.67 10.64 16.48 10.57 16.33 10.42L14.57 8.66V17.16C14.57 17.57 14.23 17.91 13.82 17.91C13.41 17.91 13.07 17.57 13.07 17.16V6.85C13.07 6.75 13.09 6.66 13.13 6.56C13.21 6.38 13.35 6.23 13.54 6.15C13.72 6.07 13.93 6.07 14.11 6.15C14.2 6.19 14.28 6.24 14.35 6.31L17.39 9.35C17.68 9.65 17.68 10.12 17.39 10.42Z" :fill="svgColor"/>
                                    </svg>
                                    <Icon v-else :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon"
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
                          :href="`/page/${page.slug}`"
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
             class="fixed bottom-4 left-4 right-4 dark:bg-dark-ex-white bg-ex-white rounded-3xl lg:hidden shadow-lg drop-shadow-lg z-50">
            <div class="flex justify-around items-center h-16">
                <Link v-for="item in MobileMenuItems" :key="item.name" :href="item.route"
                      class="flex flex-col items-center justify-center flex-1 h-full text-ex-gray5 dark:text-ex-gray0"
                      :class="{ 'text-ex-black2 dark:text-ex-white': $page.url.startsWith(item.url) }">
                    <svg v-if="$page.url.startsWith('/transaction') && item.url === '/transactions'" width="24" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2ZM10.93 17.15C10.93 17.25 10.91 17.34 10.87 17.44C10.79 17.62 10.65 17.77 10.46 17.85C10.37 17.89 10.27 17.91 10.17 17.91C10.07 17.91 9.98 17.89 9.88 17.85C9.79 17.81 9.71 17.76 9.64 17.69L6.6 14.65C6.31 14.36 6.31 13.88 6.6 13.59C6.89 13.3 7.37 13.3 7.66 13.59L9.42 15.35V6.85C9.42 6.44 9.76 6.1 10.17 6.1C10.58 6.1 10.92 6.44 10.92 6.85V17.15H10.93ZM17.39 10.42C17.24 10.57 17.05 10.64 16.86 10.64C16.67 10.64 16.48 10.57 16.33 10.42L14.57 8.66V17.16C14.57 17.57 14.23 17.91 13.82 17.91C13.41 17.91 13.07 17.57 13.07 17.16V6.85C13.07 6.75 13.09 6.66 13.13 6.56C13.21 6.38 13.35 6.23 13.54 6.15C13.72 6.07 13.93 6.07 14.11 6.15C14.2 6.19 14.28 6.24 14.35 6.31L17.39 9.35C17.68 9.65 17.68 10.12 17.39 10.42Z" :fill="svgColor"/>
                    </svg>
                    <Icon v-else :name="$page.url.startsWith(item.url) ? item.activeIcon : item.icon" size="2xl"/>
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

        <EmailRequiredModal :show="$page.props.auth?.missing_email" />
    </div>
</template>
