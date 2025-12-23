<script setup>
import { ref, onMounted, watch, onUnmounted } from 'vue';
import { Link, useForm, router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PWAInstallPrompt from '@/Components/PWAInstallPrompt.vue';
import { useCsrfToken } from '@/composables/useCsrfToken';
import { useDatabaseTranslations } from '@/composables/useDatabaseTranslations';

const props = defineProps({
    canResetPassword: Boolean,
    status: String,
    email: String,
    intended: String,
    activeTab: {
        type: String,
        default: 'login'
    }
});

const activeTabState = ref(props.activeTab);
const showVerificationMessage = ref(false);
const showSuspendedMessage = ref(false);
const showDeviceTerminatedMessage = ref(false);
const verificationEmail = ref(props.email || '');

// Resend verification email states
const resendCooldown = ref(0);
const isResending = ref(false);
const resendSuccess = ref(false);
const resendError = ref('');
let cooldownInterval = null;

// Language related refs
const currentLanguage = ref(localStorage.getItem('language') || 'en');
const showLanguageSelector = ref(false);
const languages = [
    { code: 'en', name: 'English', flag: '/images/flags/us-flag.svg' },
    { code: 'et', name: 'Estonian', flag: '/images/flags/et-flag.svg' },
    { code: 'lv', name: 'Latvian', flag: '/images/flags/lv-flag.svg' },
    { code: 'lt', name: 'Lithuanian', flag: '/images/flags/lt-flag.svg' },
    { code: 'ru', name: 'Russian', flag: '/images/flags/ru-flag.svg' },
];

// Use database translations
const { translations, loadTranslations, isLoading } = useDatabaseTranslations();
const lang = ref({});

// Load translations for the current language
const loadLanguageTranslations = async (locale) => {
    const loadedTranslations = await loadTranslations(locale);
    lang.value = loadedTranslations;
};

// Safe translation accessor with fallback
const t = (path, fallback = '') => {
    const keys = path.split('.');
    let value = lang.value;
    
    for (const key of keys) {
        if (value && typeof value === 'object' && key in value) {
            value = value[key];
        } else {
            return fallback || path;
        }
    }
    
    return value || fallback || path;
};

// Update language when currentLanguage changes
watch(currentLanguage, async (newLang) => {
    localStorage.setItem('language', newLang);
    await loadLanguageTranslations(newLang);
});

// Function to select language
const selectLanguage = (langCode) => {
    currentLanguage.value = langCode;
    showLanguageSelector.value = false;
};

// Get the current language flag
const getCurrentLanguageFlag = () => {
    const language = languages.find(l => l.code === currentLanguage.value);
    return language ? language.flag : '/images/flags/us-flag.svg';
};

// Get the CSRF token from page props
const page = usePage();
const { getValidCsrfToken } = useCsrfToken();

onMounted(async () => {
    // Load translations for the current language
    await loadLanguageTranslations(currentLanguage.value);

    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam === 'register' || tabParam === 'signup') {
        activeTabState.value = 'signup';
    }

    // If we have a status from the server, show the appropriate message
    if (props.status === 'verification-link-sent') {
        showVerificationMessage.value = true;
        activeTabState.value = 'signup';

        // Update email if provided
        if (props.email) {
            verificationEmail.value = props.email;
        }

        // Reset the signup form
        signupForm.reset();
    } else if (props.status === 'account-suspended') {
        showSuspendedMessage.value = true;
        activeTabState.value = 'login';
    } else if (props.status === 'device-terminated') {
        showDeviceTerminatedMessage.value = true;
        activeTabState.value = 'login';
    }

    console.log('Props on mount:', props);
});

