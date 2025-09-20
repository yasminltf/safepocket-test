<script setup>
import {ref} from 'vue';
import { useForm, Link } from '@inertiajs/vue3'
import TextInput from "@/Components/TextInput.vue";
import { useI18n } from 'vue-i18n';

const props = defineProps(
    {
        show: {
            type: Boolean,
            default: false
        },
    }
);

const { t } = useI18n();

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
    onError: () => {
      actionButtonText.value = t('verification.sendCode');
    },
    onFinish: () => {
      processing.value = false;
    }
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
    onError: () => {
        actionButtonText.value = t('verification.verifyCode');
    },
    onFinish: () => {
      processing.value = false;
    }
  })
};
</script>

<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center px-4">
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

        </p>

      <div class="space-y-4 mb-8">
          <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('verification.emailNotAccessible') }}</h3>
          <div class="text-ex-black1 dark:text-white text-lg space-y-2">
              <p>{{ t('verification.emailNotAccessibleFor') }}</p>
          </div>
      </div>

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

          <span class="my-2 text-lg">OR</span>

          <Link
                  :href="route('logout')"
                  method="post"
                  as="button"
                  class="block w-full mt-4 py-3 px-6 bg-red-600 hover:bg-red-700 text-white text-lg font-bold rounded-2xl"
          >
              {{ t('signOut.signOut') }}
          </Link>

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
