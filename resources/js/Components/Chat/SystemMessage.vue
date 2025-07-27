<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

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

// Format date/time for display
const formatDateTime = (isoString) => {
    if (!isoString) return '';
    const date = new Date(isoString);
    return date.toLocaleString();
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
    
    return '';
});
</script>

<template>
    <div class="border border-dashed border-ex-gray4 dark:border-dark-ex-gray2 rounded-xl p-4 mb-8 mx-auto max-w-[80%]">
        <h4 class="text-ex-warning dark:text-dark-ex-warning text-center font-semibold mb-2">{{ title }}</h4>
        <p class="text-ex-black dark:text-dark-ex-black text-center text-sm mb-2">{{ message }}</p>
        <div v-if="getTimestamp" class="text-ex-gray4 dark:text-dark-ex-gray4 text-center text-xs">
            <span class="font-medium">{{ getTimeLabel }}</span>
            <span class="ml-1">{{ getTimestamp }}</span>
        </div>
    </div>
</template> 