<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout :title="$t('discountCodes.title')" backRoute="profile.settings">
                <div class="space-y-4">
                    <!-- Enter Discount Code -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <h3 class="dark:text-dark-ex-black3 text-ex-black3 text-lg font-semibold mb-4">{{ $t('discountCodes.enterCode') }}</h3>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <input
                                    v-model="discountCode"
                                    type="text"
                                    :placeholder="$t('discountCodes.codePlaceholder')"
                                    class="flex-1 px-4 py-3 dark:bg-dark-ex-gray1 bg-ex-gray1 dark:text-dark-ex-black3 text-ex-black3 rounded-xl border-0 focus:ring-2 focus:ring-ex-success focus:outline-none"
                                    :class="{ 'ring-2 ring-ex-error': validationError }"
                                />
                                <button
                                    @click="validateCode"
                                    :disabled="!discountCode || validating"
                                    class="px-6 py-3 bg-ex-success text-white rounded-xl font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span v-if="validating">{{ $t('common.validating') }}</span>
                                    <span v-else>{{ $t('discountCodes.validate') }}</span>
                                </button>
                            </div>

                            <!-- Validation Message -->
                            <div v-if="validationMessage"
                                 :class="validationSuccess ? 'text-ex-success' : 'text-ex-error'"
                                 class="text-sm font-medium">
                                {{ validationMessage }}
                            </div>
                        </div>
                    </div>

                    <!-- My Discount Codes -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <h3 class="dark:text-dark-ex-black3 text-ex-black3 text-lg font-semibold mb-4">{{ $t('discountCodes.myCodes') }}</h3>
                        
                        <div v-if="myCodes.length === 0" class="text-center py-8">
                            <div class="text-ex-gray4 mb-3">
                                <Icon name="tag" size="3xl" />
                            </div>
                            <p class="dark:text-dark-ex-black3 text-ex-black3 opacity-75">{{ $t('discountCodes.noMyCodes') }}</p>
                        </div>
                        
                        <div v-else class="space-y-3">
                            <div v-for="code in myCodes" :key="code.id"
                                 class="flex items-center justify-between p-3 dark:bg-dark-ex-gray1 bg-ex-gray1 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <div class="text-ex-success">
                                        <Icon name="tag" size="lg" />
                                    </div>
                                    <div>
                                        <div class="dark:text-dark-ex-black3 text-ex-black3 font-medium">{{ code.code }}</div>
                                        <div class="dark:text-dark-ex-black3 text-ex-black3 text-sm opacity-75">{{ code.name }}</div>
                                        <div class="dark:text-dark-ex-black3 text-ex-black3 text-xs opacity-75">
                                            {{ code.discount_percentage }}% {{ $t('discountCodes.discount') }}
                                        </div>
                                        <!-- Show different info based on code type -->
                                        <div v-if="code.type === 'time_based'" class="dark:text-dark-ex-black3 text-ex-black3 text-xs opacity-75">
                                            {{ $t('discountCodes.validUntil') }}: {{ formatDate(code.valid_until) }}
                                        </div>
                                        <div v-else-if="code.type === 'count_based'" class="dark:text-dark-ex-black3 text-ex-black3 text-xs opacity-75">
                                            {{ $t('discountCodes.usageCount') }}: {{ code.current_usage_count || 0 }}/{{ code.max_usage_count }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <Badge :status="code.status" />
                                    <button
                                        @click="viewCodeUsage(code)"
                                        class="px-4 py-2 bg-ex-success text-white rounded-lg text-sm font-medium hover:bg-ex-success/90 transition-colors"
                                    >
                                        {{ $t('discountCodes.viewUsage') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Usage History -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                        <h3 class="dark:text-dark-ex-black3 text-ex-black3 text-lg font-semibold mb-4">{{ $t('discountCodes.usageHistory') }}</h3>

                        <div v-if="loading" class="flex justify-center items-center h-32">
                            <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-ex-success"></div>
                        </div>

                        <div v-else-if="usageHistory.length === 0" class="text-center py-8">
                            <div class="text-ex-gray4 mb-3">
                                <Icon name="receipt" size="3xl" />
                            </div>
                            <p class="dark:text-dark-ex-black3 text-ex-black3 opacity-75">{{ $t('discountCodes.noHistory') }}</p>
                        </div>

                        <div v-else class="space-y-3">
                            <div v-for="usage in usageHistory" :key="usage.id"
                                 class="flex items-center justify-between p-3 dark:bg-dark-ex-gray1 bg-ex-gray1 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <div class="text-ex-success">
                                        <Icon name="check-circle" size="lg" />
                                    </div>
                                    <div>
                                        <div class="dark:text-dark-ex-black3 text-ex-black3 font-medium">{{ usage.discount_code.code }}</div>
                                        <div class="dark:text-dark-ex-black3 text-ex-black3 text-sm opacity-75">
                                            {{ formatDate(usage.used_at) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="dark:text-dark-ex-black3 text-ex-black3 font-semibold">
                                        -{{ formatCurrency(usage.discount_amount) }}
                                    </div>
                                    <div class="dark:text-dark-ex-black3 text-ex-black3 text-xs opacity-75">
                                        {{ formatCurrency(usage.original_amount) }} → {{ formatCurrency(usage.final_amount) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Usage Modal -->
            <BasePopup
                v-model:show="showUsageModal"
                :title="`${$t('discountCodes.usageFor')} ${selectedCode?.code || ''}`"
            >
                <div v-if="codeUsageLoading" class="flex justify-center items-center h-32">
                    <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-ex-success"></div>
                </div>
                
                <div v-else-if="codeUsages.length === 0" class="text-center py-8">
                    <div class="text-ex-gray4 mb-3">
                        <Icon name="receipt" size="3xl" />
                    </div>
                    <p class="dark:text-dark-ex-black3 text-ex-black3 opacity-75">{{ $t('discountCodes.noUsageForCode') }}</p>
                </div>
                
                <div v-else class="space-y-3">
                    <div v-for="usage in codeUsages" :key="usage.id"
                         class="flex items-center justify-between p-3 dark:bg-dark-ex-gray1 bg-ex-gray1 rounded-xl">
                        <div class="flex items-center gap-3">
                            <div class="text-ex-success">
                                <Icon name="check-circle" size="lg" />
                            </div>
                            <div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3 font-medium">
                                    {{ formatDate(usage.used_at) }}
                                </div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3 text-sm opacity-75">
                                    {{ $t('discountCodes.transaction') }} #{{ usage.transaction_id || 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="dark:text-dark-ex-black3 text-ex-black3 font-semibold">
                                -{{ formatCurrency(usage.discount_amount) }}
                            </div>
                            <div class="dark:text-dark-ex-black3 text-ex-black3 text-xs opacity-75">
                                {{ formatCurrency(usage.original_amount) }} → {{ formatCurrency(usage.final_amount) }}
                            </div>
                        </div>
                    </div>
                </div>
            </BasePopup>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import Badge from '@/Components/Badge.vue';
import BasePopup from '@/Components/Popups/BasePopup.vue';
import axios from 'axios';

const props = defineProps({
    user: {
        type: Object,
        required: true
    }
});

const { t } = useI18n();

const discountCode = ref('');
const validationMessage = ref('');
const validationSuccess = ref(false);
const validationError = ref(false);
const validating = ref(false);
const loading = ref(false);
const usageHistory = ref([]);
const myCodes = ref([]);
const showUsageModal = ref(false);
const selectedCode = ref(null);
const codeUsages = ref([]);
const codeUsageLoading = ref(false);

const validateCode = async () => {
    if (!discountCode.value.trim()) return;

    validating.value = true;
    validationMessage.value = '';
    validationError.value = false;

    try {
        const response = await axios.post('/api/discount-codes/validate', {
            code: discountCode.value.trim()
        });



        if (response.data.valid) {
            validationSuccess.value = true;
            // Handle success message
            if (response.data.message === 'Discount code claimed successfully') {
                validationMessage.value = t('discountCodes.codeClaimed');
            } else {
                validationMessage.value = response.data.message;
            }
            discountCode.value = '';
            // Refresh the data
            await loadData();
        } else {
            validationSuccess.value = false;
            // Handle specific error codes
            if (response.data.error_code === 'already_used') {
                validationMessage.value = t('discountCodes.alreadyUsed');
            } else if (response.data.error_code === 'already_claimed') {
                validationMessage.value = t('discountCodes.alreadyClaimed');
            } else if (response.data.error_code === 'not_authorized') {
                validationMessage.value = t('discountCodes.notAuthorized');
            } else {
                validationMessage.value = response.data.message;
            }
            validationError.value = true;
        }
    } catch (error) {
        validationSuccess.value = false;
        // Try to get a more specific error message
        if (error.response && error.response.data && error.response.data.message) {
            validationMessage.value = error.response.data.message;
        } else if (error.response && error.response.status === 422) {
            validationMessage.value = 'Please enter a valid discount code';
        } else if (error.response && error.response.status === 500) {
            validationMessage.value = 'Server error occurred. Please try again.';
        } else {
            validationMessage.value = 'An error occurred while validating the code';
        }
        validationError.value = true;
    } finally {
        validating.value = false;
    }
};

const loadData = async () => {
    loading.value = true;
    try {
        const [historyResponse, myCodesResponse] = await Promise.all([
            axios.get('/api/discount-codes/history'),
            axios.get('/api/discount-codes/my-codes')
        ]);
        
        usageHistory.value = historyResponse.data.usages || [];
        myCodes.value = myCodesResponse.data.codes || [];
    } catch (error) {
        console.error('Error loading discount code data:', error);
    } finally {
        loading.value = false;
    }
};

const viewCodeUsage = async (code) => {
    selectedCode.value = code;
    showUsageModal.value = true;
    codeUsageLoading.value = true;
    
    try {
        const response = await axios.get(`/api/discount-codes/${code.id}/usages`);
        codeUsages.value = response.data.usages || [];
    } catch (error) {
        console.error('Error loading code usages:', error);
        codeUsages.value = [];
    } finally {
        codeUsageLoading.value = false;
    }
};

const closeUsageModal = () => {
    showUsageModal.value = false;
    selectedCode.value = null;
    codeUsages.value = [];
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString();
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

onMounted(() => {
    loadData();
});
</script>
