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

// Find Estonia as default (should always be ID 1 based on seeder)
const estoniaCountry = props.countries.find(country => country.name === 'Estonia') || props.countries[0];

const save = () => {
    emit('save', {
        residency_country_id: selectedCountry.value
    });
    emit('update:show', false);
};

// Select a specific country
const selectCountry = (countryId) => {
    selectedCountry.value = countryId;
};

// Auto-select Estonia when modal opens if no country is selected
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

            <!-- Country Options -->
            <button 
                v-for="country in countries"
                :key="country.id"
                @click="selectCountry(country.id)"
                :class="[
                    'w-full dark:bg-dark-ex-white bg-ex-white rounded-xl p-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-2',
                    selectedCountry === country.id ? 'border-ex-success' : 'border-transparent'
                ]">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Location" size="xl" />
                    </div>
                    <span :class="[
                        'font-medium',
                        selectedCountry === country.id ? 'text-ex-success' : 'text-ex-black1 dark:text-dark-ex-black1'
                    ]">
                        {{ country.name }}
                    </span>
                </div>
                <div v-if="selectedCountry === country.id" class="w-6 h-6 rounded-full text-ex-success flex items-center justify-center">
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
