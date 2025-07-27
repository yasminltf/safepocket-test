<template>
    <BaseModal :show="show" @close="$emit('close')" :title="$t('support.create_ticket')">
        <form @submit.prevent="submit" class="p-4 space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.title') }} *</label>
                <input 
                    type="text" 
                    v-model="form.title" 
                    id="title" 
                    required
                    class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent"
                    :class="{ 'border-ex-error': form.errors.title }"
                />
                <InputError :message="form.errors.title" class="mt-1" />
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.category') }}</label>
                <select v-model="form.support_category_id" id="category" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent">
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </select>
                <InputError :message="form.errors.support_category_id" class="mt-1" />
            </div>
            <div>
                <label for="priority" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.priority') }}</label>
                <select v-model="form.support_priority_id" id="priority" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent">
                    <option v-for="priority in priorities" :key="priority.id" :value="priority.id">{{ priority.name }}</option>
                </select>
                <InputError :message="form.errors.support_priority_id" class="mt-1" />
            </div>
             <div>
                <label for="content" class="block text-sm font-medium text-gray-300 mb-1">{{ $t('support.form.message') }}</label>
                <textarea v-model="form.content" id="content" rows="4" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent" disabled></textarea>
                <InputError :message="form.errors.content" class="mt-1" />
            </div>
            <div class="pt-4">
                 <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                >
                    <div v-if="form.processing" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                    {{ form.processing ? $t('common.submitting') : $t('support.submit_ticket') }}
                </button>
            </div>
        </form>
    </BaseModal>
</template>

<script setup>
import { useForm, usePage, router } from '@inertiajs/vue3';
import BaseModal from './BaseModal.vue';
import InputError from '@/Components/InputError.vue';
import ToastService from '@/Services/ToastService.js';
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
    support_category_id: '',
    support_priority_id: '',
    content: props.message || '',
});

// Initialize form with props when they become available
onMounted(() => {
    console.log('Modal mounted with props:', {
        categories: props.categories,
        priorities: props.priorities,
        message: props.message
    });
    
    if (props.categories && props.categories.length > 0) {
        form.support_category_id = props.categories[0].id;
    }
    if (props.priorities && props.priorities.length > 0) {
        form.support_priority_id = props.priorities[0].id;
    }
});

// Watch for props changes and update form
watch(() => props.categories, (newCategories) => {
    if (newCategories && newCategories.length > 0 && !form.support_category_id) {
        form.support_category_id = newCategories[0].id;
    }
}, { immediate: true });

watch(() => props.priorities, (newPriorities) => {
    if (newPriorities && newPriorities.length > 0 && !form.support_priority_id) {
        form.support_priority_id = newPriorities[0].id;
    }
}, { immediate: true });

watch(() => props.message, (newMessage) => {
    if (newMessage) {
        form.content = newMessage;
    }
});

const validateForm = () => {
    let isValid = true;
    
    // Clear previous errors
    form.clearErrors();
    
    // Validate title
    if (!form.title || form.title.trim() === '') {
        form.setError('title', t('support.validation.title_required'));
        isValid = false;
    } else if (form.title.length < 3) {
        form.setError('title', t('support.validation.title_min_length'));
        isValid = false;
    } else if (form.title.length > 255) {
        form.setError('title', t('support.validation.title_max_length'));
        isValid = false;
    }
    
    // Validate category
    if (!form.support_category_id) {
        form.setError('support_category_id', t('support.validation.category_required'));
        isValid = false;
    }
    
    // Validate priority
    if (!form.support_priority_id) {
        form.setError('support_priority_id', t('support.validation.priority_required'));
        isValid = false;
    }
    
    // Validate content
    if (!form.content || form.content.trim() === '') {
        form.setError('content', t('support.validation.content_required'));
        isValid = false;
    }
    
    return isValid;
};

const submit = async () => {
    try {
        if (!validateForm()) {
            ToastService.error(t('support.validation.fix_errors'));
            return;
        }
        
        console.log('Submitting ticket with data:', {
            title: form.title,
            category_id: form.support_category_id,
            priority_id: form.support_priority_id,
            content: form.content
        });
        
        await form.post(route('support.store'), {
            preserveScroll: true,
            onSuccess: () => {
                console.log('Ticket created successfully');
                ToastService.success(t('support.ticket_created_successfully'));
                emit('close');
                // The backend will handle the redirect to the ticket page
            },
            onError: (errors) => {
                console.error('Support ticket creation errors:', errors);
                if (errors && typeof errors === 'object') {
                    // Handle validation errors from backend
                    ToastService.error(t('support.ticket_creation_failed'));
                } else {
                    // Handle network or other errors
                    ToastService.error(t('support.ticket_creation_failed'));
                }
            },
            onFinish: () => {
                console.log('Form submission finished');
            }
        });
    } catch (error) {
        console.error('Unexpected error during ticket creation:', error);
        ToastService.error(t('support.ticket_creation_failed'));
    }
};
</script>
