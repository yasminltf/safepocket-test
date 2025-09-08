<script setup>
import { ref } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import ToastService from '@/Services/ToastService';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    show: Boolean,
    initialData: Object,
    isService: Boolean
});

const emit = defineEmits(['close', 'save']);

const timeUnit = ref('h');
const timeValue = ref(24);

const { t } = useI18n();

// Initialize values from props if available
if (props.initialData?.paymentDeadline) {
    // Parse existing time format (e.g., "24h" -> unit: "h", value: 24)
    const match = props.initialData.paymentDeadline.match(/^(\d+)([hd])$/);
    if (match) {
        timeValue.value = parseInt(match[1]);
        timeUnit.value = match[2];
    }
}

const validateTimeInput = () => {
    if (timeUnit.value === 'h' && timeValue.value > 24) {
        ToastService.error(t('transaction.paymentDeadlinePopup.maxHoursError'), {
            title: t('transaction.paymentDeadlinePopup.validationError'),
            duration: 5000
        });
        return false;
    }
    return true;
};

const save = () => {
    if (!validateTimeInput()) {
        return;
    }
    
    const paymentDeadline = `${timeValue.value}${timeUnit.value}`;
    emit('save', { paymentDeadline: paymentDeadline });
    emit('close');
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="t('transaction.' + (isService ? 'servicePaymentDeadlinePopup' : 'paymentDeadlinePopup') + '.title')" 
        :subtitle="t('transaction.' + (isService ? 'servicePaymentDeadlinePopup' : 'paymentDeadlinePopup') + '.subtitle')"
        @update:show="$emit('close')"
    >
        <div class="space-y-6">
            <div>
                <h3 class="text-xl font-bold mb-4">{{ t('transaction.paymentDeadlinePopup.selectTime') }}</h3>
                <div class="flex gap-3 items-center">
                    <div class="flex-1">
                        <select 
                            v-model="timeUnit"
                            class="w-full px-4 py-4 rounded-xl border bg-ex-gray2 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black3 appearance-none"
                        >
                            <option value="h">{{ t('transaction.timeUnits.hours') }}</option>
                            <option value="d">{{ t('transaction.timeUnits.days') }}</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <input 
                            v-model.number="timeValue"
                            type="number"
                            min="1"
                            :max="timeUnit === 'h' ? 24 : 365"
                            class="w-full px-4 py-4 rounded-xl border bg-ex-gray2 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black3"
                            :class="timeUnit === 'h' && timeValue > 24 ? 'border-red-500 dark:border-red-500' : ''"
                            placeholder="0"
                        />
                    </div>
                </div>
                <div v-if="timeUnit === 'h' && timeValue > 24" class="text-sm text-red-500 mt-2">
                    {{ t('transaction.paymentDeadlinePopup.maxHoursError') }}
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!timeValue || (timeUnit === 'h' && timeValue > 24)"
        >
            {{ t('transaction.paymentDeadlinePopup.done') }}
        </button>
    </BaseModal>
</template> 