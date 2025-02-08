<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['update:show', 'save']);

const description = ref('');
const files = ref([]);

const save = () => {
    emit('save', { 
        description: description.value,
        files: files.value
    });
    emit('update:show', false);
};

const handleFileUpload = (event) => {
    const uploadedFiles = Array.from(event.target.files);
    files.value = uploadedFiles;
};
</script>

<template>
    <BaseModal 
        :show="show" 
        title="Description & File"
        subtitle="Please Specify The Product Category Type."
        @update:show="$emit('update:show', $event)"
    >
        <div class="space-y-6">
            <div class="bg-ex-black1 dark:bg-dark-ex-gray1 rounded-2xl p-4 border border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-2 mb-2">
                    <Icon name="Edit" size="xl" class="text-ex-gray5 dark:text-dark-ex-gray5" />
                    <span class="text-ex-gray5 dark:text-dark-ex-gray5">Description</span>
                </div>
                <textarea
                    v-model="description"
                    rows="4"
                    class="w-full bg-transparent text-white resize-none focus:outline-none"
                    placeholder="Add a description..."
                ></textarea>
            </div>

            <div class="bg-ex-black1 dark:bg-dark-ex-gray1 rounded-2xl p-4 border border-ex-gray2 dark:border-dark-ex-gray2">
                <label class="flex items-center justify-center gap-2 cursor-pointer">
                    <Icon name="Upload" size="xl" class="text-ex-gray5 dark:text-dark-ex-gray5" />
                    <span class="text-ex-gray5 dark:text-dark-ex-gray5">Upload File</span>
                    <input 
                        type="file" 
                        multiple 
                        class="hidden" 
                        @change="handleFileUpload"
                    />
                </label>
            </div>

            <div v-if="files.length > 0" class="space-y-2">
                <div v-for="(file, index) in files" :key="index"
                    class="bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-2 flex items-center justify-between"
                >
                    <span class="text-white truncate">{{ file.name }}</span>
                    <button @click="files.splice(index, 1)" class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Close" size="lg" />
                    </button>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
        >
            Done
        </button>
    </BaseModal>
</template> 