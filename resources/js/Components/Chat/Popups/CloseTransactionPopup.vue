<script setup>
import { useI18n } from 'vue-i18n';
import BasePopup from '../../Popups/BasePopup.vue';
import Icon from '../../Icon.vue';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    transactionId: {
        type: [String, Number],
        required: true
    }
});

const emit = defineEmits(['close', 'confirm']);

const handleConfirm = () => {
    emit('confirm');
};

const handleClose = () => {
    emit('close');
};
</script>

<template>
    <BasePopup 
        :show="show" 
        :title="t('chat.popups.closeTransaction.title')"
        @update:show="handleClose"
    >
        <div class="space-y-6">
            <!-- Warning Icon -->
            <div class="flex justify-center">
                <div class="w-16 h-16 bg-ex-error/20 rounded-full flex items-center justify-center">
                    <Icon name="warning-2" size="3xl" class="text-ex-error" />
                </div>
            </div>

            <!-- Message -->
            <div class="text-center space-y-2">
                <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1">
                    {{ t('chat.popups.closeTransaction.title') }}
                </h3>
                <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm leading-relaxed">
                    {{ t('chat.popups.closeTransaction.message') }}
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button 
                    @click="handleClose"
                    class="flex-1 bg-ex-gray2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black1 font-semibold py-3 px-4 rounded-xl hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray3 transition-all duration-200"
                >
                    {{ t('chat.popups.closeTransaction.cancel') }}
                </button>
                <button 
                    @click="handleConfirm"
                    class="flex-1 bg-ex-error dark:bg-dark-ex-error text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-error/90 transition-all duration-200"
                >
                    {{ t('chat.popups.closeTransaction.confirm') }}
                </button>
            </div>
        </div>
    </BasePopup>
</template> 