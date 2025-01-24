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
    firstName: '',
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
    if (!day && !month && !year) return 'Not Set';
    return `${day}/${month}/${year}`;
};
</script>

<template>
    <AppLayout>
        <div class="p-4">
            <div class="flex items-center mb-6">
                <button class="text-white">
                    <Icon name="arrow-left" size="2xl" />
                </button>
                <h1 class="text-white text-xl font-bold ml-4">Personal Information</h1>
            </div>

            <div class="space-y-4">
                <!-- Email -->
                <div class="bg-[#1E1E1E] rounded-xl p-4">
                    <div class="text-gray-400 text-sm">Email</div>
                    <div class="text-white mt-1">{{ userData.email }}</div>
                </div>

                <!-- Full Name -->
                <button 
                    @click="showNameModal = true"
                    class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between"
                >
                    <div>
                        <div class="text-gray-400 text-sm">Full Name</div>
                        <div class="text-white mt-1">{{ getFullName() }}</div>
                    </div>
                    <Icon name="Plus" size="2xl" class="text-gray-400" />
                </button>

                <!-- Phone Number -->
                <button 
                    @click="showPhoneModal = true"
                    class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between"
                >
                    <div>
                        <div class="text-gray-400 text-sm">Phone Number</div>
                        <div class="text-white mt-1">
                            {{ userData.phoneNumber ? `+${userData.countryCode} ${userData.phoneNumber}` : 'Not Set' }}
                        </div>
                    </div>
                    <Icon name="Plus" size="2xl" class="text-gray-400" />
                </button>

                <!-- Date of Birth -->
                <button 
                    @click="showDateOfBirthModal = true"
                    class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between"
                >
                    <div>
                        <div class="text-gray-400 text-sm">Date of Birth</div>
                        <div class="text-white mt-1">{{ getFormattedDateOfBirth() }}</div>
                    </div>
                    <Icon name="Plus" size="2xl" class="text-gray-400" />
                </button>

                <!-- Gender -->
                <button 
                    @click="showGenderModal = true"
                    class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between"
                >
                    <div>
                        <div class="text-gray-400 text-sm">Gender</div>
                        <div class="text-white mt-1">{{ userData.gender || 'Not Set' }}</div>
                    </div>
                    <Icon name="Plus" size="2xl" class="text-gray-400" />
                </button>

                <!-- Profile Image -->
                <button class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <div class="text-gray-400 text-sm">Profile Image</div>
                        <div class="text-white mt-1">Not Set</div>
                    </div>
                    <Icon name="Edit" size="2xl" class="text-gray-400" />
                </button>
            </div>
        </div>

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
            @save="savePhone"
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
    </AppLayout>
</template>

<style scoped>
.translate-y-full {
    transform: translateY(100%);
}
</style> 