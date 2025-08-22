<template>
    <span class="px-2 py-1 text-xs font-medium rounded-full" :class="getStatusClasses">
        {{ getStatusText }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true
    }
});

const getStatusClasses = computed(() => {
    switch (props.status) {
        case 'active':
            return 'bg-ex-success/10 text-ex-success';
        case 'inactive':
            return 'bg-ex-warning/10 text-ex-warning';
        case 'expired':
            return 'bg-ex-error/10 text-ex-error';
        default:
            return 'bg-ex-gray4/10 text-ex-gray4';
    }
});

const getStatusText = computed(() => {
    switch (props.status) {
        case 'active':
            return 'Active';
        case 'inactive':
            return 'Inactive';
        case 'expired':
            return 'Expired';
        default:
            return props.status;
    }
});
</script>
