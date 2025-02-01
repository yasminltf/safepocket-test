<script setup>
import { ref, nextTick } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import Icon from '@/Components/Icon.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import { router } from '@inertiajs/vue3';

const activeTab = ref('document'); // 'document' or 'selfie'
const showCamera = ref(false);
const showCapturedImage = ref(false);
const showWaitingConfirmation = ref(false);
const documentImage = ref(null);
const selfieVideo = ref(null);
const randomSentence = ref('The Weather Is Rainy Today.');
const showRecordedVideo = ref(false);
const videoStream = ref(null);
const videoRef = ref(null);
const availableCameras = ref([]);
const selectedCameraId = ref(null);
const mediaRecorder = ref(null);
const recordedChunks = ref([]);
const isRecording = ref(false);
const recordedVideoUrl = ref(null);

// Add new refs for audio handling
const audioContext = ref(null);
const audioStream = ref(null);

const tabs = [
    {
        id: 'document',
        name: 'Identity Doc',
        icon: 'personalcard'
    },
    {
        id: 'selfie',
        name: 'Selfie',
        icon: 'mobile-2'
    }
];

const loadCameras = async () => {
    try {
        await navigator.mediaDevices.getUserMedia({ video: true }); // Request initial permission
        const devices = await navigator.mediaDevices.enumerateDevices();
        availableCameras.value = devices.filter(device => device.kind === 'videoinput');
        console.log('Available cameras:', availableCameras.value);
        
        if (availableCameras.value.length > 0) {
            selectedCameraId.value = availableCameras.value[0].deviceId;
        }
    } catch (error) {
        console.error('Error loading cameras:', error);
    }
};

const switchCamera = async () => {
    if (availableCameras.value.length <= 1) return;
    
    const currentIndex = availableCameras.value.findIndex(camera => camera.deviceId === selectedCameraId.value);
    const nextIndex = (currentIndex + 1) % availableCameras.value.length;
    selectedCameraId.value = availableCameras.value[nextIndex].deviceId;
    
    await openCamera();
};

// Function to detect browser
const getBrowser = () => {
    const userAgent = navigator.userAgent.toLowerCase();
    if (userAgent.includes('safari') && !userAgent.includes('chrome')) {
        return 'safari';
    } else if (userAgent.includes('firefox')) {
        return 'firefox';
    } else if (userAgent.includes('chrome')) {
        return 'chrome';
    }
    return 'unknown';
};

// Function to get browser-specific constraints
const getBrowserConstraints = (isSelfie = false) => {
    const browser = getBrowser();
    const baseConstraints = {
        video: {
            facingMode: isSelfie ? 'user' : 'environment',
            width: { ideal: 1280 },
            height: { ideal: 720 }
        },
        audio: isSelfie
    };

    // Safari-specific constraints
    if (browser === 'safari') {
        baseConstraints.video.width = { ideal: 1280, max: 1920 };
        baseConstraints.video.height = { ideal: 720, max: 1080 };
        if (isSelfie) {
            baseConstraints.audio = {
                echoCancellation: true,
                noiseSuppression: true,
                autoGainControl: true
            };
        }
    }

    return baseConstraints;
};

// Function to get supported MIME type based on browser
const getSupportedMimeType = () => {
    const browser = getBrowser();
    
    // Safari prefers MP4
    if (browser === 'safari') {
        const types = [
            'video/mp4;codecs=h264,aac',
            'video/mp4',
            'video/webm;codecs=h264,opus'
        ];
        for (const type of types) {
            if (MediaRecorder.isTypeSupported(type)) {
                console.log('Using MIME type for Safari:', type);
                return type;
            }
        }
    }
    
    // Firefox and Chrome prefer WebM
    const types = [
        'video/webm;codecs=vp8,opus',
        'video/webm;codecs=vp9,opus',
        'video/webm;codecs=h264,opus',
        'video/webm',
        'video/mp4;codecs=h264,aac',
        'video/mp4'
    ];

    for (const type of types) {
        if (MediaRecorder.isTypeSupported(type)) {
            console.log('Using MIME type:', type);
            return type;
        }
    }
    
    console.warn('No preferred MIME types supported, using default');
    return '';
};

