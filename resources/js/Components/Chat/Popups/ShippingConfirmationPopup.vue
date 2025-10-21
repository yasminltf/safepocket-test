<script setup>
import { ref, computed, reactive } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useToast } from '@/composables/useToast.js';
import axios from 'axios';

const { t } = useI18n();
const { showSuccess, showError } = useToast();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    transaction: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close', 'shipped']);

const fileInput = ref(null);
const isSubmitting = ref(false);
const showMapModal = ref(false);

const form = reactive({
    trackingCode: '',
    website: '',
    description: '',
    receipt: null,
    receiptPreview: null
});

const canSubmit = computed(() => {
    return form.trackingCode.trim() && form.receipt;
});

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) { // 5MB limit
            showError(t('shipping.fileTooLarge'));
            return;
        }

        form.receipt = file;
        
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            form.receiptPreview = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const removeFile = () => {
    form.receipt = null;
    form.receiptPreview = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

// Get parcel machine from either location in the transaction object
const parcelMachine = computed(() => {
    return props.transaction.parcel_machine || props.transaction.delivery_details?.parcel_machine || null;
});

const openGoogleMaps = () => {
    const pm = parcelMachine.value;
    if (pm && pm.x_coordinate && pm.y_coordinate) {
        const url = `https://www.google.com/maps?q=${pm.y_coordinate},${pm.x_coordinate}`;
        window.open(url, '_blank');
    }
};

const submitShipping = async () => {
    if (!canSubmit.value || isSubmitting.value) return;

    isSubmitting.value = true;

    try {
        const formData = new FormData();
        formData.append('trackingCode', form.trackingCode);
        formData.append('website', form.website);
        formData.append('description', form.description);
        formData.append('receipt', form.receipt);

        const response = await axios.post(`/api/transactions/${props.transaction.reference_code || props.transaction.id}/ship`, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            }
        });

        if (response.data.success) {
            showSuccess(t('shipping.shippingDetailsSubmitted'));
            emit('shipped', response.data.transaction);
            emit('close');
            
            // Reset form
            form.trackingCode = '';
            form.website = '';
            form.description = '';
            removeFile();
        } else {
            showError(response.data.message || t('shipping.errorSubmittingShipping'));
        }
    } catch (error) {
        console.error('Shipping submission error:', error);
        
        if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else if (error.response?.data?.errors) {
            // Handle validation errors
            const firstError = Object.values(error.response.data.errors)[0][0];
            showError(firstError);
        } else {
            showError(t('shipping.errorSubmittingShipping'));
        }
    } finally {
        isSubmitting.value = false;
    }
};

const closeModal = () => {
    // Reset form
    form.trackingCode = '';
    form.website = '';
    form.description = '';
    removeFile();
    emit('close');
};
</script>

