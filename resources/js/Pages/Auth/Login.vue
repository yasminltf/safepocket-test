<script setup>
import { ref, onMounted, watch } from 'vue';
import { Link, useForm, router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PWAInstallPrompt from '@/Components/PWAInstallPrompt.vue';

const props = defineProps({
    canResetPassword: Boolean,
    status: String,
    email: String,
    activeTab: {
        type: String,
        default: 'login'
    }
});

const activeTabState = ref(props.activeTab);
const showVerificationMessage = ref(false);
const verificationEmail = ref(props.email || '');

// Get the CSRF token from page props
const page = usePage();

onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam === 'register' || tabParam === 'signup') {
        activeTabState.value = 'signup';
    }
    
    // If we have a status from the server, show the verification message
    if (props.status === 'verification-link-sent') {
        showVerificationMessage.value = true;
        activeTabState.value = 'signup';
        
        // Update email if provided
        if (props.email) {
            verificationEmail.value = props.email;
        }
        
        // Reset the signup form
        signupForm.reset();
    }
    
    console.log('Props on mount:', props);
});

// Watch for status changes from the server
watch(() => props.status, (newStatus) => {
    if (newStatus === 'verification-link-sent') {
        showVerificationMessage.value = true;
    }
});

// Watch for email changes from the server
watch(() => props.email, (newEmail) => {
    if (newEmail) {
        verificationEmail.value = newEmail;
    }
});

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const signupForm = useForm({
    full_name: '',
    email: '',
    password: '',
    password_confirmation: '',
    accept_terms: false,
});

const checkCantSubmit = () => {
    return !signupForm.full_name ||
     !signupForm.email ||
     !signupForm.accept_terms;
};

const loginSubmit = () => {
    loginForm.post(route('login'), {
        onSuccess: () => {
            // Force redirect to dashboard on successful login
            window.location.href = route('dashboard');
        },
        onError: () => {
            loginForm.reset('password');
        }
    });
};

const signupSubmit = () => {
    // Set the verification email to the current form email
    verificationEmail.value = signupForm.email;
    
    console.log('Submitting signup form:', signupForm.data());
    
    // Show verification message immediately to provide instant feedback
    showVerificationMessage.value = true;
    
    // Submit the form
    signupForm.post(route('signup.store'), {
        preserveScroll: true,
        onSuccess: () => {
            console.log('Signup success');
            // Form will be reset automatically since we're getting a fresh page
        },
        onError: (errors) => {
            console.error('Signup errors:', errors);
            // If there are errors, hide the verification message
            showVerificationMessage.value = false;
            // Keep the form data on error, just reset sensitive fields
            signupForm.reset('password', 'password_confirmation');
        }
    });
};

const backToSignup = () => {
    showVerificationMessage.value = false;
};

const togglePasswordVisibility = (inputId) => {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
};
</script>

