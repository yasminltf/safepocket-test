<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';
import { ref, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    title: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    },
    confirmText: {
        type: String,
        required: true
    },
    reportProblemText: {
        type: String,
        required: true
    },
    uploadFileText: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['close', 'confirm', 'report-problem', 'upload-file']);

const selectedFile = ref(null);
const previewUrl = ref(null);

const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file');
            return;
        }
        
        // Validate file size (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB');
            return;
        }
        
        selectedFile.value = file;
        
        // Create preview URL
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value);
        }
        previewUrl.value = URL.createObjectURL(file);
    }
};

const handleConfirm = () => {
    emit('confirm', selectedFile.value);
};

const handleReportProblem = () => {
    emit('report-problem');
};

const handleUploadFile = () => {
    document.getElementById('file-input').click();
};

// Clean up preview URL when component unmounts or popup closes
watch(() => props.show, (newShow) => {
    if (!newShow) {
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value);
            previewUrl.value = null;
        }
        selectedFile.value = null;
    }
});
</script>

<template>
    <BasePopup
        :show="show"
        :title="title"
        @close="emit('close')"
    >
        <div class="flex flex-col gap-6">
            <p class="text-ex-black dark:text-dark-ex-black text-center">{{ message }}</p>
            
            <!-- Hidden file input -->
            <input
                id="file-input"
                type="file"
                accept="image/*"
                class="hidden"
                @change="handleFileSelect"
            />
            
            <!-- Image preview -->
            <div v-if="previewUrl" class="flex flex-col gap-2">
                <div class="text-sm text-ex-gray4 dark:text-dark-ex-gray5 text-center">
                    Selected image:
                </div>
                <div class="flex justify-center">
                    <img 
                        :src="previewUrl" 
                        alt="Preview" 
                        class="max-w-full max-h-48 rounded-lg object-cover"
                    />
                </div>
            </div>
            
            <div class="flex flex-col gap-4">
                <button
                    @click="handleConfirm"
                    class="w-full px-6 py-3 rounded-xl bg-ex-warning dark:bg-dark-ex-warning text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ confirmText }}
                </button>
                
                <button
                    @click="handleReportProblem"
                    class="w-full px-6 py-3 rounded-xl bg-ex-black1 dark:bg-dark-ex-gray1 text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ reportProblemText }}
                </button>
                
                <button
                    @click="handleUploadFile"
                    class="w-full px-6 py-3 rounded-xl border border-ex-gray4 dark:border-dark-ex-gray5 text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-medium transition-colors hover:bg-ex-black1 dark:hover:bg-dark-ex-gray1"
                >
                    <div class="flex items-center justify-center gap-2">
                        <Icon name="upload" size="lg" />
                        <span>{{ uploadFileText }}</span>
                    </div>
                </button>
            </div>
        </div>
    </BasePopup>
</template> 