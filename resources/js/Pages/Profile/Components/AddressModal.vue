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
    },
    countries: {
        type: Array,
        default: () => []
    },
    isLoading: {
        type: Boolean,
        default: false
    },
    userFullName: {
        type: String,
        default: ''
    }
});


const emit = defineEmits(['update:show', 'submit']);

const form = ref({
    title: props.initialData.title || '',
    recipient: props.initialData.recipient || props.userFullName || '',
    phone: props.initialData.phone || '',
    country: props.initialData.country || '',
    state: props.initialData.state || '',
    city: props.initialData.city || '',
    zipCode: props.initialData.zipCode || '',
    streetLine: props.initialData.streetLine || '',
});

const handleSubmit = () => {
    if (props.isLoading) return;
    emit('submit', { ...form.value });
};
</script>

<template>
    <BaseModal :title="$t('address.delivery.title')" :subtitle="$t('address.delivery.description')" :show="show" @update:show="$emit('update:show', $event)" max-width="sm">
        <div class="p-6 space-y-6">
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <TextInput
                    v-model="form.title"
                    type="text"
                    :placeholder="$t('address.delivery.title2')"
                    icon="Document-3"
                    :label="$t('address.delivery.title2')"
                    :disabled="isLoading"
                    required
                />

                <TextInput
                    v-model="form.recipient"
                    type="text"
                    :placeholder="$t('address.delivery.recipientName')"
                    icon="Profile-3"
                    :label="$t('address.delivery.recipientName')"
                    :disabled="isLoading"
                    required
                />

                <TextInput
                    v-model="form.phone"
                    type="tel"
                    :placeholder="$t('address.delivery.recipientPhone')"
                    icon="Call-3"
                    :label="$t('address.delivery.recipientPhone')"
                    :disabled="isLoading"
                    required
                />

                <Dropdown
                    v-model="form.country"
                    :options="countries"
                    :placeholder="$t('address.country')"
                    icon="Location-3"
                    :label="$t('address.country')"
                    :disabled="isLoading"
                    required
                />

                <TextInput
                    v-model="form.state"
                    type="text"
                    :placeholder="$t('address.state')"
                    icon="Location-3"
                    :label="$t('address.state')"
                    :disabled="isLoading"
                    required
                />

                <TextInput
                    v-model="form.city"
                    type="text"
                    :placeholder="$t('address.city')"
                    icon="Location-3"
                    :label="$t('address.city')"
                    :disabled="isLoading"
                    required
                />

                <TextInput
                    v-model="form.zipCode"
                    type="text"
                    :placeholder="$t('address.zipCode')"
                    icon="Location-3"
                    :label="$t('address.zipCode')"
                    :disabled="isLoading"
                    required
                />

                <TextInput
                    v-model="form.streetLine"
                    type="text"
                    :placeholder="$t('address.streetLine')"
                    icon="Location-3"
                    :label="$t('address.streetLine')"
                    :disabled="isLoading"
                    required
                />

                <button type="submit"
                    :disabled="isLoading"
                    :class="{ 'opacity-50 cursor-not-allowed': isLoading }"
                    class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold mt-6 flex items-center justify-center gap-2">
                    <div v-if="isLoading" class="animate-spin">
                        <Icon name="Loading-3" size="lg" />
                    </div>
                    {{ isLoading ? $t('common.loading') : $t('common.save') }}
                </button>
            </form>
        </div>
    </BaseModal>
</template> 