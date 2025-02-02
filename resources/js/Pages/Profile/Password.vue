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
            <div class="space-y-6 p-4 bg-ex-white dark:bg-dark-ex-white rounded-2xl">
                <form @submit.prevent="updatePassword" class="space-y-6">
                    <!-- Old Password -->
                    <div class="">
                        <TextInput icon="Lock-3" :label="$t('settings.oldPassword')" v-model="form.old_password" type="password" :error="errors.old_password"
                            class="w-full" :placeholder="$t('settings.enterOldPassword')" />
                        <div v-if="errors.old_password" class="text-ex-error text-sm mt-1">
                            {{ errors.old_password }}
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="">
                        <TextInput icon="Lock-3" :label="$t('settings.newPassword')" v-model="form.new_password" type="password" :error="errors.new_password"
                            class="w-full" :placeholder="$t('settings.enterNewPassword')" />
                        <div v-if="errors.new_password" class="text-ex-error text-sm mt-1">
                            {{ errors.new_password }}
                        </div>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="">
                        <TextInput icon="Lock-3" :label="$t('settings.confirmNewPassword')" v-model="form.new_password_confirmation" type="password"
                            :error="errors.new_password_confirmation" class="w-full"
                            :placeholder="$t('settings.reEnterNewPassword')" />
                        <div v-if="errors.new_password_confirmation" class="text-ex-error text-sm mt-1">
                            {{ errors.new_password_confirmation }}
                        </div>
                    </div>

                    <!-- Save Button -->
                    <button type="submit" class="w-full py-4 text-lg bg-ex-success rounded-xl flex items-center justify-center gap-2">
                        <Icon name="Tick-Square-3" />
                        {{ $t('common.save') }}
                    </button>
                </form>
            </div>
        </ProfileLayout>
    </AppLayout>
</template>