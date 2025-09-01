<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import NameModal from '@/Components/Modals/NameModal.vue';
import PhoneModal from '@/Components/Modals/PhoneModal.vue';
import DateOfBirthModal from '@/Components/Modals/DateOfBirthModal.vue';
import GenderModal from '@/Components/Modals/GenderModal.vue';
import NationalityModal from '@/Components/Modals/NationalityModal.vue';
import ResidencyModal from '@/Components/Modals/ResidencyModal.vue';
import OtpVerificationModal from '@/Components/Modals/OtpVerificationModal.vue';
import ProfileImageModal from '@/Components/Modals/ProfileImageModal.vue';
import { useI18n } from 'vue-i18n';
import { useToast } from '@/composables/useToast';
import axios from 'axios';
const { t } = useI18n();
const { showSuccess, showError } = useToast();

const props = defineProps({
    userData: {
        type: Object,
        required: true
    },
    nationalities: {
        type: Array,
        default: () => []
    },
    countries: {
        type: Array,
        default: () => []
    }
});

const showNameModal = ref(false);
const showPhoneModal = ref(false);
const showDateOfBirthModal = ref(false);
const showGenderModal = ref(false);
const showNationalityModal = ref(false);
const showResidencyModal = ref(false);
const showOtpModal = ref(false);
const showProfileImageModal = ref(false);

const userData = ref({
    email: props.userData.email || '',
    firstName: props.userData.firstName || '',
    middleName: props.userData.middleName || '',
    lastName: props.userData.lastName || '',
    phoneNumber: props.userData.phoneNumber || '',
    countryCode: props.userData.countryCode || 'EE',
    dateOfBirth: props.userData.dateOfBirth || {
        day: '',
        month: '',
        year: ''
    },
    gender: props.userData.gender || '',
    nationality: props.userData.nationality || null,
    residencyCountry: props.userData.residencyCountry || null,
    profileImage: props.userData.profileImage || '',
    biometricVerification: props.userData.biometricVerification || false
});

// Loading and error states
const isLoading = ref(false);
const phoneError = ref('');
const otpError = ref('');
const pendingPhoneData = ref(null);

const saveName = (data) => {
    isLoading.value = true;

    router.post(route('profile.update-personal-info'), {
        firstName: data.firstName,
        middleName: data.middleName,
        lastName: data.lastName
    }, {
        preserveScroll: true,
        onSuccess: () => {
            userData.value.firstName = data.firstName;
            userData.value.middleName = data.middleName;
            userData.value.lastName = data.lastName;
            showSuccess(t('toast.nameUpdateSuccess'));
            isLoading.value = false;
            showNameModal.value = false;
        },
        onError: (errors) => {
            console.error('Error updating name:', errors);
            showError(t('toast.genericError'));
            isLoading.value = false;
        }
    });
};

const sendPhoneVerificationCode = (data) => {
    isLoading.value = true;
    phoneError.value = '';

    // Store the pending phone data for later use
    pendingPhoneData.value = data;

    // Send request to backend to send verification code
    axios.post(route('verification.phone.send-code'), {
        phoneNumber: data.phoneNumber,
        countryCode: data.countryCode
    }).then(() => {
        isLoading.value = false;
        showPhoneModal.value = false;
        showOtpModal.value = true;
        showSuccess(t('toast.phoneVerificationSent'));
    }).catch((error) => {
        console.error('Error sending verification code:', error);
        isLoading.value = false;
        phoneError.value = error.response.data.errors.phoneNumber || t('profile.sendCodeFailed');
        showError(error.response.data.errors.phoneNumber || t('toast.genericError'));
    });
};

