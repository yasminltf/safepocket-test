<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link, router } from '@inertiajs/vue3';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import textInput from '@/Components/TextInput.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { useI18n } from 'vue-i18n';
import WithdrawVerificationModal from '@/Components/Modals/WithdrawVerificationModal.vue';
import { useToast } from '@/composables/useToast.js';

const props = defineProps({
    balance: {
        type: Number,
        default: 0
    }
});

const { t } = useI18n();
const { showToast } = useToast();
const withdrawAmount = ref('');
const selectedBankAccount = ref(null);
const showVerificationModal = ref(false);
const financialSettings = ref(null);
const feesLoaded = ref(false);

const yourBalance = ref(props.balance);
const bankAccounts = ref([]);
const loading = ref(true);

// Fetch bank accounts from API
const fetchBankAccounts = async () => {
    try {
        loading.value = true;
        const response = await fetch('/api/bank-accounts', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            bankAccounts.value = await response.json();
        } else {
            showToast('error', 'Failed to load bank accounts');
        }
    } catch (error) {
        console.error('Error fetching bank accounts:', error);
        showToast('error', 'Failed to load bank accounts');
    } finally {
        loading.value = false;
    }
};

// Fetch financial settings on component mount
const fetchFinancialSettings = async () => {
    try {
        const response = await fetch('/api/financial-settings', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            financialSettings.value = await response.json();
        } else {
            showToast('error', 'Failed to load fee settings');
        }
    } catch (error) {
        console.error('Error fetching financial settings:', error);
        showToast('error', 'Failed to load fee settings');
    } finally {
        feesLoaded.value = true;
    }
};

// Load bank accounts and financial settings on component mount
onMounted(() => {
    fetchBankAccounts();
    fetchFinancialSettings();
});

// Computed properties for fees
const withdrawFeeBefore = computed(() => {
    return financialSettings.value?.withdraw_fee_before || 3.00;
});

const withdrawFeeAfter = computed(() => {
    return financialSettings.value?.withdraw_fee_after || 0.00;
});

// Determine which fee to use (for now using after fee as the current fee)
const currentFee = computed(() => {
    return withdrawFeeAfter.value;
});

const theAmountYouReceive = computed(() => {
    if (!withdrawAmount.value) return 0;
    return Number(withdrawAmount.value) - currentFee.value;
});

const handleContinue = () => {
    if (!withdrawAmount.value || !selectedBankAccount.value) return;
    
    const withdrawAmountNum = parseFloat(withdrawAmount.value);
    
    // Validate that withdraw amount is valid
    if (isNaN(withdrawAmountNum) || withdrawAmountNum <= 0) {
        return;
    }
    
    // Calculate total amount (withdraw amount + fee)
    const fee = parseFloat(currentFee.value) || 0;
    const totalAmount = withdrawAmountNum + fee;
    
    // Validate that withdraw amount + fee does not exceed balance
    if (totalAmount > yourBalance.value) {
        showToast('error', t('wallet.withdraw.amountExceedsBalance'));
        return;
    }
    
    // Bypass verification for now
    handleVerification();
};

const handleVerification = () => {
    const selectedBank = bankAccounts.value.find(account => account.id === selectedBankAccount.value);
    
    if (!selectedBank) {
        showToast('error', 'Please select a bank account');
        return;
    }
    
    router.get(route('wallet.withdraw.preview'), {
        amount: withdrawAmount.value,
        bank_account_id: selectedBank.id,
        bankName: selectedBank.bank_name,
        iban: selectedBank.iban,
        fullName: selectedBank.account_name,
        fee: currentFee.value,
        amountToReceive: theAmountYouReceive.value
    });
};

// Navigate to add bank account
const handleAddBankAccount = () => {
    router.get(route('profile.bank'));
};

// Watch and validate withdraw amount to prevent negative values and invalid characters
watch(withdrawAmount, (newValue) => {
    if (newValue) {
        // Remove any minus signs
        let cleaned = newValue.replace(/-/g, '');
        // Keep only numbers and one decimal point
        cleaned = cleaned.replace(/[^0-9.]/g, '');
        // Ensure only one decimal point
        const parts = cleaned.split('.');
        if (parts.length > 2) {
            cleaned = parts[0] + '.' + parts.slice(1).join('');
        }
        if (cleaned !== newValue) {
            withdrawAmount.value = cleaned;
        }
    }
});

// Tour steps for Wallet Withdraw page
const walletWithdrawTourSteps = [
    {
        key: 'withdrawAmount',
        selector: '.withdraw-amount',
        position: 'bottom'
    },
    {
        key: 'amountBreakdown',
        selector: '.amount-breakdown',
        position: 'top'
    },
    {
        key: 'bankAccount',
        selector: '.bank-account',
        position: 'bottom'
    },
    {
        key: 'bankOptions',
        selector: '.bank-options',
        position: 'top'
    },
    {
        key: 'withdrawButton',
        selector: '.withdraw-button',
        position: 'top'
    }
];
</script>

