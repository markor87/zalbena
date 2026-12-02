<template>
  <div>
    <!-- Header -->
    <div class="mb-5">
      <h2 class="text-2xl font-bold text-slate-800">Корисници</h2>
      <p class="text-sm text-slate-500 mt-1">Управљајте корисничким налозима и улогама</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-5">
      <div class="flex flex-wrap items-end gap-3">
        <button
          @click="openModal('add')"
          class="h-[42px] bg-blue-800 text-white px-5 rounded-lg font-medium hover:bg-blue-900 transition duration-150 flex items-center gap-2 shadow-sm"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          <span>Додај корисника</span>
        </button>
        <div class="w-full sm:w-64">
          <label class="block text-xs font-medium text-slate-600 mb-1.5">Претрага</label>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Име или имејл..."
            class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
          />
        </div>
        <div class="w-full sm:w-48">
          <label class="block text-xs font-medium text-slate-600 mb-1.5">Улога</label>
          <select
            v-model="filters.role"
            @change="fetchKorisnici(1)"
            class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
          >
            <option value="">Све улоге</option>
            <option value="admin">Администратор</option>
            <option value="user">Корисник</option>
          </select>
        </div>
        <button
          @click="resetFilters"
          class="h-[42px] px-4 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition duration-150"
        >
          Ресетуј
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Име
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Имејл
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Улога
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Датум креирања
              </th>
              <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                Акције
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-if="loading && korisnici.data.length === 0">
              <td colspan="5" class="px-6 py-12 text-center">
                <div class="inline-flex items-center gap-3 text-sm text-slate-500">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-800 border-t-transparent"></div>
                  <span>Учитавање корисника...</span>
                </div>
              </td>
            </tr>
            <tr v-else-if="!loading && korisnici.data.length === 0">
              <td colspan="5" class="px-6 py-12 text-center">
                <p class="text-sm font-medium text-slate-700">Нема пронађених корисника</p>
              </td>
            </tr>
            <tr
              v-for="korisnik in korisnici.data"
              :key="korisnik.id"
              class="hover:bg-slate-50/80 transition-colors"
              :class="{ 'opacity-60': loading }"
            >
              <td class="px-5 py-3.5 whitespace-nowrap">
                <div class="text-sm font-medium text-slate-900">{{ korisnik.name }}</div>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap">
                <div class="text-sm text-slate-600">{{ korisnik.email }}</div>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap">
                <span
                  :class="korisnik.role === 'admin'
                    ? 'bg-blue-50 text-blue-800 ring-blue-600/20'
                    : 'bg-slate-100 text-slate-700 ring-slate-600/20'"
                  class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full ring-1 ring-inset"
                >
                  {{ korisnik.role === 'admin' ? 'Администратор' : 'Корисник' }}
                </span>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600 tabular-nums">
                {{ formatDate(korisnik.created_at) }}
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap text-sm font-medium">
                <div class="flex items-center gap-3">
                  <button
                    @click="openModal('edit', korisnik)"
                    class="text-blue-700 hover:text-blue-900 transition-colors"
                  >
                    Измени
                  </button>
                  <button
                    @click="confirmDelete(korisnik)"
                    class="text-red-600 hover:text-red-800 transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                    :disabled="korisnik.id === currentUser?.id"
                    :title="korisnik.id === currentUser?.id ? 'Не можете обрисати сопствени налог' : 'Обриши корисника'"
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
          Приказано <span class="font-semibold text-slate-800">{{ korisnici.from || 0 }}-{{ korisnici.to || 0 }}</span> од
          <span class="font-semibold text-slate-800">{{ korisnici.total || 0 }}</span> укупно
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="fetchKorisnici(korisnici.current_page - 1)"
            :disabled="korisnici.current_page <= 1 || loading"
            class="px-3 py-1.5 border border-slate-300 rounded-lg text-sm font-medium bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            Претходна
          </button>
          <span class="px-3 py-1.5 text-sm text-slate-700 tabular-nums">
            Страна {{ korisnici.current_page }} од {{ korisnici.last_page }}
          </span>
          <button
            @click="fetchKorisnici(korisnici.current_page + 1)"
            :disabled="korisnici.current_page >= korisnici.last_page || loading"
            class="px-3 py-1.5 border border-slate-300 rounded-lg text-sm font-medium bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            Следећа
          </button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto">
          <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-xl font-bold text-slate-800">
              {{ modalMode === 'add' ? 'Додај новог корисника' : 'Измени корисника' }}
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

          <form @submit.prevent="saveKorisnik" class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1.5">Име *</label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
                placeholder="Унесите име и презиме"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1.5">Имејл адреса *</label>
              <input
                v-model="form.email"
                type="email"
                required
                class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
                placeholder="primer@email.com"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1.5">
                Лозинка {{ modalMode === 'edit' ? '(оставите празно да не мењате)' : '*' }}
              </label>
              <input
                v-model="form.password"
                type="password"
                :required="modalMode === 'add'"
                class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
                placeholder="••••••••"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1.5">Улога *</label>
              <select
                v-model="form.role"
                required
                class="w-full h-[42px] px-3.5 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-800/20 focus:border-blue-800 transition"
              >
                <option value="">Изаберите улогу</option>
                <option value="admin">Администратор</option>
                <option value="user">Корисник</option>
              </select>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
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
                {{ saving ? 'Чување...' : (modalMode === 'add' ? 'Додај' : 'Сачувај') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </teleport>

    <!-- Delete Confirmation Modal -->
    <teleport to="body">
      <div v-if="showDeleteModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
          <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 text-center mb-2">Потврда брисања</h3>
            <p class="text-sm text-slate-600 text-center mb-6">
              Да ли сте сигурни да желите да обришете корисника <strong>{{ korisnikToDelete?.name }}</strong>?
              Ова акција се не може поништити.
            </p>
            <div class="flex gap-3">
              <button
                @click="showDeleteModal = false"
                class="flex-1 px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
              >
                Откажи
              </button>
              <button
                @click="deleteKorisnik"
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
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useToastStore } from '@/stores/toast';
import axios from 'axios';

const authStore = useAuthStore();
const toastStore = useToastStore();
const currentUser = computed(() => authStore.user);

const loading = ref(false);
const saving = ref(false);

const korisnici = ref({
  data: [],
  current_page: 1,
  last_page: 1,
  from: 0,
  to: 0,
  total: 0
});

const filters = ref({
  search: '',
  role: ''
});

const showModal = ref(false);
const modalMode = ref('add');
const form = ref({
  name: '',
  email: '',
  password: '',
  role: ''
});

const showDeleteModal = ref(false);
const korisnikToDelete = ref(null);

let fetchSeq = 0;
const fetchKorisnici = async (page = 1) => {
  const reqId = ++fetchSeq;
  loading.value = true;
  try {
    const params = {
      page,
      search: filters.value.search || undefined,
      role: filters.value.role || undefined
    };
    const response = await axios.get('/korisnici', { params });
    if (reqId !== fetchSeq) return;
    korisnici.value = response.data;
  } catch (error) {
    if (reqId !== fetchSeq) return;
    console.error('Error fetching korisnici:', error);
    if (error.response?.status !== 403) {
      toastStore.error('Грешка при учитавању корисника.');
    }
  } finally {
    if (reqId === fetchSeq) {
      loading.value = false;
    }
  }
};

const resetFilters = () => {
  filters.value = {
    search: '',
    role: ''
  };
  fetchKorisnici(1);
};

const openModal = (mode, korisnik = null) => {
  modalMode.value = mode;
  if (mode === 'edit' && korisnik) {
    form.value = {
      id: korisnik.id,
      name: korisnik.name,
      email: korisnik.email,
      password: '',
      role: korisnik.role
    };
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
    name: '',
    email: '',
    password: '',
    role: ''
  };
};

const saveKorisnik = async () => {
  if (saving.value) return;
  saving.value = true;
  try {
    const isAdd = modalMode.value === 'add';
    if (isAdd) {
      await axios.post('/korisnici', form.value);
    } else {
      await axios.put(`/korisnici/${form.value.id}`, form.value);
    }
    closeModal();
    await fetchKorisnici(isAdd ? 1 : korisnici.value.current_page);
    toastStore.success(isAdd ? 'Корисник успешно додат!' : 'Корисник успешно измењен!');
  } catch (error) {
    console.error('Error saving korisnik:', error);
    if (error.response?.data?.errors) {
      const errors = Object.values(error.response.data.errors).flat();
      toastStore.error(errors.join(' '));
    } else {
      toastStore.error(error.response?.data?.message || 'Грешка при чувању корисника.');
    }
  } finally {
    saving.value = false;
  }
};

const confirmDelete = (korisnik) => {
  korisnikToDelete.value = korisnik;
  showDeleteModal.value = true;
};

const deleteKorisnik = async () => {
  try {
    await axios.delete(`/korisnici/${korisnikToDelete.value.id}`);
    showDeleteModal.value = false;
    korisnikToDelete.value = null;
    await fetchKorisnici(korisnici.value.current_page);
    toastStore.success('Корисник успешно обрисан!');
  } catch (error) {
    console.error('Error deleting korisnik:', error);
    showDeleteModal.value = false;
    korisnikToDelete.value = null;
    toastStore.error(error.response?.data?.message || 'Грешка при брисању корисника.');
  }
};

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('sr-RS');
};

let searchTimer = null;
watch(() => filters.value.search, () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    fetchKorisnici(1);
  }, 350);
});

const handleKeydown = (e) => {
  if (e.key !== 'Escape') return;
  if (showDeleteModal.value) {
    showDeleteModal.value = false;
  } else if (showModal.value) {
    closeModal();
  }
};

onMounted(() => {
  fetchKorisnici();
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  clearTimeout(searchTimer);
  window.removeEventListener('keydown', handleKeydown);
});
</script>
