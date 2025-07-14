<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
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

const emit = defineEmits(['close', 'confirm', 'report-problem', 'upload-file']);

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

const handleConfirm = () => {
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
    }
});
</script>

<template>
  <BasePopup :show="show" :title="null" @close="emit('close')">
    <div class="bg-dark-ex-gray1 rounded-2xl p-6 w-full max-w-[350px] mx-auto relative flex flex-col gap-5">
      <!-- Title and Close -->
      <div class="flex items-center justify-between mb-2">
        <div class="text-lg font-bold text-white">{{ title }}</div>
        <button @click="emit('close')" class="ml-2 p-1 rounded-full hover:bg-ex-gray2 transition-colors">
          <div class="text-white"><Icon name="close" size="md" /></div>
        </button>
      </div>
      <!-- Message -->
      <div class="text-white text-sm leading-relaxed whitespace-pre-line">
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
          class="flex items-center gap-2 border border-ex-gray4 text-white px-4 py-2 rounded-xl w-full justify-start"
        >
          <div class="flex items-center justify-center w-7 h-7 mr-2">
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
      <hr class="border-ex-gray4 opacity-30 my-2" />
      <!-- Action Buttons -->
      <div class="flex gap-3 mt-2">
        <button
          @click="handleConfirm"
          class="flex-1 px-4 py-2 rounded-xl bg-ex-success text-white font-semibold text-base transition-colors hover:bg-opacity-90"
        >
          {{ confirmText }}
        </button>
        <button
          @click="handleReportProblem"
          class="flex-1 px-4 py-2 rounded-xl border border-ex-error text-ex-error font-semibold text-base bg-transparent hover:bg-ex-error hover:text-white transition-colors"
        >
          {{ reportProblemText }}
        </button>
      </div>
    </div>
  </BasePopup>
</template> 