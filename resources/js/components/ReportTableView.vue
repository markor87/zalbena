<template>
  <div>
    <!-- Header -->
    <div class="mb-5">
      <h2 class="text-2xl font-bold text-slate-800">{{ title }}</h2>
      <p class="text-sm text-slate-500 mt-1">{{ subtitle }}</p>
    </div>

    <!-- Search, Filters and Export -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-5">
      <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="flex flex-wrap items-end gap-3">
          <div class="w-full sm:w-80">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Претрага</label>
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="searchPlaceholder"
              class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
            />
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <button
              @click="resetFilters"
              class="h-[42px] px-4 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition duration-150"
            >
              Ресетуј
            </button>
            <button
              @click="openAdvancedSearch"
              class="h-[42px] px-4 bg-blue-800 text-white text-sm font-medium rounded-lg hover:bg-blue-900 transition duration-150 flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
              </svg>
              <span>Напредна претрага</span>
              <span
                v-if="activeAdvancedFilters.length > 0"
                class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-xs font-semibold bg-white text-blue-900"
              >
                {{ activeAdvancedFilters.length }}
              </span>
            </button>
          </div>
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

      <!-- Active Filter Chips -->
      <div v-if="activeAdvancedFilters.length > 0" class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap items-center gap-2">
        <span class="text-xs font-medium text-slate-500">Активни филтери:</span>
        <span
          v-for="(filter, idx) in activeAdvancedFilters"
          :key="idx"
          class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-900 border border-blue-200"
        >
          <span>{{ formatFilterChip(filter) }}</span>
          <button
            @click="removeActiveFilter(idx)"
            class="text-blue-700 hover:text-blue-950 rounded-full p-0.5 hover:bg-blue-100 transition"
            title="Уклони филтер"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </span>
        <button
          @click="resetFilters"
          class="text-xs font-medium text-slate-500 hover:text-red-600 underline ml-1 transition"
        >
          Очисти све
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th
                v-for="col in columns"
                :key="col.key"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"
              >
                {{ col.label }}
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-if="loading && data.length === 0">
              <td :colspan="columns.length" class="px-6 py-12 text-center">
                <div class="inline-flex items-center gap-3 text-sm text-slate-500">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-800 border-t-transparent"></div>
                  <span>Учитавање извештаја...</span>
                </div>
              </td>
            </tr>
            <tr v-else-if="!loading && data.length === 0">
              <td :colspan="columns.length" class="px-6 py-12 text-center">
                <p class="text-sm font-medium text-slate-700">Нема резултата за приказ</p>
                <p class="text-xs text-slate-500 mt-1">Покушајте да промените претрагу или филтере.</p>
              </td>
            </tr>
            <tr
              v-for="(item, index) in data"
              :key="item.id ?? index"
              class="hover:bg-slate-50/80 transition-colors"
              :class="{ 'opacity-60': loading }"
            >
              <td
                v-for="col in columns"
                :key="col.key"
                class="px-5 py-3.5 text-sm"
                :class="[
                  col.wrap ? '' : 'whitespace-nowrap',
                  col.primary ? 'font-medium text-slate-900' : 'text-slate-600',
                  col.tabular || col.type === 'date' ? 'tabular-nums' : ''
                ]"
              >
                <StatusBadge v-if="col.badge" :status="item[col.key]" />
                <template v-else-if="col.type === 'date'">
                  {{ formatDate(item[col.key]) }}
                </template>
                <template v-else>
                  {{ item[col.key] || '-' }}
                </template>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="bg-slate-50 px-5 py-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200">
        <div class="text-sm text-slate-600 tabular-nums">
          Приказано <span class="font-semibold text-slate-800">{{ from || 0 }}-{{ to || 0 }}</span> од <span class="font-semibold text-slate-800">{{ total || 0 }}</span> укупно
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage <= 1 || loading"
            class="px-3 py-1.5 border border-slate-300 rounded-lg text-sm font-medium bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            Претходна
          </button>
          <span class="px-3 py-1.5 text-sm text-slate-700 tabular-nums">
            Страна {{ currentPage }} од {{ lastPage }}
          </span>
          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage >= lastPage || loading"
            class="px-3 py-1.5 border border-slate-300 rounded-lg text-sm font-medium bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            Следећа
          </button>
        </div>
      </div>
    </div>

    <!-- Advanced Search Modal -->
    <teleport to="body">
      <div v-if="showAdvancedSearch" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
          <!-- Header -->
          <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div>
              <h3 class="text-xl font-bold text-slate-800">Напредна претрага</h3>
              <p class="text-sm text-slate-500 mt-1">Креирајте сложене филтере за претрагу извештаја</p>
            </div>
            <button
              @click="closeAdvancedSearch"
              class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition"
              aria-label="Затвори"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Body -->
          <div class="flex-1 overflow-y-auto p-6">
            <div class="space-y-4">
              <div v-for="(filter, index) in advancedFilters" :key="index" class="flex flex-wrap sm:flex-nowrap items-end gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <!-- Field Selection -->
                <div class="flex-1 min-w-[160px]">
                  <label class="block text-xs font-medium text-slate-600 mb-1.5">Поље</label>
                  <select
                    v-model="filter.field"
                    @change="onFieldChange(index)"
                    class="w-full h-[42px] px-3 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
                  >
                    <option value="">Изаберите поље</option>
                    <option v-for="col in columns" :key="col.key" :value="col.key">
                      {{ col.label }}
                    </option>
                  </select>
                </div>

                <!-- Operator Selection -->
                <div class="flex-1 min-w-[150px]">
                  <label class="block text-xs font-medium text-slate-600 mb-1.5">Оператор</label>
                  <select
                    v-model="filter.operator"
                    :disabled="!filter.field"
                    class="w-full h-[42px] px-3 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 disabled:bg-gray-100 disabled:cursor-not-allowed transition"
                  >
                    <option value="">Изаберите оператор</option>
                    <template v-if="getFieldType(filter.field) === 'text'">
                      <option value="equals">Једнак</option>
                      <option value="not_equals">Није једнак</option>
                      <option value="contains">Садржи</option>
                      <option value="starts_with">Почиње са</option>
                      <option value="ends_with">Завршава се са</option>
                    </template>
                    <template v-if="getFieldType(filter.field) === 'date'">
                      <option value="equals">Једнак</option>
                      <option value="not_equals">Није једнак</option>
                      <option value="between">Између</option>
                      <option value="greater_than">Већи од</option>
                      <option value="less_than">Мањи од</option>
                      <option value="greater_or_equal">Већи или једнак</option>
                      <option value="less_or_equal">Мањи или једнак</option>
                      <option value="is_null">Празан</option>
                      <option value="is_not_null">Није празан</option>
                    </template>
                    <template v-if="getFieldType(filter.field) === 'sifarnik'">
                      <option value="equals">Једнак</option>
                      <option value="not_equals">Није једнак</option>
                      <option value="is_null">Празан</option>
                      <option value="is_not_null">Није празан</option>
                    </template>
                  </select>
                </div>

                <!-- Value Input -->
                <div class="flex-1 min-w-[160px]" v-if="!['is_null', 'is_not_null'].includes(filter.operator)">
                  <label class="block text-xs font-medium text-slate-600 mb-1.5">Вредност</label>
                  <SifarnikSelect
                    v-if="getFieldType(filter.field) === 'sifarnik'"
                    v-model="filter.value"
                    :options="getSifarnikOptions(filter.field)"
                    :disabled="!filter.operator"
                    :placeholder="valuePlaceholder(filter)"
                  />
                  <VueDatePicker
                    v-else-if="getFieldType(filter.field) === 'date'"
                    v-model="filter.value"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    :teleport="true"
                    :disabled="!filter.operator"
                    input-class-name="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
                  />
                  <input
                    v-else
                    v-model="filter.value"
                    type="text"
                    :disabled="!filter.operator"
                    :placeholder="valuePlaceholder(filter)"
                    class="w-full h-[42px] px-3 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 disabled:bg-gray-100 disabled:cursor-not-allowed transition"
                  />
                </div>

                <!-- Second Value for "Between" -->
                <div class="flex-1 min-w-[150px]" v-if="filter.operator === 'between'">
                  <label class="block text-xs font-medium text-slate-600 mb-1.5">До</label>
                  <VueDatePicker
                    v-model="filter.value2"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    :teleport="true"
                    input-class-name="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <!-- Remove Button -->
                <button
                  @click="removeFilter(index)"
                  class="h-[42px] px-3 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition flex items-center justify-center"
                  title="Уклони филтер"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Add Filter Button -->
            <button
              @click="addFilter"
              class="mt-4 w-full px-4 py-3 border-2 border-dashed border-slate-300 rounded-xl text-sm font-medium text-slate-600 hover:border-blue-700 hover:text-blue-800 transition flex items-center justify-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Додај филтер
            </button>
          </div>

          <!-- Footer -->
          <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
            <button
              @click="resetAdvancedFilters"
              class="px-4 py-2 bg-slate-200/70 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-200 transition"
            >
              Ресетуј филтере
            </button>
            <div class="flex gap-3">
              <button
                @click="closeAdvancedSearch"
                class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-50 transition"
              >
                Откажи
              </button>
              <button
                @click="applyAdvancedSearch"
                class="px-5 py-2 bg-blue-800 text-white rounded-lg text-sm font-medium hover:bg-blue-900 transition"
              >
                Примени претрагу
              </button>
            </div>
          </div>
        </div>
      </div>
    </teleport>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import axios from 'axios';
