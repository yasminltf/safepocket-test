<script setup>
import { ref, onMounted, nextTick, computed } from 'vue';
import { router, Link } from '@inertiajs/vue3';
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
import CompanyNameModal from '@/Components/Modals/CompanyNameModal.vue';
import RegistrationNumberModal from '@/Components/Modals/RegistrationNumberModal.vue';
import VatNumberModal from '@/Components/Modals/VatNumberModal.vue';
import LegalAddressModal from '@/Components/Modals/LegalAddressModal.vue';
import OperationalAddressModal from '@/Components/Modals/OperationalAddressModal.vue';
import CountryOfIncorporationModal from '@/Components/Modals/CountryOfIncorporationModal.vue';
import OfficialEmailModal from '@/Components/Modals/OfficialEmailModal.vue';
import ContactPhoneModal from '@/Components/Modals/ContactPhoneModal.vue';
import CompanyPhoneModal from '@/Components/Modals/CompanyPhoneModal.vue';
import WebsiteUrlModal from '@/Components/Modals/WebsiteUrlModal.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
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
    },
    isVerified: {
        type: Boolean,
        default: false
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
const showCompanyNameModal = ref(false);
const showRegistrationNumberModal = ref(false);
const showVatNumberModal = ref(false);
const showLegalAddressModal = ref(false);
const showOperationalAddressModal = ref(false);
const showCountryOfIncorporationModal = ref(false);
const showOfficialEmailModal = ref(false);
const showContactPhoneModal = ref(false);
const showCompanyPhoneModal = ref(false);
const showWebsiteUrlModal = ref(false);
const showBiometricVerificationPrompt = ref(false);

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
    biometricVerification: props.userData.biometricVerification || false,
    userType: props.userData.userType || 'personal',
    companyName: props.userData.companyName || '',
    registrationNumber: props.userData.registrationNumber || '',
    vatNumber: props.userData.vatNumber || '',
    legalAddress: props.userData.legalAddress || '',
    operationalAddress: props.userData.operationalAddress || '',
    countryOfIncorporation: props.userData.countryOfIncorporation || '',
    officialEmail: props.userData.officialEmail || '',
    contactPhone: props.userData.contactPhone || '',
    contactPhoneCountryCode: props.userData.contactPhoneCountryCode || 'EE',
    companyPhone: props.userData.companyPhone || '',
    companyPhoneCountryCode: props.userData.companyPhoneCountryCode || 'EE',
    websiteUrl: props.userData.websiteUrl || '',
    companyLogo: props.userData.companyLogo || ''
});

// Loading and error states
const isLoading = ref(false);
const phoneError = ref('');
const companyPhoneError = ref('');
const otpError = ref('');
const pendingPhoneData = ref(null);
const pendingCompanyPhoneData = ref(null);

// Track pending changes
const pendingChanges = ref({});
const hasUnsavedChanges = ref(false);

const saveName = (data) => {
    userData.value.firstName = data.firstName;
    userData.value.middleName = data.middleName;
    userData.value.lastName = data.lastName;
    userData.value.userType = 'personal';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        firstName: data.firstName,
        middleName: data.middleName,
        lastName: data.lastName
    };
    hasUnsavedChanges.value = true;
    showNameModal.value = false;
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
        userData.value.userType = 'personal';
        pendingPhoneData.value = null;
        isLoading.value = false;
        showOtpModal.value = false;
        // Phone verification saves immediately, no need to track in pendingChanges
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

const sendCompanyPhoneVerificationCode = (data) => {
    isLoading.value = true;
    companyPhoneError.value = '';

    // Store the pending company phone data for later use
    pendingCompanyPhoneData.value = data;

    // Send request to backend to send verification code for company phone
    axios.post(route('verification.company-phone.send-code'), {
        phoneNumber: data.phoneNumber,
        countryCode: data.countryCode
    }).then(() => {
        isLoading.value = false;
        showCompanyPhoneModal.value = false;
        showOtpModal.value = true;
        showSuccess(t('toast.phoneVerificationSent'));
    }).catch((error) => {
        console.error('Error sending verification code:', error);
        isLoading.value = false;
        companyPhoneError.value = error.response.data.errors.phoneNumber || t('profile.sendCodeFailed');
        showError(error.response.data.errors.phoneNumber || t('toast.genericError'));
    });
};

