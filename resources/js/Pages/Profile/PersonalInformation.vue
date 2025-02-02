<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import NameModal from '@/Components/Modals/NameModal.vue';
import PhoneModal from '@/Components/Modals/PhoneModal.vue';
import DateOfBirthModal from '@/Components/Modals/DateOfBirthModal.vue';
import GenderModal from '@/Components/Modals/GenderModal.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const showNameModal = ref(false);
const showPhoneModal = ref(false);
const showDateOfBirthModal = ref(false);
const showGenderModal = ref(false);

const userData = ref({
    email: 'saeed@example.com',
    firstName: 'Saeed nourzaie',
    middleName: '',
    lastName: '',
    phoneNumber: '',
    countryCode: '',
    dateOfBirth: {
        day: '',
        month: '',
        year: ''
    },
    gender: ''
});

const saveName = (data) => {
    userData.value.firstName = data.firstName;
    userData.value.middleName = data.middleName;
    userData.value.lastName = data.lastName;
};

const savePhone = (data) => {
    userData.value.countryCode = data.countryCode;
    userData.value.phoneNumber = data.phoneNumber;
};

const saveDateOfBirth = (data) => {
    userData.value.dateOfBirth = data;
};

const saveGender = (data) => {
    userData.value.gender = data.gender;
};

const getFullName = () => {
    if (!userData.value.firstName && !userData.value.middleName && !userData.value.lastName) {
        return 'Not Set';
    }
    return [userData.value.firstName, userData.value.middleName, userData.value.lastName]
        .filter(Boolean)
        .join(' ');
};

const getFormattedDateOfBirth = () => {
    const { day, month, year } = userData.value.dateOfBirth;
    if (!day && !month && !year) return null;
    return `${day}/${month}/${year}`;
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <ProfileLayout :title="$t('profile.personalInformation')">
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
            <button @click="showNameModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Profile-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.fullName') }}</div>
                        <div v-if="userData.firstName" class="text-ex-black1 dark:text-dark-ex-black1">{{ getFullName() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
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
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.phoneNumber ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Date of Birth -->
            <button @click="showDateOfBirthModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="Calendar-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.dateOfBirth') }}</div>
                        <div v-if="userData.dateOfBirth" class="text-ex-black1 dark:text-dark-ex-black1">{{ getFormattedDateOfBirth() }}</div>
                    </div>
                </div>
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                    <Icon :name="userData.dateOfBirth.day && userData.dateOfBirth.month && userData.dateOfBirth.year ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Gender -->
            <button @click="showGenderModal = true"
                class="w-full bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4 mr-3">
                        <Icon name="user-circle-3" size="2xl" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray4 font-bold text-sm">{{ t('profile.gender') }}</div>
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">{{ t('profile.genderModal.male') }}</div>
                        <div v-if="userData.gender" class="dark:text-dark-ex-black1 text-ex-black1">{{ userData.gender }}</div>
                    </div>
                </div>
                <div class="dark:text-dark-ex-gray4 text-ex-gray4">
                    <Icon :name="userData.gender ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                </div>
            </button>

            <!-- Profile Image -->
            <button
                class="w-full dark:bg-dark-ex-white bg-ex-white rounded-xl p-4 py-5 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                        <img src="https://i.pravatar.cc/150?img=1" alt="Profile"
                            class="w-8 h-8 rounded-full object-cover p-1" />
                    </div>
                    <div class="flex flex-col items-start">
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">{{ t('profile.profileImage') }}</div>
                    </div>
                </div>
                <div class="dark:text-dark-ex-gray4 text-ex-gray4">
                    <Icon :name="userData.gender ? 'Edit' : 'Plus-3'" size="2xl" />
                </div>
            </button>
        </ProfileLayout>

        <!-- Modals -->
        <NameModal v-model:show="showNameModal" :initial-data="{
            firstName: userData.firstName,
            middleName: userData.middleName,
            lastName: userData.lastName
        }" @save="saveName" />

        <PhoneModal v-model:show="showPhoneModal" :initial-data="{
            countryCode: userData.countryCode,
            phoneNumber: userData.phoneNumber
        }" @save="savePhone" />

        <DateOfBirthModal v-model:show="showDateOfBirthModal" :initial-data="userData.dateOfBirth"
            @save="saveDateOfBirth" />

        <GenderModal v-model:show="showGenderModal" :initial-data="{ gender: userData.gender }" @save="saveGender" />
    </AppLayout>
</template>

<style scoped>
.translate-y-full {
    transform: translateY(100%);
}
</style>