import SifarnikSelect from '@/components/SifarnikSelect.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { useSifarnikFilters } from '@/composables/useSifarnikFilters';
import { useToastStore } from '@/stores/toast';

const props = defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, required: true },
  endpoint: { type: String, required: true },
  searchPlaceholder: { type: String, default: 'Претрага...' },
  columns: { type: Array, required: true },
  sifarnikFields: { type: Array, default: () => [] },
  dateFields: { type: Array, default: () => [] },
});

const toastStore = useToastStore();
const { loadSifarnici, getListFieldType, getSifarnikOptions } = useSifarnikFilters(props.sifarnikFields);

const data = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const showAdvancedSearch = ref(false);
const advancedFilters = ref([]);
const activeAdvancedFilters = ref([]);

const currentPage = ref(1);
const lastPage = ref(1);
const total = ref(0);
const from = ref(0);
const to = ref(0);

const operatorLabels = {
  equals: '=',
  not_equals: '≠',
  contains: 'садржи',
  starts_with: 'почиње са',
  ends_with: 'завршава се са',
  between: 'између',
  greater_than: '>',
  less_than: '<',
  greater_or_equal: '≥',
  less_or_equal: '≤',
  is_null: 'празан',
  is_not_null: 'није празан'
};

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

const getFieldType = (field) => {
  if (props.dateFields.includes(field)) return 'date';
  return getListFieldType(field) || 'text';
};

