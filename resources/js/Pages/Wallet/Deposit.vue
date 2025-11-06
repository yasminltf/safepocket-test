<script setup>
import { ref, computed, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import textInput from '@/Components/TextInput.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { useI18n } from 'vue-i18n';
import { useToast } from '@/composables/useToast';

const { t } = useI18n();
const { showSuccess, showError } = useToast();
const depositAmount = ref('');
const selectedPaymentMethod = ref(null);
const isLoading = ref(false);
const financialSettings = ref(null);

const paymentMethods = ref([
    { id: 'onlineBanking', name: 'wallet.deposit.onlineBanking', subtitle: 'wallet.deposit.onlineBankingSubtitle', icon: 'bank', feeBefore: 3, feeAfter: 0, disabled: false, comingSoon: false },
    { id: 'card', name: 'wallet.deposit.card', subtitle: 'wallet.deposit.cardSubtitle', icon: 'card', feeBefore: 3, feeAfter: 0, disabled: false, comingSoon: true },
    { id: 'invoice', name: 'wallet.deposit.invoice', subtitle: 'wallet.deposit.invoiceSubtitle', icon: 'document-text', feeBefore: 0, feeAfter: 0, disabled: false, comingSoon: false }
]);

// Fetch financial settings on component mount
onMounted(async () => {
    try {
        const response = await fetch('/api/financial-settings', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            const settings = await response.json();
            financialSettings.value = settings;

            // Update payment methods with database fees
            paymentMethods.value = paymentMethods.value.map(method => ({
                ...method,
                feeBefore: settings[`${method.id}_fee_before`] || method.feeBefore,
                feeAfter: settings[`${method.id}_fee_after`] || method.feeAfter
            }));
        }
    } catch (error) {
        console.error('Failed to fetch financial settings:', error);
        // Keep default fees if API call fails
    }
});

const buttonText = computed(() => {
    if (!depositAmount.value) return t('wallet.deposit.next');

    const selectedMethod = paymentMethods.value.find(m => m.id === selectedPaymentMethod.value);
    if (selectedMethod?.comingSoon) {
        return t('wallet.deposit.comingSoon') || 'Coming Soon';
    }

    const amount = Number(depositAmount.value);
    const fee = Number(selectedMethod?.feeAfter || 0);
    return `${t('wallet.deposit.totalPay')} ${t('currency.euro')}${(amount + fee).toLocaleString()}`;
});

const handleNext = async () => {
    if (!depositAmount.value || !selectedPaymentMethod.value) {
        return;
    }

    // Check if selected method is coming soon
    const selectedMethod = paymentMethods.value.find(m => m.id === selectedPaymentMethod.value);
    if (selectedMethod?.comingSoon) {
        showError(t('wallet.deposit.comingSoonMessage') || 'This payment method will be available soon!');
        return;
    }

    isLoading.value = true;

    try {
        let endpoint = '';
        let body = {
            amount: depositAmount.value,
            payment_method: selectedPaymentMethod.value
        };

        // Choose endpoint based on payment method
        if (selectedPaymentMethod.value === 'onlineBanking') {
            endpoint = route('wallet.deposit.everypay');
        } else {
            endpoint = route('wallet.deposit.invoice');
        }

        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(body)
        });

        const data = await response.json();

        if (data.success) {
            if (selectedPaymentMethod.value === 'onlineBanking') {
                // Redirect to EveryPay payment page immediately without toast
                window.location.href = data.redirect_url;
            } else {
                // Handle invoice creation
                let successMessage = data.invoice_number
                    ? `${t('wallet.deposit.invoiceSuccess')} (${data.invoice_number})`
                    : t('wallet.deposit.invoiceSuccess');

                // Add email status to message if available
                if (data.email_sent === false) {
                    successMessage += ' (Email delivery may be delayed)';
                }

                showSuccess(successMessage);
                // Redirect to wallet page after a short delay to show the toast
                setTimeout(() => {
                    window.location.href = route('wallet.index');
                }, 2000);
            }
        } else {
            showError(t('wallet.deposit.paymentFailed') || 'Payment failed' + ': ' + data.message);
        }
    } catch (error) {
        console.error('Payment error:', error);
        showError(t('wallet.deposit.paymentError') || 'An error occurred while processing payment');
    } finally {
        isLoading.value = false;
    }
};

