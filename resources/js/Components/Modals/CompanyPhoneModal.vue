<script setup>
import { ref, computed, watch, nextTick } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';
import BasePopup from '../Popups/BasePopup.vue';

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
    error: String,
    countries: {
        type: Array,
        default: () => [
            { id: 1, name: 'Estonia', country_code: '+372', flag: '/images/flags/et-flag.svg' },
            { id: 2, name: 'Lithuania', country_code: '+370', flag: '/images/flags/et-flag.svg' },
            { id: 3, name: 'Latvia', country_code: '+371', flag: '/images/flags/et-flag.svg' }
        ]
    }
});

const emit = defineEmits(['update:show', 'sendCode']);

const showCountryDropdown = ref(false);

// Check if we're in development mode (for less strict validation)
const isDevelopment = ref(process.env.NODE_ENV === 'development');

// Initialize country selection - default to Estonia (first country)
const selectedCountry = ref(
    props.countries.find(c => c.country_code === props.initialData.countryCode) || 
    props.countries[0] || 
    null
);

// Initialize with the selected country's code
const countryCode = ref(selectedCountry.value?.country_code || '+372');
const phoneNumber = ref(props.initialData.phoneNumber || '');
const phoneInputRef = ref(null);

// Focus phone input when modal opens
watch(() => props.show, async (newVal) => {
    if (newVal) {
        await nextTick();
        // Find the input element inside TextInput component
        // Try multiple methods to access the input element
        let inputElement = null;
        if (phoneInputRef.value) {
            // Vue 3: try $el first (for single root element components)
            if (phoneInputRef.value.$el) {
                inputElement = phoneInputRef.value.$el.querySelector('input');
            }
            // Fallback: try getRootNode or direct access
            if (!inputElement && phoneInputRef.value.getRootNode) {
                const root = phoneInputRef.value.getRootNode();
                inputElement = root?.querySelector('input');
            }
        }
        // Final fallback: use querySelector to find tel input in the modal
        if (!inputElement) {
            // Find the input that's inside our modal (BaseModal uses fixed positioning)
            const modal = document.querySelector('.fixed.inset-0.z-50 .fixed.bottom-0 input[type="tel"]');
            if (modal) {
                inputElement = modal;
            }
        }
        if (inputElement) {
            setTimeout(() => {
                inputElement.focus();
            }, 150);
        }
    }
});

// Select a country
const selectCountry = (country) => {
    selectedCountry.value = country;
    countryCode.value = country.country_code;
    showCountryDropdown.value = false;
    phoneNumber.value = ''; // Clear phone number when country changes
};

// Validate phone numbers for Baltic countries
const isValidPhoneNumber = computed(() => {
    if (isDevelopment.value) {
        // In development, accept any number with at least 5 digits
        return phoneNumber.value && phoneNumber.value.trim().length >= 5;
    }
    
    if (!phoneNumber.value) return false;
    
    const cleanNumber = phoneNumber.value.trim();
    
    // Validate based on selected country
    switch (countryCode.value) {
        case '+372': // Estonia
            // Estonian mobile numbers typically start with 5 and are 7-8 digits long
            return /^5\d{6,7}$/.test(cleanNumber);
        case '+370': // Lithuania
            // Lithuanian mobile numbers are 8 digits and start with 6
            return /^6\d{7}$/.test(cleanNumber);
        case '+371': // Latvia
            // Latvian mobile numbers are 8 digits and start with 2
            return /^2\d{7}$/.test(cleanNumber);
        default:
            return cleanNumber.length >= 7 && cleanNumber.length <= 8;
    }
});

const handlePhoneInput = (event) => {
    // Only allow numbers
    const value = event.target.value.replace(/[^0-9]/g, '');
    phoneNumber.value = value;
};

// Get placeholder based on selected country
const getPhonePlaceholder = () => {
    switch (countryCode.value) {
        case '+372': // Estonia
            return '5XXXXXXX';
        case '+370': // Lithuania
            return '6XXXXXXX';
        case '+371': // Latvia
            return '2XXXXXXX';
        default:
            return 'XXXXXXXX';
    }
};

