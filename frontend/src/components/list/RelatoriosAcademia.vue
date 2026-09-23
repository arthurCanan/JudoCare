<script setup>
import { ref, onMounted } from 'vue';
import router from '@/router';

import {
  getRelatorios
} from '@/api/services/RelatoriosService';

const loading = ref(true);
const relatorios = ref([]);

const totalRelatorios = ref(0);
const ultimoRelatorio = ref(null);

async function carregarRelatorios() {
  try {

    const response =
      await getRelatorios();

    const data = response.data;

    console.log(data);

    relatorios.value = Array.isArray(data)
      ? data
      : [];

    totalRelatorios.value =
      relatorios.value.length;

    const ultimo = [...relatorios.value].sort(
      (a, b) =>
        new Date(b.data_relatorio) -
        new Date(a.data_relatorio)
    )[0];

    ultimoRelatorio.value =
      ultimo?.data_relatorio || null;

  } catch (error) {

    console.log(error.response);

  } finally {

    loading.value = false;

  }
}

function abrirRelatorio(id) {

  router.push(
    `/details/relatorioacademia/${id}`
  );

}

function formatarData(data) {

  if (!data) {

    return '-';

  }

  return new Date(data).toLocaleDateString(
    'pt-BR'
  );

}

function statusLabel(status) {

  if (!status) {

    return 'Disponível';

  }

  return (
    status.charAt(0).toUpperCase() +
    status.slice(1)
  );

}

onMounted(() => {

  carregarRelatorios();

});
</script>

<template>

<section class="relatorios-page">

  <!-- HEADER -->

  <div class="page-header">

    <div>

      <h1 class="page-title">
        Relatórios da Academia
      </h1>

      <p class="page-subtitle">
        Consulte as avaliações e relatórios emitidos
        pelos profissionais da academia.
      </p>

    </div>

  </div>

  <!-- RESUMO -->

  <div class="stats-grid">

    <div class="stat-card">

      <span class="stat-label">
        Total de Relatórios
      </span>

      <h2>
        {{ totalRelatorios }}
      </h2>

    </div>

    <div class="stat-card">

      <span class="stat-label">
        Última Avaliação
      </span>

      <h2 class="small-number">
        {{ formatarData(ultimoRelatorio) }}
      </h2>

    </div>

  </div>

  <!-- CONTAINER -->

  <div class="relatorios-container">

    <div class="container-header">

      <h2>
        Histórico de Relatórios
      </h2>

    </div>

    <div
      v-if="loading"
      class="empty-state"
    >
      Carregando relatórios...
    </div>

    <div
      v-else-if="relatorios.length === 0"
      class="empty-state"
    >
      Nenhum relatório disponível.
    </div>

    <div
      v-else
      class="relatorios-list"
    >

      <div
        v-for="relatorio in relatorios"
        :key="relatorio.id_relatorio"
        class="relatorio-card"
      >

        <!-- TOPO -->

        <div class="card-top">

          <div>

            <h3>
              {{ relatorio.titulo }}
            </h3>

            <div
              v-if="relatorio.nome_crianca"
              class="crianca-highlight"
            >
              {{ relatorio.nome_crianca }}
            </div>

            <p class="card-date">
              {{ formatarData(relatorio.data_relatorio) }}
            </p>

          </div>

          <span class="status">
            {{ statusLabel(relatorio.status) }}
          </span>

        </div>

        <!-- CORPO -->

        <div class="card-body">

          <div class="info-item">

            <span>
              Resumo
            </span>

            <strong>
              {{ relatorio.descricao }}
            </strong>

          </div>

          <div
            v-if="relatorio.nome_psicologo"
            class="info-item"
          >

            <span>
              Profissional Responsável
            </span>

            <strong>
              {{ relatorio.nome_psicologo }}
            </strong>

          </div>

        </div>

        <!-- BOTÃO -->

        <button
          class="view-button"
          @click="
            abrirRelatorio(
              relatorio.id_relatorio
            )
          "
        >
          Visualizar Relatório
        </button>

      </div>

    </div>

  </div>

</section>

</template>

<style scoped>

/* PAGE */

.relatorios-page {
  min-height: 100vh;
  padding: 2rem;
  background:
    radial-gradient(
      circle at top left,
      rgba(20, 184, 166, 0.12) 0%,
      transparent 30%
    ),
    linear-gradient(
      135deg,
      #ffffff 0%,
      #f8fbfd 100%
    );
}

