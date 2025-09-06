<template>
    <BaseModal :show="show" @close="$emit('close')" :title="$t('transaction.create.service.description')">
        <div class="space-y-6">
            <!-- Service Description -->
            <div>
                <label class="block text-sm font-medium text-ex-black1 dark:text-dark-ex-black1 mb-2">
                    {{ $t('transaction.create.service.description') }}
                </label>
                <textarea
                    v-model="formData.description"
                    rows="6"
                    class="w-full p-3 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl bg-ex-white dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 focus:border-ex-success focus:ring-1 focus:ring-ex-success resize-none"
                    :placeholder="$t('transaction.create.service.descriptionPlaceholder')"
                ></textarea>
                <p class="text-xs text-ex-gray5 dark:text-dark-ex-gray5 mt-1">
                    {{ $t('transaction.create.service.descriptionRequired') }}
                </p>
            </div>

            <!-- File Upload -->
            <div>
                <label class="block text-sm font-medium text-ex-black1 dark:text-dark-ex-black1 mb-2">
                    {{ $t('transaction.create.service.attachFiles') }}
                </label>
                <div class="border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl p-6 text-center hover:border-ex-success transition-colors">
                    <input
                        ref="fileInput"
                        type="file"
                        multiple
                        accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif"
                        class="hidden"
                        @change="handleFileSelect"
                    />
                    <div v-if="formData.files.length === 0">
                        <Icon name="upload" size="2xl" class="text-ex-gray4 dark:text-dark-ex-gray4 mx-auto mb-2" />
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.create.service.filesOptional') }}
                        </p>
                        <button
                            @click="$refs.fileInput.click()"
                            class="mt-2 text-ex-success hover:text-ex-success/80 font-medium"
                        >
                            {{ $t('transaction.create.service.chooseFiles') }}
                        </button>
                    </div>
                    <div v-else>
                        <div class="space-y-2">
                            <div v-for="(file, index) in formData.files" :key="index" class="flex items-center justify-between bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-lg p-2">
                                <div class="flex items-center gap-2">
                                    <Icon name="document" size="lg" class="text-ex-gray5" />
                                    <span class="text-sm text-ex-black1 dark:text-dark-ex-black1">{{ file.name }}</span>
                                    <span class="text-xs text-ex-gray5">({{ formatFileSize(file.size) }})</span>
                                </div>
                                <button
                                    @click="removeFile(index)"
                                    class="text-ex-error hover:text-ex-error/80"
                                >
                                    <Icon name="close" size="sm" />
                                </button>
                            </div>
                        </div>
                        <button
                            @click="$refs.fileInput.click()"
                            class="mt-2 text-ex-success hover:text-ex-success/80 font-medium text-sm"
                        >
                            {{ $t('transaction.create.service.addMoreFiles') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-3 pt-4">
                <button
                    @click="$emit('close')"
                    class="flex-1 py-3 px-4 border border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 rounded-xl hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray2 transition-colors"
                >
                    {{ $t('common.cancel') }}
                </button>
                <button
                    @click="handleSave"
                    :disabled="!formData.description"
                    class="flex-1 py-3 px-4 bg-ex-success text-white rounded-xl hover:bg-ex-success/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ $t('common.save') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template>

<script setup>
import { ref, watch } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    initialData: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['close', 'save']);

const formData = ref({
    description: '',
    files: []
});

// Watch for show prop changes to reset form
watch(() => props.show, (newValue) => {
    if (newValue) {
        formData.value = {
            description: props.initialData?.description || '',
            files: props.initialData?.files || []
        };
    }
});

const handleFileSelect = (event) => {
    const files = Array.from(event.target.files);
    formData.value.files = [...formData.value.files, ...files];
    
    // Clear the input so the same file can be selected again
    event.target.value = '';
};

const removeFile = (index) => {
    formData.value.files.splice(index, 1);
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const handleSave = () => {
    if (formData.value.description) {
        emit('save', {
            description: formData.value.description,
            files: formData.value.files
        });
        emit('close');
    }
};
</script>
