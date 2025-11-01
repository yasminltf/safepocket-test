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

const activeTab = ref('front');
const showWaitingConfirmation = ref(false);
const frontImage = ref(null);
const backImage = ref(null);
const selfieVideo = ref(null);
const shoutoutText = ref(null);
const showInitialState = ref(true);
const isSubmitting = ref(false);
const isSelfieRecording = ref(false);

const tabs = [
    {
        id: 'front',
        name: t('verification.drivingLicense.front'),
        icon: 'personalcard'
    },
    {
        id: 'back',
        name: t('verification.drivingLicense.back'),
        icon: 'personalcard'
    },
    {
        id: 'selfie',
        name: t('verification.drivingLicense.selfie'),
        icon: 'mobile-2'
    }
];

const handleFrontComplete = (image) => {
    frontImage.value = image;
    activeTab.value = 'back';
};

const handleBackComplete = (image) => {
    backImage.value = image;
    activeTab.value = 'selfie';
};

const handleSelfieComplete = (video, shoutout) => {
    selfieVideo.value = video;
    shoutoutText.value = shoutout;
    // Don't clear isSelfieRecording here - let submitVerification handle it to keep tabs hidden
    submitVerification();
};

const handleSelfieRecordingStateChange = (isRecording) => {
    isSelfieRecording.value = isRecording;
};

const submitVerification = () => {
    if (isSubmitting.value) return;
    isSubmitting.value = true;
    // Clear recording state after submitting starts to keep tabs hidden during transition
    isSelfieRecording.value = false;
    
    // Convert base64 data to Blob
    const frontBlob = dataURLtoBlob(frontImage.value);
    const backBlob = dataURLtoBlob(backImage.value);
    const videoBlob = dataURLtoBlob(selfieVideo.value);
    
    // Create FormData
    const formData = new FormData();
    formData.append('id_front', frontBlob, 'license_front.jpg');
    formData.append('id_back', backBlob, 'license_back.jpg');
    formData.append('selfie_video', videoBlob, 'selfie_video.mp4');
    
    // Add the shoutout text
    if (shoutoutText.value) {
        formData.append('shoutout_text', shoutoutText.value);
    }
    
    // Submit to backend
    router.post(route('verification.driver-license'), formData, {
        onSuccess: () => {
            showWaitingConfirmation.value = true;
            isSubmitting.value = false;
        },
        onError: (errors) => {
            console.error('Verification submission failed:', errors);
            isSubmitting.value = false;
            alert(t('verification.submissionFailed'));
        }
    });
};

// Helper function to convert data URL to Blob
const dataURLtoBlob = (dataURL) => {
    if (!dataURL) return null;
    
    // For video data URLs, they might be object URLs
    if (typeof dataURL === 'object' && dataURL instanceof Blob) {
        return dataURL;
    }
    
    // Handle base64 data URLs
    const arr = dataURL.split(',');
    const mime = arr[0].match(/:(.*?);/)[1];
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);
    
    while (n--) {
        u8arr[n] = bstr.charCodeAt(n);
    }
    
    return new Blob([u8arr], { type: mime });
};

const startVerification = () => {
    showInitialState.value = false;
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayoutWithTabs 
                title="Driving License"
                :tabs="(isSelfieRecording || isSubmitting) ? [] : tabs"
                :active-tab="activeTab"
                :back-button-route="route('profile.verification')"
            >
                <!-- Content -->
                <div class="space-y-6">
                    <!-- Initial State -->
                    <div v-if="showInitialState" class="space-y-6 dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 px-12">
                        <div class="text-center space-y-4">
                            <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">{{ t('verification.drivingLicense.title') }}</h2>
                            <p class="dark:text-dark-ex-black3 text-ex-black3 font-semibold text-sm">{{ t('verification.drivingLicense.welcomeDescription') }}</p>
                        </div>

                        <div class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                            <Lottie path="/lottie-files/driving-license.json" :loop="true" />
                        </div>

                        <button @click="startVerification" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                            {{ t('common.continue') }}
                        </button>
                    </div>

                    <!-- Front Step -->
                    <DocumentScan
                        v-if="!showInitialState && activeTab === 'front'"
                        @complete="handleFrontComplete"
                    />

                    <!-- Back Step -->
                    <DocumentScan
                        v-if="!showInitialState && activeTab === 'back'"
                        @complete="handleBackComplete"
                    />

                    <!-- Selfie Step -->
                    <SelfieVideo
                        v-if="!showInitialState && activeTab === 'selfie'"
                        @complete="handleSelfieComplete"
                        @recording-state-change="handleSelfieRecordingStateChange"
                    />
                    
                    <!-- Loading Indicator -->
                    <div v-if="isSubmitting" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded-xl">
                            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success mx-auto"></div>
                            <p class="mt-4 text-center">{{ t('verification.submitting') }}</p>
                        </div>
                    </div>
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