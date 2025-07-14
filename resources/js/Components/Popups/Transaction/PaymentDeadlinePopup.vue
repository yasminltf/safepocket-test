<script setup>
import { ref } from 'vue';
import BasePopup from '@/Components/Popups/BasePopup.vue';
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
    <BasePopup :show="show" title="Payment Deadline" subtitle="Please Select The Time Buyer Has To Pay."
        @close="$emit('close')" :floating="false">
        <div class="flex gap-2 flex-nowrap overflow-x-auto overflow-y-hidden scrollbar-hide scrollbar-transparent">
            <button v-for="time in paymentDeadlineTimes" :key="time"
                class=" px-6 py-4 rounded-xl text-center"
                :class="selectedTime === time ? 'bg-ex-black2 dark:bg-dark-ex-gray2 text-ex-white dark:text-dark-ex-black3' : 'bg-ex-black1 dark:bg-dark-ex-gray1 text-ex-gray5 dark:text-dark-ex-gray5'"
                @click="selectedTime = time">
                {{ time }}
            </button>
        </div>

        <button @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="!selectedTime">
            Done
        </button>
    </BasePopup>
</template> 