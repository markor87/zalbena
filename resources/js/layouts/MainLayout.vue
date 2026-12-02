<template>
  <div class="min-h-screen bg-slate-50">
    <!-- Sidebar -->
    <aside
      :class="[
        'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 shadow-sm flex flex-col transform transition-transform duration-300 ease-in-out',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <!-- Logo -->
      <div class="h-16 flex-shrink-0 flex items-center justify-between px-5 border-b border-slate-200">
        <router-link to="/" class="flex items-center space-x-3">
          <div class="w-9 h-9 bg-blue-800 rounded-lg flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <span class="text-lg font-bold tracking-tight text-slate-800">Жалбена</span>
        </router-link>
        <button
          @click="toggleSidebar"
          class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100"
          aria-label="Затвори мени"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <!-- Dashboard -->
        <router-link
          to="/"
          class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150"
          :class="$route.path === '/' ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900'"
        >
          <svg class="w-5 h-5 mr-3 flex-shrink-0" :class="$route.path === '/' ? 'text-blue-800' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
          </svg>
          <span>Почетна</span>
        </router-link>

        <!-- Podnosioci Zalbe -->
        <router-link
          to="/podnosioci-zalbe"
          class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150"
          :class="$route.path === '/podnosioci-zalbe' ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900'"
        >
          <svg class="w-5 h-5 mr-3 flex-shrink-0" :class="$route.path === '/podnosioci-zalbe' ? 'text-blue-800' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          <span>Подносиоци жалбе</span>
        </router-link>

        <!-- Zalbe -->
        <router-link
          to="/zalbe"
          class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150"
          :class="$route.path === '/zalbe' ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900'"
        >
          <svg class="w-5 h-5 mr-3 flex-shrink-0" :class="$route.path === '/zalbe' ? 'text-blue-800' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span>Жалбе</span>
        </router-link>

        <!-- Izvestaji - Dropdown -->
        <div class="pt-1">
          <button
            @click="toggleIzvestaji"
            class="w-full flex items-center justify-between px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150"
            :class="$route.path.startsWith('/izvestaji') ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900'"
          >
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-3 flex-shrink-0" :class="$route.path.startsWith('/izvestaji') ? 'text-blue-800' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span>Извештаји</span>
            </div>
            <svg
              :class="['w-4 h-4 text-slate-400 transition-transform duration-200', izvestajOpen ? 'rotate-180' : '']"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <!-- Dropdown Items -->
          <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-1"
          >
            <div v-show="izvestajOpen" class="ml-3.5 mt-1.5 space-y-0.5 border-l-2 border-slate-200 pl-3 pb-2">
              <p class="px-2.5 pt-1 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                Жалбе
              </p>
              <router-link
                v-for="item in zalbeReports"
                :key="item.to"
                :to="item.to"
                class="block px-2.5 py-2 text-[13px] leading-snug rounded-md transition-colors duration-150"
                :class="$route.path === item.to ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
              >
                {{ item.label }}
              </router-link>

              <p class="px-2.5 pt-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                Управни суд
              </p>
              <router-link
                v-for="item in sudReports"
                :key="item.to"
                :to="item.to"
                class="block px-2.5 py-2 text-[13px] leading-snug rounded-md transition-colors duration-150"
                :class="$route.path === item.to ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
              >
                {{ item.label }}
              </router-link>
            </div>
          </transition>
        </div>

        <!-- Korisnici - Direct Link (Admin only) -->
        <router-link
          v-if="isAdmin"
          to="/korisnici"
          class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150"
          :class="$route.path === '/korisnici' ? 'bg-blue-50 text-blue-900 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900'"
        >
          <svg class="w-5 h-5 mr-3 flex-shrink-0" :class="$route.path === '/korisnici' ? 'text-blue-800' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <span>Корисници</span>
        </router-link>
      </nav>
    </aside>

    <!-- Overlay for mobile -->
    <div
      v-if="sidebarOpen"
      @click="toggleSidebar"
      class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-40 lg:hidden"
    ></div>

    <!-- Main Content -->
    <div class="lg:pl-64 min-h-screen flex flex-col">
      <!-- Top Bar -->
      <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 flex items-center justify-between px-4 sm:px-6">
        <div class="flex items-center gap-3 min-w-0">
          <button
            @click="toggleSidebar"
            class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100"
            aria-label="Отвори мени"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <div class="flex items-center gap-2 min-w-0">
            <span v-if="$route.path.startsWith('/izvestaji')" class="hidden sm:inline text-sm text-slate-400">Извештаји /</span>
            <h1 class="text-base sm:text-lg font-semibold text-slate-800 truncate">{{ pageTitle }}</h1>
          </div>
        </div>

        <div class="flex items-center gap-3 flex-shrink-0">
          <!-- User Name and Avatar -->
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 bg-blue-800 rounded-full flex items-center justify-center text-white font-semibold text-xs shadow-sm">
              {{ userInitials }}
            </div>
            <div class="hidden sm:block leading-tight">
              <p class="text-sm font-medium text-slate-800">{{ userName }}</p>
              <p class="text-xs text-slate-500">{{ userRole }}</p>
            </div>
          </div>

          <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

          <!-- Logout Button -->
          <button
            @click="handleLogout"
            class="flex items-center gap-1.5 px-3 py-2 text-sm text-slate-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors duration-150"
            title="Одјави се"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span class="hidden sm:inline font-medium">Одјави се</span>
          </button>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 p-4 sm:p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const sidebarOpen = ref(false);
