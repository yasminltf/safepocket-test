<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {useTemplateRef} from "vue";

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

const togglePasswordVisibility = () => {
    let passwordInput = document.getElementById('passwordInput');
    passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
};
</script>

<template>
    <div class="min-h-screen bg-[#1E1E1E] text-white">
        <!-- Back Button -->
        <div class="p-4">
            <Link href="/" class="text-3xl text-white">
                <Icon name="Arrow---Left-3" size="2xl" />
            </Link>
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
                        <Icon name="Message" size="2xl" />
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
                        <Icon name="lock-7" size="2xl" />
                    </span>
                    <input
                        type="password"
                        v-model="form.password"
                        class="w-full bg-[#2A2A2A] rounded-xl py-3 px-12 text-white placeholder-gray-500"
                        placeholder="Enter Your Password"
                        id="passwordInput"
                        required
                    />
                    <button @click="togglePasswordVisibility" type="button" class="absolute right-4 top-3.5 text-gray-400">
                        <Icon name="Show" size="xl" />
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
                    <Icon name="Facebook" />
                    Login with Facebook
                </button>
                <button type="button" class="w-full flex items-center justify-center gap-2 border border-gray-700 text-white rounded-xl py-3">
                    <Icon name="Google" />
                    Login with Google
                </button>
            </div>

            <div class="flex justify-center items-center gap-2 mt-8 mb-4">
                <span class="text-gray-400">Language</span>
                <button class="flex items-center gap-1 text-white">
                    <img src="/us-flag.svg" alt="US" class="w-6 h-4" />
                    <Icon name="Arrow---Down-3" />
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
