<script setup>
import { ref, onMounted } from 'vue';

import { getCriancas } from '@/api/services/CriancaService';

import {
    getAcompanhamentos,
    getAcompanhamentosRecentes
} from '@/api/services/AcompanhamentoService';

import {
    getProximasAgenda
} from '@/api/services/AgendaService';

const pacientes = ref([]);
const acompanhamentos = ref([]);
const agendas = ref([]);

const totalPacientes = ref(0);
const totalAcompanhamentos = ref(0);

const loading = ref(true);


async function carregarDashboard(){

try{

        // PACIENTES
        const responsePacientes =
            await getCriancas();

        pacientes.value = responsePacientes.data;

        totalPacientes.value =
            pacientes.value.length;

        // ACOMPANHAMENTOS
        const responseAcompanhamentos =
            await getAcompanhamentosRecentes();

        acompanhamentos.value =
            responseAcompanhamentos.data;

        totalAcompanhamentos.value =
            acompanhamentos.value.length;

        // PRÓXIMAS SESSÕES
        const responseAgenda =
            await getProximasAgenda();

        agendas.value =
            responseAgenda.data;

    } catch(e){

        console.log(e);

    } finally {

        loading.value = false;
    }
        
}

function formatarData(data){

    if(!data){
        return 'Não informada';
    }

    return new Date(data)
        .toLocaleDateString('pt-BR');
}

function formatarDataHora(data){

    if(!data){
        return 'Não informada';
    }

    return new Date(data)
        .toLocaleString('pt-BR');
}

onMounted(() => {
    carregarDashboard();
});
</script>

<template>
  <section class="dashboard-page">

    <!-- HEADER -->
    <div class="dashboard-header">

      <div>

        <h1 class="dashboard-title">
          Painel do Psicólogo
        </h1>

        <p class="dashboard-subtitle">
          Gerencie pacientes, acompanhamentos e sessões agendadas.
        </p>

      </div>

    </div>

    <!-- LOADING -->
    <div
      v-if="loading"
      class="loading-state"
    >
      Carregando dashboard...
    </div>

    <template v-else>

      <!-- CARDS -->
      <div class="cards-grid">

        <div class="dashboard-card dark-blue">

          <p class="card-label">
            Pacientes
          </p>

          <h2 class="card-value">
            {{ totalPacientes }}
          </h2>

        </div>

        <div class="dashboard-card aqua">

          <p class="card-label">
            Acompanhamentos
          </p>

          <h2 class="card-value">
            {{ totalAcompanhamentos }}
          </h2>

        </div>

        <div class="dashboard-card yellow">

          <p class="card-label">
            Próximas Sessões
          </p>

          <h2 class="card-value">
            {{ agendas.length }}
          </h2>

        </div>

      </div>

      <!-- GRID -->
      <div class="dashboard-grid">

        <!-- PACIENTES -->
        <div class="section-box">

          <div class="section-header">

            <h2>
              Pacientes Recentes
            </h2>

          </div>

          <div
            v-if="pacientes.length === 0"
            class="empty-state"
          >
            Nenhum paciente encontrado.
          </div>

          <div
            v-else
            class="patients-grid"
          >

            <div
              v-for="p in pacientes"
              :key="p.id_crianca"
              class="patient-card"
            >

              <h3>
                {{ p.nome }}
              </h3>

              <p>
                Diagnóstico:
                {{ p.diagnostico || 'Não informado' }}
              </p>

              <p>
                Nascimento:
                {{ formatarData(p.data_nascimento) }}
              </p>

            </div>

          </div>

        </div>

        <!-- ACOMPANHAMENTOS -->
        <div class="section-box">

          <div class="section-header">

            <h2>
              Últimos Acompanhamentos
            </h2>

          </div>

          <div
            v-if="acompanhamentos.length === 0"
            class="empty-state"
          >
            Nenhum acompanhamento encontrado.
          </div>

          <div
            v-else
            class="timeline"
          >

            <div
              v-for="a in acompanhamentos"
              :key="a.id_acompanhamento"
              class="timeline-item"
            >

              <div class="timeline-dot"></div>

              <div class="timeline-content">

                <h4>
                  {{ a.nome_crianca || 'Criança' }}
                </h4>

                <p>
                  {{
                    a.observacoes ||
                    'Sem observações'
                  }}
                </p>

                <span>
                  {{ formatarData(a.data_inicio) }}
                </span>

              </div>

            </div>

          </div>

        </div>

      </div>

      <!-- AGENDA -->
      <div class="section-box agenda-box">

        <div class="section-header">

          <h2>
            Próximas Sessões
          </h2>

        </div>

        <div
          v-if="agendas.length === 0"
          class="empty-state"
        >
          Nenhuma sessão agendada.
        </div>

        <div
          v-else
          class="agenda-grid"
        >

          <div
            v-for="agenda in agendas"
            :key="agenda.id_agenda"
            class="agenda-card"
          >

            <div class="agenda-top">

              <h3>
                {{ agenda.nome_crianca }}
              </h3>

              <span class="agenda-badge">
                Sessão
              </span>

            </div>

            <p class="agenda-data">
              {{ formatarDataHora(agenda.data_hora) }}
            </p>

            <p class="agenda-obs">
              {{
                agenda.observacao ||
                'Sem observações'
              }}
            </p>

          </div>

        </div>

      </div>

    </template>

  </section>
