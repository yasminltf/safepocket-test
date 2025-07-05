<script setup>
import { ref, computed, reactive } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { router } from '@inertiajs/vue3';
import { useToast } from '../../composables/useToast.js';
import axios from 'axios';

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

        const response = await axios.post(`/api/transactions/${props.transaction.id}/ship`, formData, {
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
        title="Delivery To Post Office"
        :showCloseButton="true"
    >
        <div class="space-y-6">
            <!-- Tracking Code -->
            <div>
                <label class="block text-white text-sm font-medium mb-2">
                    {{ $t('shipping.trackingCode') }}
                </label>
                <input
                    v-model="form.trackingCode"
                    type="text"
                    :placeholder="$t('shipping.trackingCode')"
                    class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
            </div>

            <!-- Website -->
            <div>
                <label class="block text-white text-sm font-medium mb-2">
                    {{ $t('shipping.website') }}
                </label>
                <input
                    v-model="form.website"
                    type="text"
                    :placeholder="$t('shipping.website')"
                    class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
            </div>

            <!-- Description -->
            <div>
                <label class="block text-white text-sm font-medium mb-2">
                    {{ $t('shipping.description') }}
                </label>
                <textarea
                    v-model="form.description"
                    :placeholder="$t('shipping.description')"
                    rows="4"
                    class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"
                ></textarea>
            </div>

            <!-- Upload Receipt -->
            <div>
                <label class="block text-white text-sm font-medium mb-4">
                    {{ $t('shipping.pleaseUploadPostalReceipt') }}
                </label>
                
                <!-- Upload Button -->
                <div class="mb-4">
                    <label class="cursor-pointer inline-flex items-center px-6 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white hover:bg-gray-700 transition-colors">
                        <div class="w-5 h-5 mr-2">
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
                <div v-if="form.receipt" class="relative">
                    <img
                        :src="form.receiptPreview"
                        :alt="$t('shipping.postalReceipt')"
                        class="w-full max-w-md mx-auto rounded-lg border border-gray-700"
                    />
                    <button
                        @click="removeFile"
                        class="absolute top-2 right-2 w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors"
                    >
                        <div class="w-4 h-4 text-red-300">
                            <Icon name="Trash" />
                        </div>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button
                    @click="submitShipping"
                    :disabled="!canSubmit || isSubmitting"
                    class="w-full py-4 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 disabled:bg-gray-600 disabled:cursor-not-allowed transition-colors"
                >
                    <span v-if="isSubmitting">{{ $t('shipping.submitting') }}...</span>
                    <span v-else>{{ $t('shipping.done') }}</span>
                </button>
            </div>
        </div>
    </BaseModal>
</template> 