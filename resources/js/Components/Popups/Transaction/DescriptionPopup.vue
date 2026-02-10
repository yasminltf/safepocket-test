<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['close', 'save']);

const description = ref(props.initialData?.description || '');
const files = ref(props.initialData?.files || []);
const filePreviews = ref({});

const getExistingFileUrl = (filePath) => {
    if (!filePath) return null;
    const fileName = filePath.split('/').pop();
    try {
        return route('transaction.files.get', encodeURIComponent(fileName));
    } catch (_) {
        return `/api/transaction-files/${encodeURIComponent(filePath)}`;
    }
};

// Watch for show prop changes to reset state
watch(() => props.show, (newValue) => {
    if (newValue) {
        description.value = props.initialData?.description || '';
        files.value = props.initialData?.files || [];
        filePreviews.value = {};
        
        // Generate previews for existing files
        files.value.forEach((file, index) => {
            if (file.mime_type && file.mime_type.startsWith('image/')) {
                // For existing image files, try to get preview from server
                if (file.path) {
                    // Create a preview URL for existing images
                    filePreviews.value[index] = getExistingFileUrl(file.path);
                } else {
                    // Fallback to placeholder
                    filePreviews.value[index] = null;
                }
            } else {
                filePreviews.value[index] = getFileIcon(file.mime_type || 'application/octet-stream');
            }
        });
    }
});

