<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Icon from '@/Components/Icon.vue';
import { useCsrfToken } from '@/composables/useCsrfToken';
import { useLanguageLoader } from '@/composables/useLanguageLoader';

const { getValidCsrfToken } = useCsrfToken();

// Props from controller
const props = defineProps({
    languages: {
        type: Object,
        required: true
    }
});

// Language handling
const langFiles = ref(null);
const currentLanguage = ref('en');
const isLoading = ref(true);

// Build languages object for loader
let languages = {};
props.languages.forEach((language) => {
    languages[language.key] = {
        name: language.name,
        active: language.active
    };
});

const getLang = () => {
    if (!langFiles.value || !langFiles.value[currentLanguage.value]) {
        return langFiles.value?.['en']?.reportIssue || {};
    }
    return langFiles.value[currentLanguage.value]?.reportIssue || {};
};

const t = ref(getLang());

watch(currentLanguage, () => {
    if (typeof window !== 'undefined') {
        localStorage.setItem('language', currentLanguage.value);
    }
    t.value = getLang();
});

onMounted(async () => {
    // Get language from localStorage (synced with Landing page)
    if (typeof window !== 'undefined') {
        currentLanguage.value = localStorage.getItem('language') || 'en';
    }
    
    // Load translations
    const data = await useLanguageLoader(languages);
    langFiles.value = data;
    t.value = getLang();
    isLoading.value = false;
});

// Form data
const form = ref({
    name: '',
    email: '',
    problem_text: '',
    how_to_replicate: '',
});

const fileInput = ref(null);
const dragOver = ref(false);
const previewFiles = ref([]);
const isSubmitting = ref(false);
const errors = ref({});
const successMessage = ref('');

const allowedTypes = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx'];
const maxFileSize = 10 * 1024 * 1024; // 10MB
const maxFiles = 5;

const isValidFile = (file) => {
    const extension = file.name.split('.').pop().toLowerCase();
    return allowedExtensions.includes(extension) && file.size <= maxFileSize;
};

const handleFileSelect = (event) => {
    const selectedFiles = Array.from(event.target.files || []);
    addFiles(selectedFiles);
};

const handleDrop = (event) => {
    event.preventDefault();
    dragOver.value = false;
    const droppedFiles = Array.from(event.dataTransfer.files || []);
    addFiles(droppedFiles);
};

const handleDragOver = (event) => {
    event.preventDefault();
    dragOver.value = true;
};

const handleDragLeave = () => {
    dragOver.value = false;
};

const addFiles = (newFiles) => {
    const validFiles = newFiles.filter(file => {
        if (!isValidFile(file)) {
            return false;
        }
        // Check if already added
        const exists = previewFiles.value.some(f => f.name === file.name && f.size === file.size);
        return !exists;
    });

    const remainingSlots = maxFiles - previewFiles.value.length;
    const filesToAdd = validFiles.slice(0, remainingSlots);

    filesToAdd.forEach(file => {
        const preview = {
            file,
            name: file.name,
            size: file.size,
            type: file.type,
            preview: null
        };

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.preview = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        previewFiles.value.push(preview);
    });
};

const removeFile = (index) => {
    previewFiles.value.splice(index, 1);
};

const formatFileSize = (bytes) => {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};

const getFileIcon = (type) => {
    if (type.startsWith('image/')) return 'Image';
    if (type.includes('pdf')) return 'Document';
    if (type.includes('word') || type.includes('document')) return 'Document';
    return 'Document';
};

