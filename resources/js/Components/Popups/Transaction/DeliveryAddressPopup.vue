<script setup>
import { ref } from 'vue';
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object,
    role: String,
    partiesId: String
});

const emit = defineEmits(['close', 'save']);

const activeTab = ref('saved');
const selectedAddress = ref(null);

const addresses = ref([]);

const fetchAddresses = () => {
    axios.get('/api/transactions/address/' + props.role + '/' + props.partiesId)
        .then(response => {
            addresses.value = response.data.addresses;
        })
        .catch(error => {
            console.error('Error fetching addresses:', error);
        });
}

fetchAddresses();

const save = () => {
    if (selectedAddress.value) {
        emit('save', { address: selectedAddress.value });
        emit('close');
    }
};
</script>

<template>
    <BasePopup 
        :show="show" 
        title="Delivery Address"
        subtitle="Please Select The Buyer's Address."
        @close="$emit('close')"
        :floating="true"
    >
        <div class="space-y-4">
            <!-- <div class="flex gap-4 bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                <button 
                    class="flex-1 py-3 rounded-xl text-center"
                    :class="activeTab === 'new' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                    @click="activeTab = 'new'"
                >
                    {{ $t('transaction.deliveryAddressPopup.newAddress') }}
                </button>
                <button 
                    class="flex-1 py-3 rounded-xl text-center"
                    :class="activeTab === 'saved' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                    @click="activeTab = 'saved'"
                >
                    {{ $t('transaction.deliveryAddressPopup.savedAddress') }}
                </button>
            </div> -->

            <div class="space-y-3">
                <div v-for="address in addresses" :key="address.id"
                    class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                    :class="{ 'border-ex-success dark:border-dark-ex-success': selectedAddress?.id === address.id }"
                    @click="selectedAddress = address"
                >
                    <div class="flex items-center gap-4">
                        <div class="mt-1" :class="selectedAddress?.id === address.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                        <div>
                            <div class="font-medium text-white">{{ address.title }}</div>
                            <!-- <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ address.address }}</div> -->
                        </div>
                    </div>
                    <!-- <div class="text-ex-black3 dark:text-dark-ex-black3">
                        <Icon name="more" size="md" />
                    </div> -->
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedAddress"
        >
            Done
        </button>
    </BasePopup>
</template> 