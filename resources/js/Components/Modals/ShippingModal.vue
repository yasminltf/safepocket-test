<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            payer: 'buyer',
            timeToPost: '2h',
            provider: null,
            cost: 0
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const shippingData = ref({
    payer: props.initialData.payer,
    timeToPost: props.initialData.timeToPost,
    provider: props.initialData.provider,
    cost: props.initialData.cost
});

const deliveryTimes = ['1h', '2h', '4h', '6h', '8h'];

const shippingProviders = [
    {
        id: 'omniva',
        name: 'Omniva',
        logo: '/path-to-logo',
        cost: 2.89
    },
    {
        id: 'smartpost',
        name: 'Smartpost',
        logo: '/path-to-logo',
        cost: 3.04
    },
    {
        id: 'dpd',
        name: 'Dpd',
        logo: '/path-to-logo',
        cost: 2.49
    }
];

const save = () => {
    emit('save', shippingData.value);
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" title="Shipping/Post" @update:show="$emit('update:show', $event)">
        <div class="space-y-6">
            <!-- Shipping Cost -->
            <div>
                <h3 class="text-xl font-medium mb-4">Shipping Cost?</h3>
                <div class="flex gap-4">
                    <button 
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="shippingData.payer === 'buyer' ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                        @click="shippingData.payer = 'buyer'"
                    >
                        Buyer (Me)
                    </button>
                    <button 
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="shippingData.payer === 'seller' ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                        @click="shippingData.payer = 'seller'"
                    >
                        Seller
                    </button>
                </div>
                <div class="text-sm text-gray-400 mt-2">The Shipping Cost Is On Me.</div>
            </div>

            <!-- Delivery Time -->
            <div>
                <h3 class="text-xl font-medium mb-4">Delivery Time To Post</h3>
                <div class="flex gap-2">
                    <button 
                        v-for="time in deliveryTimes" 
                        :key="time"
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="shippingData.timeToPost === time ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                        @click="shippingData.timeToPost = time"
                    >
                        {{ time }}
                    </button>
                </div>
                <div class="text-sm text-gray-400 mt-2">The Shipping Cost Is On Me.</div>
            </div>

            <!-- Shipping Providers -->
            <div>
                <h3 class="text-xl font-medium mb-4">Shipping Delivery</h3>
                <div class="space-y-2">
                    <div v-for="provider in shippingProviders" :key="provider.id"
                        class="bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between cursor-pointer"
                        :class="{ 'border-2 border-[#00FF85]': shippingData.provider === provider.id }"
                        @click="shippingData.provider = provider.id; shippingData.cost = provider.cost"
                    >
                        <div class="flex items-center gap-4">
                            <img :src="provider.logo" :alt="provider.name" class="w-12 h-12 rounded-full" />
                            <div>
                                <div class="font-medium text-white">{{ provider.name }}</div>
                                <div class="text-sm text-gray-400">{{ provider.cost }} EUR(S)</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 border-gray-400 flex items-center justify-center"
                            :class="{ 'bg-[#00FF85] border-[#00FF85]': shippingData.provider === provider.id }"
                        >
                            <Icon v-if="shippingData.provider === provider.id" name="Check" size="sm" class="text-black" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-[#00FF85] text-white rounded-xl py-4 mt-6 flex items-center justify-center"
            :disabled="!shippingData.provider"
        >
            Done
        </button>
    </BaseModal>
</template> 