const valuePlaceholder = (filter) => {
  if (!filter.field) return 'Прво изаберите поље';
  if (!filter.operator) return 'Прво изаберите оператор';
  if (getFieldType(filter.field) === 'sifarnik') return 'Изаберите вредност';
  return 'Унесите вредност';
};

const formatFilterChip = (filter) => {
  const col = props.columns.find((c) => c.key === filter.field);
  const label = col ? col.label : filter.field;
  const op = operatorLabels[filter.operator] || filter.operator;
  if (['is_null', 'is_not_null'].includes(filter.operator)) {
    return `${label}: ${op}`;
  }
  const fmt = (val) => (getFieldType(filter.field) === 'date' ? formatDate(val) : String(val ?? ''));
  if (filter.operator === 'between') {
    return `${label}: ${fmt(filter.value)} – ${fmt(filter.value2)}`;
  }
  return `${label} ${op} ${fmt(filter.value)}`;
};

const removeActiveFilter = (idx) => {
  activeAdvancedFilters.value.splice(idx, 1);
  fetchData(1);
};

const resetFilters = () => {
  searchQuery.value = '';
  activeAdvancedFilters.value = [];
  advancedFilters.value = [];
  fetchData(1);
};

const openAdvancedSearch = async () => {
  await loadSifarnici();
  if (activeAdvancedFilters.value.length > 0) {
    advancedFilters.value = JSON.parse(JSON.stringify(activeAdvancedFilters.value));
  } else {
    advancedFilters.value = [{ field: '', operator: '', value: null, value2: null }];
  }
  showAdvancedSearch.value = true;
};