// Tour steps for Wallet Deposit page
const walletDepositTourSteps = [
    {
        key: 'depositAmount',
        selector: '.deposit-amount',
        position: 'bottom'
    },
    {
        key: 'paymentMethod',
        selector: '.payment-method',
        position: 'bottom'
    },
    {
        key: 'paymentOptions',
        selector: '.payment-options',
        position: 'top'
    },
    {
        key: 'depositButton',
        selector: '.deposit-button',
        position: 'top'
    }
];
</script>

<template>
    <AppLayout :hideBottomNav="true">
        <ProfileLayout :title="$t('wallet.deposit.title')" backRoute="wallet.index">
            <!-- Main Content Area -->
            <div class="flex flex-col h-screen max-h-screen">
                <!-- Scrollable Content -->
                <div class="flex-1 overflow-y-auto p-2 space-y-2 pb-20">
                    <!-- Deposit Amount Section -->
                    <div class="deposit-amount bg-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="text-ex-gray5 dark:text-ex-gray0">
                                <Icon :name="depositAmount ? 'money' : 'Edit-Square-3'" size="xl" />
                            </div>
                            <div>
                                <h2 class="text-ex-black1 dark:text-ex-white text-base font-medium">{{ $t('wallet.deposit.amount') }}</h2>
                                <p class="text-ex-gray5 dark:text-ex-gray5 text-base">{{ $t('wallet.deposit.amountDescription') }}</p>
                            </div>
                        </div>
                        <textInput
                            v-model="depositAmount"
                            type="number"
                            step="0.01"
                            icon="euro"
                            :label="$t('wallet.deposit.amount')"
                            :placeholder="$t('wallet.deposit.amount')"
                            class="text-base"
                        />
                    </div>

                    <!-- Payment Method Section -->
                    <div class="payment-method bg-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-3">
                        <h2 class="text-ex-black1 dark:text-ex-white text-base font-medium">{{ $t('wallet.deposit.paymentMethod') }}</h2>
                        <div class="payment-options space-y-3">
                            <div
                                v-for="method in paymentMethods"
                                :key="method.id"
                                class="flex items-center justify-between p-3 rounded-xl border border-ex-gray2 dark:border-ex-black2 transition-all duration-200"
                            :class="{
                                'border-ex-success dark:border-dark-ex-success': selectedPaymentMethod === method.id && !method.disabled,
                                'bg-white dark:bg-dark-ex-white hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 cursor-pointer': !method.disabled,
                                'bg-ex-gray1 dark:bg-dark-ex-gray2 opacity-50 cursor-not-allowed': method.disabled
                            }"
                            @click="!method.disabled && (selectedPaymentMethod = method.id)"
                        >
                            <div class="flex items-center space-x-3 flex-1">
                                <div :class="{
                                    'text-ex-gray5 dark:text-ex-gray0': selectedPaymentMethod !== method.id && !method.disabled,
                                    'text-ex-success dark:text-dark-ex-success': selectedPaymentMethod === method.id && !method.disabled && !method.comingSoon,
                                    'text-ex-warning dark:text-dark-ex-warning': selectedPaymentMethod === method.id && method.comingSoon,
                                    'text-ex-gray4 dark:text-dark-ex-gray4': method.disabled
                                }">
                                    <Icon :name="method.icon" size="xl" />
                                </div>
                                <div class="flex flex-col flex-1">
                                    <span :class="{
                                        'text-ex-black1 dark:text-ex-white': !method.disabled,
                                        'text-ex-gray4 dark:text-dark-ex-gray4': method.disabled
                                    }" class="text-base">{{ $t(method.name) }}</span>
                                    <span v-if="method.comingSoon" class="text-ex-warning dark:text-dark-ex-warning text-base">{{ $t('wallet.deposit.comingSoon') }}</span>
                                    <span v-else class="text-ex-warning dark:text-dark-ex-warning text-base">{{ $t(method.subtitle) }}</span>
                                    
                                    <!-- Fee display -->
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="text-ex-gray5 dark:text-dark-ex-gray5 text-xs">{{ $t('wallet.deposit.fee') }}</span>
                                        <span v-if="Number(method.feeBefore) !== 0" class="text-ex-gray5 dark:text-dark-ex-gray5 line-through text-xs">{{ $t('currency.euro') }}{{ method.feeBefore }}</span>
                                        <span class="text-xs" :class="{
                                            'text-ex-gray5 dark:text-dark-ex-black3': !method.disabled,
                                            'text-ex-gray4 dark:text-dark-ex-gray4': method.disabled
                                        }">{{ $t('currency.euro') }}{{ method.feeAfter }}</span>
                                    </div>
                                </div>
                            </div>
                                <div class="flex items-center">
                                    <div
                                        class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                        :class="{
                                            'border-ex-success dark:border-dark-ex-success': selectedPaymentMethod === method.id && !method.disabled,
                                            'border-ex-warning dark:border-dark-ex-warning': selectedPaymentMethod === method.id && method.comingSoon,
                                            'border-ex-gray2 dark:border-ex-black2': selectedPaymentMethod !== method.id || method.disabled,
                                            'border-ex-gray4 dark:border-dark-ex-gray4': method.disabled
                                        }"
                                    >
                                        <div
                                            v-if="selectedPaymentMethod === method.id && !method.disabled && !method.comingSoon"
                                            class="w-2.5 h-2.5 rounded-full bg-ex-success dark:bg-dark-ex-success"
                                        ></div>
                                        <div
                                            v-if="selectedPaymentMethod === method.id && method.comingSoon"
                                            class="w-2.5 h-2.5 rounded-full bg-ex-warning dark:bg-dark-ex-warning"
                                        ></div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
                </div>

                <!-- Fixed Bottom Button -->
                <div class="fixed bottom-0 left-0 right-0 lg:left-[100px] xl:left-[280px] lg:right-4 xl:right-4 p-2 bg-white dark:bg-dark-ex-white border-t border-ex-gray2 dark:border-ex-black2">
                    <button
                        @click="handleNext"
                        class="deposit-button w-full py-3 rounded-xl font-medium text-base transition-all duration-200 flex items-center justify-center"
                        :class="{
                            'bg-ex-success dark:bg-dark-ex-success text-white': depositAmount && selectedPaymentMethod && !isLoading && !paymentMethods.find(m => m.id === selectedPaymentMethod)?.comingSoon,
                            'bg-ex-warning dark:bg-dark-ex-warning text-white': depositAmount && selectedPaymentMethod && !isLoading && paymentMethods.find(m => m.id === selectedPaymentMethod)?.comingSoon,
                            'bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0': !depositAmount || !selectedPaymentMethod || isLoading
                        }"
                        :disabled="!depositAmount || !selectedPaymentMethod || isLoading"
                    >
                        <div v-if="isLoading" class="animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full mr-2"></div>
                        {{ isLoading ? t('common.loading') : buttonText }}
                    </button>
                </div>
            </div>

            <!-- Wallet Deposit Tour -->
            <OnboardingTour
                tour-name="walletDeposit"
                :steps="walletDepositTourSteps"
                :auto-start="true"
                @tour-completed="() => console.log('Wallet deposit tour completed')"
                @tour-skipped="() => console.log('Wallet deposit tour skipped')"
                @tour-closed="() => console.log('Wallet deposit tour closed')"
            />

        </ProfileLayout>
    </AppLayout>
</template>

<style>
.profile-layout-header
{
    margin-top: 10px;
    padding-bottom: 30px;
}
</style>
