<template>
    <AppLayout>
        <PageHeader 
            :title="$t('notifications.title')" 
            :is-menu-collapsed="isCollapsed" 
            :unread-count="$page.props.unreadNotificationsCount || 0"
            @toggle-menu="toggleMenu" 
        />

        <div class="p-6 pt-28 bg-ex-gray0 dark:bg-ex-black4 min-h-screen">
            <div class="max-w-md mx-auto">
                <!-- Mark all as read button -->
                <div v-if="notifications.data && notifications.data.length > 0" class="mb-4 flex justify-end">
                    <button 
                        @click="markAllAsRead"
                        class="text-sm text-ex-gray5 dark:text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors"
                        :disabled="loading"
                    >
                        {{ $t('notifications.mark_all_read') }}
                    </button>
                </div>

                <!-- Notifications list -->
                <div v-if="notifications.data && notifications.data.length > 0" class="space-y-4">
                    <NotificationItem
                        v-for="notification in notifications.data" 
                        :key="notification.id"
                        :notification="notification"
                        @mark-as-read="markAsRead"
                    />
                </div>

                <!-- Empty state -->
                <div v-else class="text-center py-12">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-ex-gray2 dark:bg-ex-black3 flex items-center justify-center">
                        <Icon name="Notification-3" size="2xl" class="text-ex-gray5 dark:text-ex-gray5" />
                    </div>
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-white mb-2">
                        {{ $t('notifications.no_notifications') }}
                    </h3>
                    <p class="text-ex-gray5 dark:text-ex-gray5">
                        {{ $t('notifications.no_notifications_desc') }}
                    </p>
                </div>

                <!-- Loading state -->
                <div v-if="loading" class="text-center py-12">
                    <div class="animate-spin w-8 h-8 mx-auto mb-4 border-2 border-ex-black1 dark:border-ex-white border-t-transparent rounded-full"></div>
                    <p class="text-ex-gray5 dark:text-ex-gray5">{{ $t('common.loading') }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import Icon from '@/Components/Icon.vue';
import NotificationItem from '@/Components/Notifications/NotificationItem.vue';
import { useToast } from '@/composables/useToast';

const props = defineProps({
    notifications: {
        type: Object,
        required: true
    },
    unreadCount: {
        type: Number,
        default: 0
    }
});

const { showToast } = useToast();
const loading = ref(false);
const isCollapsed = ref(false);

const toggleMenu = () => {
    isCollapsed.value = !isCollapsed.value;
};

const markAsRead = async (notificationId) => {
    // Update the notification in the list
    const notification = props.notifications.data.find(n => n.id === notificationId);
    if (notification) {
        notification.read_at = new Date().toISOString();
    }
};

const markAllAsRead = async () => {
    try {
        loading.value = true;
        const response = await fetch('/api/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            // Mark all notifications as read
            props.notifications.data.forEach(notification => {
                notification.read_at = new Date().toISOString();
            });
            showToast('success', 'All notifications marked as read');
        }
    } catch (error) {
        console.error('Error marking all notifications as read:', error);
        showToast('error', 'Failed to mark notifications as read');
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    // Mark notifications as read when page loads
    props.notifications.data.forEach(notification => {
        if (!notification.read_at) {
            markAsRead(notification.id);
        }
    });
});
</script> 