<script setup>
defineProps({
    show: {
        type: Boolean,
        required: true
    },
    title: {
        type: String,
        required: true
    },
    floating: {
        type: Boolean,
        default: true
    },
    subtitle: {
        type: String,
        default: ''
    }
});

defineEmits(['close']);
</script>

<template>
    <Transition
        enter-active-class="transition-all duration-150 ease-out"
        enter-from-class="opacity-0 translate-y-full"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition-all duration-100 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-full"
    >
        <div v-if="show" class="fixed inset-0 z-50">
            <!-- Backdrop -->
            <div class="fixed inset-0 transition-opacity duration-150">
                <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-[4px]" @click="$emit('update:show', false)"></div>
            </div>

            <!-- Content wrapper -->
            <div class="flex min-h-screen p-4 pb-safe-area" :class="floating ? 'items-center justify-center p-4' : 'items-end'">
                <div 
                    class="relative rounded-3xl bg-ex-gray1 dark:bg-dark-ex-white transform transition-all duration-150 w-full overflow-hidden flex flex-col safari-modal"
                    :class="floating ? 'max-w-lg m-4' : 'max-h-[85vh] mb-safe-area'"
                >
                    <div class="flex justify-between items-center p-6 flex-shrink-0">
                        <div>
                            <h3 class="text-xl font-bold text-ex-black1 dark:text-dark-ex-black1">{{ title }}</h3>
                            <p v-if="subtitle" class="text-ex-gray5 dark:text-dark-ex-gray5 font-bold text-sm">{{ subtitle }}</p>
                        </div>
                        <button @click="$emit('update:show', false)" class="text-ex-gray5 dark:text-dark-ex-gray5 hover:text-ex-gray3 dark:hover:text-dark-ex-gray3 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-6 overflow-y-auto flex-1">
                        <slot></slot>
                    </div>
                    <div v-if="$slots.footer" class="p-6 border-t border-ex-gray2 dark:border-dark-ex-gray2">
                        <slot name="footer"></slot>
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

/* Safari safe-area support */
.pb-safe-area {
    padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 1rem);
}

.mb-safe-area {
    margin-bottom: calc(env(safe-area-inset-bottom, 0px) + 1rem);
}

/* Safari-specific fixes */
@supports (-webkit-touch-callout: none) {
    .safari-modal {
        max-height: calc(85vh - env(safe-area-inset-bottom, 0px));
    }
    
    .min-h-screen {
        min-height: -webkit-fill-available;
    }
}
</style> 