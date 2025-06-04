<script setup>

import BasePopup from "@/Components/Popups/BasePopup.vue";

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    price: {
        type: Boolean,
        required: true
    },
});

const emit = defineEmits(['pay', 'refuse', 'close']);

</script>

<template>
    <BasePopup
        :show="show"
        title="Buyer Payment"
        subtitle=""
        :floating="true"
        @close="emit('close')"
    >
        <template #default>
            <p class="font-medium text-white text-[15px]">
                You Must Pay The Purchase Price Of ${{price}} By 6:30 PM.
            </p>
        </template>

        <template #footer>
            <div class="flex items-center justify-between gap-2.5">
                <button @click="emit('pay')"
                        type="button"
                        class="flex-1 dark:bg-dark-ex-success bg-ex-success py-[22px] rounded-[20px] text-center font-medium text-[14px] text-white">
                    Pay ${{price}}
                </button>
                <button @click="emit('refuse')"
                        type="button"
                        class="flex-1 border-[2px] py-[22px] border-solid border-ex-error dark:border-dark-ex-error rounded-[20px] text-center font-medium text-[14px] dark:text-dark-ex-error text-ex-error">
                    Refuse.
                </button>
            </div>
        </template>

    </BasePopup>
</template>

<style scoped>

</style>
