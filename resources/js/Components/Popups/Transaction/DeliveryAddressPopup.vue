<script setup>
import { ref, onMounted, watch } from 'vue';
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
import axios from 'axios';

const props = defineProps({
    show: Boolean,
    initialData: Object,
    role: String, // 'buyer' or 'seller'
    partiesId: String,
    countries: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['close', 'save']);

const activeTab = ref('saved');
const selectedAddress = ref(null);
const addresses = ref([]);
const isLoading = ref(false);

// Form data for new address
const form = ref({
    title: '',
    recipient: '',
    phone: '',
    country: '',
    state: '',
    city: '',
    zipCode: '',
    street_line: ''
});

// Watch for show prop changes to reset state
watch(() => props.show, (newValue) => {
    if (newValue) {
        fetchAddresses();
        resetForm();
        selectedAddress.value = null;
        // Set default tab based on role - sellers always see address list, buyers see saved addresses
        activeTab.value = 'saved';
    }
});

const fetchAddresses = async () => {
    if (!props.partiesId) return;
    
    try {
        isLoading.value = true;
        const response = await axios.get(`/api/transactions/address/${props.role}/${props.partiesId}`);
        addresses.value = response.data.addresses || [];
    } catch (error) {
        console.error('Error fetching addresses:', error);
        addresses.value = [];
    } finally {
        isLoading.value = false;
    }
};

const resetForm = () => {
    form.value = {
        title: '',
        recipient: '',
        phone: '',
        country: '',
        state: '',
        city: '',
        zipCode: '',
        street_line: ''
    };
};

const handleNewAddressSubmit = async () => {
    try {
        isLoading.value = true;
        
        // Create new address with correct field names for the API
        const addressData = {
            title: form.value.title,
            recipient: form.value.recipient,
            phone: form.value.phone,
            country: form.value.country,
            state: form.value.state,
            city: form.value.city,
            zipCode: form.value.zipCode,
            streetLine: form.value.street_line
        };
        
        const response = await axios.post('/profile/address', addressData);
        
        // Add the new address to the list
        const newAddress = {
            ...form.value,
            id: response.data.address?.id || Date.now(), // fallback ID
            status: 'waiting'
        };
        
        addresses.value.unshift(newAddress);
        
        // Select the new address and switch to saved tab
        selectedAddress.value = newAddress;
        activeTab.value = 'saved';
        
        resetForm();
    } catch (error) {
        console.error('Error creating address:', error);
        alert('Failed to create address. Please try again.');
    } finally {
        isLoading.value = false;
    }
};

const save = () => {
    if (selectedAddress.value) {
        emit('save', { address: selectedAddress.value });
        emit('close');
    }
};

// Initialize on mount
onMounted(() => {
    if (props.show) {
        fetchAddresses();
    }
});
</script>

<template>
    <BasePopup 
        :show="show" 
        title="Delivery Address"
        subtitle="Please Select The Buyer's Address."
        @close="$emit('close')"
        :floating="false"
    >
        <div class="space-y-6">
            <!-- Tab Navigation - Only show for buyers -->
            <div v-if="props.role === 'buyer'" class="flex gap-4 bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                <button 
                    class="flex-1 py-3 rounded-xl text-center font-medium transition-all"
                    :class="activeTab === 'new' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white dark:text-dark-ex-black3' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                    @click="activeTab = 'new'"
                >
                    New Address
                </button>
                <button 
                    class="flex-1 py-3 rounded-xl text-center font-medium transition-all"
                    :class="activeTab === 'saved' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white dark:text-dark-ex-black3' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                    @click="activeTab = 'saved'"
                >
                    Saved Address
                </button>
            </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="flex justify-center items-center py-10">
                <div class="w-8 h-8 border-4 border-ex-success dark:border-dark-ex-success border-t-transparent dark:border-t-transparent rounded-full animate-spin"></div>
            </div>

            <!-- New Address Tab - Only for buyers -->
            <div v-else-if="props.role === 'buyer' && activeTab === 'new'" class="space-y-4">
                <form @submit.prevent="handleNewAddressSubmit" class="space-y-4">
                    <TextInput
                        v-model="form.title"
                        type="text"
                        placeholder="Title"
                        icon="Document-3"
                        label="Title"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.recipient"
                        type="text"
                        placeholder="Recipient's Full Name"
                        icon="Profile-3"
                        label="Recipient's Full Name"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.phone"
                        type="tel"
                        placeholder="Recipient's Mobile Number"
                        icon="Call-3"
                        label="Recipient's Mobile Number"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <Dropdown
                        v-model="form.country"
                        :options="countries"
                        placeholder="Country"
                        icon="Location-3"
                        label="Country"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.state"
                        type="text"
                        placeholder="State"
                        icon="Location-3"
                        label="State"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.city"
                        type="text"
                        placeholder="City"
                        icon="Location-3"
                        label="City"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.zipCode"
                        type="text"
                        placeholder="Zip Code"
                        icon="Location-3"
                        label="Zip Code"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.street_line"
                        type="text"
                        placeholder="Street Line"
                        icon="Location-3"
                        label="Street Line"
                        required
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <button 
                        type="submit"
                        class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 mt-6"
                        :disabled="isLoading"
                    >
                        {{ isLoading ? 'Creating...' : 'Create & Select' }}
                    </button>
                </form>
            </div>

            <!-- Address List - For buyers (saved tab) and sellers (always shown) -->
            <div v-else-if="(props.role === 'buyer' && activeTab === 'saved') || props.role === 'seller'" class="space-y-4">
                <div v-if="addresses.length === 0" class="text-center py-10">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5 mb-4">
                        <Icon name="Location-3" size="4xl" />
                    </div>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ props.role === 'seller' ? 'No buyer addresses found' : 'No saved addresses found' }}
                    </p>
                    <button 
                        v-if="props.role === 'buyer'"
                        @click="activeTab = 'new'"
                        class="mt-4 text-ex-success dark:text-dark-ex-success hover:underline"
                    >
                        Create your first address
                    </button>
                </div>

                <div v-else class="space-y-3">
                    <div v-for="address in addresses" :key="address.id"
                        class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border-2 transition-all"
                        :class="{ 
                            'border-ex-success dark:border-dark-ex-success': selectedAddress?.id === address.id,
                            'border-ex-gray2 dark:border-dark-ex-gray2': selectedAddress?.id !== address.id
                        }"
                        @click="selectedAddress = address"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 flex items-center justify-center"
                                :class="selectedAddress?.id === address.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-gray3'"
                            >
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                            <div>
                                <div class="font-medium text-white dark:text-dark-ex-black3">{{ address.title }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ address.recipient }}</div>
                                <div class="text-xs text-ex-gray4 dark:text-dark-ex-gray4">
                                    {{ address.street_line }}, {{ address.city }}, {{ address.state }}
                                </div>
                            </div>
                        </div>
                        <div v-if="props.role === 'buyer'" class="text-ex-black3 dark:text-dark-ex-black3">
                            <Icon name="more-square" size="xl" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedAddress || isLoading"
        >
            Done
        </button>
    </BasePopup>
</template> 