<script setup>
import { ref, onMounted, watch } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: Object,
    role: String, // 'buyer' or 'seller'
    partiesId: String,
    buyerId: String, // Buyer's user ID
    isCurrentUserBuyer: Boolean, // Whether current user is the buyer
    countries: {
        type: Array,
        default: () => []
    },
    parcelMachine: Object // Parcel machine data if selected
});

const emit = defineEmits(['close', 'save']);

const activeTab = ref('saved');
const selectedAddress = ref(null);
const addresses = ref([]);
const isLoading = ref(false);
const countries = ref([]);
const showAddressValidationError = ref(false);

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

// Validation errors
const errors = ref({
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
        fetchCountries();
        resetForm();
        selectedAddress.value = null;
        showAddressValidationError.value = false;
        // Set default tab based on role - sellers always see address list, buyers see saved addresses
        activeTab.value = 'saved';
    }
});

// Fetch active countries from API
const fetchCountries = async () => {
    // Always fetch from API to ensure we have the latest data
    // Only use props.countries as a fallback if API fails
    try {
        const response = await axios.get('/api/shipping/countries/active');
        if (response.data && response.data.countries && Array.isArray(response.data.countries)) {
            countries.value = response.data.countries;
            console.log('Fetched countries:', countries.value.length);
        } else {
            console.warn('Countries API returned unexpected format:', response.data);
            // Fallback to props if available
            if (props.countries && Array.isArray(props.countries) && props.countries.length > 0) {
                countries.value = props.countries;
            } else {
                countries.value = [];
            }
        }
    } catch (error) {
        console.error('Error fetching countries:', error);
        console.error('Error details:', error.response?.data || error.message);
        // Fallback to props if available
        if (props.countries && Array.isArray(props.countries) && props.countries.length > 0) {
            countries.value = props.countries;
            console.log('Using props.countries as fallback:', countries.value.length);
        } else {
            countries.value = [];
        }
    }
};

