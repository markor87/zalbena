import { defineStore } from 'pinia';

let nextId = 1;

export const useToastStore = defineStore('toast', {
  state: () => ({
    items: [],
  }),

  actions: {
    show(message, type = 'success', duration = 3500) {
      const id = nextId++;
      this.items.push({ id, message, type });

      if (duration > 0) {
        setTimeout(() => {
          this.remove(id);
        }, duration);
      }

      return id;
    },

    success(message, duration = 3500) {
      return this.show(message, 'success', duration);
    },

    error(message, duration = 4500) {
      return this.show(message, 'error', duration);
    },

    warning(message, duration = 4000) {
      return this.show(message, 'warning', duration);
    },

    info(message, duration = 3500) {
      return this.show(message, 'info', duration);
    },

    remove(id) {
      const idx = this.items.findIndex((item) => item.id === id);
      if (idx !== -1) {
        this.items.splice(idx, 1);
      }
    },
  },
});
