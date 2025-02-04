<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    trackingCode: {
        type: String,
        required: true
    },
    receiptImage: {
        type: String,
        required: true
    }
});

defineEmits(['close']);
</script>

<template>
    <BasePopup
        :show="show"
        title="Shipping Receipt"
        @close="$emit('close')"
    >
        <div class="bg-ex-black1 dark:bg-dark-ex-gray1 p-4 rounded-xl mb-4">
            <div class="flex items-center gap-2">
                <Icon name="package-box-01" size="xl" class="text-ex-gray4" />
                <span class="text-ex-white dark:text-dark-ex-black3">Tracking Code</span>
            </div>
            <p class="text-ex-white dark:text-dark-ex-black3 text-xl mt-2">{{ trackingCode }}</p>
        </div>
        <p class="text-ex-gray4 mb-4">The Product Was Delivered To The Post Office As Shown In The Image Below.</p>
        <img :src="receiptImage" alt="Shipping Receipt" class="w-full rounded-xl" />
    </BasePopup>
</template> 