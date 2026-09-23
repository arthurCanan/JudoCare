<template>
  <section class="dashboard-page">

    <!-- HEADER -->
    <div class="dashboard-header">

      <div>

        <h1 class="dashboard-title">
          Acompanhamentos
        </h1>

        <p class="dashboard-subtitle">
          Veja a evolução e histórico das crianças.
        </p>

      </div>

    </div>

    <!-- CARDS -->
    <div class="cards-grid">

      <div class="dashboard-card blue-card">

        <p class="card-label">
          Total de acompanhamentos
        </p>

        <h2 class="card-value">
          {{ acompanhamentos.length }}
        </h2>

      </div>

      <div class="dashboard-card aqua-card">

        <p class="card-label">
          Último acompanhamento
        </p>

        <h2 class="card-value small">
          {{
            acompanhamentos.length > 0
              ? formatarData(
                  acompanhamentos[0].data_inicio
                )
              : '-'
          }}
        </h2>

      </div>

      <div class="dashboard-card yellow-card">

        <p class="card-label">
          Crianças acompanhadas
        </p>

        <h2 class="card-value">
          {{ totalCriancas }}
        </h2>

      </div>

    </div>

    <!-- FILTRO -->
    <!-- <div class="filter-box">

      <label>
        Filtrar por criança
      </label>

      <select v-model="filtroCrianca">

        <option value="">
          Todas
        </option>

        <option
          v-for="c in criancas"
          :key="c.id_crianca"
          :value="c.id_crianca"
        >
          {{ c.nome }}
        </option>

      </select>

    </div> -->

    <!-- LISTA -->
    <div class="timeline-container">

      <div
        v-if="loading"
        class="empty-state"
      >
        Carregando...
      </div>

      <div
        v-else-if="acompanhamentosFiltrados.length === 0"
        class="empty-state"
      >
        Nenhum acompanhamento encontrado.
      </div>

      <div
        v-else
        class="timeline"
      >

        <div
          v-for="a in acompanhamentosFiltrados"
          :key="a.id_acompanhamento"
          class="timeline-item"
        >

          <!-- BOLINHA -->
          <div class="timeline-dot"></div>

          <!-- CARD -->
          <div class="timeline-card">

            <div class="timeline-header">

              <div>

                <h3>
                  {{ a.nome_crianca }}
                </h3>

                <p class="timeline-date">
                  {{ formatarData(a.data_inicio) }}
                </p>

              </div>

              <span class="status-badge">
                Acompanhamento
              </span>

            </div>

            <div class="timeline-body">

              <div class="info-group">

                <p class="info-label">
                  Profissional
                </p>

                <p class="info-value">
                  {{ a.nome_psico || 'Não informado' }}
                </p>

              </div>

              <div class="info-group">

                <p class="info-label">
                  Observações
                </p>

                <p class="info-value observacao">
                  {{
                    a.observacoes ||
                    'Nenhuma observação registrada.'
                  }}
                </p>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </section>
</template>

<script setup>

import { ref, onMounted, computed } from 'vue';

import {
    getAcompanhamentos
} from '@/api/services/AcompanhamentoService';

import {
    getCriancas
} from '@/api/services/CriancaService';

const loading = ref(true);

const acompanhamentos = ref([]);
const criancas = ref([]);

const filtroCrianca = ref('');

const totalCriancas = computed(() => {

    const ids = new Set(
        acompanhamentos.value.map(
            a => a.id_crianca
        )
    );

    return ids.size;
});

const acompanhamentosFiltrados = computed(() => {

    if(!filtroCrianca.value){
        return acompanhamentos.value;
    }

    return acompanhamentos.value.filter(
        a =>
            a.id_crianca ==
            filtroCrianca.value
    );
});

function formatarData(data){

    if(!data){
        return '-';
    }

    return new Date(data)
        .toLocaleDateString('pt-BR');
}

onMounted(async() => {

    try{

        const responseAcompanhamentos =
            await getAcompanhamentos();

        console.log(responseAcompanhamentos.data);

        acompanhamentos.value =
            responseAcompanhamentos.data;

        const responseCriancas =
            await getCriancas();

        criancas.value =
            responseCriancas.data;

  
    } catch(e){

        console.log(e);

    } finally {

        loading.value = false;
    }
});
</script>

<style scoped>

.dashboard-page {
  min-height: 100vh;
  padding: 2rem;

  background:
    radial-gradient(circle at top left,
    rgba(63,186,194,0.15) 0%,
    transparent 25%),

    linear-gradient(
      135deg,
      #f8fbfd 0%,
      #eef7f8 100%
    );
}

/* HEADER */
.dashboard-header {
  margin-bottom: 2rem;
}

