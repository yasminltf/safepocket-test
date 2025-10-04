<script setup>
import { ref, computed, onMounted } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import PaymentPinModal from './PaymentPinModal.vue';
import PaymentConfirmModal from './PaymentConfirmModal.vue';
import PaymentSuccessModal from './PaymentSuccessModal.vue';
import PinRequiredModal from './PinRequiredModal.vue';
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    transaction: {
        type: Object,
        required: true
    },
    userWalletBalance: {
        type: Number,
        default: 0
    },
    pinEnabled: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close', 'payment-success']);

const { t } = useI18n();
const activeTab = ref('wallet');
const isProcessing = ref(false);
const showPinModal = ref(false);
const showConfirmModal = ref(false);
const showSuccessModal = ref(false);
const showPinRequiredModal = ref(false);
const selectedBankMethod = ref('invoice'); // Default to invoice
const successData = ref({});
const financialSettings = ref(null);
const feesLoaded = ref(false);

// Payment method fees
const paymentMethodFees = ref({
    onlineBankingBefore: 3.00,
    onlineBankingAfter: 0.00,
    cardBefore: 3.00,
    cardAfter: 0.00,
    invoiceBefore: 0.00,
    invoiceAfter: 0.00
});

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
            
            // Update payment method fees with database values
            paymentMethodFees.value = {
                onlineBankingBefore: settings.onlineBanking_fee_before || 3.00,
                onlineBankingAfter: settings.onlineBanking_fee_after || 0.00,
                cardBefore: settings.card_fee_before || 3.00,
                cardAfter: settings.card_fee_after || 0.00,
                invoiceBefore: settings.invoice_fee_before || 0.00,
                invoiceAfter: settings.invoice_fee_after || 0.00
            };
        }
        
        // Mark fees as loaded regardless of success/failure
        feesLoaded.value = true;
    } catch (error) {
        console.error('Failed to fetch financial settings:', error);
        // Keep default fees if API call fails
        feesLoaded.value = true;
    }
});

const totalAmount = computed(() => {
    return props.transaction.paymentBreakdown?.total || parseFloat(props.transaction.price || 0);
});

const formattedWalletBalance = computed(() => {
    return `€${props.userWalletBalance.toFixed(2)}`;
});

const formattedTotalAmount = computed(() => {
    return `€${totalAmount.value.toFixed(2)}`;
});

const canPayByWallet = computed(() => {
    return props.userWalletBalance >= totalAmount.value;
});

// Computed properties for fees
const onlineBankingFeeBefore = computed(() => {
    return Number(paymentMethodFees.value.onlineBankingBefore) || 0;
});

const onlineBankingFeeAfter = computed(() => {
    return Number(paymentMethodFees.value.onlineBankingAfter) || 0;
});

const cardFeeBefore = computed(() => {
    return Number(paymentMethodFees.value.cardBefore) || 0;
});

const cardFeeAfter = computed(() => {
    return Number(paymentMethodFees.value.cardAfter) || 0;
});

const invoiceFeeBefore = computed(() => {
    return Number(paymentMethodFees.value.invoiceBefore) || 0;
});

const invoiceFeeAfter = computed(() => {
    return Number(paymentMethodFees.value.invoiceAfter) || 0;
});

// Computed properties for total amounts with fees
const totalWithOnlineBankingFee = computed(() => {
    return totalAmount.value + onlineBankingFeeAfter.value;
});

const totalWithCardFee = computed(() => {
    return totalAmount.value + cardFeeAfter.value;
});

const totalWithInvoiceFee = computed(() => {
    return totalAmount.value + invoiceFeeAfter.value;
});

// Formatted total amounts with fees
const formattedTotalWithOnlineBankingFee = computed(() => {
    return `€${totalWithOnlineBankingFee.value.toFixed(2)}`;
});

const formattedTotalWithCardFee = computed(() => {
    return `€${totalWithCardFee.value.toFixed(2)}`;
});

const formattedTotalWithInvoiceFee = computed(() => {
    return `€${totalWithInvoiceFee.value.toFixed(2)}`;
});

const handlePayByWallet = async () => {
    if (!canPayByWallet.value) {
        // Show insufficient balance message
        return;
    }

    // Check if user has PIN enabled
    if (!props.pinEnabled) {
        showPinRequiredModal.value = true;
        return;
    }

    // Show PIN verification modal
    showPinModal.value = true;
};