const resetForm = () => {
    form.value = {
        name: '',
        email: '',
        problem_text: '',
        how_to_replicate: '',
    };
    previewFiles.value = [];
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const submit = async () => {
    try {
        isSubmitting.value = true;
        errors.value = {};
        successMessage.value = '';

        // Get valid CSRF token
        const csrfToken = await getValidCsrfToken();
        if (!csrfToken) {
            console.error('CSRF token not found');
            errors.value = { error: t.value.csrfError || 'Security token not found. Please refresh the page.' };
            isSubmitting.value = false;
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('name', form.value.name);
        formData.append('email', form.value.email);
        formData.append('problem_text', form.value.problem_text);
        formData.append('how_to_replicate', form.value.how_to_replicate || '');
        formData.append('_token', csrfToken);

        // Append files
        previewFiles.value.forEach((fileObj, index) => {
            formData.append(`files[${index}]`, fileObj.file);
        });

        // Make AJAX request
        const response = await fetch(route('report-problem.store'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData
        });

        if (response.ok) {
            // Success
            successMessage.value = t.value.successMessage || 'Your issue report has been submitted successfully. We will review it and get back to you.';
            resetForm();
        } else if (response.status === 422) {
            // Validation errors
            const data = await response.json();
            errors.value = data.errors || {};
        } else if (response.status === 429) {
            // Rate limited
            errors.value = { error: t.value.rateLimitError || 'Too many requests. Please wait a moment and try again.' };
        } else {
            // Other errors
            console.error('Submission failed:', response.status);
            errors.value = { error: t.value.errorMessage || 'An error occurred while submitting your report. Please try again.' };
        }
    } catch (error) {
        console.error('Submission error:', error);
        errors.value = { error: t.value.errorMessage || 'An error occurred while submitting your report. Please try again.' };
    } finally {
        isSubmitting.value = false;
    }
};
</script>


<template>
    <PublicLayout :compact="true">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                    {{ t.pageTitle || 'Report an Issue' }}
                </h1>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5">
                    {{ t.pageDescription || 'Help us improve by reporting issues you encounter. We\'ll review your report and get back to you.' }}
                </p>
            </div>

            <!-- Success Message -->
            <div v-if="successMessage" class="mb-6 bg-ex-success/10 border border-ex-success rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <Icon name="Check" size="xl" class="text-ex-success" />
                    <p class="text-ex-success font-medium">{{ successMessage }}</p>
                </div>
            </div>

            <!-- Error Message -->
            <div v-if="errors?.error" class="mb-6 bg-ex-error/10 border border-ex-error rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <Icon name="Close" size="xl" class="text-ex-error" />
                    <p class="text-ex-error font-medium">{{ errors.error }}</p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-ex-white dark:bg-dark-ex-white rounded-2xl p-6 shadow-lg">
                <!-- Name -->
                <div class="mb-5">
                    <label class="block text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm mb-2">
                        {{ t.nameLabel || 'Name' }} <span class="text-ex-error">{{ t.required || '*' }}</span>
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        :placeholder="t.namePlaceholder || 'Your name'"
                        class="w-full px-4 py-3 border-2 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 focus:outline-none focus:ring-2 focus:ring-ex-success focus:border-ex-success transition-all"
                        :class="{ 'border-ex-error focus:ring-ex-error focus:border-ex-error': errors.name }"
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-ex-error">{{ Array.isArray(errors.name) ? errors.name[0] : errors.name }}</p>
                </div>

                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm mb-2">
                        {{ t.emailLabel || 'Email Address' }} <span class="text-ex-error">{{ t.required || '*' }}</span>
                    </label>
                    <input
                        v-model="form.email"
                        type="email"
                        :placeholder="t.emailPlaceholder || 'your.email@example.com'"
                        class="w-full px-4 py-3 border-2 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 focus:outline-none focus:ring-2 focus:ring-ex-success focus:border-ex-success transition-all"
                        :class="{ 'border-ex-error focus:ring-ex-error focus:border-ex-error': errors.email }"
                    />
                    <p v-if="errors.email" class="mt-1 text-sm text-ex-error">{{ Array.isArray(errors.email) ? errors.email[0] : errors.email }}</p>
                </div>

                <!-- Issue Description -->
                <div class="mb-5">
                    <label class="block text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm mb-2">
                        {{ t.issueDescriptionLabel || 'Issue Description' }} <span class="text-ex-error">{{ t.required || '*' }}</span>
                    </label>
                    <textarea
                        v-model="form.problem_text"
                        rows="4"
                        :placeholder="t.issueDescriptionPlaceholder || 'Clearly describe the issue, including what happened, when it occurred, and how it relates to SafePocket. Incomplete or inaccurate reports may delay review.'"
                        class="w-full px-4 py-3 border-2 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 focus:outline-none focus:ring-2 focus:ring-ex-success focus:border-ex-success transition-all resize-none"
                        :class="{ 'border-ex-error focus:ring-ex-error focus:border-ex-error': errors.problem_text }"
                    ></textarea>
                    <p v-if="errors.problem_text" class="mt-1 text-sm text-ex-error">{{ Array.isArray(errors.problem_text) ? errors.problem_text[0] : errors.problem_text }}</p>
                </div>

                <!-- Steps to Reproduce (Optional) -->
                <div class="mb-5">
                    <label class="block text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm mb-2">
                        {{ t.stepsToReproduceLabel || 'Steps to Reproduce' }} <span class="text-ex-gray5">({{ t.optional || 'Optional' }})</span>
                    </label>
                    <textarea
                        v-model="form.how_to_replicate"
                        rows="3"
                        :placeholder="t.stepsToReproducePlaceholder || 'If applicable, list the steps that led to the issue (e.g., actions taken, pages visited, or actions attempted).'"
                        class="w-full px-4 py-3 border-2 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 focus:outline-none focus:ring-2 focus:ring-ex-success focus:border-ex-success transition-all resize-none"
                    ></textarea>
                </div>

                <!-- Supporting Evidence (Optional) -->
                <div class="mb-6">
                    <label class="block text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm mb-2">
                        {{ t.supportingEvidenceLabel || 'Supporting Evidence' }} <span class="text-ex-gray5">({{ t.optional || 'Optional' }})</span>
                    </label>
                    <p class="text-sm text-ex-gray5 dark:text-dark-ex-gray5 mb-3">
                        {{ t.supportingEvidenceDescription || 'Upload relevant files such as screenshots, photos, documents, or shipping records that support your report. Max 5 files, up to 10MB each. Accepted formats: PDF, JPG, PNG, GIF, DOC, DOCX.' }}
                    </p>

                    <!-- Drag & Drop Zone -->
                    <div
                        @dragover="handleDragOver"
                        @dragleave="handleDragLeave"
                        @drop="handleDrop"
                        @click="fileInput?.click()"
                        class="border-2 border-dashed rounded-xl p-6 text-center cursor-pointer transition-all"
                        :class="[
                            dragOver 
                                ? 'border-ex-success bg-ex-success/5' 
                                : 'border-ex-gray3 dark:border-dark-ex-gray3 hover:border-ex-success hover:bg-ex-success/5',
                            previewFiles.length >= maxFiles ? 'opacity-50 cursor-not-allowed' : ''
                        ]"
                    >
                        <input
                            ref="fileInput"
                            type="file"
                            multiple
                            :accept="allowedExtensions.map(e => '.' + e).join(',')"
                            @change="handleFileSelect"
                            class="hidden"
                            :disabled="previewFiles.length >= maxFiles"
                        />
                        <Icon name="Upload" size="3xl" class="text-ex-gray4 dark:text-dark-ex-gray4 mx-auto mb-2" />
                        <p class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                            {{ t.dragDropText || 'Drag files here or click to browse' }}
                        </p>
                        <p class="text-sm text-ex-gray5 dark:text-dark-ex-gray5 mt-1">
                            {{ previewFiles.length }}/{{ maxFiles }} {{ t.filesSelected || 'files selected' }}
                        </p>
                    </div>

                    <!-- File Previews -->
                    <div v-if="previewFiles.length > 0" class="mt-4 space-y-3">
                        <div 
                            v-for="(file, index) in previewFiles" 
                            :key="index"
                            class="flex items-center gap-3 bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-3"
                        >
                            <!-- Preview/Icon -->
                            <div class="flex-shrink-0 w-12 h-12 rounded-lg overflow-hidden bg-ex-gray2 dark:bg-dark-ex-gray2 flex items-center justify-center">
                                <img 
                                    v-if="file.preview" 
                                    :src="file.preview" 
                                    class="w-full h-full object-cover"
                                />
                                <Icon v-else :name="getFileIcon(file.type)" size="2xl" class="text-ex-gray5" />
                            </div>
                            
                            <!-- File Info -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black1 truncate">
                                    {{ file.name }}
                                </p>
                                <p class="text-xs text-ex-gray5 dark:text-dark-ex-gray5">
                                    {{ formatFileSize(file.size) }}
                                </p>
                            </div>
                            
                            <!-- Remove Button -->
                            <button
                                type="button"
                                @click="removeFile(index)"
                                class="flex-shrink-0 p-2 hover:bg-ex-error/10 rounded-lg transition-colors"
                            >
                                <Icon name="Close" size="lg" class="text-ex-error" />
                            </button>
                        </div>
                    </div>

                    <!-- File Errors -->
                    <p v-if="errors.files" class="mt-2 text-sm text-ex-error">{{ Array.isArray(errors.files) ? errors.files[0] : errors.files }}</p>
                    <template v-for="(error, key) in errors" :key="key">
                        <p v-if="String(key).startsWith('files.')" class="mt-1 text-sm text-ex-error">{{ Array.isArray(error) ? error[0] : error }}</p>
                    </template>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="w-full py-4 bg-ex-success hover:bg-ex-success/90 text-white font-semibold rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                >
                    <Icon v-if="isSubmitting" name="Loading-3" size="xl" class="animate-spin" />
                    <Icon v-else name="Send" size="xl" />
                    {{ isSubmitting ? (t.submitting || 'Submitting...') : (t.submitButton || 'Submit Report') }}
                </button>
            </form>

            <!-- Disclaimer -->
            <div class="text-center text-sm text-ex-gray5 dark:text-dark-ex-gray5 mt-6 space-y-2">
                <p>
                    {{ t.disclaimerLine1 || 'By submitting this report, you confirm that the information provided is accurate to the best of your knowledge.' }}
                </p>
                <p>
                    {{ t.disclaimerLine2 || 'Submitting false or misleading information may result in account restrictions or further action.' }}
                </p>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
/* Custom scrollbar for file list */
.space-y-3::-webkit-scrollbar {
    width: 4px;
}

.space-y-3::-webkit-scrollbar-track {
    background: transparent;
}

.space-y-3::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

.dark .space-y-3::-webkit-scrollbar-thumb {
    background: #475569;
}
</style>
