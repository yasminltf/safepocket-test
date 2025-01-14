<script setup>
defineProps({
    name: {
        type: String,
        required: true
    },
    size: {
        type: String,
        default: 'md'
    }
});

const sizeClasses = {
    'sm': 'text-sm',
    'md': 'text-base',
    'lg': 'text-lg',
    'xl': 'text-xl',
    '2xl': 'text-2xl'
};
</script>

<template>
    <i :class="['icon-' + name, sizeClasses[size]]"></i>
</template> 