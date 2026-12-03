<template>
  <div>
    <!-- Header -->
    <div class="mb-5">
      <h2 class="text-2xl font-bold text-slate-800">Подносиоци жалбе</h2>
      <p class="text-sm text-slate-500 mt-1">Управљајте подносиоцима жалби</p>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-5">
      <div class="flex flex-wrap items-end gap-3">
        <button
          @click="openModal('create')"
          class="h-[42px] bg-blue-800 text-white px-5 rounded-lg font-medium hover:bg-blue-900 transition duration-150 flex items-center gap-2 shadow-sm"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          <span>Додај подносиоца</span>
        </button>
        <div class="w-full sm:w-72">
          <label class="block text-xs font-medium text-slate-600 mb-1.5">Брза претрага</label>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Име, презиме или ЈМБГ..."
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

      <!-- Active Advanced Filter Chips -->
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
                @click="toggleSort('ime_podnosioca_zalbe')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  Име и презиме
                  <span v-if="sortBy === 'ime_podnosioca_zalbe'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
              <th
                @click="toggleSort('jmbg_podnosioca_zalbe')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  ЈМБГ
                  <span v-if="sortBy === 'jmbg_podnosioca_zalbe'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
              <th
                @click="toggleSort('institucija_podnosioca_zalbe')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  Институција
                  <span v-if="sortBy === 'institucija_podnosioca_zalbe'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Напомена</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Акције</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-if="loading && podnosioci.length === 0">
              <td colspan="5" class="px-6 py-12 text-center">
                <div class="inline-flex items-center gap-3 text-sm text-slate-500">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-800 border-t-transparent"></div>
                  <span>Учитавање подносилаца...</span>
                </div>
              </td>
            </tr>
            <tr v-else-if="!loading && podnosioci.length === 0">
              <td colspan="5" class="px-6 py-12 text-center">
                <p class="text-sm font-medium text-slate-700">Нема пронађених подносилаца</p>
                <p class="text-xs text-slate-500 mt-1">Покушајте да измените критеријум претраге.</p>
              </td>
            </tr>
            <tr
              v-for="podnosilac in podnosioci"
              :key="podnosilac.id"
              class="hover:bg-slate-50/80 transition-colors"
              :class="{ 'opacity-60': loading }"
            >
              <td class="px-5 py-3.5 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="w-9 h-9 bg-blue-800 rounded-full flex items-center justify-center text-white font-semibold text-xs flex-shrink-0">
                    {{ getInitials(podnosilac) }}
                  </div>
                  <div class="ml-3">
                    <div class="text-sm font-medium text-slate-900">
                      {{ podnosilac.ime_podnosioca_zalbe }} {{ podnosilac.prezime_podnosioca_zalbe }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                {{ podnosilac.jmbg_podnosioca_zalbe || '-' }}
              </td>
              <td class="px-5 py-3.5 text-sm text-slate-600 max-w-[280px] truncate" :title="podnosilac.institucija_podnosioca_zalbe || ''">
                {{ podnosilac.institucija_podnosioca_zalbe || '-' }}
              </td>
              <td class="px-5 py-3.5 text-sm text-slate-600 max-w-xs">
                <span class="line-clamp-2">{{ podnosilac.napomena || '-' }}</span>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm font-medium">
                <div class="flex items-center gap-3">
                  <button
                    @click="goToZalbe(podnosilac)"
                    class="bg-blue-800 text-white px-3 py-1 rounded-lg hover:bg-blue-900 transition duration-150 text-xs font-medium"
                  >
                    Жалбе
                  </button>
                  <button
                    @click="openModal('edit', podnosilac)"
                    class="text-slate-700 hover:text-blue-800 transition-colors"
                  >
                    Измени
                  </button>
                  <button
                    @click="deletePodnosilac(podnosilac.id)"
                    class="text-red-600 hover:text-red-800 transition-colors"
                  >
                    Обриши
                  </button>
                </div>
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
              <p class="text-sm text-slate-500 mt-1">Креирајте сложене филтере за претрагу подносилаца жалбе</p>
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
                    <option value="ime_podnosioca_zalbe">Име</option>
                    <option value="prezime_podnosioca_zalbe">Презиме</option>
                    <option value="ime_i_prezime">Име и презиме</option>
                    <option value="jmbg_podnosioca_zalbe">ЈМБГ</option>
                    <option value="institucija_podnosioca_zalbe">Институција</option>
                    <option value="napomena">Напомена</option>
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
                    :options="institucije"
                    :disabled="!filter.operator"
                    :placeholder="valuePlaceholder(filter)"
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

    <!-- Create/Edit Modal -->
    <teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-xl font-bold text-slate-800">
              {{ modalMode === 'create' ? 'Додај новог подносиоца' : 'Измени подносиоца' }}
            </h3>
            <button
              type="button"
              @click="closeModal"
              class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition"
              aria-label="Затвори"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form @submit.prevent="submitForm" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Име *</label>
                <input
                  v-model="form.ime_podnosioca_zalbe"
                  type="text"
                  required
                  class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Презиме *</label>
                <input
                  v-model="form.prezime_podnosioca_zalbe"
                  type="text"
                  required
                  class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">ЈМБГ</label>
                <input
                  v-model="form.jmbg_podnosioca_zalbe"
                  type="text"
                  maxlength="13"
                  class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition tabular-nums"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Институција</label>
                <v-select
                  v-model="form.institucija_podnosioca_zalbe"
                  :options="organi"
                  :reduce="organ => organ.organ"
                  label="organ"
                  placeholder="Изаберите институцију"
                  class="vue-select-custom"
                />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1.5">Напомена</label>
              <textarea
                v-model="form.napomena"
                rows="3"
                class="w-full px-3.5 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
              ></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                @click="closeModal"
                class="px-5 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
              >
                Откажи
              </button>
              <button
                type="submit"
                :disabled="saving"
                class="px-5 py-2 bg-blue-800 text-white rounded-lg text-sm font-medium hover:bg-blue-900 transition disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ saving ? 'Чување...' : (modalMode === 'create' ? 'Додај' : 'Сачувај') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </teleport>

    <!-- Delete Confirmation Modal -->
    <teleport to="body">
      <div v-if="showDeleteConfirm" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
          <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 text-center mb-2">Потврда брисања</h3>
            <p class="text-sm text-slate-600 text-center mb-6">Да ли сте сигурни да желите да обришете овог подносиоца?</p>
            <div class="flex gap-3">
              <button
                @click="cancelDelete"
                class="flex-1 px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
              >
                Откажи
              </button>
              <button
                @click="confirmDelete"
                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition"
              >
                Обриши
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
import { useRouter } from 'vue-router';
import axios from 'axios';
import vSelect from 'vue-select';
import SifarnikSelect from '@/components/SifarnikSelect.vue';
import 'vue-select/dist/vue-select.css';
import { useSorting } from '../composables/useSorting';
import { useToastStore } from '@/stores/toast';

const router = useRouter();
const toastStore = useToastStore();

const podnosioci = ref([]);
const loading = ref(false);
const saving = ref(false);
const searchQuery = ref('');
const showModal = ref(false);
const modalMode = ref('create');
const organi = ref([]);
const institucije = ref([]);

// Advanced Search
const showAdvancedSearch = ref(false);
const advancedFilters = ref([]);
const activeAdvancedFilters = ref([]);

const fieldLabels = {
  ime_podnosioca_zalbe: 'Име',
  prezime_podnosioca_zalbe: 'Презиме',
  ime_i_prezime: 'Име и презиме',
  jmbg_podnosioca_zalbe: 'ЈМБГ',
  institucija_podnosioca_zalbe: 'Институција',
  napomena: 'Напомена'
};

const operatorLabels = {
  equals: '=',
  not_equals: '≠',
  contains: 'садржи',
  starts_with: 'почиње са',
  ends_with: 'завршава се са',
  is_null: 'празан',
  is_not_null: 'није празан'
};

// Delete confirmation modal
const showDeleteConfirm = ref(false);
const deleteTargetId = ref(null);

// Pagination
const currentPage = ref(1);
const lastPage = ref(1);
const total = ref(0);
const from = ref(0);
const to = ref(0);

// Sorting
const { sortBy, sortDirection, toggleSort, getSortParams } = useSorting((page) => fetchPodnosioci(page));

const form = ref({
  ime_podnosioca_zalbe: '',
  prezime_podnosioca_zalbe: '',
  jmbg_podnosioca_zalbe: '',
  institucija_podnosioca_zalbe: '',
  napomena: ''
});

const getInitials = (podnosilac) => {
  const ime = podnosilac.ime_podnosioca_zalbe?.[0] || '';
  const prezime = podnosilac.prezime_podnosioca_zalbe?.[0] || '';
  return (ime + prezime).toUpperCase();
};

const getFieldType = (field) => {
  if (field === 'institucija_podnosioca_zalbe') return 'sifarnik';
  return 'text';
};

const valuePlaceholder = (filter) => {
  if (!filter.field) return 'Прво изаберите поље';
  if (!filter.operator) return 'Прво изаберите оператор';
  if (getFieldType(filter.field) === 'sifarnik') return 'Изаберите институцију';
  return 'Унесите вредност';
};

const formatFilterChip = (filter) => {
  const label = fieldLabels[filter.field] || filter.field;
  const op = operatorLabels[filter.operator] || filter.operator;
  if (['is_null', 'is_not_null'].includes(filter.operator)) {
    return `${label}: ${op}`;
  }
  return `${label} ${op} ${filter.value}`;
};

const openAdvancedSearch = async () => {
  if (institucije.value.length === 0) {
    await fetchInstitucije();
  }
  if (activeAdvancedFilters.value.length > 0) {
    advancedFilters.value = JSON.parse(JSON.stringify(activeAdvancedFilters.value));
  } else {
    advancedFilters.value = [{ field: '', operator: '', value: null }];
  }
  showAdvancedSearch.value = true;
};

const closeAdvancedSearch = () => {
  showAdvancedSearch.value = false;
};

const addFilter = () => {
  advancedFilters.value.push({ field: '', operator: '', value: null });
};

const removeFilter = (index) => {
  advancedFilters.value.splice(index, 1);
};

const onFieldChange = (index) => {
  advancedFilters.value[index].operator = '';
  advancedFilters.value[index].value = null;
};

const applyAdvancedSearch = () => {
  activeAdvancedFilters.value = advancedFilters.value.filter((f) => {
    if (!f.field || !f.operator) return false;
    if (['is_null', 'is_not_null'].includes(f.operator)) return true;
    return f.value !== null && f.value !== undefined && String(f.value).trim() !== '';
  });
  showAdvancedSearch.value = false;
  fetchPodnosioci(1);
};

const resetAdvancedFilters = () => {
  advancedFilters.value = [{ field: '', operator: '', value: null }];
  activeAdvancedFilters.value = [];
};

const removeActiveFilter = (idx) => {
  activeAdvancedFilters.value.splice(idx, 1);
  fetchPodnosioci(1);
};

const openModal = (mode, podnosilac = null) => {
  modalMode.value = mode;
  if (mode === 'edit' && podnosilac) {
    form.value = { ...podnosilac };
  } else {
    resetForm();
  }
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  resetForm();
};

const resetForm = () => {
  form.value = {
    ime_podnosioca_zalbe: '',
    prezime_podnosioca_zalbe: '',
    jmbg_podnosioca_zalbe: '',
    institucija_podnosioca_zalbe: '',
    napomena: ''
  };
};

const resetFilters = () => {
  searchQuery.value = '';
  activeAdvancedFilters.value = [];
  advancedFilters.value = [];
  fetchPodnosioci(1);
};

const goToZalbe = (podnosilac) => {
  router.push({
    name: 'Zalbe',
    query: { podnosilac_id: podnosilac.id }
  });
};

const submitForm = async () => {
  if (saving.value) return;
  saving.value = true;
  try {
    const isCreate = modalMode.value === 'create';
    if (isCreate) {
      await axios.post('/podnosioci-zalbe', form.value);
    } else {
      await axios.put(`/podnosioci-zalbe/${form.value.id}`, form.value);
    }
    await fetchPodnosioci(isCreate ? 1 : currentPage.value);
    closeModal();
    toastStore.success(isCreate ? 'Подносилац успешно додат!' : 'Подносилац успешно измењен!');
  } catch (error) {
    console.error('Error saving podnosilac:', error);
    const msg = error.response?.data?.errors
      ? Object.values(error.response.data.errors).flat().join(' ')
      : (error.response?.data?.message || 'Грешка приликом чувања података.');
    toastStore.error(msg);
  } finally {
    saving.value = false;
  }
};

const deletePodnosilac = (id) => {
  deleteTargetId.value = id;
  showDeleteConfirm.value = true;
};

const confirmDelete = async () => {
  try {
    await axios.delete(`/podnosioci-zalbe/${deleteTargetId.value}`);
    await fetchPodnosioci(currentPage.value);
    showDeleteConfirm.value = false;
    deleteTargetId.value = null;
    toastStore.success('Подносилац успешно обрисан!');
  } catch (error) {
    console.error('Error deleting podnosilac:', error);
    showDeleteConfirm.value = false;
    deleteTargetId.value = null;
    toastStore.error(error.response?.data?.message || 'Грешка приликом брисања.');
  }
};

const cancelDelete = () => {
  showDeleteConfirm.value = false;
  deleteTargetId.value = null;
};

let fetchSeq = 0;
const fetchPodnosioci = async (page = 1) => {
  const reqId = ++fetchSeq;
  loading.value = true;
  try {
    const params = {
      page,
      search: searchQuery.value,
      ...getSortParams()
    };

    if (activeAdvancedFilters.value.length > 0) {
      params.advanced_filters = activeAdvancedFilters.value;
    }

    const response = await axios.get('/podnosioci-zalbe', { params });
    if (reqId !== fetchSeq) return;
    podnosioci.value = response.data.data;
    currentPage.value = response.data.current_page;
    lastPage.value = response.data.last_page;
    total.value = response.data.total;
    from.value = response.data.from;
    to.value = response.data.to;
  } catch (error) {
    if (reqId !== fetchSeq) return;
    console.error('Error fetching podnosioci:', error);
    toastStore.error('Грешка при учитавању подносилаца. Молимо покушајте поново.');
  } finally {
    if (reqId === fetchSeq) {
      loading.value = false;
    }
  }
};

const goToPage = (page) => {
  if (page >= 1 && page <= lastPage.value) {
    fetchPodnosioci(page);
  }
};

const fetchOrgani = async () => {
  try {
    const response = await axios.get('/sifarnik-organi');
    organi.value = response.data;
  } catch (error) {
    console.error('Error fetching organi:', error);
    toastStore.error('Грешка при учитавању органа. Молимо освежите страницу.');
  }
};

const fetchInstitucije = async () => {
  try {
    const response = await axios.get('/podnosioci-zalbe/institucije');
    institucije.value = response.data;
  } catch (error) {
    console.error('Error fetching institucije:', error);
    toastStore.error('Грешка при учитавању институција.');
  }
};

let searchTimer = null;
watch(searchQuery, () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    fetchPodnosioci(1);
  }, 350);
});

const handleKeydown = (e) => {
  if (e.key !== 'Escape') return;
  if (showDeleteConfirm.value) {
    cancelDelete();
  } else if (showAdvancedSearch.value) {
    closeAdvancedSearch();
  } else if (showModal.value) {
    closeModal();
  }
};

onMounted(() => {
  fetchPodnosioci();
  fetchOrgani();
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  clearTimeout(searchTimer);
  window.removeEventListener('keydown', handleKeydown);
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
