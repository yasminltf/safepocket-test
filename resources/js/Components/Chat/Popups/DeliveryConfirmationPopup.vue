<script setup>
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { ref, watch } from 'vue';

const props = defineProps({
    show: { type: Boolean, required: true },
    title: { type: String, required: true },
    message: { type: String, required: true },
    confirmText: { type: String, required: true },
    reportProblemText: { type: String, required: true },
    uploadFileText: { type: String, required: true }
});

const isLoading = ref(false);

const emit = defineEmits(['close', 'confirm', 'report-problem', 'upload-file']);

// Expose isLoading to parent component
defineExpose({
    isLoading
});

const selectedFile = ref(null);
const previewUrl = ref(null);
const fileInputRef = ref(null);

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
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value);
        }
        previewUrl.value = URL.createObjectURL(file);
    }
};

const handleConfirm = async () => {
    console.log('Confirm button clicked, emitting confirm event with file:', selectedFile.value);
    isLoading.value = true;
    emit('confirm', selectedFile.value);
};

const handleReportProblem = () => {
    emit('report-problem');
};

const handleUploadFile = () => {
    if (fileInputRef.value) {
        fileInputRef.value.click();
    }
};

watch(() => props.show, (newShow) => {
    if (!newShow) {
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value);
            previewUrl.value = null;
        }
        selectedFile.value = null;
        isLoading.value = false;
    }
});
</script>

<template>
  <BaseModal 
    :show="show" 
    :title="title"
    @update:show="$emit('close')"
  >
    <div class="space-y-6">
      <!-- Message -->
      <div class="text-ex-black1 dark:text-dark-ex-black1 text-sm leading-relaxed whitespace-pre-line">
        {{ message }}
      </div>
      
      <!-- Upload File -->
      <div>
        <input
          ref="fileInputRef"
          type="file"
          accept="image/*"
          class="hidden"
          @change="handleFileSelect"
        />
        <button
          @click="handleUploadFile"
          class="flex items-center gap-2 border border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black1 px-4 py-3 rounded-xl w-full justify-start hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 transition-colors"
        >
          <div class="flex items-center justify-center w-6 h-6 mr-2">
            <Icon name="Upload" size="md" />
          </div>
          <span class="text-base font-medium">{{ uploadFileText }}</span>
        </button>
        <div v-if="previewUrl" class="flex flex-col gap-2 mt-3">
          <div class="flex justify-center">
            <img 
              :src="previewUrl" 
              alt="Preview" 
              class="max-w-full max-h-40 rounded-lg object-cover"
            />
          </div>
        </div>
      </div>
      
      <!-- Action Buttons -->
      <div class="flex gap-3">
        <button
          @click="handleConfirm"
          :disabled="isLoading"
          class="flex-1 px-4 py-3 rounded-xl bg-ex-success text-white font-semibold text-base transition-colors hover:bg-opacity-90 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="isLoading" class="flex items-center justify-center gap-2">
            <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
            {{ $t('common.loading') }}
          </span>
          <span v-else>{{ confirmText }}</span>
        </button>
        <button
          @click="handleReportProblem"
          class="flex-1 px-4 py-3 rounded-xl border border-ex-error text-ex-error font-semibold text-base bg-transparent hover:bg-ex-error hover:text-white transition-colors"
        >
          {{ reportProblemText }}
        </button>
      </div>
    </div>
  </BaseModal>
</template> 