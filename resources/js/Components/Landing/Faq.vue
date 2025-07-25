<script setup>

import Icon from "@/Components/Icon.vue";
import {computed, inject, onMounted, ref, watch} from "vue";

const gsap = inject('gsap');
const lang = inject('lang');
const isMobile = inject('isMobile');
const currentLang = inject('currentLanguage');

const emit = defineEmits(['faqToggle']);
const EnFaqItems = ref([
    {
        id: 1,
        question: 'How does SafePocket ensure transaction security?',
        answer: 'SafePocket acts as a secure intermediary, holding the buyer’s payment in escrow until the transaction is completed. Once the payment is confirmed, the seller is notified and can safely ship the item. The funds will not be released to the seller until the buyer confirms receipt and satisfaction. In case of any dispute, our team reviews both sides’ evidence and makes a fair decision.',
        isOpen: true
    },
    {
        id: 2,
        question: 'What happens if a dispute arises between buyer and seller?',
        answer: 'Each transaction includes the option to open a dispute. If any issue occurs, either party can submit evidence to SafePocket. Our dispute resolution team steps in, reviews the case, and resolves the conflict fairly and professionally.',
        isOpen: false
    },
    {
        id: 3,
        question: 'How are payments made and received via SafePocket?',
        answer: 'Buyers can pay using bank links, European debit/credit cards, or via account-to-account transfer by topping up their SafePocket balance. Once the deal is completed, the seller can withdraw the funds to their personal bank account.',
        isOpen: false
    },
    {
        id: 4,
        question: 'Does SafePocket charge a fee?',
        answer: 'Yes, SafePocket charges a small fee based on the total transaction value. This fee covers the cost of secure payment handling, identity verification, and dispute resolution. All fees are shown transparently at the start of the transaction.',
        isOpen: false
    },
    {
        id: 5,
        question: 'How do I know the other party is real and verified?',
        answer: 'You’re dealing with real individuals. All users on SafePocket must complete identity verification before any transaction. This prevents fraudsters from using fake accounts and ensures that legal action can be taken if necessary. SafePocket is designed to be a secure space for legitimate users and a barrier for scammers.',
        isOpen: false
    },
    {
        id: 6,
        question: 'What kind of transactions is SafePocket ideal for?',
        answer: 'SafePocket is designed for peer-to-peer transactions, especially for physical item sales on platforms like Facebook Marketplace. It adds a critical layer of trust and security where buyers and sellers don’t personally know each other.',
        isOpen: false
    }
]);
const RuFaqItems = ref([
    {
        id: 1,
        question: 'Как SafePocket обеспечивает безопасность сделки?',
        answer: 'SafePocket выступает в роли надёжного посредника — платёж покупателя удерживается на эскроу-счёте до завершения сделки. После подтверждения оплаты продавец получает уведомление и может безопасно отправить товар. Средства переводятся продавцу только после того, как покупатель подтвердит получение и удовлетворение. В случае спора наша команда анализирует доказательства обеих сторон и выносит справедливое решение.',
        isOpen: true
    },
    {
        id: 2,
        question: 'Что делать, если между покупателем и продавцом возникает спор?',
        answer: 'В каждой сделке доступна функция подачи спора. Любая сторона может предоставить доказательства. Команда по разрешению споров SafePocket рассматривает дело и решает вопрос профессионально и беспристрастно.',
        isOpen: false
    },
    {
        id: 3,
        question: 'Как осуществляется оплата и получение денег через SafePocket?',
        answer: 'Покупатели могут оплачивать через банковские ссылки, европейские дебетовые/кредитные карты или переводом с пополнением баланса SafePocket. После завершения сделки продавец может вывести средства на свой банковский счёт.',
        isOpen: false
    },
    {
        id: 4,
        question: 'Взимает ли SafePocket комиссию?',
        answer: 'Да, SafePocket взимает небольшую комиссию, основанную на общей сумме сделки. Это покрывает расходы на безопасную обработку платежей, верификацию личности и решение споров. Все комиссии отображаются прозрачно в начале сделки.',
        isOpen: false
    },
    {
        id: 5,
        question: 'Как я узнаю, что другой участник настоящая и проверенная личность?',
        answer: 'Вы работаете с реальными людьми. Все пользователи должны пройти обязательную верификацию личности до начала сделок. Это исключает мошенников и позволяет применять юридические меры при необходимости. SafePocket — это безопасное пространство для настоящих пользователей.',
        isOpen: false
    },
    {
        id: 6,
        question: 'Для каких сделок SafePocket подходит лучше всего?',
        answer: 'SafePocket идеально подходит для сделок между частными лицами, особенно при продаже физических товаров на платформах типа Facebook Marketplace. Это добавляет уровень доверия и защиты, когда стороны лично друг друга не знают.',
        isOpen: false
    }
]);
const EtFaqItems = ref([
    {
        id: 1,
        question: 'Kuidas tagab SafePocket tehingu turvalisuse?',
        answer: 'SafePocket toimib usaldusväärse vahendajana – ostja makse hoitakse deponeerituna seni, kuni tehing on lõpule viidud. Kui makse on kinnitatud, saab müüja teavituse ning võib kauba turvaliselt teele panna. Raha vabastatakse alles pärast seda, kui ostja on kauba kätte saanud ja rahulolu kinnitanud. Vaidluse korral hindab meie meeskond mõlema poole esitatud tõendeid ja teeb õiglaselt otsuse.',
        isOpen: true
    },
    {
        id: 2,
        question: 'Mis juhtub, kui ostja ja müüja vahel tekib vaidlus?',
        answer: 'Iga tehingu juures on võimalik alustada vaidlust. Probleemi korral saab kumbki pool esitada oma tõendid SafePocketile. Meie vaidluste lahendamise meeskond analüüsib juhtumit ja lahendab selle õiglaselt ja professionaalselt.',
        isOpen: false
    },
    {
        id: 3,
        question: 'Kuidas toimuvad maksed SafePocketi kaudu?',
        answer: 'Ostjad saavad maksta pangalingi, Euroopa deebet-/krediitkaardi või konto-kontole ülekande kaudu (laadides SafePocketi saldot). Kui tehing on lõpetatud, saab müüja raha kanda oma isiklikule pangakontole.',
        isOpen: false
    },
    {
        id: 4,
        question: 'Kas SafePocket võtab tasu?',
        answer: 'Jah, SafePocket võtab väikese teenustasu, mis sõltub tehingu koguväärtusest. See katab turvalise maksetöötluse, isikutuvastuse ja vaidluste lahendamise kulud. Kõik tasud on tehingu alguses selgelt välja toodud.',
        isOpen: false
    },
    {
        id: 5,
        question: 'Kuidas ma tean, et teine osapool on päris ja kontrollitud?',
        answer: 'SafePocketis suhtled päris inimestega. Kõik kasutajad peavad enne tehingu tegemist läbima isikutuvastuse. See välistab petturid ja võimaldab vajadusel võtta seaduslikke meetmeid. SafePocket loob turvalise keskkonna ausatele kasutajatele.',
        isOpen: false
    },
    {
        id: 6,
        question: 'Millisteks tehinguteks on SafePocket sobilik?',
        answer: 'SafePocket sobib ideaalselt üksikisikute vahelisteks tehinguteks, eriti füüsiliste esemete müügiks (nt Facebook Marketplace\'is). See lisab vajaliku turvakihi olukorras, kus pooled ei tunne teineteist isiklikult.',
        isOpen: false
    }
]);

