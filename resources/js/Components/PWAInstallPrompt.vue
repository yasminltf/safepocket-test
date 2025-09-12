<template>
    <div v-if="showInstallPrompt" class="fixed bottom-0 left-0 right-0 p-4 bg-white dark:bg-dark-ex-gray0 shadow-lg border-t border-gray-200 dark:border-dark-ex-gray2">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <img src="/images/icons/icon-192x192.png" alt="SafePocket" class="h-12 w-12">
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        Install SafePocket App
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Install our app for a better experience
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button
                    @click="hidePrompt"
                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-500"
                >
                    Not now
                </button>
                <button
                    @click="installPWA"
                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    Install
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const showInstallPrompt = ref(false);
const deferredPrompt = ref(null);

onMounted(() => {
    // Check if user has already dismissed or installed
    const hasInteracted = localStorage.getItem('pwaPromptInteracted');
    if (hasInteracted) return;

    window.addEventListener('beforeinstallprompt', (e) => {
        // Prevent Chrome 67 and earlier from automatically showing the prompt
        e.preventDefault();
        // Stash the event so it can be triggered later
        deferredPrompt.value = e;
        showInstallPrompt.value = true;
    });

    window.addEventListener('appinstalled', () => {
        hidePrompt();
    });
});

const installPWA = async () => {
    if (!deferredPrompt.value) return;

    // Show the install prompt
    deferredPrompt.value.prompt();

    // Wait for the user to respond to the prompt
    const { outcome } = await deferredPrompt.value.userChoice;
    console.log(`User response to the install prompt: ${outcome}`);

    // Clear the deferredPrompt for next time
    deferredPrompt.value = null;
    hidePrompt();
};

const hidePrompt = () => {
    showInstallPrompt.value = false;
    localStorage.setItem('pwaPromptInteracted', 'true');
};
</script>
