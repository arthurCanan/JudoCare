<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';

import router from '@/router';
import { getRelatorio } from '@/api/services/RelatoriosService';

const route = useRoute();

const loading = ref(true);
const relatorio = ref(null);

async function carregarRelatorio() {
    try {
        const id = route.params.id;
        const response = await getRelatorio(id);
        
        console.log(response.data);

        relatorio.value = response.data;
    } catch (e) {
        console.log(e);
    } finally {
        loading.value = false;
    }
}

function formatarData(data) {
    if (!data) return '-';
    return new Date(data).toLocaleDateString('pt-BR');
}

onMounted(() => {
    carregarRelatorio();
});

import { updateRelatorio, deleteRelatorio } from '@/api/services/RelatoriosService';

// EDITAR CONTEÚDO (exemplo simples)
async function editarConteudo() {
    console.log(relatorio.value);

    const novoConteudo = prompt(
        'Adicionar ao conteúdo do relatório:',
        relatorio.value.conteudo
    );

    if (!novoConteudo) return;

    try {
        console.log('ID:', relatorio.value.id_relatorio);

        await updateRelatorio(relatorio.value.id_relatorio, {
            conteudo: novoConteudo
        });

        relatorio.value.conteudo = novoConteudo;

    } catch (e) {
        console.log(e);
    }
}

// FINALIZAR RELATÓRIO
async function finalizarRelatorio() {
    try {
        await updateRelatorio(relatorio.value.id_relatorio, {
            status: 'finalizado'
        });

        relatorio.value.status_relatorio = 'finalizado';

    } catch (e) {
        console.log(e);
    }
}

// EXCLUIR
async function excluirRelatorio() {
    if (!confirm('Tem certeza que deseja excluir este relatório?')) return;

    try {
        await deleteRelatorio(relatorio.value.id_relatorio);
        router.back();

    } catch (e) {
        console.log(e);
    }
}

</script>

<template>
<section class="page">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1>Relatório Psicológico</h1>
            <p>Visualização completa da avaliação</p>
        </div>

        <button class="back" @click="router.back()">
            ← Voltar
        </button>
    </div>

    <!-- LOADING -->
    <div v-if="loading" class="state">
        Carregando relatório...
    </div>

    <!-- EMPTY -->
    <div v-else-if="!relatorio" class="state">
        Relatório não encontrado.
    </div>

    <!-- CONTENT -->
    <div v-else class="layout">

        <!-- CARD PRINCIPAL -->
        <div class="hero-card">

          <!-- AÇÕES -->
        <div class="actions">

        </div>

            <div class="hero-top">
                <div>
                    <h2>{{ relatorio.titulo }}</h2>
                    <p class="sub">
                        Criança: <b>{{ relatorio.nome_crianca }}</b>
                    </p>
                </div>

                <span class="badge">
                    Relatório Clínico
                </span>
            </div>

            <div class="hero-info">
                <div>
                    <span>Psicólogo</span>
                    <strong>{{ relatorio.nome_psicologo }}</strong>
                </div>

                <div>
                    <span>Data</span>
                    <strong>{{ formatarData(relatorio.data_relatorio) }}</strong>
                </div>

                <div>
                    <span>ID</span>
                    <strong>#{{ relatorio.id_relatorio }}</strong>
                </div>
            </div>
        </div>

        <!-- CONTEÚDO + OBSERVAÇÕES -->
        <div class="content-card">

            <!-- <div class="block">
                <h3>Conteúdo</h3>
                <p>{{ relatorio.conteudo }}</p>
            </div>-->

            <div class="divider"></div>

            <div class="block" v-if="relatorio.observacoes">
                <h3>Observações</h3>
                <p>{{ relatorio.observacoes }}</p>
            </div>

        </div>

        <!-- MÉTRICAS (SEM POLUIR A TELA) -->
        <div class="metrics">

            <div class="metric atencao">
                <span>Atenção</span>
                <b>{{ relatorio.atencao ?? '-' }}</b>
            </div>

            <div class="metric social">
                <span>Interação Social</span>
                <b>{{ relatorio.interacao_social ?? '-' }}</b>
            </div>

            <div class="metric emocional">
                <span>Controle Emocional</span>
                <b>{{ relatorio.controle_emocional ?? '-' }}</b>
            </div>

            <div class="metric comunicacao">
                <span>Comunicação</span>
                <b>{{ relatorio.comunicacao ?? '-' }}</b>
            </div>

        </div>

    </div>

