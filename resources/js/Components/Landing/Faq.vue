<script setup>

import Icon from "@/Components/Icon.vue";
import {computed, ref, watch} from "vue";
import Navigation from "@/Components/Landing/Navigation.vue";

const props = defineProps({
    lang: Object,
    currentLang: Object
});

const emit = defineEmits(['changeLang', 'faqToggle']);
const EnFaqItems = ref([
    {
        id: 1,
        question: 'Are there any limits on the ability to withdraw from the wallet?',
        answer: 'No. You can withdraw any amount you have in your wallet at any time.',
        isOpen: true
    },
    {
        id: 2,
        question: 'Should payment for transactions be made only through wallets?',
        answer: 'No, we offer multiple payment methods including credit cards, bank transfers, and digital wallets for maximum flexibility.',
        isOpen: false
    },
    {
        id: 3,
        question: 'What is the transaction limit for user accounts?',
        answer: 'Transaction limits vary based on account verification level and user history. Contact support for specific details.',
        isOpen: false
    },
    {
        id: 4,
        question: 'In what cases is it possible to cancel the transaction?',
        answer: 'Transactions can be cancelled before the seller confirms shipment or service delivery.',
        isOpen: false
    },
    {
        id: 5,
        question: 'Should payment for transactions be made only through wallets?',
        answer: 'No, multiple payment options are available including direct bank transfers and credit cards.',
        isOpen: false
    },
    {
        id: 6,
        question: 'What user levels are defined?',
        answer: 'We have Basic, Verified, and Premium user levels, each with different benefits and transaction limits.',
        isOpen: false
    }
]);
const RuFaqItems = ref([
    {
        id: 1,
        question: 'Есть ли ограничения на вывод средств из кошелька?',
        answer: 'Нет. Вы можете вывести любую сумму из вашего кошелька в любое время.',
        isOpen: true
    },
    {
        id: 2,
        question: 'Должна ли оплата транзакций производиться только через кошельки?',
        answer: 'Нет, мы предлагаем несколько способов оплаты, включая кредитные карты, банковские переводы и цифровые кошельки для максимальной гибкости.',
        isOpen: false
    },
    {
        id: 3,
        question: 'Каков лимит транзакций для пользовательских аккаунтов?',
        answer: 'Лимиты транзакций зависят от уровня верификации аккаунта и истории пользователя. Для уточнения деталей обратитесь в поддержку.',
        isOpen: false
    },
    {
        id: 4,
        question: 'В каких случаях можно отменить транзакцию?',
        answer: 'Транзакции можно отменить до того, как продавец подтвердит отправку товара или оказание услуги.',
        isOpen: false
    },
    {
        id: 5,
        question: 'Должна ли оплата транзакций производиться только через кошельки?',
        answer: 'Нет, доступно несколько способов оплаты, включая прямые банковские переводы и кредитные карты.',
        isOpen: false
    },
    {
        id: 6,
        question: 'Какие уровни пользователей определены?',
        answer: 'У нас есть уровни пользователей: Базовый, Верифицированный и Премиум, каждый с разными преимуществами и лимитами транзакций.',
        isOpen: false
    }
]);
const EtFaqItems = ref([
    {
        id: 1,
        question: 'Kas rahakotist raha väljavõtmisele on piiranguid?',
        answer: 'Ei. Saate välja võtta mis tahes summa oma rahakotist igal ajal.',
        isOpen: true
    },
    {
        id: 2,
        question: 'Kas tehingute eest tuleb maksta ainult rahakottide kaudu?',
        answer: 'Ei, pakume mitut makseviisi, sealhulgas krediitkaarte, pangaülekandeid ja digitaalseid rahakotte maksimaalse paindlikkuse saavutamiseks.',
        isOpen: false
    },
    {
        id: 3,
        question: 'Millised on kasutajakontode tehingupiirangud?',
        answer: 'Tehingupiirangud sõltuvad konto verifitseerimistasemest ja kasutaja ajaloost. Konkreetsete detailide saamiseks võtke ühendust klienditoega.',
        isOpen: false
    },
    {
        id: 4,
        question: 'Millistel juhtudel on tehingu tühistamine võimalik?',
        answer: 'Tehinguid saab tühistada enne, kui müüja kinnitab kauba saatmise või teenuse osutamise.',
        isOpen: false
    },
    {
        id: 5,
        question: 'Kas tehingute eest tuleb maksta ainult rahakottide kaudu?',
        answer: 'Ei, saadaval on mitu makseviisi, sealhulgas otsepangaülekanded ja krediitkaardid.',
        isOpen: false
    },
    {
        id: 6,
        question: 'Millised kasutajatasemed on määratletud?',
        answer: 'Meil on kasutajatasemed: Algne, Kinnitatud ja Premium, igaühel erinevad eelised ja tehingupiirangud.',
        isOpen: false
    }
]);

let faqItems = props.currentLanguage === 'et' ? EtFaqItems : (props.currentLanguage === 'ru' ? RuFaqItems : EnFaqItems);

watch(props.currentLanguage, (newLang) => {
    faqItems = newLang === 'et' ? EtFaqItems : (newLang === 'ru' ? RuFaqItems : EnFaqItems);
});

</script>

<template>
    <Navigation
        :lang="lang"
        :currentLang="currentLang"
        @changeLang="(langCode) => emit('changeLang', langCode)" />
    <section id="faq" class="min-h-screen bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll relative overflow-hidden">
        <div class="container mx-auto px-4 z-10">
            <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Left Side - Low Transaction Fees -->
                <div class="md:col-span-5">
                    <div
                        class="bg-gradient-to-b from-[#51FFE2]/80 to-[#C5FFEF]/0 backdrop-blur-md rounded-[48px] p-3 h-full">
                        <!-- Image Container -->
                        <div class="rounded-[32px] overflow-hidden mb-8 aspect-[4/3]">
                            <img src="/images/landing/faq.png" alt="Low Transaction Fees"
                                 class="w-full h-full object-cover" />
                        </div>

                        <!-- Content -->
                        <div class="flex flex-col gap-4 justify-center items-center text-center">
                            <h2 class="text-3xl font-bold text-[#1E1E1E] mb-4">
                                {{ lang.landing.faq.lowFeesTitle }}
                            </h2>
                            <p class="text-[#1E1E1E]/70 text-xs font-semibold">
                                {{ lang.landing.faq.lowFeesDescription }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - FAQ Content -->
                <div
                    class="md:col-span-7 bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[48px] p-8 md:p-12 border-2 border-[#00FFB73D]/30">
                    <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                        {{ lang.landing.faq.title }}
                    </h2>
                    <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                        {{ lang.landing.faq.subtitle }}
                    </p>

                    <!-- FAQ Items -->
                    <div class="space-y-6">
                        <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 pb-6">
                            <button @click="emit('faqToggle', faq)"
                                    class="w-full flex items-center justify-between text-left group">
                                        <span
                                            class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors">
                                            {{ faq.question }}
                                        </span>
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center bg-[#E1FFF5] group-hover:bg-[#22D15E] transition-colors">
                                    <Icon name="arrow-down"
                                          class="text-[#1E1E1E] group-hover:text-white transform transition-transform"
                                          :class="{ 'rotate-180': faq.isOpen }" />
                                </div>
                            </button>
                            <div v-if="faq.isOpen" class="mt-4 text-[#1E1E1E]/70 transition-all">
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
