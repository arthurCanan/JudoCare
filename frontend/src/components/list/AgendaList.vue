<template>
  <section class="agenda-page">

    <div class="page-header">

      <div>

        <h1 class="page-title">
          Agenda do Psicólogo
        </h1>

        <p class="page-subtitle">
          Controle suas sessões e atendimentos
        </p>

      </div>

    </div>

    <!-- CARDS -->
    <div class="stats-grid">

      <div class="stat-card">

        <span class="stat-label">
          Sessões Hoje
        </span>

        <h2>
          {{ totalHoje }}
        </h2>

      </div>

      <div class="stat-card">

        <span class="stat-label">
          Agendadas
        </span>

        <h2>
          {{ totalAgendadas }}
        </h2>

      </div>

      <div class="stat-card">

        <span class="stat-label">
          Concluídas
        </span>

        <h2>
          {{ totalConcluidas }}
        </h2>

      </div>

    </div>

    <div class="agenda-container">

      <div class="agenda-header">

        <h2>
          Sessões
        </h2>

        <div class="filtro-container">

          <button
            class="filtro-btn"
            :class="{ ativo: filtroStatus === 'AGENDADO' }"
            @click="filtroStatus = 'AGENDADO'"
          >
            Em andamento
          </button>

          <button
            class="filtro-btn"
            :class="{ ativo: filtroStatus === 'CONCLUIDO' }"
            @click="filtroStatus = 'CONCLUIDO'"
          >
            Concluídas
          </button>

          <button
            class="filtro-btn"
            :class="{ ativo: filtroStatus === 'CANCELADO' }"
            @click="filtroStatus = 'CANCELADO'"
          >
            Canceladas
          </button>

        </div>

      </div>

      <div
        v-if="agendaFiltrada.length === 0"
        class="empty-state"
      >
        Nenhuma sessão encontrada.
      </div>

      <div
        v-else
        class="agenda-list"
      >

        <div
          v-for="item in agendaFiltrada"
          :key="item.id_agenda"
          class="agenda-card"
        >

          <div class="agenda-card-top">

            <div>

              <h3>
                {{ item.nome_crianca }}
              </h3>

              <p class="agenda-date">
                {{ formatarData(item.data_hora) }}
              </p>

            </div>

            <span
              class="status"
              :class="getStatusClass(item.status_agenda)"
            >
              {{ item.status_agenda }}
            </span>

          </div>

          <p class="agenda-description">
            {{ item.observacao || 'Sem observações' }}
          </p>

          <div
            v-if="
              item.status_agenda !== 'CONCLUIDO' &&
              item.status_agenda !== 'CANCELADO'
            "
            class="acoes"
          >

            <button
              class="btn-concluir"
              @click="concluirSessao(item.id_agenda)"
            >
              Concluir
            </button>

            <button
              class="btn-cancelar"
              @click="cancelarSessao(item.id_agenda)"
            >
              Cancelar
            </button>

          </div>

        </div>

      </div>

    </div>

  </section>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';

import {
    getAgenda,
    updateAgendaStatus
} from '@/api/services/AgendaService';

const agenda = ref([]);

const totalHoje = ref(0);
const totalAgendadas = ref(0);
const totalConcluidas = ref(0);

const filtroStatus = ref('AGENDADO');

async function carregarAgenda(){

    try{

        const response = await getAgenda();

        agenda.value = response.data;

        totalAgendadas.value =
            agenda.value.filter(
                a => a.status_agenda === 'AGENDADO'
            ).length;

        totalConcluidas.value =
            agenda.value.filter(
                a => a.status_agenda === 'CONCLUIDO'
            ).length;

        const hoje =
            new Date()
                .toISOString()
                .split('T')[0];

        totalHoje.value =
            agenda.value.filter(
                a => 
                  a.data_hora.startsWith(hoje)&&
                  a.status_agenda === 'AGENDADO'
            ).length;

    } catch(e){
        console.log(e.response);
        console.log(e.response.data);
    }
}

const agendaFiltrada = computed(() => {

    return agenda.value.filter(
        item =>
            item.status_agenda === filtroStatus.value
    );

});

async function concluirSessao(idAgenda){

    try{

        await updateAgendaStatus(
            idAgenda,
            'CONCLUIDO'
        );

        await carregarAgenda();

    } catch(e){

        console.log(e);
    }
}

async function cancelarSessao(idAgenda){

    try{

        await updateAgendaStatus(
            idAgenda,
            'CANCELADO'
        );

        await carregarAgenda();

    } catch(e){

        console.log(e);
    }
}

