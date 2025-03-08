<script setup>
import { defineProps, defineEmits } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from "@/Components/Icon.vue";

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close']);
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center px-4">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/50 backdrop-blur" @click="$emit('close')"></div>

        <!-- Modal -->
        <div class="relative w-full max-w-md bg-ex-black3 rounded-[32px] p-6">
            <!-- Close Button -->
            <button
                @click="$emit('close')"
                class="absolute right-6 top-6 w-8 h-8 flex items-center justify-center"
            >
                <Icon name="Close-Square-3" size="2xl" class="w-5 h-5 text-ex-gray0" />
            </button>

            <!-- Content -->
            <div class="text-center">
                <h2 class="text-2xl font-bold text-white mb-16">Create New Transaction</h2>

                <!-- Lock Icon Placeholder -->
                <div class="w-32 h-32 mx-auto mb-8">
                    <img src="/images/lock.png" alt="Lock Icon" class="w-full h-full">
                </div>

                <h3 class="text-ex-error text-2xl font-bold mb-4">You Cannot Create A Transaction</h3>

                <p class="text-white text-lg mb-12">
                    To create a transaction, you must first complete your personal information.
                </p>

                <Link
                    href="/profile/personal-information"
                    class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                >
                    Personal Information
                </Link>
            </div>
        </div>
    </div>
</template>
