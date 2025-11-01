<script setup>
import { ref, onMounted, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import DocumentScan from './Components/DocumentScan.vue';
import SelfieVideo from './Components/SelfieVideo.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import Icon from '@/Components/Icon.vue';
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';


const { t } = useI18n();
const page = usePage();

const activeTab = ref('document');
const showWaitingConfirmation = ref(false);
const documentFile = ref(null);
const selfieFile = ref(null);
const shoutoutText = ref(null);
const showInitialState = ref(true);
const isSubmitting = ref(false);
const isSelfieRecording = ref(false);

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

const handleDocumentComplete = (file) => {
    documentFile.value = file;
    activeTab.value = 'selfie';
};

const handleSelfieComplete = (file, shoutout) => {
    selfieFile.value = file;
    shoutoutText.value = shoutout;
    // Don't clear isSelfieRecording here - let submitVerification handle it to keep tabs hidden
    submitVerification();
};

const handleSelfieRecordingStateChange = (isRecording) => {
    console.log('Passport: Recording state changed to:', isRecording);
    isSelfieRecording.value = isRecording;
};

const visibleTabs = computed(() => {
    const result = (isSelfieRecording.value || isSubmitting.value) ? [] : tabs;
    console.log('Passport: Visible tabs:', result, 'isSelfieRecording:', isSelfieRecording.value, 'isSubmitting:', isSubmitting.value);
    return result;
});

const submitVerification = () => {
    if (isSubmitting.value) return;
    isSubmitting.value = true;
    // Clear recording state after submitting starts to keep tabs hidden during transition
    isSelfieRecording.value = false;
    
    try {
        if (!documentFile.value || !selfieFile.value) {
            throw new Error('Document or selfie file is missing');
        }
        
        // Validate files
        if (!(documentFile.value instanceof File) || documentFile.value.size === 0) {
            throw new Error('Invalid document file');
        }
        
        if (!(selfieFile.value instanceof File) || selfieFile.value.size === 0) {
            throw new Error('Invalid selfie file');
        }
        
        // Debug file objects
        console.log('Document file:', documentFile.value);
        console.log('Document file type:', documentFile.value.type);
        console.log('Document file size:', documentFile.value.size);
        
        console.log('Selfie file:', selfieFile.value);
        console.log('Selfie file type:', selfieFile.value.type);
        console.log('Selfie file size:', selfieFile.value.size);
        
        // Create FormData
        const formData = new FormData();
        formData.append('id_front', documentFile.value, 'passport_front.jpg');
        
        // Use the correct file extension based on the MIME type
        const videoFileExtension = selfieFile.value.type.startsWith('video/mp4') ? 'mp4' : 'webm';
        formData.append('selfie_video', selfieFile.value, `selfie_video.${videoFileExtension}`);
        
        // Add the shoutout text
        if (shoutoutText.value) {
            formData.append('shoutout_text', shoutoutText.value);
        }

        // Debug FormData contents
        console.log('Form data created with:');
        for (const pair of formData.entries()) {
            console.log(pair[0], pair[1], 'type:', pair[1].type, 'size:', pair[1].size);
        }
        
        // Use Inertia's router for form submission - this handles redirects properly
        console.log('Submitting with Inertia to:', route('verification.passport'));
        
        // Inertia handles CSRF tokens automatically, no need to manually set them
        
        // Use Inertia's router for form submission - this handles redirects properly
        console.log('Submitting with Inertia to:', route('verification.passport'));
        router.post(route('verification.passport'), formData, {
            forceFormData: true,
            onSuccess: () => {
                console.log('Submission successful');
                showWaitingConfirmation.value = true;
                isSubmitting.value = false;
            },
            onError: (errors) => {
                console.error('Submission failed with errors:', errors);
                
                // Display validation errors if any
                if (Object.keys(errors).length > 0) {
                    const errorMessages = Object.values(errors).flat().join('\n');
                    alert(errorMessages);
                } else {
                    alert(t('verification.submissionFailed'));
                }
                
                isSubmitting.value = false;
            },
            onFinish: () => {
                console.log('Submission finished');
                isSubmitting.value = false;
            }
        });
    } catch (error) {
        console.error('Error processing verification data:', error);
        isSubmitting.value = false;
        alert(t('verification.submissionFailed'));
    }
};

const startVerification = () => {
    showInitialState.value = false;
};

// Component mounted
onMounted(() => {
    // Component is ready
});
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayoutWithTabs 
                title="Passport"
                :tabs="visibleTabs"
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
                        @recording-state-change="handleSelfieRecordingStateChange"
                    />
                    
                    <!-- Loading Indicator -->
                    <div v-if="isSubmitting" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50">
                        <div class="bg-ex-white dark:bg-dark-ex-white p-6 rounded-xl">
                            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success dark:border-dark-ex-success mx-auto"></div>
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