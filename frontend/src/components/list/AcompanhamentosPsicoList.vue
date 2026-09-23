<script setup>
import { ref, onMounted, computed } from 'vue';

import {
    getAcompanhamentos,
    updateAcompanhamento
} from '@/api/services/AcompanhamentoService';

const loading = ref(true);

const acompanhamentos = ref([]);

const filtro = ref('');
const filtroStatus = ref('EM_ANDAMENTO');

async function carregarAcompanhamentos(){

    try{

        const response =
            await getAcompanhamentos();

        acompanhamentos.value =
            response.data;

    } catch(e){

        console.log(e);

    } finally {

        loading.value = false;
    }
}

const acompanhamentosFiltrados = computed(() => {

    return acompanhamentos.value.filter((a) => {

        const matchNome =
            !filtro.value ||
            a.nome_crianca
                ?.toLowerCase()
                .includes(
                    filtro.value.toLowerCase()
                );

        const matchStatus =
            a.status === filtroStatus.value;

        return (
            matchNome &&
            matchStatus
        );
    });
});

async function finalizar(a){

    const confirmar = confirm(
        `Deseja finalizar o acompanhamento de ${a.nome_crianca}?`
    );

    if(!confirmar){
        return;
    }

    try{

        console.log(
          a.descricao,
          a.observacoes,
          new Date()
                    .toISOString()
                    .split('T')[0],                    
        )
        
        await updateAcompanhamento(
            a.id_acompanhamento,
            {
                descricao: a.descricao,
                observacoes: a.observacoes,
                data_fim: new Date()
                    .toISOString()
                    .split('T')[0],
                status: 'CONCLUIDO'
            }
        )

        await carregarAcompanhamentos();

    } catch(e){
        console.log(e.response);
        console.log(e.response.data);

        alert(
            'Erro ao finalizar acompanhamento'
        );
    }
}

function formatarData(data){

    if(!data){
        return 'Não informada';
    }

    return new Date(data)
        .toLocaleDateString('pt-BR');
}

function getStatusClass(status){

    if(
        status === 'EM_ANDAMENTO'
    ){
        return 'status-ativo';
    }

    if(
        status === 'CONCLUIDO'
    ){
        return 'status-finalizado';
    }

    return 'status-pendente';
}

onMounted(() => {
    carregarAcompanhamentos();
});
</script>

<template>
  <section class="page-acompanhamentos">

    <!-- HEADER -->
    <div class="page-header">

      <div>

        <h1 class="page-title">
          Acompanhamentos
        </h1>

        <p class="page-subtitle">
          Gerencie os acompanhamentos dos pacientes.
        </p>

      </div>

      <router-link
        to="/register/acompanhamento"
        class="new-button"
      >
        + Novo Acompanhamento
      </router-link>

    </div>

    <!-- FILTRO -->
    <div class="filter-box">

      <input
        v-model="filtro"
        type="text"
        placeholder="Buscar criança..."
      >
      <br><br>
      <div class="status-filter">

        <select v-model="filtroStatus">

          <option value="EM_ANDAMENTO">
            Em andamento
          </option>

          <option value="CONCLUIDO">
            Concluídos
          </option>

        </select>

      </div>
    </div>

    <!-- LOADING -->
    <div
      v-if="loading"
      class="loading-state"
    >
      Carregando acompanhamentos...
    </div>

    <!-- EMPTY -->
    <div
      v-else-if="acompanhamentosFiltrados.length === 0"
      class="empty-state"
    >
      Nenhum acompanhamento encontrado.
    </div>

    <!-- LISTA -->
    <div
      v-else
      class="acompanhamentos-grid"
    >

      <div
        v-for="a in acompanhamentosFiltrados"
        :key="a.id_acompanhamento"
        class="acompanhamento-card"
      >

        <!-- TOP -->
        <div class="card-top">

          <div>

            <h2>
              {{ a.nome_crianca }}
            </h2>

            <p class="card-date">
              Iniciado em
              {{ formatarData(a.data_inicio) }}
            </p>

          </div>

          <span
            class="status-badge"
            :class="getStatusClass(a.status)"
          >
            {{ a.status }}
          </span>

        </div>

        <!-- BODY -->
        <div class="card-body">

          <div class="info-group">

            <span class="label">
              Descrição
            </span>

            <p>
              {{
                a.descricao ||
                'Sem descrição'
              }}
            </p>

          </div>

          <div class="info-group">

            <span class="label">
              Observações
            </span>

            <p>
              {{
                a.observacoes ||
                'Sem observações'
              }}
            </p>

          </div>

          <div class="dates-row">

            <div>

              <span class="label">
                Data início
              </span>

              <p>
                {{ formatarData(a.data_inicio) }}
              </p>

            </div>

            <div>

              <span class="label">
                Data fim
              </span>

              <p>
                {{
                  a.data_fim
                    ? formatarData(a.data_fim)
                    : 'Em andamento'
                }}
              </p>

              
            </div>

          </div>
          
          <router-link
            v-if="a.status == 'EM_ANDAMENTO'"
            :to="`/register/relatorio/${a.id_acompanhamento}`"
            class="details-button"
          >
            adicionar relatório
          </router-link>

          <router-link
            v-if="a.status == 'EM_ANDAMENTO'"
            :to="`/register/agenda/${a.id_acompanhamento}`"
            class="details-button"
          >
            + Nova Sessão
          </router-link>

          <button
            v-if="a.status === 'EM_ANDAMENTO'"
            class="finish-button"
            @click="finalizar(a)"
          >
            Finalizar acompanhamento
          </button>

        </div>

      </div>

    </div>

  </section>
