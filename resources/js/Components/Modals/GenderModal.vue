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
    <BaseModal :show="show" title="Gender" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <button 
                @click="selectedGender = 'male'"
                class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between"
                :class="{ 'border-2 border-[#00FF85]': selectedGender === 'male' }"
            >
                <div class="flex items-center gap-4">
                    <Icon name="User" size="2xl" class="text-gray-400" />
                    <span class="text-white">Male</span>
                </div>
                <div v-if="selectedGender === 'male'" class="w-6 h-6 rounded-full bg-[#00FF85] flex items-center justify-center">
                    <Icon name="Check" size="sm" class="text-black" />
                </div>
            </button>

            <button 
                @click="selectedGender = 'female'"
                class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between"
                :class="{ 'border-2 border-[#00FF85]': selectedGender === 'female' }"
            >
                <div class="flex items-center gap-4">
                    <Icon name="User" size="2xl" class="text-gray-400" />
                    <span class="text-white">Female</span>
                </div>
                <div v-if="selectedGender === 'female'" class="w-6 h-6 rounded-full bg-[#00FF85] flex items-center justify-center">
                    <Icon name="Check" size="sm" class="text-black" />
                </div>
            </button>
        </div>

        <button 
            @click="save"
            class="w-full bg-[#00FF85] text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
            :disabled="!selectedGender"
        >
            Save
        </button>
    </BaseModal>
</template> 