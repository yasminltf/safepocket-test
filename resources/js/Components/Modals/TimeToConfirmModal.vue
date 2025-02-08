<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: Object
});

const emit = defineEmits(['update:show', 'save']);

const selectedTime = ref('1h');
const times = ['1h', '2h', '4h', '8h', '24h'];

const save = () => {
    emit('save', { timeToConfirm: selectedTime.value });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal 
        :show="show" 
        title="Time Left To Confirm Invitation"
        subtitle="Please Specify The Product Category Type."
        @update:show="$emit('update:show', $event)"
    >
        <div class="space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <button v-for="time in times" :key="time"
                    class="py-4 px-6 rounded-2xl text-center text-lg font-medium"
                    :class="selectedTime === time ? 'bg-ex-black2 dark:bg-dark-ex-white text-white border-ex-success dark:border-dark-ex-success border' : 'bg-ex-black1 dark:bg-dark-ex-gray1 text-ex-gray5 dark:text-dark-ex-gray5 border border-ex-gray2 dark:border-dark-ex-gray2'"
                    @click="selectedTime = time"
                >
                    {{ time }}
                </button>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
        >
            Done
        </button>
    </BaseModal>
</template> 