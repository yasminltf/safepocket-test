<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            nationality_id: null
        })
    },
    nationalities: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:show', 'save']);

const selectedNationality = ref(props.initialData.nationality_id);
const searchQuery = ref('');

const filteredNationalities = ref(props.nationalities);

watch(searchQuery, (newQuery) => {
    if (newQuery) {
        filteredNationalities.value = props.nationalities.filter(nationality => 
            nationality.name.toLowerCase().includes(newQuery.toLowerCase())
        );
    } else {
        filteredNationalities.value = props.nationalities;
    }
});

const save = () => {
    emit('save', {
        nationality_id: selectedNationality.value
    });
    emit('update:show', false);
};

watch(() => props.show, (newShow) => {
    if (newShow) {
        searchQuery.value = '';
        filteredNationalities.value = props.nationalities;
    }
});
</script>

<template>
    <BaseModal :show="show" :title="$t('profile.nationalityModal.title')" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <!-- Search Input -->
            <div class="relative">
                <input
                    v-model="searchQuery"
                    type="text"
                    :placeholder="$t('profile.nationalityModal.searchPlaceholder')"
                    class="w-full p-3 border border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl bg-ex-gray1 dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1"
                />
                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <Icon name="Search-3" size="lg" />
                </div>
            </div>

            <!-- Nationality List -->
            <div class="max-h-64 overflow-y-auto space-y-2">
                <button 
                    v-for="nationality in filteredNationalities" 
                    :key="nationality.id"
                    @click="selectedNationality = nationality.id"
                    class="w-full dark:bg-dark-ex-white bg-ex-white rounded-xl p-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                    :class="{ 'border-2 border-ex-success': selectedNationality === nationality.id }">
                    <span
                        :class="{ 'text-ex-success': selectedNationality === nationality.id, 'dark:text-dark-ex-black3 text-ex-black3': selectedNationality !== nationality.id }">
                        {{ nationality.name }}
                    </span>
                    <div v-if="selectedNationality === nationality.id"
                        class="w-6 h-6 rounded-full text-ex-success flex items-center justify-center">
                        <Icon name="tick" size="sm" class="text-black" />
                    </div>
                </button>
            </div>

            <!-- No results message -->
            <div v-if="filteredNationalities.length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
                {{ $t('profile.nationalityModal.noResults') }}
            </div>
        </div>

        <button @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
            :disabled="!selectedNationality">
            <Icon name="Tick-Square-3" size="xl" />
            {{ $t('common.save') }}
        </button>
    </BaseModal>
</template>
