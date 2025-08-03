<script setup>
import { ref, watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from './BaseModal.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';
import ToastService from '@/Services/ToastService';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    countries: {
        type: Array,
        default: () => []
    },
    initialData: {
        type: Object,
        default: () => ({})
    },
    addresses: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:show', 'submit']);

const isLoading = ref(false);
const selectedImages = ref([]);
const imagePreviewUrls = ref([]);
const showAddressSelection = ref(false);
const selectedAddress = ref(null);
const userAddresses = ref([]);

const form = ref({
    street_line: props.initialData?.street_line || '',
    city: props.initialData?.city || '',
    state: props.initialData?.state || '',
    zip: props.initialData?.zip || '',
    country_id: props.initialData?.country_id || '',
});

// Load user addresses on mount
onMounted(async () => {
    await loadUserAddresses();
});

// Load user addresses
const loadUserAddresses = async () => {
    try {
        const response = await axios.get('/api/addresses');
        userAddresses.value = response.data.addresses || [];
    } catch (error) {
        console.error('Error loading addresses:', error);
        userAddresses.value = props.addresses || [];
    }
};

// Watch for prop changes
watch(() => props.initialData, (newData) => {
    if (newData) {
        form.value = {
            street_line: newData.street_line || '',
            city: newData.city || '',
            state: newData.state || '',
            zip: newData.zip || '',
            country_id: newData.country_id || '',
        };
    }
}, { immediate: true });

// Watch for addresses prop changes
watch(() => props.addresses, (newAddresses) => {
    if (newAddresses && newAddresses.length > 0) {
        userAddresses.value = newAddresses;
    }
}, { immediate: true });

// Select an existing address and prefill the form
const selectExistingAddress = (address) => {
    selectedAddress.value = address;
    form.value = {
        street_line: address.street_line || '',
        city: address.city || '',
        state: address.state || '',
        zip: address.zip || '',
        country_id: address.country_id || '',
    };
    showAddressSelection.value = false;
};

// Add new address option
const addNewAddress = () => {
    selectedAddress.value = null;
    form.value = {
        street_line: '',
        city: '',
        state: '',
        zip: '',
        country_id: '',
    };
    showAddressSelection.value = false;
};

// Get country name by ID
const getCountryName = (countryId) => {
    const country = props.countries.find(c => c.value === countryId);
    return country ? country.label : '';
};

const handleImageSelection = (event) => {
    const files = Array.from(event.target.files);
    const maxImages = 1;
    
    // Only allow one file to be selected
    if (files.length > 1) {
        ToastService.error(t('level.maxImagesError', { max: maxImages, current: 0 }));
        event.target.value = '';
        return;
    }
    
    // If there's already an image, replace it
    if (selectedImages.value.length > 0) {
        // Revoke existing URL to free memory
        imagePreviewUrls.value.forEach(url => URL.revokeObjectURL(url));
        selectedImages.value = [];
        imagePreviewUrls.value = [];
    }
    
    // Validate file type and size
    const file = files[0];
    if (!file) return;
    
    const isValidType = ['image/jpeg', 'image/png', 'image/jpg'].includes(file.type);
    const isValidSize = file.size <= 5 * 1024 * 1024; // 5MB limit
    
    if (!isValidType) {
        ToastService.error(`${file.name} is not a valid image type. Please use JPG, JPEG, or PNG.`);
        event.target.value = '';
        return;
    }
    
    if (!isValidSize) {
        ToastService.error(`${file.name} is too large. Please use images smaller than 5MB.`);
        event.target.value = '';
        return;
    }
    
    // Set the single valid file
    selectedImages.value = [file];
    imagePreviewUrls.value = [URL.createObjectURL(file)];
    
    // Reset file input
    event.target.value = '';
};

const removeImage = (index) => {
    // Revoke the URL to free memory
    URL.revokeObjectURL(imagePreviewUrls.value[index]);
    
    // Remove from arrays
    selectedImages.value.splice(index, 1);
    imagePreviewUrls.value.splice(index, 1);
    
    // Clear file input to allow re-selection
    const fileInput = document.getElementById('address-images');
    if (fileInput) {
        fileInput.value = '';
    }
};

const openImagePreview = (imageUrl) => {
    // Create a new window/tab to show the full image
    const newWindow = window.open();
    if (newWindow) {
        newWindow.document.write(`
            <html>
                <head>
                    <title>${t('level.imagePreviewTitle')}</title>
                    <style>
                        body { 
                            margin: 0; 
                            padding: 20px; 
                            background: #000; 
                            display: flex; 
                            justify-content: center; 
                            align-items: center; 
                            min-height: 100vh;
                        }
                        img { 
                            max-width: 100%; 
                            max-height: 100vh; 
                            object-fit: contain;
                        }
                    </style>
                </head>
                <body>
                    <img src="${imageUrl}" alt="${t('level.fullSizePreview')}" />
                </body>
            </html>
        `);
        newWindow.document.close();
    }
};

const handleSubmit = async () => {
    if (isLoading.value) return;
    
    // Validation
    if (!form.value.street_line || !form.value.city || !form.value.zip || !form.value.country_id) {
        ToastService.error(t('level.fillRequiredFields'));
        return;
    }
    
    if (selectedImages.value.length === 0) {
        ToastService.error(t('level.uploadOneImage'));
        return;
    }
    
    try {
        isLoading.value = true;
        
        const formData = new FormData();
        formData.append('street_line', form.value.street_line);
        formData.append('city', form.value.city);
        formData.append('state', form.value.state);
        formData.append('zip', form.value.zip);
        formData.append('country_id', form.value.country_id);
        
        // Append images
        selectedImages.value.forEach((file, index) => {
            formData.append(`images[${index}]`, file);
        });
        
        await axios.post('/api/verification-address', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            }
        });
        
        ToastService.success('Address verification submitted successfully');
        emit('submit');
        emit('update:show', false);
        
        // Reset form
        resetForm();
        
    } catch (error) {
        console.error('Error submitting address verification:', error);
        ToastService.error(t('level.submitFailed'));
    } finally {
        isLoading.value = false;
    }
};

