<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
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
    reportProblemText: {
        type: String,
        required: true
    },
    uploadFileText: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['close', 'confirm', 'report-problem', 'upload-file']);
</script>

<template>
    <BasePopup
        :show="show"
        :title="title"
        @close="emit('close')"
    >
        <div class="flex flex-col gap-6">
            <p class="text-ex-black dark:text-dark-ex-black text-center">{{ message }}</p>
            
            <div class="flex flex-col gap-4">
                <button
                    @click="emit('confirm')"
                    class="w-full px-6 py-3 rounded-xl bg-ex-warning dark:bg-dark-ex-warning text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ confirmText }}
                </button>
                
                <button
                    @click="emit('report-problem')"
                    class="w-full px-6 py-3 rounded-xl bg-ex-black1 dark:bg-dark-ex-gray1 text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ reportProblemText }}
                </button>
                
                <button
                    @click="emit('upload-file')"
                    class="w-full px-6 py-3 rounded-xl border border-ex-gray4 dark:border-dark-ex-gray5 text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-medium transition-colors hover:bg-ex-black1 dark:hover:bg-dark-ex-gray1"
                >
                    <div class="flex items-center justify-center gap-2">
                        <Icon name="upload" size="lg" />
                        <span>{{ uploadFileText }}</span>
                    </div>
                </button>
            </div>
        </div>
    </BasePopup>
</template> 