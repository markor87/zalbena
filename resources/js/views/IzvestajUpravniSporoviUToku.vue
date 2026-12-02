<template>
  <div>
    <!-- Header -->
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="text-2xl font-bold text-slate-800">Управни спорови у току</h2>
        <p class="text-sm text-slate-500 mt-1">Збирни преглед активних управних спорова по институцијама</p>
      </div>
      <div class="flex items-center gap-2">
        <button
          @click="exportExcel"
          class="h-[42px] px-4 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors duration-150 inline-flex items-center gap-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          Excel
        </button>
        <button
          @click="exportPdf"
          class="h-[42px] px-4 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-150 inline-flex items-center gap-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
          PDF
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div v-if="loading" class="flex justify-center items-center py-12 gap-3 text-sm text-slate-500">
        <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-800 border-t-transparent"></div>
        <span>Учитавање извештаја...</span>
      </div>

      <div v-else-if="error" class="p-6 text-center text-sm text-red-600">
        {{ error }}
      </div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Институција
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Број предмета
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Јасмина Михаиловић
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr
              v-for="(item, index) in data"
              :key="index"
              :class="item.institucija === 'Укупно' ? 'bg-slate-100 font-bold' : 'hover:bg-slate-50/80 transition-colors'"
            >
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-900">
                {{ item.institucija }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-800 tabular-nums">
                {{ item.broj_zalbi }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-800 tabular-nums">
                {{ item.broj_id54 }}
              </td>
            </tr>
          </tbody>
        </table>

        <div v-if="!data || data.length === 0" class="text-center py-12 text-sm text-slate-500">
          Нема података за приказ
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useToastStore } from '@/stores/toast';

const toastStore = useToastStore();

const loading = ref(true);
const error = ref(null);
const data = ref([]);

const fetchData = async () => {
  try {
    loading.value = true;
    error.value = null;

    const response = await axios.get('/izvestaj-upravni-sporovi-u-toku');
    data.value = response.data;
  } catch (err) {
    error.value = err.response?.data?.message || 'Грешка при учитавању података';
    console.error('Error fetching data:', err);
  } finally {
    loading.value = false;
  }
};

const exportExcel = () => {
  const baseURL = window.axios.defaults.baseURL || '/api';
  window.location.href = `${baseURL}/izvestaj-upravni-sporovi-u-toku/export-excel`;
  toastStore.info('Excel фајл се преузима...');
};

const exportPdf = () => {
  const baseURL = window.axios.defaults.baseURL || '/api';
  window.location.href = `${baseURL}/izvestaj-upravni-sporovi-u-toku/export-pdf`;
  toastStore.info('PDF фајл се преузима...');
};

onMounted(() => {
  fetchData();
});
</script>
