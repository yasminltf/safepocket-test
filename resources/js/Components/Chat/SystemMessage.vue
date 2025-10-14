<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Icon from '@/Components/Icon.vue';

const { t } = useI18n();

const props = defineProps({
    title: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    },
    metadata: {
        type: [Object, String],
        default: null
    },
    userLocale: {
        type: String,
        default: 'en'
    }
});

// Parse metadata if it's a string
const parsedMetadata = computed(() => {
    if (!props.metadata) return null;
    if (typeof props.metadata === 'string') {
        try {
            return JSON.parse(props.metadata);
        } catch (e) {
            return null;
        }
    }
    return props.metadata;
});

// Format date/time for display with user's local timezone
const formatDateTime = (isoString) => {
    if (!isoString) return '';
    const date = new Date(isoString);
    return date.toLocaleString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
};

// Get the appropriate timestamp based on event type
const getTimestamp = computed(() => {
    if (!parsedMetadata.value) return null;
    
    if (parsedMetadata.value.opened_at) {
        return formatDateTime(parsedMetadata.value.opened_at);
    }
    
    if (parsedMetadata.value.cancelled_at) {
        return formatDateTime(parsedMetadata.value.cancelled_at);
    }
    
    // For transaction history messages - use the created_at timestamp
    if (parsedMetadata.value.event === 'transaction_history') {
        // Use the timestamp from metadata
        const timestamp = parsedMetadata.value.timestamp || parsedMetadata.value.created_at;
        if (timestamp) {
            return formatDateTime(timestamp);
        }
    }
    
    return null;
});

// Get the appropriate label based on event type
const getTimeLabel = computed(() => {
    if (!parsedMetadata.value) return '';
    
    if (parsedMetadata.value.opened_at) {
        return t('dispute.openedAt');
    }
    
    if (parsedMetadata.value.cancelled_at) {
        return t('dispute.closedAt');
    }
    
    // For transaction history messages
    if (parsedMetadata.value.event === 'transaction_history') {
        return '';
    }
    
    return '';
});

// Always show timestamp for transaction history messages
const shouldShowTimestamp = computed(() => {
    if (!parsedMetadata.value) return false;
    
    // Always show for transaction history
    if (parsedMetadata.value.event === 'transaction_history') {
        return true;
    }
    
    // Show for other events if timestamp exists
    return getTimestamp.value !== null;
});

// Get timestamp with fallback for transaction history
const getDisplayTimestamp = computed(() => {
    if (!parsedMetadata.value) return null;
    
    // For transaction history, always try to show something
    if (parsedMetadata.value.event === 'transaction_history') {
        const timestamp = parsedMetadata.value.timestamp || parsedMetadata.value.created_at;
        if (timestamp) {
            return formatDateTime(timestamp);
        }
        // Fallback to a default message if no timestamp
        return 'Time not available';
    }
    
    return getTimestamp.value;
});

// Get translated title and message with parameters
const getTranslatedTitle = computed(() => {
    // If this is a localized transaction history message, use the translation key
    if (parsedMetadata.value?.is_localized && parsedMetadata.value?.event === 'transaction_history') {
        const titleKey = parsedMetadata.value.title;
        
        // Try to get the translation, fallback to the original title
        try {
            // Use the current locale from i18n (which should match user's locale)
            return t(titleKey) !== titleKey ? t(titleKey) : props.title;
        } catch (e) {
            return props.title;
        }
    }
    
    // Handle dispute-related system messages
    if (parsedMetadata.value?.is_localized && parsedMetadata.value?.event === 'admin_joined') {
        try {
            return t('dispute.adminJoinedTitle') !== 'dispute.adminJoinedTitle' ? t('dispute.adminJoinedTitle') : props.title;
        } catch (e) {
            return props.title;
        }
    }
    
    return props.title;
});

const getTranslatedMessage = computed(() => {
    // If this is a localized transaction history message, the content is already localized from backend
    if (parsedMetadata.value?.is_localized && parsedMetadata.value?.event === 'transaction_history') {
        // The backend now provides localized content directly, so use it as-is
        return props.message;
    }
    
    // Handle dispute-related system messages
    if (parsedMetadata.value?.is_localized && parsedMetadata.value?.event === 'admin_joined') {
        try {
            return t('dispute.adminJoined') !== 'dispute.adminJoined' ? t('dispute.adminJoined') : props.message;
        } catch (e) {
            return props.message;
        }
    }
    
    return props.message;
});

