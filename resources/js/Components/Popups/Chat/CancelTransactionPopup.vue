<script setup>

import TextInput from "@/Components/TextInput.vue";
import BasePopup from "@/Components/Popups/BasePopup.vue";

defineProps({
    show: {
        type: Boolean,
        required: true
    },
});

const emit = defineEmits(['cancel', 'close']);

</script>

<template>
    <BasePopup
        :show="show"
        title="Transaction Cancellation"
        subtitle=""
        :floating="true"
        @close="emit('close')"
    >
        <template #default>
            <p class="font-medium text-white text-[15px] mb-5">
                Please Write Your Reason For Canceling The Transaction.
            </p>
            <TextInput type="textarea"  label="HInt"/>
        </template>

        <template #footer>
            <div class="flex items-center justify-between gap-2.5">
                <button @click="emit('cancel')"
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
