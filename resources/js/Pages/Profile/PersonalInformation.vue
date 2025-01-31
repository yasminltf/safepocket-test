<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import NameModal from '@/Components/Modals/NameModal.vue';
import PhoneModal from '@/Components/Modals/PhoneModal.vue';
import DateOfBirthModal from '@/Components/Modals/DateOfBirthModal.vue';
import GenderModal from '@/Components/Modals/GenderModal.vue';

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
    <AppLayout>
        <div class="dark:bg-dark-ex-gray1 bg-ex-black1 h-screen">
            <div class="dark:bg-dark-ex-white bg-ex-black1 flex items-center mt-12 mb-4 px-6 pb-12 pt-4">
                <Link :href="route('profile.index')" class="text-white">
                    <Icon name="arrow-left-2" size="2xl" />
                </Link>
                <h1 class="text-white text-xl ml-4">Personal Information</h1>
            </div>

            <div class="space-y-4 px-3">
                <!-- Email -->
                <div class="dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 py-5 flex items-center">
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                        <Icon name="Message-3" size="2xl" />
                    </div>
                    <div>
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">Email</div>
                        <div class="dark:text-dark-ex-black3 text-ex-black3">{{ userData.email }}</div>
                    </div>
                </div>

                <!-- Full Name -->
                <button @click="showNameModal = true"
                    class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 py-5 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                            <Icon name="Profile-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">Full Name</div>
                            <div v-if="userData.firstName" class="dark:text-dark-ex-black3 text-ex-black3">{{ getFullName() }}</div>
                        </div>
                    </div>
                    <div class="dark:text-dark-ex-black3 text-ex-black3">
                        <Icon :name="userData.firstName ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                </button>

                <!-- Phone Number -->
                <button @click="showPhoneModal = true"
                    class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 py-5 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                            <Icon name="Calling-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">Phone Number</div>
                            <div v-if="userData.phoneNumber" class="dark:text-dark-ex-black3 text-ex-black3">
                                +{{ userData.countryCode }} {{ userData.phoneNumber }}
                            </div>
                        </div>
                    </div>
                    <div class="dark:text-dark-ex-black3 text-ex-black3">
                        <Icon :name="userData.phoneNumber ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                </button>

                <!-- Date of Birth -->
                <button @click="showDateOfBirthModal = true"
                    class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 py-5 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                            <Icon name="Calendar-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">Date of Birth</div>
                            <div v-if="userData.dateOfBirth" class="dark:text-dark-ex-black3 text-ex-black3">{{ getFormattedDateOfBirth() }}</div>
                        </div>
                    </div>
                    <div class="dark:text-dark-ex-black3 text-ex-black3">
                        <Icon :name="userData.dateOfBirth.day && userData.dateOfBirth.month && userData.dateOfBirth.year ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                </button>

                <!-- Gender -->
                <button @click="showGenderModal = true"
                    class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 py-5 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                            <Icon name="user-circle-3" size="2xl" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">Gender</div>
                            <div v-if="userData.gender" class="dark:text-dark-ex-black3 text-ex-black3">{{ userData.gender }}</div>
                        </div>
                    </div>
                    <div class="dark:text-dark-ex-black3 text-ex-black3">
                        <Icon :name="userData.gender ? 'Edit-Square-3' : 'Plus-3'" size="2xl" />
                    </div>
                </button>

                <!-- Profile Image -->
                <button
                    class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 py-5 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="dark:text-dark-ex-gray5 text-ex-gray5 mr-3">
                            <img src="https://i.pravatar.cc/150?img=1" alt="Profile"
                                class="w-8 h-8 rounded-full object-cover p-1" />
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="dark:text-dark-ex-gray5 text-ex-gray5 font-bold text-sm">Profile Image</div>
                        </div>
                    </div>
                    <div class="dark:text-dark-ex-black3 text-ex-black3">
                        <Icon :name="userData.gender ? 'Edit' : 'Plus-3'" size="2xl" />
                    </div>
                </button>
            </div>
        </div>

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