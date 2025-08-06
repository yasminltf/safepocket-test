<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';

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

const verificationCode = ref('');
const isLoading = ref(false);
const errorMessage = ref('');
const step = ref('initial'); // 'initial', 'code-sent', 'verifying'

const sendVerificationCode = async () => {
    isLoading.value = true;
    errorMessage.value = '';
    
    try {
        const response = await axios.post(route('profile.security.enable-2fa'));
        
        if (response.data.success) {
            step.value = 'code-sent';
        }
    } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = 'Failed to send verification code. Please try again.';
        }
    } finally {
        isLoading.value = false;
    }
};

const verifyCode = async () => {
    if (!verificationCode.value || verificationCode.value.length !== 6) {
        errorMessage.value = 'Please enter a valid 6-digit code';
        return;
    }
    
    isLoading.value = true;
    errorMessage.value = '';
    
    try {
        const response = await axios.post(route('profile.security.verify-2fa'), {
            code: verificationCode.value
        });
        
        if (response.data.success) {
            step.value = 'verifying';
            emit('confirm');
        }
    } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = 'Network error. Please try again.';
        }
    } finally {
        isLoading.value = false;
    }
};

const handleCodeInput = (event) => {
    // Only allow numbers and limit to 6 digits
    const value = event.target.value.replace(/\D/g, '').slice(0, 6);
    verificationCode.value = value;
    errorMessage.value = '';
};

const resendCode = () => {
    verificationCode.value = '';
    step.value = 'initial';
    sendVerificationCode();
};

// Reset modal when it's opened
watch(() => props.show, (newValue) => {
    if (newValue) {
        step.value = 'initial';
        verificationCode.value = '';
        errorMessage.value = '';
        isLoading.value = false;
    }
});
</script>

<template>
    <BaseModal :title="$t('settings.twoFactor')" :show="show" @update:show="$emit('update:show', false)">
        <div class="p-6 flex flex-col items-center space-y-6">
            <!-- Step 1: Initial -->
            <div v-if="step === 'initial'" class="w-full space-y-6">
                <div class="text-center">
                    <div class="text-ex-gray4 mb-4">
                        <Icon name="shield-tick" size="4xl" />
                    </div>
                    <h3 class="text-ex-black3 dark:text-dark-ex-black3 text-xl font-semibold mb-2">
                        {{ $t('settings.enableTwoFactor') }}
                    </h3>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-base">
                        {{ $t('settings.twoFactorSetupDescription') }}
                    </p>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="text-ex-gray4">
                            <Icon name="Message-2" size="xl" />
                        </div>
                        <div>
                            <p class="text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium">
                                {{ $t('settings.verificationCodeWillBeSent') }}
                            </p>
                            <p class="text-ex-success font-semibold text-sm">{{ props.userEmail }}</p>
                        </div>
                    </div>
                </div>

                <button 
                    class="w-full flex items-center justify-center py-4 text-lg bg-ex-success text-white rounded-xl disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="isLoading"
                    @click="sendVerificationCode"
                >
                    <span v-if="isLoading" class="flex items-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('common.sending') }}
                    </span>
                    <span v-else>{{ $t('common.sendCode') }}</span>
                </button>
            </div>

            <!-- Step 2: Code Sent -->
            <div v-if="step === 'code-sent'" class="w-full space-y-6">
                <div class="text-center">
                    <div class="text-ex-success mb-4">
                        <Icon name="Message-2" size="4xl" />
                    </div>
                    <h3 class="text-ex-black3 dark:text-dark-ex-black3 text-xl font-semibold mb-2">
                        {{ $t('settings.codeSent') }}
                    </h3>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-base">
                        {{ $t('settings.enterCodeSentTo') }}
                        <span class="text-ex-success font-semibold">{{ props.userEmail }}</span>
                    </p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium mb-2">
                            {{ $t('settings.verificationCode') }}
                        </label>
                        <input
                            type="text"
                            v-model="verificationCode"
                            @input="handleCodeInput"
                            maxlength="6"
                            placeholder="000000"
                            class="w-full px-4 py-3 text-center text-2xl font-mono bg-ex-white dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl focus:outline-none focus:ring-2 focus:ring-ex-success focus:border-transparent"
                            :class="{ 'border-ex-error': errorMessage }"
                        />
                    </div>

                    <div v-if="errorMessage" class="text-ex-error text-sm text-center">
                        {{ errorMessage }}
                    </div>

                    <button 
                        class="w-full flex items-center justify-center py-4 text-lg bg-ex-success text-white rounded-xl disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="isLoading || verificationCode.length !== 6"
                        @click="verifyCode"
                    >
                        <span v-if="isLoading" class="flex items-center gap-2">
                            <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                            {{ $t('common.verifying') }}
                        </span>
                        <span v-else>{{ $t('common.verify') }}</span>
                    </button>

                    <div class="text-center">
                        <button 
                            class="text-ex-gray4 hover:text-ex-black3 dark:hover:text-dark-ex-black3 text-sm"
                            @click="resendCode"
                            :disabled="isLoading"
                        >
                            {{ $t('settings.didntReceiveCode') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 3: Verifying -->
            <div v-if="step === 'verifying'" class="w-full space-y-6">
                <div class="text-center">
                    <div class="text-ex-success mb-4">
                        <Icon name="shield-tick" size="4xl" />
                    </div>
                    <h3 class="text-ex-black3 dark:text-dark-ex-black3 text-xl font-semibold mb-2">
                        {{ $t('settings.twoFactorEnabled') }}
                    </h3>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-base">
                        {{ $t('settings.twoFactorEnabledDescription') }}
                    </p>
                </div>
            </div>
        </div>
    </BaseModal>
</template>