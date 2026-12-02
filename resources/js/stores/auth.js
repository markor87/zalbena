import { defineStore } from 'pinia';
import axios from 'axios';

const syncCsrfMeta = (token) => {
  if (!token) return;
  const meta = document.head.querySelector('meta[name="csrf-token"]');
  if (meta) {
    meta.setAttribute('content', token);
  }
};

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    isInitialized: false,
  }),

  getters: {
    isAuthenticated: (state) => !!state.user,
    currentUser: (state) => state.user,
  },

  actions: {
    async login(credentials) {
      try {
        const response = await axios.post('/login', credentials);
        this.user = response.data.user;
        syncCsrfMeta(response.data.csrf_token);
        return response.data;
      } catch (error) {
        throw error;
      }
    },

    async logout() {
      try {
        const response = await axios.post('/logout');
        syncCsrfMeta(response.data?.csrf_token);
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        this.user = null;
      }
    },

    async fetchUser() {
      try {
        const response = await axios.get('/user');
        this.user = response.data;
      } catch (error) {
        this.user = null;
      } finally {
        this.isInitialized = true;
      }
    },

    async initAuth() {
      await this.fetchUser();
    }
  }
});
