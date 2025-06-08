<script setup>

import Icon from "@/Components/Icon.vue";
import {watch} from "vue";

const props = defineProps({
    lang: Object,
    currentLang: Object
});

const emit = defineEmits(['changeLang']);

const EnFeatures = [
    {
        id: 1,
        title: 'Secure Escrow Service',
        description: 'Your money is held securely until both parties are satisfied with the transaction.',
        icon: 'shield-tick',
        color: '#8C52FF'
    },
    {
        id: 2,
        title: 'Fast & Easy Process',
        description: 'Complete your transactions quickly with our streamlined process.',
        icon: 'timer-1',
        color: '#00D632'
    },
    {
        id: 3,
        title: 'Multiple Payment Options',
        description: 'Choose from various payment methods that suit your needs.',
        icon: 'card-pos',
        color: '#8C52FF'
    },
    {
        id: 4,
        title: 'Buyer Protection',
        description: 'Shop with confidence knowing your purchase is protected.',
        icon: 'shield-security',
        color: '#00D632'
    },
    {
        id: 5,
        title: 'Seller Protection',
        description: 'Sell safely with guaranteed payment upon delivery.',
        icon: 'verify',
        color: '#8C52FF'
    },
    {
        id: 6,
        title: '24/7 Support',
        description: 'Get help anytime with our dedicated support team.',
        icon: 'headphone',
        color: '#00D632'
    }
];
const EtFeatures = [
    {
        id: 1,
        title: 'Turvaline eskrooteenus',
        description: 'Teie raha hoitakse turvaliselt kuni mõlemad pooled on tehinguga rahul.',
        icon: 'shield-tick',
        color: '#8C52FF'
    },
    {
        id: 2,
        title: 'Kiire ja lihtne protsess',
        description: 'Lõpetage oma tehingud kiiresti meie lihtsustatud protsessiga.',
        icon: 'timer-1',
        color: '#00D632'
    },
    {
        id: 3,
        title: 'Mitu makseviisi',
        description: 'Valige erinevate makseviiside hulgast, mis vastavad teie vajadustele.',
        icon: 'card-pos',
        color: '#8C52FF'
    },
    {
        id: 4,
        title: 'Ostja kaitse',
        description: 'Ostke kindlalt, teades, et teie ost on kaitstud.',
        icon: 'shield-security',
        color: '#00D632'
    },
    {
        id: 5,
        title: 'Müüja kaitse',
        description: 'Müüge turvaliselt, kui makse on kohaletoimetamisel garanteeritud.',
        icon: 'verify',
        color: '#8C52FF'
    },
    {
        id: 6,
        title: '24/7 tugi',
        description: 'Saage abi igal ajal meie spetsiaalse tugimeeskonna käest.',
        icon: 'headphone',
        color: '#00D632'
    }
];
const RuFeatures = [
    {
        id: 1,
        title: 'Безопасный эскроу-сервис',
        description: 'Ваши деньги надежно хранятся до тех пор, пока обе стороны не будут удовлетворены сделкой.',
        icon: 'shield-tick',
        color: '#8C52FF'
    },
    {
        id: 2,
        title: 'Быстрый и простой процесс',
        description: 'Быстро завершайте транзакции с помощью нашего оптимизированного процесса.',
        icon: 'timer-1',
        color: '#00D632'
    },
    {
        id: 3,
        title: 'Несколько способов оплаты',
        description: 'Выберите из различных способов оплаты, которые соответствуют вашим потребностям.',
        icon: 'card-pos',
        color: '#8C52FF'
    },
    {
        id: 4,
        title: 'Защита покупателя',
        description: 'Покупайте с уверенностью, зная, что ваша покупка защищена.',
        icon: 'shield-security',
        color: '#00D632'
    },
    {
        id: 5,
        title: 'Защита продавца',
        description: 'Продавайте безопасно с гарантированной оплатой после доставки.',
        icon: 'verify',
        color: '#8C52FF'
    },
    {
        id: 6,
        title: 'Поддержка 24/7',
        description: 'Получайте помощь в любое время от нашей специальной службы поддержки.',
        icon: 'headphone',
        color: '#00D632'
    }
];