const openCamera = async () => {
    try {
        showCamera.value = true;
        await nextTick();
        stopCamera();
        
        if (!selectedCameraId.value) {
            await loadCameras();
        }

        const constraints = getBrowserConstraints(activeTab.value === 'selfie');
        console.log('Using constraints:', constraints);

        const stream = await navigator.mediaDevices.getUserMedia(constraints);
        console.log('Got camera stream:', stream);
        
        videoStream.value = stream;
        
        if (!videoRef.value) {
            console.error('Video element still not found after mounting');
            return;
        }

        console.log('Setting video source');
        videoRef.value.srcObject = stream;
        videoRef.value.muted = true; // Always mute preview to prevent feedback
        
        videoRef.value.addEventListener('loadedmetadata', () => {
            console.log('Video metadata loaded');
            videoRef.value.play()
                .then(() => console.log('Video playing'))
                .catch(e => console.error('Error playing video:', e));
        });

        videoRef.value.addEventListener('error', (e) => {
            console.error('Video element error:', e);
        });
        
    } catch (error) {
        console.error('Error accessing camera:', error);
        showCamera.value = false;
        alert(`Camera error: ${error.message}. Please ensure camera permissions are granted and you're using a secure connection (HTTPS).`);
    }
};

const stopCamera = () => {
    if (videoStream.value) {
        videoStream.value.getTracks().forEach(track => track.stop());
        videoStream.value = null;
    }
    
    // Clean up audio context when stopping camera
    if (audioContext.value) {
        audioContext.value.close();
        audioContext.value = null;
    }
};

const handleCapture = () => {
    const canvas = document.createElement('canvas');
    const video = videoRef.value;
    
    if (video) {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Convert the canvas to a data URL
        documentImage.value = canvas.toDataURL('image/jpeg');
        stopCamera();
        showCamera.value = false;
        showCapturedImage.value = true;
    }
};

const retryCapture = () => {
    documentImage.value = null;
    showCapturedImage.value = false;
    openCamera();
};

const acceptAndContinue = () => {
    if (activeTab.value === 'document') {
        activeTab.value = 'selfie';
        showCamera.value = false;
        showCapturedImage.value = false;
    } else {
        showWaitingConfirmation.value = true;
    }
};

// Function to handle audio feedback prevention
const setupAudioHandling = async (stream) => {
    try {
        // Get the audio track
        const audioTrack = stream.getAudioTracks()[0];
        if (!audioTrack) return;

        // Just mute the playback to prevent feedback, but keep recording enabled
        if (videoRef.value) {
            videoRef.value.muted = true;
        }
        
        // Enable the audio track for recording
        audioTrack.enabled = true;
    } catch (error) {
        console.error('Error setting up audio handling:', error);
    }
};

const startRecording = async () => {
    try {
        if (!videoStream.value) {
            await openCamera();
        }

        // Ensure we have both video and audio tracks
        const hasAudioTrack = videoStream.value.getAudioTracks().length > 0;
        if (!hasAudioTrack && activeTab.value === 'selfie') {
            // If we don't have audio, request it
            const audioStream = await navigator.mediaDevices.getUserMedia({ 
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            });
            
            // Add audio track to existing stream
            audioStream.getAudioTracks().forEach(track => {
                videoStream.value.addTrack(track);
            });
        }

        recordedChunks.value = [];
        const mimeType = getSupportedMimeType();
        
        const options = {
            mimeType,
            videoBitsPerSecond: 2500000 // 2.5 Mbps
        };

        // Add audio settings based on browser
        if (getBrowser() === 'safari') {
            options.audioBitsPerSecond = 64000; // Lower for Safari
        } else {
            options.audioBitsPerSecond = 128000; // Higher for other browsers
        }

        mediaRecorder.value = new MediaRecorder(videoStream.value, options);

        mediaRecorder.value.ondataavailable = (event) => {
            if (event.data.size > 0) {
                recordedChunks.value.push(event.data);
            }
        };

        mediaRecorder.value.onstop = () => {
            const blob = new Blob(recordedChunks.value, { type: mimeType });
            if (recordedVideoUrl.value) {
                URL.revokeObjectURL(recordedVideoUrl.value);
            }
            recordedVideoUrl.value = URL.createObjectURL(blob);
            showCamera.value = false;
            showRecordedVideo.value = true;
            isRecording.value = false;
        };

        // Different timeslice for different browsers
        const timeslice = getBrowser() === 'safari' ? 1000 : 250;
        mediaRecorder.value.start(timeslice);
        isRecording.value = true;
    } catch (error) {
        console.error('Error starting recording:', error);
        alert('Failed to start recording. Please ensure camera permissions are granted.');
    }
};