const resetForm = () => {
    form.value = {
        street_line: '',
        city: '',
        state: '',
        zip: '',
        country_id: '',
    };
    selectedImages.value = [];
    imagePreviewUrls.value.forEach(url => URL.revokeObjectURL(url));
    imagePreviewUrls.value = [];
    selectedAddress.value = null;
    showAddressSelection.value = false;
    
    const fileInput = document.getElementById('address-images');
    if (fileInput) {
        fileInput.value = '';
    }
};

// Cleanup on unmount
const handleClose = () => {
    resetForm();
    emit('update:show', false);
};
</script>

<template>
    <BaseModal 
        :title="$t('level.addressVerification')" 
        :subtitle="$t('level.addressVerificationDescription')" 
        :show="show" 
        @update:show="handleClose"
        max-width="md"
    >
        <div class="p-6 space-y-6">
            <!-- Address Selection Section -->
            <div v-if="userAddresses.length > 0 && !showAddressSelection" class="space-y-4">
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-ex-gray5 dark:text-dark-ex-gray5 mb-2">
                        {{ $t('level.selectAddressOption') }}
                    </h3>
                    <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray4">
                        {{ $t('level.selectAddressOptionDescription') }}
                    </p>
                </div>
                
                <!-- Use Existing Address Button -->
                <button 
                    @click="showAddressSelection = true"
                    class="w-full p-4 dark:bg-dark-ex-gray1 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center gap-3 hover:border-ex-success dark:hover:border-ex-success transition-colors duration-200"
                >
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                        <Icon name="Location-3" size="xl" />
                    </div>
                    <span class="dark:text-dark-ex-black3 text-ex-black3 font-semibold">{{ $t('level.useExistingAddress') }}</span>
                    <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                </button>
                
                <!-- Add New Address Button -->
                <button 
                    @click="addNewAddress"
                    class="w-full p-4 dark:bg-dark-ex-gray1 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center gap-3 hover:border-ex-success dark:hover:border-ex-success transition-colors duration-200"
                >
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                        <Icon name="add-square" size="xl" />
                    </div>
                    <span class="dark:text-dark-ex-black3 text-ex-black3 font-semibold">{{ $t('level.addNewAddress') }}</span>
                    <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                </button>
            </div>

            <!-- Address Selection Modal -->
            <div v-if="showAddressSelection" class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ $t('level.selectExistingAddress') }}
                    </h3>
                    <button 
                        @click="showAddressSelection = false"
                        class="text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-gray5 dark:hover:text-dark-ex-gray5"
                    >
                        <Icon name="close-square" size="xl" />
                    </button>
                </div>
                
                <!-- Existing Addresses List -->
                <div class="space-y-3 max-h-60 overflow-y-auto">
                    <div 
                        v-for="address in userAddresses" 
                        :key="address.id"
                        @click="selectExistingAddress(address)"
                        class="p-4 dark:bg-dark-ex-gray1 bg-ex-white border border-dark-ex-gray3 rounded-xl cursor-pointer hover:border-ex-success dark:hover:border-ex-success transition-colors duration-200"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                                    <Icon name="Location-3" size="xl" />
                                </div>
                                <div class="space-y-1">
                                    <div class="dark:text-dark-ex-black3 text-ex-black3 font-semibold">{{ address.title || $t('level.deliveryAddress') }}</div>
                                    <div class="dark:text-dark-ex-gray4 text-ex-gray4 text-sm">{{ address.recipient }} | {{ address.phone }}</div>
                                    <div class="dark:text-dark-ex-gray4 text-ex-gray4 text-sm">
                                        {{ address.street_line }}, {{ address.city }}, {{ address.state }}, {{ address.zip }}, {{ getCountryName(address.country_id) }}
                                    </div>
                                </div>
                            </div>
                            <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Form -->
            <form v-if="!showAddressSelection" @submit.prevent="handleSubmit" class="space-y-4">
                <!-- Selected Address Info -->
                <div v-if="selectedAddress" class="p-4 dark:bg-dark-ex-white bg-ex-black1 border border-ex-success rounded-xl">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="text-ex-success">
                            <Icon name="Tick-Square" size="xl" />
                        </div>
                        <span class="text-ex-success font-semibold">{{ $t('level.selectedAddress') }}</span>
                    </div>
                    <div class="text-white text-sm">
                        {{ selectedAddress.title || $t('level.deliveryAddress') }} - {{ selectedAddress.recipient }}
                    </div>
                </div>

                <!-- Address Fields -->
                <TextInput
                    v-model="form.street_line"
                    type="text"
                    :placeholder="$t('address.streetLine')"
                    icon="Location-3"
                    :label="$t('address.streetLine')"
                    :disabled="isLoading"
                    required
                />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <TextInput
                        v-model="form.city"
                        type="text"
                        :placeholder="$t('address.city')"
                        icon="Location-3"
                        :label="$t('address.city')"
                        :disabled="isLoading"
                        required
                    />

                    <TextInput
                        v-model="form.state"
                        type="text"
                        :placeholder="$t('address.state')"
                        icon="Location-3"
                        :label="$t('address.state')"
                        :disabled="isLoading"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <TextInput
                        v-model="form.zip"
                        type="text"
                        :placeholder="$t('address.zipCode')"
                        icon="Location-3"
                        :label="$t('address.zipCode')"
                        :disabled="isLoading"
                        required
                    />

                    <Dropdown
                        v-model="form.country_id"
                        :options="countries"
                        :placeholder="$t('address.country')"
                        icon="Location-3"
                        :label="$t('address.country')"
                        :disabled="isLoading"
                        required
                    />
                </div>

                <!-- Image Upload Section -->
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ $t('level.addressVerificationImages') }} <span class="text-ex-error dark:text-dark-ex-error">*</span>
                    </label>
                    <p class="text-xs text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ $t('level.addressVerificationImagesDescription') }}
                    </p>
                    
                    <!-- File Input -->
                    <div class="relative">
                        <input
                            id="address-images"
                            type="file"
                            accept="image/jpeg,image/png,image/jpg"
                            @change="handleImageSelection"
                            :disabled="isLoading || selectedImages.length >= 1"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        />
                        <div class="border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl p-6 text-center hover:border-ex-success dark:hover:border-ex-success transition-colors duration-200"
                             :class="{ 
                                'opacity-50 cursor-not-allowed': isLoading || selectedImages.length >= 1,
                                'border-ex-success dark:border-ex-success': selectedImages.length > 0 && selectedImages.length < 1
                             }">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray4 mb-2">
                                <Icon name="Image-2" size="2xl" class="mx-auto" />
                            </div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">
                                <span v-if="selectedImages.length >= 1">{{ t('level.imageSelected') }}</span>
                                <span v-else>{{ $t('level.clickToUploadImages') }}</span>
                            </p>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-xs mt-1">
                                <span v-if="selectedImages.length < 1">
                                    {{ t('level.singleImageInfo') }}
                                </span>
                                <span v-else>
                                    {{ t('level.imageSlotFilled') }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Image Previews -->
                    <div v-if="imagePreviewUrls.length > 0" class="space-y-4">
                        <h4 class="text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5">
                            {{ t('level.selectedImage') }}
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div v-for="(url, index) in imagePreviewUrls" :key="index" class="relative group">
                                <div class="aspect-video bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-lg overflow-hidden">
                                    <img 
                                        :src="url" 
                                        :alt="`Preview ${index + 1}`" 
                                        class="w-full h-full object-contain cursor-pointer hover:scale-105 transition-transform duration-200" 
                                        @click="openImagePreview(url)"
                                    />
                                </div>
                                <button
                                    type="button"
                                    @click="removeImage(index)"
                                    :disabled="isLoading"
                                    class="absolute -top-2 -right-2 w-8 h-8 bg-ex-danger text-white rounded-full flex items-center justify-center text-sm hover:bg-opacity-80 transition-colors duration-200 shadow-lg opacity-0 group-hover:opacity-100"
                                >
                                    ×
                                </button>
                                <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                                    {{ t('level.addressDocument') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit"
                    :disabled="isLoading"
                    :class="{ 'opacity-50 cursor-not-allowed': isLoading }"
                    class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold mt-6 flex items-center justify-center gap-2"
                >
                    <div v-if="isLoading" class="animate-spin">
                        <Icon name="Loading-3" size="lg" />
                    </div>
                    {{ isLoading ? $t('common.loading') : $t('level.submitForVerification') }}
                </button>

                <p class="text-xs text-ex-gray4 dark:text-dark-ex-gray4 text-center">
                    {{ $t('level.addressVerificationNote') }}
                </p>
            </form>
        </div>
    </BaseModal>
</template> 