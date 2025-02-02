<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['update:show', 'enabled']);

const step = ref(1); // 1: Info, 2: Enter Code
const code = ref('');
const errors = ref({});
const processing = ref(false);

const startActivation = () => {
    processing.value = true;
    router.post(route('profile.security.enable-2fa'), {}, {
        preserveScroll: true,
        onSuccess: () => {
            step.value = 2;
        },
        onError: (e) => {
            errors.value = e;
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};

const verifyCode = () => {
    processing.value = true;
    router.post(route('profile.security.verify-2fa'), { code: code.value }, {
        preserveScroll: true,
        onSuccess: () => {
            emit('enabled');
            emit('update:show', false);
        },
        onError: (e) => {
            errors.value = e;
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};

const closeModal = () => {
    step.value = 1;
    code.value = '';
    errors.value = {};
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" @update:show="closeModal">
        <div class="p-6 bg-white dark:bg-dark-ex-black rounded-t-3xl">
            <!-- Step 1: Info -->
            <div v-if="step === 1">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl text-ex-black3 dark:text-white">{{ $t('settings.twoFactor') }}</h2>
                </div>

                <div class="flex flex-col items-center justify-center space-y-6 mb-8">
                    <div class="w-24 h-24 flex items-center justify-center">
                        <Icon name="lock" size="4xl" class="text-primary" />
                    </div>
                    <p class="text-center text-ex-gray4">
                        {{ $t('settings.twoFactorDescription') }}
                    </p>
                </div>

                <PrimaryButton
                    @click="startActivation"
                    class="w-full"
                    :disabled="processing"
                >
                    <Icon v-if="processing" name="loader-2" class="animate-spin mr-2" />
                    {{ $t('common.acceptAndActivate') }}
                </PrimaryButton>
            </div>

            <!-- Step 2: Enter Code -->
            <div v-else>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl text-ex-black3 dark:text-white">{{ $t('settings.enterCode') }}</h2>
                </div>

                <form @submit.prevent="verifyCode" class="space-y-6">
                    <div>
                        <TextInput
                            v-model="code"
                            type="text"
                            :error="errors.code"
                            class="w-full"
                            :placeholder="$t('settings.enterVerificationCode')"
                        />
                        <div v-if="errors.code" class="text-ex-error text-sm mt-1">
                            {{ errors.code }}
                        </div>
                    </div>

                    <PrimaryButton
                        type="submit"
                        class="w-full"
                        :disabled="processing"
                    >
                        <Icon v-if="processing" name="loader-2" class="animate-spin mr-2" />
                        {{ $t('common.verify') }}
                    </PrimaryButton>
                </form>
            </div>
        </div>
    </BaseModal>
</template> 