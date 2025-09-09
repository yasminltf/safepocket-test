<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="transform scale-95 opacity-0"
        enter-to-class="transform scale-100 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="transform scale-100 opacity-100"
        leave-to-class="transform scale-95 opacity-0"
    >
        <div
            v-if="show"
            class="fixed inset-0 z-50 flex items-start justify-center pt-4"
        >
            <!-- Blurry background overlay -->
            <div @click="handleClick" class="absolute inset-0 bg-ex-black1/20 dark:bg-ex-black1/20"></div>

            <!-- Notification content -->
            <div @click.stop="handleNotificationClick" class="relative w-4/5 max-w-2xl bg-ex-gray1/50 dark:bg-ex-black3/50 rounded-2xl p-6 shadow-2xl border border-ex-gray2 dark:border-ex-black2 backdrop-blur-md cursor-pointer hover:cursor-pointer">
                <!-- Header -->
                <div class="flex items-start gap-3 mb-3">
                    <!-- Avatar or Icon -->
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
                            <h3 class="text-lg font-semibold text-ex-black1 dark:text-ex-white">
                                {{ notification.title }}
                            </h3>
                            <button
                                @click.stop="close"
                                class="text-ex-gray5 dark:text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors p-1"
                            >
                                <Icon name="Close" size="lg" />
                            </button>
                        </div>
                        <p class="text-base text-ex-gray5 dark:text-ex-gray5 leading-relaxed">
                            {{ notification.message }}
                        </p>
                    </div>
                </div>

                <!-- Time -->
                <div class="text-sm text-ex-gray5 dark:text-ex-gray5 mt-4">
                    {{ formatTime(notification.created_at) }}
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    notification: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close']);

const close = () => {
    emit('close');
};

const handleClick = () => {
    // Close notification when clicking outside
    close();
};

const handleNotificationClick = () => {
    // Navigate to notifications page when clicking on notification content
    router.visit('/notifications');
    close();
};

const getNotificationIcon = (notification) => {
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
    const name = event.target.alt || 'User';
    event.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=22D15E&color=fff&size=40`;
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
</script>
