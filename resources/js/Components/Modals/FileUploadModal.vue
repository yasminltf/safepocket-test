<template>
    <BaseModal :show="show" :title="$t('chat.fileUpload.title')" @close="handleClose">
        <div class="space-y-6">
            <!-- File Upload Area -->
            <div class="border-2 border-dashed border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg p-6 text-center">
                <input
                    ref="fileInput"
                    type="file"
                    multiple
                    accept=".jpg,.jpeg,.png,.pdf"
                    @change="handleFileSelect"
                    class="hidden"
                />
                
                <div class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                    <Icon name="attachment" size="3xl" />
                </div>
                
                <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black3 mb-2">
                    {{ $t('chat.fileUpload.dropFiles') }}
                </h3>
                
                <p class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                    {{ $t('chat.fileUpload.supportedFormats') }}
                </p>
                
                <button
                    @click="openFileDialog"
                    class="px-6 py-2 bg-ex-success hover:bg-ex-success/80 text-ex-white rounded-lg transition-colors"
                >
                    {{ $t('chat.fileUpload.selectFiles') }}
                </button>
            </div>

            <!-- File Preview List -->
            <div v-if="selectedFiles.length > 0" class="space-y-3">
                <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black3">
                    {{ $t('chat.fileUpload.selectedFiles') }} ({{ selectedFiles.length }})
                </h4>
                
                <div class="max-h-64 overflow-y-auto space-y-3">
                    <div
                        v-for="(file, index) in selectedFiles"
                        :key="index"
                        class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-lg"
                    >
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <!-- File Type Icon -->
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon :name="getFileIcon(file.type)" size="2xl" />
                            </div>
                            
                            <!-- File Info -->
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-ex-black1 dark:text-dark-ex-black3 truncate">
                                    {{ file.name }}
                                </p>
                                <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ formatFileSize(file.size) }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <!-- Preview Button for Images -->
                            <button
                                v-if="isImage(file.type)"
                                @click="previewFile(file, index)"
                                class="p-2 text-ex-info hover:text-ex-info/80 transition-colors"
                            >
                                <Icon name="eye" size="lg" />
                            </button>
                            
                            <!-- Remove Button -->
                            <button
                                @click="removeFile(index)"
                                class="p-2 text-ex-error hover:text-ex-error/80 transition-colors"
                            >
                                <Icon name="image-remove" size="lg" class="text-ex-error dark:text-dark-ex-error" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Progress -->
            <div v-if="isUploading" class="space-y-3 pt-4">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0">
                        <div class="w-6 h-6 bg-ex-success rounded-full flex items-center justify-center">
                            <Icon name="attachment" size="sm" class="text-ex-white" />
                        </div>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black3">
                                {{ $t('chat.fileUpload.uploading') }}
                            </span>
                            <span class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                {{ uploadProgress }}%
                            </span>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="w-full bg-ex-gray2 dark:bg-dark-ex-gray2 rounded-full h-2">
                            <div 
                                class="bg-ex-success h-2 rounded-full transition-all duration-300 ease-out"
                                :style="{ width: uploadProgress + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-4">
                <button
                    @click="handleClose"
                    class="flex-1 px-4 py-2 border-2 border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black3 rounded-lg hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 transition-colors"
                >
                    {{ $t('common.cancel') }}
                </button>
                
                <button
                    @click="handleSend"
                    :disabled="selectedFiles.length === 0 || isUploading"
                    class="flex-1 px-4 py-2 bg-ex-success hover:bg-ex-success/80 disabled:opacity-50 disabled:cursor-not-allowed text-ex-white rounded-lg transition-colors"
                >
                    <span v-if="!isUploading">
                        {{ $t('chat.fileUpload.send') }} ({{ selectedFiles.length }})
                    </span>
                    <span v-else class="flex items-center gap-2">
                        <Icon name="loading" size="sm" class="animate-spin" />
                        {{ $t('chat.fileUpload.uploading') }}
                    </span>
                </button>
            </div>
        </div>

        <!-- Image Preview Modal -->
        <Transition
            enter-active-class="transition-all duration-150 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-all duration-100 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="previewImage"
                class="fixed inset-0 z-50 bg-black bg-opacity-90 flex items-center justify-center p-4"
                @click="closePreview"
            >
                <Transition
                    enter-active-class="transition-all duration-150 ease-out"
                    enter-from-class="scale-75 opacity-0"
                    enter-to-class="scale-100 opacity-100"
                    leave-active-class="transition-all duration-100 ease-in"
                    leave-from-class="scale-100 opacity-100"
                    leave-to-class="scale-75 opacity-0"
                >
                    <div class="relative max-w-4xl max-h-full" @click.stop>
                        <img
                            :src="previewImage"
                            :alt="previewFileName"
                            class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                        />
                        
                        <button
                            @click="closePreview"
                            class="absolute top-4 right-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors"
                        >
                            <Icon name="Close-Square-3" size="lg" />
                        </button>
                        
                        <div class="absolute bottom-4 left-4 right-4 text-center">
                            <p class="text-white bg-black bg-opacity-60 px-4 py-2 rounded-lg backdrop-blur-sm">
                                {{ previewFileName }}
                            </p>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </BaseModal>
</template>

<script setup>
import { ref } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    isUploading: {
        type: Boolean,
        default: false
    },
    uploadProgress: {
        type: Number,
        default: 0
    }
});

const emit = defineEmits(['close', 'send']);

const fileInput = ref(null);
const selectedFiles = ref([]);
const previewImage = ref(null);
const previewFileName = ref('');

const openFileDialog = () => {
    fileInput.value?.click();
};

const handleFileSelect = (event) => {
    const files = Array.from(event.target.files);
    
    // Validate file types
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
    const validFiles = files.filter(file => allowedTypes.includes(file.type));
    
    if (validFiles.length !== files.length) {
        // Show error for invalid files
        console.warn('Some files were not added due to unsupported format');
    }
    
    // Add valid files to selection
    selectedFiles.value = [...selectedFiles.value, ...validFiles];
    
    // Clear input
    event.target.value = '';
};

const removeFile = (index) => {
    selectedFiles.value.splice(index, 1);
};

const getFileIcon = (fileType) => {
    if (fileType.startsWith('image/')) {
        return 'Image';
    } else if (fileType === 'application/pdf') {
        return 'pdf';
    }
    return 'document';
};

const isImage = (fileType) => {
    return fileType.startsWith('image/');
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const previewFile = (file, index) => {
    if (isImage(file.type)) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.value = e.target.result;
            previewFileName.value = file.name;
        };
        reader.readAsDataURL(file);
    }
};

const closePreview = () => {
    previewImage.value = null;
    previewFileName.value = '';
};

const handleClose = () => {
    selectedFiles.value = [];
    closePreview();
    emit('close');
};

const handleSend = () => {
    if (selectedFiles.value.length > 0) {
        emit('send', selectedFiles.value);
        selectedFiles.value = [];
        closePreview();
    }
};
</script> 