<template>
  <section class="section solicitacoes-page">

    <!-- TÍTULO -->
    <div class="mb-5">
      <h1 class="title has-text-primary">
        Lista de Solicitações
      </h1>

      <br>

      <p class="subtitle is-6 has-text-grey">
        Visualize e acompanhe todas as solicitações de matrícula.
      </p>
    </div>

    <!-- SUCESSO -->
    <div
      v-if="sucesso"
      class="notification is-success is-light mb-5"
    >
      Status atualizado com sucesso!
    </div>

    <!-- LOADING -->
    <div
      v-if="loading"
      class="has-text-centered py-6"
    >
      <button class="button is-loading is-white">
        Carregando
      </button>
    </div>

    <!-- LISTAGEM -->
    <div v-else>

      <div
        v-for="s in solicitacoes"
        :key="s.id_solicitacao"
        class="box solicitacao-box"
      >

        <div class="columns is-vcentered is-multiline">

          <!-- INFORMAÇÕES -->
          <div class="column is-7-desktop is-12-mobile">

            <p class="solicitacao-id">
              Solicitação #{{ s.id_solicitacao }}
            </p>

            <p class="crianca-nome">
              {{ s.nome_crianca || 'Criança não informada' }}
            </p>

            <p class="academia-nome">
              Academia:
              {{ s.nome_academia || 'Não informada' }}
            </p>

            <p
              class="observacao"
              v-if="s.observacao"
            >
              {{ s.observacao }}
            </p>

            <p
              v-if="s.motivo_recusa"
              class="has-text-danger mt-2"
            >
              Motivo da recusa: {{ s.motivo_recusa }}
            </p>

            <div class="mt-4">

              <span
                class="tag is-medium"
                :class="getStatusClass(s.status_solicitacao)"
              >
                {{ s.status_solicitacao }}
              </span>

              <p class="data-solicitacao mt-2">
                {{ s.data_solicitacao }}
              </p>

            </div>

          </div>

          <!-- AÇÕES -->
          <div class="column is-5-desktop is-12-mobile">

            <div class="acoes-container">

              <button
                class="button is-success action-btn"
                @click="alterarStatus(s.id_solicitacao, 'APROVADA')"
                :disabled="s.status_solicitacao !== 'PENDENTE'"
              >
                Aceitar
              </button>

              <button
                class="button is-danger action-btn"
                @click="alterarStatus(s.id_solicitacao, 'RECUSADA')"
                :disabled="s.status_solicitacao !== 'PENDENTE'"
              >
                Recusar
              </button>

            </div>

          </div>

        </div>

      </div>

      <!-- SEM RESULTADOS -->
      <div
        v-if="solicitacoes.length === 0"
        class="box has-text-centered vazio-box"
      >
        <p class="has-text-grey">
          Nenhuma solicitação encontrada.
        </p>
      </div>

    </div>

  </section>
</template>

<script setup>
import {
    getSolicitacoes,
    updateStatusSolicitacao
} from '@/api/services/SolicitacaoService';

import { onMounted, ref } from 'vue';

const solicitacoes = ref([]);
const loading = ref(true);
const sucesso = ref(false);

function ableSucces() {
    sucesso.value = true;

    setTimeout(() => {
        sucesso.value = false;
    }, 3000);
}

function getStatusClass(status) {
    if (status === 'APROVADA') return 'tag-aceita';
    if (status === 'RECUSADA') return 'tag-recusada';
    return 'tag-pendente';
}

async function alterarStatus(id_solicitacao, status) {
    try {

        let motivo_recusa = null;

        if (status === 'RECUSADA') {
            motivo_recusa = prompt('Informe o motivo da recusa:');

            if (!motivo_recusa) {
                alert('Você precisa informar o motivo da recusa.');
                return;
            }
        }

        await updateStatusSolicitacao(
            id_solicitacao,
            status,
            motivo_recusa
        );

        const solicitacao = solicitacoes.value.find(
            s => s.id_solicitacao == id_solicitacao
        );

        if (solicitacao) {
            solicitacao.status_solicitacao = status;
            solicitacao.motivo_recusa = motivo_recusa;
        }

        ableSucces();

    } catch (e) {
        console.log('Erro ao atualizar status:', e);
    }
}

onMounted(async () => {
    try {
        const response = await getSolicitacoes();
        solicitacoes.value = response.data;
    } catch (e) {
        console.log(e);
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>

.solicitacoes-page {
  background-color: #f5f7fa;
  min-height: 100vh;
}

/* ===== CARD ===== */
.solicitacao-box {
  border-left: 6px solid #3fbac2;
  background-color: #ffffff;
  border-radius: 18px;
  padding: 2rem;
  margin-bottom: 1.3rem;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
  transition: all 0.25s ease;
}

.solicitacao-box:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 32px rgba(0, 0, 0, 0.12);
}

/* ===== TEXTOS ===== */
.solicitacao-id {
  font-size: 0.82rem;
  color: #94a3b8;
  margin-bottom: 0.5rem;
}

.crianca-nome {
  font-size: 1.35rem;
  font-weight: 700;
  color: #0b3c5d;
}

.academia-nome {
  font-size: 1rem;
  color: #64748b;
  margin-top: 0.5rem;
}

.observacao {
  font-size: 0.95rem;
  color: #475569;
  margin-top: 1rem;
  line-height: 1.5;
}

/* ===== TAGS ===== */
.tag-aceita {
  background-color: #22c55e;
  color: white;
}

.tag-recusada {
  background-color: #ef4444;
  color: white;
}

.tag-pendente {
  background-color: #facc15;
  color: #1e293b;
}

/* ===== DATA ===== */
.data-solicitacao {
  font-size: 0.85rem;
  color: #94a3b8;
}

/* ===== AÇÕES ===== */
.acoes-container {
  display: flex;
  flex-direction: column;
  gap: 0.9rem;
  align-items: stretch;
  justify-content: center;
  height: 100%;
}

.action-btn {
  width: 100%;
  height: 48px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 0.95rem;
  transition: 0.2s ease;
}

.action-btn:hover {
  transform: scale(1.02);
}

.action-btn:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

/* ===== VAZIO ===== */
.vazio-box {
  border-radius: 14px;
  padding: 2rem;
  background-color: #ffffff;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {

  .solicitacao-box {
    padding: 1.4rem;
  }

  .acoes-container {
    margin-top: 1.5rem;
  }
}
</style>