const izvestajOpen = ref(route.path.startsWith('/izvestaji'));

const zalbeReports = [
  { to: '/izvestaji/neresene-zalbe', label: 'Списак нерешених жалби' },
  { to: '/izvestaji/po-datumu-prijema', label: 'Евиденција жалби по датуму пријема' },
  { to: '/izvestaji/datum-ekspedicije', label: 'Датум експедиције решених жалби' },
  { to: '/izvestaji/godisnji', label: 'Годишњи извештај' },
];

const sudReports = [
  { to: '/izvestaji/tuzbe-od-us', label: 'Тужбе примљене од Управног суда Србије' },
  { to: '/izvestaji/ekspedovane-tuzbe', label: 'Експедоване тужбе' },
  { to: '/izvestaji/odluke-suda', label: 'Одлуке суда' },
  { to: '/izvestaji/upravni-sporovi-u-toku', label: 'Управни спорови у току' },
  { to: '/izvestaji/upravni-sporovi-po-godinama', label: 'Управни спорови у току по годинама' },
];

watch(() => route.path, (newPath) => {
  if (newPath.startsWith('/izvestaji')) {
    izvestajOpen.value = true;
  }
  sidebarOpen.value = false;
}, { immediate: true });

const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value;
};

const toggleIzvestaji = () => {
  izvestajOpen.value = !izvestajOpen.value;
};

const isAdmin = computed(() => authStore.user?.role === 'admin');

const userName = computed(() => authStore.user?.name || 'Корисник');

const userRole = computed(() => (authStore.user?.role === 'admin' ? 'Администратор' : 'Корисник'));

const userInitials = computed(() => {
  const name = userName.value;
  return name
    .split(' ')
    .filter(Boolean)
    .map(word => word[0])
    .join('')
    .toUpperCase()
    .substring(0, 2);
});

const pageTitle = computed(() => {
  const titles = {
    '/': 'Почетна',
    '/podnosioci-zalbe': 'Подносиоци жалбе',
    '/zalbe': 'Жалбе',
    '/korisnici': 'Корисници',
    '/izvestaji': 'Извештаји',
    '/izvestaji/neresene-zalbe': 'Списак нерешених жалби',
    '/izvestaji/po-datumu-prijema': 'Евиденција жалби по датуму пријема',
    '/izvestaji/tuzbe-od-us': 'Тужбе примљене од Управног суда Србије',
    '/izvestaji/datum-ekspedicije': 'Датум експедиције решених жалби',
    '/izvestaji/ekspedovane-tuzbe': 'Експедоване тужбе',
    '/izvestaji/odluke-suda': 'Одлуке суда',
    '/izvestaji/upravni-sporovi-u-toku': 'Управни спорови у току',
    '/izvestaji/upravni-sporovi-po-godinama': 'Управни спорови у току по годинама',
    '/izvestaji/godisnji': 'Годишњи извештај'
  };
  return titles[route.path] || 'Жалбена';
});

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};
</script>
