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
        const response = await getRelatorios();

        const data = response.data;

        relatorios.value = Array.isArray(data) ? data : [];

        totalRelatorios.value = relatorios.value.length;

        const ultimo = [...relatorios.value].sort(
            (a, b) =>
                new Date(b.data_relatorio) - new Date(a.data_relatorio)
        )[0];

        ultimoRelatorio.value = ultimo?.data_relatorio || null;

    } catch (e) {
        console.log(e);
    } finally {
        loading.value = false;
    }
}

function abrirRelatorio(id){
    router.push(`/details/relatorio/${id}`);
}

function formatarData(data){
    if(!data){
        return '-';
    }

    return new Date(data).toLocaleDateString('pt-BR');
}

function statusLabel(status){
    if(!status) return 'Rascunho';
    return status.charAt(0).toUpperCase() + status.slice(1);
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
                Relatórios
            </h1>

            <p class="page-subtitle">
                Histórico completo de avaliações.
            </p>

        </div>

    </div>

    <!-- CARDS -->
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
                Último Relatório
            </span>

            <h2 class="small-number">
                {{
                    formatarData(
                        ultimoRelatorio
                    )
                }}
            </h2>

        </div>

    </div>

    <!-- CONTAINER -->
    <div class="relatorios-container">

        <div class="container-header">

            <h2>
                Relatórios Registrados
            </h2>

        </div>

        <div
            v-if="loading"
            class="empty-state"
        >
            Carregando relatórios...
        </div>

        <div
            v-else-if="
                relatorios.length === 0
            "
            class="empty-state"
        >
            Nenhum relatório encontrado.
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

                <div class="card-top">

                    <div>

                        <h3>
                            {{
                                relatorio.titulo
                            }}
                        </h3>

                        <p class="card-date">
                            {{
                                formatarData(
                                    relatorio.data_relatorio
                                )
                            }}
                        </p>

                    </div>

                    <span class="status">
                        {{
                            statusLabel(
                                relatorio.status
                            )
                        }}
                    </span>

                </div>

                <div class="card-body">

                    <div class="info-item">
                        <span>
                            Descrição
                        </span>

                        <strong>
                            {{
                                relatorio.descricao
                            }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>
                            Acompanhamento
                        </span>

                        <strong>
                            #{{ relatorio.id_acompanhamento }}
                        </strong>
                    </div>

                </div>

                <button
                    class="view-button"
                    @click="
                      abrirRelatorio(
                        relatorio.id_relatorio
                      )
                    "
                >
                    Ver Relatório
                </button>

            </div>

        </div>

    </div>

</section>

</template>

<style scoped>
.relatorios-page {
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
  background: linear-gradient(135deg, #0b3c5d, #14527d);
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
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

.small-number {
  font-size: 1.2rem;
}

/* CONTAINER */

.relatorios-container {
  background: white;
  border-radius: 28px;
  padding: 2rem;
  box-shadow: 0 14px 34px rgba(15,23,42,0.06);
}

.container-header {
  margin-bottom: 1.5rem;
}

.container-header h2 {
  font-size: 1.35rem;
  color: #0b3c5d;
  font-weight: 700;
}

/* LISTA */

.relatorios-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

/* CARD */

.relatorio-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 1.3rem;
  transition: 0.2s ease;
}

.relatorio-card:hover {
  transform: translateY(-2px);
}

.card-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1rem;
}

.relatorio-card h3 {
  color: #0f172a;
  font-size: 1.05rem;
  font-weight: 700;
  margin-bottom: 0.35rem;
}

.card-date {
  color: #64748b;
  font-size: 0.9rem;
}

/* BODY */

.card-body {
  margin-top: 1rem;
  display: flex;
  gap: 2rem;
  flex-wrap: wrap;
}

.info-item span {
  display: block;
  font-size: 0.8rem;
  color: #64748b;
}

.info-item strong {
  color: #0f172a;
}

/* STATUS */

.status {
  padding: 0.45rem 0.8rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
  white-space: nowrap;
  background: #dbeafe;
  color: #1d4ed8;
}

/* BUTTON */

.view-button {
  margin-top: 1rem;
  border: none;
  background: #0b3c5d;
  color: white;
  padding: 0.7rem 1rem;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s ease;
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
}

/* MOBILE */

@media(max-width:768px){

  .relatorios-page {
    padding: 1rem;
  }

  .page-title {
    font-size: 1.8rem;
  }

  .relatorios-container {
    padding: 1.3rem;
  }

  .card-top {
    flex-direction: column;
  }

  .card-body {
    flex-direction: column;
    gap: 0.8rem;
  }

  .new-button {
    width: 100%;
  }
}
</style>