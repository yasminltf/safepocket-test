<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const form = ref({
    old_password: '',
    new_password: '',
    new_password_confirmation: '',
});

const errors = ref({});
const processing = ref(false);

const updatePassword = () => {
    processing.value = true;
    router.post(route('profile.security.update-password'), form.value, {
        preserveScroll: true,
        onSuccess: () => {
            form.value = {
                old_password: '',
                new_password: '',
                new_password_confirmation: '',
            };
            router.visit(route('profile.security'));
        },
        onError: (e) => {
            errors.value = e;
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>

<template>
    <AppLayout>
        <ProfileLayout :title="$t('settings.changePassword')" backRoute="profile.security">
            <div class="space-y-6 p-4">
                <form @submit.prevent="updatePassword" class="space-y-6">
                    <!-- Old Password -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <label class="text-sm text-ex-gray4 mb-2 block">{{ $t('settings.oldPassword') }}</label>
                        <TextInput
                            v-model="form.old_password"
                            type="password"
                            :error="errors.old_password"
                            class="w-full"
                            :placeholder="$t('settings.enterOldPassword')"
                        />
                        <div v-if="errors.old_password" class="text-ex-error text-sm mt-1">
                            {{ errors.old_password }}
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <label class="text-sm text-ex-gray4 mb-2 block">{{ $t('settings.newPassword') }}</label>
                        <TextInput
                            v-model="form.new_password"
                            type="password"
                            :error="errors.new_password"
                            class="w-full"
                            :placeholder="$t('settings.enterNewPassword')"
                        />
                        <div v-if="errors.new_password" class="text-ex-error text-sm mt-1">
                            {{ errors.new_password }}
                        </div>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <label class="text-sm text-ex-gray4 mb-2 block">{{ $t('settings.confirmNewPassword') }}</label>
                        <TextInput
                            v-model="form.new_password_confirmation"
                            type="password"
                            :error="errors.new_password_confirmation"
                            class="w-full"
                            :placeholder="$t('settings.reEnterNewPassword')"
                        />
                        <div v-if="errors.new_password_confirmation" class="text-ex-error text-sm mt-1">
                            {{ errors.new_password_confirmation }}
                        </div>
                    </div>

                    <!-- Save Button -->
                    <PrimaryButton
                        type="submit"
                        class="w-full"
                        :disabled="processing"
                    >
                        <Icon v-if="processing" name="loader-2" class="animate-spin mr-2" />
                        {{ $t('common.save') }}
                    </PrimaryButton>
                </form>
            </div>
        </ProfileLayout>
    </AppLayout>
</template> 