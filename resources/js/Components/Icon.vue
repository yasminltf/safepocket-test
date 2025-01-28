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
    '2xl': 'text-2xl',
    '3xl': 'text-3xl',
    '4xl': 'text-4xl',
    '5xl': 'text-5xl',
    '6xl': 'text-6xl'
};
</script>

<template>
    <i :class="['icon-' + name, sizeClasses[size], $attrs.class]"></i>
</template>

<style scoped>
[class^="icon-"]::before, [class*=" icon-"]::before {
    color: inherit !important;
}

i[class^="icon-"], i[class*=" icon-"] {
    color: inherit;
}
</style>
