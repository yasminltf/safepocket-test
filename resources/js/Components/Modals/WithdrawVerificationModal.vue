<script setup>
import BaseModal from './BaseModal.vue';
import Lottie from '@/Components/LottieAnimation.vue';

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['update:show', 'verify']);
</script>

<template>
    <BaseModal
        :show="show"
        @close="$emit('update:show', false)"
        :title="$t('wallet.withdraw.withdrawalNotEnabled')"
    >
        <div class="p-6 flex flex-col items-center">
            <div class="w-72 h-72 rounded-3xl flex items-center justify-center mb-6">
                <Lottie path="/lottie-files/verification.json" :loop="true" />
            </div>
            <div class="flex flex-col text-center space-y-2 border border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl p-4">
                <h1 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ $t('wallet.withdraw.withdrawalNotEnabled') }}</h1>
                <p class="text-ex-black1 dark:text-ex-white text-sm">{{ $t('wallet.withdraw.withdrawalNotEnabledDescription') }}</p>
            </div>
            <button
                @click="$emit('verify')"
                class="w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-bold mt-6"
            >
                {{ $t('wallet.withdraw.continueForVerification') }}
            </button>
        </div>
    </BaseModal>
</template> 