</template>

<style scoped>

.dashboard-page {
  min-height: 100vh;
  padding: 2rem;
  background:
    radial-gradient(
      circle at top left,
      rgba(63,186,194,0.10) 0%,
      transparent 30%
    ),
    #f8fbfd;
}

/* HEADER */
.dashboard-header {
  margin-bottom: 2rem;
}

.dashboard-title {
  font-size: 2.2rem;
  font-weight: 800;
  color: #0b3c5d;
}

.dashboard-subtitle {
  margin-top: 0.45rem;
  color: #64748b;
}

/* LOADING */
.loading-state {
  text-align: center;
  color: #64748b;
  margin-top: 4rem;
  font-weight: 600;
}

/* CARDS */
.cards-grid {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(220px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.dashboard-card {
  border-radius: 22px;
  padding: 1.7rem;
  box-shadow: 0 12px 24px rgba(15,23,42,0.08);
}

.dark-blue {
  background: linear-gradient(
    135deg,
    #0b3c5d,
    #14527d
  );
  color: white;
}

.aqua {
  background: linear-gradient(
    135deg,
    #3fbac2,
    #14b8a6
  );
  color: white;
}

.yellow {
  background: linear-gradient(
    135deg,
    #facc15,
    #eab308
  );
  color: #1e293b;
}

.card-label {
  font-size: 0.95rem;
  opacity: 0.92;
}

.card-value {
  margin-top: 0.6rem;
  font-size: 2.2rem;
  font-weight: 800;
}

/* GRID */
.dashboard-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  margin-bottom: 1.5rem;
}

/* BOX */
.section-box {
  background: white;
  border-radius: 24px;
  padding: 1.8rem;
  box-shadow: 0 10px 24px rgba(15,23,42,0.06);
}

.section-header {
  margin-bottom: 1.5rem;
}

.section-header h2 {
  color: #0b3c5d;
  font-size: 1.3rem;
  font-weight: 700;
}

/* EMPTY */
.empty-state {
  text-align: center;
  color: #94a3b8;
  padding: 2rem 0;
}

/* PATIENTS */
.patients-grid {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.patient-card {
  background: #f8fafc;
  border-radius: 18px;
  padding: 1.3rem;
  border-left: 5px solid #3fbac2;
}

.patient-card h3 {
  color: #0b3c5d;
  font-weight: 700;
}

.patient-card p {
  margin-top: 0.45rem;
  color: #64748b;
}

/* TIMELINE */
.timeline {
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
}

.timeline-item {
  display: flex;
  gap: 1rem;
}

.timeline-dot {
  width: 14px;
  height: 14px;
  background: #facc15;
  border-radius: 999px;
  margin-top: 0.3rem;
}

.timeline-content h4 {
  color: #0b3c5d;
  font-weight: 700;
}

.timeline-content p {
  margin-top: 0.25rem;
  color: #475569;
}

.timeline-content span {
  display: inline-block;
  margin-top: 0.45rem;
  color: #94a3b8;
  font-size: 0.85rem;
}

/* AGENDA */
.agenda-box {
  margin-top: 1rem;
}

.agenda-grid {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(260px, 1fr));
  gap: 1rem;
}

.agenda-card {
  background: #f8fafc;
  border-radius: 18px;
  padding: 1.3rem;
  border-left: 5px solid #facc15;
}

.agenda-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.agenda-top h3 {
  color: #0b3c5d;
  font-weight: 700;
}

.agenda-badge {
  background: #fef3c7;
  color: #92400e;
  padding: 0.35rem 0.7rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
}

.agenda-data {
  margin-top: 1rem;
  font-weight: 600;
  color: #334155;
}

.agenda-obs {
  margin-top: 0.6rem;
  color: #64748b;
  line-height: 1.5;
}

/* RESPONSIVO */
@media(max-width: 900px){

  .dashboard-grid {
    grid-template-columns: 1fr;
  }
}

@media(max-width: 768px){

  .dashboard-page {
    padding: 1rem;
  }

  .dashboard-title {
    font-size: 1.7rem;
  }

  .section-box {
    padding: 1.2rem;
  }
}

</style>