<template>
    <BaseModal 
        :show="show" 
        @close="closeModal"
        :title="t('chat.popups.shipping.title')"
        :showCloseButton="true"
    >
        <div class="flex flex-col h-full">
            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto space-y-6 pr-2">
                <!-- Delivery Address Section -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center text-ex-success dark:text-dark-ex-success">
                            <Icon name="Location" size="lg"/>
                        </div>
                        <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                            {{ t('chat.popups.shipping.deliveryAddress') }}
                        </span>
                    </div>

                    <!-- Parcel Machine Information (Priority) -->
                    <div v-if="parcelMachine" class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ t('transaction.parcelMachine') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium text-sm">
                                {{ parcelMachine.name }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ t('transaction.address') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">
                                {{ parcelMachine.address }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ t('transaction.city') }}:</span>
                            <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">
                                {{ parcelMachine.city }}
                            </span>
                        </div>
                        <div class="text-center mt-3">
                            <button 
                                @click="openGoogleMaps"
                                class="text-ex-success dark:text-dark-ex-success text-sm font-medium hover:underline flex items-center justify-center gap-2"
                            >
                                <div class="text-ex-success dark:text-dark-ex-success">
                                    <Icon name="map-gps-navigation-03" size="sm" />
                                </div>
                                {{ t('payment.showOnMap') }}
                            </button>
                        </div>
                    </div>

                <!-- Traditional Address -->
                <div v-else-if="transaction.delivery_details" class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ t('profile.addressDetails.recipient') }}:</span>
                        <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1 text-sm">
                            {{ transaction.delivery_details.recipient_name }}
                        </span>
                    </div>

                    <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3"></div>

                    <div class="text-center">
                        <div class="text-ex-black1 dark:text-dark-ex-black1 font-medium text-sm">
                            {{ transaction.delivery_details.formatted_address }}
                        </div>
                    </div>

                    <div v-if="transaction.delivery_details.shipping_company" class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3"></div>

                    <div v-if="transaction.delivery_details.shipping_company" class="space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ t('chat.steps.shippingCompany') }}:</span>
                            <div class="flex items-center gap-2">
                                <img v-if="transaction.delivery_details.shipping_company.image"
                                     :src="`/storage/${transaction.delivery_details.shipping_company.image}`"
                                     :alt="transaction.delivery_details.shipping_company.name"
                                     class="w-6 h-6 object-contain">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium text-sm">
                                    {{ transaction.delivery_details.shipping_company.name }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fallback to old delivery address -->
                <div v-else-if="transaction.delivery_address" class="text-center">
                    <div class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                        {{ transaction.delivery_address }}
                    </div>
                </div>

                <!-- No Address Available -->
                <div v-else class="text-center py-4">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mb-2">
                        <Icon name="location" size="xl" />
                    </div>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">
                        {{ t('chat.steps.noDeliveryAddress') }}
                    </p>
                </div>
            </div>

            <!-- Divider -->
            <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3"></div>

            <!-- Shipping Details Form -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex items-center justify-center text-ex-success dark:text-dark-ex-success">
                        <Icon name="truck-time" size="lg"/>
                    </div>
                    <span class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                        {{ t('chat.popups.shipping.shippingDetails') }}
                    </span>
                </div>

                <TextInput
                    v-model="form.trackingCode"
                    :label="t('shipping.trackingCode')"
                    :placeholder="t('shipping.trackingCode')"
                    icon="barcode"
                    :required="true"
                />

                <TextInput
                    v-model="form.website"
                    :label="t('shipping.website')"
                    :placeholder="t('shipping.website')"
                    icon="global"
                />

                <TextInput
                    v-model="form.description"
                    :label="t('shipping.description')"
                    :placeholder="t('shipping.description')"
                    type="textarea"
                    icon="message-text"
                    :rows="4"
                />

                <!-- Upload Receipt -->
                <div>
                    <label class="block dark:text-ex-white text-ex-black1 text-sm font-medium mb-4">
                        {{ t('shipping.pleaseUploadPostalReceipt') }}
                        <span class="text-ex-error dark:text-dark-ex-error text-xl">*</span>
                    </label>
                    
                    <!-- Upload Button -->
                    <div class="mb-4">
                        <label class="cursor-pointer inline-flex items-center px-6 py-3 bg-ex-gray2 dark:bg-dark-ex-gray3 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl dark:text-ex-white text-ex-black1 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors">
                            <div class="w-5 h-5 mr-2 dark:text-ex-white text-ex-black1">
                                <Icon name="Upload" />
                            </div>
                            {{ t('shipping.uploadFile') }}
                            <input
                                ref="fileInput"
                                type="file"
                                accept="image/*"
                                @change="handleFileUpload"
                                class="hidden"
                            />
                        </label>
                    </div>

                    <!-- File Preview -->
                    <div v-if="form.receipt" class="relative">
                        <img
                            :src="form.receiptPreview"
                            :alt="t('shipping.postalReceipt')"
                            class="w-full max-w-md mx-auto rounded-lg border border-ex-gray3 dark:border-dark-ex-gray3"
                        />
                        <button
                            @click="removeFile"
                            class="absolute top-2 right-2 w-8 h-8 bg-ex-error dark:bg-dark-ex-error rounded-full flex items-center justify-center text-white hover:bg-opacity-80 transition-colors"
                        >
                            <div class="w-4 h-4 text-ex-white">
                                <Icon name="image-remove" />
                            </div>
                        </button>
                    </div>
                </div>
            </div>
            </div>

            <!-- Fixed Submit Button at Bottom -->
            <div class="sticky bottom-0 left-0 right-0 bg-ex-white dark:bg-dark-ex-black pt-4 mt-4 border-t border-ex-gray3 dark:border-dark-ex-gray3">
                <button
                    @click="submitShipping"
                    :disabled="!canSubmit || isSubmitting"
                    class="w-full py-4 bg-ex-success dark:bg-dark-ex-success text-white font-semibold rounded-xl hover:bg-opacity-90 disabled:bg-ex-gray3 disabled:dark:bg-dark-ex-gray3 disabled:cursor-not-allowed transition-colors"
                >
                    <span v-if="isSubmitting">{{ t('shipping.submitting') }}...</span>
                    <span v-else>{{ t('shipping.done') }}</span>
                </button>
            </div>
        </div>
    </BaseModal>
</template>

