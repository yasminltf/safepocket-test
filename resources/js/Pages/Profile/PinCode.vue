<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import { useToast } from '@/composables/useToast';
import axios from 'axios';

const { showSuccess, showError } = useToast();

const pin = ref('');
const errors = ref({});
const processing = ref(false);

const pinLength = 4;
const pinDisplay = ref(Array(pinLength).fill(''));
const timeouts = ref([]);

const handleNumberInput = (number) => {
    if (processing.value || pin.value.length >= pinLength) return;
    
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
            pinDisplay.value[currentPosition] = '*';
        }
    }, 300);
};

const handleBackspace = () => {
    if (processing.value || pin.value.length === 0) return;
    
    const position = pin.value.length - 1;
    
    // Clear timeout for the removed number
    if (timeouts.value[position]) {
        clearTimeout(timeouts.value[position]);
        timeouts.value[position] = null;
    }
    
    pin.value = pin.value.slice(0, -1);
    pinDisplay.value[position] = '';
};

const savePin = async () => {
    if (pin.value.length === pinLength) {
        processing.value = true;
        
        try {
            const response = await axios.post(route('profile.security.set-pin'), { pin: pin.value });
            
            // Show success message
            showSuccess('PIN set successfully');
            
            // Manually redirect to Security page
            router.visit(route('profile.security'));
            
        } catch (error) {
            console.error('PIN setup error:', error);
            
            // Handle validation errors
            if (error.response && error.response.status === 422 && error.response.data.errors) {
                errors.value = error.response.data.errors;
                if (error.response.data.errors.pin) {
                    showError(error.response.data.errors.pin[0]);
                }
            } else {
                // Generic error fallback
                const errorMsg = 'Failed to set PIN. Please try again.';
                errors.value = { pin: errorMsg };
                showError(errorMsg);
            }
            
            pin.value = '';
            pinDisplay.value = Array(pinLength).fill('');
        } finally {
            processing.value = false;
        }
    }
};

const openForgotPin = () => {
    router.visit(route('profile.security.forgot-pin'));
};
</script>

<template>
    <AppLayout hideBottomNav="true">
        <ProfileLayout :title="$t('settings.pinCode')" backRoute="profile.security">
            <div class="p-4">
                <div class="space-y-6">
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex flex-col items-center justify-center space-y-6">
                            <img src="/images/lock.svg" alt="Lock" class="w-32 h-32" />
                            <h2 class="text-xl text-ex-black3 dark:text-white font-semibold">{{ $t('settings.createPin')
                                }}</h2>
                        </div>

                        <div class="flex flex-col items-center space-y-8 mt-4">
                            <!-- PIN Display -->
                            <div class="flex gap-4 mb-8">
                                <input 
                                    type="text" 
                                    inputmode="numeric" 
                                    pattern="[0-9]*"
                                    maxlength="1"
                                    readonly
                                    v-for="(digit, index) in pinDisplay" 
                                    :key="index"
                                    :class="[
                                        'w-12 h-16 rounded-xl border-2 bg-ex-white dark:bg-dark-ex-white border-ex-info dark:border-ex-info flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-ex-white text-center',
                                        { 'opacity-50': processing }
                                    ]"
                                    :value="digit" 
                                />
                            </div>

                            <!-- Loading indicator -->
                            <div v-if="processing" class="text-center text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                                {{ $t('common.loading') }}...
                            </div>
                        </div>
                    </div>

                    <!-- Numeric Keypad -->
                    <div class="grid grid-cols-4 gap-4 max-w-xs mx-auto mt-auto bg-ex-gray dark:bg-dark-ex-gray2 rounded-2xl p-6">
                        <button
                            v-for="number in 9"
                            :key="number"
                            @click="handleNumberInput(number)"
                            :disabled="processing"
                            :class="[
                                'h-14 rounded-xl bg-ex-white dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-ex-white transition-opacity',
                                { 'opacity-50 cursor-not-allowed': processing }
                            ]"
                        >
                            {{ number }}
                        </button>
                        <button
                            @click="handleNumberInput(0)"
                            :disabled="processing"
                            :class="[
                                'h-14 rounded-xl bg-ex-white dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-ex-white transition-opacity',
                                { 'opacity-50 cursor-not-allowed': processing }
                            ]"
                        >
                            0
                        </button>
                        <button
                            @click="handleBackspace"
                            :disabled="processing"
                            :class="[
                                'h-14 rounded-xl bg-ex-white dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-ex-white transition-opacity',
                                { 'opacity-50 cursor-not-allowed': processing }
                            ]"
                        >
                            <Icon name="arrow-left-3" class="w-6 h-6 mt-2" />
                        </button>
                        <button
                            @click="savePin"
                            :disabled="processing"
                            :class="[
                                'h-14 rounded-xl bg-ex-info dark:bg-dark-ex-info flex items-center justify-center text-xl font-medium text-ex-white dark:text-ex-white transition-opacity',
                                { 'opacity-50 cursor-not-allowed': processing }
                            ]"
                        >
                            <div v-if="processing" class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                            <Icon v-else name="Tick-Square-3" size="2xl" />
                        </button>
                    </div>

                    <!-- Error Message -->
                    <div v-if="errors.pin" class="mt-4 text-center text-ex-error">
                        {{ errors.pin }}
                    </div>
                </div>
            </div>
        </ProfileLayout>
    </AppLayout>
</template>