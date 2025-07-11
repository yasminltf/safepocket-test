<script setup>
import { computed } from 'vue';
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

const fullReceiptUrl = computed(() => {
    if (!props.receiptImage) return '';
    // Ensure we don't double-prefix if the path is already correct
    return props.receiptImage.startsWith('/storage/') ? props.receiptImage : `/storage/${props.receiptImage}`;
});
</script>

<template>
    <BasePopup
        :show="show"
        :title="$t('chat.popups.shippingReceipt.title')"
        @close="$emit('close')"
    >
        <div class="bg-ex-black1 dark:bg-dark-ex-gray1 p-4 rounded-xl mb-4">
            <div class="flex items-center gap-2">
                <Icon name="package-box-01" size="xl" class="text-ex-gray4" />
                <span class="text-ex-white dark:text-dark-ex-black3">{{ $t('chat.popups.shippingReceipt.trackingCode') }}</span>
            </div>
            <p class="text-ex-white dark:text-dark-ex-black3 text-xl mt-2">{{ trackingCode }}</p>
        </div>
        <p class="text-ex-gray4 mb-4">{{ $t('chat.popups.shippingReceipt.description') }}</p>
        <img :src="fullReceiptUrl" alt="Shipping Receipt" class="w-full rounded-xl" />
    </BasePopup>
</template> 