<script setup>
import { ref, onMounted } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import PWAInstallPrompt from '@/Components/PWAInstallPrompt.vue';

const activeTab = ref('login');

onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam === 'register' || tabParam === 'signup') {
        activeTab.value = 'signup';
    }
});

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const signupForm = useForm({
    email: '',
    password: '',
    password_confirmation: '',
    accept_terms: false,
});

const loginSubmit = () => {
    loginForm.post(route('login'), {
        onFinish: () => loginForm.reset('password'),
    });
};

const signupSubmit = () => {
    signupForm.post(route('signup.request'), {
        onFinish: () => signupForm.reset('password', 'password_confirmation'),
    });
};

const togglePasswordVisibility = (inputId) => {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
};
</script>

<template>
    <div class="min-h-screen md:w-[500px] mx-auto dark:bg-dark-ex-white text-ex-gray0">
        <!-- Back Button -->
        <div class="p-4">
            <Link href="/" class="text-3xl text-ex-gray0">
                <Icon name="Arrow---Left-3" size="2xl" />
            </Link>
        </div>

        <!-- Logo -->
        <div class="flex items-center flex-col mt-8">
            <img src="/logo.svg" alt="SafePocket" class="w-24 h-24" />
            <h1 class="text-2xl font-bold mt-4 mb-8">SafePocket</h1>
        </div>

        <!-- Login/Signup Container -->
        <div class="dark:bg-dark-ex-gray2 rounded-t-[32px] min-h-[calc(100vh-240px)]">
            <div class="px-6 pt-6">
                <!-- Tabs -->
                <div class="bg-white dark:bg-dark-ex-white rounded-2xl p-1 flex gap-2 mb-8">
                    <button
                        @click="activeTab = 'login'"
                        class="flex-1 py-3 rounded-xl text-lg font-semibold transition-all duration-300"
                        :class="activeTab === 'login' ? 'bg-[#2A2A2A] text-white' : 'text-gray-400'"
                    >
                        Login
                    </button>
                    <button
                        @click="activeTab = 'signup'"
                        class="flex-1 py-3 rounded-xl text-lg font-semibold transition-all duration-300"
                        :class="activeTab === 'signup' ? 'bg-[#2A2A2A] text-white' : 'text-gray-400'"
                    >
                        Signup
                    </button>
                </div>

                <!-- Forms Container -->
                <div>
                    <!-- Login Form -->
                    <form v-if="activeTab === 'login'" @submit.prevent="loginSubmit" class="space-y-6">
                        <h2 class="text-2xl font-bold text-center mb-8">Hi, Welcome Back! 👋</h2>

                        <TextInput
                            v-model="loginForm.email"
                            type="email"
                            label="Email"
                            placeholder="Enter Your Email"
                            icon="Message-3"
                            required
                        />

                        <TextInput
                            v-model="loginForm.password"
                            type="password"
                            label="Password"
                            placeholder="Enter Your Password"
                            icon="lock-7"
                            required
                        />

                        <div class="flex justify-between items-center">
                            <label class="flex items-center gap-2">
                                <div class="relative w-5 h-5">
                                    <input
                                        type="checkbox"
                                        v-model="loginForm.remember"
                                        class="peer absolute opacity-0 w-5 h-5"
                                    />
                                    <div class="w-5 h-5 border-2 border-gray-600 rounded-md peer-checked:bg-[#4263EB] peer-checked:border-[#4263EB] transition-all"></div>
                                    <Icon
                                        name="check-mark"
                                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                                        size="sm"
                                    />
                                </div>
                                <span class="text-white">Remember Me</span>
                            </label>
                            <Link :href="route('password.request')" class="text-[#FF4D4D]">
                                Forgot Password?
                            </Link>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-ex-success text-white rounded-xl py-3 font-semibold"
                            :disabled="loginForm.processing"
                        >
                            Login
                        </button>
                    </form>

                    <!-- Signup Form -->
                    <form v-else @submit.prevent="signupSubmit" class="space-y-6">
                        <TextInput
                            v-model="signupForm.email"
                            type="email"
                            label="Email"
                            placeholder="Enter Your Email"
                            icon="Message"
                            required
                        />

                        <TextInput
                            v-model="signupForm.password"
                            type="password"
                            label="Create Password"
                            placeholder="Create Password"
                            icon="lock-7"
                            required
                        />

                        <TextInput
                            v-model="signupForm.password_confirmation"
                            type="password"
                            label="Confirm Password"
                            placeholder="Confirm Password"
                            icon="lock-7"
                            required
                        />

                        <label class="flex items-center gap-2">
                            <div class="relative w-5 h-5">
                                <input
                                    type="checkbox"
                                    v-model="signupForm.accept_terms"
                                    class="peer absolute opacity-0 w-5 h-5"
                                    required
                                />
                                <div class="w-5 h-5 border-2 border-gray-600 rounded-md peer-checked:bg-[#4263EB] peer-checked:border-[#4263EB] transition-all"></div>
                                <Icon
                                    name="check"
                                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                                    size="sm"
                                />
                            </div>
                            <span class="text-white">I Accept Terms Of Use & Privacy Policy</span>
                        </label>

                        <button
                            type="submit"
                            class="w-full bg-ex-success text-white rounded-xl py-3 font-semibold"
                            :disabled="signupForm.processing"
                        >
                            Signup
                        </button>
                    </form>

                    <!-- Social Login Section -->
                    <div class="mt-8">
                        <div class="flex items-center gap-4 mb-6">
                            <hr class="flex-1 border-gray-700" />
                            <span class="text-gray-500">Or With</span>
                            <hr class="flex-1 border-gray-700" />
                        </div>

                        <div class="flex gap-4">
                            <button type="button" class="flex-1 flex items-center justify-center gap-2 bg-[#1E1E1E] text-white rounded-xl py-3 border border-gray-700">
                                <Icon name="Facebook" size="xl" />
                                {{ activeTab === 'login' ? 'Login' : 'Signup' }} with Facebook
                            </button>
                            <button type="button" class="flex-1 flex items-center justify-center gap-2 bg-[#1E1E1E] text-white rounded-xl py-3 border border-gray-700">
                                <Icon name="Google" size="xl" />
                                {{ activeTab === 'login' ? 'Login' : 'Signup' }} with Google
                            </button>
                        </div>
                    </div>

                    <!-- Language Selector -->
                    <div class="flex justify-center items-center gap-1 mt-8 pb-4">
                        <span class="text-white">Language</span>
                        <button class="flex items-center gap-1 text-white">
                            <Icon name="arrow-down" />
                            <img src="/images/us-flag.svg" alt="US" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add PWA Install Prompt -->
        <PWAInstallPrompt />
    </div>
</template>

<style scoped>
.rounded-xl {
    border-radius: 1rem;
}
</style>
