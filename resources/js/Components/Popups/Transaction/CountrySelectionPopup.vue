<script setup>
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    countries: {
        type: Array,
        default: () => []
    },
    initialCountry: {
        type: [String, Number],
        default: null
    }
});

const emit = defineEmits(['close', 'save']);

const selectedCountry = ref(null);
const searchQuery = ref('');

// Computed properties
const filteredCountries = computed(() => {
    if (!searchQuery.value) {
        return props.countries;
    }
    
    const query = searchQuery.value.toLowerCase();
    return props.countries.filter(country => 
        country.label.toLowerCase().includes(query)
    );
});

const selectedCountryName = computed(() => {
    if (!selectedCountry.value) return '';
    const country = props.countries.find(c => c.value === selectedCountry.value);
    return country ? country.label : '';
});

// Methods
const selectCountry = (countryValue) => {
    selectedCountry.value = countryValue;
};

const save = () => {
    if (selectedCountry.value) {
        emit('save', { country: selectedCountry.value });
        emit('close');
    }
};

const clearSearch = () => {
    searchQuery.value = '';
};

// Watch for prop changes
watch(() => props.show, (newValue) => {
    if (newValue) {
        // Reset search when opening
        searchQuery.value = '';
        // Set initial selection
        selectedCountry.value = props.initialCountry;
    }
});

// Watch for initialCountry changes
watch(() => props.initialCountry, (newValue) => {
    if (props.show) {
        selectedCountry.value = newValue;
    }
});
</script>

<template>
    <BaseModal
        :show="show"
        :title="t('transaction.shippingPopup.selectBuyerCountry')"
        :subtitle="t('transaction.shippingPopup.selectBuyerCountryDescription')"
        @update:show="$emit('close')"
        :biggerHeight="true"
    >
        <div class="space-y-4 pb-6">
            <!-- Search Input -->
            <div class="relative">
                <Icon name="Search" size="lg" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-ex-gray4 dark:text-dark-ex-gray5" />
                <input
                    v-model="searchQuery"
                    type="text"
                    :placeholder="t('transaction.shippingPopup.searchCountryPlaceholder')"
                    class="w-full pl-10 pr-10 py-3 bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl text-ex-black1 dark:text-dark-ex-black1 placeholder-ex-gray4 dark:placeholder-dark-ex-gray5 focus:outline-none focus:border-ex-success dark:focus:border-dark-ex-success"
                />
                <button
                    v-if="searchQuery"
                    @click="clearSearch"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-ex-gray4 dark:text-dark-ex-gray5 hover:text-ex-error dark:hover:text-dark-ex-error"
                >
                    <Icon name="close" size="lg" />
                </button>
            </div>

            <!-- No Results -->
            <div v-if="filteredCountries.length === 0" class="text-center py-10">
                <div class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                    <Icon name="Location-3" size="4xl" />
                </div>
                <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                    {{ t('transaction.shippingPopup.noCountriesFound') }}
                </p>
            </div>

            <!-- Countries List -->
            <div v-else class="space-y-2 overflow-y-auto">
                <div
                    v-for="country in filteredCountries"
                    :key="country.value"
                    class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border-2 transition-all"
                    :class="{
                        'border-ex-success dark:border-dark-ex-success': selectedCountry === country.value,
                        'border-ex-gray2 dark:border-dark-ex-gray2 hover:border-ex-gray3 dark:hover:border-dark-ex-gray3': selectedCountry !== country.value
                    }"
                    @click="selectCountry(country.value)"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 flex items-center justify-center"
                            :class="selectedCountry === country.value ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                        >
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ country.label }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fixed Action Button -->
        <div class="sticky bottom-0 left-0 right-0 p-4 bg-white dark:bg-dark-ex-white border-t border-ex-gray2 dark:border-dark-ex-gray2 z-10">
            <button
                @click="save"
                class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 flex items-center justify-center text-lg"
                :disabled="!selectedCountry"
                :class="{ 'opacity-50 cursor-not-allowed': !selectedCountry }"
            >
                {{ t('transaction.shippingPopup.done') }}
            </button>
        </div>
    </BaseModal>
</template>
