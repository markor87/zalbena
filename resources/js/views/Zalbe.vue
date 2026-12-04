<template>
  <div>
    <!-- Header -->
    <div class="mb-5">
      <h2 class="text-2xl font-bold text-slate-800">Жалбе</h2>
      <p class="text-sm text-slate-500 mt-1">Управљајте жалбама</p>
    </div>

    <!-- Podnosilac Context Card -->
    <div v-if="selectedPodnosilacData" class="bg-blue-50/60 rounded-xl shadow-sm p-5 mb-5 border border-blue-200">
      <div class="flex items-center justify-between gap-4">
        <div class="flex items-center space-x-4 min-w-0">
          <div class="w-12 h-12 flex-shrink-0 bg-blue-800 rounded-full flex items-center justify-center text-white font-bold text-base">
            {{ selectedPodnosilacData.ime_podnosioca_zalbe?.[0] }}{{ selectedPodnosilacData.prezime_podnosioca_zalbe?.[0] }}
          </div>
          <div class="min-w-0">
            <h3 class="text-lg font-bold text-slate-800 truncate">
              {{ selectedPodnosilacData.ime_podnosioca_zalbe }} {{ selectedPodnosilacData.prezime_podnosioca_zalbe }}
            </h3>
            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-sm text-slate-600">
              <div v-if="selectedPodnosilacData.jmbg_podnosioca_zalbe" class="tabular-nums">
                <span class="font-medium text-slate-700">ЈМБГ:</span> {{ selectedPodnosilacData.jmbg_podnosioca_zalbe }}
              </div>
              <div v-if="selectedPodnosilacData.institucija_podnosioca_zalbe">
                <span class="font-medium text-slate-700">Институција:</span> {{ selectedPodnosilacData.institucija_podnosioca_zalbe }}
              </div>
            </div>
          </div>
        </div>
        <button
          @click="clearPodnosilacFilter"
          class="p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-white/80 transition duration-150"
          title="Прикажи све жалбе"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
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
          <span>Додај жалбу</span>
        </button>
        <div class="w-full sm:w-72">
          <label class="block text-xs font-medium text-slate-600 mb-1.5">Брза претрага</label>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Пријемни број, број решења, име..."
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
      <div class="overflow-x-auto relative">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-3 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider w-16">Акције</th>
              <th
                @click="toggleSort('prijemni_broj')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  Пријемни број
                  <span v-if="sortBy === 'prijemni_broj'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Напомена</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Подносилац жалбе</th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Институција</th>
              <th
                @click="toggleSort('datum_prijema_zalbe')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  Датум пријема
                  <span v-if="sortBy === 'datum_prijema_zalbe'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Основ жалбе</th>
              <th
                @click="toggleSort('broj_resenja')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  Број решења
                  <span v-if="sortBy === 'broj_resenja'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
              <th
                @click="toggleSort('status_zalbe')"
                class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition-colors select-none"
              >
                <div class="flex items-center gap-1.5">
                  Статус
                  <span v-if="sortBy === 'status_zalbe'" class="text-blue-800 font-bold">
                    {{ sortDirection === 'asc' ? '↑' : '↓' }}
                  </span>
                  <span v-else class="text-slate-300 text-[11px]">↕</span>
                </div>
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-if="loading && zalbe.length === 0">
              <td colspan="9" class="px-6 py-12 text-center">
                <div class="inline-flex items-center gap-3 text-sm text-slate-500">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-800 border-t-transparent"></div>
                  <span>Учитавање жалби...</span>
                </div>
              </td>
            </tr>
            <tr v-else-if="!loading && zalbe.length === 0">
              <td colspan="9" class="px-6 py-12 text-center">
                <p class="text-sm font-medium text-slate-700">Нема пронађених жалби</p>
                <p class="text-xs text-slate-500 mt-1">Покушајте да промените претрагу или уклоните активне филтере.</p>
              </td>
            </tr>
            <tr
              v-for="zalba in zalbe"
              :key="zalba.id"
              class="hover:bg-slate-50/80 transition-colors"
              :class="{ 'opacity-60': loading }"
            >
              <td class="px-3 py-3.5 whitespace-nowrap text-center">
                <button
                  type="button"
                  @click.stop="toggleActionMenu(zalba, $event)"
                  :aria-expanded="openActionMenuZalba?.id === zalba.id"
                  aria-haspopup="menu"
                  title="Акције"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors"
                  :class="{ 'bg-slate-100 text-slate-900': openActionMenuZalba?.id === zalba.id }"
                >
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                  </svg>
                </button>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap">
                <div class="text-sm font-semibold text-slate-900 tabular-nums">{{ zalba.prijemni_broj }}</div>
              </td>
              <td class="px-5 py-3.5 text-sm text-slate-600 max-w-[220px] truncate" :title="zalba.napomena || ''">
                {{ zalba.napomena || '-' }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-700">
                {{ zalba.podnosilac ? `${zalba.podnosilac.ime_podnosioca_zalbe} ${zalba.podnosilac.prezime_podnosioca_zalbe}` : '-' }}
              </td>
              <td class="px-5 py-3.5 text-sm text-slate-600 max-w-[240px] truncate" :title="zalba.podnosilac?.institucija_podnosioca_zalbe || ''">
                {{ zalba.podnosilac?.institucija_podnosioca_zalbe || '-' }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                {{ formatDate(zalba.datum_prijema_zalbe) }}
              </td>
              <td class="px-5 py-3.5 text-sm text-slate-600 max-w-[240px] truncate" :title="typeof zalba.osnov_zalbe === 'object' && zalba.osnov_zalbe !== null ? zalba.osnov_zalbe.osnov_zalbe : (zalba.osnov_zalbe || '')">
                {{
                  typeof zalba.osnov_zalbe === 'object' && zalba.osnov_zalbe !== null
                    ? zalba.osnov_zalbe.osnov_zalbe
                    : zalba.osnov_zalbe || '-'
                }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                {{ zalba.broj_resenja || '-' }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap">
                <StatusBadge :status="zalba.status_zalbe" />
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

    <!-- Action dropdown menu -->
    <teleport to="body">
      <div
        v-if="openActionMenuZalba"
        :style="actionMenuStyle"
        @click.stop
        role="menu"
        class="fixed w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-50"
      >
        <button
          type="button"
          role="menuitem"
          @click="runRowAction('details')"
          class="w-full px-3.5 py-2 text-left text-sm font-medium text-blue-700 hover:bg-blue-50 flex items-center gap-2.5 transition-colors"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
          Детаљи
        </button>
        <button
          type="button"
          role="menuitem"
          @click="runRowAction('print')"
          class="w-full px-3.5 py-2 text-left text-sm font-medium text-indigo-700 hover:bg-indigo-50 flex items-center gap-2.5 transition-colors"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
          </svg>
          Штампај досије
        </button>
        <button
          type="button"
          role="menuitem"
          @click="runRowAction('edit')"
          class="w-full px-3.5 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-100 flex items-center gap-2.5 transition-colors"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          Измени
        </button>
        <button
          type="button"
          role="menuitem"
          @click="runRowAction('copy')"
          class="w-full px-3.5 py-2 text-left text-sm font-medium text-emerald-700 hover:bg-emerald-50 flex items-center gap-2.5 transition-colors"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
          Копирај
        </button>
        <div class="my-1 border-t border-slate-100"></div>
        <button
          type="button"
          role="menuitem"
          @click="runRowAction('delete')"
          class="w-full px-3.5 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50 flex items-center gap-2.5 transition-colors"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          Обриши
        </button>
      </div>
    </teleport>

    <!-- Modal for Create/Edit -->
    <teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-5xl w-full max-h-[90vh] flex flex-col overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-200 flex-shrink-0 bg-white flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-xl font-bold text-slate-800">
              {{ modalMode === 'create' ? 'Додај нову жалбу' : 'Измени жалбу' }}
            </h3>
            <div class="flex items-center gap-2">
              <div v-if="modalMode === 'edit'" class="hidden sm:flex items-center gap-1.5 mr-2">
                <button
                  type="button"
                  @click="scrollToSection('zalba-sekcija-1')"
                  class="px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-blue-800 transition"
                >
                  1. Основни подаци
                </button>
                <button
                  type="button"
                  @click="scrollToSection('zalba-sekcija-2')"
                  class="px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-blue-800 transition"
                >
                  2. Комисија
                </button>
                <button
                  type="button"
                  @click="scrollToSection('zalba-sekcija-3')"
                  class="px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-blue-800 transition"
                >
                  3. Управни суд
                </button>
              </div>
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
          </div>

          <form @submit.prevent="submitForm" class="flex-1 min-h-0 flex flex-col">
            <div ref="modalScrollRef" class="flex-1 overflow-y-auto p-6 space-y-6">
            <!-- SEKCIJA 1: Основни подаци жалбе -->
            <div id="zalba-sekcija-1" class="bg-slate-50/80 rounded-xl p-6 border border-slate-200 border-l-4 border-l-blue-800 scroll-mt-4">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Подносилац жалбе *</label>
                  <v-select
                    v-model="form.podnosioci_zalbe"
                    :options="podnosioci"
                    :get-option-label="getPodnosilacLabel"
                    @search="searchPodnosioci"
                    placeholder="Изаберите подносиоца"
                    class="vue-select-custom"
                  >
                    <template #option="option">
                      <div class="py-0.5">
                        <div class="font-medium text-gray-900">
                          {{ option.ime_podnosioca_zalbe }} {{ option.prezime_podnosioca_zalbe }}
                        </div>
                        <div v-if="option.institucija_podnosioca_zalbe" class="text-xs text-gray-500 whitespace-normal">
                          {{ option.institucija_podnosioca_zalbe }}
                        </div>
                      </div>
                    </template>
                  </v-select>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Пријемни број *</label>
                  <input
                    v-model="form.prijemni_broj"
                    type="text"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Датум пријема жалбе *</label>
                  <VueDatePicker
                    v-model="form.datum_prijema_zalbe"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    :required="true"
                    input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Број решења</label>
                  <input
                    v-model="form.broj_resenja"
                    type="text"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Основ жалбе</label>
                  <v-select
                    v-model="form.osnov_zalbe"
                    :options="osnoviZalbe"
                    :reduce="o => o.id"
                    label="osnov_zalbe"
                    placeholder="Изаберите основ"
                    class="vue-select-custom"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Датум враћања на допуну</label>
                  <VueDatePicker
                    v-model="form.datum_vracanja_na_dopunu"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Рок за допуну</label>
                  <VueDatePicker
                    v-model="form.rok_za_dopunu"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Датум пријема допуне</label>
                  <VueDatePicker
                    v-model="form.datum_prijema_dopune"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  />
                </div>

                <div v-if="modalMode === 'edit'">
                  <label class="block text-sm font-medium text-gray-700 mb-2" title="Аутоматски се рачуна (+1 месец од датума пријема)">Датум истицања доношење</label>
                  <VueDatePicker
                    v-model="form.datum_isticanja_donosenje"
                    format="dd.MM.yyyy"
                    :enable-time-picker="false"
                    text-input
                    auto-apply
                    :disabled="true"
                    input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent bg-gray-100"
                  />
                </div>
              </div>

              <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Напомена</label>
                <textarea
                  v-model="form.napomena"
                  rows="3"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                ></textarea>
              </div>
            </div>

            <!-- EDIT MODE ONLY SECTIONS -->
            <template v-if="modalMode === 'edit'">
              <!-- SEKCIJA 2: Komisija i upravni sud -->
              <div id="zalba-sekcija-2" class="bg-slate-50/80 rounded-xl p-6 border border-slate-200 border-l-4 border-l-slate-500 scroll-mt-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум предаје комисији</label>
                    <VueDatePicker
                      v-model="form.datum_predaje_komisiji"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум решавања на ЖК</label>
                    <VueDatePicker
                      v-model="form.datum_resavanja_na_zk"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум експедиције ДС органу</label>
                    <VueDatePicker
                      v-model="form.datum_ekspedicije_ds_organu"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Известилац са жалбама</label>
                    <v-select
                      v-model="form.izvestilac_sa_zalbama"
                      :options="clanoviKomisije"
                      :reduce="c => c.id"
                      :get-option-label="c => `${c.ime} ${c.prezime}`"
                      placeholder="Изаберите известиоца"
                      class="vue-select-custom"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Комисија ЖКВ</label>
                    <v-select
                      v-model="form.komisije_zkv"
                      :options="clanoviKomisije"
                      :reduce="c => c.id"
                      :get-option-label="c => c?.ime ? `${c.ime} ${c.prezime}` : String(form.komisije_zkv || c)"
                      placeholder="Изаберите комисију"
                      class="vue-select-custom"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Типови решења</label>
                    <v-select
                      v-model="form.tipovi_resenja"
                      :options="tipoviResenja"
                      :reduce="t => t.id"
                      label="tip_resenja"
                      placeholder="Изаберите тип"
                      class="vue-select-custom"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Члан комисије 1</label>
                    <v-select
                      v-model="form.clanovi_komisije1"
                      :options="clanoviKomisije"
                      :reduce="c => c.id"
                      :get-option-label="c => `${c.ime} ${c.prezime}`"
                      placeholder="Изаберите члана"
                      class="vue-select-custom"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Члан комисије 2</label>
                    <v-select
                      v-model="form.clanovi_komisije2"
                      :options="clanoviKomisije"
                      :reduce="c => c.id"
                      :get-option-label="c => `${c.ime} ${c.prezime}`"
                      placeholder="Изаберите члана"
                      class="vue-select-custom"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Статус жалбе</label>
                    <v-select
                      v-model="form.status_zalbe"
                      :options="statusiZalbe"
                      :reduce="s => s.status_zalbe"
                      label="status_zalbe"
                      placeholder="Изаберите статус"
                      class="vue-select-custom"
                    />
                  </div>
                </div>
              </div>

              <!-- SEKCIJA 3: Tužba upućena Upravnom sudu Srbije -->
              <div id="zalba-sekcija-3" class="bg-slate-50/80 rounded-xl p-6 border border-slate-200 border-l-4 border-l-sky-700 scroll-mt-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум пријема тужбе од УС</label>
                    <VueDatePicker
                      v-model="form.datum_prijema_tuzbe_od_us"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум експедиције одговора ЖК</label>
                    <VueDatePicker
                      v-model="form.datum_ekspedicije_odgovora_zk"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум пријема одлуке УС</label>
                    <VueDatePicker
                      v-model="form.datum_prijema_odluke_us"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Тип пресуде УС</label>
                    <v-select
                      v-model="form.tipovi_presude_us"
                      :options="tipoviPresude"
                      :reduce="t => t.id"
                      label="tip_presude"
                      placeholder="Изаберите тип"
                      class="vue-select-custom"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Број одлуке УС</label>
                    <input
                      v-model="form.broj_odluke_us"
                      type="text"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум доношења одлуке УС</label>
                    <VueDatePicker
                      v-model="form.datum_donosenja_odluke_us"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Датум решења ЖК по пресуди УС</label>
                    <VueDatePicker
                      v-model="form.datum_resenja_zk_po_presudi_us"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Број решења ЖК по пресуди УС</label>
                    <input
                      v-model="form.broj_resenja_zk_po_presudi_us"
                      type="text"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Накнада</label>
                    <input
                      v-model="form.naknada"
                      type="number"
                      step="0.01"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Доставница</label>
                    <VueDatePicker
                      v-model="form.dostavnica"
                      format="dd.MM.yyyy"
                      :enable-time-picker="false"
                      text-input
                      auto-apply
                      input-class-name="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                    />
                  </div>
                </div>
              </div>
            </template>
            </div>

            <div class="flex-shrink-0 flex justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-white">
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

    <!-- Advanced Search Modal -->
    <teleport to="body">
      <div v-if="showAdvancedSearch" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
          <!-- Header -->
          <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div>
              <h3 class="text-2xl font-bold text-gray-800">Напредна претрага</h3>
              <p class="text-sm text-gray-600 mt-1">Креирајте сложене филтере за претрагу жалби</p>
            </div>
            <button @click="closeAdvancedSearch" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Body -->
          <div class="flex-1 overflow-y-auto p-6">
            <!-- Filters -->
            <div class="space-y-4">
              <div v-for="(filter, index) in advancedFilters" :key="index" class="flex items-end gap-3 p-4 bg-gray-50 rounded-lg">
                <!-- Field Selection -->
                <div class="flex-1">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Поље</label>
                  <select
                    v-model="filter.field"
                    @change="onFieldChange(index)"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent"
                  >
                    <option value="">Изаберите поље</option>
                    <option value="prijemni_broj">Пријемни број</option>
                    <option value="broj_resenja">Број решења</option>
                    <option value="podnosioci_zalbe">Подносилац жалбе</option>
                    <option value="institucija">Институција</option>
                    <option value="datum_prijema_zalbe">Датум пријема жалбе</option>
                    <option value="datum_vracanja_na_dopunu">Датум враћања на допуну</option>
                    <option value="rok_za_dopunu">Рок за допуну</option>
                    <option value="datum_prijema_dopune">Датум пријема допуне</option>
                    <option value="osnov_zalbe">Основ жалбе</option>
                    <option value="napomena">Напомена</option>
                    <option value="datum_predaje_komisiji">Датум предаје комисији</option>
                    <option value="datum_resavanja_na_zk">Датум решавања на ЖК</option>
                    <option value="datum_ekspedicije_ds_organu">Датум експедиције ДС органу</option>
                    <option value="izvestilac_sa_zalbama">Известилац са жалбама</option>
                    <option value="komisije_zkv">Комисија ЖКВ</option>
                    <option value="tipovi_resenja">Типови решења</option>
                    <option value="clanovi_komisije1">Члан комисије 1</option>
                    <option value="clanovi_komisije2">Члан комисије 2</option>
                    <option value="datum_isticanja_donosenje">Датум истицања доношење</option>
                    <option value="status_zalbe">Статус жалбе</option>
                    <option value="datum_prijema_tuzbe_od_us">Датум пријема тужбе од УС</option>
                    <option value="datum_ekspedicije_odgovora_zk">Датум експедиције одговора ЖК</option>
                    <option value="datum_prijema_odluke_us">Датум пријема одлуке УС</option>
                    <option value="tipovi_presude_us">Тип пресуде УС</option>
                    <option value="broj_odluke_us">Број одлуке УС</option>
                    <option value="datum_donosenja_odluke_us">Датум доношења одлуке УС</option>
                    <option value="datum_resenja_zk_po_presudi_us">Датум решења ЖК по пресуди УС</option>
                    <option value="broj_resenja_zk_po_presudi_us">Број решења ЖК по пресуди УС</option>
                    <option value="naknada">Накнада</option>
                    <option value="dostavnica">Доставница</option>
                  </select>
                </div>

                <!-- Оператор Selection -->
                <div class="flex-1">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Оператор</label>
                  <select
                    v-model="filter.operator"
                    :disabled="!filter.field"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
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
                <div class="flex-1" v-if="!['is_null', 'is_not_null'].includes(filter.operator)">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Вредност</label>
                  <SifarnikSelect
                    v-if="getFieldType(filter.field) === 'sifarnik'"
                    v-model="filter.value"
                    :options="getSifarnikOptions(filter.field)"
                    :reduce="getSifarnikConfig(filter.field).reduce"
                    :get-option-label="getSifarnikConfig(filter.field).label"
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:border-transparent disabled:bg-gray-100 disabled:cursor-not-allowed"
                  />
                </div>

                <!-- Second Value for "Between" -->
                <div class="flex-1" v-if="filter.operator === 'between'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">До</label>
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
                  class="px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition"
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
              class="mt-4 w-full px-4 py-3 border-2 border-dashed border-slate-300 rounded-lg text-slate-600 hover:border-blue-700 hover:text-blue-800 transition flex items-center justify-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Додај филтер
            </button>
          </div>

          <!-- Footer -->
          <div class="p-6 border-t bg-gray-50 flex items-center justify-between">
            <button
              @click="resetAdvancedFilters"
              class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition"
            >
              Ресетуј филтере
            </button>
            <div class="flex gap-3">
              <button
                @click="closeAdvancedSearch"
                class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition"
              >
                Откажи
              </button>
              <button
                @click="applyAdvancedSearch"
                class="px-6 py-2 bg-blue-800 text-white rounded-lg hover:bg-blue-900 transition"
              >
                Примени претрагу
              </button>
            </div>
          </div>
        </div>
      </div>
    </teleport>

    <!-- Details Modal -->
    <teleport to="body">
      <div v-if="showDetailsModal && selectedZalba" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full max-h-[90vh] flex flex-col overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-200 flex-shrink-0 flex justify-between items-center bg-white">
            <h3 class="text-xl font-bold text-slate-800">Детаљи жалбе</h3>
            <button @click="closeDetailsModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition" aria-label="Затвори">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="flex-1 overflow-y-auto p-6 space-y-6">
            <!-- SEKCIJA 1: Основни подаци жалбе -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
<!--              <h4 class="text-lg font-semibold text-gray-800 mb-4">Основни подаци жалбе</h4>-->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Подносилац жалбе</label>
                  <p class="text-gray-900 font-medium">
                    {{ selectedZalba.podnosilac ? `${selectedZalba.podnosilac.ime_podnosioca_zalbe} ${selectedZalba.podnosilac.prezime_podnosioca_zalbe}` : '-' }}
                  </p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Пријемни број</label>
                  <p class="text-gray-900 font-medium">{{ selectedZalba.prijemni_broj || '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум пријема жалбе</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_prijema_zalbe) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Број решења</label>
                  <p class="text-gray-900">{{ selectedZalba.broj_resenja || '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Основ жалбе</label>
                  <p class="text-gray-900">
                    {{
                      typeof selectedZalba.osnov_zalbe === 'object' && selectedZalba.osnov_zalbe !== null
                        ? selectedZalba.osnov_zalbe.osnov_zalbe
                        : selectedZalba.osnov_zalbe || '-'
                    }}
                  </p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум враћања на допуну</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_vracanja_na_dopunu) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Рок за допуну</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.rok_za_dopunu) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум пријема допуне</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_prijema_dopune) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум истицања доношење</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_isticanja_donosenje) }}</p>
                </div>
              </div>

              <div class="mt-4 bg-white p-4 rounded-lg border border-gray-200">
                <label class="block text-sm font-medium text-gray-500 mb-2">Напомена</label>
                <p class="text-gray-900 whitespace-pre-wrap">{{ selectedZalba.napomena || 'Нема напомене' }}</p>
              </div>
            </div>

            <!-- SEKCIJA 2: Komisija i upravni sud -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
<!--              <h4 class="text-lg font-semibold text-gray-800 mb-4">Komisija i upravni sud</h4>-->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум предаје комисији</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_predaje_komisiji) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум решавања на ЖК</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_resavanja_na_zk) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум експедиције ДС органу</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_ekspedicije_ds_organu) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Известилац са жалбама</label>
                  <p class="text-gray-900">{{ selectedZalba.izvestilac ? `${selectedZalba.izvestilac.ime} ${selectedZalba.izvestilac.prezime}` : '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Комисија ЖКВ</label>
                  <p class="text-gray-900">{{ selectedZalba.komisija_zkv ? `${selectedZalba.komisija_zkv.ime} ${selectedZalba.komisija_zkv.prezime}` : '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Типови решења</label>
                  <p class="text-gray-900">{{ selectedZalba.tip_resenja?.tip_resenja || '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Члан комисије 1</label>
                  <p class="text-gray-900">{{ selectedZalba.clan_komisije1 ? `${selectedZalba.clan_komisije1.ime} ${selectedZalba.clan_komisije1.prezime}` : '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Члан комисије 2</label>
                  <p class="text-gray-900">{{ selectedZalba.clan_komisije2 ? `${selectedZalba.clan_komisije2.ime} ${selectedZalba.clan_komisije2.prezime}` : '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Статус жалбе</label>
                  <StatusBadge :status="selectedZalba.status_zalbe" />
                </div>
              </div>
            </div>

            <!-- SEKCIJA 3: Tužba upućena Upravnom sudu Srbije -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
<!--              <h4 class="text-lg font-semibold text-gray-800 mb-4">Tužba upućena Upravnom sudu Srbije</h4>-->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум пријема тужбе од УС</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_prijema_tuzbe_od_us) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум експедиције одговора ЖК</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_ekspedicije_odgovora_zk) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум пријема одлуке УС</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_prijema_odluke_us) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Тип пресуде УС</label>
                  <p class="text-gray-900">{{ getTipoviPresudeUsName(selectedZalba.tipovi_presude_us) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Број одлуке УС</label>
                  <p class="text-gray-900">{{ selectedZalba.broj_odluke_us || '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум доношења одлуке УС</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_donosenja_odluke_us) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Датум решења ЖК по пресуди УС</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.datum_resenja_zk_po_presudi_us) }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Број решења ЖК по пресуди УС</label>
                  <p class="text-gray-900">{{ selectedZalba.broj_resenja_zk_po_presudi_us || '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Накнада</label>
                  <p class="text-gray-900">{{ selectedZalba.naknada || '-' }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-500 mb-1">Доставница</label>
                  <p class="text-gray-900">{{ formatDate(selectedZalba.dostavnica) }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="px-6 py-4 border-t border-slate-200 flex-shrink-0 flex items-center justify-end gap-3 bg-white">
            <button
              type="button"
              @click="printDosije(selectedZalba)"
              class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-50 transition inline-flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
              </svg>
              Штампај досије
            </button>
            <button
              @click="editFromDetails"
              class="px-5 py-2 bg-blue-800 text-white rounded-lg text-sm font-medium hover:bg-blue-900 transition"
            >
              Измени жалбу
            </button>
            <button
              @click="closeDetailsModal"
              class="px-5 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-200 transition"
            >
              Затвори
            </button>
          </div>
        </div>
      </div>
    </teleport>

    <!-- Delete Confirmation Modal -->
    <teleport to="body">
      <div v-if="showDeleteConfirm" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
          <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Потврда брисања</h3>
            <p class="text-gray-600 text-center mb-6">Да ли сте сигурни да желите да обришете ову жалбу?</p>
            <div class="flex gap-3">
              <button
                @click="cancelDelete"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200"
              >
                Откажи
              </button>
              <button
                @click="confirmDelete"
                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-200"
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
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import vSelect from 'vue-select';
import SifarnikSelect from '@/components/SifarnikSelect.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { useToastStore } from '@/stores/toast';
import 'vue-select/dist/vue-select.css';
import { useSorting } from '../composables/useSorting';

const route = useRoute();
const router = useRouter();
const toastStore = useToastStore();

const zalbe = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const showModal = ref(false);
const modalMode = ref('create');
const modalScrollRef = ref(null);
const saving = ref(false);
const isLoadingForm = ref(false);
const showAdvancedSearch = ref(false);
const advancedFilters = ref([]);
const activeAdvancedFilters = ref([]);

// Podnosilac context
const selectedPodnosilacId = ref(null);
const selectedPodnosilacData = ref(null);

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
const { sortBy, sortDirection, toggleSort, getSortParams } = useSorting((page) => fetchZalbe(page));

// Sifarnici
const podnosioci = ref([]);
const osnoviZalbe = ref([]);
const clanoviKomisije = ref([]);
const tipoviResenja = ref([]);
const statusiZalbe = ref([]);
const tipoviPresude = ref([]);
const institucije = ref([]);

// Details modal
const showDetailsModal = ref(false);
const selectedZalba = ref(null);

const form = ref({
  // Add mode fields
  podnosioci_zalbe: null,
  prijemni_broj: '',
  institucija: '',
  datum_prijema_zalbe: '',
  broj_resenja: '',
  osnov_zalbe: '',
  datum_vracanja_na_dopunu: '',
  rok_za_dopunu: '',
  datum_prijema_dopune: '',
  napomena: '',
  // Edit mode only fields
  datum_predaje_komisiji: '',
  datum_resavanja_na_zk: '',
  datum_ekspedicije_ds_organu: '',
  izvestilac_sa_zalbama: null,
  komisije_zkv: null,
  clanovi_komisije1: '',
  clanovi_komisije2: '',
  tipovi_resenja: null,
  status_zalbe: '',
  datum_isticanja_donosenje: '',
  datum_prijema_tuzbe_od_us: '',
  datum_ekspedicije_odgovora_zk: '',
  datum_prijema_odluke_us: '',
  tipovi_presude_us: null,
  broj_odluke_us: '',
  datum_donosenja_odluke_us: '',
  datum_resenja_zk_po_presudi_us: '',
  broj_resenja_zk_po_presudi_us: '',
  naknada: '',
  dostavnica: ''
});

const filteredZalbe = computed(() => {
  let result = zalbe.value;

  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    result = result.filter(z =>
      z.prijemni_broj?.toLowerCase().includes(query) ||
      z.broj_resenja?.toLowerCase().includes(query)
    );
  }

  return result;
});

const getStatusClass = (status) => {
  const classes = {
    'U obradi': 'bg-yellow-100 text-yellow-800',
    'Rešeno': 'bg-green-100 text-green-800',
    'Novo': 'bg-blue-100 text-blue-800',
    'Na dopuni': 'bg-orange-100 text-orange-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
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

// Helper function to get clan komisije name by ID (handles both int and numeric string)
const getClanKomisjeName = (id) => {
  if (!id) return '-';
  // Convert string to int if needed (database TEXT columns may contain "1", "2", etc)
  const numId = typeof id === 'string' ? parseInt(id) : id;
  const clan = clanoviKomisije.value.find(c => c.id === numId);
  // Return name if found, otherwise return the ID number (for missing sifarnik entries)
  return clan ? `${clan.ime} ${clan.prezime}` : String(numId);
};

// Helper function to get tip resenja name by ID
const getTipResenjaName = (id) => {
  if (!id) return '-';
  const tip = tipoviResenja.value.find(t => t.id === id);
  return tip ? tip.tip_resenja : '-';
};

// Helper function to get tip presude US name by ID
const getTipoviPresudeUsName = (id) => {
  if (!id) return '-';
  // Convert string to int if needed (ensure type match for comparison)
  const numId = typeof id === 'string' ? parseInt(id) : id;
  const tipPresude = tipoviPresude.value.find(t => t.id === numId);
  return tipPresude ? tipPresude.tip_presude : '-';
};

const getPodnosilacLabel = (p) => {
  if (!p || typeof p !== 'object') return String(p || '');
  const fullName = `${p.ime_podnosioca_zalbe || ''} ${p.prezime_podnosioca_zalbe || ''}`.trim();
  return p.institucija_podnosioca_zalbe
    ? `${fullName} (${p.institucija_podnosioca_zalbe})`
    : fullName;
};

const openModal = async (mode, zalba = null) => {
  // Ensure sifarnici are loaded before opening modal
  if (clanoviKomisije.value.length === 0 || tipoviResenja.value.length === 0) {
    await fetchSifarnici();
  }

  isLoadingForm.value = true;
  modalMode.value = mode;
  if (mode === 'edit' && zalba) {
    form.value = { ...zalba };

    // Store the full podnosilac object for v-select to display properly
    if (zalba.podnosilac) {
      form.value.podnosioci_zalbe = zalba.podnosilac;

      // Make sure the podnosilac is in the podnosioci array for v-select to display
      const existingPodnosilac = podnosioci.value.find(p => p.id === zalba.podnosilac.id);
      if (!existingPodnosilac) {
        podnosioci.value.unshift(zalba.podnosilac);
      }
    } else if (zalba.podnosioci_zalbe && typeof zalba.podnosioci_zalbe === 'number') {
      // If we only have an ID, we need to find the full object
      const podnosilac = podnosioci.value.find(p => p.id === zalba.podnosioci_zalbe);
      form.value.podnosioci_zalbe = podnosilac || zalba.podnosioci_zalbe;
    } else if (typeof zalba.podnosioci_zalbe === 'object') {
      form.value.podnosioci_zalbe = zalba.podnosioci_zalbe;
    }

    // Extract ID from osnov_zalbe relationship if it's an object
    if (typeof zalba.osnov_zalbe === 'object' && zalba.osnov_zalbe !== null) {
      form.value.osnov_zalbe = zalba.osnov_zalbe.id;
    } else if (typeof zalba.osnov_zalbe === 'number') {
      form.value.osnov_zalbe = zalba.osnov_zalbe;
    }

    // Convert komisija and sifarnik fields to INT (they may be stored as TEXT with numeric strings in database)
    if (zalba.komisije_zkv) {
      form.value.komisije_zkv = typeof zalba.komisije_zkv === 'string' ? parseInt(zalba.komisije_zkv) : zalba.komisije_zkv;
    }
    if (zalba.izvestilac_sa_zalbama) {
      form.value.izvestilac_sa_zalbama = typeof zalba.izvestilac_sa_zalbama === 'string' ? parseInt(zalba.izvestilac_sa_zalbama) : zalba.izvestilac_sa_zalbama;
    }
    if (zalba.clanovi_komisije1) {
      form.value.clanovi_komisije1 = typeof zalba.clanovi_komisije1 === 'string' ? parseInt(zalba.clanovi_komisije1) : zalba.clanovi_komisije1;
    }
    if (zalba.clanovi_komisije2) {
      form.value.clanovi_komisije2 = typeof zalba.clanovi_komisije2 === 'string' ? parseInt(zalba.clanovi_komisije2) : zalba.clanovi_komisije2;
    }
    if (zalba.tipovi_resenja) {
      form.value.tipovi_resenja = typeof zalba.tipovi_resenja === 'string' ? parseInt(zalba.tipovi_resenja) : zalba.tipovi_resenja;
    }
    if (zalba.tipovi_presude_us) {
      form.value.tipovi_presude_us = typeof zalba.tipovi_presude_us === 'string' ? parseInt(zalba.tipovi_presude_us) : zalba.tipovi_presude_us;
    }

    // Convert all date fields from ISO format to yyyy-MM-dd
    const dateFields = [
      'datum_prijema_zalbe', 'datum_vracanja_na_dopunu', 'rok_za_dopunu',
      'datum_prijema_dopune', 'datum_predaje_komisiji', 'datum_resavanja_na_zk',
      'datum_ekspedicije_ds_organu', 'datum_isticanja_donosenje', 'datum_prijema_tuzbe_od_us',
      'datum_ekspedicije_odgovora_zk', 'datum_prijema_odluke_us',
      'datum_donosenja_odluke_us', 'datum_resenja_zk_po_presudi_us', 'dostavnica'
    ];

    dateFields.forEach(field => {
      if (form.value[field]) {
        // Extract yyyy-MM-dd from ISO format (e.g., "2025-10-30T00:00:00.000000Z" -> "2025-10-30")
        form.value[field] = form.value[field].split('T')[0];
      }
    });
  } else {
    resetForm();
    // Pre-select podnosilac if filtering by specific podnosilac
    if (selectedPodnosilacId.value && selectedPodnosilacData.value) {
      form.value.podnosioci_zalbe = selectedPodnosilacData.value;  // Store full object
      form.value.institucija = selectedPodnosilacData.value.institucija_podnosioca_zalbe || '';

      // Make sure the podnosilac is in the podnosioci array for v-select to display
      const existingPodnosilac = podnosioci.value.find(p => p.id === selectedPodnosilacId.value);
      if (!existingPodnosilac) {
        podnosioci.value.unshift(selectedPodnosilacData.value);
      }
    }
  }
  showModal.value = true;
  await nextTick();
  isLoadingForm.value = false;
};

// Polja sekcije "Основни подаци жалбе" - jedino se ona prenose na kopiju.
// Podnosilac i osnov zalbe se vade posebno (stizu kao relacija ili kao id),
// a datum isticanja donosenje se sam preracuna iz datuma prijema.
const POLJA_OSNOVNIH_PODATAKA = [
  'prijemni_broj',
  'datum_prijema_zalbe',
  'broj_resenja',
  'datum_vracanja_na_dopunu',
  'rok_za_dopunu',
  'datum_prijema_dopune',
  'napomena',
];

const copyZalba = (zalba) => {
  modalMode.value = 'create';

  // Krece se od praznog formulara, pa se prenose samo osnovni podaci. Sve iz
  // sekcija "Комисија и решавање" i "Тужба упућена Управном суду" ostaje prazno,
  // jer se odnosi na staru zalbu.
  resetForm();

  POLJA_OSNOVNIH_PODATAKA.forEach((polje) => {
    const vrednost = zalba[polje];
    form.value[polje] = (vrednost === null || vrednost === undefined) ? '' : vrednost;
  });

  // Handle podnosilac relationship
  if (zalba.podnosilac) {
    form.value.podnosioci_zalbe = zalba.podnosilac;

    const existingPodnosilac = podnosioci.value.find(p => p.id === zalba.podnosilac.id);
    if (!existingPodnosilac) {
      podnosioci.value.unshift(zalba.podnosilac);
    }
  } else if (zalba.podnosioci_zalbe && typeof zalba.podnosioci_zalbe === 'number') {
    const podnosilac = podnosioci.value.find(p => p.id === zalba.podnosioci_zalbe);
    form.value.podnosioci_zalbe = podnosilac || zalba.podnosioci_zalbe;
  } else if (typeof zalba.podnosioci_zalbe === 'object') {
    form.value.podnosioci_zalbe = zalba.podnosioci_zalbe;
  }

  // Extract ID from osnov_zalbe relationship if it's an object
  if (typeof zalba.osnov_zalbe === 'object' && zalba.osnov_zalbe !== null) {
    form.value.osnov_zalbe = zalba.osnov_zalbe.id;
  } else if (typeof zalba.osnov_zalbe === 'number') {
    form.value.osnov_zalbe = zalba.osnov_zalbe;
  }

  // Institucija se obicno sama popuni iz podnosioca (watch), ali ako podnosilac
  // nije ucitan kao objekat, uzima se vrednost sa same zalbe.
  if (!form.value.institucija) {
    form.value.institucija = zalba.podnosilac?.institucija_podnosioca_zalbe || zalba.institucija || '';
  }

  // Datumi osnovnih podataka - skracivanje eventualnog ISO oblika na yyyy-MM-dd
  const datumskaPolja = [
    'datum_prijema_zalbe', 'datum_vracanja_na_dopunu',
    'rok_za_dopunu', 'datum_prijema_dopune',
  ];

  datumskaPolja.forEach(polje => {
    if (form.value[polje]) {
      form.value[polje] = String(form.value[polje]).split('T')[0];
    }
  });

  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  resetForm();
};

const resetForm = () => {
  form.value = {
    // Add mode fields
    podnosioci_zalbe: null,
    prijemni_broj: '',
    institucija: '',
    datum_prijema_zalbe: '',
    broj_resenja: '',
    osnov_zalbe: '',
    datum_vracanja_na_dopunu: '',
    rok_za_dopunu: '',
    datum_prijema_dopune: '',
    napomena: '',
    // Edit mode only fields
    datum_predaje_komisiji: '',
    datum_resavanja_na_zk: '',
    datum_ekspedicije_ds_organu: '',
    izvestilac_sa_zalbama: null,
    komisije_zkv: null,
    clanovi_komisije1: '',
    clanovi_komisije2: '',
    tipovi_resenja: null,
    status_zalbe: 'Нерешен',
    datum_isticanja_donosenje: '',
    datum_prijema_tuzbe_od_us: '',
    datum_ekspedicije_odgovora_zk: '',
    datum_prijema_odluke_us: '',
    tipovi_presude_us: null,
    broj_odluke_us: '',
    datum_donosenja_odluke_us: '',
    datum_resenja_zk_po_presudi_us: '',
    broj_resenja_zk_po_presudi_us: '',
    naknada: '',
    dostavnica: ''
  };
};

const resetFilters = () => {
  searchQuery.value = '';
  activeAdvancedFilters.value = [];
  advancedFilters.value = [];
  fetchZalbe(1);
};

const exportExcel = () => {
  const params = new URLSearchParams();
  if (searchQuery.value) {
    params.append('search', searchQuery.value);
  }
  if (activeAdvancedFilters.value.length > 0) {
    params.append('advanced_filters', JSON.stringify(activeAdvancedFilters.value));
  }
  if (selectedPodnosilacId.value) {
    params.append('podnosilac_id', selectedPodnosilacId.value);
  }
  const url = `${import.meta.env.VITE_API_BASE_URL || ''}/api/zalbe/export-excel?${params.toString()}`;
  window.location.href = url;
};

const exportPdf = () => {
  const params = new URLSearchParams();
  if (searchQuery.value) {
    params.append('search', searchQuery.value);
  }
  if (activeAdvancedFilters.value.length > 0) {
    params.append('advanced_filters', JSON.stringify(activeAdvancedFilters.value));
  }
  if (selectedPodnosilacId.value) {
    params.append('podnosilac_id', selectedPodnosilacId.value);
  }
  const url = `${import.meta.env.VITE_API_BASE_URL || ''}/api/zalbe/export-pdf?${params.toString()}`;
  window.open(url, '_blank');
};

const clearPodnosilacFilter = () => {
  selectedPodnosilacId.value = null;
  selectedPodnosilacData.value = null;
  router.push({ name: 'Zalbe' });
  fetchZalbe(1);
};

const loadPodnosilacData = async (podnosilacId) => {
  try {
    const response = await axios.get(`/podnosioci-zalbe/${podnosilacId}`);
    selectedPodnosilacData.value = response.data;
  } catch (error) {
    console.error('Error loading podnosilac data:', error);
    showToastNotification('Грешка при учитавању података подносиоца.', 'error');
  }
};

// Advanced Search functions
const openAdvancedSearch = async () => {
  // Ensure sifarnici are loaded so dropdown values can be picked
  if (clanoviKomisije.value.length === 0 || tipoviResenja.value.length === 0) {
    await fetchSifarnici();
  }

  // Restore previously applied filters if they exist
  if (activeAdvancedFilters.value.length > 0) {
    advancedFilters.value = JSON.parse(JSON.stringify(activeAdvancedFilters.value));
  } else {
    advancedFilters.value = [{ field: '', operator: '', value: '', value2: '' }];
  }
  showAdvancedSearch.value = true;
};

const closeAdvancedSearch = () => {
  showAdvancedSearch.value = false;
};

const addFilter = () => {
  advancedFilters.value.push({ field: '', operator: '', value: '', value2: '' });
};

const removeFilter = (index) => {
  advancedFilters.value.splice(index, 1);
};

// Fields backed by a sifarnik - value is picked from a dropdown, not typed in
const clanKomisijeConfig = {
  options: () => clanoviKomisije.value,
  reduce: c => c.id,
  label: c => (c?.ime ? `${c.ime} ${c.prezime}` : String(c ?? ''))
};

const sifarnikFields = {
  osnov_zalbe: {
    options: () => osnoviZalbe.value,
    reduce: o => o.id,
    label: o => o?.osnov_zalbe ?? String(o ?? '')
  },
  tipovi_resenja: {
    options: () => tipoviResenja.value,
    reduce: t => t.id,
    label: t => t?.tip_resenja ?? String(t ?? '')
  },
  tipovi_presude_us: {
    options: () => tipoviPresude.value,
    reduce: t => t.id,
    label: t => t?.tip_presude ?? String(t ?? '')
  },
  status_zalbe: {
    options: () => statusiZalbe.value,
    reduce: s => s.status_zalbe,
    label: s => s?.status_zalbe ?? String(s ?? '')
  },
  institucija: {
    options: () => institucije.value,
    reduce: v => v,
    label: v => String(v ?? '')
  },
  izvestilac_sa_zalbama: clanKomisijeConfig,
  komisije_zkv: clanKomisijeConfig,
  clanovi_komisije1: clanKomisijeConfig,
  clanovi_komisije2: clanKomisijeConfig
};

const getSifarnikConfig = (field) => sifarnikFields[field] || { reduce: v => v, label: v => String(v ?? '') };

const getSifarnikOptions = (field) => sifarnikFields[field] ? sifarnikFields[field].options() : [];

const fieldLabels = {
  prijemni_broj: 'Пријемни број',
  broj_resenja: 'Број решења',
  podnosioci_zalbe: 'Подносилац жалбе',
  institucija: 'Институција',
  datum_prijema_zalbe: 'Датум пријема жалбе',
  datum_vracanja_na_dopunu: 'Датум враћања на допуну',
  rok_za_dopunu: 'Рок за допуну',
  datum_prijema_dopune: 'Датум пријема допуне',
  osnov_zalbe: 'Основ жалбе',
  napomena: 'Напомена',
  datum_predaje_komisiji: 'Датум предаје комисији',
  datum_resavanja_na_zk: 'Датум решавања на ЖК',
  datum_ekspedicije_ds_organu: 'Датум експедиције ДС органу',
  izvestilac_sa_zalbama: 'Известилац са жалбама',
  komisije_zkv: 'Комисија ЖКВ',
  tipovi_resenja: 'Типови решења',
  clanovi_komisije1: 'Члан комисије 1',
  clanovi_komisije2: 'Члан комисије 2',
  datum_isticanja_donosenje: 'Датум истицања доношење',
  status_zalbe: 'Статус жалбе',
  datum_prijema_tuzbe_od_us: 'Датум пријема тужбе од УС',
  datum_ekspedicije_odgovora_zk: 'Датум експедиције одговора ЖК',
  datum_prijema_odluke_us: 'Датум пријема одлуке УС',
  tipovi_presude_us: 'Тип пресуде УС',
  broj_odluke_us: 'Број одлуке УС',
  datum_donosenja_odluke_us: 'Датум доношења одлуке УС',
  datum_resenja_zk_po_presudi_us: 'Датум решења ЖК по пресуди УС',
  broj_resenja_zk_po_presudi_us: 'Број решења ЖК по пресуди УС',
  naknada: 'Накнада',
  dostavnica: 'Доставница'
};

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

const getFieldType = (field) => {
  const dateFields = [
    'datum_prijema_zalbe',
    'datum_vracanja_na_dopunu',
    'rok_za_dopunu',
    'datum_prijema_dopune',
    'datum_predaje_komisiji',
    'datum_resavanja_na_zk',
    'datum_ekspedicije_ds_organu',
    'datum_isticanja_donosenje',
    'datum_prijema_tuzbe_od_us',
    'datum_ekspedicije_odgovora_zk',
    'datum_prijema_odluke_us',
    'datum_donosenja_odluke_us',
    'datum_resenja_zk_po_presudi_us',
    'dostavnica'
  ];
  if (dateFields.includes(field)) return 'date';
  if (sifarnikFields[field]) return 'sifarnik';
  return 'text';
};

const formatFilterValue = (field, val) => {
  if (val === null || val === undefined || val === '') return '';
  if (getFieldType(field) === 'date') {
    return formatDate(val);
  }
  if (sifarnikFields[field]) {
    const cfg = sifarnikFields[field];
    const match = cfg.options().find(opt => String(cfg.reduce(opt)) === String(val));
    return match ? cfg.label(match) : String(val);
  }
  return String(val);
};

const formatFilterChip = (filter) => {
  const label = fieldLabels[filter.field] || filter.field;
  const op = operatorLabels[filter.operator] || filter.operator;
  if (['is_null', 'is_not_null'].includes(filter.operator)) {
    return `${label}: ${op}`;
  }
  if (filter.operator === 'between') {
    return `${label}: ${formatFilterValue(filter.field, filter.value)} – ${formatFilterValue(filter.field, filter.value2)}`;
  }
  return `${label} ${op} ${formatFilterValue(filter.field, filter.value)}`;
};

const removeActiveFilter = (index) => {
  activeAdvancedFilters.value.splice(index, 1);
  fetchZalbe(1);
};

const scrollToSection = (sectionId) => {
  const container = modalScrollRef.value;
  if (!container) return;
  const el = container.querySelector(`#${sectionId}`);
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
};

const editFromDetails = () => {
  const target = selectedZalba.value;
  closeDetailsModal();
  if (target) {
    openModal('edit', target);
  }
};

// Vrednost se ne unosi dok se ne izabere operator
const valuePlaceholder = (filter) => {
  if (!filter.field) return 'Прво изаберите поље';
  if (!filter.operator) return 'Прво изаберите оператор';
  if (getFieldType(filter.field) === 'sifarnik') return 'Изаберите вредност';
  return 'Унесите вредност';
};

const onFieldChange = (index) => {
  advancedFilters.value[index].operator = '';
  advancedFilters.value[index].value = null;
  advancedFilters.value[index].value2 = null;
};

const applyAdvancedSearch = () => {
  activeAdvancedFilters.value = advancedFilters.value.filter(f => {
    if (!f.field || !f.operator) return false;
    // Operators without a value are complete on their own
    if (['is_null', 'is_not_null'].includes(f.operator)) return true;
    return f.value !== null && f.value !== undefined && f.value !== '';
  });
  showAdvancedSearch.value = false;
  fetchZalbe(1);
};

const resetAdvancedFilters = () => {
  advancedFilters.value = [{ field: '', operator: '', value: '', value2: '' }];
  activeAdvancedFilters.value = [];
};

const viewDetails = (zalba) => {
  selectedZalba.value = zalba;
  showDetailsModal.value = true;
};

const closeDetailsModal = () => {
  showDetailsModal.value = false;
  selectedZalba.value = null;
};

// Helper function to format date for backend
const formatDateForBackend = (date) => {
  if (!date || date === '') return null;

  // If it's already a string in yyyy-MM-dd format, return it
  if (typeof date === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(date)) {
    return date;
  }

  let dateObj;

  // If it's d.M.yyyy or dd.MM.yyyy (with optional trailing dot) format from VueDatePicker
  if (typeof date === 'string' && /^\d{1,2}\.\d{1,2}\.\d{4}\.?$/.test(date.trim())) {
    const [day, month, year] = date.trim().replace(/\.$/, '').split('.');
    dateObj = new Date(year, month - 1, day);
  }
  // If it's a Date object
  else if (date instanceof Date) {
    dateObj = date;
  }
  // If it's a string (ISO or other format)
  else if (typeof date === 'string') {
    dateObj = new Date(date);
  }

  // Check if valid date
  if (!dateObj || isNaN(dateObj.getTime())) {
    return null;
  }

  // Format as yyyy-MM-dd
  const year = dateObj.getFullYear();
  const month = String(dateObj.getMonth() + 1).padStart(2, '0');
  const day = String(dateObj.getDate()).padStart(2, '0');

  return `${year}-${month}-${day}`;
};

const submitForm = async () => {
  if (saving.value) return;
  saving.value = true;

  try {
    // Format all date fields to yyyy-MM-dd before sending
    const formData = { ...form.value };

    // Extract ID from podnosioci_zalbe if it's an object
    if (typeof formData.podnosioci_zalbe === 'object' && formData.podnosioci_zalbe !== null) {
      formData.podnosioci_zalbe = formData.podnosioci_zalbe.id;
    }

    // Ensure clanovi_komisije1/2 are strings or null (DB columns are TEXT)
    if (formData.clanovi_komisije1 !== null && formData.clanovi_komisije1 !== undefined && formData.clanovi_komisije1 !== '') {
      formData.clanovi_komisije1 = String(formData.clanovi_komisije1);
    } else {
      formData.clanovi_komisije1 = null;
    }
    if (formData.clanovi_komisije2 !== null && formData.clanovi_komisije2 !== undefined && formData.clanovi_komisije2 !== '') {
      formData.clanovi_komisije2 = String(formData.clanovi_komisije2);
    } else {
      formData.clanovi_komisije2 = null;
    }

    const dateFields = [
      'datum_prijema_zalbe', 'datum_vracanja_na_dopunu', 'rok_za_dopunu',
      'datum_prijema_dopune', 'datum_predaje_komisiji', 'datum_resavanja_na_zk',
      'datum_ekspedicije_ds_organu', 'datum_isticanja_donosenje',
      'datum_prijema_tuzbe_od_us', 'datum_ekspedicije_odgovora_zk',
      'datum_prijema_odluke_us', 'datum_donosenja_odluke_us',
      'datum_resenja_zk_po_presudi_us', 'dostavnica'
    ];

    dateFields.forEach(field => {
      if (formData[field]) {
        formData[field] = formatDateForBackend(formData[field]);
      }
    });

    const isCreate = modalMode.value === 'create';
    if (isCreate) {
      await axios.post('/zalbe', formData);
    } else {
      await axios.put(`/zalbe/${formData.id}`, formData);
    }
    await fetchZalbe(isCreate ? 1 : currentPage.value);
    closeModal();
    showToastNotification(isCreate ? 'Жалба успешно додата!' : 'Жалба успешно измењена!', 'success');
  } catch (error) {
    console.error('Error saving zalba:', error);

    let message = 'Грешка приликом чувања података.';
    if (error.response?.data?.errors) {
      const firstErrors = Object.values(error.response.data.errors).flat();
      if (firstErrors.length > 0) {
        message = firstErrors.join(' ');
      }
    } else if (error.response?.data?.message) {
      message = error.response.data.message;
    }

    showToastNotification(message, 'error');
  } finally {
    saving.value = false;
  }
};

const deleteZalba = (id) => {
  deleteTargetId.value = id;
  showDeleteConfirm.value = true;
};

const confirmDelete = async () => {
  try {
    await axios.delete(`/zalbe/${deleteTargetId.value}`);
    await fetchZalbe(currentPage.value);
    showDeleteConfirm.value = false;
    deleteTargetId.value = null;
    showToastNotification('Жалба успешно обрисана!', 'success');
  } catch (error) {
    console.error('Error deleting zalba:', error);
    showToastNotification('Грешка приликом брисања.', 'error');
  }
};

const cancelDelete = () => {
  showDeleteConfirm.value = false;
  deleteTargetId.value = null;
};

const showToastNotification = (message, type = 'success') => {
  toastStore.show(message, type);
};

let zalbeRequestSeq = 0;
const fetchZalbe = async (page = 1) => {
  const reqId = ++zalbeRequestSeq;
  loading.value = true;
  try {
    const params = {
      page,
      search: searchQuery.value,
      ...getSortParams()
    };

    // Add podnosilac filter if active
    if (selectedPodnosilacId.value) {
      params.podnosilac_id = selectedPodnosilacId.value;
    }

    // Add advanced filters if they exist
    if (activeAdvancedFilters.value.length > 0) {
      params.advanced_filters = activeAdvancedFilters.value;
    }

    const response = await axios.get('/zalbe', { params });
    if (reqId !== zalbeRequestSeq) return;
    zalbe.value = response.data.data;
    currentPage.value = response.data.current_page;
    lastPage.value = response.data.last_page;
    total.value = response.data.total;
    from.value = response.data.from;
    to.value = response.data.to;
  } catch (error) {
    if (reqId !== zalbeRequestSeq) return;
    console.error('Error fetching zalbe:', error);
    showToastNotification('Грешка при учитавању жалби. Молимо покушајте поново.', 'error');
  } finally {
    if (reqId === zalbeRequestSeq) {
      loading.value = false;
    }
  }
};

const goToPage = (page) => {
  if (page >= 1 && page <= lastPage.value) {
    fetchZalbe(page);
  }
};

const searchPodnosioci = async (searchQuery, loading) => {
  if (loading) {
    loading(true);
  }
  try {
    const response = await axios.get('/podnosioci-zalbe/search', {
      params: { q: searchQuery }
    });
    podnosioci.value = response.data;
  } catch (error) {
    console.error('Error searching podnosioci:', error);
    showToastNotification('Грешка при претрази подносилаца.', 'error');
  } finally {
    if (loading) {
      loading(false);
    }
  }
};

const fetchSifarnici = async () => {
  try {
    const [
      podnosioziRes,
      osnoviRes,
      clanoviRes,
      tipoviResenjaRes,
      statusiRes,
      tipoviPresudeRes,
      institucijeRes
    ] = await Promise.all([
      axios.get('/podnosioci-zalbe/search'),  // Load initial set without search
      axios.get('/sifarnik-osnov-zalbe'),
      axios.get('/sifarnik-clanovi-komisije'),
      axios.get('/sifarnik-tipovi-resenja'),
      axios.get('/sifarnik-status-zalbe'),
      axios.get('/sifarnik-tip-presude'),
      axios.get('/podnosioci-zalbe/institucije')
    ]);

    podnosioci.value = podnosioziRes.data;
    osnoviZalbe.value = osnoviRes.data;
    clanoviKomisije.value = clanoviRes.data;
    tipoviResenja.value = tipoviResenjaRes.data;
    statusiZalbe.value = statusiRes.data;
    tipoviPresude.value = tipoviPresudeRes.data;
    institucije.value = institucijeRes.data;
  } catch (error) {
    console.error('Error fetching sifarnici:', error);
    showToastNotification('Грешка при учитавању шифарника. Молимо освежите страницу.', 'error');
  }
};

// Watch search changes with debounce to reset to page 1
let searchDebounceTimer = null;
watch(searchQuery, () => {
  clearTimeout(searchDebounceTimer);
  searchDebounceTimer = setTimeout(() => {
    fetchZalbe(1);
  }, 350);
});

// Watch for route query parameter changes
watch(() => route.query.podnosilac_id, async (newPodnosilacId) => {
  if (newPodnosilacId) {
    selectedPodnosilacId.value = parseInt(newPodnosilacId);
    await loadPodnosilacData(selectedPodnosilacId.value);
    fetchZalbe(1);
  } else {
    selectedPodnosilacId.value = null;
    selectedPodnosilacData.value = null;
  }
}, { immediate: true });

// Watch podnosioci_zalbe field to auto-update institucija
watch(() => form.value.podnosioci_zalbe, (newPodnosilac) => {
  if (newPodnosilac) {
    // Check if it's an object (full podnosilac) or just an ID
    if (typeof newPodnosilac === 'object' && newPodnosilac !== null) {
      form.value.institucija = newPodnosilac.institucija_podnosioca_zalbe || '';
    } else if (typeof newPodnosilac === 'number' && podnosioci.value.length > 0) {
      const selectedPodnosilac = podnosioci.value.find(p => p.id === newPodnosilac);
      if (selectedPodnosilac) {
        form.value.institucija = selectedPodnosilac.institucija_podnosioca_zalbe || '';
      }
    }
  }
});

// Trigger 1 & 2: Auto-calculate datum_isticanja_donosenje when datum_prijema_zalbe changes
watch(() => form.value.datum_prijema_zalbe, (newDatumPrijema) => {
  if (isLoadingForm.value) return;
  if (newDatumPrijema) {
    // Parse the date
    const datumPrijema = new Date(newDatumPrijema);

    // Add 1 month
    const datumIsticanja = new Date(datumPrijema);
    datumIsticanja.setMonth(datumIsticanja.getMonth() + 1);

    // Convert back to yyyy-MM-dd format for the backend
    const year = datumIsticanja.getFullYear();
    const month = String(datumIsticanja.getMonth() + 1).padStart(2, '0');
    const day = String(datumIsticanja.getDate()).padStart(2, '0');

    form.value.datum_isticanja_donosenje = `${year}-${month}-${day}`;
  }
});

// Trigger 3: Set status to 'Упућен на допуну' when datum_vracanja_na_dopunu is set
watch(() => form.value.datum_vracanja_na_dopunu, (newDatumVracanja) => {
  if (isLoadingForm.value) return;
  if (newDatumVracanja) {
    form.value.status_zalbe = 'Упућен на допуну';
  }
});

// Trigger 4: Set status to 'Решен' when both dates are set
watch([() => form.value.datum_resavanja_na_zk, () => form.value.datum_ekspedicije_ds_organu],
  ([newDatumResavanja, newDatumEkspedicije]) => {
    if (isLoadingForm.value) return;
    if (newDatumResavanja && newDatumEkspedicije) {
      form.value.status_zalbe = 'Решен';
    }
  }
);

const openActionMenuZalba = ref(null);
const actionMenuStyle = ref({ top: '0px', left: '0px' });

const closeActionMenu = () => {
  openActionMenuZalba.value = null;
};

const toggleActionMenu = (zalba, event) => {
  if (openActionMenuZalba.value?.id === zalba.id) {
    closeActionMenu();
    return;
  }

  const rect = event.currentTarget.getBoundingClientRect();
  const menuWidth = 192; // w-48
  const menuHeight = 216;
  const openUpwards = window.innerHeight - rect.bottom < menuHeight + 12;

  const top = openUpwards
    ? Math.max(8, rect.top - menuHeight - 6)
    : rect.bottom + 6;
  const left = Math.min(
    Math.max(8, rect.left),
    window.innerWidth - menuWidth - 8
  );

  actionMenuStyle.value = {
    top: `${top}px`,
    left: `${left}px`,
  };
  openActionMenuZalba.value = zalba;
};

const printDosije = (zalba) => {
  if (!zalba?.id) return;
  const url = `${import.meta.env.VITE_API_BASE_URL || ''}/api/zalbe/${zalba.id}/dosije-pdf`;
  window.open(url, '_blank');
};

const runRowAction = (action) => {
  const zalba = openActionMenuZalba.value;
  closeActionMenu();
  if (!zalba) return;

  if (action === 'details') {
    viewDetails(zalba);
  } else if (action === 'print') {
    printDosije(zalba);
  } else if (action === 'edit') {
    openModal('edit', zalba);
  } else if (action === 'copy') {
    copyZalba(zalba);
  } else if (action === 'delete') {
    deleteZalba(zalba.id);
  }
};

const handleKeydown = (e) => {
  if (e.key !== 'Escape') return;
  if (openActionMenuZalba.value) {
    closeActionMenu();
  } else if (showDeleteConfirm.value) {
    cancelDelete();
  } else if (showDetailsModal.value) {
    closeDetailsModal();
  } else if (showAdvancedSearch.value) {
    closeAdvancedSearch();
  } else if (showModal.value) {
    closeModal();
  }
};

onMounted(() => {
  fetchZalbe();
  fetchSifarnici();
  window.addEventListener('keydown', handleKeydown);
  window.addEventListener('click', closeActionMenu);
  window.addEventListener('scroll', closeActionMenu, true);
  window.addEventListener('resize', closeActionMenu);
});

onUnmounted(() => {
  clearTimeout(searchDebounceTimer);
  window.removeEventListener('keydown', handleKeydown);
  window.removeEventListener('click', closeActionMenu);
  window.removeEventListener('scroll', closeActionMenu, true);
  window.removeEventListener('resize', closeActionMenu);
});
</script>

<style scoped>
/* Izabrana vrednost ostaje u jednom redu, visak se skracuje sa "..." */
:deep(.vue-select-custom .vs__selected-options) {
  flex-wrap: nowrap;
  overflow: hidden;
  min-width: 0;
}

:deep(.vue-select-custom .vs__selected) {
  max-width: 100%;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  display: block;
}
</style>