/* HEADER */

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2.5rem;
  gap: 1rem;
  flex-wrap: wrap;
}

.page-title {
  font-size: 2.6rem;
  font-weight: 800;
  color: #0b3c5d;
  margin: 0;
}

.page-subtitle {
  margin-top: 0.5rem;
  color: #64748b;
  font-size: 1rem;
  line-height: 1.6;
}

/* STATS */

.stats-grid {
  display: grid;
  grid-template-columns:
    repeat(
      auto-fit,
      minmax(240px, 1fr)
    );
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: #ffffff;
  border-radius: 22px;
  padding: 1.6rem;
  box-shadow:
    0 10px 24px
    rgba(15, 23, 42, 0.06);
  border-left: 6px solid #14b8a6;
}

.stat-label {
  color: #64748b;
  font-size: 0.95rem;
}

.stat-card h2 {
  margin-top: 0.7rem;
  font-size: 2.2rem;
  color: #0b3c5d;
}

.small-number {
  font-size: 1.25rem !important;
}

/* CONTAINER */

.relatorios-container {
  background: #ffffff;
  border-radius: 28px;
  padding: 2rem;
  box-shadow:
    0 14px 34px
    rgba(15, 23, 42, 0.06);
}

.container-header {
  margin-bottom: 1.5rem;
}

.container-header h2 {
  font-size: 1.5rem;
  color: #0b3c5d;
  font-weight: 700;
}

/* LISTA */

.relatorios-list {
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
}

/* CARD */

.relatorio-card {
  background: #ffffff;
  border: 1px solid #dbeafe;
  border-radius: 22px;
  padding: 1.6rem;
  transition: all 0.25s ease;
}

.relatorio-card:hover {
  transform: translateY(-3px);

  box-shadow:
    0 12px 28px
    rgba(11, 60, 93, 0.08);
}

.card-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1rem;
}

.relatorio-card h3 {
  color: #0b3c5d;
  font-size: 1.25rem;
  font-weight: 800;
  margin-bottom: 0.4rem;
}

/* CRIANÇA */

.crianca-highlight {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;

  margin: 0.4rem 0 0.8rem;

  padding: 0.55rem 1rem;

  border-radius: 999px;

  background:
    linear-gradient(
      135deg,
      rgba(20, 184, 166, 0.12),
      rgba(20, 184, 166, 0.22)
    );

  border:
    1px solid
    rgba(20, 184, 166, 0.3);

  color: #0f766e;

  font-size: 1rem;
  font-weight: 800;

  width: fit-content;
}

.card-date {
  color: #64748b;
  font-size: 0.95rem;
}

/* BODY */

.card-body {
  margin-top: 1.2rem;
  display: flex;
  gap: 2rem;
  flex-wrap: wrap;
}

.info-item span {
  display: block;
  font-size: 0.9rem;
  color: #64748b;
  margin-bottom: 0.3rem;
}

.info-item strong {
  color: #0f172a;
  font-size: 1rem;
  font-weight: 600;
}

/* STATUS */

.status {
  padding: 0.5rem 0.9rem;

  border-radius: 999px;

  font-size: 0.8rem;
  font-weight: 700;

  white-space: nowrap;

  background: #fef3c7;
  color: #92400e;

  border: 1px solid #fde68a;
}

/* BOTÃO */

.view-button {
  margin-top: 1.2rem;

  border: none;

  background: #0b3c5d;
  color: white;

  padding: 0.85rem 1.2rem;

  border-radius: 12px;

  font-size: 0.95rem;
  font-weight: 600;

  cursor: pointer;

  transition: all 0.2s ease;
}

.view-button:hover {
  background: #14527d;
  transform: translateY(-2px);
}

/* EMPTY */

.empty-state {
  padding: 3rem 0;
  text-align: center;
  color: #94a3b8;
  font-size: 1rem;
}

/* MOBILE */

@media (max-width: 768px) {

  .relatorios-page {
    padding: 1rem;
  }

  .page-title {
    font-size: 2rem;
  }

  .relatorios-container {
    padding: 1.3rem;
  }

  .card-top {
    flex-direction: column;
  }

  .card-body {
    flex-direction: column;
    gap: 1rem;
  }

  .status {
    align-self: flex-start;
  }

  .relatorio-card {
    padding: 1.3rem;
  }

}

</style>