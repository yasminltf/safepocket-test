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
    },
    subtitle: {
        type: String,
        required: false
    }
});

const emit = defineEmits(['close', 'update:show']);

const close = () => {
    emit('update:show', false);
    emit('close');
};
</script>

<template>
    <Transition name="fade">
        <div v-if="show" class="fixed inset-0 z-50">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="close"></div>

            <!-- Modal -->
            <Transition name="slide-up">
                <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-dark-ex-white rounded-t-[32px] p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex flex-col">
                            <h2 class="text-ex-black1 dark:text-dark-ex-black3 text-xl font-bold">{{ title }}</h2>
                            <h3 class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">{{ subtitle }}</h3>
                        </div>
                        <button @click="close" class="text-ex-gray5 dark:text-ex-gray0">
                            <Icon name="Close-Square-3" size="2xl" />
                        </button>
                    </div>

                    <!-- Content -->
                    <div class="max-h-[70vh] overflow-y-auto">
                        <slot></slot>
                    </div>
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

.slide-up-enter-active,
.slide-up-leave-active {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-up-enter-from,
.slide-up-leave-to {
    transform: translateY(100%);
}

.slide-up-enter-to,
.slide-up-leave-from {
    transform: translateY(0);
}
</style>