const verifyCompanyPhoneNumber = (otp) => {
    if (!pendingCompanyPhoneData.value) {
        otpError.value = t('profile.invalidPhoneData');
        showError(t('profile.invalidPhoneData'));
        return;
    }

    isLoading.value = true;
    otpError.value = '';

    // Use axios consistently instead of router to match the sendCompanyPhoneVerificationCode function
    axios.post(route('verification.company-phone.verify'), {
        phoneNumber: pendingCompanyPhoneData.value.phoneNumber,
        countryCode: pendingCompanyPhoneData.value.countryCode,
        otp: otp
    }).then((response) => {
        userData.value.companyPhone = pendingCompanyPhoneData.value.phoneNumber;
        userData.value.companyPhoneCountryCode = pendingCompanyPhoneData.value.countryCode;
        userData.value.userType = 'company';
        pendingCompanyPhoneData.value = null;
        isLoading.value = false;
        showOtpModal.value = false;
        showSuccess(t('toast.phoneVerificationSuccess'));
    }).catch((error) => {
        console.error('Error verifying company phone number:', error);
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

const resendCompanyPhoneVerificationCode = () => {
    if (!pendingCompanyPhoneData.value) {
        otpError.value = t('profile.invalidPhoneData');
        showError(t('profile.invalidPhoneData'));
        return;
    }

    isLoading.value = true;
    otpError.value = '';

    // Use axios consistently instead of router
    axios.post(route('verification.company-phone.send-code'), {
        phoneNumber: pendingCompanyPhoneData.value.phoneNumber,
        countryCode: pendingCompanyPhoneData.value.countryCode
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

// Wrapper functions for OTP modal event handlers
const handleOtpVerify = (otp) => {
    if (pendingPhoneData.value) {
        verifyPhoneNumber(otp);
    } else if (pendingCompanyPhoneData.value) {
        verifyCompanyPhoneNumber(otp);
    }
};

const handleOtpResend = () => {
    if (pendingPhoneData.value) {
        resendVerificationCode();
    } else if (pendingCompanyPhoneData.value) {
        resendCompanyPhoneVerificationCode();
    }
};

const saveDateOfBirth = (data) => {
    userData.value.dateOfBirth = data;
    userData.value.userType = 'personal';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        dateOfBirth: data
    };
    hasUnsavedChanges.value = true;
    showDateOfBirthModal.value = false;
};

const saveGender = (data) => {
    userData.value.gender = data.gender;
    userData.value.userType = 'personal';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        gender: data.gender
    };
    hasUnsavedChanges.value = true;
    showGenderModal.value = false;
};

const saveNationality = (data) => {
    // Find the nationality object and update userData immediately
    const nationality = props.nationalities.find(n => n.id === data.nationality_id);

    // Update userData with new nationality
    userData.value = {
        ...userData.value,
        nationality: nationality,
        userType: 'personal'
    };
    
    pendingChanges.value = {
        ...pendingChanges.value,
        nationality_id: data.nationality_id
    };
    hasUnsavedChanges.value = true;
    showNationalityModal.value = false;
};

const saveResidency = (data) => {
    // Find the country object and update userData
    const country = props.countries.find(c => c.id === data.residency_country_id);

    // Update userData with new residency country
    userData.value = {
        ...userData.value,
        residencyCountry: country,
        userType: 'personal'
    };
    
    pendingChanges.value = {
        ...pendingChanges.value,
        residency_country_id: data.residency_country_id
    };
    hasUnsavedChanges.value = true;
    showResidencyModal.value = false;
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

const saveCompanyName = (data) => {
    userData.value.companyName = data.companyName;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        company_name: data.companyName
    };
    hasUnsavedChanges.value = true;
    showCompanyNameModal.value = false;
};

const saveRegistrationNumber = (data) => {
    userData.value.registrationNumber = data.registrationNumber;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        registration_number: data.registrationNumber
    };
    hasUnsavedChanges.value = true;
    showRegistrationNumberModal.value = false;
};

const saveVatNumber = (data) => {
    userData.value.vatNumber = data.vatNumber;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        vat_number: data.vatNumber
    };
    hasUnsavedChanges.value = true;
    showVatNumberModal.value = false;
};

const saveLegalAddress = (data) => {
    userData.value.legalAddress = data.legalAddress;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        legal_address: data.legalAddress
    };
    hasUnsavedChanges.value = true;
    showLegalAddressModal.value = false;
};

const saveOperationalAddress = (data) => {
    userData.value.operationalAddress = data.operationalAddress;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        operational_address: data.operationalAddress
    };
    hasUnsavedChanges.value = true;
    showOperationalAddressModal.value = false;
};

