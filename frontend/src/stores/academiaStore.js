import { defineStore } from "pinia";

export const useAcademiaStore = defineStore("academia", {
  state: () => ({
    id_academia: localStorage.getItem('id_academia') || null
  }),

  actions: {
    setAcademia(id) {
      this.id_academia = id;
      localStorage.setItem('id_academia', id);
    },

    clearAcademia() {
      this.id_academia = null;
      localStorage.removeItem('id_academia');
    }
  }
});
