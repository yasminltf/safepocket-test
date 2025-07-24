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
                    <div 
                        v-for="notification in notifications.data" 
                        :key="notification.id"
                        class="bg-white dark:bg-dark-ex-white rounded-3xl p-4 transition-all duration-200"
                        :class="[
                            notification.read_at ? 'opacity-100' : 'opacity-100',
                            'hover:bg-ex-gray1 dark:hover:bg-ex-black3'
                        ]"
                        @click="markAsRead(notification.id)"
                    >
                        <!-- Notification header -->
                        <div class="flex items-start gap-3 mb-3">
                            <!-- Icon or Avatar -->
                            <div class="flex-shrink-0">
                                <div v-if="shouldShowAvatar(notification)" class="w-10 h-10 rounded-full overflow-hidden">
                                    <img 
                                        :src="getNotificationAvatar(notification)" 
                                        :alt="getNotificationAvatarAlt(notification)"
                                        class="w-full h-full object-cover"
                                        @error="handleAvatarError"
                                    />
                                </div>
                                <div v-else class="w-10 h-10 rounded-full bg-ex-gray2 dark:bg-ex-black3 flex items-center justify-center">
                                    <Icon 
                                        :name="getNotificationIcon(notification)" 
                                        size="lg" 
                                        class="text-ex-black1 dark:text-ex-white"
                                    />
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h3 class="text-sm font-semibold text-ex-black1 dark:text-ex-white truncate">
                                        {{ notification.title }}
                                    </h3>
                                    <span class="text-xs text-ex-gray3 dark:text-ex-gray3 ml-2">
                                        {{ formatTime(notification.created_at) }}
                                    </span>
                                </div>
                                <p class="text-sm text-ex-gray4 dark:text-ex-gray4 leading-relaxed">
                                    {{ notification.message }}
                                </p>
                            </div>
                        </div>

                        <!-- Action buttons -->
                        <div v-if="notification.action_buttons && notification.action_buttons.length > 0" class="mt-4">
                            <div class="flex gap-2 flex-wrap">
                                <button
                                    v-for="(button, index) in notification.action_buttons"
                                    :key="index"
                                    @click.stop="handleAction(notification.id, button)"
                                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200"
                                    :class="getButtonClasses(button.style)"
                                    :disabled="loading"
                                >
                                    {{ button.text }}
                                    <Icon 
                                        v-if="button.style === 'primary'" 
                                        name="Arrow-Right-2" 
                                        size="sm" 
                                        class="ml-1"
                                    />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div v-else class="text-center py-12">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-ex-gray2 dark:bg-ex-black3 flex items-center justify-center">
                        <Icon name="Notification-3" size="2xl" class="text-ex-gray5 dark:text-ex-gray5" />
                    </div>
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-ex-white mb-2">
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
import { ref, onMounted, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import Icon from '@/Components/Icon.vue';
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

const getNotificationIcon = (notification) => {
    // Use custom icon if provided, otherwise use default based on type
    if (notification.icon) {
        return notification.icon;
    }

    switch (notification.type) {
        case 'welcome':
        case 'support':
            return 'info-circle';
        case 'transaction_request':
            return 'swap';
        case 'buy_request':
        case 'payment_success':
            return 'handshake';
        case 'transaction_success':
            return 'tick-circle';
        case 'chat_message':
            return 'profile';
        default:
            return 'info-circle';
    }
};

const shouldShowAvatar = (notification) => {
    // Show avatar for transaction-related notifications that have other party info
    const avatarTypes = [
        'transaction_request',
        'buy_request', 
        'transaction_confirmed',
        'payment_received',
        'shipping',
        'delivery_confirmation',
        'review_request'
    ];
    
    return avatarTypes.includes(notification.type) && 
           notification.metadata && 
           (notification.metadata.creator_name || 
            notification.metadata.confirmer_name || 
            notification.metadata.buyer_name || 
            notification.metadata.seller_name ||
            notification.metadata.other_party_name);
};

const getNotificationAvatar = (notification) => {
    // Get the other party's avatar URL from metadata
    const otherPartyAvatar = notification.metadata?.creator_avatar || 
                            notification.metadata?.confirmer_avatar || 
                            notification.metadata?.buyer_avatar || 
                            notification.metadata?.seller_avatar ||
                            notification.metadata?.other_party_avatar;
    
    if (otherPartyAvatar) {
        // Return the user's real avatar URL
        return otherPartyAvatar;
    }
    
    // Fallback to generated avatar if no avatar URL
    const otherPartyName = notification.metadata?.creator_name || 
                          notification.metadata?.confirmer_name || 
                          notification.metadata?.buyer_name || 
                          notification.metadata?.seller_name ||
                          notification.metadata?.other_party_name;
    
    if (otherPartyName) {
        return `https://ui-avatars.com/api/?name=${encodeURIComponent(otherPartyName)}&background=22D15E&color=fff&size=40`;
    }
    
    return null;
};

const getNotificationAvatarAlt = (notification) => {
    return notification.metadata?.creator_name || 
           notification.metadata?.confirmer_name || 
           notification.metadata?.buyer_name || 
           notification.metadata?.seller_name ||
           notification.metadata?.other_party_name ||
           'User';
};

const handleAvatarError = (event) => {
    // Fallback to generated avatar if image fails to load
    const name = event.target.alt || 'User';
    event.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=22D15E&color=fff&size=40`;
};

const getButtonClasses = (style) => {
    switch (style) {
        case 'primary':
            return 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90 dark:hover:bg-dark-ex-success/90';
        case 'danger':
            return 'border border-ex-error text-ex-error hover:bg-ex-error hover:text-white dark:hover:bg-ex-error/90';
        default:
            return 'bg-ex-gray2 dark:bg-ex-black3 text-ex-black1 dark:text-ex-white hover:bg-ex-gray1 dark:hover:bg-ex-black2';
    }
};

const formatTime = (timestamp) => {
    const date = new Date(timestamp);
    const now = new Date();
    const diffInMinutes = Math.floor((now - date) / (1000 * 60));

    if (diffInMinutes < 1) {
        return 'Just now';
    } else if (diffInMinutes < 60) {
        return `${diffInMinutes}m ago`;
    } else if (diffInMinutes < 1440) {
        const hours = Math.floor(diffInMinutes / 60);
        return `${hours}h ago`;
    } else {
        const days = Math.floor(diffInMinutes / 1440);
        return `${days}d ago`;
    }
};

const markAsRead = async (notificationId) => {
    try {
        loading.value = true;
        const response = await fetch('/api/notifications/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ notification_id: notificationId })
        });

        if (response.ok) {
            // Update the notification in the list
            const notification = props.notifications.data.find(n => n.id === notificationId);
            if (notification) {
                notification.read_at = new Date().toISOString();
            }
        }
    } catch (error) {
        console.error('Error marking notification as read:', error);
    } finally {
        loading.value = false;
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

const handleAction = async (notificationId, button) => {
    try {
        loading.value = true;
        const response = await fetch('/api/notifications/action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                notification_id: notificationId,
                action: button.action
            })
        });

        // Check if response is ok before trying to parse JSON
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        // Check if response has content before parsing
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('Response is not JSON');
        }

        const data = await response.json();

        if (data.success) {
            if (data.redirect) {
                router.visit(data.redirect);
            } else {
                showToast('success', data.message || 'Action completed successfully');
            }
        } else {
            showToast('error', data.message || 'Action failed');
        }
    } catch (error) {
        console.error('Error handling notification action:', error);
        showToast('error', 'Failed to perform action');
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