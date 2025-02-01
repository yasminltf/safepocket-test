<script setup>
import { ref } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    editMode: Boolean,
    initialData: {
        type: Object,
        default: () => ({})
    }
});

const countries = ref([
    { label: 'Estonia', value: 'EE' },
]);

const emit = defineEmits(['update:show', 'submit']);

const form = ref({
    title: props.initialData.title || '',
    recipient: props.initialData.recipient || '',
    phone: props.initialData.phone || '',
    country: props.initialData.country || '',
    state: props.initialData.state || '',
    city: props.initialData.city || '',
    zipCode: props.initialData.zipCode || '',
    streetLine: props.initialData.streetLine || ''
});

const handleSubmit = () => {
    emit('submit', { ...form.value });
};
</script>

<template>
    <BaseModal title="Delivery Address" subtitle="Please enter your delivery address" :show="show" @update:show="$emit('update:show', $event)" max-width="sm">
        <div class="p-6 space-y-6">
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <TextInput
                    v-model="form.title"
                    type="text"
                    placeholder="Title"
                    icon="Document-3"
                    label="Title"
                    required
                />

                <TextInput
                    v-model="form.recipient"
                    type="text"
                    placeholder="Recipient's Full Name"
                    icon="Profile-3"
                    label="Recipient's Full Name"
                    required
                />

                <TextInput
                    v-model="form.phone"
                    type="tel"
                    placeholder="Recipient's Mobile Number"
                    icon="Call-3"
                    label="Recipient's Mobile Number"
                    required
                />

                <Dropdown
                    v-model="form.country"
                    :options="countries"
                    placeholder="Country"
                    icon="Location-3"
                    label="Country"
                    required
                />

                <TextInput
                    v-model="form.state"
                    type="text"
                    placeholder="State"
                    icon="Location-3"
                    label="State"
                    required
                />

                <TextInput
                    v-model="form.city"
                    type="text"
                    placeholder="City"
                    icon="Location-3"
                    label="City"
                    required
                />

                <TextInput
                    v-model="form.zipCode"
                    type="text"
                    placeholder="Zip/Postal Code"
                    icon="Location-3"
                    label="Zip/Postal Code"
                    required
                />

                <TextInput
                    v-model="form.streetLine"
                    type="text"
                    placeholder="Street Line"
                    icon="Location-3"
                    label="Street Line"
                    required
                />

                <button type="submit"
                    class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold mt-6">
                    Done
                </button>
            </form>
        </div>
    </BaseModal>
</template> 