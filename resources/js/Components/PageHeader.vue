<script setup>
import { defineProps, defineEmits, ref, onMounted, onUnmounted } from 'vue';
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

const isScrolled = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <header class="fixed top-0 left-0 right-0 z-50 rounded-b-3xl transition-all duration-300"
            :class="[
                isMenuCollapsed ? 'lg:ml-[100px]' : 'lg:ml-[280px]',
                isScrolled ? 'dark:bg-dark-ex-white/50 bg-ex-black/50 text-ex-black1 dark:text-dark-ex-black4 backdrop-blur-lg' : 'dark:bg-dark-ex-white bg-ex-black text-ex-black1 dark:text-dark-ex-black4',
            ]">
        <div class="flex items-center justify-between h-20 px-6 max-w-[1920px] mx-auto">
            <button v-if="isMenuCollapsed"
                    @click="$emit('toggleMenu')"
                    class="p-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white transition-colors">
                <Icon name="Category-3" size="2xl" class="w-6 h-6" />
            </button>
            <h1 class="text-2xl font-semibold text-ex-black1 dark:text-ex-white flex-1 text-center">{{ title }}</h1>
            <button class="p-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white transition-colors">
                <Icon name="Notification-3" size="2xl" class="w-6 h-6" />
            </button>
        </div>
    </header>
</template>
