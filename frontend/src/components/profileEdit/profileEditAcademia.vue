<template>
  <section class="section profile-page">

    <div class="profile-header">
      <div>
        <p class="profile-label">
          Perfil da Academia
        </p>

        <h1 class="profile-title">
          Editar Informações
        </h1>
      </div>
button voltar-btn
      <button
        class="button voltar-btn"
        @click="$router.back()"
      >
        ← Voltar
      </button>
    </div>

    <div
      v-if="loading"
      class="has-text-centered mt-6"
    >
      Carregando...
    </div>

    <div
      v-else
      class="profile-card"
    >
      <div class="field">
        <label class="label">
          Nome Fantasia
        </label>

        <div class="control">
          <input
            v-model="academia.nome_fantasia"
            type="text"
            class="input custom-input"
          >
        </div>
      </div>

      <div class="field">
        <label class="label">
          Cidade
        </label>

        <div class="control">
          <input
            v-model="academia.cidade"
            type="text"
            class="input custom-input"
          >
        </div>
      </div>

      <div class="field">
        <label class="label">
          Endereço
        </label>

        <div class="control">
          <input
            v-model="academia.endereco"
            type="text"
            class="input custom-input"
          >
        </div>
      </div>

      <div class="field">
        <label class="label">
          Telefone
        </label>

        <div class="control">
          <input
            v-model="academia.telefone"
            type="text"
            class="input custom-input"
          >
        </div>
      </div>

      <div class="field">
        <label class="label">
          ID da Academia
        </label>

        <div class="control">
          <input
            :value="academia.id_academia"
            disabled
            type="text"
            class="input custom-input disabled-input"
          >
        </div>
      </div>

      <div class="buttons mt-5">
        <button
          class="button salvar-btn"
          @click="salvar"
        >
          Salvar Alterações
        </button>
      </div>
    </div>

  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';

import {
  getLoggedAcademia
} from '@/api/services/AcademiaService';

const academia = ref({
  id_academia: '',
  nome_fantasia: '',
  endereco: '',
  cidade: '',
  telefone: ''
});

const loading = ref(true);

onMounted(async () => {
  try {

    const response = await getLoggedAcademia();

    academia.value = response.data;

  } catch (e) {

    console.error('Erro ao carregar academia:', e);

  } finally {

    loading.value = false;

  }
});

function salvar() {

  console.log('Dados para salvar:', academia.value);

}
</script>

<style scoped>
.profile-page {
  min-height: 100vh;
  background-color: #f5f7fa;
}

.profile-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  flex-wrap: wrap;
  gap: 1rem;
}

.profile-label {
  text-transform: uppercase;
  font-size: 0.8rem;
  letter-spacing: 1px;
  color: #64748b;
  font-weight: 700;
}

.profile-title {
  font-size: 2rem;
  font-weight: 700;
  color: #0b3c5d;
}

.profile-card {
  background-color: white;
  padding: 2rem;
  border-radius: 18px;
  box-shadow: 0 12px 24px rgba(0,0,0,0.08);
  max-width: 800px;
}

.label {
  color: #334155;
  font-weight: 700;
}

.custom-input {
  border-radius: 12px;
  height: 48px;
  border: 1px solid #dbe2ea;
  box-shadow: none;
}

.custom-input:focus {
  border-color: #0b3c5d;
  box-shadow: 0 0 0 0.15rem rgba(11, 60, 93, 0.15);
}

.disabled-input {
  background-color: #eef2f7;
}

.salvar-btn {
  background-color: #0b3c5d;
  color: white;
  border: none;
  border-radius: 12px;
  font-weight: 700;
  padding-inline: 1.5rem;
  height: 46px;
}

.salvar-btn:hover {
  background-color: #145374;
}

.voltar-btn {
  border-radius: 10px;
  font-weight: 600;
}
</style>