<script setup>
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    currentLanguage: {
        type: String,
        default: 'en'
    },
    languages: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['update:show', 'select']);

const handleLanguageSelect = (langCode) => {
    emit('select', langCode);
};

const version = 'V23.8.2/2023';
</script>

<template>
    <BaseModal :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6">
            <div class="space-y-6">
                <div v-for="(lang, langKey) in languages" :key="langKey"
                    class="flex items-center justify-between cursor-pointer dark:bg-dark-ex-white bg-ex-white border-b dark:border-ex-black2 border-ex-gray-3 p-1"
                    @click="handleLanguageSelect(langKey)">
                    <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ lang.name }}</span>
                    <div :class="currentLanguage === langKey ? 'bg-ex-success' : 'bg-ex-gray-2'" class="h-5 w-5 p-2 border-2 border-ex-gray-2 rounded-full">
                    </div>
                </div>
            </div>

            <!-- Version -->
            <div class="text-center text-ex-gray4 text-sm mt-8">
                {{ version }}
            </div>
        </div>
    </BaseModal>
</template>
