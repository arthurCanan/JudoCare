import { defineStore } from "pinia";

export const useFamiliaStore = defineStore("familia", {
  state: () => ({
    id_familia: localStorage.getItem('id_familia') || null
  }),

  actions: {
    setFamilia(id) {
      this.id_familia = id;
      localStorage.setItem('id_familia', id);
    },

    clearFamilia() {
      this.id_familia = null;
      localStorage.removeItem('id_familia');
    }
  }
});