const fetchAddresses = async () => {
    if (!props.buyerId) return;
    
    try {
        isLoading.value = true;
        // Always fetch buyer addresses regardless of who is editing
        const response = await axios.get(`/api/transactions/address/buyer/${props.buyerId}`);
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
    // Clear validation errors
    errors.value = {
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

// Validate form fields
const validateForm = () => {
    let isValid = true;
    const newErrors = {
        title: '',
        recipient: '',
        phone: '',
        country: '',
        state: '',
        city: '',
        zipCode: '',
        street_line: ''
    };

    if (!form.value.title || form.value.title.trim() === '') {
        newErrors.title = ' '; // Space to trigger red border without showing text
        isValid = false;
    }

    if (!form.value.recipient || form.value.recipient.trim() === '') {
        newErrors.recipient = ' ';
        isValid = false;
    }

    if (!form.value.phone || form.value.phone.trim() === '') {
        newErrors.phone = ' ';
        isValid = false;
    }

    if (!form.value.country || form.value.country === '') {
        newErrors.country = ' ';
        isValid = false;
    }

    if (!form.value.state || form.value.state.trim() === '') {
        newErrors.state = ' ';
        isValid = false;
    }

    if (!form.value.city || form.value.city.trim() === '') {
        newErrors.city = ' ';
        isValid = false;
    }

    if (!form.value.zipCode || form.value.zipCode.trim() === '') {
        newErrors.zipCode = ' ';
        isValid = false;
    }

    if (!form.value.street_line || form.value.street_line.trim() === '') {
        newErrors.street_line = ' ';
        isValid = false;
    }

    errors.value = newErrors;
    return isValid;
};

// Clear error for a specific field when user starts typing
const clearFieldError = (fieldName) => {
    if (errors.value[fieldName]) {
        errors.value[fieldName] = '';
    }
};

const handleNewAddressSubmit = async () => {
    // Validate form before submitting
    if (!validateForm()) {
        return;
    }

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
        
        // Add the new address to the list - transform to match expected format
        const newAddress = {
            id: response.data.address?.id || Date.now(), // fallback ID
            title: form.value.title,
            recipient: form.value.recipient,
            phone: form.value.phone,
            street_line: form.value.street_line,
            city: form.value.city,
            state: form.value.state,
            zip: form.value.zipCode, // Transform zipCode to zip
            zipCode: form.value.zipCode, // Keep both for compatibility
            country: form.value.country, // Country ID
            country_id: form.value.country, // Also include country_id for compatibility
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
    if (props.parcelMachine) {
        // If parcel machine is selected, save it as the "address"
        emit('save', { address: props.parcelMachine });
        emit('close');
    } else if (selectedAddress.value) {
        // Transform address to match backend format
        const address = {
            ...selectedAddress.value,
            // Ensure zip field exists (use zip if available, otherwise zipCode)
            zip: selectedAddress.value.zip || selectedAddress.value.zipCode || '',
            // Ensure country is set (use country if available, otherwise country_id)
            country: selectedAddress.value.country || selectedAddress.value.country_id || '',
        };
        showAddressValidationError.value = false;
        emit('save', { address });
        emit('close');
    } else {
        // No address selected - show validation error
        showAddressValidationError.value = true;
    }
};

// Watch for countries prop changes (fallback)
watch(() => props.countries, (newCountries) => {
    if (newCountries && Array.isArray(newCountries) && newCountries.length > 0 && countries.value.length === 0) {
        countries.value = newCountries;
    }
}, { immediate: true });

// Initialize on mount
onMounted(() => {
    // Always fetch countries on mount
    fetchCountries();
    if (props.show) {
        fetchAddresses();
    }
});
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="t('transaction.deliveryAddressPopup.delivery_address_title')"
        :subtitle="t('transaction.deliveryAddressPopup.please_select_buyers_address')"
        @update:show="$emit('close')"
    >
        <div class="space-y-6">
            <!-- Parcel Machine Display -->
            <div v-if="props.parcelMachine" class="space-y-4">
                <div class="text-center py-4">
                    <Icon name="Location-3" size="4xl" class="text-ex-success dark:text-dark-ex-success mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.deliveryAddressPopup.parcelMachineSelected') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.deliveryAddressPopup.parcelMachineDescription') }}
                    </p>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border border-ex-success dark:border-dark-ex-success">
                    <div class="flex items-start gap-4">
                        <Icon name="Tick-Square" size="2xl" class="text-ex-success dark:text-dark-ex-success mt-1" />
                        <div class="flex-1">
                            <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                                {{ typeof props.parcelMachine === 'string' ? JSON.parse(props.parcelMachine).name : props.parcelMachine.name }}
                            </h4>
                            <div class="space-y-1 text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                <p>{{ typeof props.parcelMachine === 'string' ? JSON.parse(props.parcelMachine).address : props.parcelMachine.address }}</p>
                                <p>{{ typeof props.parcelMachine === 'string' ? JSON.parse(props.parcelMachine).city : props.parcelMachine.city }}</p>
                                <p v-if="(typeof props.parcelMachine === 'string' ? JSON.parse(props.parcelMachine).zip : props.parcelMachine.zip)">
                                    {{ typeof props.parcelMachine === 'string' ? JSON.parse(props.parcelMachine).zip : props.parcelMachine.zip }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button @click="$emit('close')" 
                            class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm hover:text-ex-success dark:hover:text-dark-ex-success transition-colors">
                        {{ t('transaction.deliveryAddressPopup.changeParcelMachine') }}
                    </button>
                </div>
            </div>

            <!-- Address Selection (only show if no parcel machine) -->
            <div v-else>
                <!-- Tab Navigation - Only show if current user is the buyer -->
                <div v-if="props.isCurrentUserBuyer" class="flex gap-4 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-1">
                    <button 
                        class="flex-1 py-3 rounded-xl text-center font-medium transition-all"
                        :class="activeTab === 'new' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white dark:text-dark-ex-black3' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                        @click="activeTab = 'new'"
                    >
                        {{ t('transaction.deliveryAddressPopup.new_address') }}
                    </button>
                    <button 
                        class="flex-1 py-3 rounded-xl text-center font-medium transition-all"
                        :class="activeTab === 'saved' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white dark:text-dark-ex-black3' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                        @click="activeTab = 'saved'"
                    >
                        {{ t('transaction.deliveryAddressPopup.saved_address') }}
                    </button>
                </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="flex justify-center items-center py-10">
                <div class="w-8 h-8 border-4 border-ex-success dark:border-dark-ex-success border-t-transparent dark:border-t-transparent rounded-full animate-spin"></div>
            </div>

            <!-- New Address Tab - Only if current user is the buyer -->
            <div v-else-if="props.isCurrentUserBuyer && activeTab === 'new'" class="space-y-4">
                <form @submit.prevent="handleNewAddressSubmit" class="space-y-4">
                    <TextInput
                        v-model="form.title"
                        type="text"
                        :placeholder="t('transaction.deliveryAddressPopup.title_placeholder')"
                        icon="Document-3"
                        :label="t('transaction.deliveryAddressPopup.title_label')"
                        :error="errors.title"
                        required
                        @update:modelValue="clearFieldError('title')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.recipient"
                        type="text"
                        :placeholder="t('transaction.deliveryAddressPopup.recipient_full_name_placeholder')"
                        icon="Profile-3"
                        :label="t('transaction.deliveryAddressPopup.recipient_full_name_label')"
                        :error="errors.recipient"
                        required
                        @update:modelValue="clearFieldError('recipient')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.phone"
                        type="tel"
                        :placeholder="t('transaction.deliveryAddressPopup.recipient_mobile_number_placeholder')"
                        icon="Call-3"
                        :label="t('transaction.deliveryAddressPopup.recipient_mobile_number_label')"
                        :error="errors.phone"
                        required
                        @update:modelValue="clearFieldError('phone')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <Dropdown
                        v-model="form.country"
                        :options="countries"
                        :placeholder="t('transaction.deliveryAddressPopup.country_placeholder')"
                        icon="Location-3"
                        :label="t('transaction.deliveryAddressPopup.country_label')"
                        :error="errors.country"
                        required
                        @update:modelValue="clearFieldError('country')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.state"
                        type="text"
                        :placeholder="t('transaction.deliveryAddressPopup.state_placeholder')"
                        icon="Location-3"
                        :label="t('transaction.deliveryAddressPopup.state_label')"
                        :error="errors.state"
                        required
                        @update:modelValue="clearFieldError('state')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.city"
                        type="text"
                        :placeholder="t('transaction.deliveryAddressPopup.city_placeholder')"
                        icon="Location-3"
                        :label="t('transaction.deliveryAddressPopup.city_label')"
                        :error="errors.city"
                        required
                        @update:modelValue="clearFieldError('city')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.zipCode"
                        type="text"
                        :placeholder="t('transaction.deliveryAddressPopup.zip_code_placeholder')"
                        icon="Location-3"
                        :label="t('transaction.deliveryAddressPopup.zip_code_label')"
                        :error="errors.zipCode"
                        required
                        @update:modelValue="clearFieldError('zipCode')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <TextInput
                        v-model="form.street_line"
                        type="text"
                        :placeholder="t('transaction.deliveryAddressPopup.street_line_placeholder')"
                        icon="Location-3"
                        :label="t('transaction.deliveryAddressPopup.street_line_label')"
                        :error="errors.street_line"
                        required
                        @update:modelValue="clearFieldError('street_line')"
                        class="bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                    />

                    <button 
                        type="submit"
                        class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 mt-6"
                        :disabled="isLoading"
                    >
                        {{ isLoading ? t('transaction.deliveryAddressPopup.creating') : t('transaction.deliveryAddressPopup.create_and_select') }}
                    </button>
                </form>
            </div>

            <!-- Address List - Always show buyer addresses -->
            <div v-else-if="(props.isCurrentUserBuyer && activeTab === 'saved') || !props.isCurrentUserBuyer" class="space-y-4 mt-4">
                <div v-if="addresses.length === 0" class="text-center py-10">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5 mb-4">
                        <Icon name="Location-3" size="4xl" />
                    </div>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ props.isCurrentUserBuyer ? t('transaction.deliveryAddressPopup.no_saved_addresses_found') : t('transaction.deliveryAddressPopup.no_buyer_addresses_found') }}
                    </p>
                </div>

                <div v-else class="space-y-3">
                    <div v-for="address in addresses" :key="address.id"
                        class="bg-ex-gray1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border-2 transition-all"
                        :class="{ 
                            'border-ex-success dark:border-dark-ex-success': selectedAddress?.id === address.id,
                            'border-ex-error dark:border-dark-ex-error': showAddressValidationError && selectedAddress?.id !== address.id,
                            'border-ex-gray2 dark:border-dark-ex-gray2': !showAddressValidationError && selectedAddress?.id !== address.id
                        }"
                        @click="selectedAddress = address; showAddressValidationError = false;"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 flex items-center justify-center"
                                :class="selectedAddress?.id === address.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-black1 dark:text-dark-ex-gray3'"
                            >
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                            <div>
                                <div class="font-medium text-ex-black1 dark:text-dark-ex-black3">{{ address.title }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ address.recipient }}</div>
                                <!-- Only show full address details if current user is the buyer -->
                                <div v-if="props.isCurrentUserBuyer" class="text-xs text-ex-gray4 dark:text-dark-ex-gray4">
                                    {{ address.street_line }}, {{ address.city }}, {{ address.state }}
                                </div>
                            </div>
                        </div>
                        <!-- <div v-if="props.isCurrentUserBuyer" class="text-ex-black3 dark:text-dark-ex-black3">
                            <Icon name="more-square" size="xl" />
                        </div> -->
                    </div>
                </div>
            </div>
            </div>
        </div>

        <!-- Action Button -->
        <button 
            v-if="!(props.isCurrentUserBuyer && activeTab === 'new')"
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="(!props.parcelMachine && !selectedAddress) || isLoading"
        >
            {{ t('transaction.deliveryAddressPopup.done') }}
        </button>
    </BaseModal>
</template>