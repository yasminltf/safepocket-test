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
                        <div class="w-24 h-24 flex items-center justify-center">
                            <Icon name="headphones" class="text-ex-gray4" size="4xl" />
                        </div>
                        <p class="text-center text-ex-gray4">
                            {{ $t('settings.forgotPinDescription') }}
                        </p>
                    </div>
                </div>

                <PrimaryButton
                    @click="createTicket"
                    class="w-full"
                    :disabled="processing"
                >
                    <Icon v-if="processing" name="loader-2" class="animate-spin mr-2" />
                    {{ $t('common.ticket') }}
                </PrimaryButton>
            </div>
        </ProfileLayout>
    </AppLayout>
</template> 