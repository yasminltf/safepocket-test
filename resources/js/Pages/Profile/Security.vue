<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import PinCodeInfoModal from '@/Components/Modals/PinCodeInfoModal.vue';
import TwoFactorModal from '@/Components/Modals/TwoFactorModal.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    twoFactorEnabled: {
        type: Boolean,
        default: false
    },
    pinEnabled: {
        type: Boolean,
        default: false
    },
    userEmail: {
        type: String,
        required: true
    }
});

const twoFactorEnabled = ref(props.twoFactorEnabled);
const pinCodeEnabled = ref(props.pinEnabled);
const showPinCodeInfo = ref(false);
const showTwoFactorModal = ref(false);

const handleTwoFactorClick = () => {
    if (!twoFactorEnabled.value) {
        showTwoFactorModal.value = true;
    } else {
        // Show confirmation dialog for disabling 2FA
        if (confirm('Are you sure you want to disable 2-step verification? This will make your account less secure.')) {
            router.post(route('profile.security.disable-2fa'), {}, {
                preserveScroll: true,
                onSuccess: () => {
                    twoFactorEnabled.value = false;
                }
            });
        }
    }
};

const handleTwoFactorConfirm = () => {
    twoFactorEnabled.value = true;
    showTwoFactorModal.value = false;
};

const handlePinCodeClick = () => {
    if (pinCodeEnabled.value) {
        router.visit(route('profile.security.forgot-pin'));
    } else {
        showPinCodeInfo.value = true;
    }
};
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout :title="$t('settings.security')" backRoute="profile.settings">
                <div class="space-y-4">
                    <!-- Password -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="router.visit(route('profile.security.password'))">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="Lock-3" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.password') }}</span>
                            </div>
                            <Icon name="Edit-Square-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>

                    <!-- 2FA -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="handleTwoFactorClick">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="shield-tick" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.twoFactor') }}</span>
                            </div>
                            <div class="text-ex-gray4" :class="{ 'text-ex-success': twoFactorEnabled }">
                                {{ twoFactorEnabled ? $t('common.on') : $t('common.off') }}
                            </div>
                        </div>
                    </div>

                    <!-- PIN Code -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="handlePinCodeClick">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="key-square" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.pinCode') }}</span>
                            </div>
                            <div class="text-ex-gray4" :class="{ 'text-ex-success': pinCodeEnabled }">
                                {{ pinCodeEnabled ? $t('common.on') : $t('common.off') }}
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- PIN Code Info Modal -->
            <PinCodeInfoModal
                v-if="!pinCodeEnabled"
                v-model:show="showPinCodeInfo"
            />

            <!-- Two Factor Modal -->
            <TwoFactorModal
                v-model:show="showTwoFactorModal"
                :user-email="userEmail"
                @confirm="handleTwoFactorConfirm"
            />
        </div>
    </AppLayout>
</template> 