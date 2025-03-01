<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    email: {
        type: String,
        required: true
    },
    token: {
        type: String,
        required: true
    }
});

const form = useForm({
    username: '',
    password: '',
    password_confirmation: '',
    email: props.email,
    token: props.token
});

const submit = () => {
    form.post(route('signup.complete'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const isPasswordVisible = ref(false);
const isConfirmPasswordVisible = ref(false);

const togglePasswordVisibility = () => {
    isPasswordVisible.value = !isPasswordVisible.value;
};

const toggleConfirmPasswordVisibility = () => {
    isConfirmPasswordVisible.value = !isConfirmPasswordVisible.value;
};
</script>

<template>
    <Head title="Complete Sign Up" />

    <div class="min-h-screen flex flex-col bg-ex-black4 text-ex-gray0">
        <!-- Back button and logo -->
        <div class="relative z-10 pt-6 px-6">
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center justify-center w-10 h-10 rounded-full bg-ex-black3 hover:bg-ex-black2 transition-colors">
                    <div class="text-ex-gray0">
                        <Icon name="arrow-left" class="w-5 h-5" />
                    </div>
                </a>
                <div class="flex items-center">
                    <span class="text-green-500 font-bold text-xl">Safe</span>
                    <span class="text-ex-gray0 font-bold text-xl">Pocket</span>
                </div>
                <div class="w-10"></div> <!-- Spacer for alignment -->
            </div>
        </div>

        <!-- Animated background -->
        <div class="absolute top-0 left-0 w-full h-64 overflow-hidden">
            <div class="absolute w-64 h-64 rounded-full bg-gradient-to-r from-blue-500/20 to-blue-600/20 blur-3xl -top-20 -left-20 animate-float"></div>
            <div class="absolute w-64 h-64 rounded-full bg-gradient-to-r from-green-500/20 to-green-600/20 blur-3xl top-10 left-40 animate-float-delayed"></div>
            <div class="absolute w-64 h-64 rounded-full bg-gradient-to-r from-red-500/20 to-red-600/20 blur-3xl -top-10 right-20 animate-float-more-delayed"></div>
        </div>

        <!-- Main content -->
        <div class="flex-grow flex flex-col mt-16">
            <div class="w-full max-w-md mx-auto bg-ex-black3 rounded-t-[32px] flex-grow">
                <div class="p-8">
                    <h1 class="text-2xl font-bold text-center mb-8">Complete Your Account</h1>
                    
                    <div class="mb-6">
                        <div class="text-sm text-ex-gray1 mb-2">Email Address</div>
                        <div class="bg-ex-black2 p-4 rounded-lg text-ex-gray0">{{ email }}</div>
                    </div>

                    <form @submit.prevent="submit">
                        <div class="mb-6">
                            <div class="text-sm text-ex-gray1 mb-2">Username</div>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray1">
                                        <Icon name="user" class="w-5 h-5" />
                                    </div>
                                </div>
                                <TextInput
                                    id="username"
                                    type="text"
                                    class="w-full bg-ex-black2 border-0 rounded-lg py-4 pl-12 pr-4 text-ex-gray0 placeholder-ex-gray2 focus:ring-1 focus:ring-green-500"
                                    v-model="form.username"
                                    required
                                    autofocus
                                    placeholder="Choose a username"
                                />
                            </div>
                            <InputError class="mt-2" :message="form.errors.username" />
                        </div>

                        <div class="mb-6">
                            <div class="text-sm text-ex-gray1 mb-2">Password</div>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray1">
                                        <Icon name="lock" class="w-5 h-5" />
                                    </div>
                                </div>
                                <TextInput
                                    id="password"
                                    :type="isPasswordVisible ? 'text' : 'password'"
                                    class="w-full bg-ex-black2 border-0 rounded-lg py-4 pl-12 pr-12 text-ex-gray0 placeholder-ex-gray2 focus:ring-1 focus:ring-green-500"
                                    v-model="form.password"
                                    required
                                    placeholder="Create a password"
                                />
                                <button 
                                    type="button" 
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-ex-gray1 hover:text-ex-gray0 transition-colors"
                                    @click="togglePasswordVisibility"
                                >
                                    <div class="text-ex-gray1">
                                        <Icon :name="isPasswordVisible ? 'eye-off' : 'eye'" class="w-5 h-5" />
                                    </div>
                                </button>
                            </div>
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>

                        <div class="mb-8">
                            <div class="text-sm text-ex-gray1 mb-2">Confirm Password</div>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                    <div class="text-ex-gray1">
                                        <Icon name="lock" class="w-5 h-5" />
                                    </div>
                                </div>
                                <TextInput
                                    id="password_confirmation"
                                    :type="isConfirmPasswordVisible ? 'text' : 'password'"
                                    class="w-full bg-ex-black2 border-0 rounded-lg py-4 pl-12 pr-12 text-ex-gray0 placeholder-ex-gray2 focus:ring-1 focus:ring-green-500"
                                    v-model="form.password_confirmation"
                                    required
                                    placeholder="Confirm your password"
                                />
                                <button 
                                    type="button" 
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-ex-gray1 hover:text-ex-gray0 transition-colors"
                                    @click="toggleConfirmPasswordVisibility"
                                >
                                    <div class="text-ex-gray1">
                                        <Icon :name="isConfirmPasswordVisible ? 'eye-off' : 'eye'" class="w-5 h-5" />
                                    </div>
                                </button>
                            </div>
                            <InputError class="mt-2" :message="form.errors.password_confirmation" />
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-4 px-6 rounded-lg transition-colors"
                            :disabled="form.processing"
                        >
                            Complete Sign Up
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}

@keyframes float-delayed {
    0% { transform: translateY(-20px); }
    50% { transform: translateY(0px); }
    100% { transform: translateY(-20px); }
}

@keyframes float-more-delayed {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-float-delayed {
    animation: float-delayed 7s ease-in-out infinite;
}

.animate-float-more-delayed {
    animation: float-more-delayed 8s ease-in-out infinite;
}
</style> 