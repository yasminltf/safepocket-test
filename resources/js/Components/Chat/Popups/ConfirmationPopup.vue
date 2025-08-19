<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    time: {
        type: String,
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
    refuseText: {
        type: String,
        required: true
    },
    isUserConfirmed: {
        type: Boolean,
        default: false
    },
    confirmationDeadline: {
        type: String,
        default: null
    },
    transactionId: {
        type: Number,
        required: true
    }
});

const emit = defineEmits(['close', 'confirm', 'refuse']);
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
                    @click="emit('refuse')"
                    :disabled="isUserConfirmed"
                    class="px-6 py-3 rounded-xl border border-ex-error dark:border-dark-ex-error text-ex-error dark:text-dark-ex-error text-sm font-medium transition-colors hover:bg-opacity-80 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ refuseText }}
                </button>
                <button
                    @click="emit('confirm')"
                    :disabled="isUserConfirmed"
                    class="px-6 py-3 rounded-xl bg-ex-success dark:bg-dark-ex-success text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </BasePopup>
</template>