<template>
    <AppLayout :hideBottomNav="true">
        <ProfileLayout :title="$t('wallet.withdraw.title')" :backRoute="'wallet.index'">
            <div class="p-2 space-y-6 pb-24">
                <!-- Withdraw Amount Section -->
                <div class="withdraw-amount bg-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-4">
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
                    <div class="amount-breakdown flex items-center justify-between text-sm">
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
                    <div v-if="withdrawAmount && feesLoaded" class="flex items-center justify-between text-sm">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-ex-gray5">
                            <Icon name="money" size="xl" />
                            <span>{{ $t('wallet.withdraw.fee') }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Before fee with strikethrough - only show if before fee is not 0 -->
                            <span v-if="Number(withdrawFeeBefore) !== 0" class="text-ex-gray5 dark:text-ex-gray5 line-through">{{ $t('currency.euro') }}{{ withdrawFeeBefore }}</span>
                            <!-- After fee (current) -->
                            <span class="text-ex-black1 dark:text-dark-ex-black4">{{ $t('currency.euro') }}{{ withdrawFeeAfter }}</span>
                        </div>
                    </div>
                    <!-- Loading state for fees -->
                    <div v-else-if="withdrawAmount && !feesLoaded" class="flex items-center justify-between text-sm">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-ex-gray5">
                            <Icon name="money" size="xl" />
                            <span>{{ $t('wallet.withdraw.fee') }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <Icon name="Loader-2" size="sm" class="animate-spin" />
                            <span class="text-ex-gray5 dark:text-ex-gray5">Loading...</span>
                        </div>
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
                <div class="bank-account bg-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="text-ex-gray5 dark:text-ex-gray0">
                                <Icon name="bank-2" size="2xl" />
                            </div>
                            <div>
                                <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">{{ $t('wallet.withdraw.bankAccount') }}</h2>
                                <p class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ $t('wallet.withdraw.bankAccountDescription') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bank-options space-y-1">
                        <div
                            v-if="loading"
                            class="flex items-center justify-center p-4 rounded-xl border border-ex-gray2 dark:border-ex-black2"
                        >
                            <Icon name="Loader-2" size="xl" class="animate-spin" />
                            <span class="ml-2">{{ $t('wallet.withdraw.loadingBankAccounts') }}</span>
                        </div>
                        <div
                            v-else-if="bankAccounts.length === 0"
                            class="flex items-center justify-center p-4 rounded-xl border border-ex-gray2 dark:border-ex-black2 text-ex-gray5 dark:text-ex-gray0"
                        >
                            <Icon name="Bank-3" size="xl" />
                            <span class="ml-2">{{ $t('wallet.withdraw.noBankAccounts') }}</span>
                        </div>
                        <div
                            v-else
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
                                    <div v-if="account.image" class="w-10 h-10">
                                        <img :src="account.image" :alt="account.bank_name" class="w-10 h-10" />
                                    </div>
                                    <div v-else class="w-10 h-10 rounded-full bg-[#97C93D] text-sm flex items-center justify-center uppercase text-white font-semibold">
                                        {{ account.bank_name ? account.bank_name.substring(0, 3) : 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <span class="text-ex-black1 dark:text-ex-gray5">{{ account.account_name }}</span>
                                    <div class="text-ex-black1 dark:text-dark-ex-black4 text-sm">
                                        <span v-if="account.bank_name">{{ account.bank_name }}</span>
                                        <span v-if="account.bank_name" class="text-ex-gray5 dark:text-dark-ex-gray2 mx-1">|</span>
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
                            </div>
                        </div>
                        <button class="flex items-center justify-center space-x-2 p-4 rounded-xl text-ex-success dark:text-ex-success" @click="handleAddBankAccount">
                            <Icon name="Plus-3" size="xl" />
                            <span>{{ $t('wallet.withdraw.addBank') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Fixed Bottom Button -->
            <div v-if="withdrawAmount && selectedBankAccount" class="fixed bottom-0 left-0 right-0 lg:left-[100px] xl:left-[280px] lg:right-4 xl:right-4 p-4 bg-white dark:bg-dark-ex-white">
                <button
                    @click="handleContinue"
                    class="withdraw-button w-full py-4 rounded-xl font-medium text-lg transition-all duration-200"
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

        <!-- Wallet Withdraw Tour -->
        <OnboardingTour
            tour-name="walletWithdraw"
            :steps="walletWithdrawTourSteps"
            :auto-start="true"
            @tour-completed="() => console.log('Wallet withdraw tour completed')"
            @tour-skipped="() => console.log('Wallet withdraw tour skipped')"
            @tour-closed="() => console.log('Wallet withdraw tour closed')"
        />

        <!-- Verification Modal - Disabled for now -->
        <!-- <WithdrawVerificationModal
            :show="showVerificationModal"
            @update:show="showVerificationModal = false"
            @verify="handleVerification"
        /> -->
    </AppLayout>
</template> 