const verifyPhoneNumber = (otp) => {
    if (!pendingPhoneData.value) {
        otpError.value = t('profile.invalidPhoneData');
        showError(t('profile.invalidPhoneData'));
        return;
    }

    isLoading.value = true;
    otpError.value = '';

    // Use axios consistently instead of router to match the sendPhoneVerificationCode function
    axios.post(route('verification.phone.verify'), {
        phoneNumber: pendingPhoneData.value.phoneNumber,
        countryCode: pendingPhoneData.value.countryCode,
        otp: otp
    }).then((response) => {
        userData.value.phoneNumber = pendingPhoneData.value.phoneNumber;
        userData.value.countryCode = pendingPhoneData.value.countryCode;
        pendingPhoneData.value = null;
        isLoading.value = false;
        showOtpModal.value = false;
        showSuccess(t('toast.phoneVerificationSuccess'));
    }).catch((error) => {
        console.error('Error verifying phone number:', error);
        isLoading.value = false;
        // Better error handling for network errors
        if (error.response) {
            // Server responded with a status code outside of 2xx range
            if (typeof error.response.data === 'string') {
                // Handle plain string error response
                otpError.value = error.response.data;
                showError(otpError.value);
            } else if (error.response.data.message) {
                // Handle error format: { message: "Invalid verification code." }
                const errorMessage = error.response.data.message;
                if (errorMessage.includes('Invalid verification code')) {
                    otpError.value = t('profile.invalidVerificationCode');
                } else {
                    otpError.value = errorMessage;
                }
                showError(otpError.value);
            } else if (error.response.data.errors && error.response.data.errors.otp) {
                // Handle error format: { errors: { otp: "Error message" } }
                const errorMessage = error.response.data.errors.otp;
                if (errorMessage.includes('Invalid verification code')) {
                    otpError.value = t('profile.invalidVerificationCode');
                } else {
                    otpError.value = errorMessage;
                }
                showError(otpError.value);
            } else {
                // Fallback to translation
                otpError.value = t('profile.verificationFailed');
                showError(t('profile.verificationFailed'));
            }
        } else if (error.request) {
            // The request was made but no response was received
            otpError.value = t('profile.networkError');
            showError(t('profile.networkError'));
        } else {
            // Something happened in setting up the request
            otpError.value = t('profile.verificationFailed');
            showError(t('profile.verificationFailed'));
        }
    });
};

const resendVerificationCode = () => {
    if (!pendingPhoneData.value) {
        otpError.value = t('profile.invalidPhoneData');
        showError(t('profile.invalidPhoneData'));
        return;
    }

    isLoading.value = true;
    otpError.value = '';

    // Use axios consistently instead of router
    axios.post(route('verification.phone.send-code'), {
        phoneNumber: pendingPhoneData.value.phoneNumber,
        countryCode: pendingPhoneData.value.countryCode
    }).then(() => {
        isLoading.value = false;
        showSuccess(t('toast.phoneVerificationSent'));
    }).catch((error) => {
        console.error('Error resending verification code:', error);
        isLoading.value = false;
        // Better error handling for network errors
        if (error.response) {
            // Server responded with a status code outside of 2xx range
            if (typeof error.response.data === 'string') {
                // Handle plain string error response
                otpError.value = error.response.data;
                showError(otpError.value);
            } else if (error.response.data.message) {
                // Handle error format: { message: "Error message" }
                otpError.value = error.response.data.message;
                showError(otpError.value);
            } else if (error.response.data.errors && error.response.data.errors.phoneNumber) {
                // Handle error format: { errors: { phoneNumber: "Error message" } }
                otpError.value = error.response.data.errors.phoneNumber;
                showError(otpError.value);
            } else {
                // Fallback to translation
                otpError.value = t('profile.sendCodeFailed');
                showError(t('profile.sendCodeFailed'));
            }
        } else if (error.request) {
            // The request was made but no response was received
            otpError.value = t('profile.networkError');
            showError(t('profile.networkError'));
        } else {
            // Something happened in setting up the request
            otpError.value = t('profile.sendCodeFailed');
            showError(t('profile.sendCodeFailed'));
        }
    });
};

