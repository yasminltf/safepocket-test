<script setup>
import { ref, watch } from 'vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    title: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['close', 'update:show']);

const isVisible = ref(props.show);

watch(() => props.show, (newVal) => {
    if (newVal) {
        isVisible.value = true;
    } else {
        setTimeout(() => {
            isVisible.value = false;
        }, 300);
    }
});

const close = () => {
    emit('update:show', false);
    emit('close');
};
</script>

<template>
    <Transition name="fade">
        <div v-if="isVisible" class="fixed inset-0 z-50">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="close"></div>

            <!-- Modal -->
            <Transition name="slide">
                <div v-if="show" class="fixed bottom-0 left-0 right-0 bg-[#2A2A2A] rounded-t-[32px] p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-white text-xl font-bold">{{ title }}</h2>
                        <button @click="close" class="text-gray-400">
                            <Icon name="Close-Square-3" size="2xl" />
                        </button>
                    </div>

                    <!-- Content -->
                    <slot></slot>
                </div>
            </Transition>
        </div>
    </Transition>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-enter-from,
.slide-leave-to {
    transform: translateY(100%);
}

.slide-enter-to,
.slide-leave-from {
    transform: translateY(0);
}
</style> 