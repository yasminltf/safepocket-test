<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import textInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const depositAmount = ref('');
const selectedPaymentMethod = ref(null);

const paymentMethods = [
    { id: 'onlineBanking', name: 'Online Banking', icon: 'bank', fee: 1 },
    { id: 'card', name: 'Visa/Mastercard', icon: 'card', fee: 1 },
    { id: 'invoice', name: 'Payment By Invoice', icon: 'document-text', fee: 0 }
];

const buttonText = computed(() => {
    if (!depositAmount.value) return t('wallet.deposit.next');
    const amount = Number(depositAmount.value);
    const fee = selectedPaymentMethod.value ? 
        paymentMethods.find(m => m.id === selectedPaymentMethod.value)?.fee || 0 : 0;
    return `${t('wallet.deposit.totalPay')} ${t('currency.euro')}${(amount + fee).toLocaleString()}`;
});

const handleNext = async () => {
    if (!depositAmount.value || !selectedPaymentMethod.value) {
        return;
    }

    try {
        const response = await fetch(route('wallet.deposit.process'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                amount: depositAmount.value,
                payment_method: selectedPaymentMethod.value
            })
        });

        const data = await response.json();

        if (data.success) {
            alert(`Deposit successful! Your new balance is €${data.new_balance}`);
            // Redirect to wallet page
            window.location.href = route('wallet.index');
        } else {
            alert('Deposit failed: ' + data.message);
        }
    } catch (error) {
        console.error('Deposit error:', error);
        alert('An error occurred while processing your deposit.');
    }
};
</script>

<template>
    <AppLayout :hideBottomNav="true">
        <ProfileLayout :title="$t('wallet.deposit.title')">
            <div class="p-2 space-y-6 pb-24">
                <!-- Deposit Amount Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="text-ex-gray5 dark:text-ex-gray0">
                            <Icon :name="depositAmount ? 'money' : 'Edit-Square-3'" size="2xl" />
                        </div>
                        <div>
                            <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">{{ $t('wallet.deposit.amount') }}</h2>
                            <p class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ $t('wallet.deposit.amountDescription') }}</p>
                        </div>
                    </div>
                    <textInput
                        v-model="depositAmount"
                        type="text"
                        icon="euro"
                        :label="$t('wallet.deposit.amount')"
                        :placeholder="$t('wallet.deposit.amount')"
                        class="text-lg"
                    />
                </div>

                <!-- Payment Method Section -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-6 space-y-4">
                    <h2 class="text-ex-black1 dark:text-ex-white text-lg font-medium">{{ $t('wallet.deposit.paymentMethod') }}</h2>
                    <div class="space-y-4">
                        <div
                            v-for="method in paymentMethods"
                            :key="method.id"
                            class="flex items-center justify-between p-4 rounded-xl border border-ex-gray2 dark:border-ex-black2 cursor-pointer"
                            :class="{
                                'border-ex-success dark:border-dark-ex-success': selectedPaymentMethod === method.id,
                                'bg-white dark:bg-dark-ex-white hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1': selectedPaymentMethod !== method.id
                            }"
                            @click="selectedPaymentMethod = method.id"
                        >
                            <div class="flex items-center space-x-4">
                                <div :class="{'text-ex-gray5 dark:text-ex-gray0': selectedPaymentMethod !== method.id, 'text-ex-success dark:text-dark-ex-success': selectedPaymentMethod === method.id}">
                                    <Icon :name="method.icon" size="2xl" />
                                </div>
                                <span class="text-ex-black1 dark:text-ex-white">{{ method.name }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-ex-gray5 dark:text-dark-ex-gray5 mr-2">{{ $t('wallet.deposit.fee') }} {{ $t('currency.euro') }}{{ method.fee }}</span>
                                <div 
                                    class="w-6 h-6 rounded-full border-2 flex items-center justify-center"
                                    :class="{
                                        'border-ex-success dark:border-dark-ex-success': selectedPaymentMethod === method.id,
                                        'border-ex-gray2 dark:border-ex-black2': selectedPaymentMethod !== method.id
                                    }"
                                >
                                    <div
                                        v-if="selectedPaymentMethod === method.id"
                                        class="w-3 h-3 rounded-full bg-ex-success dark:bg-dark-ex-success"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fixed Bottom Button -->
            <div class="fixed bottom-0 left-0 right-0 p-4 bg-white dark:bg-dark-ex-white">
                <button
                    @click="handleNext"
                    class="w-full py-4 rounded-xl font-medium text-lg transition-all duration-200"
                    :class="{
                        'bg-ex-success dark:bg-dark-ex-success text-white': depositAmount && selectedPaymentMethod,
                        'bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray0': !depositAmount || !selectedPaymentMethod
                    }"
                    :disabled="!depositAmount || !selectedPaymentMethod"
                >
                    {{ buttonText }}
                </button>
            </div>
        </ProfileLayout>
    </AppLayout>
</template>