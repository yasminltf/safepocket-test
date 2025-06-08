<script setup>

import {watch} from "vue";

const props = defineProps({
    lang: Object,
    currentLang: Object
});

const emit = defineEmits(['changeLang']);

const EnPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Pay securely with your credit or debit card through our encrypted payment gateway.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Payment By Invoice',
        description: 'Receive a detailed invoice and pay through bank transfer or other methods.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Online Banking',
        description: 'Connect directly with your bank for seamless and secure transactions.',
        icon: '/images/landing/payment/bank.svg'
    }
];
const EtPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Maksta turvaliselt oma krediit- või deebetkaardiga meie krüpteeritud maksevärava kaudu.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Arve järgi makse',
        description: 'Saage üksikasjalik arve ja makske pangaülekande või muude meetodite abil.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Internetipangandus',
        description: 'Ühenduge otse oma pangaga sujuvate ja turvaliste tehingute jaoks.',
        icon: '/images/landing/payment/bank.svg'
    }
];
const RuPaymentMethods = [
    {
        id: 1,
        title: 'Visa/Mastercard',
        description: 'Безопасная оплата вашей кредитной или дебетовой картой через наш зашифрованный платежный шлюз.',
        icon: '/images/landing/payment/card.svg'
    },
    {
        id: 2,
        title: 'Оплата по счету',
        description: 'Получите детализированный счет и оплатите через банковский перевод или другими способами.',
        icon: '/images/landing/payment/invoice.svg'
    },
    {
        id: 3,
        title: 'Интернет-банкинг',
        description: 'Подключитесь напрямую к вашему банку для бесперебойных и безопасных транзакций.',
        icon: '/images/landing/payment/bank.svg'
    }
];

let paymentMethods = props.currentLanguage.value === 'et' ? EtPaymentMethods : (props.currentLanguage.value === 'ru' ? RuPaymentMethods : EnPaymentMethods);

watch(props.currentLanguage, (newLang) => {
    paymentMethods = newLang === 'et' ? EtPaymentMethods : (newLang === 'ru' ? RuPaymentMethods : EnPaymentMethods);
});

</script>

<template>
    <section v-if="show" id="payment-methods" class="min-h-screen bg-[#E1FFF5] py-12 md:py-20 animate-on-scroll relative overflow-hidden">
        <div class="container mx-auto relative">
            <div class="flex flex-col md:flex-row items-start gap-8">
                <!-- Left Side - Hand with Vector -->
                <div class="relative w-full md:w-[300px] md:flex-shrink-0">
                    <img src="/images/landing/ok-hand.svg" alt="OK Hand"
                         class="w-[300px] md:w-[500px] mx-auto md:mx-0 md:absolute md:-left-16 md:top-1/2 z-20" />
                </div>

                <!-- Middle - Main Content Box -->
                <div class="relative w-full md:w-[400px] md:flex-shrink-0">
                    <!-- Gradient Background -->
                    <div class="absolute inset-0 bg-gradient-to-b from-[#96FFE1D9]/85 to-white/21 rounded-[48px]"></div>

                    <!-- Content -->
                    <div class="relative z-10 p-8 md:p-12 flex flex-col items-center justify-center">
                        <div class="w-48 h-48 md:w-64 md:h-64">
                            <img src="/images/landing/payment-methods/password.svg" alt="Connecting Line"
                                 class="w-full h-full object-contain" />
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-[#1E1E1E] mb-4 text-center">
                            {{ lang.landing.paymentMethods.title }}
                        </h2>
                        <p class="text-base md:text-lg text-[#1E1E1E]/80 text-center">
                            {{ lang.landing.paymentMethods.description }}
                        </p>
                    </div>
                </div>

                <!-- Right Side - Payment Method Cards -->
                <div class="flex-1 mt-8 md:mt-0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                        <!-- Top Row - Two Cards -->
                        <div
                            class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30">
                            <div class="w-32 h-32 mx-auto mb-6">
                                <img src="/images/landing/payment-methods/visa.svg" alt="Visa/Mastercard"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ lang.landing.paymentMethods.visaTitle }}</h3>
                            <p class="text-[#1E1E1E]/70">{{ lang.landing.paymentMethods.visaDescription }}</p>
                        </div>

                        <div
                            class="min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30">
                            <div class="w-32 h-32 mx-auto mb-6">
                                <img src="/images/landing/payment-methods/invoice.svg" alt="Payment By Invoice"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ lang.landing.paymentMethods.invoiceTitle }}</h3>
                            <p class="text-[#1E1E1E]/70">{{ lang.landing.paymentMethods.invoiceDescription }}</p>
                        </div>

                        <!-- Bottom Row - Centered Card -->
                        <div class="col-span-2 mx-auto min-h-[250px] bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-8 text-center border-2 border-[#00FFB73D]/30"
                             style="width: calc(50% - 1rem);">
                            <div class="w-32 h-32 mx-auto mb-6">
                                <img src="/images/landing/payment-methods/payment.svg" alt="Online Banking"
                                     class="w-full h-full object-contain" />
                            </div>
                            <h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">{{ lang.landing.paymentMethods.bankingTitle }}</h3>
                            <p class="text-[#1E1E1E]/70">{{ lang.landing.paymentMethods.bankingDescription }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
