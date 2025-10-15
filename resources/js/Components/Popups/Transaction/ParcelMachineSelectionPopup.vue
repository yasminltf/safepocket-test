<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';
import ToastService from '@/Services/ToastService';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    shippingCompanyId: {
        type: [String, Number],
        required: true
    },
    countryId: {
        type: [String, Number],
        required: true
    },
    initialData: Object
});

const emit = defineEmits(['close', 'save']);

const selectedParcelMachine = ref(null);
const parcelMachines = ref([]);
const groupedMachines = ref({});
const isLoading = ref(false);
const searchQuery = ref('');
const selectedCity = ref(null);

// Computed properties
const filteredMachines = computed(() => {
    let filtered = parcelMachines.value;

    // Filter by search query
    if (searchQuery.value) {
        filtered = filtered.filter(machine => 
            machine.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            machine.address.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            machine.city.toLowerCase().includes(searchQuery.value.toLowerCase())
        );
    }

    // Filter by city
    if (selectedCity.value) {
        filtered = filtered.filter(machine => machine.city === selectedCity.value);
    }

    return filtered;
});

const groupedFilteredMachines = computed(() => {
    return filteredMachines.value.reduce((groups, machine) => {
        const city = machine.city;
        if (!groups[city]) {
            groups[city] = [];
        }
        groups[city].push(machine);
        return groups;
    }, {});
});

const cities = computed(() => {
    const uniqueCities = [...new Set(parcelMachines.value.map(machine => machine.city))];
    return uniqueCities.sort();
});

// Methods
const fetchParcelMachines = async () => {
    if (!props.shippingCompanyId || !props.countryId) return;

    try {
        isLoading.value = true;
        const response = await axios.get('/api/shipping/parcel-machines', {
            params: {
                shipping_company_id: props.shippingCompanyId,
                country_id: props.countryId
            }
        });

        parcelMachines.value = response.data.parcel_machines || [];
        
        // Reset filters when new data is loaded
        searchQuery.value = '';
        selectedCity.value = null;
    } catch (error) {
        console.error('Error fetching parcel machines:', error);
        ToastService.error('Failed to load parcel machines');
        parcelMachines.value = [];
    } finally {
        isLoading.value = false;
    }
};

const selectParcelMachine = (machine) => {
    selectedParcelMachine.value = machine;
};

const save = () => {
    if (selectedParcelMachine.value) {
        emit('save', { parcelMachine: selectedParcelMachine.value });
        emit('close');
    }
};

const clearFilters = () => {
    searchQuery.value = '';
    selectedCity.value = null;
};

// Watch for prop changes
watch(() => props.show, (newValue) => {
    if (newValue) {
        fetchParcelMachines();
        // Reset selection
        selectedParcelMachine.value = null;
        searchQuery.value = '';
        selectedCity.value = null;
    }
});

// Initialize on mount
onMounted(() => {
    if (props.show) {
        fetchParcelMachines();
    }
});
</script>

<template>
    <BaseModal
        :show="show"
        :title="t('transaction.parcelMachinePopup.title')"
        :subtitle="t('transaction.parcelMachinePopup.subtitle')"
        @update:show="$emit('close')"
    >
        <div class="space-y-6">
            <!-- Search and Filter Controls -->
            <div class="space-y-4">
                <!-- Search Input -->
                <div class="relative">
                    <Icon name="Search" size="lg" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-ex-gray4 dark:text-dark-ex-gray5" />
                    <input
                        v-model="searchQuery"
                        type="text"
                        :placeholder="t('transaction.parcelMachinePopup.searchPlaceholder')"
                        class="w-full pl-10 pr-4 py-3 bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl text-ex-black1 dark:text-dark-ex-black1 placeholder-ex-gray4 dark:placeholder-dark-ex-gray5 focus:outline-none focus:border-ex-success dark:focus:border-dark-ex-success"
                    />
                </div>

                <!-- City Filter -->
                <div class="flex gap-2 flex-wrap">
                    <button
                        v-for="city in cities"
                        :key="city"
                        @click="selectedCity = city"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                        :class="selectedCity === city 
                            ? 'bg-ex-success dark:bg-dark-ex-success text-white' 
                            : 'bg-ex-gray2 dark:bg-dark-ex-gray1 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray2'"
                    >
                        {{ city }}
                    </button>
                    <button
                        @click="selectedCity = null"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                        :class="selectedCity === null 
                            ? 'bg-ex-success dark:bg-dark-ex-success text-white' 
                            : 'bg-ex-gray2 dark:bg-dark-ex-gray1 text-ex-gray4 dark:text-dark-ex-gray5 hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray2'"
                    >
                        {{ t('transaction.parcelMachinePopup.allCities') }}
                    </button>
                </div>

                <!-- Clear Filters -->
                <button
                    v-if="searchQuery || selectedCity !== null"
                    @click="clearFilters"
                    class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm hover:text-ex-success dark:hover:text-dark-ex-success transition-colors"
                >
                    {{ t('transaction.parcelMachinePopup.clearFilters') }}
                </button>
            </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="flex justify-center items-center py-10">
                <div class="w-8 h-8 border-4 border-ex-success dark:border-dark-ex-success border-t-transparent dark:border-t-transparent rounded-full animate-spin"></div>
            </div>

            <!-- No Results -->
            <div v-else-if="filteredMachines.length === 0" class="text-center py-10">
                <div class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                    <Icon name="Location-3" size="4xl" />
                </div>
                <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                    {{ t('transaction.parcelMachinePopup.noMachinesFound') }}
                </p>
            </div>

            <!-- Parcel Machines List -->
            <div v-else class="space-y-4 max-h-96 overflow-y-auto">
                <div v-for="(machines, city) in groupedFilteredMachines" :key="city" class="space-y-3">
                    <!-- City Header -->
                    <div class="sticky top-0 bg-ex-gray1 dark:bg-dark-ex-white py-2">
                        <h3 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ city }}</h3>
                    </div>

                    <!-- Machines in City -->
                    <div class="space-y-2">
                        <div
                            v-for="machine in machines"
                            :key="machine.id"
                            class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border-2 transition-all"
                            :class="{
                                'border-ex-success dark:border-dark-ex-success': selectedParcelMachine?.id === machine.id,
                                'border-ex-gray2 dark:border-dark-ex-gray2 hover:border-ex-gray3 dark:hover:border-dark-ex-gray3': selectedParcelMachine?.id !== machine.id
                            }"
                            @click="selectParcelMachine(machine)"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-6 h-6 flex items-center justify-center"
                                            :class="selectedParcelMachine?.id === machine.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                                        >
                                            <Icon name="Tick-Square" size="2xl" />
                                        </div>
                                        <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ machine.name }}</h4>
                                    </div>
                                    <div class="text-sm text-ex-gray4 dark:text-dark-ex-gray5 ml-9">
                                        {{ machine.address }}
                                    </div>
                                    <div v-if="machine.zip" class="text-xs text-ex-gray5 dark:text-dark-ex-gray5 ml-9 mt-1">
                                        {{ machine.zip }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <button
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedParcelMachine || isLoading"
        >
            {{ t('transaction.parcelMachinePopup.select') }}
        </button>
    </BaseModal>
</template>