</section>
</template>

<style scoped>
.page {
  min-height: 100vh;
  padding: 2rem;
  background:
    radial-gradient(circle at top left, rgba(20,184,166,0.25), transparent 40%),
    radial-gradient(circle at bottom right, rgba(30,64,175,0.18), transparent 45%),
    linear-gradient(135deg, #f8fbfd, #eef7f8);
}

/* HEADER */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.header h1 {
  color: #0b3c5d;
  font-size: 2.2rem;
  margin: 0;
}

.header p {
  color: #64748b;
}

.back {
  background: white;
  border: none;
  padding: 0.9rem 1.2rem;
  border-radius: 14px;
  font-weight: 800;
  cursor: pointer;
  box-shadow: 0 10px 24px rgba(0,0,0,0.08);
  color: #0b3c5d;
}

/* STATES */
.state {
  text-align: center;
  padding: 3rem;
  color: #64748b;
}

/* LAYOUT */
.layout {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

/* HERO CARD */
.hero-card {
  background: linear-gradient(135deg, #0b3c5d, #14527d);
  color: white;
  padding: 2rem;
  border-radius: 26px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.hero-top {
  display: flex;
  justify-content: space-between;
  align-items: start;
}

.hero-card h2 {
  margin: 0;
  font-size: 1.8rem;
}

.sub {
  opacity: 0.85;
  margin-top: 0.4rem;
}

.badge {
  background: linear-gradient(135deg, #14b8a6, #3b82f6);
  padding: 0.4rem 0.9rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
}

/* INFO */
.hero-info {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  margin-top: 1.5rem;
  gap: 1rem;
}

.hero-info span {
  font-size: 0.8rem;
  opacity: 0.7;
}

.hero-info strong {
  display: block;
  margin-top: 0.3rem;
}

/* CONTENT CARD */
.content-card {
  background: white;
  padding: 2rem;
  border-radius: 26px;
  box-shadow: 0 18px 40px rgba(0,0,0,0.08);
  border-left: 6px solid #14b8a6;
}

.block h3 {
  color: #0b3c5d;
  margin-bottom: 0.5rem;
}

.block p {
  color: #334155;
  line-height: 1.6;
  white-space: pre-line;

  word-wrap: break-word;
  overflow-wrap: break-word;
  word-break: break-word;
}


.divider {
  height: 1px;
  background: #e2e8f0;
  margin: 1.5rem 0;
}

/* METRICS */
.metrics {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1rem;
}

.metric {
  padding: 1.2rem;
  border-radius: 20px;
  color: white;
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.metric span {
  font-size: 0.8rem;
  opacity: 0.85;
}

.metric b {
  display: block;
  font-size: 1.4rem;
  margin-top: 0.3rem;
}

/* CORES DIFERENCIADAS (SEM FICAR FEIO REPETIDO) */
.atencao {
  background: linear-gradient(135deg, #facc15, #f59e0b);
}

.social {
  background: linear-gradient(135deg, #14b8a6, #0ea5e9);
}

.emocional {
  background: linear-gradient(135deg, #3b82f6, #1e3a8a);
}

.comunicacao {
  background: linear-gradient(135deg, #0b3c5d, #14527d);
}

/* RESPONSIVO */
@media(max-width: 768px) {
  .hero-info {
    grid-template-columns: 1fr;
  }

  .metrics {
    grid-template-columns: 1fr 1fr;
  }

  .header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
}

.actions {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-top: 0.5rem;
}

.btn {
  border: none;
  padding: 0.9rem 1.2rem;
  border-radius: 14px;
  font-weight: 800;
  cursor: pointer;
  transition: 0.2s ease;
  box-shadow: 0 10px 24px rgba(0,0,0,0.08);
}

/* EDITAR */
.edit {
  background: linear-gradient(135deg, #14b8a6, #0ea5e9);
  color: white;
}

/* FINALIZAR */
.finish {
  background: linear-gradient(135deg, #3b82f6, #14527d);
  color: white;
}

/* EXCLUIR */
.btn-delete {
  background: linear-gradient(135deg, #facc15, #f59e0b);
  color: #0b3c5d;
}

.btn:hover {
  transform: translateY(-2px);
}
</style>