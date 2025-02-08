<script setup>
import { ref } from 'vue';
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['close', 'save']);

const description = ref(props.initialData?.description || '');
const files = ref(props.initialData?.files || []);

const handleFileUpload = (event) => {
    const newFiles = Array.from(event.target.files);
    files.value = [...files.value, ...newFiles];
};

const removeFile = (index) => {
    files.value = files.value.filter((_, i) => i !== index);
};

const save = () => {
    emit('save', {
        description: description.value,
        files: files.value
    });
    emit('close');
};
</script>

<template>
    <BasePopup 
        :show="show" 
        title="Description & Files"
        subtitle="Please Add Description & Files."
        @close="$emit('close')"
        :floating="false"
    >
        <div class="space-y-6">
            <p class="text-ex-gray5 dark:text-dark-ex-gray5 mb-4">Please Add Description & Files.</p>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5">Description</label>
                <TextInput
                    v-model="description"
                    type="textarea"
                    placeholder="Add description here..."
                    rows="4"
                    class="w-full bg-ex-black1 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl"
                />
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5">Files</label>
                    <label class="cursor-pointer">
                        <input 
                            type="file" 
                            multiple 
                            class="hidden" 
                            @change="handleFileUpload"
                            accept="image/*,.pdf,.doc,.docx"
                        >
                        <div class="flex items-center gap-2 text-ex-success dark:text-dark-ex-success">
                            <Icon name="Add-Square" size="2xl" />
                            <span>Add Files</span>
                        </div>
                    </label>
                </div>

                <div class="space-y-3">
                    <div v-for="(file, index) in files" :key="index"
                        class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between border border-ex-gray2 dark:border-dark-ex-gray2"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-ex-black2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray5 p-0.5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center">
                                <Icon name="Document" size="2xl" />
                            </div>
                            <div>
                                <div class="font-medium text-white">{{ file.name }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                    {{ (file.size / 1024).toFixed(2) }} KB
                                </div>
                            </div>
                        </div>
                        <button @click="removeFile(index)" class="text-ex-gray4 hover:text-ex-gray3">
                            <Icon name="Trash" size="2xl" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
        >
            Done
        </button>
    </BasePopup>
</template> 