# Página de criação de solicitação de matrícula (Família)

```vue
<template>
  <section class="section solicitacao-page">

    <div class="container">

      <!-- TÍTULO -->
      <div class="mb-6">
        <h1 class="title has-text-primary">
          Nova Solicitação
        </h1>

        <br>

        <p class="subtitle is-6 has-text-grey">
          Solicite uma matrícula para a criança em uma academia.
        </p>
      </div>

      <!-- SUCESSO -->
      <div
        v-if="sucesso"
        class="notification is-success is-light"
      >
        Solicitação criada com sucesso!
      </div>

      <!-- ERRO -->
      <div
        v-if="erro"
        class="notification is-danger is-light"
      >
        {{ erro }}
      </div>

      <!-- FORM -->
      <div class="box form-box">

        <!-- CRIANÇA -->
        <div class="field">
          <label class="label">
            Criança
          </label>

          <div class="control">
            <div class="select is-fullwidth">
              <select v-model="form.id_crianca">

                <option disabled value="">
                  Selecione uma criança
                </option>

                <option
                  v-for="c in criancas"
                  :key="c.id_crianca"
                  :value="c.id_crianca"
                >
                  {{ c.nome }}
                </option>

              </select>
            </div>
          </div>
        </div>

        <!-- ACADEMIA -->
        <div class="field mt-5">
          <label class="label">
            Academia
          </label>

          <div class="control">
            <div class="select is-fullwidth">
              <select v-model="form.id_academia">

                <option disabled value="">
                  Selecione uma academia
                </option>

                <option
                  v-for="a in academias"
                  :key="a.id_academia"
                  :value="a.id_academia"
                >
                  {{ a.nome_fantasia }}
                </option>

              </select>
            </div>
          </div>
        </div>

        <!-- OBSERVAÇÃO -->
        <div class="field mt-5">
          <label class="label">
            Observação
          </label>

          <div class="control">
            <textarea
              class="textarea"
              placeholder="Digite uma observação..."
              v-model="form.observacao"
            ></textarea>
          </div>
        </div>

        <!-- BOTÃO -->
        <div class="field mt-6">
          <button
            class="button is-primary is-fullwidth"
            :class="{ 'is-loading': loading }"
            @click="salvar"
          >
            Criar Solicitação
          </button>
        </div>

      </div>

    </div>

  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';

import { createSolicitacao } from '@/api/services/SolicitacaoService';
import { getCriancas } from '@/api/services/CriancaService';
import { getAcademias } from '@/api/services/AcademiaService';

const criancas = ref([]);
const academias = ref([]);

const loading = ref(false);
const sucesso = ref(false);
const erro = ref('');

const form = ref({
    id_crianca: '',
    id_academia: '',
    observacao: ''
});

async function carregarDados(){

    try{

        const responseCriancas = await getCriancas();
        criancas.value = responseCriancas.data;

        const responseAcademias = await getAcademias();
        academias.value = responseAcademias.data;

    } catch(e){
        console.log(e);
        erro.value = 'Erro ao carregar dados';
    }
}

async function salvar(){

    erro.value = '';
    sucesso.value = false;

    if(!form.value.id_crianca || !form.value.id_academia){
        erro.value = 'Preencha todos os campos obrigatórios';
        return;
    }

    loading.value = true;

    try{

        await createSolicitacao({
            id_crianca: form.value.id_crianca,
            id_academia: form.value.id_academia,
            observacao: form.value.observacao
        });

        sucesso.value = true;

        form.value = {
            id_crianca: '',
            id_academia: '',
            observacao: ''
        };

    } catch(e){

        console.log(e);

        erro.value = 'Erro ao criar solicitação';

    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    carregarDados();
});
</script>

<style scoped>

.solicitacao-page {
  min-height: 100vh;
  background:
    radial-gradient(circle at top left, #dff6ff 0%, transparent 35%),
    radial-gradient(circle at bottom right, #c7f0ff 0%, transparent 30%),
    linear-gradient(135deg, #f4f7fb 0%, #eef4ff 100%);
  padding-top: 3rem;
}

/* ===== CONTAINER ===== */
.container {
  max-width: 760px;
}

/* ===== HEADER ===== */
.title {
  font-size: 2.2rem;
  font-weight: 800;
  color: #0b3c5d !important;
  letter-spacing: -0.5px;
}

.subtitle {
  color: #64748b !important;
  margin-top: 0.5rem;
}

/* ===== CARD ===== */
.form-box {
  background: #ffffff !important;
  border-radius: 24px;
  padding: 2.5rem;
  box-shadow:
    0 12px 30px rgba(15, 23, 42, 0.08),
    0 2px 8px rgba(15, 23, 42, 0.05);
  border: 1px solid rgba(226, 232, 240, 0.8);
  transition: 0.25s ease;
}

.form-box:hover {
  transform: translateY(-2px);
  box-shadow:
    0 20px 40px rgba(15, 23, 42, 0.12),
    0 4px 10px rgba(15, 23, 42, 0.06);
}

/* ===== LABELS ===== */
.label {
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.7rem;
  font-size: 0.95rem;
}

/* ===== INPUTS ===== */
.select,
.select select,
.textarea {
  width: 100%;
}

.select select,
.textarea {
  background: #f8fafc !important;
  border: 1.5px solid #dbe4ee;
  border-radius: 14px;
  color: #0f172a !important;
  transition: all 0.2s ease;
  box-shadow: none;
}

.select select {
  height: 52px;
  padding-left: 1rem;
  font-weight: 500;
}

.textarea {
  min-height: 140px;
  padding: 1rem;
  resize: none;
  line-height: 1.6;
}

/* ===== FOCUS ===== */
.select select:focus,
.textarea:focus {
  border-color: #3fbac2 !important;
  box-shadow: 0 0 0 4px rgba(63, 186, 194, 0.15) !important;
  background: white !important;
}

/* ===== PLACEHOLDER ===== */
.textarea::placeholder {
  color: #94a3b8;
}

/* ===== BOTÃO ===== */
.button.is-primary {
  height: 54px;
  border-radius: 14px;
  font-weight: 700;
  font-size: 1rem;
  background: linear-gradient(135deg, #3fbac2 0%, #1d8fa3 100%);
  border: none;
  transition: 0.25s ease;
  box-shadow: 0 10px 24px rgba(63, 186, 194, 0.25);
}

.button.is-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 16px 28px rgba(63, 186, 194, 0.35);
}

/* ===== ALERTAS ===== */
.notification {
  border-radius: 14px;
  border: none;
  padding: 1rem 1.2rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
}

.notification.is-success {
  background: #ecfdf5 !important;
  color: #166534 !important;
}

.notification.is-danger {
  background: #fef2f2 !important;
  color: #991b1b !important;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {

  .solicitacao-page {
    padding-top: 1.5rem;
  }

  .form-box {
    padding: 1.5rem;
    border-radius: 18px;
  }

  .title {
    font-size: 1.8rem;
  }
}

</style>