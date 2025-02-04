<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    price: {
        type: String,
        required: true
    }
});

defineEmits(['close', 'pay', 'refuse']);
</script>

<template>
    <BasePopup
        :show="show"
        title="Buyer Payment"
        @close="$emit('close')"
    >
        <h2 class="text-xl mb-2 text-ex-white dark:text-dark-ex-black3">You Must Pay The Purchase Price Of ${{ price }}</h2>
        <p class="text-ex-gray4 mb-6">By 6:30 PM.</p>
        <div class="flex gap-4">
            <button @click="$emit('pay')" class="flex-1 py-3 rounded-xl bg-ex-success text-white">Pay ${{ price }}</button>
            <button @click="$emit('refuse')" class="flex-1 py-3 rounded-xl border border-ex-error text-ex-error">Refuse.</button>
        </div>
    </BasePopup>
</template> 