const handlePayByBank = async () => {
    // Show coming soon message for card payment
    if (selectedBankMethod.value === 'card') {
        alert(t('wallet.deposit.comingSoon') || 'This payment method will be available soon!');
        return;
    }

    isProcessing.value = true;
    let link;
    let body;

    if (selectedBankMethod.value === 'invoice')
    {
        link = route('transaction.pay.invoice', props.transaction.reference_code);
        body = {
            payment_method: selectedBankMethod.value
        };
    }

    else if (selectedBankMethod.value === 'onlineBanking')
    {
        link = route('transaction.pay', props.transaction.reference_code);
        body = {
            method: 'bank',
            amount: totalAmount.value
        };
    }

    try {
        const response = await fetch(link, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(body)
        });

        const data = await response.json();

        if (data.success)
        {
            if (selectedBankMethod.value === 'invoice')
            {
                // If there's a redirect URL, navigate to it
                if (data.redirect_url) {
                    router.visit(data.redirect_url);
                } else {
                    // Show success modal with invoice details (fallback)
                    successData.value = {
                        title: data.email_sent ? 'Invoice Created Successfully!' : 'Invoice Created Successfully!',
                        message: data.message,
                        invoiceNumber: data.invoice_number,
                        email: data.email,
                        emailSent: data.email_sent
                    };
                    showSuccessModal.value = true;
                }
            }

            else if (selectedBankMethod.value === 'onlineBanking')
            {
                // If there's a redirect URL, navigate to it
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    alert(data.message || 'Failed to redirect to bank gateway. Please try again.');
                }
            }
        }

        else {
            alert(data.message || 'Failed to create invoice. Please try again.');
        }
    } catch (error) {
        console.error('Invoice creation error:', error);
        alert('An error occurred while creating the invoice.');
    } finally {
        isProcessing.value = false;
    }
};

const handlePinVerified = () => {
    // Close PIN modal first
    showPinModal.value = false;

    // Show confirmation modal
    showConfirmModal.value = true;
};

const handlePinError = (error) => {
    console.error('PIN verification failed:', error);
    // PIN modal will show the error, no need to do anything else
};

const handlePaymentSuccess = (paymentData) => {
    showConfirmModal.value = false;

    // For wallet payments, redirect to success page like invoice payments
    if (paymentData.method === 'wallet') {
        // Use Inertia router to redirect to payment success page with receipt information
        const params = new URLSearchParams({
            transactionId: props.transaction.id,
            amount: paymentData.amount,
            method: paymentData.method,
            receiptNumber: paymentData.receiptNumber || '',
            email: paymentData.email || props.transaction.buyer?.email || ''
        });

        // Use Inertia router for proper navigation
        router.visit(route('transaction.payment.success.show') + '?' + params.toString());
    } else {
        emit('payment-success', paymentData);
        closeModal();
    }
};

const handleSuccessModalClose = () => {
    showSuccessModal.value = false;
    closeModal();
};

const handlePaymentError = (errorMessage) => {
    showConfirmModal.value = false;
    console.error('Payment failed:', errorMessage);
    alert(errorMessage);
};

const closeModal = () => {
    emit('close');
    activeTab.value = 'wallet';
    isProcessing.value = false;
    showPinModal.value = false;
    showConfirmModal.value = false;
    showSuccessModal.value = false;
    showPinRequiredModal.value = false;
    selectedBankMethod.value = 'invoice';
    successData.value = {};
};

const goToDeposit = () => {
    window.location.href = route('wallet.deposit');
};
</script>

