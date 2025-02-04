<script setup>
defineProps({
    show: {
        type: Boolean,
        required: true
    },
    title: {
        type: String,
        required: true
    }
});

defineEmits(['close']);
</script>

<template>
    <Transition
        enter-active-class="transition-all duration-150 ease-out"
        enter-from-class="opacity-0 scale-95"
        enter-to-class="opacity-100 scale-100"
        leave-active-class="transition-all duration-100 ease-in"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-95"
    >
        <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
            <!-- Backdrop -->
            <div class="fixed inset-0 transition-opacity duration-150">
                <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-[4px]"></div>
            </div>

            <!-- Content wrapper -->
            <div class="flex items-center justify-center min-h-screen p-4">
                <div 
                    class="relative bg-ex-black3 dark:bg-dark-ex-white rounded-xl max-w-lg w-full transform transition-all duration-150"
                >
                    <div class="flex justify-between items-center p-6 border-b border-ex-black1 dark:border-dark-ex-gray2">
                        <h3 class="text-xl font-semibold text-ex-white dark:text-dark-ex-black3">{{ title }}</h3>
                        <button @click="$emit('close')" class="text-ex-gray4 hover:text-ex-gray3 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-6">
                        <slot></slot>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.backdrop-blur-none {
    backdrop-filter: blur(0);
}
</style> 