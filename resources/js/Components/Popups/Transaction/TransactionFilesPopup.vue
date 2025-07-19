<script setup>
import { ref, computed } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    transaction: Object
});

const emit = defineEmits(['close']);

// Parse files from transaction description
const files = computed(() => {
    if (!props.transaction?.product?.description) return [];
    
    try {
        const description = props.transaction.product.description;
        const filesMatch = description.match(/Files: (\[.*\])/);
        
        if (filesMatch) {
            return JSON.parse(filesMatch[1]);
        }
    } catch (error) {
        console.error('Error parsing transaction files:', error);
    }
    
    return [];
});

// Get transaction description without files
const transactionDescription = computed(() => {
    if (!props.transaction?.product?.description) return '';
    
    try {
        const description = props.transaction.product.description;
        // Remove the Files: [...] part from the description
        return description.replace(/\s*Files:\s*\[.*\]\s*$/, '').trim();
    } catch (error) {
        return props.transaction.product.description;
    }
});

const hasFiles = computed(() => files.value.length > 0);
const hasDescription = computed(() => transactionDescription.value.length > 0);

const getFileIcon = (mimeType) => {
    if (mimeType.startsWith('image/')) return 'Image';
    if (mimeType.includes('pdf')) return 'Document';
    if (mimeType.includes('word') || mimeType.includes('document')) return 'Document';
    if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'Document';
    if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'Document';
    if (mimeType.includes('text')) return 'Document';
    return 'Document';
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const downloadFile = async (file) => {
    try {
        // Use the correct API endpoint for downloading files
        const response = await fetch(`/api/transaction-files/${encodeURIComponent(file.path)}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = file.name;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        } else {
            console.error('Failed to download file');
        }
    } catch (error) {
        console.error('Error downloading file:', error);
    }
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="t('transaction.files.title')" 
        :subtitle="t('transaction.files.subtitle')"
        @update:show="$emit('close')"
    >
        <div class="space-y-4">
            <!-- Transaction Description -->
            <div v-if="hasDescription" class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 border border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="text-sm font-medium text-ex-black3 dark:text-dark-ex-black3 mb-2">
                    {{ t('transaction.description') }}
                </div>
                <div class="text-white dark:text-dark-ex-black3">
                    {{ transactionDescription }}
                </div>
            </div>

            <!-- Files List -->
            <div v-if="hasFiles" class="space-y-3">
                <div class="text-sm font-medium text-ex-black3 dark:text-dark-ex-black3 mb-2">
                    {{ t('transaction.files.attachedFiles') }} ({{ files.length }})
                </div>
                
                <div v-for="(file, index) in files" :key="index"
                    class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 border border-ex-gray2 dark:border-dark-ex-gray2">
                    
                    <!-- Image Preview -->
                    <div v-if="file.mime_type && file.mime_type.startsWith('image/')" class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-ex-black2 dark:bg-dark-ex-gray2 border border-ex-black1 dark:border-dark-ex-gray2">
                                    <img 
                                        :src="`/api/transaction-files/${encodeURIComponent(file.path)}`" 
                                        :alt="file.name"
                                        class="w-full h-full object-cover"
                                        @error="$event.target.style.display = 'none'"
                                    />
                                    <div v-if="!file.path" class="w-full h-full flex items-center justify-center">
                                        <Icon name="Image" size="xl" class="text-ex-gray5 dark:text-dark-ex-gray5" />
                                    </div>
                                </div>
                                <div>
                                    <div class="font-medium text-white dark:text-dark-ex-black3">{{ file.name }}</div>
                                    <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                        {{ formatFileSize(file.size) }}
                                    </div>
                                </div>
                            </div>
                            <button @click="downloadFile(file)" class="text-ex-success hover:text-ex-success/80 transition-colors">
                                <Icon name="Download" size="xl" />
                            </button>
                        </div>
                    </div>
                    
                    <!-- Document Preview -->
                    <div v-else class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-ex-black2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center">
                                <Icon :name="getFileIcon(file.mime_type)" size="xl" />
                            </div>
                            <div>
                                <div class="font-medium text-white dark:text-dark-ex-black3">{{ file.name }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                    {{ formatFileSize(file.size) }}
                                </div>
                            </div>
                        </div>
                        <button @click="downloadFile(file)" class="text-ex-success hover:text-ex-success/80 transition-colors">
                            <Icon name="Download" size="xl" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- No Files Message -->
            <div v-else-if="!hasDescription" class="text-center py-8">
                <div class="text-ex-gray5 dark:text-dark-ex-gray5 mb-4">
                    <Icon name="Document" size="4xl" />
                </div>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5">
                    {{ t('transaction.files.noFilesAttached') }}
                </p>
            </div>
        </div>

        <button @click="$emit('close')"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg">
            {{ t('transaction.files.close') }}
        </button>
    </BaseModal>
</template> 