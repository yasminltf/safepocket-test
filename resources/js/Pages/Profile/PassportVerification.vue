<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import DocumentScan from './Components/DocumentScan.vue';
import SelfieVideo from './Components/SelfieVideo.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import Icon from '@/Components/Icon.vue';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const activeTab = ref('document');
const showWaitingConfirmation = ref(false);
const documentImage = ref(null);
const selfieVideo = ref(null);
const showInitialState = ref(true);

const tabs = [
    {
        id: 'document',
        name: t('verification.passport.document'),
        icon: 'personalcard'
    },
    {
        id: 'selfie',
        name: t('verification.passport.selfie'),
        icon: 'mobile-2'
    }
];

const handleDocumentComplete = (image) => {
    documentImage.value = image;
    activeTab.value = 'selfie';
};

const handleSelfieComplete = (video) => {
    selfieVideo.value = video;
    // Navigate back to verification page with status
    router.visit(route('profile.verification'), {
        method: 'get',
        data: { 
            verificationMethod: 'passport',
            status: 'pending'
        },
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            showWaitingConfirmation.value = true;
        }
    });
};

const startVerification = () => {
    showInitialState.value = false;
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayoutWithTabs 
                title="Passport"
                :tabs="tabs"
                :active-tab="activeTab"
                :back-button-route="route('profile.verification')"
            >
                <!-- Content -->
                <div class="space-y-6">
                    <!-- Initial State -->
                    <div v-if="showInitialState" class="space-y-6 dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 px-12">
                        <div class="text-center space-y-4">
                            <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">{{ t('verification.passport.title') }}</h2>
                            <p class="dark:text-dark-ex-black3 text-ex-black3 font-semibold text-sm">{{ t('verification.passport.welcomeDescription') }}</p>
                        </div>

                        <div class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                            <Lottie path="/lottie-files/passport.json" :loop="true" />
                        </div>

                        <button @click="startVerification" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                            {{ t('common.continue') }}
                        </button>
                    </div>

                    <!-- Document Step -->
                    <DocumentScan
                        v-if="!showInitialState && activeTab === 'document'"
                        @complete="handleDocumentComplete"
                    />

                    <!-- Selfie Step -->
                    <SelfieVideo
                        v-if="!showInitialState && activeTab === 'selfie'"
                        @complete="handleSelfieComplete"
                    />
                </div>
            </ProfileLayoutWithTabs>

            <!-- Waiting Confirmation Modal -->
            <WaitingConfirmation
                v-if="showWaitingConfirmation"
                v-model:show="showWaitingConfirmation"
            />
        </div>
    </AppLayout>
</template> 