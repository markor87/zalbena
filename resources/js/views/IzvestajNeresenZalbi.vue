<template>
  <div>
    <!-- Header -->
    <div class="mb-5">
      <h2 class="text-2xl font-bold text-slate-800">Списак нерешених жалби</h2>
      <p class="text-sm text-slate-500 mt-1">Преглед свих жалби са статусом Нерешен или Упућен на допуну</p>
    </div>

    <!-- Search and Export -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-5">
      <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="flex flex-wrap items-end gap-3">
          <div class="w-full sm:w-80">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Претрага</label>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Име, презиме, пријемни број, број решења..."
              class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
            />
          </div>
          <button
            @click="resetSearch"
            class="h-[42px] px-4 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition duration-150"
          >
            Ресетуј
          </button>
        </div>

        <div class="flex items-center gap-2">
          <button
            @click="exportExcel"
            class="h-[42px] px-4 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition duration-150 flex items-center gap-2"
            title="Извези у Excel"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Excel
          </button>
          <button
            @click="exportPdf"
            class="h-[42px] px-4 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition duration-150 flex items-center gap-2"
            title="Извези у PDF"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            PDF
          </button>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Институција</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Име</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Презиме</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Пријемни број</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Број решења</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Датум пријема</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Датум решавања</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Датум истицања</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Основ жалбе</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-if="loading && results.length === 0">
              <td colspan="9" class="px-6 py-12 text-center">
                <div class="inline-flex items-center gap-3 text-sm text-slate-500">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-800 border-t-transparent"></div>
                  <span>Учитавање извештаја...</span>
                </div>
              </td>
            </tr>
            <template v-else-if="results.length > 0">
              <template v-for="institucija in groupedResults.order" :key="institucija">
                <tr
                  v-for="(item, index) in groupedResults.groups[institucija].items"
                  :key="`${item.prijemni_broj}-${index}`"
                  class="hover:bg-slate-50/80 transition-colors"
                  :class="{ 'opacity-60': loading }"
                >
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm font-medium text-slate-900">
                    <span v-if="index === 0">
                      {{ institucija || '-' }}
                    </span>
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-700">
                    {{ item.ime_podnosioca_zalbe || '-' }}
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm font-medium text-slate-900">
                    {{ item.prezime_podnosioca_zalbe || '-' }}
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm font-semibold text-blue-800 tabular-nums">
                    {{ item.prijemni_broj }}
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                    {{ item.broj_resenja || '-' }}
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                    {{ formatDate(item.datum_prijema_zalbe) }}
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                    {{ formatDate(item.datum_resavanja_na_zk) }}
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                    {{ formatDate(item.datum_isticanja_donosenje) }}
                  </td>
                  <td class="px-5 py-3.5 text-sm text-slate-600 max-w-xs truncate" :title="item.osnov_zalbe || ''">
                    {{ item.osnov_zalbe || '-' }}
                  </td>
                </tr>

                <!-- Total row for this institution -->
                <tr class="bg-slate-50">
                  <td class="px-5 py-2.5 text-sm font-semibold text-slate-800 tabular-nums">
                    Укупно: {{ groupedResults.groups[institucija].items.length }}
                  </td>
                  <td colspan="8"></td>
                </tr>
              </template>
            </template>

            <tr v-else>
              <td colspan="9" class="px-6 py-12 text-center text-sm text-slate-500">
                Нема резултата за приказ
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import axios from 'axios';
import { useToastStore } from '@/stores/toast';

const toastStore = useToastStore();

const results = ref([]);
const loading = ref(false);
const searchQuery = ref('');

const groupedResults = computed(() => {
  const groups = {};
  const order = [];

  results.value.forEach(item => {
    const institucija = item.institucija_podnosioca_zalbe || '-';
    if (!groups[institucija]) {
      groups[institucija] = {
        items: [],
        minDatum: item.min_datum
      };
      order.push(institucija);
    }
    groups[institucija].items.push(item);
  });

  return { groups, order };
});

const formatDate = (date) => {
  if (!date) return '-';
  if (date instanceof Date) {
    return isNaN(date.getTime()) ? '-' : date.toLocaleDateString('sr-RS');
  }
  // Datumske kolone stizu kao YYYY-MM-DD. new Date('2026-11-30') se cita kao
  // UTC ponoc, pa bi u zoni iza UTC-a prikazala dan ranije. Zato se godina,
  // mesec i dan vade iz niza i datum se pravi u lokalnoj zoni.
  const [godina, mesec, dan] = String(date).split('T')[0].split('-').map(Number);
  if (!godina || !mesec || !dan) return '-';
  return new Date(godina, mesec - 1, dan).toLocaleDateString('sr-RS');
};

let fetchSeq = 0;
const fetchResults = async () => {
  const reqId = ++fetchSeq;
  loading.value = true;
  try {
    const response = await axios.get('/izvestaj-neresene-zalbe', {
      params: {
        search: searchQuery.value
      }
    });
    if (reqId !== fetchSeq) return;
    results.value = response.data;
  } catch (error) {
    if (reqId !== fetchSeq) return;
    console.error('Error fetching report:', error);
    toastStore.error('Грешка при учитавању извештаја.');
  } finally {
    if (reqId === fetchSeq) {
      loading.value = false;
    }
  }
};

const resetSearch = () => {
  searchQuery.value = '';
  fetchResults();
};

const exportExcel = () => {
  const params = new URLSearchParams();
  if (searchQuery.value) {
    params.append('search', searchQuery.value);
  }
  const baseURL = window.axios.defaults.baseURL || '/api';
  const url = `${baseURL}/izvestaj-neresene-zalbe/export-excel?${params.toString()}`;
  window.open(url, '_blank');
  toastStore.info('Excel извештај се преузима...');
};

const exportPdf = () => {
  const params = new URLSearchParams();
  if (searchQuery.value) {
    params.append('search', searchQuery.value);
  }
  const baseURL = window.axios.defaults.baseURL || '/api';
  const url = `${baseURL}/izvestaj-neresene-zalbe/export-pdf?${params.toString()}`;
  window.open(url, '_blank');
  toastStore.info('PDF извештај се преузима...');
};

let searchTimer = null;
watch(searchQuery, () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    fetchResults();
  }, 350);
});

onMounted(() => {
  fetchResults();
});

onUnmounted(() => {
  clearTimeout(searchTimer);
});
</script>
