<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            firstName: '',
            middleName: '',
            lastName: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const firstName = ref(props.initialData.firstName);
const middleName = ref(props.initialData.middleName);
const lastName = ref(props.initialData.lastName);

const save = () => {
    emit('save', {
        firstName: firstName.value,
        middleName: middleName.value,
        lastName: lastName.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" title="Full Name" @update:show="$emit('update:show', $event)">
        <div class="text-ex-gray0 dark:text-ex-gray1 mb-4">Please Write Your Full Name.</div>

        <div class="space-y-4">
            <input
                v-model="firstName"
                type="text"
                placeholder="First Name"
                class="w-full bg-white dark:bg-dark-ex-white text-ex-gray0 dark:text-ex-gray3 rounded-xl p-4 placeholder-gray-400 dark:placeholder-gray-500"
            />
            <input
                v-model="middleName"
                type="text"
                placeholder="Middle Name"
                class="w-full bg-white dark:bg-dark-ex-white text-ex-gray0 dark:text-ex-gray3 rounded-xl p-4 placeholder-gray-400 dark:placeholder-gray-500"
            />
            <input
                v-model="lastName"
                type="text"
                placeholder="Last Name"
                class="w-full bg-white dark:bg-dark-ex-white text-ex-gray0 dark:text-ex-gray3 rounded-xl p-4 placeholder-gray-400 dark:placeholder-gray-500"
            />
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
        >
            <Icon name="Save" size="xl" />
            Save
        </button>
    </BaseModal>
</template> 