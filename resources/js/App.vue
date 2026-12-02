<template>
  <div v-if="hasError" class="min-h-screen bg-slate-50 flex flex-col items-center justify-center text-center p-6">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 max-w-md w-full">
      <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center text-red-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      <h1 class="text-xl font-bold text-gray-900 mb-2">Дошло је до грешке</h1>
      <p class="text-sm text-gray-600 mb-6">{{ errorMessage }}</p>
      <button
        @click="reloadPage"
        class="px-5 py-2.5 bg-blue-800 text-white rounded-lg font-medium hover:bg-blue-900 transition-colors"
      >
        Освежи страницу
      </button>
    </div>
  </div>
  <router-view v-else />
  <ToastContainer />
</template>

<script setup>
import { onErrorCaptured, ref } from 'vue';
import ToastContainer from '@/components/ToastContainer.vue';

const hasError = ref(false);
const errorMessage = ref('');

const reloadPage = () => {
  window.location.reload();
};

onErrorCaptured((err, instance, info) => {
  console.error('Глобална грешка:', err, info);
  hasError.value = true;
  errorMessage.value = 'Дошло је до неочекиване грешке. Молимо освежите страницу.';

  return false;
});
</script>
