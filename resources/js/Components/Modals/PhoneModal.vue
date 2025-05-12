<script setup>
import { ref, computed } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            countryCode: '+372',
            phoneNumber: ''
        })
    },
    isLoading: Boolean,
    error: String
});

const emit = defineEmits(['update:show', 'sendCode']);

const countryCode = ref(props.initialData.countryCode || '+372');
const phoneNumber = ref(props.initialData.phoneNumber || '');

// Check if we're in development mode (for less strict validation)
const isDevelopment = ref(process.env.NODE_ENV === 'development');

// In this implementation, we validate Estonian numbers in production
const isValidPhoneNumber = computed(() => {
    if (isDevelopment.value) {
        // In development, accept any number with at least 5 digits
        return phoneNumber.value && phoneNumber.value.trim().length >= 5;
    } else {
        // In production, validate Estonian mobile numbers
        // Estonian mobile numbers typically start with 5 and are 7-8 digits long
        return phoneNumber.value && /^5\d{6,7}$/.test(phoneNumber.value.trim());
    }
});

const handlePhoneInput = (event) => {
    // Only allow numbers
    const value = event.target.value.replace(/[^0-9]/g, '');
    phoneNumber.value = value;
};

const sendCode = () => {
    if (!isValidPhoneNumber.value) return;
    
    emit('sendCode', {
        countryCode: countryCode.value,
        phoneNumber: phoneNumber.value
    });
};
</script>

<template>
    <BaseModal :show="show" :title="t('profile.phoneModal.title')" @update:show="$emit('update:show', $event)">
        <div class="text-ex-gray4 dark:text-dark-ex-gray4 mb-4">{{ t('profile.phoneModal.phoneDescription') }}</div>

        <div class="flex gap-4">
            <!-- Country code selector -->
            <div class="w-32 bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-2 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <img src="/images/flags/et-flag.svg" alt="Estonia" class="w-4 h-4 ml-2">
                    <span class="text-ex-black1 dark:text-dark-ex-black1 ml-2">+372</span>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4 mt-1">
                    <Icon name="arrow-down" size="xl" />
                </div>
            </div>
            
            <!-- Phone number input -->
            <div class="flex-1">
                <TextInput 
                    v-model="phoneNumber" 
                    type="tel" 
                    :label="t('profile.phoneModal.phoneNumber')" 
                    class="w-full" 
                    @input="handlePhoneInput"
                    :placeholder="isDevelopment ? 'Any number for testing' : '5XXXXXXX'"
                />
                <div v-if="phoneNumber && !isValidPhoneNumber" class="text-ex-error dark:text-dark-ex-error text-sm mt-1">
                    {{ isDevelopment 
                        ? t('profile.phoneModal.invalidNumberDev') 
                        : t('profile.phoneModal.invalidEstonianNumber') }}
                </div>
            </div>
        </div>

        <!-- Error message from prop -->
        <div v-if="error" class="text-ex-error dark:text-dark-ex-error text-center mt-4">
            {{ error }}
        </div>

        <!-- Information about verification -->
        <div class="mt-4 text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
            {{ isDevelopment 
                ? t('profile.phoneModal.verificationInfoDev') 
                : t('profile.phoneModal.verificationInfo') }}
        </div>

        <!-- Send code button -->
        <button 
            @click="sendCode"
            :disabled="!isValidPhoneNumber || isLoading"
            class="w-full bg-ex-success text-ex-white dark:text-dark-ex-black5 rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
            :class="{ 'opacity-50': !isValidPhoneNumber || isLoading }"
        >
            <div v-if="isLoading" class="animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-ex-white dark:border-dark-ex-black5"></div>
            <template v-else>
                <div class="text-ex-white dark:text-dark-ex-black5">
                    <Icon name="Send" size="xl" />
                </div>
                {{ t('profile.phoneModal.sendCode') }}
            </template>
        </button>
    </BaseModal>
</template>
