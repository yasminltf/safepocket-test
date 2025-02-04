<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    addresses: {
        type: Array,
        required: true
    }
});

defineEmits(['close', 'confirm', 'refuse']);
</script>

<template>
    <BasePopup
        :show="show"
        title="Address"
        @close="$emit('close')"
    >
        <h2 class="text-xl mb-6 text-ex-white dark:text-dark-ex-black3">Please Select One Of Your Definitive Addresses For This Transaction.</h2>
        <div class="space-y-4">
            <div v-for="address in addresses" :key="address.id" 
                class="p-4 rounded-xl border border-ex-gray2 dark:border-dark-ex-gray2"
                :class="{'border-ex-success': address.id === 1}"
            >
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-2">
                            <Icon name="location" size="xl" class="text-ex-gray4" />
                            <h3 class="text-ex-white dark:text-dark-ex-black3">{{ address.type }}</h3>
                        </div>
                        <p class="text-ex-success mt-2">{{ address.name }} | {{ address.phone }}</p>
                        <p class="text-ex-gray4 mt-1">{{ address.address }}</p>
                    </div>
                    <Icon name="more-square" size="xl" class="text-ex-gray4" />
                </div>
            </div>
        </div>
        <div class="flex gap-4 mt-6">
            <button @click="$emit('refuse')" class="flex-1 py-3 rounded-xl bg-ex-error text-white">Refuse</button>
            <button @click="$emit('confirm')" class="flex-1 py-3 rounded-xl bg-ex-success text-white">Confirm</button>
        </div>
    </BasePopup>
</template> 