<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';
import BasePopup from '../Popups/BasePopup.vue';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            day: '',
            month: '',
            year: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const day = ref(props.initialData.day || '');
const month = ref(props.initialData.month || '');
const year = ref(props.initialData.year || '');

const error = ref('');
const isValid = ref(true);
const showDayPicker = ref(false);
const showMonthPicker = ref(false);
const showYearPicker = ref(false);

// Refs for dropdown positioning
const dayButtonRef = ref(null);
const monthButtonRef = ref(null);
const yearButtonRef = ref(null);

// Generate arrays for days, months, and years
const days = computed(() => {
    const daysArray = [];
    const maxDays = getDaysInMonth(month.value, year.value);
    
    for (let i = 1; i <= maxDays; i++) {
        daysArray.push(i < 10 ? `0${i}` : `${i}`);
    }
    
    return daysArray;
});

const months = computed(() => {
    const monthsArray = [];
    
    for (let i = 1; i <= 12; i++) {
        monthsArray.push(i < 10 ? `0${i}` : `${i}`);
    }
    
    return monthsArray;
});

const years = computed(() => {
    const yearsArray = [];
    const currentYear = new Date().getFullYear();
    
    // Generate years from 120 years ago to current year
    for (let i = currentYear - 120; i <= currentYear; i++) {
        yearsArray.push(`${i}`);
    }
    
    return yearsArray.reverse(); // Most recent years first
});

// Helper function to get days in a month
function getDaysInMonth(month, year) {
    if (!month || !year) return 31;
    
    const monthNum = parseInt(month);
    const yearNum = parseInt(year);
    
    if (monthNum === 2) {
        // Check for leap year
        if ((yearNum % 4 === 0 && yearNum % 100 !== 0) || yearNum % 400 === 0) {
            return 29;
        }
        return 28;
    }
    
    if ([4, 6, 9, 11].includes(monthNum)) {
        return 30;
    }
    
    return 31;
}

// Ensure day is valid when month or year changes
watch([month, year], () => {
    if (day.value && parseInt(day.value) > getDaysInMonth(month.value, year.value)) {
        day.value = getDaysInMonth(month.value, year.value).toString().padStart(2, '0');
    }
    validateAge();
});

// Validate user's age (must be 18 or older)
const validateAge = () => {
    if (!day.value || !month.value || !year.value) {
        isValid.value = false;
        error.value = '';
        return;
    }
    
    const birthDate = new Date(
        parseInt(year.value),
        parseInt(month.value) - 1,
        parseInt(day.value)
    );
    
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    isValid.value = age >= 18;
    error.value = isValid.value ? '' : t('profile.dateOfBirthModal.ageError');
};

// Close all dropdowns
const closeAllDropdowns = () => {
    showDayPicker.value = false;
    showMonthPicker.value = false;
    showYearPicker.value = false;
};

// Click outside handler
const handleClickOutside = (event) => {
    if (!dayButtonRef.value?.contains(event.target) && 
        !monthButtonRef.value?.contains(event.target) && 
        !yearButtonRef.value?.contains(event.target)) {
        closeAllDropdowns();
    }
};

// Select a day
const selectDay = (selectedDay) => {
    day.value = selectedDay;
    showDayPicker.value = false;
    validateAge();
};

// Select a month
const selectMonth = (selectedMonth) => {
    month.value = selectedMonth;
    showMonthPicker.value = false;
    validateAge();
};

// Select a year
const selectYear = (selectedYear) => {
    year.value = selectedYear;
    showYearPicker.value = false;
    validateAge();
};

// Get dropdown positioning style
const getDropdownStyle = (type) => {
    let buttonRef;
    switch (type) {
        case 'day':
            buttonRef = dayButtonRef.value;
            break;
        case 'month':
            buttonRef = monthButtonRef.value;
            break;
        case 'year':
            buttonRef = yearButtonRef.value;
            break;
        default:
            return {};
    }
    
    if (!buttonRef) return {};
    
    const rect = buttonRef.getBoundingClientRect();
    const dropdownWidth = rect.width;
    
    return {
        top: `${rect.bottom + 8}px`,
        left: `${rect.left}px`,
        width: `${dropdownWidth}px`,
        minWidth: '120px'
    };
};

const save = () => {
    validateAge();
    
    if (!isValid.value) {
        return;
    }
    
    emit('save', {
        day: day.value,
        month: month.value,
        year: year.value
    });
    emit('update:show', false);
};

// Reset when modal is closed
watch(() => props.show, (newVal) => {
    if (!newVal) {
        error.value = '';
    }
});

// Initialize from props
onMounted(() => {
    day.value = props.initialData.day || '';
    month.value = props.initialData.month || '';
    year.value = props.initialData.year || '';
    
    if (day.value && month.value && year.value) {
        validateAge();
    }
    
    // Add click outside listener
    document.addEventListener('click', handleClickOutside);
});