<template>
    <div class="min-h-screen bg-ex-black4 text-ex-gray0">
        <!-- Back Button and Logo Section with Animation -->
        <div class="pb-8 relative">
            <!-- Animated Background -->
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="left: 70%; height: 50%; width: 50%;"></div>
                <div class="gradient-circle red" style="left: 45%; height: 50%; width: 50%;"></div>
            </div>
            <!-- Back Button -->
            <div class="p-4 relative z-10">
                <Link href="/" class="text-3xl text-ex-gray0">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <Icon name="Arrow---Left-3" size="2xl" />
                    </div>
                </Link>
            </div>

            <!-- Logo -->
            <div class="flex items-center flex-col mb-4 relative z-10">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="/logo.svg" alt="SafePocket" class="w-full h-full" />
                </div>
                <h1 class="text-3xl font-bold mt-1">
                    <span class="text-ex-success">Safe</span>Pocket
                </h1>
            </div>
        </div>

        <!-- Login/Signup Container with Rounded Top Corners -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-t-[32px] px-6 pt-6 pb-4 relative -mt-4 xs:w-full md:w-2/3 lg:w-1/3 mx-auto">
            <!-- Tabs - Always visible -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-2xl p-1 flex mb-8">
                <button @click="activeTabState = 'login'; showVerificationMessage = false"
                    class="flex-1 py-4 rounded-2xl text-lg font-semibold transition-all duration-300"
                    :class="activeTabState === 'login' ? 'bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white' : 'text-ex-gray5'">
                    Login
                </button>
                <button @click="activeTabState = 'signup'; showVerificationMessage = activeTabState === 'signup' ? showVerificationMessage : false"
                    class="flex-1 py-4 rounded-2xl text-lg font-semibold transition-all duration-300"
                    :class="activeTabState === 'signup' ? 'bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white' : 'text-ex-gray5'">
                    Signup
                </button>
            </div>

            <!-- Login Form -->
            <div v-if="activeTabState === 'login'">
                <form @submit.prevent="loginSubmit" class="space-y-6">
                    <h2 class="text-2xl font-bold text-center mb-8">Hi, Welcome Back! 👋</h2>

                    <div class="space-y-6">
                        <!-- Email Field -->
                        <div class="space-y-2">
                            <label class="block text-ex-black1 dark:text-ex-white text-lg">Email</label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5">
                                        <Icon name="Message-3" size="2xl" />
                                    </div>
                                </div>
                                <input 
                                    v-model="loginForm.email" 
                                    type="email" 
                                    placeholder="Enter Your Email" 
                                    class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-4 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info"
                                    required
                                />
                            </div>
                            <div v-if="loginForm.errors.email" class="text-ex-error text-sm mt-1">
                                {{ loginForm.errors.email }}
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label class="block text-ex-black1 dark:text-ex-white text-lg">Password</label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5">
                                        <Icon name="lock-7" size="2xl" />
                                    </div>
                                </div>
                                <input 
                                    v-model="loginForm.password" 
                                    type="password" 
                                    placeholder="Enter Your Password" 
                                    class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-4 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info"
                                    required
                                />
                            </div>
                            <div v-if="loginForm.errors.password" class="text-ex-error text-sm mt-1">
                                {{ loginForm.errors.password }}
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <label class="flex items-center gap-2">
                            <div class="relative w-5 h-5">
                                <input type="checkbox" v-model="loginForm.remember"
                                    class="peer absolute opacity-0 w-5 h-5" />
                                <div
                                    class="w-5 h-5 border-2 border-ex-gray5 rounded-md peer-checked:bg-ex-info peer-checked:border-ex-info transition-all">
                                </div>
                                <Icon name="check-mark"
                                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                                    size="sm" />
                            </div>
                            <span class="text-ex-black1 dark:text-ex-white">Remember Me</span>
                        </label>
                        <Link :href="route('password.request')" class="text-ex-error">
                            Forgot Password?
                        </Link>
                    </div>

                    <button type="submit" class="w-full bg-ex-gray2 dark:bg-dark-ex-gray2 text-ex-white rounded-2xl py-4 font-semibold mt-8"
                        :disabled="loginForm.processing">
                        Login
                    </button>
                </form>

                <!-- Social Login Section for Login -->
                <div class="mt-8">
                    <div class="flex items-center gap-4 mb-6">
                        <hr class="flex-1 border-ex-black2" />
                        <span class="text-ex-gray5">Or With</span>
                        <hr class="flex-1 border-ex-black2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <button type="button"
                            class="flex items-center justify-center gap-2 bg-ex-black2 text-ex-white rounded-2xl py-4 px-4 border border-ex-black1">
                            <div class="text-[#1877F2]">
                                <Icon name="Facebook" size="xl" />
                            </div>
                            <span>Login With Facebook</span>
                        </button>
                        <button type="button"
                            class="flex items-center justify-center gap-2 bg-ex-black2 text-ex-white rounded-2xl py-4 px-4 border border-ex-black1">
                            <div>
                                <Icon name="Google" size="xl" />
                            </div>
                            <span>Login With Google</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Signup Section -->
            <div v-if="activeTabState === 'signup'">
                <!-- Verification Message -->
                <div v-if="showVerificationMessage" class="py-4 min-h-[50vh]">
                    <div class="text-center py-8">
                        <h2 class="text-xl font-semibold text-ex-black3 dark:text-ex-white mb-4">Verification Link Sent</h2>
                        <p class="text-ex-black1 dark:text-ex-white mb-8">
                            We've sent a verification link to 
                            <span class="text-ex-info">{{ verificationEmail || signupForm.email }}</span>. 
                            Please check your email and click the link to complete your registration.
                        </p>
                        <div class="mt-8">
                            <button @click="backToSignup" class="text-ex-info">
                                Didn't receive the email? Try again
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Signup Form -->
                <div v-else>
                    <form @submit.prevent="signupSubmit" class="space-y-6">
                        <!-- CSRF Token Field (hidden) -->
                        <input type="hidden" name="_token" :value="$page.props.csrf_token">
                        
                        <!-- Full Name Field -->
                        <div class="space-y-2">
                            <label class="block text-ex-black1 dark:text-ex-white text-lg">Full Name</label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5">
                                        <Icon name="Profile-3" size="2xl" />
                                    </div>
                                </div>
                                <input 
                                    v-model="signupForm.full_name" 
                                    type="text" 
                                    placeholder="Enter Your Full Name" 
                                    class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-4 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info"
                                    required
                                />
                            </div>
                            <div v-if="signupForm.errors.full_name" class="text-ex-error text-sm mt-1">
                                {{ signupForm.errors.full_name }}
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="space-y-2">
                            <label class="block text-ex-black1 dark:text-ex-white text-lg">Email</label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5">
                                        <Icon name="Message-3" size="2xl" />
                                    </div>
                                </div>
                                <input 
                                    v-model="signupForm.email" 
                                    type="email" 
                                    placeholder="Enter Your Email" 
                                    class="w-full bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white rounded-2xl pl-12 pr-4 py-4 placeholder-ex-gray5 border border-ex-black1 focus:outline-none focus:border-ex-info"
                                    required
                                />
                            </div>
                            <div v-if="signupForm.errors.email" class="text-ex-error text-sm mt-1">
                                {{ signupForm.errors.email }}
                            </div>
                        </div>

                        <label class="flex items-center gap-2">
                            <div class="relative w-5 h-5">
                                <input type="checkbox" v-model="signupForm.accept_terms"
                                    class="peer absolute opacity-0 w-5 h-5" required />
                                <div
                                    class="w-5 h-5 border-2 border-ex-gray5 rounded-md peer-checked:bg-ex-info peer-checked:border-ex-info transition-all">
                                </div>
                                <Icon name="check"
                                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                                    size="sm" />
                            </div>
                            <span class="text-ex-black1 dark:text-ex-white font-semibold text-sm">I Accept Terms Of Use & Privacy Policy</span>
                        </label>
                        <div v-if="signupForm.errors.accept_terms" class="text-ex-error text-sm mt-1">
                            {{ signupForm.errors.accept_terms }}
                        </div>

                        <button type="submit" class="w-full bg-ex-success text-ex-white rounded-xl py-3 font-semibold disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-ex-gray2 dark:disabled:bg-dark-ex-gray2"
                            :disabled="signupForm.processing || checkCantSubmit()">
                            Signup
                        </button>
                    </form>

                    <!-- Social Login Section for Signup -->
                    <div class="mt-8">
                        <div class="flex items-center gap-4 mb-6">
                            <hr class="flex-1 border-ex-black2" />
                            <span class="text-ex-gray5">Or With</span>
                            <hr class="flex-1 border-ex-black2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <button type="button"
                                class="flex items-center justify-center gap-2 bg-ex-black2 text-ex-white rounded-2xl py-4 px-4 border border-ex-black1">
                                <div class="text-[#1877F2]">
                                    <Icon name="Facebook" size="xl" />
                                </div>
                                <span>Login With Facebook</span>
                            </button>
                            <button type="button"
                                class="flex items-center justify-center gap-2 bg-ex-black2 text-ex-white rounded-2xl py-4 px-4 border border-ex-black1">
                                <div>
                                    <Icon name="Google" size="xl" />
                                </div>
                                <span>Login With Google</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Language Selector - Always visible -->
            <div class="flex justify-center items-center gap-1 mt-8 pb-4">
                <span class="text-ex-black1 dark:text-ex-white">Language</span>
                <div class="flex items-center gap-1 text-ex-black1 dark:text-ex-white">
                    <Icon name="arrow-down" />
                    <img src="/images/us-flag.svg" alt="US" class="w-6 h-4" />
                </div>
            </div>
        </div>

        <!-- Add PWA Install Prompt -->
        <PWAInstallPrompt />
    </div>
</template>

<style scoped>
.animated-gradients {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 0;
}

.gradient-circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
}

.blue {
    background: radial-gradient(circle, rgba(59, 130, 246, 0.5) 0%, rgba(37, 99, 235, 0.2) 100%);
    animation: float 8s ease-in-out infinite;
}

.green {
    background: radial-gradient(circle, rgba(16, 185, 129, 0.5) 0%, rgba(5, 150, 105, 0.2) 100%);
    animation: float 10s ease-in-out infinite 1s;
}

.red {
    background: radial-gradient(circle, rgba(239, 68, 68, 0.5) 0%, rgba(220, 38, 38, 0.2) 100%);
    animation: float 9s ease-in-out infinite 0.5s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}
</style>
