<script setup>
import { Link } from '@inertiajs/vue3';
import BasePopup from "@/Components/Popups/BasePopup.vue";

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    chatId: {
        type: Number,
        required: true
    },
    transactionId: {
        type: Number,
        required: true
    }
});

const emit = defineEmits(['close']);

</script>

<template>
    <BasePopup
        :show="show"
        title="Transaction Saved"
        subtitle=""
        :floating="true"
        @close="emit('close')"
    >

        <template #default>
            <p class="font-medium text-white text-[15px]">
                Your Transaction Has Been Successfully Edited. The Edited Transaction Must Be Approved By The Seller.
            </p>
        </template>

        <template #footer>
            <div class="flex items-center justify-between gap-2.5">
                <Link :href="route('transaction.show', transactionId)"
                    class="flex-1 bg-ex-success dark:bg-dark-ex-success py-[22px] rounded-[20px] text-center font-medium text-[14px] text-white">
                    Transaction Detail
                </Link>
                <Link :href="route('chat.show', chatId)"
                    class="flex-1 border-[2px] py-[22px] border-solid dark:border-dark-ex-gray2 border-ex-gray2 rounded-[20px] text-center font-medium text-[14px] dark:text-dark-ex-black4 text-ex-black4">
                    Chat
                </Link>
            </div>
        </template>

    </BasePopup>
</template>

<style scoped>

</style>
