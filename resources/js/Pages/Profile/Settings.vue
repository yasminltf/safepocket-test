<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import LanguageModal from '@/Components/Modals/LanguageModal.vue';
import { useDark, useToggle } from '@vueuse/core';
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const isDark = useDark();
const toggleDark = useToggle(isDark);
const showLanguageModal = ref(false);

const languages = {
    'en': 'English',
    'et': 'Estonian',
    'ru': 'Russian'
};

const currentLanguage = ref(usePage().props.locale || 'en');

const handleLanguageChange = (lang) => {
    currentLanguage.value = lang;
    router.post(route('profile.update-language'), { language: lang }, {
        preserveScroll: true,
        onSuccess: () => {
            showLanguageModal.value = false;
        }
    });
};

const goToSecurity = () => {
    router.visit(route('profile.security'));
};

const goToDevices = () => {
    router.visit(route('profile.devices'));
};
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout title="Setting">
                <div class="space-y-4">
                    <!-- Dark Mode Toggle -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-ex-gray4">
                                    <Icon name="moon" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">Dark Mode</span>
                            </div>
                            <button @click="toggleDark()" class="relative">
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
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">Language</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-success">{{ languages[currentLanguage] }}</span>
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
                                    <Icon name="shield-tick" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">Security</span>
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
                                    <Icon name="mobile" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">Devices</span>
                            </div>
                            <Icon name="arrow-right-3" class="text-ex-gray4" size="xl" />
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Language Modal -->
            <LanguageModal
                v-model:show="showLanguageModal"
                :current-language="currentLanguage"
                @select="handleLanguageChange"
            />
        </div>
    </AppLayout>
</template> 