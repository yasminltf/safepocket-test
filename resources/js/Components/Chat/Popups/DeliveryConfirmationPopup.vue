<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    }
});

defineEmits(['close', 'confirm', 'reportProblem', 'uploadFile']);
</script>

<template>
    <BasePopup
        :show="show"
        title="Delivery Confirmation"
        @close="$emit('close')"
    >
        <p class="text-xl mb-6 text-ex-white dark:text-dark-ex-black3">This Delivery Confirmation Means That You Confirm That You Have Received The Product Safely And Correctly. If There Is Any Problem, You Can Film The Unboxing Video Of The Product And Send It To Us.</p>
        <p class="text-ex-gray4 mb-6">After Your Confirmation, Your Payment Will Be Deposited Into The Seller's Account.</p>
        <button @click="$emit('uploadFile')" class="w-full py-3 px-4 rounded-xl border border-ex-gray2 text-ex-gray4 mb-4">
            <Icon name="upload" size="xl" class="mr-2" />
            Upload File
        </button>
        <div class="flex gap-4">
            <button @click="$emit('confirm')" class="flex-1 py-3 rounded-xl bg-ex-success text-white">I Received It Safely.</button>
            <button @click="$emit('reportProblem')" class="flex-1 py-3 rounded-xl border border-ex-error text-ex-error">Report Problem</button>
        </div>
    </BasePopup>
</template> 