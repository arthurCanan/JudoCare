import { defineStore } from "pinia";

export const usePsicologoStore = defineStore("psicologo", {
  state: () => ({
    id_psicologo: localStorage.getItem('id_psicologo') || null
  }),

  actions: {
    setPsicologo(id) {
      this.id_psicologo = id;
      localStorage.setItem('id_psicologo', id);
    },

    clearPsicologo() {
      this.id_psicologo = null;
      localStorage.removeItem('id_psicologo');
    }
  }
});