</template>

<style scoped>

.page-acompanhamentos {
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
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.page-title {
  font-size: 2.2rem;
  font-weight: 800;
  color: #0b3c5d;
}

.page-subtitle {
  margin-top: 0.4rem;
  color: #64748b;
}

/* FILTROS */

.filter-row {
  display: flex;
  gap: 1rem;
  align-items: center;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.filter-box {
  flex: 1;
}

.filter-box input {
  width: 100%;
  max-width: 420px;
  border: 1px solid #dbe2ea;
  border-radius: 16px;
  padding: 1rem 1.2rem;
  background: white;
  font-size: 0.95rem;
  transition: 0.2s ease;
}

.filter-box input:focus {
  outline: none;
  border-color: #3fbac2;
  box-shadow: 0 0 0 4px rgba(63,186,194,0.15);
}

.filter-select {
  min-width: 220px;
  border: 1px solid #dbe2ea;
  border-radius: 16px;
  padding: 1rem 1.2rem;
  background: white;
  color: #0f172a;
  font-size: 0.95rem;
  font-weight: 600;
  transition: 0.2s ease;
}

.filter-select:focus {
  outline: none;
  border-color: #3fbac2;
  box-shadow: 0 0 0 4px rgba(63,186,194,0.15);
}

/* STATES */

.loading-state,
.empty-state {
  margin-top: 4rem;
  text-align: center;
  color: #64748b;
  font-weight: 600;
}

/* GRID */

.acompanhamentos-grid {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(360px, 1fr));
  gap: 1.5rem;
}

/* CARD */

.acompanhamento-card {
  background: white;
  border-radius: 24px;
  padding: 1.6rem;
  box-shadow: 0 10px 24px rgba(15,23,42,0.06);
  border-top: 5px solid #3fbac2;
  transition: 0.2s ease;
}

.acompanhamento-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 28px rgba(15,23,42,0.10);
}

/* TOP */

.card-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1rem;
  margin-bottom: 1.4rem;
}

.card-top h2 {
  color: #0b3c5d;
  font-size: 1.2rem;
  font-weight: 800;
}

.card-date {
  margin-top: 0.35rem;
  color: #94a3b8;
  font-size: 0.9rem;
}

/* STATUS */

.status-badge {
  padding: 0.45rem 0.8rem;
  border-radius: 999px;
  font-size: 0.78rem;
  font-weight: 700;
  white-space: nowrap;
}

.status-ativo {
  background: #dcfce7;
  color: #166534;
}

.status-finalizado {
  background: #e2e8f0;
  color: #334155;
}