// Cleanup on unmount
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <BasePopup :floating="true" :show="show" :title="$t('profile.dateOfBirthModal.title')" @update:show="$emit('update:show', $event)">
        <!-- Date selection area -->
        <div class="flex justify-between gap-4">
            <!-- Day selector -->
            <div class="flex-1" ref="dayButtonRef">
                <button
                    @click="showDayPicker = !showDayPicker; showMonthPicker = false; showYearPicker = false;"
                    type="button"
                    class="w-full bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 text-center transition-colors hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2"
                >
                    <div class="text-ex-black2 dark:text-dark-ex-black2 text-sm">{{ $t('profile.dateOfBirthModal.day') }}</div>
                    <div class="text-ex-black2 dark:text-dark-ex-black2 text-2xl font-bold">{{ day || '--' }}</div>
                    <div class="text-ex-black2 dark:text-dark-ex-black2 mx-auto mt-2 transition-transform" :class="{ 'rotate-180': showDayPicker }">
                        <Icon name="arrow-down" size="xl" />
                    </div>
                </button>
            </div>
            
            <!-- Month selector -->
            <div class="flex-1" ref="monthButtonRef">
                <button
                    @click="showMonthPicker = !showMonthPicker; showDayPicker = false; showYearPicker = false;"
                    type="button"
                    class="w-full bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 text-center transition-colors hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2"
                >
                    <div class="text-ex-black2 dark:text-dark-ex-black2 text-sm">{{ $t('profile.dateOfBirthModal.month') }}</div>
                    <div class="text-ex-black2 dark:text-dark-ex-black2 text-2xl font-bold">{{ month || '--' }}</div>
                    <div class="text-ex-black2 dark:text-dark-ex-black2 mx-auto mt-2 transition-transform" :class="{ 'rotate-180': showMonthPicker }">
                        <Icon name="arrow-down" size="xl" />
                    </div>
                </button>
            </div>
            
            <!-- Year selector -->
            <div class="flex-1" ref="yearButtonRef">
                <button
                    @click="showYearPicker = !showYearPicker; showDayPicker = false; showMonthPicker = false;"
                    type="button"
                    class="w-full bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 text-center transition-colors hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2"
                >
                    <div class="text-ex-black2 dark:text-dark-ex-black2 text-sm">{{ $t('profile.dateOfBirthModal.year') }}</div>
                    <div class="text-ex-black2 dark:text-dark-ex-black2 text-2xl font-bold">{{ year || '--' }}</div>
                    <div class="text-ex-black2 dark:text-dark-ex-black2 mx-auto mt-2 transition-transform" :class="{ 'rotate-180': showYearPicker }">
                        <Icon name="arrow-down" size="xl" />
                    </div>
                </button>
            </div>
        </div>
        
        <!-- Floating Dropdowns -->
        <Teleport to="body">
            <!-- Day dropdown -->
            <div v-if="showDayPicker" 
                class="fixed bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl shadow-lg z-[9999] max-h-48 overflow-y-auto border border-ex-gray2 dark:border-dark-ex-gray2"
                :style="getDropdownStyle('day')"
            >
                <div class="p-2">
                    <button
                        v-for="d in days"
                        :key="d"
                        @click="selectDay(d)"
                        class="w-full p-2 text-left hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2 rounded-lg mb-1 text-ex-black1 dark:text-dark-ex-black1 transition-colors"
                        :class="{ 'bg-ex-gray2 dark:bg-dark-ex-gray2': d === day }"
                    >
                        {{ d }}
                    </button>
                </div>
            </div>
            
            <!-- Month dropdown -->
            <div v-if="showMonthPicker" 
                class="fixed bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl shadow-lg z-[9999] max-h-48 overflow-y-auto border border-ex-gray2 dark:border-dark-ex-gray2"
                :style="getDropdownStyle('month')"
            >
                <div class="p-2">
                    <button
                        v-for="m in months"
                        :key="m"
                        @click="selectMonth(m)"
                        class="w-full p-2 text-left hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2 rounded-lg mb-1 text-ex-black1 dark:text-dark-ex-black1 transition-colors"
                        :class="{ 'bg-ex-gray2 dark:bg-dark-ex-gray2': m === month }"
                    >
                        {{ m }}
                    </button>
                </div>
            </div>
            
            <!-- Year dropdown -->
            <div v-if="showYearPicker" 
                class="fixed bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl shadow-lg z-[9999] max-h-48 overflow-y-auto border border-ex-gray2 dark:border-dark-ex-gray2"
                :style="getDropdownStyle('year')"
            >
                <div class="p-2">
                    <button
                        v-for="y in years"
                        :key="y"
                        @click="selectYear(y)"
                        class="w-full p-2 text-left hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray2 rounded-lg mb-1 text-ex-black1 dark:text-dark-ex-black1 transition-colors"
                        :class="{ 'bg-ex-gray2 dark:bg-dark-ex-gray2': y === year }"
                    >
                        {{ y }}
                    </button>
                </div>
            </div>
        </Teleport>
        
        <!-- Error message -->
        <div v-if="error" class="mt-3 text-ex-error dark:text-dark-ex-error text-sm text-center">
            {{ error }}
        </div>
        
        <!-- Age requirement information -->
        <div class="mt-4 text-ex-gray4 dark:text-dark-ex-gray4 text-sm text-center">
            {{ $t('profile.dateOfBirthModal.ageRequirement') }}
        </div>
        
        <!-- Save button -->
        <button 
            @click="save"
            class="w-full bg-ex-success text-ex-white dark:text-dark-ex-black5 rounded-xl py-4 mt-4 flex items-center justify-center gap-2"
            :disabled="!day || !month || !year || !isValid"
            :class="{ 'opacity-50': !day || !month || !year || !isValid }"
        >
            <div class="text-ex-white dark:text-dark-ex-black5">
                <Icon name="Tick-Square-3" size="xl" />
            </div>
            {{ $t('profile.dateOfBirthModal.save') }}
        </button>
    </BasePopup>
</template>

<style scoped>
/* Component styles */
</style> 