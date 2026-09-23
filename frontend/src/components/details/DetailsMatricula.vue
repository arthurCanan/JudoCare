<template>
  <section class="section matricula-page">

    <div v-if="loading" class="loading-box">
      Carregando...
    </div>

    <div v-else-if="erro" class="erro-box">
      Matrícula não encontrada.
    </div>

    <div v-else>

      <!-- TOPO -->
      <div class="topo-detalhes">

        <div>
          <p class="pagina-label">
            Matrícula
          </p>

          <h1 class="pagina-titulo">
            Detalhes da Matrícula
          </h1>
        </div>

        
      <button
        class="button voltar-btn"
        @click="$router.back()"
      >
        ← Voltar
      </button>

      </div>

      <!-- CARD -->
      <div class="main-card">

        <!-- HEADER -->
        <div class="header-card">

          <div>
            <p class="crianca-nome">
              {{ crianca.nome }}
            </p>

            <p class="responsavel">
              Responsável: {{ crianca.nome_responsavel }}
            </p>
          </div>

          <span
            class="status-tag"
            :class="matricula.status === 'ATIVA'
              ? 'ativa'
              : 'inativa'"
          >
            {{ matricula.status }}
          </span>

        </div>

        <!-- GRID -->
        <div class="info-grid">

          <div class="info-box destaque">
            <span class="info-label">
              Diagnóstico
            </span>

            <p class="info-text">
              {{ crianca.diagnostico || 'Não informado' }}
            </p>
          </div>

          <div class="info-box">
            <span class="info-label">
              Idade
            </span>

            <p class="info-text">
              {{ getIdade(crianca.data_nascimento) }}
            </p>
          </div>

          <div class="info-box">
            <span class="info-label">
              Data da Matrícula
            </span>

            <p class="info-text">
              {{ matricula.data_matricula }}
            </p>
          </div>

          <div class="info-box">
            <span class="info-label">
              ID da Criança
            </span>

            <p class="info-text">
              #{{ matricula.id_crianca }}
            </p>
          </div>

          <div class="info-box">
            <span class="info-label">
              ID da Matrícula
            </span>

            <p class="info-text">
              #{{ matricula.id_matricula }}
            </p>
          </div>

        </div>

        <!-- AÇÕES -->
        <div class="acoes">

          <button class="button editar-btn">
            Editar Matrícula
          </button>

          <button class="button status-btn">
            Alterar Status
          </button>

        </div>

      </div>

    </div>

  </section>
</template>

<script setup>
import { getMatriculaById } from '@/api/services/MatriculaService';
import { getCriancaById } from '@/api/services/CriancaService';

import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const matricula = ref(null);
const crianca = ref(null);

const loading = ref(true);
const erro = ref(false);

onMounted(async () => {

  try {

    const idMatricula = route.params.id;

    const matriculaResponse = await getMatriculaById(idMatricula);

    matricula.value = matriculaResponse.data;

    const idCrianca = matricula.value.id_crianca;

    const criancaResponse = await getCriancaById(idCrianca);

    crianca.value = criancaResponse.data;

  } catch (e) {

    console.error(e);

    erro.value = true;

  } finally {

    loading.value = false;

  }

});

function getIdade(dataNascimento) {

  if (!dataNascimento) {
    return '';
  }

  const dataAtual = new Date();

  const nascimento = new Date(dataNascimento);

  let idade =
    dataAtual.getFullYear() - nascimento.getFullYear();

  const mes =
    dataAtual.getMonth() - nascimento.getMonth();

  if (
    mes < 0 ||
    (
      mes === 0 &&
      dataAtual.getDate() < nascimento.getDate()
    )
  ) {
    idade--;
  }

  return idade + ' anos';
}
</script>

<style scoped>
.matricula-page {
  background-color: #f5f7fa;
  min-height: 100vh;
}

