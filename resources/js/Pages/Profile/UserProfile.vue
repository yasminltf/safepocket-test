<template>
    <div v-if="showBiometricVerification">
        <BiometricVerification @close="showBiometricVerification = false" />
    </div>
    <div v-else class="profile-container bg-white dark:bg-gray-800">
        <!-- Header -->
        <div class="header border-b border-gray-200 dark:border-gray-700">
            <button @click="router.post('/logout', { preserveScroll: true })" class="back-button text-primary-60 dark:text-blue-400">‹</button>
            <h1 class="text-gray-800 dark:text-gray-200">Profile</h1>
            <div class="header-actions">
                <button class="header-icon">🎧</button>
                <button class="header-icon">🔍</button>
            </div>
        </div>

        <!-- Profile Info -->
        <div class="profile-info flex items-center flex-row">
            <div class="flex flex-row items-center gap-2">
                <img
                    :src="profileData.avatar"
                    alt="Profile"
                    class="avatar"
                />
                <h2 class="font-semibold text-gray-800 dark:text-gray-200">{{ profileData.name }}</h2>
            </div>
            <div class="profile-details">
                <p class="login-info text-gray-600 dark:text-gray-400">
                    Last login {{ profileData.lastLogin }}
                    <br />
                    IP : {{ profileData.ip }}
                </p>
            </div>
        </div>

        <!-- Main Settings -->
        <div class="settings-section bg-white dark:bg-gray-800 rounded-xl">
            <div class="setting-item hover:bg-gray-50 dark:hover:bg-gray-700" @click="router.get(route('user.level'))">
                <span class="text-gray-800 dark:text-gray-200">User Level</span>
                <div class="setting-value with-arrow">
                    <span class="text-gray-600 dark:text-gray-400">Stage {{ profileData.stageOneStatus.phone && profileData.stageOneStatus.biometric && profileData.stageOneStatus.address ? '1' : 'Incomplete' }}</span>
                    <span class="arrow text-gray-400 dark:text-gray-500">›</span>
                </div>
            </div>
            <hr class="w-5/6 mx-auto border-gray-200 dark:border-gray-700">
            <div class="setting-item hover:bg-gray-50 dark:hover:bg-gray-700">
                <span class="text-gray-800 dark:text-gray-200">Transaction fees</span>
                <span class="setting-value text-gray-600 dark:text-gray-400">base</span>
            </div>
            <hr class="w-5/6 mx-auto border-gray-200 dark:border-gray-700">
            <div class="setting-item hover:bg-gray-50 dark:hover:bg-gray-700">
                <div class="setting-label">
                    <span class="text-gray-800 dark:text-gray-200">Bank information</span>
                    <p class="setting-sublabel text-gray-600 dark:text-gray-400">Bank information for depositing and withdrawing currency</p>
                </div>
                <span class="arrow text-gray-400 dark:text-gray-500">›</span>
            </div>
            <hr class="w-5/6 mx-auto border-gray-200 dark:border-gray-700">
            <div class="setting-item hover:bg-gray-50 dark:hover:bg-gray-700">
                <span class="text-gray-800 dark:text-gray-200">Setting</span>
                <span class="arrow text-gray-400 dark:text-gray-500">›</span>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="contact-section bg-white dark:bg-gray-800 rounded-xl">
            <div class="setting-item">
                <span class="text-gray-800 dark:text-gray-200">Phone Number</span>
                <div class="setting-value">
                    <span class="text-gray-600 dark:text-gray-400">{{ profileData.phone }}</span>
                    <button class="edit-button text-gray-400 dark:text-gray-500">✎</button>
                </div>
            </div>

            <div class="setting-item">
                <span class="text-gray-800 dark:text-gray-200">Address</span>
                <div class="setting-value">
                    <span class="text-gray-600 dark:text-gray-400">{{ profileData.address }}</span>
                    <button class="edit-button text-gray-400 dark:text-gray-500">✎</button>
                </div>
            </div>

            <div class="setting-item">
                <span class="text-gray-800 dark:text-gray-200">Biometric verification</span>
                <button 
                    class="verify-button"
                    @click="showBiometricVerification = true"
                    :class="{ 'verified': profileData.stageOneStatus.biometric }"
                >
                    {{ profileData.stageOneStatus.biometric ? '✓' : 'Start verification' }}
                </button>
            </div>

            <!-- Verification Status -->
            <div class="verification-section bg-green-50 dark:bg-green-900">
                <div class="verification-item">
                    <div class="check-icon text-green-600 dark:text-green-400">✓</div>
                    <span class="text-green-800 dark:text-green-200">You verified your account</span>
                </div>
            </div>
        </div>

        <!-- Security -->
        <div class="security-section bg-white dark:bg-gray-800 rounded-xl p-3">
            <h3 class="text-gray-800 dark:text-gray-200">Security</h3>
            <div class="setting-item">
                <span class="text-gray-800 dark:text-gray-200">Email</span>
                <span class="setting-value text-gray-600 dark:text-gray-400">{{ profileData.email }}</span>
            </div>
            <hr class="w-5/6 mx-auto border-gray-200 dark:border-gray-700">
            <div class="setting-item">
                <span class="text-gray-800 dark:text-gray-200">Password</span>
                <span class="arrow text-gray-400 dark:text-gray-500">›</span>
            </div>
        </div>

        <!-- Transaction Limits -->
        <div class="limits-section bg-white dark:bg-gray-800 rounded-xl p-3">
            <div class="limits-header">
                <h3 class="text-gray-800 dark:text-gray-200">Daily limit report for level 1 transaction</h3>
                <p class="limits-sublabel text-gray-600 dark:text-gray-400">The transaction limit is calculated based on the user level</p>
            </div>
            <div class="limits-info">
                <div class="restriction-item">
                    <span class="dot bg-blue-900 dark:bg-blue-400"></span>
                    <span class="text-gray-800 dark:text-gray-200">Restrictions on transactions</span>
                </div>
                <div class="active-transactions text-gray-600 dark:text-gray-400">1 Active transactions</div>
            </div>
            <button class="upgrade-button border border-primary-60 text-primary-60 hover:bg-primary-60 hover:text-white dark:border-blue-400 dark:text-blue-400 dark:hover:bg-blue-600 dark:hover:text-white">
                User level upgrade
            </button>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import UserLevel from './Components/UserLevel.vue'
