<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-md">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    You're Offline
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Please check your internet connection and try again.
                </p>
            </div>
            <div class="mt-8 space-y-6">
                <button
                    @click="retryConnection"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    Retry Connection
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
const retryConnection = () => {
    window.location.reload();
};
</script> 