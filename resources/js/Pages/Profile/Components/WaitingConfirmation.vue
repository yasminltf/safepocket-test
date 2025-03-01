<script setup>
import { ref } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show']);

const closeModal = () => {
    emit('update:show', false);
};
</script>

<template>
    <BaseModal 
        :show="show" 
        @close="closeModal"
        :title="t('verification.waitingConfirmation.title')"
    >
        <div class="p-4 space-y-6">
            <div class="w-full aspect-square mb-6 mx-auto">
                <Lottie path="/lottie-files/waiting.json" :loop="true" />
            </div>
            
            <div class="space-y-4 text-center">
                <p class="dark:text-dark-ex-black3 text-ex-black3 text-sm">
                    {{ t('verification.waitingConfirmation.description') }}
                </p>
            </div>
        </div>
    </BaseModal>
</template> 