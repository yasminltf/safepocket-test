<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            countryCode: 'EE',
            phoneNumber: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const countryCode = ref(props.initialData.countryCode);
const phoneNumber = ref(props.initialData.phoneNumber);

const save = () => {
    emit('save', {
        countryCode: countryCode.value,
        phoneNumber: phoneNumber.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" title="Phone Number" @update:show="$emit('update:show', $event)">
        <div class="text-gray-400 mb-4">Please Write Your Phone Number</div>

        <div class="flex gap-4">
            <div class="w-32 bg-[#1E1E1E] rounded-xl p-4 flex items-center gap-2">
                <img src="/images/flags/ee.svg" alt="Estonia" class="w-6 h-6" />
                <Icon name="arrow-down" size="xl" class="text-gray-400" />
            </div>
            <input
                v-model="phoneNumber"
                type="tel"
                placeholder="Phone Number"
                class="flex-1 bg-[#1E1E1E] text-white rounded-xl p-4 placeholder-gray-500"
            />
        </div>

        <button 
            @click="save"
            class="w-full bg-[#00FF85] text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
        >
            <Icon name="Send" size="xl" />
            Send Code
        </button>
    </BaseModal>
</template> 