import BiometricVerification from './Components/BiometricVerification.vue'

const profileData = reactive({
    name: 'Saeed',
    avatar: 'https://via.placeholder.com/64',
    lastLogin: '09-09-20',
    ip: '87.28.23.112',
    phone: '01765432676',
    address: 'Estonia',
    email: 'sar***@gmail.com',
    stageOneStatus: {
        phone: true,
        biometric: true,
        address: true,
        maxTransactions: 3
    },
    stageTwoStatus: {
        phone: false,
        biometric: false,
        address: false,
        maxTransactions: 3
    }
})

const showBiometricVerification = ref(false)
</script>

<style scoped>
.profile-container {
    padding: 16px;
    font-family: -apple-system, system-ui, sans-serif;
    max-width: 500px;
    margin: 0 auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.back-button {
    font-size: 24px;
    border: none;
    background: none;
    padding: 0;
}

.header h1 {
    font-size: 20px;
    font-weight: 500;
}

.header-actions {
    display: flex;
    gap: 12px;
}

.header-icon {
    border: none;
    background: none;
    font-size: 20px;
}

.profile-info {
    display: flex;
    gap: 16px;
    margin-bottom: 24px;
}

.avatar {
    width: 56px;
    height: 56px;
    border-radius: 50%;
}

.profile-details h2 {
    font-size: 18px;
    font-weight: 500;
    margin-bottom: 4px;
}

.settings-section,
.contact-section,
.security-section {
    margin-bottom: 24px;
}

.setting-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-radius: 8px;
    margin: 6px 0;
}

.setting-value {
    display: flex;
    align-items: center;
    gap: 8px;
}

.setting-label {
    display: flex;
    flex-direction: column;
}

.setting-sublabel {
    margin-top: 4px;
}

.edit-button {
    border: none;
    background: none;
    padding: 0;
    font-size: 16px;
}

.verification-section {
    padding: 16px;
    border-radius: 8px;
    margin: 16px;
}

.verification-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.verification-item:last-child {
    margin-bottom: 0;
}

.check-icon.success {
    margin-left: auto;
}

.security-section h3,
.limits-section h3 {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 16px;
}

.limits-sublabel {
    margin-top: 4px;
    margin-bottom: 16px;
}

.restriction-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.active-transactions {
    margin-bottom: 16px;
}

.upgrade-button {
    width: 100%;
    padding: 14px;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}
</style>

