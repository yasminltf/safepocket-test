<script setup>
import BaseModal from './BaseModal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    userEmail: {
        type: String,
        required: true
    }
});

defineEmits(['update:show', 'confirm']);
</script>

<template>
    <BaseModal :title="$t('settings.twoFactor')" :show="show" @update:show="$emit('update:show', false)">
        <div class="p-6 flex flex-col items-center space-y-6">
            <img src="/images/lock.png" alt="Lock" class="w-32 h-32" />

            <p class="text-center text-ex-black3 dark:text-dark-ex-black3 text-lg">
                {{ $t('settings.twoFactorDescription') }}
                <span class="text-ex-success font-semibold">{{ props.userEmail }}</span>
                {{ $t('settings.twoFactorDescription2') }}
            </p>

            <hr class="w-full border-ex-gray4 dark:border-dark-ex-gray2" />

            <button class="w-full flex items-center justify-center py-4 text-lg bg-ex-success rounded-xl"
                @click="$emit('confirm')">
                {{ $t('common.continue') }}
            </button>
        </div>
    </BaseModal>
</template>