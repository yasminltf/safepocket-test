<script setup>
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    withdrawData: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 relative overflow-hidden h-screen">
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="height: 60%; width: 60%;"></div>
                <div class="gradient-circle red" style="left: 40%; height: 20%; width: 20%;"></div>
            </div>

            <!-- Content -->
            <div class="relative z-10 mt-10">
                <!-- Header -->
                <div class="lg:hidden sm:flex md:flex justify-between items-center p-4 px-8">
                    <Link href="/wallet" class="text-ex-black1 dark:text-white">
                    <Icon name="Arrow---Left-3" size="2xl" />
                    </Link>
                </div>

                <!-- Money Icon -->
                <div class="flex justify-center mb-8">
                    <img src="/images/cash.svg" alt="Money" class="w-32 h-32">
                </div>

                <div class="flex flex-col items-center justify-center mx-6 bg-ex-white/70 dark:bg-dark-ex-white/70 border border-ex-white dark:border-dark-ex-white rounded-2xl p-6 shadow-lg">
                    <!-- Success Message -->
                    <h2 class="text-ex-success dark:text-ex-success text-2xl font-bold text-center mb-4">{{
                        $t('wallet.withdraw.successTitle') }}</h2>
                    <p class="text-ex-black1 dark:text-dark-ex-black1 text-center mb-4">{{
                        $t('wallet.withdraw.successDescription') }}</p>
                    
                    <!-- Email Notification Message -->
                    <div class="bg-ex-info/10 dark:bg-dark-ex-info/10 border border-ex-info/20 dark:border-dark-ex-info/20 rounded-xl p-4 mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="text-ex-info dark:text-dark-ex-info">
                                <Icon name="sms" size="xl" />
                            </div>
                            <div>
                                <p class="text-ex-info dark:text-dark-ex-info font-medium text-sm">
                                    {{ $t('toast.withdrawalRequestEmailSent') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction Details -->
                    <div class="mt-8 space-y-4 w-full">
                        <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="text-ex-success dark:text-ex-success">
                                    <Icon name="Wallet-3" size="2xl" />
                                </div>
                                <span class="text-ex-black1 dark:text-dark-ex-black4">{{ $t('navigation.wallet') }}</span>
                            </div>
                            <span class="text-ex-black1 dark:text-dark-ex-black4 font-bold">{{ $t('currency.euro') }}{{ withdrawData.amount }}</span>
                        </div>

                        <div class="flex items-center justify-center">
                            <div class="w-12 h-12 my-[-2rem] rounded-full bg-ex-success dark:bg-dark-ex-success text-ex-black1 dark:text-dark-ex-black4 flex items-center justify-center">
                                <Icon name="arrow-down-2" size="2xl" />
                            </div>
                        </div>

                        <div class="border border-ex-gray2 dark:border-dark-ex-gray2 rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="text-ex-success dark:text-ex-success">
                                    <Icon name="bank" size="2xl" />
                                </div>
                                <span class="text-ex-black1 dark:text-dark-ex-black4">{{ $t('bank.title') }}</span>
                            </div>
                            <span class="text-ex-black1 dark:text-dark-ex-black4 font-bold">{{ $t('currency.euro') }}{{ withdrawData.amountToReceive }}</span>
                        </div>
                    </div>
                </div>

                <!-- Done Button -->
                <div class="fixed bottom-0 left-0 right-0 p-6 bg-ex-white dark:bg-dark-ex-white rounded-t-2xl">
                    <Link :href="route('wallet.index')"
                        class="w-full py-4 font-bold text-ex-black1 dark:text-dark-ex-black4 border border-ex-gray2 dark:border-dark-ex-gray2 hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2 rounded-xl font-semibold text-lg flex items-center justify-center">
                    {{ $t('common.done') }}
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.animate-spin-slow {
    animation: spin 15s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>