const stopRecording = () => {
    if (mediaRecorder.value && mediaRecorder.value.state !== 'inactive') {
        mediaRecorder.value.stop();
        stopCamera();
    }
};

const retryRecording = () => {
    if (recordedVideoUrl.value) {
        URL.revokeObjectURL(recordedVideoUrl.value);
        recordedVideoUrl.value = null;
    }
    recordedChunks.value = [];
    showRecordedVideo.value = false;
    isRecording.value = false;
    openCamera();
};

const acceptAndUpload = () => {
    showWaitingConfirmation.value = true;
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayoutWithTabs 
                title="Passport"
                :tabs="tabs"
                :active-tab="activeTab"
            >
                <!-- Content -->
                <div class="space-y-6 dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 px-12">
                    <!-- Document Step -->
                    <div v-if="activeTab === 'document'" class="space-y-6">
                        <!-- Initial State -->
                        <div v-if="!showCamera && !showCapturedImage">
                            <div class="text-center space-y-4">
                                <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">Passport</h2>
                                <p class="dark:text-dark-ex-black3 text-ex-black3 font-semibold text-sm">Take A Clear Photo Of The Front Of Your Passport. Camera Capture With A Mobile Device Will Improve Photo Quality</p>
                            </div>

                            <div class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                                <Lottie path="/lottie-files/passport.json" :loop="true" />
                            </div>

                            <button @click="openCamera" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                                Continue
                            </button>
                        </div>

                        <!-- Camera View -->
                        <div v-if="showCamera" class="space-y-6">
                            <div class="w-full aspect-[4/3] bg-black rounded-2xl relative overflow-hidden">
                                <video
                                    ref="videoRef"
                                    class="absolute inset-0 w-full h-full object-cover"
                                    autoplay
                                    playsinline
                                    :muted="true"
                                    :disablePictureInPicture="true"
                                    :playsInline="true"
                                ></video>
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <div class="border-2 border-dashed border-ex-success rounded-lg w-4/5 h-4/5 flex items-center justify-center">
                                        <div class="text-white opacity-50">
                                            <Icon name="Camera-3" size="4xl" />
                                        </div>
                                    </div>
                                </div>
                                <!-- Camera Switch Button -->
                                <button 
                                    v-if="availableCameras.length > 1"
                                    @click="switchCamera"
                                    class="absolute top-4 right-4 w-10 h-10 rounded-full bg-ex-success flex items-center justify-center"
                                >
                                    <Icon name="refresh" size="xl" class="text-white" />
                                </button>
                            </div>

                            <div class="flex justify-center gap-4">
                                <button @click="handleCapture" class="w-16 h-16 rounded-full bg-ex-success border-4 border-white flex items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-white"></div>
                                </button>
                            </div>
                        </div>

                        <!-- Captured Image View -->
                        <div v-if="showCapturedImage" class="space-y-6">
                            <div class="w-full aspect-[4/3] dark:bg-dark-ex-white bg-ex-black1 rounded-2xl overflow-hidden">
                                <img :src="documentImage" alt="Captured Passport" class="w-full h-full object-cover" />
                            </div>

                            <div class="flex gap-4">
                                <button @click="retryCapture" class="w-16 h-16 rounded-xl dark:bg-dark-ex-white bg-ex-black1 flex items-center justify-center">
                                    <Icon name="refresh" size="2xl" class="dark:text-dark-ex-black1" />
                                </button>
                                <button @click="acceptAndContinue" class="flex-1 bg-ex-success text-white rounded-xl py-4 font-semibold">
                                    Accept And Continue
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Selfie Step -->
                    <div v-if="activeTab === 'selfie'" class="space-y-6">
                        <!-- Initial State -->
                        <div v-if="!showCamera && !showRecordedVideo">
                            <div class="text-center space-y-4">
                                <h2 class="text-2xl font-bold dark:text-dark-ex-black1">Biometric Verification</h2>
                                <p class="dark:text-dark-ex-black1">For Biometric Verification, Please Place The Phone's Selfie Camera In Front Of Your Face And Say The Requested Sentence.</p>
                            </div>

                            <div class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                                <img src="/images/face-scan.svg" alt="Face Scan" class="w-3/4 h-3/4" />
                            </div>

                            <button @click="openCamera" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                                Continue
                            </button>
                        </div>

                        <!-- Camera View -->
                        <div v-if="showCamera" class="space-y-6">
                            <!-- Context Bar -->
                            <div class="bg-dark-ex-black1 rounded-[20px] p-4 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <Icon name="arrow-left-2" size="xl" class="text-white" />
                                    <span class="text-white text-sm">Context</span>
                                </div>
                                <span class="text-white text-sm font-medium">{{ randomSentence }}</span>
                                <div class="w-8 h-8 rounded-full bg-dark-ex-black3 flex items-center justify-center">
                                    <Icon name="refresh" size="xl" class="text-white" />
                                </div>
                            </div>

                            <!-- Camera View with Face Outline -->
                            <div class="w-full aspect-[4/3] bg-black rounded-[20px] relative overflow-hidden">
                                <video
                                    ref="videoRef"
                                    class="absolute inset-0 w-full h-full object-cover"
                                    autoplay
                                    playsinline
                                    muted
                                    :disablePictureInPicture="true"
                                    :playsInline="true"
                                ></video>
                                <!-- Face Outline Overlay -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="relative w-[85%] max-w-[400px]">
                                        <svg width="100%" height="100%" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M200 350C282.843 350 350 282.843 350 200C350 117.157 282.843 50 200 50C117.157 50 50 117.157 50 200C50 282.843 117.157 350 200 350Z" stroke="white" stroke-width="2" stroke-dasharray="10 10"/>
                                        </svg>
                                        <!-- Recording Indicator -->
                                        <div v-if="isRecording" class="absolute top-4 left-4 flex items-center gap-2">
                                            <div class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></div>
                                            <span class="text-white text-sm font-medium">Recording...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Record Button -->
                            <div class="flex justify-center">
                                <button 
                                    v-if="!isRecording"
                                    @click="startRecording" 
                                    class="w-full bg-ex-success text-white rounded-[14px] py-4 font-semibold flex items-center justify-center gap-2"
                                >
                                    <Icon name="record" size="xl" />
                                    <span>Record</span>
                                </button>
                                <button 
                                    v-else
                                    @click="stopRecording" 
                                    class="w-full bg-red-500 text-white rounded-[14px] py-4 font-semibold"
                                >
                                    Stop Recording
                                </button>
                            </div>
                        </div>

                        <!-- Recorded Video View -->
                        <div v-if="showRecordedVideo" class="space-y-6">
                            <div class="w-full aspect-[4/3] bg-black rounded-[20px] overflow-hidden">
                                <video 
                                    controls 
                                    class="w-full h-full object-cover"
                                    :key="recordedVideoUrl"
                                >
                                    <source :src="recordedVideoUrl" type="video/webm;codecs=vp8,opus">
                                    Your browser does not support the video tag.
                                </video>
                            </div>

                            <div class="flex gap-4">
                                <button @click="retryRecording" class="w-16 h-16 rounded-xl dark:bg-dark-ex-white bg-ex-black1 flex items-center justify-center">
                                    <Icon name="refresh" size="2xl" class="dark:text-dark-ex-black1" />
                                </button>
                                <button @click="acceptAndUpload" class="flex-1 bg-ex-success text-white rounded-[14px] py-4 font-semibold flex items-center justify-center gap-2">
                                    <Icon name="upload" size="xl" />
                                    <span>Accept And Upload</span>
                                </button>
                            </div>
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