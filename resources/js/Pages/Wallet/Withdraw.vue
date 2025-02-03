<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import textInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import PinCodeInput from '@/Components/Modals/PinCodeInput.vue';
import Lottie from '@/Components/LottieAnimation.vue';
const { t } = useI18n();
const withdrawAmount = ref('');
const selectedBankAccount = ref(null);
const showVerificationModal = ref(false);
const showPinModal = ref(false);
const showSuccessModal = ref(false);
const fee = 3;

const yourBalance = ref(1500);

const bankAccounts = [
    {
        id: 1,
        name: 'Amin Shahnavi',
        iban: 'EE504337733407',
        bank: 'SEB',
        image: '/images/banks/seb.png'
    }
];

const theAmountYouReceive = computed(() => {
    if (!withdrawAmount.value) return 0;
    return Number(withdrawAmount.value) - fee;
});

const handleContinue = () => {
    if (!withdrawAmount.value || !selectedBankAccount.value) return;
    showVerificationModal.value = true;
};

const handleVerification = () => {
    showVerificationModal.value = false;
    showPinModal.value = true;
};

const handlePinSubmit = () => {
    showPinModal.value = false;
    showSuccessModal.value = true;
};
</script>

<template>
    <AppLayout :hideBottomNav="true">
        <ProfileLayout :title="$t('wallet.withdraw.title')">
            <div class="p-2 space-y-6 pb-24">
                <!-- Withdraw Amount Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="text-ex-gray5 dark:text-ex-gray0">
                            <Icon :name="withdrawAmount ? 'money' : 'Edit-Square-3'" size="2xl" />
                        </div>
                        <div>
                            <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">{{ $t('wallet.withdraw.amount') }}</h2>
                            <p class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ $t('wallet.withdraw.amountDescription') }}</p>
                        </div>
                    </div>
                    <textInput
                        v-model="withdrawAmount"
                        type="text"
                        icon="euro"
                        :label="$t('wallet.withdraw.amount')"
                        :placeholder="$t('wallet.withdraw.amount')"
                        class="text-lg"
                    />
                    <!-- Your Balance -->
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-ex-gray5">
                            <Icon name="Wallet-3" size="xl" />
                            <span>{{ $t('wallet.withdraw.yourBalance') }}</span>
                        </div>
                        <span :class="withdrawAmount <= yourBalance ? 'text-ex-info' : 'text-ex-error'">{{ $t('currency.euro') }}{{ yourBalance }}</span>
                    </div>
                    <!-- Requested Amount -->
                    <div v-if="withdrawAmount" class="flex items-center justify-between text-sm">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-ex-gray5">
                            <Icon name="money" size="xl" />
                            <span>{{ $t('wallet.withdraw.requestedAmount') }}</span>
                        </div>
                        <span :class="withdrawAmount <= yourBalance ? 'text-ex-black1 dark:text-dark-ex-black4' : 'text-ex-error'">{{ $t('currency.euro') }}{{ withdrawAmount }}</span>
                    </div>
                    <!-- Fee -->
                    <div v-if="withdrawAmount" class="flex items-center justify-between text-sm">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-ex-gray5">
                            <Icon name="money" size="xl" />
                            <span>{{ $t('wallet.withdraw.fee') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-dark-ex-black4">{{ $t('currency.euro') }}{{ fee }}</span>
                    </div>
                    <!-- The Amount You Receive -->
                    <div v-if="withdrawAmount" class="flex items-center justify-between text-sm">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-ex-gray5">
                            <Icon name="money" size="xl" />
                            <span>{{ $t('wallet.withdraw.theAmountYouReceive') }}</span>
                        </div>
                        <span :class="withdrawAmount <= yourBalance ? 'text-ex-black1 dark:text-dark-ex-black4' : 'text-ex-error'">{{ $t('currency.euro') }}{{ theAmountYouReceive }}</span>
                    </div>
                </div>

                <!-- Bank Account Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="text-ex-gray5 dark:text-ex-gray0">
                                <Icon name="bank" size="2xl" />
                            </div>
                            <div>
                                <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">{{ $t('wallet.withdraw.bankAccount') }}</h2>
                                <p class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ $t('wallet.withdraw.bankAccountDescription') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div
                            v-for="account in bankAccounts"
                            :key="account.id"
                            class="flex items-center justify-between p-4 rounded-xl border border-ex-gray2 dark:border-ex-black2 cursor-pointer"
                            :class="{
                                'border-ex-success dark:border-dark-ex-success': selectedBankAccount === account.id,
                                'bg-white dark:bg-dark-ex-white hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1': selectedBankAccount !== account.id
                            }"
                            @click="selectedBankAccount = account.id"
                        >
                            <div class="flex items-center space-x-4">
                                <div :class="{'text-ex-gray5 dark:text-ex-gray0': selectedBankAccount !== account.id, 'text-ex-success dark:text-dark-ex-success': selectedBankAccount === account.id}">
                                    <img :src="account.image" :alt="account.bank" class="w-10 h-10" />
                                </div>
                                <div>
                                    <span class="text-ex-black1 dark:text-ex-gray5">{{ account.name }}</span>
                                    <div class="text-ex-black1 dark:text-dark-ex-black4 text-sm">
                                        <span>{{ account.bank }}</span>
                                        <span class="text-ex-gray5 dark:text-dark-ex-gray2 mx-1">|</span>
                                        <span>{{ account.iban }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div 
                                    class="w-6 h-6 rounded-full border-2 flex items-center justify-center"
                                    :class="{
                                        'border-ex-success dark:border-dark-ex-success': selectedBankAccount === account.id,
                                        'border-ex-gray2 dark:border-ex-black2': selectedBankAccount !== account.id
                                    }"
                                >
                                    <div
                                        v-if="selectedBankAccount === account.id"
                                        class="w-3 h-3 rounded-full bg-ex-success dark:bg-dark-ex-success"
                                    ></div>
                                </div>
                                <Icon name="more-square" size="xl" />
                            </div>
                        </div>
                        <button class="flex items-center justify-center space-x-2 p-4 rounded-xl text-ex-success dark:text-ex-success">
                            <Icon name="Plus-3" size="xl" />
                            <span>{{ $t('wallet.withdraw.addBank') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Fixed Bottom Button -->
            <div v-if="withdrawAmount && selectedBankAccount" class="fixed bottom-0 left-0 right-0 p-4 bg-white dark:bg-dark-ex-white">
                <button
                    @click="handleContinue"
                    class="w-full py-4 rounded-xl font-medium text-lg transition-all duration-200"
                    :class="{
                        'bg-ex-success dark:bg-dark-ex-success text-white': withdrawAmount && selectedBankAccount,
                        'bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0': !withdrawAmount || !selectedBankAccount
                    }"
                    :disabled="!withdrawAmount || !selectedBankAccount"
                >
                    {{ $t('wallet.withdraw.confirmToReceive') }} {{ $t('currency.euro') }}{{ theAmountYouReceive }}
                </button>
            </div>
        </ProfileLayout>

        <!-- Verification Modal -->
        <BaseModal
            :show="showVerificationModal"
            @close="showVerificationModal = false"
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
                    @click="handleVerification"
                    class="w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-bold mt-6"
                >
                    {{ $t('wallet.withdraw.continueForVerification') }}
                </button>
            </div>
        </BaseModal>

        <!-- Pin Modal -->
        <PinCodeInput
            :show="showPinModal"
            :title="$t('wallet.withdraw.enterPin')"
            @update:show="showPinModal = false"
            @submit="handlePinSubmit"
        />

        <!-- Success Modal -->
        <BaseModal
            :show="showSuccessModal"
            @close="showSuccessModal = false"
            :title="$t('wallet.withdraw.successTitle')"
        >
            <div class="p-6">
                <div class="flex justify-center mb-6">
                    <img src="/images/icons/success.svg" alt="Success" class="w-32 h-32" />
                </div>
                <p class="text-center text-ex-gray5 mb-6">{{ $t('wallet.withdraw.successDescription') }}</p>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray5">{{ $t('wallet.withdraw.requestedAmount') }}</span>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ withdrawAmount }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray5">{{ $t('wallet.withdraw.fee') }}</span>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ fee }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray5">{{ $t('wallet.withdraw.theAmountYouReceive') }}</span>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ theAmountYouReceive }}</span>
                    </div>
                </div>

                <div class="flex justify-between gap-4">
                    <div class="flex-1 p-4 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                        <div class="flex items-center gap-2 mb-2">
                            <Icon name="Wallet-3" class="text-ex-gray5" />
                            <span class="text-ex-gray5">{{ $t('wallet.withdraw.wallet') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ withdrawAmount }}</span>
                    </div>
                    <div class="flex-1 p-4 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                        <div class="flex items-center gap-2 mb-2">
                            <Icon name="bank" class="text-ex-gray5" />
                            <span class="text-ex-gray5">{{ $t('wallet.withdraw.bank') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ theAmountYouReceive }}</span>
                    </div>
                </div>

                <Link
                    :href="route('wallet.index')"
                    class="mt-6 w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-medium text-center"
                >
                    {{ $t('wallet.withdraw.done') }}
                </Link>
            </div>
        </BaseModal>
    </AppLayout>
</template> 