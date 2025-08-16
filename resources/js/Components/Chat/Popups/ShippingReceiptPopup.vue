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
    
    // If it's already a full URL, return as is
    if (props.receiptImage.startsWith('http://') || props.receiptImage.startsWith('https://')) {
        return props.receiptImage;
    }
    
    // For S3 files (shipping-receipts), use the new route
    if (props.receiptImage.startsWith('shipping-receipts/')) {
        return route('shipping.receipts.get', encodeURIComponent(props.receiptImage));
    }
    
    // If it's just a filename (without shipping-receipts/ prefix), add the prefix
    if (props.receiptImage && !props.receiptImage.startsWith('shipping-receipts/') && !props.receiptImage.startsWith('/storage/') && !props.receiptImage.startsWith('http')) {
        return route('shipping.receipts.get', encodeURIComponent('shipping-receipts/' + props.receiptImage));
    }
    
    // For local files, use the old storage path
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