const saveDateOfBirth = (data) => {
    isLoading.value = true;

    router.post(route('profile.update-personal-info'), {
        dateOfBirth: data
    }, {
        preserveScroll: true,
        onSuccess: () => {
            userData.value.dateOfBirth = data;
            isLoading.value = false;
            showDateOfBirthModal.value = false;
            showSuccess(t('toast.dobUpdateSuccess'));
        },
        onError: (errors) => {
            console.error('Error updating date of birth:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const saveGender = (data) => {
    isLoading.value = true;

    router.post(route('profile.update-personal-info'), {
        gender: data.gender
    }, {
        preserveScroll: true,
        onSuccess: () => {
            userData.value.gender = data.gender;
            isLoading.value = false;
            showGenderModal.value = false;
            showSuccess(t('toast.genderUpdateSuccess'));
        },
        onError: (errors) => {
            console.error('Error updating gender:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const saveNationality = (data) => {
    isLoading.value = true;

    router.post(route('profile.update-personal-info'), {
        nationality_id: data.nationality_id
    }, {
        preserveScroll: true,
        onSuccess: (page) => {
            // Find the nationality object and update userData immediately
            const nationality = props.nationalities.find(n => n.id === data.nationality_id);
            
            // Update userData with new nationality
            userData.value = {
                ...userData.value,
                nationality: nationality
            };
            
            // Use nextTick to ensure DOM updates
            nextTick(() => {
                isLoading.value = false;
                showNationalityModal.value = false;
                showSuccess(t('toast.nationalityUpdateSuccess'));
            });
        },
        onError: (errors) => {
            console.error('Error updating nationality:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const saveResidency = (data) => {
    isLoading.value = true;

    router.post(route('profile.update-personal-info'), {
        residency_country_id: data.residency_country_id
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Find the country object and update userData
            const country = props.countries.find(c => c.id === data.residency_country_id);
            
            // Update userData with new residency country
            userData.value = {
                ...userData.value,
                residencyCountry: country
            };
            
            isLoading.value = false;
            showResidencyModal.value = false;
            showSuccess(t('toast.residencyUpdateSuccess'));
        },
        onError: (errors) => {
            console.error('Error updating residency:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const updateProfileImage = (file) => {
    if (!file) return;

    // Check file type
    if (!file.type.includes('image/')) {
        showError(t('profile.profileImageModal.invalidImageType'));
        return;
    }

    // Check file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        showError(t('profile.profileImageModal.imageTooLarge'));
        return;
    }

    const formData = new FormData();
    formData.append('profile_image', file);

    isLoading.value = true;

    router.post(route('profile.update-profile-image'), formData, {
        preserveScroll: true,
        onSuccess: (page) => {
            // Update the profile image URL from the flash data
            const flashProfileImage = page.props.flash?.profileImage;
            if (flashProfileImage) {
                userData.value.profileImage = flashProfileImage;
            }
            isLoading.value = false;
            showProfileImageModal.value = false;
            showSuccess(t('toast.profileImageUpdateSuccess'));
        },
        onError: (errors) => {
            console.error('Error updating profile image:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const getFullName = () => {
    if (!userData.value.firstName && !userData.value.middleName && !userData.value.lastName) {
        return t('profile.notSet');
    }
    return [userData.value.firstName, userData.value.middleName, userData.value.lastName]
        .filter(Boolean)
        .join(' ');
};

const getFormattedDateOfBirth = () => {
    const { day, month, year } = userData.value.dateOfBirth;
    if (!day && !month && !year) return t('profile.notSet');
    return `${day}/${month}/${year}`;
};

const getFormattedGender = () => {
    if (!userData.value.gender) return t('profile.notSet');
    return t(`profile.genderModal.${userData.value.gender.toLowerCase()}`);
};

const getFormattedNationality = () => {
    if (!userData.value.nationality) return t('profile.notSet');
    return userData.value.nationality.name;
};

const getFormattedResidencyCountry = () => {
    if (!userData.value.residencyCountry) return t('profile.notSet');
    return userData.value.residencyCountry.name;
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <ProfileLayout :title="t('profile.personalinformation')">
            <!-- Email -->
            <div class="bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center">
                <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                    <Icon name="Message-3" size="2xl" />
                </div>
                <div>
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.email') }}</div>
                    <div class="text-ex-black1 dark:text-dark-ex-black1">{{ userData.email }}</div>
                </div>
            </div>

            <!-- Full Name -->
            <button @click="showNameModal = true" :disabled="userData.biometricVerification"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Profile-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.fullName') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFullName() }}</div>
                    </div>
                </div>
                <div v-if="!userData.biometricVerification" class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.firstName ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Phone Number -->
            <button @click="showPhoneModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Calling-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.phoneNumber') }}</div>
                        <div v-if="userData.phoneNumber" class="text-ex-black1 dark:text-dark-ex-black1">
                            +{{ userData.countryCode }} {{ userData.phoneNumber }}
                        </div>
                        <div v-else class="text-ex-black1 dark:text-dark-ex-black1">
                            {{ t('profile.notSet') }}
                        </div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.phoneNumber ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Date of Birth -->
            <div v-if="userData.dateOfBirth.day && userData.dateOfBirth.month && userData.dateOfBirth.year"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Calendar-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.dateOfBirth') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedDateOfBirth() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Check-3" size="2xl" />
                </div>
            </div>

            <button v-else @click="showDateOfBirthModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Calendar-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.dateOfBirth') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedDateOfBirth() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Plus-3" size="2xl" />
                </div>
            </button>

            <!-- Gender -->
            <button @click="showGenderModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="users-01" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.gender') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedGender() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.gender ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Nationality -->
            <div v-if="userData.nationality"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="flag-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.nationality') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedNationality() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Check-3" size="2xl" />
                </div>
            </div>

            <button v-else @click="showNationalityModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="flag-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.nationality') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedNationality() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Plus-3" size="2xl" />
                </div>
            </button>

            <!-- Residency Country -->
            <button @click="showResidencyModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Location" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.residencyCountry') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedResidencyCountry() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.residencyCountry ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Profile Image -->
            <button @click="showProfileImageModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <img :src="userData.profileImage || 'https://ui-avatars.com/api/?name=' + userData.name + '&background=22D15E'" alt="Profile"
                            class="w-8 h-8 rounded-full object-cover" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.profileImage') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">
                            {{ userData.profileImage ? t('profile.profileImageModal.changeImage') : t('profile.profileImageModal.addImage') }}
                        </div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.profileImage ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>
        </ProfileLayout>

        <!-- Modals -->
        <NameModal
            v-model:show="showNameModal"
            :initial-data="{
                firstName: userData.firstName,
                middleName: userData.middleName,
                lastName: userData.lastName
            }"
            @save="saveName"
        />

        <PhoneModal
            v-model:show="showPhoneModal"
            :initial-data="{
                countryCode: userData.countryCode,
                phoneNumber: userData.phoneNumber
            }"
            :is-loading="isLoading"
            :error="phoneError"
            :countries="countries.map(c => ({
                id: c.id,
                name: c.name,
                country_code: c.country_code || (c.name === 'Estonia' ? '+372' : c.name === 'Lithuania' ? '+370' : '+371'),
                flag: c.flag_path ? `/storage/${c.flag_path}` : '/images/flags/et-flag.svg'
            }))"
            @sendCode="sendPhoneVerificationCode"
        />

        <OtpVerificationModal
            v-model:show="showOtpModal"
            :phone-number="pendingPhoneData?.phoneNumber"
            :country-code="pendingPhoneData?.countryCode"
            :is-loading="isLoading"
            :error="otpError"
            @verify="verifyPhoneNumber"
            @resend="resendVerificationCode"
        />

        <DateOfBirthModal
            v-model:show="showDateOfBirthModal"
            :initial-data="userData.dateOfBirth"
            @save="saveDateOfBirth"
        />

        <GenderModal
            v-model:show="showGenderModal"
            :initial-data="{ gender: userData.gender }"
            @save="saveGender"
        />

        <NationalityModal
            v-model:show="showNationalityModal"
            :initial-data="{ nationality_id: userData.nationality?.id }"
            :nationalities="nationalities"
            @save="saveNationality"
        />

        <ResidencyModal
            v-model:show="showResidencyModal"
            :initial-data="{ residency_country_id: userData.residencyCountry?.id }"
            :countries="countries"
            @save="saveResidency"
        />

        <ProfileImageModal
            v-model:show="showProfileImageModal"
            :initial-image="userData.profileImage"
            :is-loading="isLoading"
            @upload="updateProfileImage"
        />
    </AppLayout>
</template>

<style scoped>
.translate-y-full {
    transform: translateY(100%);
}
</style>
