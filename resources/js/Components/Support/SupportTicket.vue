<template>
    <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 flex gap-2 border border-ex-gray2 dark:border-dark-ex-gray2 relative">
        <!-- Left Side -->
        <div class="flex flex-col items-center mt-2">
            <img :src="ticket.user.avatar || '/images/profile/default.png'" class="w-8 h-8 rounded-full" :alt="ticket.user.name" />
            <div class="border-l-2 border-dotted border-ex-gray4 dark:border-dark-ex-gray3 h-full"></div>
            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                <i class="icon-message text-xl"></i>
            </div>
        </div>

        <!-- Middle Section -->
        <div class="flex-1">
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-ex-black1 dark:text-dark-ex-black3 font-semibold text-sm">{{ ticket.user.name }}</span>
                    <div class="flex items-center gap-1 font-bold text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                        <span>{{ ticket.category.name }}</span>
                    </div>
                </div>
            </div>
            <div class="text-ex-black1 dark:text-dark-ex-black1 mt-1">
                {{ ticket.latest_message.content }}
            </div>
            <div class="border-b border-ex-gray4 dark:border-dark-ex-gray2 my-2"></div>
            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-semibold">
                {{ ticket.title }}
            </div>
        </div>

        <!-- Right Side -->
        <div class="flex flex-col items-end justify-between">
            <div class="flex items-center gap-3 text-ex-gray4 dark:text-dark-ex-gray5">
                <StatusBadge :status="ticket.status.toLowerCase()" />
            </div>
            <div class="flex items-center gap-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                <i class="icon-check text-base"></i>
                <span class="font-semibold">{{ formattedTime(ticket.latest_message.created_at) }}</span>
            </div>
            <span :class="ticket.priority.name === 'High' ? 'text-ex-error dark:text-dark-ex-error' : 'text-ex-gray4 dark:text-dark-ex-gray5'" class="font-semibold mt-2">{{ ticket.priority.name }}</span>
        </div>
    </div>
</template>

<script setup>
import StatusBadge from '@/Components/Support/StatusBadge.vue'

defineProps({
    ticket: Object,
});

const formattedTime = (datetime) => {
    if (!datetime) return '';
    const date = new Date(datetime);
    const now = new Date();
    const isToday = date.toDateString() === now.toDateString();
    const isYesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000).toDateString() === date.toDateString();
    
    if (isToday) {
        return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: false });
    } else if (isYesterday) {
        return `Yesterday ${date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: false })}`;
    } else {
        return date.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit', 
            minute: '2-digit', 
            hour12: false 
        });
    }
};
</script>
