<script setup>
import { ref } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import axios from 'axios';
import { onMounted } from 'vue';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['close', 'save']);

const selectedTime = ref(props.initialData?.paymentDeadline || '24h');

const save = () => {
    emit('save', { paymentDeadline: selectedTime.value });
    emit('close');
};

const { t } = useI18n();
const paymentDeadlineTimes = ref([]);

const fetchTimeOptions = async () => {
    try {
        const response = await axios.get('/api/time-options');
        paymentDeadlineTimes.value = response.data.payment_deadline?.map(opt => opt.value) || [];
    } catch (err) {
        console.error('Error fetching payment deadline times:', err);
        paymentDeadlineTimes.value = ['1h', '2h', '4h', '6h', '8h', '12h', '24h', '48h', '72h', '96h']; // fallback
    }
};

onMounted(() => {
    fetchTimeOptions();
});
</script>

<template>
    <BaseModal :show="show" title="Payment Deadline" subtitle="Please Select The Time Buyer Has To Pay."
        @update:show="$emit('close')">
        <div class="flex gap-2 flex-nowrap overflow-x-auto overflow-y-hidden scrollbar-hide scrollbar-transparent">
            <div class="relative w-full m-1">
                <select 
                    v-model="selectedTime"
                    class="w-full px-4 py-4 rounded-xl border bg-ex-gray2 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black3 appearance-none"
                >
                    <option value="" disabled>{{ t('transaction.selectPaymentDeadline') }}</option>
                    <option v-for="time in paymentDeadlineTimes" :key="time" :value="time">
                        {{ time }}
                    </option>
                </select>
            </div>
        </div>

        <button @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedTime">
            Done
        </button>
    </BaseModal>
</template> 