<template>
    <BaseModal :show="show" @close="closeModal" :title="$t('payment.paymentMethod')">
        <div class="space-y-6">
            <!-- Payment Method Tabs -->
            <div class="flex bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                <button
                    @click="activeTab = 'wallet'"
                    :class="[
                        'flex-1 py-3 px-4 rounded-lg font-semibold transition-all duration-200',
                        activeTab === 'wallet'
                            ? 'bg-ex-black dark:bg-dark-ex-white text-ex-gray5 dark:text-dark-ex-black shadow-lg'
                            : 'text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-black1 dark:hover:text-dark-ex-black1'
                    ]"
                >
                    {{ $t('payment.byWallet') }}
                </button>
                <button
                    @click="activeTab = 'bank'"
                    :class="[
                        'flex-1 py-3 px-4 rounded-lg font-semibold transition-all duration-200',
                        activeTab === 'bank'
                            ? 'bg-ex-black dark:bg-dark-ex-white text-ex-gray5 dark:text-dark-ex-black shadow-lg'
                            : 'text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-black1 dark:hover:text-dark-ex-black1'
                    ]"
                >
                    {{ $t('payment.byBank') }}
                </button>
            </div>

            <!-- Wallet Tab Content -->
            <div v-if="activeTab === 'wallet'" class="space-y-6">
                <!-- Wallet Balance -->
                <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="mt-1">
                                <Icon name="Wallet-3" size="2xl" class="text-white" />
                            </div>
                            <div>
                                <h3 class="text-ex-black1 dark:text-dark-ex-black1 font-semibold text-lg">
                                    {{ $t('payment.myWalletBalance') }}
                                </h3>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-ex-black1 dark:text-dark-ex-black1">
                            {{ formattedWalletBalance }}
                        </div>
                    </div>

                    <!-- Deposit Button -->
                    <button
                        @click="goToDeposit"
                        class="w-full bg-transparent border-2 border-ex-success text-ex-success font-semibold py-3 px-4 rounded-xl hover:bg-ex-success hover:text-white transition-all duration-200"
                    >
                        <div class="flex items-center justify-center gap-2">
                            <Icon name="Plus-3" size="lg" />
                            {{ $t('payment.depositToWallet') }}
                        </div>
                    </button>
                </div>

                <!-- Payment Info -->
                <div class="rounded-xl p-4">
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm text-center">
                        {{ $t('payment.walletPaymentNote', { amount: formattedTotalAmount }) }}
                    </p>
                </div>

                <!-- Insufficient Balance Warning -->
                <div v-if="!canPayByWallet" class="bg-ex-error/10 border border-ex-error rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        <Icon name="warning-2" size="xl" class="text-ex-error" />
                        <div>
                            <p class="text-ex-error font-semibold">{{ $t('payment.insufficientBalance') }}</p>
                            <p class="text-ex-error text-sm">{{ $t('payment.pleaseDepositMore') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pay Button -->
                <button
                    @click="handlePayByWallet"
                    :disabled="!canPayByWallet || isProcessing"
                    :class="[
                        'w-full py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200',
                        canPayByWallet && !isProcessing
                            ? 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90'
                            : 'bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray4 cursor-not-allowed'
                    ]"
                >
                    <div v-if="isProcessing" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('payment.processing') }}
                    </div>
                    <div v-else>
                        {{ $t('payment.pay') }}
                    </div>
                </button>
            </div>

            <!-- Bank Tab Content -->
            <div v-if="activeTab === 'bank'" class="space-y-6">
                <!-- Loading State -->
                <div v-if="!feesLoaded" class="flex items-center justify-center py-8">
                    <div class="animate-spin w-6 h-6 border-2 border-ex-success border-t-transparent rounded-full"></div>
                    <span class="ml-2 text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('common.loading') }}</span>
                </div>
                
                <!-- Payment Methods -->
                <div v-else class="space-y-6">
                <!-- Online Banking -->
                <div
                    class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6 cursor-pointer transition-all duration-200"
                    :class="{
                    'border-ex-success dark:border-dark-ex-success': selectedBankMethod === 'onlineBanking',
                    'hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1': selectedBankMethod !== 'onlineBanking'
                }"
                    @click="selectedBankMethod = 'onlineBanking'"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="">
                                <Icon name="receipt-2" size="2xl"
                                      :class="selectedBankMethod === 'onlineBanking' ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-black1'" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ $t('payment.onlineBanking') }}
                                </span>
                                <span class="text-ex-warning dark:text-dark-ex-warning text-sm">{{ $t('payment.onlineBankingSubtitle') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div v-if="onlineBankingFeeBefore !== 0 || onlineBankingFeeAfter !== 0" class="flex items-center gap-2 mr-2">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.fee') }}</span>
                                <span v-if="onlineBankingFeeBefore !== 0" class="text-ex-gray5 dark:text-dark-ex-gray5 line-through font-semibold">€{{ onlineBankingFeeBefore.toFixed(2) }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">€{{ onlineBankingFeeAfter.toFixed(2) }}</span>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full border-2 flex items-center justify-center"
                                :class="{
                                    'border-ex-success dark:border-dark-ex-success': selectedBankMethod === 'onlineBanking',
                                    'border-ex-gray3 dark:border-dark-ex-gray3': selectedBankMethod !== 'onlineBanking'
                                }"
                            >
                                <div
                                    v-if="selectedBankMethod === 'onlineBanking'"
                                    class="w-3 h-3 rounded-full bg-ex-success dark:bg-dark-ex-success"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visa/Mastercard -->
                <div
                    class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6 cursor-pointer transition-all duration-200"
                    :class="{
                        'border-ex-warning dark:border-dark-ex-warning': selectedBankMethod === 'card',
                        'hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1': selectedBankMethod !== 'card'
                    }"
                    @click="selectedBankMethod = 'card'"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="mt-2">
                                <Icon name="master-card" size="2xl"
                                      :class="selectedBankMethod === 'card' ? 'text-ex-warning dark:text-dark-ex-warning' : 'text-ex-black1 dark:text-dark-ex-black1'" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ $t('payment.visaMastercard') }}
                                </span>
                                <span class="text-ex-warning dark:text-dark-ex-warning text-sm">{{ $t('wallet.deposit.comingSoon') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div v-if="cardFeeBefore !== 0 || cardFeeAfter !== 0" class="flex items-center gap-2 mr-2">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.fee') }}</span>
                                <span v-if="cardFeeBefore !== 0" class="text-ex-gray5 dark:text-dark-ex-gray5 line-through font-semibold">€{{ cardFeeBefore.toFixed(2) }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">€{{ cardFeeAfter.toFixed(2) }}</span>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full border-2 flex items-center justify-center"
                                :class="{
                                    'border-ex-warning dark:border-dark-ex-warning': selectedBankMethod === 'card',
                                    'border-ex-gray3 dark:border-dark-ex-gray3': selectedBankMethod !== 'card'
                                }"
                            >
                                <div
                                    v-if="selectedBankMethod === 'card'"
                                    class="w-3 h-3 rounded-full bg-ex-warning dark:bg-dark-ex-warning"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment by Invoice -->
                <div
                    class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-3xl p-6 cursor-pointer transition-all duration-200"
                    :class="{
                        'border-ex-success dark:border-dark-ex-success': selectedBankMethod === 'invoice',
                        'hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1': selectedBankMethod !== 'invoice'
                    }"
                    @click="selectedBankMethod = 'invoice'"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="">
                                <Icon name="receipt-2" size="2xl"
                                    :class="selectedBankMethod === 'invoice' ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-black1'" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                    {{ $t('payment.paymentByInvoice') }}
                                </span>
                                <span class="text-ex-warning dark:text-dark-ex-warning text-sm">{{ $t('payment.paymentByInvoiceSubtitle') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div v-if="invoiceFeeBefore !== 0 || invoiceFeeAfter !== 0" class="flex items-center gap-2 mr-2">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">{{ $t('payment.fee') }}</span>
                                <span v-if="invoiceFeeBefore !== 0" class="text-ex-gray5 dark:text-dark-ex-gray5 line-through font-semibold">€{{ invoiceFeeBefore.toFixed(2) }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">€{{ invoiceFeeAfter.toFixed(2) }}</span>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full border-2 flex items-center justify-center"
                                :class="{
                                    'border-ex-success dark:border-dark-ex-success': selectedBankMethod === 'invoice',
                                    'border-ex-gray3 dark:border-dark-ex-gray3': selectedBankMethod !== 'invoice'
                                }"
                            >
                                <div
                                    v-if="selectedBankMethod === 'invoice'"
                                    class="w-3 h-3 rounded-full bg-ex-success dark:bg-dark-ex-success"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <button
                    @click="handlePayByBank()"
                    :disabled="isProcessing || !feesLoaded"
                    :class="[
                        'w-full py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200',
                        selectedBankMethod === 'card' && !isProcessing && feesLoaded
                            ? 'bg-ex-warning dark:bg-dark-ex-warning text-white hover:bg-ex-warning/90'
                            : selectedBankMethod !== 'card' && !isProcessing && feesLoaded
                            ? 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90'
                            : 'bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray4 dark:text-dark-ex-gray4 cursor-not-allowed'
                    ]"
                >
                    <div v-if="isProcessing" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('payment.processing') }}
                    </div>
                    <div v-else-if="!feesLoaded" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-ex-gray4 border-t-transparent rounded-full animate-spin"></div>
                        {{ $t('common.loading') }}
                    </div>
                    <div v-else>
                        {{ selectedBankMethod === 'card' ? $t('wallet.deposit.comingSoon') : selectedBankMethod === 'onlineBanking' ? `${$t('payment.totalAmount')} ${formattedTotalWithOnlineBankingFee}` : selectedBankMethod === 'invoice' ? `${$t('payment.totalAmount')} ${formattedTotalWithInvoiceFee}` : `${$t('payment.totalAmount')} ${formattedTotalAmount}` }}
                    </div>
                </button>
                </div>
            </div>
        </div>

        <!-- PIN Verification Modal -->
        <PaymentPinModal
            :show="showPinModal"
            :amount="totalAmount"
            @update:show="showPinModal = $event"
            @pin-verified="handlePinVerified"
            @pin-error="handlePinError"
        />

        <!-- Payment Confirmation Modal -->
        <PaymentConfirmModal
            :show="showConfirmModal"
            :amount="totalAmount"
            :transaction="transaction"
            @update:show="showConfirmModal = $event"
            @payment-success="handlePaymentSuccess"
            @payment-error="handlePaymentError"
        />

        <!-- Payment Success Modal -->
        <PaymentSuccessModal
            :show="showSuccessModal"
            :title="successData.title"
            :message="successData.message"
            :email="successData.email"
            :invoice-number="successData.invoiceNumber"
            :email-sent="successData.emailSent"
            type="invoice"
            @close="handleSuccessModalClose"
        />

        <!-- PIN Required Modal -->
        <PinRequiredModal
            :show="showPinRequiredModal"
            @update:show="showPinRequiredModal = $event"
        />
    </BaseModal>
</template>