const closeAdvancedSearch = () => {
  showAdvancedSearch.value = false;
};

const addFilter = () => {
  advancedFilters.value.push({ field: '', operator: '', value: null, value2: null });
};

const removeFilter = (index) => {
  advancedFilters.value.splice(index, 1);
};

const onFieldChange = (index) => {
  advancedFilters.value[index].operator = '';
  advancedFilters.value[index].value = null;
  advancedFilters.value[index].value2 = null;
};

const applyAdvancedSearch = () => {
  activeAdvancedFilters.value = advancedFilters.value.filter((f) => {
    if (!f.field || !f.operator) return false;
    if (['is_null', 'is_not_null'].includes(f.operator)) return true;
    return f.value !== null && f.value !== undefined && f.value !== '';
  });
  showAdvancedSearch.value = false;
  fetchData(1);
};

const resetAdvancedFilters = () => {
  advancedFilters.value = [{ field: '', operator: '', value: null, value2: null }];
  activeAdvancedFilters.value = [];
};

let fetchSeq = 0;
const fetchData = async (page = 1) => {
  const reqId = ++fetchSeq;
  loading.value = true;
  try {
    const params = {
      page,
      search: searchQuery.value
    };
    if (activeAdvancedFilters.value.length > 0) {
      params.advanced_filters = activeAdvancedFilters.value;
    }

    const response = await axios.get(props.endpoint, { params });
    if (reqId !== fetchSeq) return;
    data.value = response.data.data;
    currentPage.value = response.data.current_page;
    lastPage.value = response.data.last_page;
    total.value = response.data.total;
    from.value = response.data.from;
    to.value = response.data.to;
  } catch (error) {
    if (reqId !== fetchSeq) return;
    console.error('Error fetching report data:', error);
    toastStore.error('Грешка приликом учитавања података.');
  } finally {
    if (reqId === fetchSeq) {
      loading.value = false;
    }
  }
};

const goToPage = (page) => {
  if (page >= 1 && page <= lastPage.value) {
    fetchData(page);
  }
};

const exportExcel = () => {
  const params = new URLSearchParams({
    search: searchQuery.value || ''
  });
  if (activeAdvancedFilters.value.length > 0) {
    params.append('advanced_filters', JSON.stringify(activeAdvancedFilters.value));
  }
  const baseURL = window.axios.defaults.baseURL || '/api';
  window.location.href = `${baseURL}${props.endpoint}/export-excel?${params.toString()}`;
  toastStore.info('Excel извештај се преузима...');
};

const exportPdf = () => {
  const params = new URLSearchParams({
    search: searchQuery.value || ''
  });
  if (activeAdvancedFilters.value.length > 0) {
    params.append('advanced_filters', JSON.stringify(activeAdvancedFilters.value));
  }
  const baseURL = window.axios.defaults.baseURL || '/api';
  window.location.href = `${baseURL}${props.endpoint}/export-pdf?${params.toString()}`;
  toastStore.info('PDF извештај се преузима...');
};

let searchTimer = null;
watch(searchQuery, () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    fetchData(1);
  }, 350);
});

const handleKeydown = (e) => {
  if (e.key === 'Escape' && showAdvancedSearch.value) {
    closeAdvancedSearch();
  }
};

onMounted(() => {
  fetchData();
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  clearTimeout(searchTimer);
  window.removeEventListener('keydown', handleKeydown);
});
</script>
