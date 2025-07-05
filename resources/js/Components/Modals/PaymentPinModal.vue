<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';

const props = defineProps({
    show: Boolean,
    amount: {
        type: Number,
        required: true
    }
});

const emit = defineEmits(['update:show', 'pin-verified', 'pin-error']);

const pin = ref('');
const errors = ref({});
const processing = ref(false);

const pinLength = 4;
const pinDisplay = ref(Array(pinLength).fill(''));
const timeouts = ref([]);

const handleNumberInput = (number) => {
    if (pin.value.length < pinLength) {
        const currentPosition = pin.value.length;
        
        // Clear any existing timeout for this position
        if (timeouts.value[currentPosition]) {
            clearTimeout(timeouts.value[currentPosition]);
        }

        pin.value += number;
        pinDisplay.value[currentPosition] = number;

        // Set new timeout to mask the number
        timeouts.value[currentPosition] = setTimeout(() => {
            if (pinDisplay.value[currentPosition] !== '') {
                pinDisplay.value[currentPosition] = '•';
            }
        }, 500);

        // Auto-verify when 4 digits are entered
        if (pin.value.length === pinLength) {
            setTimeout(() => {
                validatePin();
            }, 100);
        }
    }
};

const handleBackspace = () => {
    if (pin.value.length > 0) {
        const position = pin.value.length - 1;
        
        // Clear timeout for the removed number
        if (timeouts.value[position]) {
            clearTimeout(timeouts.value[position]);
            timeouts.value[position] = null;
        }
        
        pin.value = pin.value.slice(0, -1);
        pinDisplay.value[position] = '';
        
        // Clear any errors when user starts correcting
        errors.value = {};
    }
};

const validatePin = async () => {
    if (pin.value.length === pinLength) {
        processing.value = true;
        errors.value = {};
        
        try {
            const response = await axios.post(route('profile.security.validate-pin'), { 
                pin: pin.value 
            });
            
            emit('pin-verified', response.data);
            resetPin();
        } catch (error) {
            errors.value = error.response?.data || { message: 'Invalid PIN' };
            emit('pin-error', errors.value);
            resetPin();
        } finally {
            processing.value = false;
        }
    }
};

const resetPin = () => {
    pin.value = '';
    pinDisplay.value = Array(pinLength).fill('');
    // Clear all timeouts
    timeouts.value.forEach(timeout => {
        if (timeout) clearTimeout(timeout);
    });
    timeouts.value = [];
};

watch(() => props.show, (newValue) => {
    if (!newValue) {
        resetPin();
        errors.value = {};
        processing.value = false;
    }
});
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="$t('payment.paymentByWallet')"
        @update:show="$emit('update:show', $event)"
        :closable="false"
    >
        <div class="space-y-6">
            <!-- Lock Icon and Title -->
            <div class="flex flex-col items-center space-y-4">
                <div class="relative">
                    <!-- Lock body -->
                    <div class="w-20 h-14 bg-gradient-to-b from-gray-700 to-gray-800 rounded-lg relative">
                        <!-- Lock shackle -->
                        <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-10 h-8 border-4 border-yellow-400 rounded-t-full bg-transparent"></div>
                        <!-- Lock center circle -->
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-6 h-6 bg-gray-600 rounded-full">
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-2 h-2 bg-yellow-400 rounded-full"></div>
                        </div>
                    </div>
                </div>
                
                <h2 class="text-xl font-semibold text-ex-white dark:text-dark-ex-black3">
                    {{ $t('payment.enterYourPin') }}
                </h2>
            </div>

            <!-- PIN Input Display -->
            <div class="flex justify-center gap-4 mb-8">
                <div
                    v-for="(digit, index) in pinDisplay"
                    :key="index"
                    :class="[
                        'w-16 h-20 rounded-xl border-2 flex items-center justify-center text-2xl font-medium text-center',
                        errors.message ? 'border-ex-error' : 'border-ex-info bg-ex-gray1 dark:bg-dark-ex-gray1',
                        index === 0 && pin.length === 0 ? 'border-ex-info' : ''
                    ]"
                >
                    {{ digit }}
                </div>
            </div>

            <!-- Error Message -->
            <div v-if="errors.message" class="text-center text-ex-error text-sm">
                {{ errors.message }}
            </div>

            <!-- Processing Indicator -->
            <div v-if="processing" class="text-center text-ex-gray4 text-sm">
                {{ $t('payment.verifyingPin') }}
            </div>
        </div>

        <!-- Numeric Keypad -->
        <div class="mt-8 bg-ex-gray dark:bg-dark-ex-gray2 rounded-2xl p-6">
            <div class="grid grid-cols-3 gap-4 mb-4">
                <button
                    v-for="number in 9"
                    :key="number"
                    @click="handleNumberInput(number)"
                    :disabled="processing"
                    class="h-14 rounded-xl bg-ex-white dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-dark-ex-black3 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 transition-colors disabled:opacity-50"
                >
                    {{ number }}
                </button>
            </div>
            
            <div class="grid grid-cols-4 gap-4">
                <!-- Empty space -->
                <div></div>
                
                <!-- Zero -->
                <button
                    @click="handleNumberInput(0)"
                    :disabled="processing"
                    class="h-14 rounded-xl bg-ex-white dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-dark-ex-black3 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 transition-colors disabled:opacity-50"
                >
                    0
                </button>
                
                <!-- Dot (disabled) -->
                <button
                    disabled
                    class="h-14 rounded-xl bg-ex-white dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-gray4 dark:text-dark-ex-gray4 opacity-50"
                >
                    •
                </button>
                
                <!-- Backspace -->
                <button
                    @click="handleBackspace"
                    :disabled="processing"
                    class="h-14 rounded-xl bg-ex-info dark:bg-dark-ex-info flex items-center justify-center text-xl font-medium text-ex-white dark:text-dark-ex-white hover:bg-ex-info/90 dark:hover:bg-dark-ex-info/90 transition-colors disabled:opacity-50"
                >
                    <Icon name="arrow-left" size="lg" />
                </button>
            </div>
        </div>
    </BaseModal>
</template> 