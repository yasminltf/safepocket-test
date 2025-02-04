<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    sellerName: {
        type: String,
        required: true,
        default: 'David'
    }
});

defineEmits(['close']);
</script>

<template>
    <BasePopup
        :show="show"
        title="Seller Send"
        @close="$emit('close')"
    >
        <p class="text-xl mb-6 text-ex-white dark:text-dark-ex-black3">Please Wait For {{ sellerName }} To Send The Product. {{ sellerName }} Has Until 10:30 To Send The Package To The Post Office.</p>
    </BasePopup>
</template> 