.status-pendente {
  background: #fef3c7;
  color: #92400e;
}

/* BODY */

.card-body {
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
}

.info-group {
  background: #f8fafc;
  border-radius: 16px;
  padding: 1rem;
}

.label {
  display: block;
  margin-bottom: 0.5rem;
  font-size: 0.76rem;
  font-weight: 700;
  text-transform: uppercase;
  color: #64748b;
}

.info-group p {
  color: #334155;
  line-height: 1.55;
}

.dates-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.dates-row div {
  background: #f8fafc;
  border-radius: 16px;
  padding: 1rem;
}

.dates-row p {
  color: #0f172a;
  font-weight: 600;
}

/* BOTÕES */

.new-button {
  background: linear-gradient(
    135deg,
    #0b3c5d,
    #14527d
  );

  color: white;
  text-decoration: none;

  padding: 0.95rem 1.4rem;
  border-radius: 14px;

  font-weight: 700;

  transition: 0.2s ease;

  box-shadow:
    0 10px 22px rgba(11,60,93,0.18);
}

.new-button:hover {
  transform: translateY(-2px);
}

.card-actions {
  display: flex;
  flex-direction: column;
  gap: 0.8rem;
  margin-top: 1rem;
}

.details-button {
  display: inline-block;
  width: 100%;
  text-align: center;
  text-decoration: none;

  padding: 0.9rem;

  background: linear-gradient(
    135deg,
    #0b3c5d,
    #14527d
  );

  color: white;
  font-weight: 700;

  border-radius: 12px;

  transition: 0.2s ease;
}

.details-button:hover {
  transform: translateY(-2px);
}

.finish-button {
  width: 100%;
  border: none;
  cursor: pointer;

  padding: 0.9rem;

  border-radius: 12px;

  background: linear-gradient(
    135deg,
    #16a34a,
    #15803d
  );

  color: white;
  font-weight: 700;

  transition: 0.2s ease;
}

.finish-button:hover {
  transform: translateY(-2px);
}

.reopen-button {
  width: 100%;
  border: none;
  cursor: pointer;

  padding: 0.9rem;

  border-radius: 12px;

  background: linear-gradient(
    135deg,
    #2563eb,
    #1d4ed8
  );

  color: white;
  font-weight: 700;

  transition: 0.2s ease;
}

.reopen-button:hover {
  transform: translateY(-2px);
}

/* MOBILE */

@media(max-width: 768px){

  .page-acompanhamentos {
    padding: 1rem;
  }

  .page-title {
    font-size: 1.7rem;
  }

  .acompanhamentos-grid {
    grid-template-columns: 1fr;
  }

  .card-top {
    flex-direction: column;
  }

  .dates-row {
    grid-template-columns: 1fr;
  }

  .filter-row {
    flex-direction: column;
    align-items: stretch;
  }

  .filter-select {
    width: 100%;
  }
}

.status-filter {
  margin-bottom: 2rem;
}

.status-filter select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;

  min-width: 260px;

  padding: 1rem 3rem 1rem 1rem;

  border-radius: 16px;
  border: 2px solid #dbe2ea;

  background: white;

  color: #0b3c5d;
  font-size: 0.95rem;
  font-weight: 700;

  cursor: pointer;

  transition: all .2s ease;

  box-shadow:
    0 10px 24px rgba(15,23,42,0.06);

  background-image:
    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' fill='%230b3c5d' viewBox='0 0 16 16'%3E%3Cpath d='M1.5 5.5 8 12l6.5-6.5' stroke='%230b3c5d' stroke-width='2' fill='none'/%3E%3C/svg%3E");

  background-repeat: no-repeat;
  background-position: right 1rem center;
}

.status-filter select:hover {
  border-color: #3fbac2;
  transform: translateY(-1px);
}

.status-filter select:focus {
  outline: none;

  border-color: #3fbac2;

  box-shadow:
    0 0 0 4px rgba(63,186,194,0.15),
    0 10px 24px rgba(15,23,42,0.06);
}

.status-filter option {
  background: white;
  color: #0f172a;
}
</style>