<script setup>
import { defineProps, defineEmits } from 'vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    title: {
        type: String,
        required: true
    },
    isMenuCollapsed: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(['toggleMenu']);
</script>

<template>
    <header class="fixed top-0 right-0 z-10 p-6 transition-all duration-300 bg-opacity-50 backdrop-blur" :class="[
        isMenuCollapsed ? 'left-[100px]' : 'left-[280px]'
    ]">
        <div class="flex items-center justify-between">
            <button v-if="isMenuCollapsed"
                    @click="$emit('toggleMenu')"
                    class="p-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white transition-colors">
                <Icon name="Category-3" size="2xl" class="w-6 h-6" />
            </button>
            <h1 class="text-2xl font-semibold text-ex-white flex-1 text-center">{{ title }}</h1>
            <button class="p-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white transition-colors">
                <Icon name="Notification-3" size="2xl" class="w-6 h-6" />
            </button>
        </div>
    </header>
</template>
