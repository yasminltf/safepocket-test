<script setup>
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    currentLanguage: {
        type: String,
        default: 'en'
    }
});

const emit = defineEmits(['update:show', 'select']);

const languages = [
    { code: 'en', name: 'English' },
    { code: 'et', name: 'Estonian' },
    { code: 'ru', name: 'Russian' },
    { code: 'lt', name: 'Lithuanian' },
    { code: 'lv', name: 'Latvian' }
];

const handleLanguageSelect = (langCode) => {
    emit('select', langCode);
};

const version = 'V23.8.2/2023';
</script>

<template>
    <BaseModal :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6">
            <div class="space-y-6">
                <div v-for="lang in languages" :key="lang.code"
                    class="flex items-center justify-between cursor-pointer dark:bg-dark-ex-white bg-ex-white border-b dark:border-ex-black2 border-ex-gray-3 p-1"
                    @click="handleLanguageSelect(lang.code)">
                    <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ lang.name }}</span>
                    <div :class="currentLanguage === lang.code ? 'bg-ex-success' : 'bg-ex-gray-2'" class="h-5 w-5 p-2 border-2 border-ex-gray-2 rounded-full">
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
