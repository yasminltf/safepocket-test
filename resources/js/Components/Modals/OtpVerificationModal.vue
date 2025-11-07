<script setup>
import { ref, watch, nextTick } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    phoneNumber: String,
    countryCode: String,
    isLoading: Boolean,
    error: String
});

const emit = defineEmits(['update:show', 'verify', 'resend']);

const otpDigits = ref(['', '', '', '', '', '']);
const activeIndex = ref(0);

// Watch for show prop changes to reset the form and focus first input
watch(() => props.show, async (newVal) => {
    if (newVal) {
        otpDigits.value = ['', '', '', '', '', ''];
        activeIndex.value = 0;
        // Focus the first OTP input when modal opens
        await nextTick();
        setTimeout(() => {
            const firstInput = document.getElementById('otp-input-0');
            if (firstInput) {
                firstInput.focus();
            }
        }, 100);
    }
});

const handleInput = (index, event) => {
    const value = event.target.value;
    
    // Only allow numbers
    if (!/^\d*$/.test(value)) {
        event.target.value = otpDigits.value[index];
        return;
    }
    
    // If the user enters multiple digits at once (paste), distribute them
    if (value.length > 1) {
        const digits = value.split('').filter(d => /^\d$/.test(d));
        for (let i = 0; i < digits.length && index + i < otpDigits.value.length; i++) {
            otpDigits.value[index + i] = digits[i];
        }
        
        // Move focus to the next empty input or the last input
        const nextEmptyIndex = otpDigits.value.findIndex(d => d === '');
        const focusIndex = nextEmptyIndex !== -1 ? nextEmptyIndex : otpDigits.value.length - 1;
        activeIndex.value = focusIndex;
        
        // Focus the next input
        setTimeout(() => {
            const nextInput = document.getElementById(`otp-input-${focusIndex}`);
            if (nextInput) nextInput.focus();
        }, 0);
        
        return;
    }
    
    // Handle single digit input
    otpDigits.value[index] = value;
    event.target.value = value;
    
    // Auto-focus next input
    if (value && index < otpDigits.value.length - 1) {
        activeIndex.value = index + 1;
        setTimeout(() => {
            const nextInput = document.getElementById(`otp-input-${index + 1}`);
            if (nextInput) nextInput.focus();
        }, 0);
    }
};

const handleKeydown = (index, event) => {
    // Handle backspace
    if (event.key === 'Backspace') {
        event.preventDefault();
        if (!otpDigits.value[index] && index > 0) {
            // If current input is empty, move to previous input and clear it
            otpDigits.value[index - 1] = '';
            activeIndex.value = index - 1;
            setTimeout(() => {
                const prevInput = document.getElementById(`otp-input-${index - 1}`);
                if (prevInput) prevInput.focus();
            }, 0);
        } else {
            // Clear current input
            otpDigits.value[index] = '';
        }
    }
    
    // Handle left arrow
    if (event.key === 'ArrowLeft' && index > 0) {
        activeIndex.value = index - 1;
        setTimeout(() => {
            const prevInput = document.getElementById(`otp-input-${index - 1}`);
            if (prevInput) prevInput.focus();
        }, 0);
    }
    
    // Handle right arrow
    if (event.key === 'ArrowRight' && index < otpDigits.value.length - 1) {
        activeIndex.value = index + 1;
        setTimeout(() => {
            const nextInput = document.getElementById(`otp-input-${index + 1}`);
            if (nextInput) nextInput.focus();
        }, 0);
    }
};

const verify = () => {
    const otp = otpDigits.value.join('');
    if (otp.length === 6) {
        emit('verify', otp);
    }
};

const resendCode = () => {
    emit('resend');
};
</script>

<template>
    <BaseModal :show="show" :title="t('profile.otpModal.title')" @update:show="$emit('update:show', $event)">
        <div class="text-ex-gray4 dark:text-dark-ex-gray4 mb-4">
            {{ t('profile.otpModal.enterVerificationCode') }} 
            <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                {{ countryCode }} {{ phoneNumber }}
            </span>
        </div>

        <div class="flex justify-between gap-2 mb-6">
            <template v-for="(digit, index) in otpDigits" :key="index">
                <input
                    :id="`otp-input-${index}`"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    class="w-12 h-12 bg-ex-white dark:bg-dark-ex-white text-center text-xl font-bold border-2 border-ex-gray3 dark:border-dark-ex-gray3 rounded-lg focus:border-ex-success dark:focus:border-ex-success focus:outline-none text-ex-black1 dark:text-dark-ex-black1"
                    :class="{ 'border-ex-success dark:border-ex-success': index === activeIndex }"
                    :value="otpDigits[index]"
                    @input="handleInput(index, $event)"
                    @keydown="handleKeydown(index, $event)"
                    @focus="activeIndex = index"
                />
            </template>
        </div>

        <div v-if="error" class="text-ex-error dark:text-dark-ex-error text-center mb-4">
            {{ error }}
        </div>

        <div class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm text-center mb-4">
            {{ t('profile.otpModal.codeValidTime') }}
        </div>

        <button 
            type="button"
            @click.prevent="verify"
            :disabled="otpDigits.some(d => d === '') || isLoading"
            class="w-full bg-ex-success text-ex-white dark:text-dark-ex-black5 rounded-xl py-4 mb-4 flex items-center justify-center gap-2"
            :class="{ 'opacity-50 cursor-not-allowed': otpDigits.some(d => d === '') || isLoading }"
        >
            <div v-if="isLoading" class="animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-ex-white dark:border-dark-ex-black5"></div>
            <template v-else>
                <div class="text-ex-white dark:text-dark-ex-black5">
                    <Icon name="Tick-Square-3" size="xl" />
                </div>
                {{ t('profile.otpModal.verify') }}
            </template>
        </button>

        <button 
            type="button"
            @click.prevent="resendCode"
            :disabled="isLoading"
            class="w-full bg-transparent text-ex-black1 dark:text-dark-ex-black1 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl py-4 flex items-center justify-center gap-2"
            :class="{ 'opacity-50 cursor-not-allowed': isLoading }"
        >
            <div class="text-ex-black1 dark:text-dark-ex-black1">
                <Icon name="Send" size="xl" />
            </div>
            {{ t('profile.otpModal.resend') }}
        </button>
    </BaseModal>
</template> 