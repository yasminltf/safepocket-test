<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import Icon from '@/Components/Icon.vue';

const showMenu = ref(false);

const toggleMenu = () => {
    showMenu.value = !showMenu.value;
};
</script>

<template>
    <Head title="Welcome" />
    <div class="min-h-screen bg-[#1E1E1E] text-white">
        <!-- Header -->
        <header class="flex justify-between items-center p-4">
            <div class="flex items-center gap-4">
                <img src="/logo.svg" alt="SafePocket" class="w-8 h-8" />
                <span class="text-xl font-semibold">SafePocket</span>
            </div>
            <div class="flex items-center gap-4">
                <Link :href="route('login')" class="flex items-center gap-2 bg-[#4263EB] text-white px-6 py-2 rounded-full">
                    <Icon name="login" />
                    Sign In
                </Link>
                <button @click="toggleMenu" class="p-2 rounded-lg bg-[#2A2A2A]">
                    <Icon name="menu" />
                </button>
            </div>
        </header>

        <!-- Menu Overlay -->
        <div v-if="showMenu" class="fixed inset-0 bg-black bg-opacity-50 z-50" @click="toggleMenu">
            <div class="absolute bottom-0 left-0 right-0 bg-[#1E1E1E] p-4 rounded-t-3xl transform transition-transform duration-300"
                 @click.stop>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl">Menu</h2>
                    <button @click="toggleMenu" class="text-2xl">&times;</button>
                </div>
                
                <div class="flex gap-4 mb-8">
                    <Link :href="route('signup')" class="flex-1 bg-[#2A2A2A] text-white px-4 py-2 rounded-lg text-center">
                        Sign Up
                    </Link>
                    <Link :href="route('login')" class="flex-1 bg-[#4263EB] text-white px-4 py-2 rounded-lg text-center">
                        Sign In
                    </Link>
                </div>

                <nav class="space-y-4 mb-8">
                    <Link href="/" class="flex items-center gap-3 text-gray-300 hover:text-white">
                        <Icon name="home" />
                        Home
                    </Link>
                    <Link href="/roadmap" class="flex items-center gap-3 text-gray-300 hover:text-white">
                        <Icon name="roadmap" />
                        Transaction Roadmap
                    </Link>
                    <Link href="/features" class="flex items-center gap-3 text-gray-300 hover:text-white">
                        <Icon name="features" />
                        Features
                    </Link>
                    <Link href="/faq" class="flex items-center gap-3 text-gray-300 hover:text-white">
                        <Icon name="faq" />
                        FAQ
                    </Link>
                    <Link href="/contact" class="flex items-center gap-3 text-gray-300 hover:text-white">
                        <Icon name="contact" />
                        Contact Us
                    </Link>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <main class="px-4 py-8">
            <!-- Hero Section -->
            <section class="text-center mb-16">
                <h1 class="text-4xl font-bold mb-4">
                    Safe and Secure<br />
                    Cryptocurrency Exchange
                </h1>
                <p class="text-gray-400 mb-8">
                    Experience seamless trading with our<br />
                    advanced platform
                </p>
                <div class="flex justify-center gap-4">
                    <Link :href="route('signup')" class="bg-[#4263EB] text-white px-8 py-3 rounded-full">
                        Get Started
                    </Link>
                    <button class="border border-[#4263EB] text-[#4263EB] px-8 py-3 rounded-full">
                        Learn More
                    </button>
                </div>
            </section>

            <!-- Features Section -->
            <section class="mb-16">
                <h2 class="text-3xl font-bold text-center mb-8">Our Features</h2>
                <div class="grid gap-6">
                    <div class="bg-[#2A2A2A] p-6 rounded-xl">
                        <Icon name="security" class="text-3xl mb-4" />
                        <h3 class="text-xl font-semibold mb-2">Secure Trading</h3>
                        <p class="text-gray-400">Advanced security measures to protect your assets</p>
                    </div>
                    <div class="bg-[#2A2A2A] p-6 rounded-xl">
                        <Icon name="fast" class="text-3xl mb-4" />
                        <h3 class="text-xl font-semibold mb-2">Fast Transactions</h3>
                        <p class="text-gray-400">Quick and efficient cryptocurrency exchanges</p>
                    </div>
                    <div class="bg-[#2A2A2A] p-6 rounded-xl">
                        <Icon name="support" class="text-3xl mb-4" />
                        <h3 class="text-xl font-semibold mb-2">24/7 Support</h3>
                        <p class="text-gray-400">Round-the-clock customer assistance</p>
                    </div>
                </div>
            </section>

            <!-- How It Works Section -->
            <section class="mb-16">
                <h2 class="text-3xl font-bold text-center mb-8">How It Works</h2>
                <div class="space-y-8">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#4263EB] flex items-center justify-center">1</div>
                        <div>
                            <h3 class="font-semibold mb-1">Create Account</h3>
                            <p class="text-gray-400">Sign up and verify your identity</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#4263EB] flex items-center justify-center">2</div>
                        <div>
                            <h3 class="font-semibold mb-1">Fund Your Wallet</h3>
                            <p class="text-gray-400">Deposit cryptocurrency or fiat</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#4263EB] flex items-center justify-center">3</div>
                        <div>
                            <h3 class="font-semibold mb-1">Start Trading</h3>
                            <p class="text-gray-400">Exchange cryptocurrencies securely</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section class="mb-16">
                <h2 class="text-3xl font-bold text-center mb-4">Contact us</h2>
                <p class="text-center text-gray-400 mb-8">
                    You can use the following methods to contact us.<br />
                    Share your comments and suggestions with us
                </p>

                <!-- Contact Info -->
                <div class="space-y-6 mb-8">
                    <div class="flex items-center gap-4">
                        <Icon name="phone" class="text-2xl" />
                        <span>+98216624754</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <Icon name="email" class="text-2xl" />
                        <span>info@safepocket.com</span>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="flex justify-center gap-8 mb-12">
                    <a href="#" class="text-2xl">
                        <Icon name="instagram" />
                    </a>
                    <a href="#" class="text-2xl">
                        <Icon name="twitter" />
                    </a>
                    <a href="#" class="text-2xl">
                        <Icon name="facebook" />
                    </a>
                    <a href="#" class="text-2xl">
                        <Icon name="whatsapp" />
                    </a>
                </div>

                <!-- Contact Form -->
                <form class="space-y-6">
                    <div>
                        <input
                            type="email"
                            placeholder="Email Address*"
                            class="w-full bg-[#2A2A2A] text-white rounded-lg px-4 py-3 placeholder-gray-500"
                            required
                        />
                    </div>
                    <div>
                        <textarea
                            placeholder="Text Message*"
                            rows="6"
                            class="w-full bg-[#2A2A2A] text-white rounded-lg px-4 py-3 placeholder-gray-500"
                            required
                        ></textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#4263EB] text-white py-3 rounded-lg">
                        Send Message
                    </button>
                </form>
            </section>
        </main>
    </div>
</template>

<style scoped>
.rounded-lg {
    border-radius: 1rem;
}

.rounded-xl {
    border-radius: 1.5rem;
}

.rounded-full {
    border-radius: 9999px;
}
</style>
