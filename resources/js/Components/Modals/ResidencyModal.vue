<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            residency_country_id: null
        })
    },
    countries: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:show', 'save']);

const selectedCountry = ref(props.initialData.residency_country_id);

// Find Estonia in the countries list (should always be ID 1 based on seeder)
const estoniaCountry = props.countries.find(country => country.name === 'Estonia') || props.countries[0];

const save = () => {
    emit('save', {
        residency_country_id: selectedCountry.value
    });
    emit('update:show', false);
};

// Set Estonia as default when modal opens
const selectEstonia = () => {
    selectedCountry.value = estoniaCountry?.id || 1;
};

// Auto-select Estonia when modal opens
if (!selectedCountry.value && estoniaCountry) {
    selectedCountry.value = estoniaCountry.id;
}
</script>

<template>
    <BaseModal :show="show" :title="$t('profile.residencyModal.title')" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <div class="text-center py-2">
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    {{ $t('profile.residencyModal.description') }}
                </p>
            </div>

            <!-- Estonia Option -->
            <button 
                @click="selectEstonia"
                class="w-full dark:bg-dark-ex-white bg-ex-white rounded-xl p-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-2 border-ex-success">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Location" size="xl" />
                    </div>
                    <span class="text-ex-success font-medium">
                        {{ estoniaCountry?.name || 'Estonia' }}
                    </span>
                </div>
                <div class="w-6 h-6 rounded-full text-ex-success flex items-center justify-center">
                    <Icon name="tick" size="sm" class="text-black" />
                </div>
            </button>
        </div>

        <button @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2">
            <Icon name="Tick-Square-3" size="xl" />
            {{ $t('common.save') }}
        </button>
    </BaseModal>
</template>