// Get the appropriate icon based on event type
const getEventIcon = computed(() => {
    if (!parsedMetadata.value) return null;
    
    if (parsedMetadata.value.event === 'transaction_history') {
        const action = parsedMetadata.value.action;
        return getIconForAction(action);
    }
    
    return null;
});

// Get icon for specific transaction history actions
const getIconForAction = (action) => {
    const iconMap = {
        'created': 'transaction',
        'buyer_confirmed': 'check-circle',
        'seller_confirmed': 'check-circle',
        'payment_completed': 'credit-card',
        'payment_released': 'money-bill',
        'shipped': 'truck',
        'delivered': 'check-double',
        'completed': 'check-circle',
        'cancelled': 'times-circle',
        'disputed': 'exclamation-triangle',
        'dispute_resolved': 'check-circle',
        'refunded': 'undo',
        'deadline_extended': 'clock',
        'status_changed': 'sync',
    };
    
    return iconMap[action] || 'info-circle';
};

// Get the appropriate color based on event type
const getEventColor = computed(() => {
    return 'text-ex-warning dark:text-dark-ex-warning';

    if (!parsedMetadata.value) return 'text-ex-warning dark:text-dark-ex-warning';
    
    if (parsedMetadata.value.event === 'transaction_history') {
        const action = parsedMetadata.value.action;
        return getColorForAction(action);
    }
    
    if (parsedMetadata.value.event === 'dispute_template') {
        return 'text-ex-info dark:text-dark-ex-info';
    }
    
    return 'text-ex-warning dark:text-dark-ex-warning';
});

// Get color for specific transaction history actions
const getColorForAction = (action) => {
    const colorMap = {
        'created': 'text-ex-primary dark:text-dark-ex-primary',
        'buyer_confirmed': 'text-ex-success dark:text-dark-ex-success',
        'seller_confirmed': 'text-ex-success dark:text-dark-ex-success',
        'payment_completed': 'text-ex-success dark:text-dark-ex-success',
        'payment_released': 'text-ex-success dark:text-dark-ex-success',
        'shipped': 'text-ex-info dark:text-dark-ex-info',
        'delivered': 'text-ex-success dark:text-dark-ex-success',
        'completed': 'text-ex-success dark:text-dark-ex-success',
        'cancelled': 'text-ex-danger dark:text-dark-ex-danger',
        'disputed': 'text-ex-warning dark:text-dark-ex-warning',
        'dispute_resolved': 'text-ex-success dark:text-dark-ex-success',
        'refunded': 'text-ex-info dark:text-dark-ex-info',
        'deadline_extended': 'text-ex-warning dark:text-dark-ex-warning',
        'status_changed': 'text-ex-info dark:text-dark-ex-info',
    };
    
    return colorMap[action] || 'text-ex-warning dark:text-dark-ex-warning';
};
</script>

<template>
    <div class="border border-dashed border-ex-gray4 dark:border-dark-ex-gray2 rounded-xl p-4 mb-8 mx-auto max-w-[80%]">
        <div class="flex items-center justify-center mb-2">
            <!-- <div v-if="getEventIcon" class="mr-2">
                <div :class="getEventColor">
                    <Icon :name="getEventIcon" class="w-5 h-5" />
                </div>
            </div> -->
            <h4 :class="getEventColor + ' text-center font-semibold'">{{ getTranslatedTitle }}</h4>
        </div>
        <p class="text-ex-black dark:text-dark-ex-black text-center text-sm mb-2">{{ getTranslatedMessage }}</p>
        <div v-if="shouldShowTimestamp" class="text-ex-gray4 dark:text-dark-ex-gray4 text-center text-xs">
            <span class="font-medium">{{ getTimeLabel }}</span>
            <span class="ml-1">{{ getDisplayTimestamp }}</span>
        </div>
    </div>
</template> 