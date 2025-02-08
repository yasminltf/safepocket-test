<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['update:show', 'save']);

const payer = ref('buyer');
const timeToPost = ref('2h');
const selectedProvider = ref(null);

const providers = [
    {
        id: 1,
        name: 'Omniva',
        logo: '/images/omniva.png',
        cost: '2.89 EUR(S)'
    },
    {
        id: 2,
        name: 'Smartpost',
        logo: '/images/smartpost.png',
        cost: '3.04 EUR(S)'
    },
    {
        id: 3,
        name: 'Dpd',
        logo: '/images/dpd.png',
        cost: '2.49 EUR(S)'
    }
];

const save = () => {
    if (selectedProvider.value) {
        emit('save', {
            payer: payer.value,
            timeToPost: timeToPost.value,
            provider: selectedProvider.value,
            cost: parseFloat(selectedProvider.value.cost)
        });
        emit('update:show', false);
    }
};
</script>

<template>
    <BaseModal 
        :show="show" 
        title="Shipping/Post"
        subtitle="Please Specify The Product Category Type."
        @update:show="$emit('update:show', $event)"
    >
        <div class="space-y-8">
            <div>
                <h3 class="text-xl font-bold mb-4">Shipping Cost?</h3>
                <div class="flex gap-4 bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                    <button 
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="payer === 'buyer' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                        @click="payer = 'buyer'"
                    >
                        Buyer (Me)
                    </button>
                    <button 
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="payer === 'seller' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                        @click="payer = 'seller'"
                    >
                        Seller
                    </button>
                </div>
                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5 mt-2">The Shipping Cost Is On Me.</div>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-4">Delivery Time To Post</h3>
                <div class="flex gap-4">
                    <button v-for="time in ['1h', '2h', '4h', '6h', '8h']" :key="time"
                        class="flex-1 py-3 px-2 rounded-xl text-center"
                        :class="timeToPost === time ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : 'bg-ex-black1 dark:bg-dark-ex-gray1'"
                        @click="timeToPost = time"
                    >
                        {{ time }}
                    </button>
                </div>
                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5 mt-2">The Shipping Cost Is On Me.</div>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-4">Shipping Delivery</h3>
                <div class="space-y-3">
                    <div v-for="provider in providers" :key="provider.id"
                        class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                        :class="{ 'border-ex-success dark:border-dark-ex-success': selectedProvider?.id === provider.id }"
                        @click="selectedProvider = provider"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-ex-black2 dark:bg-dark-ex-gray2 p-0.5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center overflow-hidden">
                                <img :src="provider.logo" :alt="provider.name" class="w-full h-full object-cover rounded-full" />
                            </div>
                            <div>
                                <div class="font-medium text-white">{{ provider.name }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ provider.cost }}</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 flex items-center justify-center"
                            :class="selectedProvider?.id === provider.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-gray3'"
                        >
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedProvider"
        >
            Done
        </button>
    </BaseModal>
</template> 