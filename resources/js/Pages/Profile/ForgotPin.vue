<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const processing = ref(false);

const createTicket = () => {
    processing.value = true;
    router.post(route('profile.security.forgot-pin-ticket'), {}, {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('profile.security'));
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>

<template>
    <AppLayout>
        <ProfileLayout :title="$t('settings.forgotPincode')" backRoute="profile.security">
            <div class="p-4 space-y-6">
                <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                    <div class="flex flex-col items-center justify-center space-y-6">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="headphones-2" size="5xl" />
                        </div>
                        <p class="text-center text-ex-black3 dark:text-dark-ex-black3">
                            {{ $t('settings.forgotPinDescription') }}
                        </p>
                    </div>
                </div>

                <button @click="createTicket"
                    class="w-full bg-ex-success flex items-center justify-center gap-2 dark:bg-dark-ex-success text-ex-white dark:text-ex-white rounded-2xl p-4"
                    :disabled="processing">
                    <Icon name="Message-3" size="xl" />
                    {{ $t('common.ticket') }}
                </button>
            </div>
        </ProfileLayout>
    </AppLayout>
</template>