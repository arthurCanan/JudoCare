<template>
  <section class="section dashboard">
    <h1 class="title has-text-primary">
      Dashboard da Academia
    </h1>

    <!-- RESUMO -->
    <div class="columns">
      <div class="column">
        <div class="card resumo-card">
          <div class="card-content has-text-centered">
            <p class="heading">Total Matrículas</p>
            <p class="title is-4">{{ resumo.total }}</p>
          </div>
        </div>
      </div>

      <div class="column">
        <div class="card resumo-card ativa">
          <div class="card-content has-text-centered">
            <p class="heading">Ativas</p>
            <p class="title is-4">{{ resumo.ativa }}</p>
          </div>
        </div>
      </div>

      <div class="column">
        <div class="card resumo-card inativa">
          <div class="card-content has-text-centered">
            <p class="heading">Inativas</p>
            <p class="title is-4">{{ resumo.inativa }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- INFORMAÇÕES DA ACADEMIA -->
    <div
      v-if="academia"
      class="academia-info"
    >
      <!-- TROQUE SOMENTE ISSO DENTRO DE .academia-topo -->

    <div class="academia-topo">
      <div>
        <p class="academia-label">
          Academia
        </p>

        <h2 class="academia-nome">
          {{ academia.nome_fantasia }}
        </h2>
      </div>

      <div class="academia-acoes">
        <span class="academia-status">
          Ativa
        </span>

        <button
          @click="pushProfile(academia.id_academia)"
          class="button editar-btn"
        >
          Editar Perfil
        </button>
      </div>
    </div>

      <div class="academia-detalhes">
        <div class="info-item">
          <span class="info-titulo">Telefone</span>
          <span class="info-texto">
            {{ academia.telefone }}
          </span>
        </div>

        <div class="info-item">
          <span class="info-titulo">Cidade</span>
          <span class="info-texto">
            {{ academia.cidade }}
          </span>
        </div>

        <div class="info-item">
          <span class="info-titulo">Endereço</span>
          <span class="info-texto">
            {{ academia.endereco }}
          </span>
        </div>

        <div class="info-item">
          <span class="info-titulo">ID da Academia</span>
          <span class="info-texto">
            #{{ academia.id_academia }}
          </span>
        </div>
      </div>
    </div>

    <!-- RECENTES -->
    <h2 class="title is-4 mt-6 has-text-primary">
      Matrículas Recentes
    </h2>

    <p v-if="loading" class="has-text-grey">
      Carregando...
    </p>

    <div v-else>
      <div
        v-for="m in matriculas"
        :key="m.id_matricula"
        class="box matricula-box"
      >
        <div class="columns is-vcentered is-mobile">
          <!-- ESQUERDA -->
          <div class="column">
            <p class="crianca-nome">
              {{ m.crianca }}
            </p>

            <p class="responsavel">
              Responsável: {{ m.responsavel }}
            </p>
          </div>

          <!-- MEIO -->
          <div class="column has-text-centered diagnostico">
            <p v-if="m.diagnostico">
              {{ m.diagnostico }}
            </p>

            <p v-else class="sem-diagnostico">
              Diagnóstico não informado
            </p>
          </div>

          <!-- DIREITA -->
          <div class="column has-text-right">
            <span
              class="tag"
              :class="m.status_matricula === 'ATIVA'
                ? 'tag-ativa'
                : 'tag-inativa'"
            >
              {{ m.status_matricula }}
            </span>

            <p class="data-matricula">
              {{ m.data_matricula }}
            </p>

            <router-link
              :to="`/details/matricula/${m.id_matricula}`"
              class="button is-small is-info mt-3"
            >
              Ver detalhes
            </router-link>
          </div>
        </div>
      </div>

      <p
        v-if="matriculas.length === 0"
        class="has-text-grey has-text-centered"
      >
        Nenhuma matrícula encontrada.
      </p>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';

import {
  getMatriculasRecentes,
  getTotalMatriculas
} from '@/api/services/MatriculaService';

import {
  getLoggedAcademia
} from '@/api/services/AcademiaService';
import { useRouter } from 'vue-router';

const router = useRouter();

const academia = ref(null);

const matriculas = ref([]);

const resumo = ref({
  total: 0,
  ativa: 0,
  inativa: 0
});

const loading = ref(true);

function pushProfile(id_academia){
  router.push(`/profile/academia/${id_academia}`);
}

onMounted(async () => {
  try {

    const responseRecentes = await getMatriculasRecentes();
    matriculas.value = responseRecentes.data;

    const responseAcademia = await getLoggedAcademia();
    academia.value = responseAcademia.data;

    const responseResumo = await getTotalMatriculas();
    resumo.value = responseResumo.data;

  } catch (e) {

    console.error('Erro ao carregar dashboard:', e);

  } finally {

    loading.value = false;

  }
});
</script>

<style scoped>
.dashboard {
  background-color: #f5f7fa;
  min-height: 100vh;
}

/* ===== RESUMO ===== */
.resumo-card {
  border-radius: 14px;
  background-color: #ffffff;
  border-left: 6px solid #0b3c5d;
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
}

.resumo-card.ativa {
  border-left-color: #3fbac2;
}

.resumo-card.inativa {
  border-left-color: #f4d35e;
}

/* ===== ACADEMIA ===== */
.academia-info {
  margin-top: 2rem;
  background: linear-gradient(135deg, #0b3c5d, #145374);
  border-radius: 18px;
  padding: 2rem;
  color: white;
  box-shadow: 0 14px 30px rgba(11, 60, 93, 0.18);
}

.academia-topo {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  flex-wrap: wrap;
  gap: 1rem;
}

.academia-label {
  font-size: 0.85rem;
  text-transform: uppercase;
  opacity: 0.8;
  letter-spacing: 1px;
}

.academia-nome {
  font-size: 2rem;
  font-weight: 700;
}

.academia-status {
  background-color: rgba(255,255,255,0.18);
  padding: 0.55rem 1rem;
  border-radius: 999px;
  font-size: 0.9rem;
  font-weight: 600;
}

.academia-detalhes {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.2rem;
}

.info-item {
  background-color: rgba(255,255,255,0.08);
  border-radius: 14px;
  padding: 1rem;
  backdrop-filter: blur(4px);
}

.info-titulo {
  display: block;
  font-size: 0.8rem;
  opacity: 0.75;
  margin-bottom: 0.4rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.info-texto {
  font-size: 1rem;
  font-weight: 600;
}

/* ===== MATRÍCULAS ===== */
.matricula-box {
  border-left: 5px solid #3fbac2;
  background-color: #ffffff;
  border-radius: 14px;
  padding: 1.25rem;
  margin-bottom: 1rem;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.25s ease;
}

.matricula-box:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12);
}

.crianca-nome {
  font-size: 1.05rem;
  font-weight: 600;
  color: #0b3c5d;
}

.responsavel {
  font-size: 0.9rem;
  color: #6b7280;
}

.diagnostico {
  font-size: 0.95rem;
  font-weight: 500;
  color: #334155;
}

.sem-diagnostico {
  color: #9ca3af;
  font-style: italic;
}

.tag-ativa {
  background-color: #3fbac2;
  color: #ffffff;
}

.tag-inativa {
  background-color: #e5e7eb;
  color: #475569;
}

.data-matricula {
  font-size: 0.8rem;
  color: #9ca3af;
  margin-top: 0.5rem;
}

.resumo-card .heading {
  color: #3c444f;
  font-weight: 600;
}

.resumo-card .title {
  color: #313742;
  font-weight: 700;
}
</style>