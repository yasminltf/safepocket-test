<script setup>
import BasePopup from "@/Components/Popups/BasePopup.vue";
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    transaction: {
        type: Object,
        required: true
    },
    price: {
        type: [String, Number],
        required: true
    },
    paymentDeadline: {
        type: String,
        default: '--:--'
    }
});

const emit = defineEmits(['pay', 'refuse', 'close']);
</script>

<template>
    <BasePopup
        :show="show"
        :title="t('chat.popups.buyerPayment.title')"
        subtitle=""
        :floating="true"
        @close="emit('close')"
    >
        <template #default>
            <p class="font-medium text-ex-gray4 dark:text-dark-ex-gray4 text-[15px]">
                {{ t('chat.popups.buyerPayment.message', { price: price, time: paymentDeadline }) }}
            </p>
        </template>

        <template #footer>
            <div class="flex items-center justify-between gap-2.5">
                <button @click="emit('pay')"
                        type="button"
                        class="flex-1 dark:bg-dark-ex-success bg-ex-success py-[22px] rounded-[20px] text-center font-medium text-[14px] text-white">
                    {{ t('chat.popups.buyerPayment.pay', { price: price }) }}
                </button>
                <button @click="emit('refuse')"
                        type="button"
                        class="flex-1 border-[2px] py-[22px] border-solid border-ex-error dark:border-dark-ex-error rounded-[20px] text-center font-medium text-[14px] dark:text-dark-ex-error text-ex-error">
                    {{ t('chat.popups.buyerPayment.refuse') }}
                </button>
            </div>
        </template>

    </BasePopup>
</template>

<style scoped>

</style>