const handleFileUpload = (event) => {
    const newFiles = Array.from(event.target.files);
    
    // Generate previews for new files
    newFiles.forEach((file, index) => {
        const fileIndex = files.value.length + index;
        
        if (file.type.startsWith('image/')) {
            // Create preview for images
            const reader = new FileReader();
            reader.onload = (e) => {
                filePreviews.value[fileIndex] = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            // Set icon for non-image files
            filePreviews.value[fileIndex] = getFileIcon(file.type);
        }
    });
    
    files.value = [...files.value, ...newFiles];
    
    // Clear the input
    event.target.value = '';
};

const removeFile = (index) => {
    files.value = files.value.filter((_, i) => i !== index);
    
    // Rebuild previews object with new indices
    const newPreviews = {};
    files.value.forEach((file, newIndex) => {
        if (file.type && file.type.startsWith('image/')) {
            // For new files (File objects)
            const reader = new FileReader();
            reader.onload = (e) => {
                newPreviews[newIndex] = e.target.result;
            };
            reader.readAsDataURL(file);
        } else if (file.mime_type && file.mime_type.startsWith('image/')) {
            // For existing files (metadata)
            if (file.path) {
                newPreviews[newIndex] = getExistingFileUrl(file.path);
            } else {
                newPreviews[newIndex] = null;
            }
        } else {
            // For non-image files
            newPreviews[newIndex] = getFileIcon(file.type || file.mime_type || 'application/octet-stream');
        }
    });
    filePreviews.value = newPreviews;
};

const getFileIcon = (fileType) => {
    if (fileType.includes('pdf')) return 'Document';
    if (fileType.includes('word') || fileType.includes('document')) return 'Document';
    if (fileType.includes('excel') || fileType.includes('spreadsheet')) return 'Document';
    if (fileType.includes('powerpoint') || fileType.includes('presentation')) return 'Document';
    if (fileType.includes('text')) return 'Document';
    return 'Document';
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const save = () => {
    emit('save', {
        description: description.value,
        files: files.value
    });
    emit('close');
};

const openFilePicker = () => {
    // Create a hidden file input and trigger it
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.multiple = true;
    fileInput.accept = 'image/*,.pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx';
    fileInput.style.display = 'none';
    
    fileInput.addEventListener('change', (event) => {
        handleFileUpload(event);
        // Clean up the temporary input
        document.body.removeChild(fileInput);
    });
    
    document.body.appendChild(fileInput);
    fileInput.click();
};
</script>

<template>
    <BaseModal :show="show" :title="$t('transaction.create.delivery.description')" :subtitle="$t('transaction.create.delivery.descriptionDescription')"
        @update:show="$emit('close')">
        <div class="space-y-6 mt-2">
            <TextInput v-model="description" type="textarea" placeholder="Add description here..." rows="4"
                icon="Edit-Square-3" label="Description"
                class="w-full bg-ex-gray1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl" />

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="flex-1 flex items-center justify-center rounded-xl bg-ex-gray1 dark:bg-dark-ex-white p-4 border border-ex-gray3 dark:border-dark-ex-gray3">
                    <label class="cursor-pointer w-full">
                        <input type="file" multiple class="hidden" @change="handleFileUpload"
                            accept="image/*,.pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx">
                        <div class="flex items-center w-full gap-2 text-ex-black1 dark:text-dark-ex-black4">
                            <Icon name="Upload-3" size="2xl" />
                            <span>{{ $t('transaction.create.delivery.uploadFiles') }}</span>
                        </div>
                    </label>
                    </div>
                </div>

                <!-- File List with Previews -->
                <div v-if="files.length > 0" class="space-y-3">
                    <div class="text-sm font-medium text-ex-black3 dark:text-dark-ex-black3 mb-2">
                        {{ $t('transaction.create.delivery.uploadedFiles') }} ({{ files.length }})
                    </div>
                    
                    <div v-for="(file, index) in files" :key="index"
                        class="bg-ex-gray1 dark:bg-dark-ex-white rounded-3xl p-4 border border-ex-gray2 dark:border-dark-ex-gray2">
                        
                        <!-- Image Preview -->
                        <div v-if="(file.type && file.type.startsWith('image/')) || (file.mime_type && file.mime_type.startsWith('image/'))" class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-ex-black2 dark:bg-dark-ex-gray2 border border-ex-black1 dark:border-dark-ex-gray2">
                                        <img 
                                            v-if="filePreviews[index]" 
                                            :src="filePreviews[index]" 
                                            :alt="file.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <div v-else class="w-full h-full flex items-center justify-center">
                                            <Icon name="Image" size="xl" class="text-ex-gray5 dark:text-dark-ex-gray5" />
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-medium text-ex-black1 dark:text-dark-ex-black3">{{ file.name }}</div>
                                        <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                            {{ formatFileSize(file.size) }}
                                        </div>
                                    </div>
                                </div>
                                <button 
                                    @click="removeFile(index)" 
                                    class="p-2 rounded-lg text-ex-gray4 hover:text-ex-error hover:bg-ex-error/10 transition-all duration-200 flex-shrink-0"
                                    :title="$t('transaction.create.delivery.removeFile')"
                                >
                                    <Icon name="image-remove" size="xl" />
                                </button>
                            </div>
                        </div>
                        
                        <!-- Document Preview -->
                        <div v-else class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-ex-black2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center">
                                    <Icon :name="filePreviews[index] || 'Document'" size="xl" />
                            </div>
                            <div>
                                    <div class="font-medium text-white dark:text-dark-ex-black3">{{ file.name }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                        {{ formatFileSize(file.size) }}
                                    </div>
                                </div>
                            </div>
                            <button 
                                @click="removeFile(index)" 
                                class="p-2 rounded-lg text-ex-gray4 hover:text-ex-error hover:bg-ex-error/10 transition-all duration-200 flex-shrink-0"
                                :title="$t('transaction.create.delivery.removeFile')"
                            >
                                <Icon name="image-remove" size="xl" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- No Files Message -->
                <div v-else class="text-center py-8">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5 mb-4">
                        <Icon @click="openFilePicker" name="Upload-3" size="4xl" />
                    </div>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5">
                        {{ $t('transaction.create.delivery.noFilesUploaded') }}
                    </p>
                </div>
            </div>
        </div>

        <button @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg">
            Done
        </button>
    </BaseModal>
</template>
