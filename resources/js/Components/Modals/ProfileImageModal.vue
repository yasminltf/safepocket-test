<script setup>
import { ref, watch, onMounted } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialImage: {
        type: String,
        default: ''
    },
    isLoading: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'upload']);

const selectedFile = ref(null);
const previewImage = ref(props.initialImage || '/images/default-avatar.png');
const dragActive = ref(false);
const fileInputRef = ref(null);

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        validateAndProcessFile(file);
    }
};

const validateAndProcessFile = (file) => {
    // Check file type
    if (!file.type.includes('image/')) {
        emit('error', t('profile.profileImageModal.invalidImageType'));
        return;
    }
    
    // Check file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        emit('error', t('profile.profileImageModal.imageTooLarge'));
        return;
    }
    
    selectedFile.value = file;
    
    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
        previewImage.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

const handleDragOver = (e) => {
    e.preventDefault();
    dragActive.value = true;
};

const handleDragLeave = () => {
    dragActive.value = false;
};

const handleDrop = (e) => {
    e.preventDefault();
    dragActive.value = false;
    
    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        validateAndProcessFile(e.dataTransfer.files[0]);
    }
};

const triggerFileInput = () => {
    fileInputRef.value.click();
};

const uploadImage = () => {
    if (selectedFile.value) {
        emit('upload', selectedFile.value);
    }
};

// Reset when modal is closed
watch(() => props.show, (newVal) => {
    if (!newVal) {
        selectedFile.value = null;
        previewImage.value = props.initialImage || '/images/default-avatar.png';
    }
});
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="t('profile.profileImageModal.title')" 
        @update:show="$emit('update:show', $event)"
    >
        <div class="text-ex-black1 dark:text-dark-ex-black1 mb-6">
            {{ t('profile.profileImageModal.description') }}
        </div>

        <!-- Image Preview -->
        <div class="flex justify-center mb-6">
            <div class="relative w-32 h-32 rounded-full overflow-hidden bg-ex-gray1 dark:bg-dark-ex-gray1">
                <img 
                    :src="previewImage" 
                    alt="Profile Preview" 
                    class="w-full h-full object-cover"
                />
            </div>
        </div>

        <!-- Drag & Drop Area -->
        <div 
            @dragover="handleDragOver"
            @dragleave="handleDragLeave"
            @drop="handleDrop"
            @click="triggerFileInput"
            class="border-2 border-dashed rounded-xl p-6 text-center cursor-pointer transition-all"
            :class="[
                dragActive 
                    ? 'border-ex-success bg-ex-success bg-opacity-5' 
                    : 'border-ex-gray3 dark:border-dark-ex-gray3 hover:border-ex-success dark:hover:border-ex-success'
            ]"
        >
            <input 
                ref="fileInputRef"
                type="file" 
                class="hidden" 
                accept="image/*" 
                @change="handleFileChange" 
            />
            
            <div class="flex justify-center mb-3">
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Upload-3" size="3xl" />
                </div>
            </div>
            
            <div class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm mb-1">
                {{ t('profile.profileImageModal.dragAndDrop') }}
            </div>
            <div class="text-ex-info dark:text-ex-info text-sm font-medium">
                {{ t('profile.profileImageModal.browseFiles') }}
            </div>
            
            <div class="mt-2 text-ex-gray4 dark:text-dark-ex-gray4 text-xs">
                {{ t('profile.profileImageModal.maxSize') }}
            </div>
        </div>

        <!-- Upload Button -->
        <button 
            @click="uploadImage"
            :disabled="!selectedFile || isLoading"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
            :class="{ 'opacity-70 cursor-not-allowed': !selectedFile || isLoading }"
        >
            <div v-if="isLoading" class="animate-spin">
                <Icon name="Loading-3" size="xl" />
            </div>
            <div v-else>
                <Icon name="Upload-3" size="xl" />
            </div>
            {{ t('profile.profileImageModal.uploadButton') }}
        </button>
    </BaseModal>
</template> 