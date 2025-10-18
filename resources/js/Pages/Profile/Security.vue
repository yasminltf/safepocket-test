<script setup>
import {ref} from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import PinCodeInfoModal from '@/Components/Modals/PinCodeInfoModal.vue';
import TwoFactorModal from '@/Components/Modals/TwoFactorModal.vue';
import {router} from '@inertiajs/vue3';
import Google2FactorModal from "@/Components/Modals/Google2FactorModal.vue";
import { useI18n } from 'vue-i18n';
const { t } = useI18n();
import {useToast} from '@/composables/useToast';

const {showSuccess} = useToast();

const props = defineProps({
    emailTwoFactorEnabled: {
        type: Boolean,
        default: false
    },
    googleTwoFactorEnabled: {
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

const emailTwoFactorEnabled = ref(props.emailTwoFactorEnabled);
const googleTwoFactorEnabled = ref(props.googleTwoFactorEnabled);
const pinCodeEnabled = ref(props.pinEnabled);
const showPinCodeInfo = ref(false);
const showTwoFactorModal = ref(false);
const showGoogleTwoFactorModal = ref(false);

const handleEmailTwoFactorClick = () => {
    if (!emailTwoFactorEnabled.value) {
        showTwoFactorModal.value = true;
    } else {
        // Show confirmation dialog for disabling 2FA
        if (confirm(t('settings.disableEmail2faConfirm'))) {
            router.post(route('profile.security.disable-2fa'), {}, {
                preserveScroll: true,
                onSuccess: () => {
                    emailTwoFactorEnabled.value = false;
                }
            });
        }
    }
};

const handleGoogleTwoFactorClick = async () => {
    if (!googleTwoFactorEnabled.value) {
        showGoogleTwoFactorModal.value = true;
    } else {
        if (confirm(t('settings.disableGoogle2faConfirm'))) {
            try {
                const response = await axios.post(route('profile.security.disable-google-2fa'));
                if (response.data.success) {
                    showSuccess(t('toast.google2faDisabled'))
                    googleTwoFactorEnabled.value = false;
                }
            } catch (e) {
                console.error(e);
            }
        }
    }
};

const handleTwoFactorConfirm = () => {
    googleTwoFactorEnabled.value = true;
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
                                    <Icon name="Lock-3" size="2xl"/>
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{
                                        $t('settings.password')
                                    }}</span>
                            </div>
                            <Icon name="Edit-Square-3" class="text-ex-gray4" size="xl"/>
                        </div>
                    </div>

                    <!-- Email 2FA -->
<!--                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"-->
<!--                         @click="handleEmailTwoFactorClick">-->
<!--                        <div class="flex items-center justify-between">-->
<!--                            <div class="flex items-center gap-4">-->
<!--                                <div class="text-ex-gray4">-->
<!--                                    <Icon name="shield-tick" size="2xl"/>-->
<!--                                </div>-->
<!--                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{-->
<!--                                        $t('settings.email2fa')-->
<!--                                    }}</span>-->
<!--                            </div>-->
<!--                            <div class="text-ex-gray4" :class="{ 'text-ex-success': emailTwoFactorEnabled }">-->
<!--                                {{ emailTwoFactorEnabled ? $t('common.on') : $t('common.off') }}-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->

                    <!-- Google Authenticator -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                         @click="handleGoogleTwoFactorClick">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="shield-security" size="2xl"/>
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{
                                        $t('settings.google2fa')
                                    }}</span>
                            </div>
                            <div class="text-ex-gray4" :class="{ 'text-ex-success': googleTwoFactorEnabled }">
                                {{ googleTwoFactorEnabled ? $t('common.on') : $t('common.off') }}
                            </div>
                        </div>
                    </div>

                    <!-- PIN Code -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                         @click="handlePinCodeClick">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="key-square" size="2xl"/>
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{
                                        $t('settings.pinCode')
                                    }}</span>
                            </div>
                            <div class="text-ex-gray4" :class="{ 'text-ex-success': pinCodeEnabled }">
                                {{ pinCodeEnabled ? $t('common.on') : $t('common.off') }}
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <PinCodeInfoModal
                v-if="!pinCodeEnabled"
                v-model:show="showPinCodeInfo"
            />

            <TwoFactorModal
                v-model:show="showTwoFactorModal"
                :user-email="userEmail"
                @confirm="handleTwoFactorConfirm"
            />

            <Google2FactorModal
                v-model:show="showGoogleTwoFactorModal"
                :user-email="userEmail"
                @confirm="handleTwoFactorConfirm"
            />
        </div>
    </AppLayout>
</template>