let Features = props.currentLanguage.value === 'et' ? EtFeatures : (props.currentLanguage.value === 'ru' ? RuFeatures : EnFeatures);

watch(props.currentLanguage, (newLang) => {
    Features = newLang === 'et' ? EtFeatures : (newLang === 'ru' ? RuFeatures : EnFeatures);
});

</script>

<template>
    <section id="features" class="min-h-screen bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll relative overflow-hidden">
        <div class="container mx-auto px-4 relative">
            <!-- Three Connected Boxes -->
            <div class="relative grid grid-cols-1 md:grid-cols-12 gap-8 z-10">
                <!-- Chat Box -->
                <div class="md:col-span-4 md:mt-16">
                    <div
                        class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30 relative">
                        <div class="flex items-center gap-4 mb-2">
                            <img src="https://i.pravatar.cc/150?img=1" alt="User"
                                 class="w-8 h-8 rounded-full" />
                            <span class="text-[#1E1E1E] font-semibold">Jiji</span>
                        </div>
                        <div
                            class="bg-[#22D15E] transform -rotate-2 flex items-center justify-between text-white p-4 rounded-2xl mb-4 max-w-[80%]">
                            <span>{{ lang.landing.chatSamples.user1Message }}</span>
                            <span class="text-sm ml-auto">16:50</span>
                        </div>
                        <div class="flex items-center gap-4 mb-2 justify-end">
                            <span class="text-[#1E1E1E] font-semibold">Lana</span>
                            <img src="https://i.pravatar.cc/150?img=2" alt="User"
                                 class="w-8 h-8 rounded-full" />
                        </div>
                        <div
                            class="bg-white transform rotate-2 flex items-center justify-between text-[#1E1E1E] p-4 rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10">
                            <span>{{ lang.landing.chatSamples.user2Message }}</span>
                            <span class="text-sm ml-auto">16:50</span>
                        </div>
                        <h3 class="text-5xl font-bold text-[#1E1E1E] mt-8 mb-4">{{ lang.landing.features.chat }}</h3>
                        <p class="text-[#1E1E1E]/70">
                            {{ lang.landing.features.chatDescription }}
                        </p>
                    </div>
                </div>

                <!-- Wallet Box -->
                <div class="md:col-span-4">
                    <div
                        class="bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[32px] p-6 text-center border-2 border-[#00FFB73D]/30 relative">
                        <div
                            class="bg-white transform rotate-2 rounded-2xl p-4 flex flex-col items-center justify-center mb-2">
                            <div class="text-5xl font-bold text-[#1E1E1E] mb-4">€450.00</div>
                            <div class="flex items-center gap-2 text-black mb-2">
                                <Icon name="Wallet" />
                                {{ lang.landing.features.availableFunds }}
                            </div>
                        </div>
                        <div class="flex items-center gap-4 mb-8">
                            <div
                                class="flex-1 transform rotate-2 text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold">
                                ↑ {{ lang.landing.features.walletWithdraw }}
                            </div>
                            <div
                                class="flex-1 transform -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold">
                                {{ lang.landing.features.walletDeposit }} ↓
                            </div>
                        </div>
                        <h3 class="text-5xl font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.wallet }}</h3>
                        <p class="text-[#1E1E1E]/70">
                            {{ lang.landing.features.walletDescription }}
                        </p>
                    </div>
                </div>

                <!-- Features Box -->
                <div class="md:col-span-4">
                    <div
                        class="bg-gradient-to-b from-[#51FFE2] to-[#C5FFEF]/10 backdrop-blur-md rounded-full aspect-square p-12 relative flex flex-col items-center justify-center">
                        <!-- Features Icon -->
                        <div class="w-32 h-32 mb-2">
                            <img src="/images/landing/features/hand-safe.svg" alt="Features Icon"
                                 class="w-full h-full object-contain" />
                        </div>
                        <span class="text-3xl font-bold text-[#1E1E1E] mb-4">{{ lang.landing.features.featuresTitle }}</span>
                        <p class="text-[#1E1E1E]/70 text-center text-xs">
                            {{ lang.landing.features.featuresDescription }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
