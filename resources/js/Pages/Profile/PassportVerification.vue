<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import DocumentScan from './Components/DocumentScan.vue';
import SelfieVideo from './Components/SelfieVideo.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import Icon from '@/Components/Icon.vue';
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import axios from 'axios';

const { t } = useI18n();
const page = usePage();

const activeTab = ref('document');
const showWaitingConfirmation = ref(false);
const documentFile = ref(null);
const selfieFile = ref(null);
const showInitialState = ref(true);
const isSubmitting = ref(false);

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

const handleSelfieComplete = (file) => {
    selfieFile.value = file;
    submitVerification();
};

const submitVerification = () => {
    if (isSubmitting.value) return;
    isSubmitting.value = true;
    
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

        // Debug FormData contents
        console.log('Form data created with:');
        for (const pair of formData.entries()) {
            console.log(pair[0], pair[1], 'type:', pair[1].type, 'size:', pair[1].size);
        }
        
        // Try using axios directly instead of Inertia
        const routeUrl = route('verification.passport');
        const fullUrl = routeUrl.startsWith('http') ? routeUrl : `${page.props.ziggy.url}${routeUrl}`;
        console.log('Submitting with axios to:', fullUrl);
        
        // Get CSRF token from cookie if available
        const getCookie = (name) => {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
            return null;
        };
        
        // Try to get CSRF token from various sources
        let csrfToken = getCookie('XSRF-TOKEN');
        
        if (!csrfToken) {
            // Try to get from meta tag
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            if (metaToken) {
                csrfToken = metaToken.getAttribute('content');
            }
        }
        
        if (!csrfToken && page.props.csrf) {
            // Try to get from page props
            csrfToken = page.props.csrf;
        }
        
        console.log('CSRF Token:', csrfToken);
        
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
        
        /* 
        // Axios approach - removed because it doesn't handle Laravel redirects well
        axios.post(fullUrl, formData, {
            headers,
            withCredentials: true
        })
        .then(response => {
            console.log('Axios submission successful:', response);
            showWaitingConfirmation.value = true;
            isSubmitting.value = false;
        })
        .catch(error => {
            console.error('Axios submission failed:', error);
            isSubmitting.value = false;
            alert(t('verification.submissionFailed'));
        });
        */
    } catch (error) {
        console.error('Error processing verification data:', error);
        isSubmitting.value = false;
        alert(t('verification.submissionFailed'));
    }
};

const startVerification = () => {
    showInitialState.value = false;
};

// Log important information on mount
onMounted(() => {
    console.log('App URL:', window.location.origin);
    console.log('Page props:', page.props);
    console.log('Ziggy routes:', page.props.ziggy);
    console.log('Base URL:', page.props.ziggy.url);
    
    // Check if the route exists
    try {
        const routeExists = route().has('verification.passport');
        console.log('Route verification.passport exists:', routeExists);
        console.log('Route URL:', route('verification.passport'));
    } catch (error) {
        console.log('Error checking route:', error);
    }
    
    // Configure axios to use the CSRF token
    axios.defaults.withCredentials = true;
});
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