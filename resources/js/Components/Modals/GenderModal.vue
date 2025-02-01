<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            gender: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const selectedGender = ref(props.initialData.gender);

const save = () => {
    emit('save', {
        gender: selectedGender.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" :title="$t('profile.genderModal.title')" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <button @click="selectedGender = 'male'"
                class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 flex items-center justify-between"
                :class="{ 'border-2 border-ex-success': selectedGender === 'male' }">
                <span
                    :class="{ 'text-ex-success': selectedGender === 'male', 'dark:text-dark-ex-black3 text-ex-black3': selectedGender !== 'male' }">
                    {{ $t('profile.genderModal.male') }}
                </span>
                <div v-if="selectedGender === 'male'"
                    class="w-6 h-6 rounded-full text-ex-success flex items-center justify-center">
                    <Icon name="tick" size="sm" class="text-black" />
                </div>
            </button>

            <button @click="selectedGender = 'female'"
                class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 flex items-center justify-between"
                :class="{ 'border-2 border-ex-success': selectedGender === 'female' }">
                <span
                    :class="{ 'text-ex-success': selectedGender === 'female', 'dark:text-dark-ex-black3 text-ex-black3': selectedGender !== 'female' }">
                    {{ $t('profile.genderModal.female') }}
                </span>
                <div v-if="selectedGender === 'female'"
                    class="w-6 h-6 rounded-full text-ex-success flex items-center justify-center">
                    <Icon name="Tick-Square-3" size="sm" class="text-black" />
                </div>
            </button>
        </div>

        <button @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
            :disabled="!selectedGender">
            <Icon name="Tick-Square-3" size="xl" />
            {{ $t('profile.genderModal.save') }}
        </button>
    </BaseModal>
</template>