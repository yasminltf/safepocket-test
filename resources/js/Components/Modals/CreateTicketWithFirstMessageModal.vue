<template>
    <BaseModal :show="show" @close="$emit('close')" :title="$t('support.create_ticket')">
        <form @submit.prevent="submit" class="p-4 space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.title') }}</label>
                <input type="text" v-model="form.title" id="title" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white placeholder-gray-500"/>
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.category') }}</label>
                <select v-model="form.support_category_id" id="category" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white">
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </select>
            </div>
            <div>
                <label for="priority" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.priority') }}</label>
                <select v-model="form.support_priority_id" id="priority" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white">
                    <option v-for="priority in priorities" :key="priority.id" :value="priority.id">{{ priority.name }}</option>
                </select>
            </div>
             <div>
                <label for="content" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.message') }}</label>
                <textarea v-model="form.content" id="content" rows="4" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white" disabled></textarea>
            </div>
            <div class="pt-4">
                 <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    {{ $t('support.submit_ticket') }}
                </button>
            </div>
        </form>
    </BaseModal>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import BaseModal from './BaseModal.vue';
import { watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const page = usePage();

const props = defineProps({
    show: Boolean,
    categories: Array,
    priorities: Array,
    message: String,
    chatData: Object,
});

const emit = defineEmits(['close']);

const form = useForm({
    title: '',
    support_category_id: props.categories?.[0]?.id || '',
    support_priority_id: props.priorities?.[0]?.id || '',
    content: props.message,
});

// Pre-populate title if coming from chat
onMounted(() => {
    // Removed auto-filling of title - users should write their own title
});

watch(() => props.message, (newMessage) => {
    form.content = newMessage;
});

const submit = () => {
    form.post(route('support.store'), {
        onSuccess: () => emit('close'),
    });
};
</script>
