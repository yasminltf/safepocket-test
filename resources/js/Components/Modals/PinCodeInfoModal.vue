<script setup>
import { router } from '@inertiajs/vue3';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['update:show']);

const startSetup = () => {
    emit('update:show', false);
    router.visit(route('profile.security.pin-code'));
};
</script>

<template>
    <BaseModal :title="$t('settings.pinCode')" :show="show" @update:show="$emit('update:show', $event)">
        <div class="flex flex-col items-center justify-center space-y-6 mb-8">
                <div class="flex items-center justify-center">
                    <img src="/images/lock.svg" alt="Lock" class="w-32 h-32" />
                </div>
                <p class="text-center dark:text-dark-ex-black3 text-ex-black4">
                    {{ $t('settings.pinCodeDescription') }}
                </p>
            </div>

            <button
                @click="startSetup"
                class="w-full bg-ex-success dark:bg-dark-ex-success text-white dark:text-dark-ex-black3 rounded-xl px-4 py-2"
            >
                {{ $t('common.acceptAndActivate') }}
            </button>
    </BaseModal>
</template> 