<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import LanguageModal from '@/Components/Modals/LanguageModal.vue';
import { useDarkMode } from '@/composables/useDarkMode';
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const { isDark, toggleDarkMode } = useDarkMode();
const showLanguageModal = ref(false);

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

const currentLanguage = ref(usePage().props.locale || 'en');

const handleLanguageChange = (lang) => {
    currentLanguage.value = lang;
    router.post(route('profile.update-language'), { language: lang }, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            showLanguageModal.value = false;
        },
        onError: () => {
            currentLanguage.value = usePage().props.locale;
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
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout :title="$t('menu.settings')">
                <div class="space-y-4">
                    <!-- Dark Mode Toggle -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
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
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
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
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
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
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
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
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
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

                    <!-- Delete Account -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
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

            <!-- Language Modal -->
            <LanguageModal
                :title="$t('settings.language')"
                :subtitle="$t('settings.languageDescription')"
                v-model:show="showLanguageModal"
                :languages="languages"
                :current-language="currentLanguage"
                @select="handleLanguageChange"
            />
        </div>
    </AppLayout>
</template>
