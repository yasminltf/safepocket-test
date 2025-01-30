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
        :class="['transaction-button-gradients py-4 px-6 text-white font-semibold text-lg flex items-center justify-center gap-3 relative hover:cursor-pointer', width]"
    >
        <div class="transaction-gradient"></div>
        <div class="transaction-gradient"></div>
        <div class="transaction-gradient"></div>
        <div class="relative z-10 flex items-center justify-center gap-3">
            <Icon v-if="icon" :name="icon" size="3xl" />
            <slot></slot>
        </div>
    </component>
</template>

<style scoped>
.transaction-button-gradients {
    position: relative;
    overflow: hidden;
    border-radius: 100px;
    background: #1E1E1E;
}

.transaction-gradient {
    position: absolute;
    width: 343px;
    height: 343px;
    border-radius: 343px;
    opacity: 0.6;
    animation: moveAround 15s infinite linear;
    top: 50%;
    background: linear-gradient(90deg, #8B5CF6 0%, #3B82F6 100%);
}

.transaction-gradient:nth-child(1) {
    animation-delay: 0s;
    left: -20%;
}

.transaction-gradient:nth-child(2) {
    animation-delay: -5s;
    left: 0;
}

.transaction-gradient:nth-child(3) {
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