<template>
  <section class="register-page">

    <div class="register-card">

        <button
            class="back-button"
            @click="$router.back()"
        >
            ← Voltar
        </button>

      <div class="header">
        <h1>Novo Acompanhamento</h1>
        <p>Busque e selecione uma criança para iniciar o acompanhamento.</p>
      </div>

      <!-- BUSCA DE CRIANÇA -->
      <div class="field">
        <label>Buscar criança</label>

        <input
          v-model="busca"
          type="text"
          placeholder="Digite o nome da criança..."
        />

        <!-- LISTA FILTRADA -->
        <div v-if="busca && !criancaSelecionada" class="dropdown">

          <div
            v-for="c in criancasFiltradas"
            :key="c.id_crianca"
            class="dropdown-item"
            @click="selecionarCrianca(c)"
          >
            {{ c.nome }}
          </div>

          <div v-if="criancasFiltradas.length === 0" class="empty">
            Nenhuma criança encontrada
          </div>

        </div>

      </div>

      <!-- CRIANÇA SELECIONADA -->
      <div v-if="criancaSelecionada" class="selected-box">
        <p><strong>Selecionado:</strong> {{ criancaSelecionada.nome }}</p>

        <button class="btn-clear" @click="limparSelecao">
          Trocar criança
        </button>
      </div>

      <!-- FORMULÁRIO -->
      <div class="field">
        <label>Data de início</label>
        <input v-model="dataInicio" type="date" />
      </div>

      <div class="field">
        <label>Descrição</label>
        <textarea v-model="descricao" rows="4"></textarea>
      </div>

      <div class="field">
        <label>Observações</label>
        <textarea v-model="observacoes" rows="4"></textarea>
      </div>

      <!-- ERRO -->
      <div v-if="erro" class="error">
        {{ erro }}
      </div>

      <!-- BOTÃO -->
      <button class="btn-submit" @click="salvar" :disabled="loading">
        {{ loading ? 'Salvando...' : 'Criar Acompanhamento' }}
      </button>

    </div>

  </section>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';

import { getCriancas } from '@/api/services/CriancaService';
import { createAcompanhamento } from '@/api/services/AcompanhamentoService';

const router = useRouter();

const criancas = ref([]);
const busca = ref('');
const criancaSelecionada = ref(null);

const descricao = ref('');
const observacoes = ref('');
const dataInicio = ref('');

const erro = ref('');
const loading = ref(false);

/* =========================
   CARREGAR CRIANÇAS
========================= */
async function carregarCriancas() {
  try {
    const response = await getCriancas();
    criancas.value = response.data;
  } catch (e) {
    console.log(e);
  }
}

/* =========================
   FILTRO
========================= */
const criancasFiltradas = computed(() => {
  if (!busca.value) return [];

  return criancas.value.filter(c =>
    c.nome.toLowerCase().includes(busca.value.toLowerCase())
  );
});

/* =========================
   SELEÇÃO
========================= */
function selecionarCrianca(c) {
  criancaSelecionada.value = c;
  busca.value = c.nome;
}

function limparSelecao() {
  criancaSelecionada.value = null;
  busca.value = '';
}

/* =========================
   SALVAR
========================= */
async function salvar() {
  try {
    loading.value = true;
    erro.value = '';

    if (!criancaSelecionada.value) {
      erro.value = 'Selecione uma criança';
      return;
    }

    await createAcompanhamento(
      criancaSelecionada.value.id_crianca,
      descricao.value,
      observacoes.value,
      dataInicio.value
    );

    router.push('/dashboard/acompanhamentosPsico');

  } catch (e) {
    console.log(e);
    erro.value = 'Erro ao criar acompanhamento';

  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  carregarCriancas();
});
</script>

<style scoped>
.register-page {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  padding: 2rem;
  background: #f8fbfd;
}

.register-card {
  width: 100%;
  max-width: 700px;
  background: white;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.header h1 {
  font-size: 1.8rem;
  font-weight: 800;
  color: #0b3c5d;
}

.header p {
  color: #64748b;
  margin-bottom: 1.5rem;
}

/* CAMPOS */
.field {
  margin-bottom: 1rem;
  display: flex;
  flex-direction: column;
}

.field label {
  font-weight: 700;
  margin-bottom: 0.5rem;
  color: #334155;
}

.field input,
.field textarea {
  padding: 0.9rem;
  border: 1px solid #dbeafe;
  border-radius: 12px;
  outline: none;
  transition: 0.2s ease;
}

.field input:focus,
.field textarea:focus {
  border-color: #3fbac2;
  box-shadow: 0 0 0 3px rgba(63,186,194,0.15);
}

/* DROPDOWN (CORRIGIDO ESCURO) */
.dropdown {
  border: 1px solid #1e293b;
  margin-top: 0.5rem;
  border-radius: 12px;
  max-height: 220px;
  overflow-y: auto;

  background: #0f172a;
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.dropdown-item {
  padding: 0.9rem;
  cursor: pointer;

  color: #e2e8f0;
  transition: 0.2s ease;
}

.dropdown-item:hover {
  background: #1e293b;
  color: #ffffff;
}

.empty {
  padding: 0.9rem;
  color: #94a3b8;
}

/* SELEÇÃO */
/* SELEÇÃO (mais contraste) */
.selected-box {
  background: #0f172a; /* fundo escuro igual dropdown */
  padding: 1rem;
  border-radius: 12px;
  margin-bottom: 1rem;

  border: 1px solid #1e293b;
  color: #e2e8f0;
}

.selected-box strong {
  color: #ffffff;
}

/* BOTÃO TROCAR CRIANÇA */
.btn-clear {
  margin-top: 0.5rem;
  background: transparent;
  border: 1px solid #334155;

  color: #e2e8f0; /* agora visível */
  cursor: pointer;
  font-weight: 700;

  padding: 0.4rem 0.8rem;
  border-radius: 8px;

  transition: 0.2s ease;
}

.btn-clear:hover {
  background: #1e293b;
  color: #ffffff;
  border-color: #3fbac2;
}

/* BOTÃO LIMPAR */
.btn-clear {
  margin-top: 0.5rem;
  background: none;
  border: none;
  color: #149c7f;
  cursor: pointer;
  font-weight: 700;
  transition: 0.2s ease;
}

.btn-clear:hover {
  color: #3fbac2;
}

/* BOTÃO SUBMIT */
.btn-submit {
  width: 100%;
  padding: 1rem;
  background: linear-gradient(135deg, #0b3c5d, #14527d);
  color: white;
  font-weight: 700;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  transition: 0.2s ease;
}

.btn-submit:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 20px rgba(11,60,93,0.2);
}

/* ERRO */
.error {
  background: #fee2e2;
  color: #b91c1c;
  padding: 1rem;
  border-radius: 12px;
  margin-bottom: 1rem;
  border: 1px solid #fecaca;
}

.back-button {

    background: transparent;

    color: #0b3c5d;

    padding: .85rem 1.2rem;

    border-radius: 14px;

    font-weight: 700;

    cursor: pointer;

    margin-bottom: 2rem;

    transition: .2s;
}

.back-button:hover {

    background: #0b3c5d;

    color: white;
}
</style>