.dashboard-title {
  font-size: 2.4rem;
  font-weight: 800;
  color: #0b3c5d;
}

.dashboard-subtitle {
  margin-top: 0.5rem;
  color: #64748b;
}

/* CARDS */
.cards-grid {
  display: grid;

  grid-template-columns:
    repeat(auto-fit, minmax(240px, 1fr));

  gap: 1rem;

  margin-bottom: 2rem;
}

.dashboard-card {
  border-radius: 24px;
  padding: 1.8rem;
  color: white;

  box-shadow:
    0 12px 24px rgba(15,23,42,0.08);
}

.blue-card {
  background:
    linear-gradient(
      135deg,
      #0b3c5d,
      #14527d
    );
}

.aqua-card {
  background:
    linear-gradient(
      135deg,
      #3fbac2,
      #2fa4ac
    );
}

.yellow-card {
  background:
    linear-gradient(
      135deg,
      #facc15,
      #eab308
    );

  color: #1e293b;
}

.card-label {
  font-size: 0.92rem;
  opacity: 0.92;
}

.card-value {
  font-size: 2.2rem;
  font-weight: 800;
  margin-top: 0.6rem;
}

.card-value.small {
  font-size: 1.3rem;
}

/* FILTRO */
.filter-box {
  background: white;
  padding: 1.4rem;
  border-radius: 22px;

  margin-bottom: 2rem;

  box-shadow:
    0 10px 22px rgba(15,23,42,0.05);
}

.filter-box label {
  display: block;
  margin-bottom: 0.6rem;

  font-weight: 700;
  color: #0b3c5d;
}

.filter-box select {
  width: 100%;

  border: 1px solid #dbe2ea;

  border-radius: 14px;

  padding: 0.9rem 1rem;

  background: white;

  font-size: 0.95rem;
}

.filter-box select:focus {
  outline: none;

  border-color: #3fbac2;

  box-shadow:
    0 0 0 4px rgba(63,186,194,0.15);
}

/* TIMELINE */
.timeline {
  position: relative;
  padding-left: 2rem;
}

.timeline::before {
  content: '';

  position: absolute;

  left: 11px;
  top: 0;
  bottom: 0;

  width: 4px;

  background:
    linear-gradient(
      to bottom,
      #3fbac2,
      #0b3c5d
    );

  border-radius: 999px;
}

.timeline-item {
  position: relative;
  margin-bottom: 2rem;
}

.timeline-dot {
  position: absolute;

  left: -0.1rem;
  top: 1.4rem;

  width: 24px;
  height: 24px;

  border-radius: 50%;

  background: #facc15;

  border: 5px solid white;

  box-shadow:
    0 4px 10px rgba(0,0,0,0.1);

  z-index: 2;
}

/* CARD */
.timeline-card {
  background: white;

  margin-left: 2rem;

  border-radius: 24px;

  padding: 1.5rem;

  box-shadow:
    0 10px 24px rgba(15,23,42,0.06);

  transition: 0.2s ease;
}

.timeline-card:hover {
  transform: translateY(-2px);
}

.timeline-header {
  display: flex;

  justify-content: space-between;
  align-items: flex-start;

  gap: 1rem;

  margin-bottom: 1.2rem;
}

.timeline-header h3 {
  font-size: 1.2rem;
  font-weight: 800;
  color: #0b3c5d;
}

.timeline-date {
  color: #64748b;
  margin-top: 0.3rem;
}

.status-badge {
  background: rgba(63,186,194,0.14);

  color: #0b3c5d;

  padding: 0.5rem 0.9rem;

  border-radius: 999px;

  font-size: 0.82rem;
  font-weight: 700;
}

.timeline-body {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.info-label {
  font-size: 0.8rem;

  text-transform: uppercase;

  color: #64748b;

  margin-bottom: 0.3rem;

  font-weight: 700;
}

.info-value {
  color: #1e293b;
  line-height: 1.5;
}

.observacao {
  background: #f8fafc;

  padding: 1rem;

  border-radius: 14px;

  border-left: 4px solid #3fbac2;
}

/* EMPTY */
.empty-state {
  text-align: center;
  color: #64748b;
  padding: 3rem 0;
}

/* MOBILE */
@media(max-width:768px){

  .dashboard-page {
    padding: 1rem;
  }

  .dashboard-title {
    font-size: 2rem;
  }

  .timeline {
    padding-left: 1.3rem;
  }

  .timeline-card {
    margin-left: 1.3rem;
    padding: 1.2rem;
  }

  .timeline-header {
    flex-direction: column;
  }

  .timeline-dot {
    width: 20px;
    height: 20px;
  }
}

</style>