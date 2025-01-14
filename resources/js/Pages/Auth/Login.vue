<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-[#1E1E1E] text-white">
        <!-- Back Button -->
        <div class="p-4">
            <Link href="/" class="text-3xl text-white">‹</Link>
        </div>

        <!-- Logo -->
        <div class="flex justify-center mt-8 mb-12">
            <img src="/logo.svg" alt="SafePocket" class="w-24 h-24" />
            <h1 class="text-2xl font-bold mt-4">SafePocket</h1>
        </div>

        <!-- Login/Signup Tabs -->
        <div class="flex justify-center mb-8">
            <div class="bg-[#2A2A2A] rounded-full p-1 flex gap-2">
                <button class="px-12 py-2 rounded-full bg-[#4263EB] text-white">Login</button>
                <Link :href="route('register')" class="px-12 py-2 rounded-full text-gray-400">Signup</Link>
            </div>
        </div>

        <h2 class="text-center text-2xl font-semibold mb-8">Hi, Welcome Back! 👋</h2>

        <form @submit.prevent="submit" class="px-6">
            <div class="mb-6">
                <label class="text-gray-300 mb-2 block">Email</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-gray-400">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        v-model="form.email"
                        class="w-full bg-[#2A2A2A] rounded-xl py-3 px-12 text-white placeholder-gray-500"
                        placeholder="Enter Your Email"
                        required
                    />
                </div>
            </div>

            <div class="mb-6">
                <label class="text-gray-300 mb-2 block">Password</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-gray-400">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM15.1 8H8.9V6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        v-model="form.password"
                        class="w-full bg-[#2A2A2A] rounded-xl py-3 px-12 text-white placeholder-gray-500"
                        placeholder="Enter Your Password"
                        required
                    />
                    <button type="button" class="absolute right-4 top-3.5 text-gray-400">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5C17 19.5 21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15C13.66 15 15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex justify-between items-center mb-8">
                <label class="flex items-center gap-2">
                    <input
                        type="checkbox"
                        v-model="form.remember"
                        class="w-5 h-5 rounded bg-[#2A2A2A] border-gray-600 text-[#4263EB] focus:ring-[#4263EB]"
                    />
                    <span class="text-gray-300">Remember Me</span>
                </label>
                <Link v-if="canResetPassword" :href="route('password.request')" class="text-red-500">
                    Forgot Password?
                </Link>
            </div>

            <button
                type="submit"
                class="w-full bg-[#4263EB] text-white rounded-xl py-3 font-semibold mb-6"
                :disabled="form.processing"
            >
                Login
            </button>

            <div class="flex items-center gap-4 mb-6">
                <hr class="flex-1 border-gray-700" />
                <span class="text-gray-500">Or With</span>
                <hr class="flex-1 border-gray-700" />
            </div>

            <div class="space-y-4">
                <button type="button" class="w-full flex items-center justify-center gap-2 bg-[#4263EB] text-white rounded-xl py-3">
                    <img src="/facebook.svg" alt="Facebook" class="w-6 h-6" />
                    Login with Facebook
                </button>
                <button type="button" class="w-full flex items-center justify-center gap-2 border border-gray-700 text-white rounded-xl py-3">
                    <img src="/google.svg" alt="Google" class="w-6 h-6" />
                    Login with Google
                </button>
            </div>

            <div class="flex justify-center items-center gap-2 mt-8 mb-4">
                <span class="text-gray-400">Language</span>
                <button class="flex items-center gap-1 text-white">
                    <img src="/us-flag.svg" alt="US" class="w-6 h-4" />
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M6 8L2 4H10L6 8Z" fill="currentColor"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</template>

<style scoped>
input[type="checkbox"] {
    @apply rounded;
    border: 2px solid #4263EB;
}

input[type="checkbox"]:checked {
    background-color: #4263EB;
    border-color: #4263EB;
}

.rounded-xl {
    border-radius: 1rem;
}
</style>