// Watch for status changes from the server
watch(() => props.status, (newStatus) => {
    if (newStatus === 'verification-link-sent') {
        showVerificationMessage.value = true;
    } else if (newStatus === 'account-suspended') {
        showSuspendedMessage.value = true;
    } else if (newStatus === 'device-terminated') {
        showDeviceTerminatedMessage.value = true;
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

// Password visibility state
const showPassword = ref(false);

const signupForm = useForm({
    email: '',
    password: '',
    password_confirmation: '',
    accept_terms: false,
});

// Signup password visibility states
const showSignupPassword = ref(false);
const showSignupPasswordConfirmation = ref(false);

const checkCantSubmit = () => {
    return !signupForm.email ||
     !signupForm.password ||
     !signupForm.password_confirmation ||
     !signupForm.accept_terms;
};

const loginSubmit = async () => {
    try {
        // Get valid CSRF token
        const csrfToken = await getValidCsrfToken();
        if (!csrfToken) {
            console.error('CSRF token not found');
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('email', loginForm.email);
        formData.append('password', loginForm.password);
        formData.append('remember', loginForm.remember ? '1' : '0');
        formData.append('language', currentLanguage.value);
        formData.append('_token', csrfToken);

        // Make AJAX request
        const response = await fetch(route('login'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData
        });

        if (response.ok) {
            // Success - redirect to the response location or dashboard
            const data = await response.json();
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.href = route('dashboard');
            }
        } else if (response.status === 403) {
            // Check if it's an unverified email response
            const data = await response.json();
            if (data.status === 'verification-link-sent') {
                // Show verification message
                verificationEmail.value = data.email || loginForm.email;
                showVerificationMessage.value = true;
                activeTabState.value = 'signup';
                loginForm.reset('password');
            } else {
                console.error('Login forbidden:', response.status);
                loginForm.reset('password');
            }
        } else if (response.status === 422) {
            // Validation errors
            const errors = await response.json();
            loginForm.setError(errors.errors);
            loginForm.reset('password');
        } else {
            // Other errors
            console.error('Login failed:', response.status);
            loginForm.reset('password');
        }
    } catch (error) {
        console.error('Login error:', error);
        loginForm.reset('password');
    }
};

const signupSubmit = () => {
    signupForm
        .transform((data) => ({
            ...data,
            language: currentLanguage.value,
        }))
        .post(route('register'), {
            preserveScroll: true,
            onSuccess: () => {
                showVerificationMessage.value = true;
            },
            onError: () => {
                showVerificationMessage.value = false;
                signupForm.reset('password', 'password_confirmation');
            },
        });
};

const backToSignup = () => {
    showVerificationMessage.value = false;
    // Reset resend states when going back
    resendCooldown.value = 0;
    resendSuccess.value = false;
    resendError.value = '';
    if (cooldownInterval) {
        clearInterval(cooldownInterval);
        cooldownInterval = null;
    }
};

// Resend verification email function
const resendVerificationEmail = async () => {
    if (resendCooldown.value > 0 || isResending.value) return;

    const emailToResend = verificationEmail.value || signupForm.email;
    if (!emailToResend) return;

    isResending.value = true;
    resendSuccess.value = false;
    resendError.value = '';

    try {
        const csrfToken = await getValidCsrfToken();
        if (!csrfToken) {
            resendError.value = 'Session expired. Please refresh the page.';
            isResending.value = false;
            return;
        }

        const response = await fetch(route('verification.resend'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                email: emailToResend,
                language: currentLanguage.value,
            }),
        });

        const data = await response.json();

        if (response.ok && data.success) {
            resendSuccess.value = true;
            // Start 60 second cooldown
            resendCooldown.value = 60;
            cooldownInterval = setInterval(() => {
                resendCooldown.value--;
                if (resendCooldown.value <= 0) {
                    clearInterval(cooldownInterval);
                    cooldownInterval = null;
                    resendSuccess.value = false;
                }
            }, 1000);
        } else {
            resendError.value = data.message || t('auth.resendFailed', 'Failed to resend verification email. Please try again.');
        }
    } catch (error) {
        console.error('Resend verification error:', error);
        resendError.value = t('auth.resendFailed', 'Failed to resend verification email. Please try again.');
    } finally {
        isResending.value = false;
    }
};

// Cleanup interval on component unmount
onUnmounted(() => {
    if (cooldownInterval) {
        clearInterval(cooldownInterval);
        cooldownInterval = null;
    }
});

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

// Function to handle Google SSO
const handleGoogleAuth = () => {
    // If there's an intended URL, pass it as a query parameter
    const intendedUrl = props.intended;
    const language = currentLanguage.value;
    let redirectUrl = intendedUrl ? `${route('auth.google')}?intended=${encodeURIComponent(intendedUrl)}` : route('auth.google');

    // Add language parameter
    const separator = redirectUrl.includes('?') ? '&' : '?';
    redirectUrl += `${separator}language=${language}`;

    window.location.href = redirectUrl;
};

// Function to handle Facebook SSO
const handleFacebookAuth = () => {
    // If there's an intended URL, pass it as a query parameter
    const intendedUrl = props.intended;
    const language = currentLanguage.value;
    let redirectUrl = intendedUrl ? `${route('auth.facebook')}?intended=${encodeURIComponent(intendedUrl)}` : route('auth.facebook');

    // Add language parameter
    const separator = redirectUrl.includes('?') ? '&' : '?';
    redirectUrl += `${separator}language=${language}`;

    window.location.href = redirectUrl;
};
</script>

<template>
    <div class="min-h-screen bg-ex-gray0 dark:bg-ex-black4 text-ex-black1 dark:text-ex-gray0 pb-safe">
        <!-- Back Button and Logo Section with Animation -->
        <div class="pb-4 relative">
            <!-- Animated Background -->
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="left: 70%; height: 50%; width: 50%;"></div>
                <div class="gradient-circle red" style="left: 45%; height: 50%; width: 50%;"></div>
            </div>
            <!-- Header with Back Button and Logo in a row -->
            <div class="flex items-center justify-between p-10 relative z-10">
                <!-- Back Button -->
                <Link href="/" class="text-3xl text-ex-black1 dark:text-ex-gray0">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <Icon name="Arrow---Left-3" size="2xl" />
                    </div>
                </Link>

                <!-- Logo - centered -->
                <div class="flex items-center absolute left-1/2 transform -translate-x-1/2">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 flex items-center justify-center">
                        <img src="/logo.svg" alt="SafePocket" class="w-50 h-50" />
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold mt-1">
                        <span class="text-ex-success">Safe</span>Pocket
                    </h1>
                </div>

                <!-- Spacer for symmetry -->
                <div class="w-10 h-10"></div>
            </div>
        </div>

        <!-- Login/Signup Container with Rounded Top Corners -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-[32px] px-4 sm:px-6 pt-4 sm:pt-6 pb-5 relative -mt-2 sm:-mt-5 xs:w-full md:w-2/3 lg:w-1/3 mx-auto ">
            <!-- Tabs - Always visible -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-2xl p-1 flex mb-6">
                <button @click="activeTabState = 'login'; showVerificationMessage = false"
                    class="flex-1 py-3 sm:py-4 rounded-2xl text-base sm:text-lg font-semibold transition-all duration-300"
                    :class="activeTabState === 'login' ? 'bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white' : 'text-ex-gray5'">
                    {{ t('auth.login', 'Login') }}
                </button>
                <button @click="activeTabState = 'signup'; showVerificationMessage = activeTabState === 'signup' ? showVerificationMessage : false"
                    class="flex-1 py-3 sm:py-4 rounded-2xl text-base sm:text-lg font-semibold transition-all duration-300"
                    :class="activeTabState === 'signup' ? 'bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-ex-white' : 'text-ex-gray5'">
                    {{ t('auth.signup', 'Signup') }}
                </button>
            </div>

            <!-- Login Form -->
            <div v-if="activeTabState === 'login'">
                <!-- Account Suspended Message -->
                <div v-if="showSuspendedMessage" class="py-4 min-h-[10vh]">
                    <div class="text-center py-6 sm:py-8">
                        <div class="mb-4">
                            <div class="text-ex-error mx-auto w-16 h-16 mb-4">
                                <Icon name="tag-user" size="5xl" />
                            </div>
                        </div>
                        <h2 class="text-lg sm:text-xl font-semibold text-ex-black3 dark:text-ex-white mb-3 sm:mb-4">{{ t('auth.accountSuspended', 'Account Suspended') }}</h2>
                        <p class="text-ex-black1 dark:text-ex-white mb-6 sm:mb-8">
                            {{ t('auth.accountSuspendedMessage', 'Your account has been suspended. Please contact support for assistance.') }}
                        </p>
                        <div class="mt-6 sm:mt-8">
                            <button @click="showSuspendedMessage = false" class="text-ex-info">
                                {{ t('auth.backToLogin', 'Back to Login') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Device Terminated Message -->
                <div v-else-if="showDeviceTerminatedMessage" class="py-4 min-h-[10vh]">
                    <div class="text-center py-6 sm:py-8">
                        <div class="mb-4">
                            <div class="text-ex-warning mx-auto w-16 h-16 mb-4">
                                <Icon name="mobile-2" size="5xl" />
                            </div>
                        </div>
                        <h2 class="text-lg sm:text-xl font-semibold text-ex-black3 dark:text-ex-white mb-3 sm:mb-4">{{ t('auth.deviceTerminated', 'Device Session Terminated') }}</h2>
                        <p class="text-ex-black1 dark:text-ex-white mb-6 sm:mb-8">
                            {{ t('auth.deviceTerminatedMessage', 'Your device session has been terminated for security reasons. Please log in again to continue.') }}
                        </p>
                        <div class="mt-6 sm:mt-8">
                            <button @click="showDeviceTerminatedMessage = false" class="text-ex-info">
                                {{ t('auth.continueToLogin', 'Continue to Login') }}
                            </button>
                        </div>
                    </div>
                </div>

                <form v-else @submit.prevent="loginSubmit" class="space-y-4">
                    <h2 class="text-xl sm:text-2xl font-bold text-center mb-5">{{ t('auth.welcomeBack', 'Hi, Welcome Back! 👋') }}</h2>

                    <div class="space-y-4 sm:space-y-6">
                        <!-- Email Field -->
                        <div class="space-y-1 sm:space-y-2">
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5">
                                        <Icon name="Message-3" size="2xl" />
                                    </div>
                                </div>
                                <input 
                                    v-model="loginForm.email"
                                    type="email" 
                                    id="email"
                                    class="peer block w-full pl-12 pr-4 pt-6 pb-3 text-ex-black1 bg-ex-gray1 dark:text-ex-gray4 dark:bg-dark-ex-gray1 border-0 rounded-xl focus:ring-2 focus:ring-ex-black1 dark:focus:ring-ex-white placeholder-transparent transition-all"
                                    placeholder="Email"
                                    required 
                                />
                                <label 
                                    for="email" 
                                    class="absolute left-12 top-4 text-ex-black1 dark:text-ex-gray2 transition-all duration-200 pointer-events-none
                                        peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-ex-black1 dark:peer-focus:text-ex-white
                                        peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs
                                        peer-autofill:top-1.5 peer-autofill:text-xs"
                                >
                                    {{ t('Email Address') }}
                                </label>
                            </div>
                            <div v-if="loginForm.errors.email" class="text-ex-error text-sm mt-1">
                                {{ Array.isArray(loginForm.errors.email) ? loginForm.errors.email[0] : loginForm.errors.email }}
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-1 sm:space-y-2">
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5">
                                        <Icon name="lock-7" size="2xl" />
                                    </div>
                                </div>
                                <input 
                                    v-model="loginForm.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    id="password"
                                    class="peer block w-full pl-12 pr-12 pt-6 pb-2 text-ex-black1 bg-ex-gray1 dark:text-ex-gray4 dark:bg-dark-ex-gray1 border-0 rounded-xl focus:ring-2 focus:ring-ex-black1 dark:focus:ring-ex-white placeholder-transparent transition-all"
                                    placeholder="Password"
                                    required 
                                />

                                <label 
                                    for="password" 
                                    class="absolute left-12 top-4 text-ex-black1 dark:text-ex-gray2 transition-all duration-200 pointer-events-none
                                        peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                                        peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-ex-black1 dark:peer-focus:text-ex-white
                                        peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs
                                        peer-autofill:top-1.5 peer-autofill:text-xs"
                                >
                                    {{ t('Password') }}
                                </label>
                                <!-- Password visibility toggle button -->
                                <button
                                    type="button"
                                    @click="togglePasswordVisibility"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors"
                                >
                                    <Icon :name="showPassword ? 'eye-slash' : 'eye'" size="xl" />
                                </button>
                            </div>
                            <div v-if="loginForm.errors.password" class="text-ex-error text-sm mt-1">
                                {{ Array.isArray(loginForm.errors.password) ? loginForm.errors.password[0] : loginForm.errors.password }}
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center px-2 pb-2">
                        <label class="flex items-center gap-2">
                            <div class="relative w-4 h-4">
                                <input type="checkbox" v-model="loginForm.remember"
                                    class="peer absolute opacity-0 w-4 h-4" />
                                <div
                                    class="w-4 h-4 border-2 border-ex-gray5 rounded-md peer-checked:bg-ex-info peer-checked:border-ex-info transition-all">
                                </div>
                                <Icon name="check-mark"
                                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                                    size="sm" />
                            </div>
                            <span class="text-ex-black1 dark:text-ex-white text-[15px]">{{ t('auth.rememberMe', 'Remember Me') }}</span>
                        </label>
                        <Link :href="route('password.request')" class="text-ex-error text-[15px]">
                            {{ t('auth.forgotPassword', 'Forgot Password?') }}
                        </Link>
                    </div>

                    <button type="submit" class="w-full bg-ex-success dark:bg-dark-ex-gray2 text-ex-white rounded-2xl py-3 sm:py-4 font-semibold mt-6 sm:mt-8"
                        :disabled="loginForm.processing">
                        {{ t('auth.login', 'Login') }}
                    </button>
                </form>

                <!-- Social Login Section for Login -->
                <div class="mt-4">
                    <div class="flex items-center gap-4 mb-4">
                        <hr class="flex-1 border-ex-gray3 dark:border-ex-black2" />
                        <span class="text-ex-gray5">{{ t('common.or', 'or') }}</span>
                        <hr class="flex-1 border-ex-gray3 dark:border-ex-black2" />
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <button type="button" @click="handleFacebookAuth"
                            class="flex items-center justify-center gap-2 bg-ex-gray0 dark:bg-ex-black2 text-ex-black1 dark:text-ex-white rounded-2xl py-3 sm:py-4 px-3 sm:px-4 border border-ex-gray3 dark:border-ex-black1">
                            <div>
                                <img src="/images/social-media/facebook.svg" alt="Facebook" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </div>
                                <span class="text-sm sm:text-base">{{ t('auth.loginWithFacebook', 'Login with Facebook') }}</span>
                        </button>
                        <button type="button" @click="handleGoogleAuth"
                            class="flex items-center justify-center gap-2 bg-ex-gray0 dark:bg-ex-black2 text-ex-black1 dark:text-ex-white rounded-2xl py-3 sm:py-4 px-3 sm:px-4 border border-ex-gray3 dark:border-ex-black1">
                            <div>
                                <img src="/images/social-media/google.svg" alt="Google" class="w-5 h-5 sm:w-6 sm:h-6" />
                            </div>
                                <span class="text-sm sm:text-base">{{ t('auth.loginWithGoogle', 'Login with Google') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Signup Section -->
            <div v-if="activeTabState === 'signup'">
                <!-- Verification Message -->
                <div v-if="showVerificationMessage" class="py-4 min-h-[50vh]">
                    <div class="text-center py-6 sm:py-8">
                        <h2 class="text-lg sm:text-xl font-semibold text-ex-black3 dark:text-ex-white mb-3 sm:mb-4">{{ t('auth.verificationLinkSent', 'Verification Link Sent') }}</h2>
                        <p class="text-ex-black1 dark:text-ex-white mb-6 sm:mb-8">
                            {{ t('auth.verificationEmailSent', 'We\'ve sent a verification link to') }}
                            <span class="text-ex-info">{{ verificationEmail || signupForm.email }}</span>.
                            {{ t('auth.checkEmailAndClick', 'Please check your email and click the link to complete your registration.') }}
                        </p>

                        <!-- Success message after resend -->
                        <div v-if="resendSuccess" class="mb-4 p-3 bg-ex-success/10 text-ex-success rounded-xl text-sm">
                            {{ t('auth.emailResent', 'Verification email sent!') }}
                        </div>

                        <!-- Error message -->
                        <div v-if="resendError" class="mb-4 p-3 bg-ex-error/10 text-ex-error rounded-xl text-sm">
                            {{ resendError }}
                        </div>

                        <div class="mt-6 sm:mt-8">
                            <!-- Resend button with cooldown -->
                            <button 
                                @click="resendVerificationEmail" 
                                :disabled="resendCooldown > 0 || isResending"
                                class="text-ex-info disabled:text-ex-gray5 disabled:cursor-not-allowed transition-colors"
                            >
                                <span v-if="isResending">
                                    {{ t('auth.resendingEmail', 'Resending...') }}
                                </span>
                                <span v-else-if="resendCooldown > 0">
                                    {{ t('auth.tryAgainIn', 'Try again in') }} {{ resendCooldown }}{{ t('auth.secondsShort', 's') }}
                                </span>
                                <span v-else>
                                    {{ t('auth.didntReceiveEmail', 'Didn\'t receive the email? Try again') }}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Account Suspended Message -->
                <div v-else-if="showSuspendedMessage" class="py-4 min-h-[10vh]">
                    <div class="text-center py-6 sm:py-8">
                        <div class="mb-4">
                            <div class="text-ex-error mx-auto w-16 h-16 mb-4">
                                <Icon name="tag-user" size="5xl" />
                            </div>
                        </div>
                        <h2 class="text-lg sm:text-xl font-semibold text-ex-black3 dark:text-ex-white mb-3 sm:mb-4">{{ t('auth.accountSuspended', 'Account Suspended') }}</h2>
                        <p class="text-ex-black1 dark:text-ex-white mb-6 sm:mb-8">
                            {{ t('auth.accountSuspendedMessage', 'Your account has been suspended. Please contact support for assistance.') }}
                        </p>
                        <div class="mt-6 sm:mt-8">
                            <button @click="showSuspendedMessage = false" class="text-ex-info">
                                {{ t('auth.backToLogin', 'Back to Login') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Signup Form -->
                <div v-else>
                    <form @submit.prevent="signupSubmit" class="space-y-4 sm:space-y-6">
                        <!-- Email Field -->
                        <div class="space-y-1 sm:space-y-2">
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5 mt-1">
                                        <Icon name="Message-3" size="2xl" />
                                    </div>
                                </div>
                                <input
                                    v-model="signupForm.email"
                                    type="email"
                                    :placeholder="t('auth.enterEmail', 'Enter Your Email')"
                                    class="peer block w-full pl-12 pr-4 pt-6 pb-2 text-ex-black1 bg-ex-gray1 dark:text-ex-gray4 dark:bg-dark-ex-gray1 border-0 rounded-xl focus:ring-2 focus:ring-ex-black1 dark:focus:ring-ex-white placeholder-transparent transition-all"
                                    required
                                />
                                <label class="absolute left-12 top-4 text-ex-black1 dark:text-ex-gray2 transition-all duration-200 pointer-events-none peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-ex-black1 dark:peer-focus:text-ex-white peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs peer-autofill:top-1.5">{{ t('profile.email', 'Email') }}</label>
                            </div>
                            <div v-if="signupForm.errors.email" class="text-ex-error text-sm mt-1">
                                {{ Array.isArray(signupForm.errors.email) ? signupForm.errors.email[0] : signupForm.errors.email }}
                            </div>
                        </div>
                        <!-- Password Field -->
                        <div class="space-y-1 sm:space-y-2">
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5 mt-1">
                                        <Icon name="lock-7" size="2xl" />
                                    </div>
                                </div>
                                <input
                                    v-model="signupForm.password"
                                    :type="showSignupPassword ? 'text' : 'password'"
                                    :placeholder="t('auth.enterPassword', 'Enter Your Password')"
                                    class="peer block w-full pl-12 pr-12 pt-6 pb-2 text-ex-black1 bg-ex-gray1 dark:bg-dark-ex-gray1 dark:text-ex-gray4 border-0 rounded-xl focus:ring-2 focus:ring-ex-black1 dark:focus:ring-ex-white placeholder-transparent transition-all"
                                    required
                                />
                                <label class="absolute left-12 top-4 text-ex-black1 dark:text-ex-gray2 transition-all duration-200 pointer-events-none peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-ex-black1 dark:peer-focus:text-ex-white peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs peer-autofill:top-1.5">{{ t('settings.password', 'Password') }}</label>
                                <!-- Password visibility toggle button -->
                                <button
                                    type="button"
                                    @click="showSignupPassword = !showSignupPassword"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors"
                                >
                                    <Icon :name="showSignupPassword ? 'eye-slash' : 'eye'" size="xl" />
                                </button>
                            </div>
                            <div v-if="signupForm.errors.password" class="text-ex-error text-sm mt-1">
                                {{ Array.isArray(signupForm.errors.password) ? signupForm.errors.password[0] : signupForm.errors.password }}
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="space-y-1 sm:space-y-2">
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray5 mt-1">
                                        <Icon name="lock-7" size="2xl" />
                                    </div>
                                </div>
                                <input
                                    v-model="signupForm.password_confirmation"
                                    :type="showSignupPasswordConfirmation ? 'text' : 'password'"
                                    :placeholder="t('auth.confirmPassword', 'Confirm your password')"
                                    class="peer block w-full pl-12 pr-12 pt-6 pb-2 text-ex-black1 bg-ex-gray1 dark:text-ex-gray4 dark:bg-dark-ex-gray1 border-0 rounded-xl focus:ring-2 focus:ring-ex-black1 dark:focus:ring-ex-white placeholder-transparent transition-all"
                                    required
                                />
                                <label class="absolute left-12 top-4 text-ex-black1 dark:text-ex-gray2 transition-all duration-200 pointer-events-none peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-ex-black1 dark:peer-focus:text-ex-white peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs peer-autofill:top-1.5">{{ t('settings.confirmNewPassword', 'Confirm New Password') }}</label>

                                <!-- Password visibility toggle button -->
                                <button
                                    type="button"
                                    @click="showSignupPasswordConfirmation = !showSignupPasswordConfirmation"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-ex-gray5 hover:text-ex-black1 dark:hover:text-ex-white transition-colors"
                                >
                                    <Icon :name="showSignupPasswordConfirmation ? 'eye-slash' : 'eye'" size="xl" />
                                </button>
                            </div>
                            <div v-if="signupForm.errors.password_confirmation" class="text-ex-error text-sm mt-1">
                                {{ Array.isArray(signupForm.errors.password_confirmation) ? signupForm.errors.password_confirmation[0] : signupForm.errors.password_confirmation }}
                            </div>
                        </div>

                        <!-- Terms and Conditions Checkbox -->
                        <div class="space-y-1 mt-1">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <div class="relative w-4 h-4 flex-shrink-0">
                                    <input
                                        type="checkbox"
                                        v-model="signupForm.accept_terms"
                                        class="peer absolute opacity-0 w-4 h-4"
                                        required
                                    />
                                    <div class="w-4 h-4 border-2 border-ex-gray5 rounded-md peer-checked:bg-ex-success peer-checked:border-ex-success transition-all">
                                    </div>
                                    <Icon name="tick"
                                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                                        size="sm" />
                                </div>
                                <div class="text-sm text-ex-black1 dark:text-ex-white">
                                    {{ t('auth.iAgreeToThe', 'I agree to the') }}
                                    <a href="https://safepocket.eu/page/terms-and-condition" target="_blank" class="text-ex-info hover:underline">
                                        {{ t('auth.termsAndConditions', 'Terms and Conditions') }}
                                    </a>
                                    <span class="text-ex-error">*</span>
                                </div>
                            </label>
                            <div v-if="signupForm.errors.accept_terms" class="text-ex-error text-sm mt-1">
                                {{ Array.isArray(signupForm.errors.accept_terms) ? signupForm.errors.accept_terms[0] : signupForm.errors.accept_terms }}
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-ex-success text-ex-white rounded-xl py-3 font-semibold disabled:opacity-50"
                            :disabled="signupForm.processing || checkCantSubmit()"
                        >
                            {{ t('auth.signup', 'Signup') }}
                        </button>
                    </form>

                    <!-- Social Login Section for Signup -->
                    <div class="mt-4">
                        <div class="flex items-center gap-4 mb-4">
                            <hr class="flex-1 border-ex-gray3 dark:border-ex-black2" />
                            <span class="text-ex-gray5">{{ t('common.or', 'or') }}</span>
                            <hr class="flex-1 border-ex-gray3 dark:border-ex-black2" />
                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <button type="button" @click="handleFacebookAuth"
                                class="flex items-center justify-center gap-2 bg-ex-gray0 dark:bg-ex-black2 text-ex-black1 dark:text-ex-white rounded-2xl py-3 sm:py-4 px-3 sm:px-4 border border-ex-gray3 dark:border-ex-black1">
                                <div>
                                    <img src="/images/social-media/facebook.svg" alt="Facebook" class="w-5 h-5 sm:w-6 sm:h-6" />
                                </div>
                                <span class="text-sm sm:text-base">{{ t('auth.signupWithFacebook', 'Signup with Facebook') }}</span>
                            </button>
                            <button type="button" @click="handleGoogleAuth"
                                class="flex items-center justify-center gap-2 bg-ex-gray0 dark:bg-ex-black2 text-ex-black1 dark:text-ex-white rounded-2xl py-3 sm:py-4 px-3 sm:px-4 border border-ex-gray3 dark:border-ex-black1">
                                <div>
                                    <img src="/images/social-media/google.svg" alt="Google" class="w-5 h-5 sm:w-6 sm:h-6" />
                                </div>
                                <span class="text-sm sm:text-base">{{ t('auth.signupWithGoogle', 'Signup with Google') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Language Selector - Always visible -->
            <div class="flex justify-center items-center gap-1 mt-5 sm:mt-6 mb-3 relative">
                <span class="text-ex-black1 dark:text-ex-white">{{ t('language.title', 'Language') }}</span>
                <div
                    @click="showLanguageSelector = !showLanguageSelector"
                    class="flex items-center gap-1 text-ex-black1 dark:text-ex-white cursor-pointer"
                >
                    <Icon name="arrow-down" />
                    <img :src="getCurrentLanguageFlag()" :alt="currentLanguage.toUpperCase()" class="w-6 h-4" />
                </div>

                <!-- Language Dropdown -->
                <div
                    v-if="showLanguageSelector"
                    class="absolute bottom-full mb-2 bg-ex-white dark:bg-dark-ex-white rounded-xl shadow-lg p-2 w-40 z-50"
                >
                    <div
                        v-for="language in languages"
                        :key="language.code"
                        @click="selectLanguage(language.code)"
                        class="flex items-center justify-between p-2 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 rounded-lg cursor-pointer"
                        :class="{'bg-ex-gray1 dark:bg-dark-ex-gray1': currentLanguage === language.code}"
                    >
                        <div class="flex items-center gap-2">
                            <img :src="language.flag" :alt="language.code.toUpperCase()" class="w-6 h-4" />
                            <span class="text-ex-black1 dark:text-ex-white">{{ language.name }}</span>
                        </div>
                        <div v-if="currentLanguage === language.code" class="w-3 h-3 bg-ex-success rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add PWA Install Prompt -->
        <PWAInstallPrompt />
    </div>
</template>

<style scoped>
/* Safari safe-area support */
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom, 0px);
}

/* Ensure content is scrollable and not cut off in Safari */
@supports (-webkit-touch-callout: none) {
    /* Safari-specific fixes */
    .min-h-screen {
        min-height: -webkit-fill-available;
    }
}

/* Login.vue */
input:-webkit-autofill,
input:-webkit-autofill:hover, 
input:-webkit-autofill:focus {
    -webkit-text-fill-color: #000; /* Use your text color */
    -webkit-box-shadow: 0 0 0px 1000px #F3F4F6 inset; /* Matches bg-ex-gray1 */
    transition: background-color 5000s ease-in-out 0s;
}

/* Dark mode version */
.dark input:-webkit-autofill,
.dark input:-webkit-autofill:hover, 
.dark input:-webkit-autofill:focus {
    -webkit-text-fill-color: #fff;
    -webkit-box-shadow: 0 0 0px 1000px #1F2937 inset; /* Matches dark bg */
}
</style>
