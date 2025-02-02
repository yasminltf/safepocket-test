<script setup>
defineProps({
    currentStage: {
        type: Number,
        default: 1
    },
    stageOneStatus: {
        type: Object,
        default: () => ({
            phone: false,
            biometric: false,
            address: false,
            maxTransactions: 3
        })
    },
    stageTwoStatus: {
        type: Object,
        default: () => ({
            phone: false,
            biometric: false,
            address: false,
            maxTransactions: 3
        })
    }
});
</script>

<template>
    <div class="user-level-container bg-white dark:bg-dark-ex-white rounded-xl p-4">
        <!-- Stage 1 -->
        <div class="stage-section">
            <div class="stage-header flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-ex-black1 dark:text-ex-white">Stage 1</h3>
                <span class="status-badge" :class="{ 'confirmed': stageOneStatus.phone && stageOneStatus.biometric && stageOneStatus.address }">
                    {{ stageOneStatus.phone && stageOneStatus.biometric && stageOneStatus.address ? 'confirmed' : 'incomplete' }}
                </span>
            </div>

            <div class="required-info mb-6">
                <h4 class="text-ex-gray4 dark:text-ex-gray0 mb-3">Required information</h4>
                <div class="verification-list space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="check-icon text-ex-gray4 dark:text-ex-gray0" :class="{ 'verified': stageOneStatus.phone }">
                            {{ stageOneStatus.phone ? '✓' : '○' }}
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">Phone Number</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="check-icon text-ex-gray4 dark:text-ex-gray0" :class="{ 'verified': stageOneStatus.biometric }">
                            {{ stageOneStatus.biometric ? '✓' : '○' }}
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">Biometric verification</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="check-icon text-ex-gray4 dark:text-ex-gray0" :class="{ 'verified': stageOneStatus.address }">
                            {{ stageOneStatus.address ? '✓' : '○' }}
                        </div>
                        <span class="text-ex-black1 dark:text-ex-white">Address</span>
                    </div>
                </div>
            </div>

            <div class="facilities">
                <h4 class="text-ex-gray4 dark:text-ex-gray0 mb-3">Facilities</h4>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span class="check-icon text-ex-success dark:text-dark-ex-success">✓</span>
                        <span class="text-ex-black1 dark:text-ex-white">Number of open transactions</span>
                    </div>
                    <span class="text-ex-gray4 dark:text-ex-gray0">{{ stageOneStatus.maxTransactions }}</span>
                </div>
            </div>
        </div>

        <div class="divider my-6 border-t border-ex-gray2 dark:border-ex-black2"></div>

        <!-- Stage 2 -->
        <div class="stage-section">
            <div class="stage-header flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-ex-black1 dark:text-ex-white">Stage 2</h3>
                <span class="status-badge uncomplet">uncomplet</span>
            </div>

            <div class="required-info mb-6">
                <h4 class="text-ex-gray4 dark:text-ex-gray0 mb-3">Required information</h4>
                <div class="verification-list space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="check-icon text-ex-gray4 dark:text-ex-gray0">○</div>
                        <span class="text-ex-black1 dark:text-ex-white">Phone Number</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="check-icon text-ex-gray4 dark:text-ex-gray0">○</div>
                        <span class="text-ex-black1 dark:text-ex-white">Biometric verification</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="check-icon text-ex-gray4 dark:text-ex-gray0">○</div>
                        <span class="text-ex-black1 dark:text-ex-white">Address</span>
                    </div>
                </div>
            </div>

            <div class="facilities">
                <h4 class="text-ex-gray4 dark:text-ex-gray0 mb-3">Facilities</h4>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span class="check-icon text-ex-success dark:text-dark-ex-success">✓</span>
                        <span class="text-ex-black1 dark:text-ex-white">Number of open transactions</span>
                    </div>
                    <span class="text-ex-gray4 dark:text-ex-gray0">{{ stageTwoStatus.maxTransactions }}</span>
                </div>
            </div>

            <button class="w-full mt-6 py-3 bg-ex-success dark:bg-dark-ex-success text-white rounded-lg hover:opacity-90 transition-colors">
                Improve Your account to stage 2
            </button>
        </div>
    </div>
</template>

<style scoped>
.user-level-container {
    font-family: -apple-system, system-ui, sans-serif;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 14px;
}

.status-badge.confirmed {
    background-color: #E8F5E9;
    color: #2E7D32;
}

.status-badge.uncomplet {
    background-color: #FFEBEE;
    color: #C62828;
}

.check-icon {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
}

.check-icon.verified {
    color: #2E7D32;
}
</style> 