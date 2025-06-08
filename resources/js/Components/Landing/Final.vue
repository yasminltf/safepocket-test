<script setup>

import Icon from "@/Components/Icon.vue";

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['close', 'save']);

</script>

<template>
    <section id="final" class="min-h-screen bg-[#E1FFF5] relative">
        <!-- Main Content -->
        <div class="container mx-auto px-4 pt-12 md:pt-20 pb-32">
            <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Left Side - Contact Form -->
                <div class="md:col-span-6">
                    <div class="bg-white/80 flex flex-col md:flex-row gap-6 backdrop-blur-md rounded-[48px] p-8 md:p-12">
                        <!-- Contact Info -->
                        <div class="flex flex-col justify-between gap-4 md:gap-0">
                            <!-- Phone -->
                            <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                <div class="w-6 h-6 text-black flex items-center justify-center">
                                    <Icon name="Call-3" size="xl" />
                                </div>
                                <span class="text-[#1E1E1E] font-medium">+98216624754</span>
                            </div>

                            <!-- Email -->
                            <div class="flex items-center gap-4 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                <div class="w-6 h-6 text-black flex items-center justify-center">
                                    <Icon name="Message-3" size="xl" />
                                </div>
                                <span class="text-[#1E1E1E] font-medium">info@safepocket.com</span>
                            </div>

                            <!-- Social Media -->
                            <div class="flex justify-between items-center gap-6 bg-[#F8F8F8] rounded-2xl px-6 py-4">
                                <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                    <Icon name="instagram" size="xl" />
                                </a>
                                <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                    <Icon name="instagram" size="xl" />
                                </a>
                                <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                    <Icon name="instagram" size="xl" />
                                </a>
                                <a href="#" class="w-6 h-6 flex text-black items-center justify-center hover:text-[#22D15E] transition-colors">
                                    <Icon name="instagram" size="xl" />
                                </a>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <form @submit.prevent class="space-y-4 flex-1">
                            <input
                                type="email"
                                :placeholder="lang.landing.contact.formEmailPlaceholder"
                                class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                            />
                            <textarea
                                :placeholder="lang.landing.contact.formMessagePlaceholder"
                                rows="6"
                                class="w-full bg-[#F8F8F8] rounded-2xl px-6 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60 resize-none"
                            ></textarea>
                            <button class="w-full bg-[#22D15E] text-white rounded-2xl py-4 font-semibold hover:bg-[#1bb850] transition-colors">
                                {{ lang.landing.contact.sendButton }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Side - Contact Info -->
                <div class="md:col-span-6 mt-8 md:mt-0">
                    <div class="bg-gradient-to-b from-[#51FFE2] to-[#51FFE2]/30 backdrop-blur-md rounded-t-full min-h-[calc(100vh-8rem)] flex flex-col items-center justify-start pt-12 text-center relative">
                        <h2 class="text-4xl md:text-5xl font-bold mt-12 md:mt-20 text-[#1E1E1E] mb-4">{{ lang.landing.contact.contactTitle }}</h2>
                        <p class="text-[#1E1E1E]/70 max-w-[80%] mb-8">
                            {{ lang.landing.contact.contactDescription }}
                        </p>
                        <img
                            src="/images/landing/contact-hands.png"
                            alt="Contact"
                            class="w-[80%] absolute bottom-0"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="absolute bottom-0 left-0 right-0 backdrop-blur-xl py-8 z-10">
            <div class="container mx-auto px-4">
                <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row items-center justify-between gap-8 md:gap-0">
                    <!-- Left Side - Logo and Text -->
                    <div class="flex items-center gap-4 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:pr-8">
                        <img src="/images/logo.svg" alt="SafePocket" class="h-12" />
                        <div>
                            <div class="text-[#1E1E1E] font-bold text-xl">
                                {{ lang.landing.footer.safe }}<span class="text-[#22D15E]">{{ lang.landing.footer.pocket }}</span>
                            </div>
                            <div class="text-[#1E1E1E]/60 text-sm">
                                {{ lang.landing.footer.tagline }}
                            </div>
                        </div>
                    </div>

                    <!-- Middle - Newsletter -->
                    <div class="flex flex-col items-center gap-6 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:px-8">
                        <div class="relative">
                            <Label>
                                <span class="text-[#1E1E1E] font-semibold">{{ lang.landing.footer.newsletter }}</span>
                                <span class="text-[#1E1E1E]/60 text-sm ml-2">{{ lang.landing.footer.newsletterSubtext }}</span>
                            </Label>
                            <input
                                type="email"
                                :placeholder="lang.landing.footer.newsletterPlaceholder"
                                class="w-[300px] mt-2 border border-[#1E1E1E]/10 rounded-2xl pl-6 pr-32 py-4 text-[#1E1E1E] placeholder-[#1E1E1E]/60"
                            />
                            <button class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#FF9900] text-white rounded-xl px-6 py-2 font-semibold hover:bg-[#e68a00] transition-colors">
                                {{ lang.landing.footer.subscribe }}
                            </button>
                        </div>
                    </div>

                    <!-- Right Side - Links -->
                    <div class="flex items-center gap-6 px-8">
                        <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.support }}</a>
                        <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.terms }}</a>
                        <a href="#" class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium">{{ lang.landing.footer.about }}</a>
                    </div>
                </div>

                <div class="h-[1px] my-6 bg-[#1E1E1E]/10 w-full"></div>
                <!-- Powered By -->
                <div class="text-center text-[#1E1E1E]/60 text-sm">
                    {{ lang.landing.footer.poweredBy }}
                </div>
            </div>
        </footer>
    </section>
</template>

<style scoped>

</style>
