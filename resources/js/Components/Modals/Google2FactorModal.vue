<script setup>
import {ref, watch} from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';
import { useI18n } from 'vue-i18n';
const { t } = useI18n();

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

const emit = defineEmits(['update:show', 'confirm']);

const step = ref('initial'); // 'initial', 'verify', 'success'
const qrCode = ref('');
const secretKey = ref('');
const verificationCode = ref('');
const errorMessage = ref('');
const isLoading = ref(false);

const generateQrCode = async () => {

    isLoading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.post(route('profile.security.setup-google-2fa'));

        qrCode.value = response.data.qr;
        secretKey.value = response.data.secret;
        step.value = 'verify';
    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'Failed to generate QR code.';
    } finally {
        isLoading.value = false;
    }
};

const verifyGoogleCode = async () => {
    if (!verificationCode.value || verificationCode.value.length !== 6) {
        errorMessage.value = 'Please enter a valid 6-digit code';
        return;
    }

    isLoading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.post(route('profile.security.verify-google-2fa'), {
            code: verificationCode.value,
        });

        if (response.data.success) {
            step.value = 'success';
            emit('confirm');
        } else {
            errorMessage.value = t('messages.invalidVerificationCodeTryAgain');
        }
    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'Network error. Please try again.';
    } finally {
        isLoading.value = false;
    }
};

const handleCodeInput = (e) => {
    verificationCode.value = e.target.value.replace(/\D/g, '').slice(0, 6);
    errorMessage.value = '';
};

const copySecretKey = async () => {
    try {
        await navigator.clipboard.writeText(secretKey.value);
    } catch (e) {
        console.error('Copy failed', e);
    }
};

watch(() => props.show, (value) => {
    if (value) {
        step.value = 'initial';
        qrCode.value = '';
        secretKey.value = '';
        verificationCode.value = '';
        errorMessage.value = '';
        isLoading.value = false;
    }
});
</script>

<template>
    <BaseModal :title="$t('settings.google2fa')" :show="show" @update:show="$emit('update:show', false)">
        <div class="p-6 flex flex-col items-center space-y-6">

            <!-- Step 1: Generate QR -->
            <div v-if="step === 'initial'" class="w-full text-center space-y-6">
                <div class="text-ex-gray4 mb-4">
                    <Icon name="shield-security" size="4xl"/>
                </div>
                <h3 class="text-ex-black3 dark:text-dark-ex-black3 text-xl font-semibold">
                    {{ $t('settings.enableGoogle2fa') }}
                </h3>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-base">
                    {{ $t('settings.google2faSetupDescription') }}
                </p>
                <button
                    class="w-full bg-ex-success text-white rounded-xl py-3 text-lg disabled:opacity-50"
                    :disabled="isLoading"
                    @click="generateQrCode"
                >
                    <span v-if="isLoading" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('common.verifying') }}
                    </span>
                    <span v-else>{{ $t('common.enable') }}</span>
                </button>
            </div>

            <!-- Step 2: Verify -->
            <div v-if="step === 'verify'" class="w-full space-y-6">
                <div class="text-center">
                    <div v-html="qrCode" class="mx-auto w-48 h-48"></div>
                    <p class="mt-5 text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ $t('settings.scanQrOrEnterCode') }}
                    </p>
                    <p
                        class="text-ex-success font-mono font-semibold text-lg mt-1 cursor-pointer select-none"
                        @click="copySecretKey"
                    >
                        <Icon name="copy" size="1xl"/>
                        {{ secretKey }}
                    </p>

                </div>

                <div>
                    <label class="block text-sm font-medium mb-2 text-ex-black3 dark:text-dark-ex-black3">
                        {{ $t('settings.verificationCode') }}
                    </label>
                    <input
                        type="text"
                        v-model="verificationCode"
                        @input="handleCodeInput"
                        maxlength="6"
                        placeholder="000000"
                        class="w-full px-4 py-3 text-center text-2xl font-mono bg-ex-white dark:bg-dark-ex-white border border-ex-gray2 rounded-xl focus:ring-2 focus:ring-ex-success focus:border-transparent"
                        :class="{ 'border-ex-error': errorMessage }"
                    />
                </div>

                <div v-if="errorMessage" class="text-ex-error text-sm text-center">
                    {{ errorMessage }}
                </div>

                <button
                    class="w-full bg-ex-success text-white rounded-xl py-3 text-lg disabled:opacity-50"
                    :disabled="isLoading || verificationCode.length !== 6"
                    @click="verifyGoogleCode"
                >
                    <span v-if="isLoading" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('common.verifying') }}
                    </span>
                    <span v-else>{{ $t('common.verify') }}</span>
                </button>
            </div>

            <!-- Step 3: Success -->
            <div v-if="step === 'success'" class="w-full text-center space-y-6">
                <div class="text-ex-success mb-4">
                    <Icon name="shield-tick" size="4xl"/>
                </div>
                <h3 class="text-ex-black3 dark:text-dark-ex-black3 text-xl font-semibold">
                    {{ $t('settings.google2faEnabled') }}
                </h3>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-base">
                    {{ $t('settings.google2faEnabledDescription') }}
                </p>

                <button
                    class="w-full bg-ex-success text-white rounded-xl py-3 text-lg disabled:opacity-50"
                    @click="$emit('update:show', false)"
                >
                    <span>{{ $t('common.done') }}</span>
                </button>
            </div>
        </div>
    </BaseModal>
</template>
