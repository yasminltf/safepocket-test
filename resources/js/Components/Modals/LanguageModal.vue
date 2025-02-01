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
    { code: 'ru', name: 'Russian' }
];

const handleLanguageSelect = (langCode) => {
    emit('select', langCode);
};

const version = 'V23.8.2/2023';
</script>

<template>
    <BaseModal :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">Language</h2>
                <button @click="$emit('update:show', false)" class="text-ex-gray4">
                    <Icon name="close" size="xl" />
                </button>
            </div>

            <p class="text-ex-gray4 mb-6">Please Select Your Language.</p>

            <div class="space-y-6">
                <div v-for="lang in languages" 
                    :key="lang.code"
                    class="flex items-center justify-between cursor-pointer"
                    @click="handleLanguageSelect(lang.code)">
                    <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ lang.name }}</span>
                    <div v-if="currentLanguage === lang.code" class="text-ex-success">
                        <Icon name="verify" size="xl" />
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