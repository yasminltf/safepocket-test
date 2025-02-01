<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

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

const day = ref(props.initialData.day);
const month = ref(props.initialData.month);
const year = ref(props.initialData.year);

const save = () => {
    emit('save', {
        day: day.value,
        month: month.value,
        year: year.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" :title="$t('profile.dateOfBirthModal.title')" @update:show="$emit('update:show', $event)">
        <div class="flex justify-between gap-4">
            <div class="flex-1 bg-[#1E1E1E] rounded-xl p-4 text-center">
                <div class="text-gray-400 text-sm">{{ $t('profile.dateOfBirthModal.day') }}</div>
                <div class="text-white text-2xl font-bold">{{ day || '10' }}</div>
                <Icon name="arrow-down" size="xl" class="text-gray-400 mx-auto mt-2" />
            </div>
            <div class="flex-1 bg-[#1E1E1E] rounded-xl p-4 text-center">
                <div class="text-gray-400 text-sm">{{ $t('profile.dateOfBirthModal.month') }}</div>
                <div class="text-white text-2xl font-bold">{{ month || '05' }}</div>
                <Icon name="arrow-down" size="xl" class="text-gray-400 mx-auto mt-2" />
            </div>
            <div class="flex-1 bg-[#1E1E1E] rounded-xl p-4 text-center">
                <div class="text-gray-400 text-sm">{{ $t('profile.dateOfBirthModal.year') }}</div>
                <div class="text-white text-2xl font-bold">{{ year || '1993' }}</div>
                <Icon name="arrow-down" size="xl" class="text-gray-400 mx-auto mt-2" />
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
        >
            <Icon name="Tick-Square-3" size="xl" />
            {{ $t('profile.dateOfBirthModal.save') }}
        </button>
    </BaseModal>
</template> 