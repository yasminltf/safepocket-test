<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    title: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    },
    confirmText: {
        type: String,
        required: true
    },
    cancelText: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['close', 'confirm']);
</script>

<template>
    <BasePopup
        :show="show"
        :title="title"
        @update:show="(value) => !value && emit('close')"
    >
        <div class="flex flex-col gap-6">
            <p class="text-ex-black dark:text-dark-ex-black text-center">{{ message }}</p>

            <div class="flex items-center justify-center gap-4">
                <button
                    @click="emit('close')"
                    class="px-6 py-3 rounded-xl border border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 text-sm font-medium transition-colors hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1"
                >
                    {{ cancelText }}
                </button>
                <button
                    @click="emit('confirm')"
                    class="px-6 py-3 rounded-xl bg-ex-success dark:bg-dark-ex-success text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </BasePopup>
</template>

