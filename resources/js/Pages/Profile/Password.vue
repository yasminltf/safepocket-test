<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { useToast } from '@/composables/useToast';
import axios from 'axios';

const props = defineProps({
    hasPassword: {
        type: Boolean,
        default: true
    },
    socialProvider: {
        type: String,
        default: null
    }
});

const form = ref({
    old_password: '',
    new_password: '',
    new_password_confirmation: '',
});

const errors = ref({});
const processing = ref(false);
const { showSuccess, showError } = useToast();

const updatePassword = async () => {
    processing.value = true;
    errors.value = {};
    
    // Validate required fields
    if (props.hasPassword && !form.value.old_password) {
        errors.value.old_password = ['Old password is required'];
        processing.value = false;
        return;
    }
    
    if (!form.value.new_password) {
        errors.value.new_password = ['New password is required'];
        processing.value = false;
        return;
    }
    
    if (!form.value.new_password_confirmation) {
        errors.value.new_password_confirmation = ['Password confirmation is required'];
        processing.value = false;
        return;
    }
    
    if (form.value.new_password !== form.value.new_password_confirmation) {
        errors.value.new_password_confirmation = ['Passwords do not match'];
        processing.value = false;
        return;
    }
    
    // Always include old_password if user has a password (not social login)
    const formData = props.hasPassword ? {
        old_password: form.value.old_password,
        new_password: form.value.new_password,
        new_password_confirmation: form.value.new_password_confirmation,
    } : {
        new_password: form.value.new_password,
        new_password_confirmation: form.value.new_password_confirmation,
    };
    
    try {
        const response = await axios.post(route('profile.security.update-password'), formData);
        
        // Clear form
        form.value = {
            old_password: '',
            new_password: '',
            new_password_confirmation: '',
        };
        
        // Show success message
        showSuccess(response.data.message);
        
        // Redirect back to security page
        router.visit(route('profile.security'));
        
    } catch (error) {
        if (error.response?.status === 422) {
            // Validation errors
            errors.value = error.response.data.errors;
        } else {
            // Other errors
            showError('An error occurred. Please try again.');
        }
    } finally {
        processing.value = false;
    }
};

const getProviderName = () => {
    if (props.socialProvider === 'google') return 'Google';
    if (props.socialProvider === 'facebook') return 'Facebook';
    return props.socialProvider;
};
</script>

<template>
    <AppLayout>
        <ProfileLayout :title="hasPassword ? $t('settings.changePassword') : $t('settings.createPassword')" backRoute="profile.security">
            <div class="space-y-6 p-4 bg-ex-white dark:bg-dark-ex-white rounded-2xl">
                <!-- Description for social login users without password -->
                <div v-if="!hasPassword && socialProvider" class="p-4 bg-ex-info/10 rounded-xl border border-ex-info/20">
                    <div class="flex items-start gap-3">
                        <div class="text-ex-info mt-1">
                            <Icon name="Info-Square" size="xl" />
                        </div>
                        <div>
                            <p class="text-ex-black1 dark:text-dark-ex-black1 text-sm">
                                {{ $t('settings.noPasswordDescription', { provider: getProviderName() }) }}
                            </p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="updatePassword" class="space-y-6">
                    <!-- Old Password (only if user has password) -->
                    <div v-if="hasPassword" class="">
                        <TextInput 
                            icon="Lock-3" 
                            :label="$t('settings.oldPassword')" 
                            v-model="form.old_password" 
                            type="password" 
                            :error="Array.isArray(errors.old_password) ? errors.old_password[0] : errors.old_password"
                            class="w-full" 
                            :placeholder="$t('settings.enterOldPassword')" 
                            required
                        />
                    </div>

                    <!-- New Password -->
                    <div class="">
                        <TextInput 
                            icon="Lock-3" 
                            :label="$t('settings.newPassword')" 
                            v-model="form.new_password" 
                            type="password" 
                            :error="Array.isArray(errors.new_password) ? errors.new_password[0] : errors.new_password"
                            class="w-full" 
                            :placeholder="$t('settings.enterNewPassword')" 
                            required
                        />
                    </div>

                    <!-- Confirm New Password -->
                    <div class="">
                        <TextInput 
                            icon="Lock-3" 
                            :label="$t('settings.confirmNewPassword')" 
                            v-model="form.new_password_confirmation" 
                            type="password"
                            :error="Array.isArray(errors.new_password_confirmation) ? errors.new_password_confirmation[0] : errors.new_password_confirmation"
                            class="w-full"
                            :placeholder="$t('settings.reEnterNewPassword')" 
                            required
                        />
                    </div>

                    <!-- Save Button -->
                    <button type="submit" :disabled="processing" class="w-full py-4 text-lg bg-ex-success rounded-xl flex items-center justify-center gap-2 disabled:opacity-50">
                        <div v-if="processing" class="text-ex-white">
                            <Icon name="Loading-3" class="animate-spin" />
                        </div>
                        <div v-else class="text-ex-white">
                            <Icon name="Tick-Square-3" />
                        </div>
                        <span class="text-ex-white">
                            {{ hasPassword ? $t('common.save') : $t('settings.createPassword') }}
                        </span>
                    </button>
                </form>
            </div>
        </ProfileLayout>
    </AppLayout>
</template>