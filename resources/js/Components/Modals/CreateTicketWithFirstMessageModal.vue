<template>
    <BaseModal :show="show" @close="$emit('close')" :title="$t('support.create_ticket')">
        <form @submit.prevent="submit" class="p-4 space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5 mb-1">{{ $t('support.form.title') }} *</label>
                <input 
                    type="text" 
                    v-model="form.title" 
                    id="title" 
                    required
                    class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-ex-black1 dark:text-dark-ex-black3 placeholder-ex-gray4 dark:placeholder-dark-ex-gray4 focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent"
                    :class="{ 'border-ex-error': form.errors.title }"
                />
                <InputError :message="form.errors.title" class="mt-1" />
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5 mb-1">{{ $t('support.form.category') }}</label>
                <select v-model="form.support_category_id" id="category" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-ex-black1 dark:text-dark-ex-black3 focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent">
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </select>
                <InputError :message="form.errors.support_category_id" class="mt-1" />
            </div>
            <div>
                <label for="priority" class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5 mb-1">{{ $t('support.form.priority') }}</label>
                <select v-model="form.support_priority_id" id="priority" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-ex-black1 dark:text-dark-ex-black3 focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent">
                    <option v-for="priority in priorities" :key="priority.id" :value="priority.id">{{ priority.name }}</option>
                </select>
                <InputError :message="form.errors.support_priority_id" class="mt-1" />
            </div>
             <div>
                <label for="content" class="block text-sm font-medium text-ex-gray5 dark:text-dark-ex-gray5 mb-1">{{ $t('support.form.message') }}</label>
                <textarea v-model="form.content" id="content" rows="4" class="w-full bg-ex-gray1 dark:bg-dark-ex-white border border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg py-3 px-4 text-ex-black1 dark:text-dark-ex-black3 focus:outline-none focus:ring-2 focus:ring-ex-info focus:border-transparent" disabled></textarea>
                <InputError :message="form.errors.content" class="mt-1" />
            </div>
            <div class="pt-4">
                 <button 
                    type="submit" 
                    :disabled="isSubmitting"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                >
                    <div v-if="isSubmitting" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                    {{ isSubmitting ? $t('common.submitting') : $t('support.submit_ticket') }}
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
import { watch, onMounted, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';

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

// AJAX submission state
const isSubmitting = ref(false);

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
        
        if (isSubmitting.value) {
            return; // Prevent double submission
        }
        
        isSubmitting.value = true;
        
        console.log('Submitting ticket with data:', {
            title: form.title,
            category_id: form.support_category_id,
            priority_id: form.support_priority_id,
            content: form.content
        });
        
        // Prepare form data
        const formData = new FormData();
        formData.append('title', form.title);
        formData.append('content', form.content);
        formData.append('support_category_id', form.support_category_id);
        formData.append('support_priority_id', form.support_priority_id);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        // Make AJAX request
        const response = await axios.post(route('support.store'), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
                'Accept': 'application/json',
            }
        });
        
        console.log('Ticket created successfully:', response.data);
        ToastService.success(t('support.ticket_created_successfully'));
        
        // Close modal
        emit('close');
        
        // Redirect to the ticket conversation page
        if (response.data.ticket_id) {
            window.location.href = route('support.show', response.data.ticket_id);
        } else {
            // Fallback redirect
            window.location.href = route('support.index');
        }
        
    } catch (error) {
        console.error('Error creating support ticket:', error);
        
        if (error.response?.data?.errors) {
            // Handle validation errors
            const errors = error.response.data.errors;
            Object.keys(errors).forEach(field => {
                form.setError(field, errors[field][0]);
            });
            ToastService.error(t('support.validation.fix_errors'));
        } else if (error.response?.data?.message) {
            // Handle server error message
            ToastService.error(error.response.data.message);
        } else {
            // Handle network or other errors
            ToastService.error(t('support.ticket_creation_failed'));
        }
    } finally {
        isSubmitting.value = false;
    }
};
</script>
