<script setup>
import { ref, watch } from 'vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    title: {
        type: String,
        required: true
    },
    subtitle: {
        type: String,
        required: false
    },
    scrollable: {
        type: Boolean,
        default: true
    },
    biggerHeight: {
        type: Boolean,
        default: false
    },
});

const emit = defineEmits(['close', 'update:show']);

const close = () => {
    emit('update:show', false);
    emit('close');
};
</script>

<template>
    <Transition
        enter-active-class="transition-all duration-150 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-all duration-100 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="show" class="fixed inset-0 z-50">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-[4px]" @click="close"></div>

            <!-- Modal -->
            <Transition
                enter-active-class="transition-all duration-150 ease-out"
                enter-from-class="translate-y-full"
                enter-to-class="translate-y-0"
                leave-active-class="transition-all duration-100 ease-in"
                leave-from-class="translate-y-0"
                leave-to-class="translate-y-full"
            >
                <div class="fixed lg:w-[40%] mx-auto bottom-0 left-0 right-0 bg-white dark:bg-dark-ex-white rounded-t-[32px] p-6" :class="{ 'h-[80vh]': biggerHeight }">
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
                    <div :class="scrollable ? 'max-h-[70vh] overflow-y-auto' : ''">
                        <slot></slot>
                    </div>
                </div>
            </Transition>
        </div>
    </Transition>
</template>

<style scoped>
.backdrop-blur-none {
    backdrop-filter: blur(0);
}
</style>