// Get error message based on selected country
const getValidationErrorMessage = () => {
    switch (countryCode.value) {
        case '+372': // Estonia
            return t('profile.companyPhoneModal.invalidEstonianNumber');
        case '+370': // Lithuania
            return t('profile.companyPhoneModal.invalidLithuanianNumber');
        case '+371': // Latvia
            return t('profile.companyPhoneModal.invalidLatvianNumber');
        default:
            return t('profile.companyPhoneModal.invalidNumber');
    }
};

const sendCode = () => {
    if (!isValidPhoneNumber.value) return;
    
    emit('sendCode', {
        countryId: selectedCountry.value.id,
        countryCode: countryCode.value,
        phoneNumber: phoneNumber.value
    });
};
</script>

<template>
    <BaseModal :show="show" :title="t('profile.companyPhoneModal.title')" @update:show="$emit('update:show', $event)">
        <div class="text-ex-gray4 dark:text-dark-ex-gray4 mb-4">{{ t('profile.companyPhoneModal.phoneDescription') }}</div>

        <div class="flex gap-4 pb-4">
            <!-- Country code selector -->
            <div class="relative w-1/3">
                <button
                    @click="showCountryDropdown = !showCountryDropdown"
                    class="w-full h-full bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <div v-if="selectedCountry" class="flex items-center gap-2">
                        <img 
                            :src="selectedCountry.flag" 
                            :alt="selectedCountry.name" 
                            class="w-4 h-4 ml-1"
                            @error="$event.target.src = '/images/flags/et-flag.svg'">
                        <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">{{ selectedCountry.country_code }}</span>
                        <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm ml-2 hidden md:inline">{{ selectedCountry.name }}</span>
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="arrow-down" size="lg" />
                    </div>
                </button>
                
                <!-- Country dropdown -->
                <div v-if="showCountryDropdown" class="absolute top-full left-0 right-0 mt-1 bg-ex-white dark:bg-dark-ex-white rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                    <BasePopup
                        :show="showCountryDropdown"
                        :title="t('profile.phoneModal.title')"
                        @update:show="showCountryDropdown = $event"
                    >
                        <div v-for="country in countries" :key="country.id" class="p-3 flex items-center gap-3 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-ex-gray2 dark:border-dark-ex-gray2 last:border-b-0 transition-colors first:rounded-t-xl last:rounded-b-xl">
                            <button @click="selectCountry(country)" class="w-full flex items-center gap-3 cursor-pointer">
                                <img 
                                :src="country.flag || '/images/flags/et-flag.svg'" 
                                :alt="country.name" 
                                class="w-4 h-4"
                                @error="$event.target.src = '/images/flags/et-flag.svg'">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">{{ country.country_code }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm ml-auto">{{ country.name }}</span>
                            </button>
                        </div>
                    </BasePopup>
                </div>
            </div>
            
            <!-- Phone number input -->
            <div class="flex w-2/3">
                <TextInput 
                    ref="phoneInputRef"
                    v-model="phoneNumber" 
                    type="tel" 
                    :label="t('profile.companyPhoneModal.phoneNumber')" 
                    class="w-full" 
                    @input="handlePhoneInput"
                    :placeholder="isDevelopment ? 'Any number for testing' : getPhonePlaceholder()"
                />
            </div>
        </div>

        <div v-if="phoneNumber && !isValidPhoneNumber" class="text-ex-error dark:text-dark-ex-error text-sm mt-1">
                    {{ isDevelopment 
                        ? t('profile.companyPhoneModal.invalidNumberDev') 
                        : getValidationErrorMessage() }}
                </div>

        <!-- Error message from prop -->
        <div v-if="error" class="text-ex-error dark:text-dark-ex-error text-center mt-4">
            {{ error }}
        </div>

        <!-- Information about verification -->
        <div v-if="isDevelopment" class="mt-4 text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
            {{ t('profile.companyPhoneModal.verificationInfoDev') }}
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
                {{ t('profile.companyPhoneModal.sendCode') }}
            </template>
        </button>
    </BaseModal>
</template>
