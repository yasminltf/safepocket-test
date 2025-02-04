<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    sellerName: {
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
    }
});

const emit = defineEmits(['close']);
</script>

<template>
    <BasePopup
        :show="show"
        :title="title"
        @close="emit('close')"
    >
        <div class="flex flex-col gap-6">
            <p class="text-ex-black dark:text-dark-ex-black text-center">{{ message }}</p>
            
            <div class="flex items-center justify-center">
                <button
                    @click="emit('close')"
                    class="px-6 py-3 rounded-xl bg-ex-black1 dark:bg-dark-ex-gray1 text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ $t('common.close') }}
                </button>
            </div>
        </div>
    </BasePopup>
</template> 