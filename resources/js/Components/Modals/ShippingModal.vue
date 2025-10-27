<script setup>
import { ref, computed, reactive } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { router } from '@inertiajs/vue3';
import { useToast } from '../../composables/useToast.js';
import axios from 'axios';
import TextInput from '../TextInput.vue';

const { t } = useI18n();
const { showToast } = useToast();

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
            showToast(t('shipping.fileTooLarge'), 'error');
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

const submitShipping = async () => {
    if (!canSubmit.value || isSubmitting.value) return;

    isSubmitting.value = true;

    try {
        const formData = new FormData();
        formData.append('trackingCode', form.trackingCode);
        formData.append('website', form.website);
        formData.append('description', form.description);
        formData.append('receipt', form.receipt);

        const response = await axios.post(`/api/transactions/${props.transaction.reference_code}/ship`, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            }
        });

        if (response.data.success) {
            showToast(t('shipping.shippingDetailsSubmitted'), 'success');
            emit('shipped', response.data.transaction);
            emit('close');
            
            // Reset form
            form.trackingCode = '';
            form.website = '';
            form.description = '';
            removeFile();
        } else {
            showToast(response.data.message || t('shipping.errorSubmittingShipping'), 'error');
        }
    } catch (error) {
        console.error('Shipping submission error:', error);
        
        if (error.response?.data?.message) {
            showToast(error.response.data.message, 'error');
        } else if (error.response?.data?.errors) {
            // Handle validation errors
            const firstError = Object.values(error.response.data.errors)[0][0];
            showToast(firstError, 'error');
        } else {
            showToast(t('shipping.errorSubmittingShipping'), 'error');
        }
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <BaseModal 
        :show="show" 
        @close="$emit('close')"
        :title="$t('shipping.details')"
        :showCloseButton="true"
    >
        <div class="space-y-6 mt-2">
            <TextInput
                    v-model="form.trackingCode"
                :label="$t('shipping.trackingCode')"
                    :placeholder="$t('shipping.trackingCode')"
                icon="barcode"
                :required="true"
                />

            <TextInput
                    v-model="form.website"
                :label="$t('shipping.website')"
                    :placeholder="$t('shipping.website')"
                icon="global"
                />

            <TextInput
                    v-model="form.description"
                :label="$t('shipping.description')"
                    :placeholder="$t('shipping.description')"
                type="textarea"
                icon="message-text"
                :rows="4"
            />

            <!-- Upload Receipt -->
            <div>
                <label class="block dark:text-ex-white text-ex-black1 text-sm font-medium mb-4">
                    {{ $t('shipping.pleaseUploadPostalReceipt') }}
                    <span class="text-ex-error dark:text-dark-ex-error text-xl">*</span>
                </label>
                
                <!-- Upload Button -->
                <div class="mb-4">
                    <label class="cursor-pointer inline-flex items-center px-6 py-3 bg-ex-gray-dark border border-ex-gray-dark rounded-lg dark:text-ex-white text-ex-black1 hover:bg-ex-gray-dark/80 transition-colors">
                        <div class="mr-2">
                            <Icon name="Upload" />
                        </div>
                        {{ $t('shipping.uploadFile') }}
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
                <div v-if="form.receipt" class="flex items-center gap-3 p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-lg border border-ex-gray3 dark:border-dark-ex-gray4">
                    <!-- Thumbnail Preview -->
                    <div class="flex-shrink-0">
                        <img
                            :src="form.receiptPreview"
                            :alt="$t('shipping.postalReceipt')"
                            class="w-16 h-16 object-cover rounded-lg border border-ex-gray3 dark:border-dark-ex-gray4"
                        />
                    </div>
                    
                    <!-- File Info -->
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black1 truncate">
                            {{ form.receipt.name }}
                        </p>
                        <p class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                            {{ (form.receipt.size / 1024).toFixed(2) }} KB
                        </p>
                    </div>
                    
                    <!-- Delete Button -->
                    <button
                        @click="removeFile"
                        class="flex-shrink-0 w-8 h-8 bg-ex-error dark:bg-dark-ex-error rounded-lg flex items-center justify-center hover:bg-red-700 transition-colors"
                    >
                        <div class="text-ex-white">
                            <Icon name="image-remove" />
                        </div>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button
                    @click="submitShipping"
                    :disabled="!canSubmit || isSubmitting"
                    class="w-full py-4 bg-ex-success text-white font-semibold rounded-lg hover:bg-green-700 disabled:bg-ex-gray-dark disabled:cursor-not-allowed transition-colors"
                >
                    <span v-if="isSubmitting">{{ $t('shipping.submitting') }}...</span>
                    <span v-else>{{ $t('shipping.done') }}</span>
                </button>
            </div>
        </div>
    </BaseModal>
</template> 