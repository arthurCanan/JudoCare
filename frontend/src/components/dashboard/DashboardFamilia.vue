<template>
  <section class="dashboard-page">

    <!-- HEADER -->
    <div class="dashboard-header">

      <div>
        <h1 class="dashboard-title">
          Painel da Família
        </h1>

        <p class="dashboard-subtitle">
          Acompanhe matrículas, solicitações e evolução das crianças.
        </p>
      </div>

    </div>

    <!-- CARDS -->
    <div class="cards-grid">

      <div class="dashboard-card blue">
        <p class="card-label">
          Crianças cadastradas
        </p>
        <h2 class="card-value">{{ totalCriancas }}</h2>
      </div>

      <div class="dashboard-card green">
        <p class="card-label">
          Matrículas ativas
        </p>
        <h2 class="card-value">{{ totalMatriculas }}</h2>
      </div>

      <div class="dashboard-card yellow">
        <p class="card-label">
          Solicitações pendentes
        </p>
        <h2 class="card-value">{{ totalPendentes }}</h2>
      </div>

      <div class="dashboard-card purple">
        <p class="card-label">
          Acompanhamentos
        </p>
        <h2 class="card-value">{{ totalAcompanhamentos }}</h2>
      </div>

    </div>

    <!-- CRIANÇAS -->
    <div class="section-box mt-6">

      <div class="section-header">
        <h2>Minhas Crianças</h2>
      </div>

      <div v-if="criancas.length === 0" class="empty-state">
        Nenhuma criança cadastrada.
      </div>

      <div v-else class="children-grid">

        <div
          v-for="c in criancas"
          :key="c.id_crianca"
          class="child-card"
        >

          <h3>{{ c.nome }}</h3>

          <p>Idade: {{ getIdade(c.data_nascimento) || 'Não informada' }}</p>
          <p>Diagnóstico: {{ c.diagnostico || 'Não informado' }}</p>

          <router-link
            :to="`/details/crianca/${c.id_crianca}`"
            class="button is-primary is-small mt-4"
          >
            Ver Perfil
          </router-link>

        </div>

      </div>

    </div>

    <!-- SOLICITAÇÕES -->
    <div class="section-box mt-6">

      <div class="section-header">
        <h2>Solicitações Recentes</h2>
      </div>

      <div v-if="solicitacoes.length === 0" class="empty-state">
        Nenhuma solicitação encontrada.
      </div>

      <div v-else class="solicitacoes-list">

        <div
          v-for="s in solicitacoes"
          :key="s.id_solicitacao"
          class="solicitacao-item"
        >

          <div>
            <h4>{{ s.nome_crianca }}</h4>
            <p>{{ s.nome_academia }}</p>

            <!-- 🔥 MOTIVO DA RECUSA -->
            <p
              v-if="s.motivo_recusa"
              class="has-text-danger is-size-7 mt-1"
            >
              Motivo: {{ s.motivo_recusa }}
            </p>

          </div>

          <span
            class="tag"
            :class="getStatusClass(s.status_solicitacao)"
          >
            {{ s.status_solicitacao }}
          </span>

        </div>

      </div>

    </div>

  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';

import { getCriancas } from '@/api/services/CriancaService';
import { getSolicitacoesForFamilia } from '@/api/services/SolicitacaoService';
import { getAcompanhamentos } from '@/api/services/AcompanhamentoService';

const criancas = ref([]);
const solicitacoes = ref([]);

const totalCriancas = ref(0);
const totalMatriculas = ref(0);
const totalPendentes = ref(0);
const totalAcompanhamentos = ref(0);

function getStatusClass(status){

    if(status === 'APROVADA'){
        return 'status-aprovada';
    }

    if(status === 'RECUSADA'){
        return 'status-recusada';
    }

    return 'status-pendente';
}

function getIdade(dataNascimento){

    if(!dataNascimento){
        return 'Idade não informada';
    }

    const hoje = new Date();
    const nascimento = new Date(dataNascimento);

    let idade =
        hoje.getFullYear() -
        nascimento.getFullYear();

    const mes =
        hoje.getMonth() -
        nascimento.getMonth();

    if(
        mes < 0 ||
        (
            mes === 0 &&
            hoje.getDate() < nascimento.getDate()
        )
    ){
        idade--;
    }

    return idade + ' anos';
}

async function carregarDashboard(){

    try{

        const responseCriancas = await getCriancas();
        criancas.value = responseCriancas.data;
        totalCriancas.value = criancas.value.length;

        const responseSolicitacoes = await getSolicitacoesForFamilia();
        solicitacoes.value = responseSolicitacoes.data;

        totalPendentes.value = solicitacoes.value.filter(
            s => s.status_solicitacao === 'PENDENTE'
        ).length;

        totalMatriculas.value = solicitacoes.value.filter(
            s => s.status_solicitacao === 'APROVADA'
        ).length;

        const responseAcompanhamentos = await getAcompanhamentos();
        totalAcompanhamentos.value = responseAcompanhamentos.data.length;

    } catch(e){
        console.log(e);
    }
}

