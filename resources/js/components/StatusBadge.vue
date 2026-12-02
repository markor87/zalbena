<template>
  <span
    v-if="status"
    :class="[
      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset whitespace-nowrap',
      badgeClasses
    ]"
  >
    <span :class="['w-1.5 h-1.5 rounded-full', dotClass]"></span>
    {{ status }}
  </span>
  <span v-else class="text-gray-400">-</span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: {
    type: String,
    default: ''
  }
});

const normalized = computed(() => (props.status || '').trim().toLowerCase());

const badgeClasses = computed(() => {
  const s = normalized.value;
  if (s.includes('нерешен') || s.includes('nerešen') || s.includes('neresen')) {
    return 'bg-rose-50 text-rose-700 ring-rose-600/20';
  }
  if (s.includes('допун') || s.includes('dopun')) {
    return 'bg-amber-50 text-amber-800 ring-amber-600/20';
  }
  if (s.includes('решен') || s.includes('rešen') || s.includes('resen')) {
    return 'bg-emerald-50 text-emerald-700 ring-emerald-600/20';
  }
  if (s.includes('обустав') || s.includes('одбач') || s.includes('obustav') || s.includes('odbac')) {
    return 'bg-slate-100 text-slate-700 ring-slate-600/20';
  }
  if (s.includes('обрад') || s.includes('obrad') || s.includes('ток') || s.includes('tok')) {
    return 'bg-sky-50 text-sky-700 ring-sky-600/20';
  }
  return 'bg-gray-100 text-gray-700 ring-gray-500/20';
});

const dotClass = computed(() => {
  const s = normalized.value;
  if (s.includes('нерешен') || s.includes('nerešen') || s.includes('neresen')) {
    return 'bg-rose-500';
  }
  if (s.includes('допун') || s.includes('dopun')) {
    return 'bg-amber-500';
  }
  if (s.includes('решен') || s.includes('rešen') || s.includes('resen')) {
    return 'bg-emerald-500';
  }
  if (s.includes('обрад') || s.includes('obrad') || s.includes('ток') || s.includes('tok')) {
    return 'bg-sky-500';
  }
  return 'bg-gray-400';
});
</script>
