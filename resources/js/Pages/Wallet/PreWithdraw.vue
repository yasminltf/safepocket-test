<script setup>
import { ref, computed } from 'vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import { router } from '@inertiajs/vue3';
import PinCodeInput from '@/Components/Modals/PinCodeInput.vue';
import PinRequiredModal from '@/Components/Modals/PinRequiredModal.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    withdrawData: {
        type: Object,
        required: true
    },
    pinEnabled: {
        type: Boolean,
        default: false
    }
});

const showPinModal = ref(false);
const showPinRequiredModal = ref(false);

const handleWithdraw = () => {
    if (!props.pinEnabled) {
        showPinRequiredModal.value = true;
        return;
    }
    showPinModal.value = true;
};

const handlePinSubmit = () => {
    router.visit(route('wallet.withdraw.success'), {
        method: 'post',
        data: props.withdrawData
    });
};
</script>

<template>
    <ProfileLayout :title="$t('wallet.withdraw.title')" :backRoute="'wallet.withdraw'">
        <div class="p-2 space-y-6 pb-24">
            <!-- Summary Card -->
            <div class="bg-ex-white dark:bg-dark-ex-white rounded-2xl p-4 space-y-6">
                <p class="text-xl text-ex-black1 text-center dark:text-ex-white mb-8">{{ $t('wallet.withdraw.preWithdrawTitle') }}</p>

                <!-- Summary Items -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-ex-gray5  dark:text-dark-ex-gray5">
                            <Icon name="money" size="2xl" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('wallet.withdraw.requestedAmount') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ withdrawData.amount }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="bank" size="2xl" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('wallet.withdraw.bankName') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ withdrawData.bankName || '-' }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="code" size="2xl" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('wallet.withdraw.iban') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ withdrawData.iban }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="Profile-3" size="2xl" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('wallet.withdraw.fullName') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ withdrawData.fullName }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="money" size="2xl" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('wallet.withdraw.fee') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ withdrawData.fee }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="money" size="2xl" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('wallet.withdraw.theAmountYouReceive') }}</span>
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">{{ $t('currency.euro') }}{{ withdrawData.amountToReceive }}</span>
                    </div>
                </div>
            </div>

            <!-- Withdraw Button -->
            <div class="fixed bottom-0 left-0 right-0 p-6">
                <button
                    @click="handleWithdraw"
                    class="w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-full font-bold text-lg"
                >
                    {{ $t('wallet.withdraw.withdrawButton') }} {{ $t('currency.euro') }}{{ withdrawData.amountToReceive }}
                </button>
            </div>
        </div>

        <!-- PIN Modal -->
        <PinCodeInput
            :show="showPinModal"
            :title="$t('wallet.withdraw.enterPin')"
            @update:show="showPinModal = false"
            @submit="handlePinSubmit"
        />

        <!-- PIN Required Modal -->
        <PinRequiredModal
            :show="showPinRequiredModal"
            @update:show="showPinRequiredModal = false"
        />
    </ProfileLayout>
</template> 