<script setup>
import { defineProps } from 'vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    type: {
        type: String,
        default: 'button'
    },
    icon: {
        type: String,
        default: ''
    },
    href: {
        type: String,
        default: ''
    },
    width: {
        type: String,
        default: 'w-full'
    }
});
</script>

<template>
    <component 
        :is="href ? 'Link' : 'button'"
        :type="!href ? type : undefined"
        :href="href"
        :class="['ticket-button-gradients py-2 px-4 text-white font-semibold text-sm flex items-center justify-center gap-2 relative hover:cursor-pointer', width]"
    >
        <div class="ticket-gradient"></div>
        <div class="ticket-gradient"></div>
        <div class="ticket-gradient"></div>
        <div class="relative z-10 flex items-center justify-center gap-2">
            <Icon v-if="icon" :name="icon" size="xl" />
            <slot></slot>
        </div>
    </component>
</template>

<style scoped>
.ticket-button-gradients {
    position: relative;
    overflow: hidden;
    border-radius: 100px;
    background: #1E1E1E;
}

.ticket-gradient {
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 200px;
    opacity: 0.6;
    animation: moveAround 15s infinite linear;
    top: 50%;
    background: linear-gradient(90deg, #8B5CF6 0%, #3B82F6 100%);
}

.ticket-gradient:nth-child(1) {
    animation-delay: 0s;
    left: -20%;
}

.ticket-gradient:nth-child(2) {
    animation-delay: -5s;
    left: 0;
}

.ticket-gradient:nth-child(3) {
    animation-delay: -10s;
    left: 30%;
}

@keyframes moveAround {
    0% {
        transform: translateY(-50%) rotate(0deg) translateX(50px) rotate(0deg);
    }
    100% {
        transform: translateY(-50%) rotate(360deg) translateX(50px) rotate(-360deg);
    }
}
</style> 