function formatarData(data){

    return new Date(data)
        .toLocaleString('pt-BR');
}

function getStatusClass(status){

    if(status === 'CONCLUIDO'){
        return 'status-concluido';
    }

    if(status === 'CANCELADO'){
        return 'status-cancelado';
    }

    return 'status-agendado';
}

onMounted(() => {
    carregarAgenda();
});
</script>

<style scoped>

.agenda-page {
  min-height: 100vh;
  padding: 2rem;
  background:
    radial-gradient(circle at top left, #d9f4f2 0%, transparent 30%),
    linear-gradient(135deg, #f8fbfd 0%, #eef7f8 100%);
}

/* HEADER */

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  gap: 1rem;
  flex-wrap: wrap;
}

.page-title {
  font-size: 2.3rem;
  font-weight: 800;
  color: #0b3c5d;
  margin: 0;
}

.page-subtitle {
  margin-top: 0.45rem;
  color: #64748b;
}

.new-button {
  border: none;
  background: linear-gradient(
    135deg,
    #0b3c5d,
    #14527d
  );
  color: white;
  padding: 1rem 1.5rem;
  border-radius: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.2s ease;
  box-shadow: 0 10px 24px rgba(11,60,93,0.18);
}

.new-button:hover {
  transform: translateY(-2px);
}

/* STATS */

.stats-grid {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(220px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: white;
  border-radius: 22px;
  padding: 1.5rem;
  box-shadow: 0 10px 24px rgba(15,23,42,0.06);
  border-left: 6px solid #14b8a6;
}

.stat-label {
  color: #64748b;
  font-size: 0.92rem;
}

.stat-card h2 {
  margin-top: 0.7rem;
  font-size: 2rem;
  color: #0b3c5d;
}

/* CONTAINER */

.agenda-container {
  background: white;
  border-radius: 28px;
  padding: 2rem;
  box-shadow: 0 14px 34px rgba(15,23,42,0.06);
}

.agenda-header {
  margin-bottom: 1.5rem;
}

.agenda-header h2 {
  font-size: 1.35rem;
  color: #0b3c5d;
  font-weight: 700;
}

/* LISTA */

.agenda-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

/* CARD */

.agenda-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 1.3rem;
  transition: 0.2s ease;
}

.agenda-card:hover {
  transform: translateY(-2px);
}

.agenda-card-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1rem;
}

.agenda-card h3 {
  color: #0f172a;
  font-size: 1.05rem;
  font-weight: 700;
  margin-bottom: 0.35rem;
}

.agenda-date {
  color: #64748b;
  font-size: 0.9rem;
}

.agenda-description {
  margin-top: 1rem;
  color: #475569;
  line-height: 1.5;
}

/* STATUS */

.status {
  padding: 0.45rem 0.8rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
  white-space: nowrap;
}

.status-agendado {
  background: #dbeafe;
  color: #1d4ed8;
}

.status-concluido {
  background: #dcfce7;
  color: #166534;
}

.status-cancelado {
  background: #fee2e2;
  color: #b91c1c;
}

/* EMPTY */

.empty-state {
  padding: 3rem 0;
  text-align: center;
  color: #94a3b8;
}

/* MOBILE */

@media(max-width:768px){

  .agenda-page {
    padding: 1rem;
  }

  .page-title {
    font-size: 1.8rem;
  }

  .agenda-container {
    padding: 1.3rem;
  }

  .agenda-card-top {
    flex-direction: column;
  }

  .new-button {
    width: 100%;
  }
}

.filtro-container{
  display:flex;
  gap:1rem;
  margin-top:1rem;
  flex-wrap:wrap;
}

.filtro-btn{
  border:none;
  padding:0.8rem 1.2rem;
  border-radius:12px;
  cursor:pointer;
  font-weight:700;
  background:#e2e8f0;
  color:#334155;
  transition:.2s;
}

.filtro-btn:hover{
  transform:translateY(-2px);
}

.filtro-btn.ativo{
  background:#0b3c5d;
  color:white;
}

.acoes{
  display:flex;
  gap:1rem;
  margin-top:1rem;
}

.btn-concluir{
  border:none;
  background:#16a34a;
  color:white;
  padding:.8rem 1rem;
  border-radius:10px;
  cursor:pointer;
  font-weight:700;
}

.btn-cancelar{
  border:none;
  background:#dc2626;
  color:white;
  padding:.8rem 1rem;
  border-radius:10px;
  cursor:pointer;
  font-weight:700;
}

.btn-concluir:hover,
.btn-cancelar:hover{
  opacity:.9;
  transform:translateY(-1px);
}

</style>