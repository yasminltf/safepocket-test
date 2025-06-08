<script setup>

import {Link} from "@inertiajs/vue3";
import Icon from "@/Components/Icon.vue";
import {watch} from "vue";

const props = defineProps({
    lang: Object,
    currentLang: Object
});

const emit = defineEmits(['changeLang']);

const RuTransactionSteps = [
    {
        id: 1,
        title: 'Покупатель и продавец согласовывают условия',
        description: 'Покупатель и продавец должны сначала подтвердить созданную транзакцию.',
        icon: '/images/landing/steps/handshake.svg'
    },
    {
        id: 2,
        title: 'Покупатель осуществляет платеж',
        description: 'Покупатель должен оплатить согласованную в транзакции сумму.',
        icon: '/images/landing/steps/payment.svg'
    },
    {
        id: 3,
        title: 'Продавец доставляет товар или услугу покупателю',
        description: 'Транзакцию может создать как покупатель, так и продавец.',
        icon: '/images/landing/steps/delivery.svg'
    },
    {
        id: 4,
        title: 'Покупатель подтверждает получение товара или услуги',
        description: 'Продавец должен отправить заказ после оплаты.',
        icon: '/images/landing/steps/approve.svg'
    },
    {
        id: 5,
        title: 'SafePocket переводит средства продавцу',
        description: 'Продавец должен отправить заказ после оплаты.',
        icon: '/images/landing/steps/release.svg'
    }
];
const EtTransactionSteps = [
    {
        id: 1,
        title: 'Ostja ja müüja lepivad tingimustes kokku',
        description: 'Ostja ja müüja peavad esmalt kinnitama loodud tehingu.',
        icon: '/images/landing/steps/handshake.svg'
    },
    {
        id: 2,
        title: 'Ostja teostab makse',
        description: 'Ostja peab maksma tehingus kokku lepitud summa.',
        icon: '/images/landing/steps/payment.svg'
    },
    {
        id: 3,
        title: 'Müüja tarnib kauba või teenuse ostjale',
        description: 'Tehingu võib luua nii ostja kui müüja.',
        icon: '/images/landing/steps/delivery.svg'
    },
    {
        id: 4,
        title: 'Ostja kinnitab kauba või teenuse vastuvõtmise',
        description: 'Müüja peab tellimuse saatma peale makset.',
        icon: '/images/landing/steps/approve.svg'
    },
    {
        id: 5,
        title: 'SafePocket vabastab makse müüjale',
        description: 'Müüja peab tellimuse saatma peale makset.',
        icon: '/images/landing/steps/release.svg'
    }
];
const EnTransactionSteps = [
    {
        id: 1,
        title: 'Buyer And Seller Agree To Terms',
        description: 'The buyer and seller must first confirm the transaction created.',
        icon: '/images/landing/steps/handshake.svg'
    },
    {
        id: 2,
        title: 'Buyer Submits Payment',
        description: 'The buyer must pay the amount agreed upon in the transaction.',
        icon: '/images/landing/steps/payment.svg'
    },
    {
        id: 3,
        title: 'Seller Delivers Goods Or Service To Buyer',
        description: 'Either the buyer or the seller can create the transaction.',
        icon: '/images/landing/steps/delivery.svg'
    },
    {
        id: 4,
        title: 'Buyer Approves Goods Or Services',
        description: 'The seller must ship the order after payment.',
        icon: '/images/landing/steps/approve.svg'
    },
    {
        id: 5,
        title: 'SafePocket Releases Payment To Seller',
        description: 'The seller must ship the order after payment.',
        icon: '/images/landing/steps/release.svg'
    }
];

let transactionSteps = props.currentLanguage.value === 'et' ? EtTransactionSteps : (props.currentLanguage.value === 'ru' ? RuTransactionSteps : EnTransactionSteps);

watch(props.currentLanguage, (newLang) => {
    transactionSteps = newLang === 'et' ? EtTransactionSteps : (newLang === 'ru' ? RuTransactionSteps : EnTransactionSteps);
});

</script>

<template>
    <section id="transaction-path" class="min-h-screen bg-[#E1FFF5] py-12 md:py-20 animate-on-scroll relative overflow-hidden">
        <!-- Top Left Hand -->
        <img src="/images/landing/left-hand.svg" alt="Left Hand"
             class="absolute top-20 left-0 w-[400px] transform -rotate-[25deg] -translate-x-24 -translate-y-24 opacity-80" />

        <!-- Bottom Right Hand -->
        <img src="/images/landing/right-hand.svg" alt="Right Hand"
             class="absolute bottom-20 right-0 w-[400px] transform translate-x-24 translate-y-24 opacity-80" />

        <div class="container mx-auto px-4 relative">
            <!-- Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

            <!-- Content -->
            <div class="relative z-10">
                <div class="max-w-3xl mx-auto text-center mb-12 md:mb-20">
                    <h2 class="text-3xl md:text-5xl font-bold text-[#1E1E1E] mb-4">
                        {{ lang.landing.transactionPath.title }}
                    </h2>
                    <p class="text-base md:text-lg text-[#1E1E1E]/80">
                        {{ lang.landing.transactionPath.description }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-6 md:gap-2 max-w-[1400px] mx-auto px-4">
                    <template v-for="(step, index) in transactionSteps" :key="step.id">
                        <!-- Step Card -->
                        <div class="relative">
                            <div class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30">
                                <div class="w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                    <img :src="step.icon" :alt="step.title" class="w-32 h-32" />
                                </div>
                                <h3 class="text-lg font-bold text-[#1E1E1E] mb-2 line-clamp-2">{{ step.title }}</h3>
                                <p class="text-[#1E1E1E]/70 text-sm line-clamp-3">{{ step.description }}</p>
                            </div>

                            <!-- Arrow (except for last item) -->
                            <div v-if="index < transactionSteps.length - 1" class="hidden md:block absolute top-1/2 -right-5 transform -translate-y-1/2 z-10">
                                <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                    <Icon name="arrow-right" class="text-white text-lg" />
                                </div>
                            </div>
                            <!-- Mobile Arrow -->
                            <div v-if="index < transactionSteps.length - 1" class="md:hidden flex justify-center mt-4">
                                <div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center">
                                    <Icon name="arrow-down" class="text-white text-lg" />
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Get Started Button -->
                <div class="flex justify-center mt-16">
                    <Link :href="route('login', { tab: 'register' })"
                          class="bg-[#22D15E] hover:bg-[#1bb850] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2">
                        {{ lang.landing.transactionPath.getStarted }}
                        <Icon name="arrow-right" size="xl" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