const saveCountryOfIncorporation = (data) => {
    userData.value.countryOfIncorporation = data.countryOfIncorporation;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        country_of_incorporation: data.countryOfIncorporation
    };
    hasUnsavedChanges.value = true;
    showCountryOfIncorporationModal.value = false;
};

const saveOfficialEmail = (data) => {
    userData.value.officialEmail = data.officialEmail;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        official_email: data.officialEmail
    };
    hasUnsavedChanges.value = true;
    showOfficialEmailModal.value = false;
};

const saveContactPhone = (data) => {
    userData.value.contactPhone = data.contactPhone;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        contact_phone: data.contactPhone
    };
    hasUnsavedChanges.value = true;
    showContactPhoneModal.value = false;
};

const saveWebsiteUrl = (data) => {
    userData.value.websiteUrl = data.websiteUrl;
    userData.value.userType = 'company';
    
    pendingChanges.value = {
        ...pendingChanges.value,
        website_url: data.websiteUrl
    };
    hasUnsavedChanges.value = true;
    showWebsiteUrlModal.value = false;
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

const getFormattedCompanyName = () => {
    if (!userData.value.companyName) return t('profile.notSet');
    return userData.value.companyName;
};

const getFormattedRegistrationNumber = () => {
    if (!userData.value.registrationNumber) return t('profile.notSet');
    return userData.value.registrationNumber;
};

const getFormattedVatNumber = () => {
    if (!userData.value.vatNumber) return t('profile.notSet');
    return userData.value.vatNumber;
};

const getFormattedLegalAddress = () => {
    if (!userData.value.legalAddress) return t('profile.notSet');
    return userData.value.legalAddress;
};

const getFormattedOperationalAddress = () => {
    if (!userData.value.operationalAddress) return t('profile.notSet');
    return userData.value.operationalAddress;
};

const getFormattedCountryOfIncorporation = () => {
    if (!userData.value.countryOfIncorporation) return t('profile.notSet');
    return userData.value.countryOfIncorporation;
};

const getFormattedOfficialEmail = () => {
    if (!userData.value.officialEmail) return t('profile.notSet');
    return userData.value.officialEmail;
};

const getFormattedContactPhone = () => {
    if (!userData.value.companyPhone) return t('profile.notSet');
    return `+${userData.value.companyPhoneCountryCode} ${userData.value.companyPhone}`;
};

const getFormattedWebsiteUrl = () => {
    if (!userData.value.websiteUrl) return t('profile.notSet');
    return userData.value.websiteUrl;
};

// Computed properties to check if required fields are complete
const isPersonalInfoComplete = computed(() => {
    if (userData.value.userType === 'company') {
        return isCompanyInfoComplete.value;
    }
    return userData.value.firstName && 
           userData.value.lastName && 
           userData.value.dateOfBirth?.day && 
           userData.value.dateOfBirth?.month && 
           userData.value.dateOfBirth?.year && 
           userData.value.gender && 
           userData.value.nationality &&
           userData.value.phoneNumber;
});

const isCompanyInfoComplete = computed(() => {
    const companyPhoneVerified = userData.value.companyPhone && userData.value.companyPhoneCountryCode;
    
    return userData.value.companyName && 
           userData.value.registrationNumber && 
           userData.value.legalAddress && 
           userData.value.countryOfIncorporation && 
           userData.value.officialEmail && 
           companyPhoneVerified;
});

// Individual field completion checks for styling
const isFirstNameComplete = computed(() => !!userData.value.firstName);
const isLastNameComplete = computed(() => !!userData.value.lastName);
const isDateOfBirthComplete = computed(() => 
    userData.value.dateOfBirth?.day && 
    userData.value.dateOfBirth?.month && 
    userData.value.dateOfBirth?.year
);
const isGenderComplete = computed(() => !!userData.value.gender);
const isNationalityComplete = computed(() => !!userData.value.nationality);
const isPersonalPhoneComplete = computed(() => !!userData.value.phoneNumber);

const isCompanyNameComplete = computed(() => !!userData.value.companyName);
const isRegistrationNumberComplete = computed(() => !!userData.value.registrationNumber);
const isLegalAddressComplete = computed(() => !!userData.value.legalAddress);
const isCountryOfIncorporationComplete = computed(() => !!userData.value.countryOfIncorporation);
const isOfficialEmailComplete = computed(() => !!userData.value.officialEmail);
const isCompanyPhoneComplete = computed(() => !!userData.value.companyPhone);

const switchToBusinessAccount = () => {
    isLoading.value = true;

    router.post(route('profile.switch-user-type'), null, {
        preserveScroll: true,
        onSuccess: () => {
            userData.value.userType = 'company';
            isLoading.value = false;
            showSuccess(t('toast.switchedToBusinessAccount'));
        },
        onError: (errors) => {
            console.error('Error switching to business account:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const switchToPersonalAccount = () => {
    isLoading.value = true;

    router.post(route('profile.switch-user-type'), null, {
        preserveScroll: true,
        onSuccess: () => {
            userData.value.userType = 'personal';
            isLoading.value = false;
            showSuccess(t('toast.switchedToPersonalAccount'));
        },
        onError: (errors) => {
            console.error('Error switching to personal account:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};

const saveAllChanges = () => {
    if (!hasUnsavedChanges.value) return;
    
    isLoading.value = true;

    router.post(route('profile.update-personal-info'), pendingChanges.value, {
        preserveScroll: true,
        onSuccess: () => {
            pendingChanges.value = {};
            hasUnsavedChanges.value = false;
            isLoading.value = false;
            showSuccess(t('toast.profileUpdateSuccess'));
            
            // Check if all required information is complete and biometric verification is not complete
            const isInfoComplete = userData.value.userType === 'company' 
                ? isCompanyInfoComplete.value 
                : isPersonalInfoComplete.value;
            
            if (isInfoComplete && !userData.value.biometricVerification) {
                // Show biometric verification prompt after a brief delay
                setTimeout(() => {
                    showBiometricVerificationPrompt.value = true;
                }, 500);
            }
        },
        onError: (errors) => {
            console.error('Error updating profile:', errors);
            isLoading.value = false;
            showError(t('toast.genericError'));
        }
    });
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <ProfileLayout :title="t('profile.personalinformation')">

            <!-- Personal Information Tab -->
            <div class="relative flex flex-col h-full" v-if="userData.userType === 'personal'">
                <div class="flex-1 overflow-y-auto space-y-4" :class="{ 'pb-24': hasUnsavedChanges }">
                <!-- Switch to Business Account Button -->
                <button @click="switchToBusinessAccount" :disabled="isLoading || isVerified"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-ex-white dark:text-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-center"
                    :class="{ 'opacity-50 cursor-not-allowed': isVerified }"
                    >
                    <div class="flex items-center">
                        <div class="mr-3">
                            <Icon name="building-4" size="2xl" />
                        </div>
                        <div class="font-bold text-sm">
                            {{ isLoading ? t('profile.switching') : t('profile.switchToBusinessAccount') }}
                        </div>
                    </div>
                </button>

                <!-- Email -->
                <div class="bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="Message-3" size="2xl" />
                    </div>
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.email') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ userData.email }}</div>
                    </div>
                </div>

            <!-- Full Name -->
            <button @click="showNameModal = true" :disabled="isVerified"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                :class="{ 
                    'opacity-50 cursor-not-allowed': isVerified,
                    'border-2 border-red-500': !isFirstNameComplete || !isLastNameComplete
                }">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="Profile-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm flex items-center">
                            {{ t('profile.fullName') }}
                            <span v-if="!isFirstNameComplete || !isLastNameComplete" class="text-red-500 ml-1">*</span>
                        </div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFullName() }}</div>
                    </div>
                </div>
                <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.firstName ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
                <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Lock-3" size="2xl" />
                </div>
            </button>

            <!-- Phone Number -->
            <button @click="showPhoneModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                :class="{ 'border-2 border-red-500': !isPersonalPhoneComplete }">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="Calling-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm flex items-center">
                            {{ t('profile.phoneNumber') }}
                            <span v-if="!isPersonalPhoneComplete" class="text-red-500 ml-1">*</span>
                        </div>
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
            <button @click="!isVerified && (showDateOfBirthModal = true)" :disabled="isVerified"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                :class="{ 
                    'opacity-50 cursor-not-allowed': isVerified,
                    'border-2 border-red-500': !isDateOfBirthComplete
                }">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="Calendar-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm flex items-center">
                            {{ t('profile.dateOfBirth') }}
                            <span v-if="!isDateOfBirthComplete" class="text-red-500 ml-1">*</span>
                        </div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedDateOfBirth() }}</div>
                    </div>
                </div>
                <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.dateOfBirth?.day ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
                <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Lock-3" size="2xl" />
                </div>
            </button>

            <!-- Gender -->
            <button @click="!isVerified && (showGenderModal = true)" :disabled="isVerified"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                :class="{ 
                    'opacity-50 cursor-not-allowed': isVerified,
                    'border-2 border-red-500': !isGenderComplete
                }">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="users-01" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.gender') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedGender() }}</div>
                    </div>
                </div>
                <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.gender ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
                <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Lock-3" size="2xl" />
                </div>
            </button>

            <!-- Nationality -->
            <button @click="!isVerified && (showNationalityModal = true)" :disabled="isVerified"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                :class="{ 
                    'opacity-50 cursor-not-allowed': isVerified,
                    'border-2 border-red-500': !isNationalityComplete
                }">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="flag-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.nationality') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedNationality() }}</div>
                    </div>
                </div>
                <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.nationality ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
                <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Lock-3" size="2xl" />
                </div>
            </button>

            <!-- Residency Country -->
            <button @click="!isVerified && (showResidencyModal = true)" :disabled="isVerified"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                :class="{ 'opacity-50 cursor-not-allowed': isVerified }">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="Location" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.residencyCountry') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedResidencyCountry() }}</div>
                    </div>
                </div>
                <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.residencyCountry ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
                <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon name="Lock-3" size="2xl" />
                </div>
            </button>

            <!-- Profile Image -->
            <button @click="showProfileImageModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <img :src="userData.profileImage || 'https://ui-avatars.com/api/?name=' + userData.name + '&background=22D15E'" alt="Profile"
                            class="w-8 h-8 rounded-full object-cover" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.profileImage') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">
                            {{ userData.profileImage ? t('profile.profileImageModal.changeImage') : t('profile.profileImageModal.addImage') }}
                        </div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.profileImage ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

                </div>

                <!-- Save Button - Fixed at Bottom -->
                <div 
                    v-if="hasUnsavedChanges" 
                    class="fixed bottom-0 left-0 right-0 lg:left-[280px] p-4 bg-ex-gray1 dark:bg-dark-ex-gray1 border-t border-ex-gray2 dark:border-dark-ex-gray2 z-50">
                    <button 
                        @click="saveAllChanges" 
                        :disabled="isLoading"
                        class="w-full bg-ex-success dark:bg-dark-ex-success text-ex-white dark:text-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-center font-bold text-sm"
                        :class="{ 'opacity-50 cursor-not-allowed': isLoading }">
                        <div class="flex items-center">
                            <div class="mr-3">
                                <Icon name="Check-3" size="2xl" />
                            </div>
                            <div>
                                {{ isLoading ? t('profile.saving') : t('profile.saveChanges') }}
                            </div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Company Information Tab -->
            <div class="relative flex flex-col h-full" v-if="userData.userType === 'company'">
                <div class="flex-1 overflow-y-auto space-y-4" :class="{ 'pb-24': hasUnsavedChanges }">
                <!-- Switch to Personal Account Button -->
                <button @click="switchToPersonalAccount" :disabled="isLoading || isVerified"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-ex-white dark:text-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-center"
                    :class="{ 'opacity-50 cursor-not-allowed': isVerified }">
                    <div class="flex items-center">
                        <div class="mr-3">
                            <Icon name="Profile-3" size="2xl" />
                        </div>
                        <div class="font-bold text-sm">
                            {{ isLoading ? t('profile.switching') : t('profile.switchToPersonalAccount') }}
                        </div>
                    </div>
                </button>

                <!-- Email -->
                <div class="bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                        <Icon name="Message-3" size="2xl" />
                    </div>
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.email') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ userData.email }}</div>
                    </div>
                </div>

                <!-- Company Name -->
                <button @click="!isVerified && (showCompanyNameModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 
                        'opacity-50 cursor-not-allowed': isVerified,
                        'border-2 border-red-500': !isCompanyNameComplete
                    }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="building-4" size="2xl" />
                        </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm flex items-center">
                            {{ t('profile.companyName') }}
                            <span v-if="!isCompanyNameComplete" class="text-red-500 ml-1">*</span>
                        </div>
                        <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedCompanyName() }}</div>
                    </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.companyName ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Registration Number -->
                <button @click="!isVerified && (showRegistrationNumberModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 
                        'opacity-50 cursor-not-allowed': isVerified,
                        'border-2 border-red-500': !isRegistrationNumberComplete
                    }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="hashtag" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.registrationNumber') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedRegistrationNumber() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.registrationNumber ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- VAT Number -->
                <button @click="!isVerified && (showVatNumberModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 'opacity-50 cursor-not-allowed': isVerified }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="hashtag" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.vatNumber') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedVatNumber() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.vatNumber ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Legal Address -->
                <button @click="!isVerified && (showLegalAddressModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 
                        'opacity-50 cursor-not-allowed': isVerified,
                        'border-2 border-red-500': !isLegalAddressComplete
                    }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="Location" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.legalAddress') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedLegalAddress() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.legalAddress ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Operational Address -->
                <button @click="!isVerified && (showOperationalAddressModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 'opacity-50 cursor-not-allowed': isVerified }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="Location" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.operationalAddress') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedOperationalAddress() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.operationalAddress ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Country of Incorporation -->
                <button @click="!isVerified && (showCountryOfIncorporationModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 
                        'opacity-50 cursor-not-allowed': isVerified,
                        'border-2 border-red-500': !isCountryOfIncorporationComplete
                    }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="flag-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.countryOfIncorporation') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedCountryOfIncorporation() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.countryOfIncorporation ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Official Email -->
                <button @click="!isVerified && (showOfficialEmailModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 
                        'opacity-50 cursor-not-allowed': isVerified,
                        'border-2 border-red-500': !isOfficialEmailComplete
                    }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="Message-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.officialEmail') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedOfficialEmail() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.officialEmail ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Company Phone -->
                <button v-if="userData.companyPhone" @click="showCompanyPhoneModal = true"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 'border-2 border-red-500': !isCompanyPhoneComplete }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="Calling-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm flex items-center">
                                {{ t('profile.companyPhone') }}
                                <span v-if="!isCompanyPhoneComplete" class="text-red-500 ml-1">*</span>
                            </div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedContactPhone() }}</div>
                        </div>
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon name="Edit-Square-3" size="2xl" />
                    </div>
                </button>

                <button v-else @click="showCompanyPhoneModal = true"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between border-2 border-red-500">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="Calling-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm flex items-center">
                                {{ t('profile.companyPhone') }}
                                <span class="text-red-500 ml-1">*</span>
                            </div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedContactPhone() }}</div>
                        </div>
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon name="Plus-3" size="2xl" />
                    </div>
                </button>

                <!-- Website URL -->
                <button @click="!isVerified && (showWebsiteUrlModal = true)" :disabled="isVerified"
                    class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between"
                    :class="{ 'opacity-50 cursor-not-allowed': isVerified }">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <Icon name="link" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.websiteUrl') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedWebsiteUrl() }}</div>
                        </div>
                    </div>
                    <div v-if="!isVerified" class="text-ex-gray4 dark:text-dark-ex-black1">
                        <Icon :name="userData.websiteUrl ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                    <div v-else class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Lock-3" size="2xl" />
                    </div>
                </button>

                <!-- Profile Image -->
                <button @click="showProfileImageModal = true"
                        class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 mr-3">
                            <img :src="userData.profileImage || 'https://ui-avatars.com/api/?name=' + userData.name + '&background=22D15E'" alt="Profile"
                                 class="w-8 h-8 rounded-full object-cover" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="text-ex-gray4 dark:text-dark-ex-black1 font-bold text-sm">{{ t('profile.profileImageModal.companyTitle') }}</div>
                            <div class="text-ex-black1 dark:text-dark-ex-black1">
                                {{ userData.profileImage ? t('profile.profileImageModal.changeImage') : t('profile.profileImageModal.companyDescription') }}
                            </div>
                        </div>
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon :name="userData.profileImage ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                </button>

                </div>

                <!-- Save Button - Fixed at Bottom -->
                <div 
                    v-if="hasUnsavedChanges" 
                    class="fixed bottom-0 left-0 right-0 lg:left-[280px] p-4 bg-ex-gray1 dark:bg-dark-ex-gray1 border-t border-ex-gray2 dark:border-dark-ex-gray2 z-50">
                    <button 
                        @click="saveAllChanges" 
                        :disabled="isLoading"
                        class="w-full bg-ex-success dark:bg-dark-ex-success text-ex-white dark:text-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-center font-bold text-sm"
                        :class="{ 'opacity-50 cursor-not-allowed': isLoading }">
                        <div class="flex items-center">
                            <div class="mr-3">
                                <Icon name="Check-3" size="2xl" />
                            </div>
                            <div>
                                {{ isLoading ? t('profile.saving') : t('profile.saveChanges') }}
                            </div>
                        </div>
                    </button>
                </div>
            </div>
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
            :phone-number="pendingPhoneData?.phoneNumber || pendingCompanyPhoneData?.phoneNumber"
            :country-code="pendingPhoneData?.countryCode || pendingCompanyPhoneData?.countryCode"
            :is-loading="isLoading"
            :error="otpError"
            @verify="handleOtpVerify"
            @resend="handleOtpResend"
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

        <CompanyNameModal
            v-model:show="showCompanyNameModal"
            :initial-data="{ companyName: userData.companyName }"
            @save="saveCompanyName"
        />

        <RegistrationNumberModal
            v-model:show="showRegistrationNumberModal"
            :initial-data="{ registrationNumber: userData.registrationNumber }"
            @save="saveRegistrationNumber"
        />

        <VatNumberModal
            v-model:show="showVatNumberModal"
            :initial-data="{ vatNumber: userData.vatNumber }"
            @save="saveVatNumber"
        />

        <LegalAddressModal
            v-model:show="showLegalAddressModal"
            :initial-data="{ legalAddress: userData.legalAddress }"
            @save="saveLegalAddress"
        />

        <OperationalAddressModal
            v-model:show="showOperationalAddressModal"
            :initial-data="{ operationalAddress: userData.operationalAddress }"
            @save="saveOperationalAddress"
        />

        <CountryOfIncorporationModal
            v-model:show="showCountryOfIncorporationModal"
            :initial-data="{ countryOfIncorporation: userData.countryOfIncorporation }"
            :countries="countries"
            @save="saveCountryOfIncorporation"
        />

        <OfficialEmailModal
            v-model:show="showOfficialEmailModal"
            :initial-data="{ officialEmail: userData.officialEmail }"
            @save="saveOfficialEmail"
        />

        <ContactPhoneModal
            v-model:show="showContactPhoneModal"
            :initial-data="{ contactPhone: userData.contactPhone }"
            @save="saveContactPhone"
        />

        <CompanyPhoneModal
            v-model:show="showCompanyPhoneModal"
            :initial-data="{
                countryCode: userData.companyPhoneCountryCode,
                phoneNumber: userData.companyPhone
            }"
            :is-loading="isLoading"
            :error="companyPhoneError"
            :countries="countries.map(c => ({
                id: c.id,
                name: c.name,
                country_code: c.country_code || (c.name === 'Estonia' ? '+372' : c.name === 'Lithuania' ? '+370' : '+371'),
                flag: c.flag_path ? `/storage/${c.flag_path}` : '/images/flags/et-flag.svg'
            }))"
            @sendCode="sendCompanyPhoneVerificationCode"
        />

        <WebsiteUrlModal
            v-model:show="showWebsiteUrlModal"
            :initial-data="{ websiteUrl: userData.websiteUrl }"
            @save="saveWebsiteUrl"
        />

        <!-- Biometric Verification Prompt Modal -->
        <BaseModal
            v-model:show="showBiometricVerificationPrompt"
            :title="t('profile.biometricVerificationPrompt.title')"
            :scrollable="false"
        >
            <div class="space-y-6">
                <!-- Icon -->
                <div class="w-24 h-24 mx-auto">
                    <img src="/images/lock.png" alt="Lock Icon" class="w-full h-full">
                </div>

                <!-- Message -->
                <div class="text-center space-y-2">
                    <p class="text-ex-black1 dark:text-dark-ex-black1 text-base">
                        {{ t('profile.biometricVerificationPrompt.message') }}
                    </p>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">
                        {{ t('profile.biometricVerificationPrompt.description') }}
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <Link
                        href="/profile/verification"
                        class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-base font-bold rounded-2xl transition-colors duration-200 text-center"
                    >
                        {{ t('profile.biometricVerificationPrompt.startVerification') }}
                    </Link>
                    <button
                        @click="showBiometricVerificationPrompt = false"
                        class="block w-full py-4 px-6 bg-ex-gray1 dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 text-base font-bold rounded-2xl transition-colors duration-200"
                    >
                        {{ t('profile.biometricVerificationPrompt.later') }}
                    </button>
                </div>
            </div>
        </BaseModal>
    </AppLayout>
</template>

<style scoped>
.translate-y-full {
    transform: translateY(100%);
}
</style>
