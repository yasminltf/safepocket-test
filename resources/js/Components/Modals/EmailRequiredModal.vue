<script setup>
import {computed, onMounted, ref, watch} from 'vue';
import { useForm, usePage } from '@inertiajs/vue3'
import TextInput from "@/Components/TextInput.vue";
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const page = usePage();
const missingEmail = computed(() => Boolean(page.props.auth?.missing_email));

const step = ref('enterEmail');
const actionButtonText = ref(t('verification.sendCode'));
const processing = ref(false);

const form = useForm({
  email: '',
});

const formCode = useForm({
  code: '',
});

const sendCode = () => {
  actionButtonText.value = t('verification.sendingVerifyCode');
  processing.value = true;

  form.post('/email/send-code', {
    onSuccess: () => {
      step.value = 'enterCode';
      actionButtonText.value = t('verification.verifyCode');
      processing.value = false;
    },
  })
};

const verifyCode = () => {
  actionButtonText.value = t('verification.verifyingCode');
  processing.value = true;

  formCode.post('/email/verify-code', {
    onSuccess: () => {
      actionButtonText.value = t('verification.verified');

      setTimeout(() => {
          window.location.href = '/profile';
      }, 5000);
    },
  })
};

// See the value when the component is first created
console.log('Component setup:', page.props.auth?.missing_email);

// See the value when the component is mounted to the page
onMounted(() => {
  console.log('Component mounted:', page.props.auth?.missing_email);
});

// Watch for the value to change from false to true
watch(() => page.props.auth?.missing_email, (newValue, oldValue) => {
  console.log(`missing_email changed from ${oldValue} to ${newValue}`);
});
</script>

<template>
  <div v-if="missingEmail" class="fixed inset-0 z-50 flex items-center justify-center px-4">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/50 backdrop-blur"></div>

    <!-- Modal -->
    <div class="relative w-full max-w-md bg-white dark:bg-ex-black3 rounded-[32px] p-6 shadow-xl">
      <div class="text-center">
        <h2 class="text-2xl font-bold mb-6">
          {{ t('verification.emailFixRequired') }}
        </h2>

        <img src="/images/lock.png" alt="Lock" class="w-24 h-24 mx-auto mb-6">

        <p class="text-ex-error font-bold mb-4">
          {{ t('verification.emailNotAccessible') }}
        </p>

        <TextInput
            v-if="step === 'enterEmail'"
            v-model="form.email"
            :placeholder="t('verification.enterEmail')"
            type="email"
            :label="t('verification.enterEmailLabel')"
            class="w-full mb-4"
        />

        <TextInput
            v-else
            v-model="formCode.code"
            :placeholder="t('verification.enterEmailCode')"
            :label="t('verification.enterEmailCodeLabel')"
            class="text-center text-2xl tracking-widest mb-4"
            maxlength="6"
        />

        <button
            @click="step === 'enterEmail' ? sendCode() : verifyCode()"
            class="block w-full py-3 px-6 bg-ex-success hover:bg-[#1ea34d] text-white text-lg font-bold rounded-2xl"
            :disabled="processing"
        >
          {{ actionButtonText }}
        </button>

        <div v-if="formCode.errors.code" class="text-red-500 mt-2 text-sm">
          {{ formCode.errors.code }}
        </div>

        <div v-if="form.errors.email" class="text-red-500 mt-2 text-sm">
          {{ form.errors.email }}
        </div>

      </div>
    </div>
  </div>
</template>