const faqItems = computed(() => {
    switch (currentLang.value)
    {
        case 'et': return EtFaqItems.value;
        case 'ru': return RuFaqItems.value;
        default: return EnFaqItems.value;
    }
});

let enterTimeline;
let exitTimeline;
let bottomHandShake;

const zIndex = 6;
const element = '#faq';

const enterAnimations = () => {

    if (enterTimeline)
        return enterTimeline;

    enterTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    enterTimeline.fromTo(
        '.faq-questions',
        {opacity: 0},
        {opacity: 1, duration: 2}
    );
    enterTimeline.fromTo(
        '.faq-title-animate',
        {opacity: 0, x: 50},
        {opacity: 1, x: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.left-side-animate',
        {opacity: 0, x: '100%'},
        {opacity: 1, x: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.faq-desc-animate',
        {opacity: 0, x: 50, y: 20},
        {opacity: 1, x: 0, y: 0, duration: 2},
        '<'
    );
    enterTimeline.fromTo(
        '.bottom-hand-animate',
        {y: '1000%'},
        {
            y: 0,
            duration: 2,
            onComplete: () => {
                bottomHandShake.play();
            },
            onReverseComplete: () => {
                bottomHandShake.pause();
            },
        },
        '<'
    );

    return enterTimeline;
};

const exitAnimations = () => {

    if (exitTimeline)
        return exitTimeline;

    exitTimeline = gsap.timeline({defaults: {immediateRender: false, ease: 'none'}});

    exitTimeline.fromTo(
        '.bottom-hand-animate, .faq-questions',
        {y: 0, opacity: 1},
        {
            y: '1000%',
            opacity: 0,
            duration: 2,
            onStart: () => {
                bottomHandShake.pause();
            },
            onReverseComplete: () => {
                bottomHandShake.play();
            },
        }
    );
    exitTimeline.fromTo(
        '.left-side-animate',
        {x: 0, opacity: 1},
        {x: '100%', opacity: 0, duration: 2},
        '<'
    );
    exitTimeline.fromTo('#faq', {opacity: 1}, {opacity: 0, duration: 2}, '<');
    exitTimeline.fromTo('#faq', {zIndex: 6}, {zIndex: 0}, '>');

    return exitTimeline;
};

onMounted(() => {
    bottomHandShake = gsap.to('.bottom-hand-animate',
        {
            rotate: 8,
            repeat: -1,
            immediateRender: false,
            duration: 5,
            ease: 'none',
            paused: true,
            yoyo: true
        }
    );
});

defineExpose({enterAnimations, exitAnimations, zIndex, element});

</script>

<template>
    <section style="top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;"
             v-if="!isMobile"
             id="faq"
             class="min-h-screen z-[6] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden">
        <div class="container h-full mx-auto px-4 z-10">
            <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Left Side - Low Transaction Fees -->
                <div class="md:col-span-5">
                    <div
                        class="left-side-animate bg-gradient-to-b from-[#51FFE2]/80 to-[#C5FFEF]/0 backdrop-blur-md rounded-[48px] p-3 h-full">
                        <!-- Image Container -->
                        <div class="rounded-[32px] w-full h-1/2 overflow-hidden mb-8 aspect-[4/3]">
<!--                            <img src="/images/landing/faq.png" alt="Low Transaction Fees"-->
<!--                                 class="w-full h-full object-cover" />-->
                            <video width="640" height="360" controls>
                                <source src="/images/landing/explainer_video.mp4" type="video/mp4" />
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <!-- Content -->
                        <div class="flex flex-col gap-4 justify-center items-center text-center">
                            <h2 class="faq-title-animate text-3xl font-bold text-[#1E1E1E] mb-4">
                                {{ lang.landing.faq.lowFeesTitle }}
                            </h2>
                            <p class="faq-desc-animate text-[#1E1E1E]/70 text-xs font-semibold">
                                {{ lang.landing.faq.lowFeesDescription }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - FAQ Content -->
                <div
                    class="faq-questions hide-scrollbar md:col-span-7 h-[clamp(70vh,6vw,100vh)] overflow-y-auto bg-gradient-to-b from-[#26FFC3]/20 to-white/0 backdrop-blur-md rounded-[48px] p-8 md:p-12 border-2 border-[#00FFB73D]/30">
                    <h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4">
                        {{ lang.landing.faq.title }}
                    </h2>
                    <p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12">
                        {{ lang.landing.faq.subtitle }}
                    </p>

                    <!-- FAQ Items -->
                    <div class="space-y-6">
                        <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 pb-6">
                            <button @click="emit('toggleFaq', faq)"
                                    class="w-full flex items-center justify-between text-left group">
                                <span
                                    class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors">
                                    {{ faq.question }}
                                </span>
                                <div
                                    :class="`${faq.isOpen ? 'rotate-180' : ''} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`">
                                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </button>
                            <div v-if="faq.isOpen" class="mt-4 text-[#1E1E1E]/70 transition-all">
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </div>
                <img src="/images/landing/bottom-hand.png" class="bottom-hand-animate absolute -z-[1] -bottom-[10px] left-0">
            </div>
        </div>
    </section>

    <section v-if="isMobile"
             class="relative w-full mt-[60px] z-[1]">
        <div class="relative rounded-[50px] z-[1] flex px-2.5 py-3.5 flex-col items-center justify-center w-full text-center gap-4 bg-gradient-to-t from-[#c5ffef5c] to-[#51FFE2]">
            <span class="flex items-center justify-center w-full rounded-[50px]">
<!--                <img src="/images/landing/faq.png" alt="Low Transaction Fees"-->
<!--                     class="w-full h-full object-cover" />-->
                <video class="rounded-[32px]" width="640" height="360" controls>
                    <source src="/images/landing/explainer_video.mp4" type="video/mp4" />
                    Your browser does not support the video tag.
                </video>
            </span>
            <div class="flex flex-col items-center w-full text-center">
                <h2 class="text-[26px] font-bold text-[#0C2828]">
                    {{ lang.landing.faq.lowFeesTitle }}
                </h2>
                <span class="text-[#0C2828] text-[15px] font-medium">
                    {{ lang.landing.faq.lowFeesDescription }}
                </span>
            </div>
        </div>
        <img src="/images/landing/bottom-hand.png"
             class="absolute -bottom-[168px] top-[216px] md:top-[250px] -left-[104px]">
        <div class="bg-gradient-to-t from-white/20 text-center rounded-[50px] relative mt-[140px] to-[rgba(38,255,219)]/10 flex flex-col items-center justify-center px-[15px] pt-[51px] pb-[34px] rounded-[50px">
            <h2 class="text-[26px] font-bold text-[#0C2828]">
                {{ lang.landing.faq.title }}
            </h2>
            <span class="text-[18px] text-black font-normal">
                {{ lang.landing.faq.subtitle }}
            </span>
            <div class="p-[30px] ">
                <div v-for="faq in faqItems" :key="faq.id" class="border-b border-[#1E1E1E]/10 py-[15px] pr-[37px]">
                    <div @click="emit('toggleFaq', faq)"
                            class="w-full flex items-start justify-between text-left group">
                        <span
                            class="text-[22px] font-bold text-[#202020] group-hover:text-[#22D15E] transition-colors">
                            {{ faq.question }}
                        </span>
                        <div
                            :class="`${faq.isOpen ? 'rotate-180' : ''} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`">
                            <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div v-if="faq.isOpen" class="mt-[13px] text-[18px] font-normal text-black transition-all">
                        {{ faq.answer }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hide-scrollbar
{
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
}

.hide-scrollbar::-webkit-scrollbar
{
    display: none;
    width: 0;
    height: 0;
    background: transparent;
}
</style>