/* ===== LOADING / ERRO ===== */
.loading-box,
.erro-box {
  background-color: white;
  padding: 2rem;
  border-radius: 20px;
  text-align: center;
  font-weight: 700;
  color: #475569;

  box-shadow:
    0 10px 24px rgba(0,0,0,0.08);
}

/* ===== TOPO ===== */
.topo-detalhes {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  gap: 1rem;
  flex-wrap: wrap;
}

.pagina-label {
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #64748b;
  font-size: 0.8rem;
  font-weight: 700;
}

.pagina-titulo {
  font-size: 2rem;
  color: #0b3c5d;
  font-weight: 700;
}

/* ===== BOTÃO VOLTAR ===== */
.voltar-btn {
  border-radius: 12px;
  font-weight: 700;
  border: none;
}

/* ===== CARD PRINCIPAL ===== */
.main-card {
  background:
    linear-gradient(
      145deg,
      rgba(11, 60, 93, 0.05),
      rgba(63, 186, 194, 0.08)
    ),
    white;

  border-radius: 24px;
  padding: 2rem;

  box-shadow:
    0 14px 28px rgba(0,0,0,0.08),
    0 8px 20px rgba(63, 186, 194, 0.08);
}

/* ===== HEADER ===== */
.header-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
}

.crianca-nome {
  font-size: 2rem;
  font-weight: 700;
  color: #0b3c5d;
}

.responsavel {
  color: #64748b;
  margin-top: 0.35rem;
  font-size: 1rem;
}

/* ===== STATUS ===== */
.status-tag {
  padding: 0.7rem 1.3rem;
  border-radius: 999px;
  font-weight: 700;
  font-size: 0.9rem;
}

.status-tag.ativa {
  background-color: #3fbac2;
  color: white;

  box-shadow:
    0 8px 18px rgba(63, 186, 194, 0.25);
}

.status-tag.inativa {
  background-color: #f4d35e;
  color: #3b3b3b;

  box-shadow:
    0 8px 18px rgba(244, 211, 94, 0.25);
}

/* ===== GRID ===== */
.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1rem;
}

/* ===== BOXES ===== */
.info-box {
  background-color: #f8fafc;

  border-radius: 18px;

  padding: 1.2rem;

  border: 1px solid #e2e8f0;

  transition: all 0.25s ease;
}

.info-box:hover {
  transform: translateY(-3px);

  box-shadow:
    0 10px 20px rgba(0,0,0,0.06);
}

/* ===== DESTAQUE ===== */
.info-box.destaque {
  background:
    linear-gradient(
      135deg,
      #0b3c5d 0%,
      #145374 45%,
      #3fbac2 100%
    );

  color: white;

  border: none;

  box-shadow:
    0 12px 24px rgba(11, 60, 93, 0.18),
    0 8px 18px rgba(63, 186, 194, 0.18);
}

.info-label {
  display: block;

  font-size: 0.8rem;

  text-transform: uppercase;

  letter-spacing: 1px;

  margin-bottom: 0.5rem;

  opacity: 0.8;

  font-weight: 700;
}

.info-text {
  font-size: 1.05rem;
  font-weight: 700;
}

/* ===== AÇÕES ===== */
.acoes {
  margin-top: 2rem;

  display: flex;

  gap: 1rem;

  flex-wrap: wrap;
}

/* ===== BOTÃO VERDE ÁGUA ===== */
.editar-btn {
  background-color: #3fbac2;
  color: white;

  border: none;

  border-radius: 12px;

  font-weight: 700;

  padding-inline: 1.5rem;

  transition: all 0.2s ease;
}

.editar-btn:hover {
  background-color: #36adb5;

  transform: translateY(-2px);
}

/* ===== BOTÃO AMARELO ===== */
.status-btn {
  background-color: #f4d35e;

  color: #3b3b3b;

  border: none;

  border-radius: 12px;

  font-weight: 700;

  padding-inline: 1.5rem;

  transition: all 0.2s ease;
}

.status-btn:hover {
  opacity: 0.92;

  transform: translateY(-2px);
}
</style>