onMounted(() => {
    carregarDashboard();
});
</script>

<style scoped>
/* mantém TODO o seu CSS original sem mudanças */
</style>

<style scoped>

.dashboard-page {
  min-height: 100vh;
  background:
    radial-gradient(circle at top left, rgba(63,186,194,0.12) 0%, transparent 30%),
    linear-gradient(135deg, #ffffff 0%, #f4fbfc 100%);
  padding: 2rem;
}

/* HEADER */
.dashboard-header {
  margin-bottom: 2rem;
}

.dashboard-title {
  font-size: 2.3rem;
  font-weight: 800;
  color: #0b3c5d;
}

.dashboard-subtitle {
  color: #64748b;
  margin-top: 0.5rem;
}

/* CARDS */
.cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.2rem;
}

.dashboard-card {
  padding: 1.8rem;
  border-radius: 22px;
  color: white;
  box-shadow: 0 12px 24px rgba(11,60,93,0.08);
  transition: 0.2s ease;
}

.dashboard-card:hover {
  transform: translateY(-4px);
}

.dashboard-card.blue {
  background: linear-gradient(135deg, #0b3c5d, #145277);
}

.dashboard-card.green {
  background: linear-gradient(135deg, #3fbac2, #2ea7b0);
}

.dashboard-card.yellow {
  background: linear-gradient(135deg, #facc15, #eab308);
  color: #0b3c5d;
}

.dashboard-card.purple {
  background: linear-gradient(135deg, #0b3c5d, #3fbac2);
}

.card-label {
  font-size: 0.95rem;
  opacity: 0.92;
}

.card-value {
  font-size: 2.4rem;
  font-weight: 800;
  margin-top: 0.5rem;
}

/* AÇÕES */
.actions-grid {
  margin-top: 2rem;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1rem;
}

.action-card {
  background: white;
  border-radius: 20px;
  padding: 1.6rem;
  text-decoration: none;
  border: 1px solid #dbeafe;
  box-shadow: 0 8px 18px rgba(11,60,93,0.06);
  transition: 0.25s ease;
}

.action-card:hover {
  transform: translateY(-4px);
  border-color: #3fbac2;
}

.action-card h3 {
  color: #0b3c5d;
  font-weight: 700;
  font-size: 1.1rem;
}

.action-card p {
  margin-top: 0.5rem;
  color: #64748b;
}

/* SEÇÕES */
.section-box {
  background: white;
  border-radius: 24px;
  padding: 2rem;
  border: 1px solid #e2e8f0;
  box-shadow: 0 10px 24px rgba(11,60,93,0.06);
}

.section-header {
  margin-bottom: 1.5rem;
}

.section-header h2 {
  font-size: 1.4rem;
  font-weight: 800;
  color: #0b3c5d;
}

/* CRIANÇAS */
.children-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1rem;
}

.child-card {
  background: #ffffff;
  border-radius: 18px;
  padding: 1.5rem;
  border: 1px solid #dbeafe;
  transition: 0.2s ease;
}

.child-card:hover {
  transform: translateY(-3px);
  border-color: #3fbac2;
}

.child-card h3 {
  color: #0b3c5d;
  font-weight: 700;
  font-size: 1.15rem;
}

.child-card p {
  color: #64748b;
  margin-top: 0.4rem;
}

.child-card .button {
  background: #0b3c5d;
  border: none;
  color: white;
  border-radius: 10px;
  font-weight: 600;
  transition: 0.2s ease;
}

.child-card .button:hover {
  background: #3fbac2;
}

/* SOLICITAÇÕES */
.solicitacoes-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.solicitacao-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 1rem 1.2rem;
  transition: 0.2s ease;
}

.solicitacao-item:hover {
  border-color: #3fbac2;
}

.solicitacao-item h4 {
  font-weight: 700;
  color: #0b3c5d;
}

.solicitacao-item p {
  color: #64748b;
  margin-top: 0.2rem;
}

/* TAGS */
.tag {
  font-weight: 700;
  padding: 0.55rem 0.9rem;
  border-radius: 999px;
}

.status-aprovada {
  background: #3fbac2;
  color: white;
}

.status-recusada {
  background: #dc2626;
  color: white;
}

.status-pendente {
  background: #facc15;
  color: #0b3c5d;
}

/* EMPTY */
.empty-state {
  text-align: center;
  color: #64748b;
  padding: 2rem 0;
}

/* MOBILE */
@media(max-width:768px){

  .dashboard-page {
    padding: 1rem;
  }

  .dashboard-title {
    font-size: 1.8rem;
  }

  .section-box {
    padding: 1.3rem;
  }

  .solicitacao-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
}

</style>