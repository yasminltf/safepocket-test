<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    time: {
        type: String,
        required: true,
        default: '16:50'
    }
});

defineEmits(['close', 'confirm', 'refuse']);
</script>

<template>
    <BasePopup
        :show="show"
        title="Confirmation"
        @close="$emit('close')"
    >
        <h2 class="text-xl text-center mb-4 text-ex-white dark:text-dark-ex-black3">Do You Accept The Transaction Request?</h2>
        <p class="text-ex-gray4 text-center mb-6">You Have Until {{ time }} To Confirm The Transaction. Otherwise, The Transaction Will Be Automatically Canceled After The Specified Time.</p>
        <div class="flex gap-4">
            <button @click="$emit('refuse')" class="flex-1 py-3 rounded-xl border border-ex-error text-ex-error">Cancel</button>
            <button @click="$emit('confirm')" class="flex-1 py-3 rounded-xl bg-ex-info text-white">Confirm</button>
        </div>
    </BasePopup>
</template> 