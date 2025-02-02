<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const step = ref(1); // 1: Info, 2: Create PIN, 3: Confirm PIN
const pin = ref('');
const confirmPin = ref('');
const errors = ref({});
const processing = ref(false);

const pinLength = 4;
const pinDisplay = ref(Array(pinLength).fill(''));
const confirmPinDisplay = ref(Array(pinLength).fill(''));

const handleNumberInput = (number) => {
    if (step.value === 2 && pin.value.length < pinLength) {
        pin.value += number;
        pinDisplay.value[pin.value.length - 1] = '*';
        if (pin.value.length === pinLength) {
            step.value = 3;
        }
    } else if (step.value === 3 && confirmPin.value.length < pinLength) {
        confirmPin.value += number;
        confirmPinDisplay.value[confirmPin.value.length - 1] = '*';
        if (confirmPin.value.length === pinLength) {
            verifyAndSavePin();
        }
    }
};

const handleBackspace = () => {
    if (step.value === 2 && pin.value.length > 0) {
        pin.value = pin.value.slice(0, -1);
        pinDisplay.value[pin.value.length] = '';
    } else if (step.value === 3 && confirmPin.value.length > 0) {
        confirmPin.value = confirmPin.value.slice(0, -1);
        confirmPinDisplay.value[confirmPin.value.length] = '';
    }
};

const verifyAndSavePin = () => {
    if (pin.value !== confirmPin.value) {
        errors.value = { pin: 'PINs do not match' };
        step.value = 2;
        pin.value = '';
        confirmPin.value = '';
        pinDisplay.value = Array(pinLength).fill('');
        confirmPinDisplay.value = Array(pinLength).fill('');
        return;
    }

    processing.value = true;
    router.post(route('profile.security.set-pin'), { pin: pin.value }, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('profile.security'));
        },
        onError: (e) => {
            errors.value = e;
            step.value = 2;
            pin.value = '';
            confirmPin.value = '';
            pinDisplay.value = Array(pinLength).fill('');
            confirmPinDisplay.value = Array(pinLength).fill('');
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};

const startSetup = () => {
    step.value = 2;
};

const openForgotPin = () => {
    router.visit(route('profile.security.forgot-pin'));
};
</script>

<template>
    <AppLayout>
        <ProfileLayout :title="$t('settings.pinCode')" backRoute="profile.security">
            <div class="p-4">
                <!-- Step 1: Info -->
                <div v-if="step === 1" class="space-y-6">
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex flex-col items-center justify-center space-y-6">
                            <div class="w-24 h-24 flex items-center justify-center">
                                <Icon name="lock" class="text-primary" size="4xl" />
                            </div>
                            <p class="text-center text-ex-gray4">
                                {{ $t('settings.pinCodeDescription') }}
                            </p>
                        </div>
                    </div>

                    <PrimaryButton
                        @click="startSetup"
                        class="w-full"
                    >
                        {{ $t('common.acceptAndActivate') }}
                    </PrimaryButton>
                </div>

                <!-- Step 2: Create PIN -->
                <div v-else-if="step === 2" class="space-y-6">
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <h2 class="text-xl text-ex-black3 dark:text-white mb-8">{{ $t('settings.createPin') }}</h2>

                        <div class="flex flex-col items-center space-y-8">
                            <!-- PIN Display -->
                            <div class="flex gap-4 mb-8">
                                <div v-for="(digit, index) in pinDisplay" :key="index"
                                    class="w-12 h-12 rounded-xl border-2 border-ex-gray2 dark:border-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-white">
                                    {{ digit }}
                                </div>
                            </div>

                            <!-- Number Pad -->
                            <div class="grid grid-cols-3 gap-4 w-full max-w-xs">
                                <button v-for="n in 9" :key="n"
                                    @click="handleNumberInput(n)"
                                    class="w-16 h-16 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-white">
                                    {{ n }}
                                </button>
                                <button @click="handleNumberInput(0)"
                                    class="w-16 h-16 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-white">
                                    0
                                </button>
                                <button @click="handleBackspace"
                                    class="w-16 h-16 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center">
                                    <Icon name="delete" size="xl" class="text-ex-black3 dark:text-white" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Forgot PIN Link -->
                    <div class="text-center">
                        <button @click="openForgotPin" class="text-ex-error">
                            {{ $t('settings.forgotPin') }}
                        </button>
                    </div>
                </div>

                <!-- Step 3: Confirm PIN -->
                <div v-else-if="step === 3" class="space-y-6">
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <h2 class="text-xl text-ex-black3 dark:text-white mb-8">{{ $t('settings.confirmPin') }}</h2>

                        <div class="flex flex-col items-center space-y-8">
                            <!-- PIN Display -->
                            <div class="flex gap-4 mb-8">
                                <div v-for="(digit, index) in confirmPinDisplay" :key="index"
                                    class="w-12 h-12 rounded-xl border-2 border-ex-gray2 dark:border-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-white">
                                    {{ digit }}
                                </div>
                            </div>

                            <!-- Number Pad -->
                            <div class="grid grid-cols-3 gap-4 w-full max-w-xs">
                                <button v-for="n in 9" :key="n"
                                    @click="handleNumberInput(n)"
                                    class="w-16 h-16 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-white">
                                    {{ n }}
                                </button>
                                <button @click="handleNumberInput(0)"
                                    class="w-16 h-16 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center text-xl font-medium text-ex-black3 dark:text-white">
                                    0
                                </button>
                                <button @click="handleBackspace"
                                    class="w-16 h-16 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center">
                                    <Icon name="delete" size="xl" class="text-ex-black3 dark:text-white" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Forgot PIN Link -->
                    <div class="text-center">
                        <button @click="openForgotPin" class="text-ex-error">
                            {{ $t('settings.forgotPin') }}
                        </button>
                    </div>
                </div>

                <!-- Error Message -->
                <div v-if="errors.pin" class="mt-4 text-center text-ex-error">
                    {{ errors.pin }}
                </div>
            </div>
        </ProfileLayout>
    </AppLayout>
</template> 