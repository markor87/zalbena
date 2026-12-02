<template>
  <teleport to="body">
    <div
      class="fixed top-4 right-4 z-[9999] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"
      aria-live="polite"
    >
      <transition-group
        enter-active-class="transform transition duration-300 ease-out"
        enter-from-class="translate-x-full opacity-0"
        enter-to-class="translate-x-0 opacity-100"
        leave-active-class="transform transition duration-200 ease-in"
        leave-from-class="translate-x-0 opacity-100"
        leave-to-class="translate-x-full opacity-0"
      >
        <div
          v-for="item in toastStore.items"
          :key="item.id"
          class="pointer-events-auto rounded-xl shadow-lg border px-4 py-3.5 flex items-start gap-3 text-white"
          :class="typeClasses(item.type)"
        >
          <div class="flex-shrink-0 mt-0.5">
            <svg v-if="item.type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else-if="item.type === 'warning'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <svg v-else-if="item.type === 'info'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="text-sm font-medium flex-1 leading-snug">{{ item.message }}</p>
          <button
            @click="toastStore.remove(item.id)"
            class="flex-shrink-0 text-white/80 hover:text-white transition-colors"
            aria-label="Затвори обавештење"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </transition-group>
    </div>
  </teleport>
</template>

<script setup>
import { onMounted, onUnmounted } from 'vue';
import { useToastStore } from '@/stores/toast';

const toastStore = useToastStore();

const typeClasses = (type) => {
  switch (type) {
    case 'success':
      return 'bg-emerald-600 border-emerald-700';
    case 'warning':
      return 'bg-amber-600 border-amber-700';
    case 'info':
      return 'bg-blue-700 border-blue-800';
    default:
      return 'bg-red-600 border-red-700';
  }
};

const onGlobalToast = (event) => {
  const { message, type = 'info' } = event.detail || {};
  if (message) {
    toastStore.show(message, type);
  }
};

onMounted(() => {
  window.addEventListener('app:toast', onGlobalToast);
});

onUnmounted(() => {
  window.removeEventListener('app:toast', onGlobalToast);
});
</script>
