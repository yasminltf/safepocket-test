<script setup>
import { router } from '@inertiajs/vue3';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['update:show']);

const goToPinSetup = () => {
    emit('update:show', false);
    router.visit(route('profile.security.pin-code'));
};

const closeModal = () => {
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :title="$t('settings.pinCode')" :show="show" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col items-center justify-center space-y-6 mb-8">
            <div class="flex items-center justify-center">
                <img src="/images/lock.svg" alt="Lock" class="w-32 h-32" />
            </div>
            <div class="text-center space-y-4">
                <h3 class="text-xl font-semibold dark:text-dark-ex-black3 text-ex-black3">
                    {{ $t('payment.pinRequired') }}
                </h3>
                <p class="text-center dark:text-dark-ex-black3 text-ex-black4">
                    {{ $t('payment.pinRequiredDescription') }}
                </p>
            </div>
        </div>

        <div class="space-y-3">
            <button
                @click="goToPinSetup"
                class="w-full bg-ex-success dark:bg-dark-ex-success text-white dark:text-dark-ex-black3 rounded-xl px-4 py-3 font-semibold"
            >
                {{ $t('payment.activatePinCode') }}
            </button>
            
            <button
                @click="closeModal"
                class="w-full bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray4 rounded-xl px-4 py-3 font-semibold"
            >
                {{ $t('common.cancel') }}
            </button>
        </div>
    </BaseModal>
</template> 