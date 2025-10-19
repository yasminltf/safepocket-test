<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import LanguageModal from '@/Components/Modals/LanguageModal.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { useDarkMode } from '@/composables/useDarkMode';
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { useToast } from '@/composables/useToast';
import axios from 'axios';

const { isDark, toggleDarkMode } = useDarkMode();
const showLanguageModal = ref(false);
const showInviteModal = ref(false);
const inviteEmail = ref('');
const inviteLoading = ref(false);
const { showError, showSuccess } = useToast();

const props = defineProps(
    {
        languages: {
            type: Object,
            required: true
        }
    }
);

let languages = {};

props.languages.forEach((language) => {
    languages[language.key] = {
        name: language.name,
        active: language.active
    };
});

const currentLanguage = ref(localStorage.getItem('language') || usePage().props.locale || 'en');

const handleLanguageChange = (lang) => {
    currentLanguage.value = lang;
    // Update localStorage immediately for consistency across components
    localStorage.setItem('language', lang);
    
    router.post(route('profile.update-language'), { language: lang }, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            showLanguageModal.value = false;
        },
        onError: () => {
            currentLanguage.value = usePage().props.locale;
            // Revert localStorage on error
            localStorage.setItem('language', usePage().props.locale);
        }
    });
};

const goToSecurity = () => {
    router.visit(route('profile.security'));
};

const goToDevices = () => {
    router.visit(route('profile.devices'));
};

const goToDiscountCodes = () => {
    router.visit(route('profile.discount-codes'));
};

const goToDeleteAccount = () => {
    router.visit(route('profile.delete-account'));
};

const sendInvite = async () => {
    if (!inviteEmail.value) return;
    inviteLoading.value = true;

    try {
        await axios.post(route('profile.invite'), { email: inviteEmail.value });
        inviteEmail.value = '';
        showInviteModal.value = false;
        showSuccess(t('invite.success'));
    }
    catch (error) {
        showError(error.response.data.message);
        console.error('Failed to send invite:', error);
    } finally {
        inviteLoading.value = false;
    }
};

// Tour steps for Settings page
const settingsTourSteps = [
    {
        key: 'darkMode',
        selector: '.dark-mode-toggle',
        position: 'bottom'
    },
    {
        key: 'language',
        selector: '.language-selection',
        position: 'bottom'
    },
    {
        key: 'security',
        selector: '.security-settings',
        position: 'bottom'
    },
    {
        key: 'devices',
        selector: '.device-management',
        position: 'bottom'
    },
    {
        key: 'discountCodes',
        selector: '.discount-codes',
        position: 'bottom'
    },
    {
        key: 'inviteFriend',
        selector: '.invite-friend',
        position: 'bottom'
    },
    {
        key: 'deleteAccount',
        selector: '.delete-account',
        position: 'bottom'
    }
];
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout :title="$t('menu.settings')">
                <div class="space-y-4">
                    <!-- Dark Mode Toggle -->
                    <div class="dark-mode-toggle dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="moon" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.darkMode') }}</span>
                            </div>
                            <button @click="toggleDarkMode" class="relative">
                                <div class="w-14 h-8 bg-ex-gray4 rounded-full transition-colors duration-200"
                                    :class="{ 'bg-ex-success': isDark }">
                                    <div class="absolute top-1 left-1 bg-white w-6 h-6 rounded-full transition-transform duration-200"
                                        :class="{ 'translate-x-6': isDark }"></div>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- Language Selection -->
                    <div class="language-selection dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="showLanguageModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="translate" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.language') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-success">{{ languages[currentLanguage].name }}</span>
                                <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                            </div>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="security-settings dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="goToSecurity">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="security-2" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.security') }}</span>
                            </div>
                            <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>

                    <!-- Devices -->
                    <div class="device-management dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="goToDevices">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="monitor-mobbile" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.devices') }}</span>
                            </div>
                            <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>

                    <!-- Discount Codes -->
                    <div class="discount-codes dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="goToDiscountCodes">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="tag" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('settings.discountCodes') }}</span>
                            </div>
                            <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>

                    <!-- Invite a Friend -->
                    <div class="invite-friend dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="showInviteModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-success">
                                    <Icon name="send-2" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('invite.title') }}</span>
                            </div>
                            <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>

                    <!-- Delete Account -->
                    <div class="delete-account dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="goToDeleteAccount">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-error">
                                    <Icon name="trash" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('deleteAccount.title') }}</span>
                            </div>
                            <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>
                </div>

            </ProfileLayout>

            <!-- Invite User Modal -->
            <BaseModal
                :title="$t('invite.title')"
                v-model:show="showInviteModal"
            >
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="text-ex-gray4">
                            <Icon name="send-2" size="2xl" />
                        </div>
                        <div class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ $t('invite.subtitle') }}</div>
                    </div>
                    <div>
                        <label class="block text-sm text-ex-gray3 mb-2">{{ $t('invite.emailLabel') }}</label>
                        <input
                            v-model="inviteEmail"
                            type="email"
                            class="w-full rounded-xl border border-ex-gray5 dark:bg-dark-ex-white bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-ex-success"
                            placeholder="friend@example.com"
                        />
                    </div>
                    <div class="flex justify-end gap-3">
                        <button
                            type="button"
                            class="px-4 py-2 rounded-xl border border-ex-gray5 text-ex-gray3"
                            @click="showInviteModal = false"
                        >
                            {{ $t('common.cancel') }}
                        </button>
                        <button
                            type="button"
                            class="px-4 py-2 rounded-xl bg-ex-success text-white disabled:opacity-60"
                            :disabled="inviteLoading || !inviteEmail"
                            @click="sendInvite"
                        >
                            {{ inviteLoading ? $t('invite.sending') : $t('invite.send') }}
                        </button>
                    </div>
                </div>
            </BaseModal>

            <!-- Language Modal -->
            <LanguageModal
                :title="$t('settings.language')"
                :subtitle="$t('settings.languageDescription')"
                v-model:show="showLanguageModal"
                :languages="languages"
                :current-language="currentLanguage"
                @select="handleLanguageChange"
            />

            <!-- Settings Tour -->
            <OnboardingTour
                tour-name="settings"
                :steps="settingsTourSteps"
                :auto-start="true"
                @tour-completed="() => console.log('Settings tour completed')"
                @tour-skipped="() => console.log('Settings tour skipped')"
                @tour-closed="() => console.log('Settings tour closed')"
            />
        </div>
    </AppLayout>
</template>
