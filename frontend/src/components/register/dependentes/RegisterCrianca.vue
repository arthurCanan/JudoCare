<script setup>
import { reactive, ref } from 'vue';

import router from '@/router';

import {
    createCrianca
} from '@/api/services/CriancaService';

const loading = ref(false);
const sucesso = ref(false);
const erro = ref('');

const form = reactive({
    nome: '',
    data_nascimento: '',
    diagnostico: ''
});

async function callRegister(){

    erro.value = '';
    sucesso.value = false;

    loading.value = true;

    try{

        await createCrianca(
            form.nome,
            form.data_nascimento,
            form.diagnostico
        );

        sucesso.value = true;

        setTimeout(() => {

            router.back();

        }, 1200);

    } catch(e){

        console.log(e);

        erro.value =
            e?.response?.data?.erro ||
            'Erro ao cadastrar criança';

    } finally {

        loading.value = false;
    }
}
</script>

<template>
  <section class="page-create-crianca">

    <!-- HEADER -->
    <div class="page-header">

      <div>

        <h1 class="page-title">
          Nova Criança
        </h1>

        <p class="page-subtitle">
          Cadastre uma nova criança para iniciar o acompanhamento.
        </p>

      </div>

      <button
        class="back-button"
        @click="$router.back()"
      >
        ← Voltar
      </button>

    </div>

    <!-- FORM -->
    <div class="form-container">

      <form @submit.prevent="callRegister">

        <div class="form-grid">

          <!-- NOME -->
          <div class="form-group full-width">

            <label>
              Nome da criança
            </label>

            <input
              v-model="form.nome"
              type="text"
              placeholder="Digite o nome da criança"
              required
            >

          </div>

          <!-- DATA -->
          <div class="form-group">

            <label>
              Data de nascimento
            </label>

            <input
              v-model="form.data_nascimento"
              type="date"
              required
            >

          </div>

          <!-- DIAGNÓSTICO -->
          <div class="form-group">

            <label>
              Diagnóstico
            </label>

            <input
              v-model="form.diagnostico"
              type="text"
              placeholder="Ex: TEA nível 1"
            >

          </div>

        </div>

        <!-- ALERTAS -->
        <div
          v-if="erro"
          class="alert error-alert"
        >
          {{ erro }}
        </div>

        <div
          v-if="sucesso"
          class="alert success-alert"
        >
          Criança cadastrada com sucesso!
        </div>

        <!-- BUTTONS -->
        <div class="button-group">

          <button
            type="submit"
            class="submit-button"
            :disabled="loading"
          >

            {{
              loading
                ? 'Cadastrando...'
                : 'Cadastrar Criança'
            }}

          </button>

        </div>

      </form>

    </div>

  </section>
</template>

<style scoped>

.page-create-crianca {
  min-height: 100vh;
  padding: 2rem;
  background:
    radial-gradient(circle at top left, rgba(63,186,194,0.18) 0%, transparent 28%),
    radial-gradient(circle at bottom right, rgba(250,204,21,0.12) 0%, transparent 25%),
    linear-gradient(135deg, #f8fbfd 0%, #eef7f8 100%);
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
  font-size: 2.5rem;
  font-weight: 800;
  color: #0b3c5d;
  line-height: 1;
}

.page-subtitle {
  margin-top: 0.6rem;
  color: #64748b;
  font-size: 1rem;
}

/* BOTÃO VOLTAR */
.back-button {
  border: none;
  background: white;
  color: #0b3c5d;
  padding: 0.95rem 1.3rem;
  border-radius: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.22s ease;
  box-shadow:
    0 10px 22px rgba(15,23,42,0.06),
    0 2px 6px rgba(15,23,42,0.04);
  border: 1px solid rgba(11,60,93,0.08);
}

.back-button:hover {
  transform: translateY(-2px);
  background-color: #f8fafc;
}

/* FORM CONTAINER */
.form-container {
  position: relative;
  background: rgba(255,255,255,0.92);
  backdrop-filter: blur(10px);
  border-radius: 30px;
  padding: 2.3rem;
  border: 1px solid rgba(255,255,255,0.7);
  box-shadow:
    0 18px 40px rgba(15,23,42,0.08),
    0 4px 14px rgba(15,23,42,0.04);
  overflow: hidden;
}

.form-container::before {
  content: '';
  position: absolute;
  width: 240px;
  height: 240px;
  background: rgba(63,186,194,0.08);
  border-radius: 50%;
  top: -100px;
  right: -100px;
}

.form-container::after {
  content: '';
  position: absolute;
  width: 180px;
  height: 180px;
  background: rgba(250,204,21,0.10);
  border-radius: 50%;
  bottom: -70px;
  left: -70px;
}

/* GRID */
.form-grid {
  position: relative;
  z-index: 2;

  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(280px, 1fr));

  gap: 1.5rem;
}

.full-width {
  grid-column: 1 / -1;
}

/* INPUTS */
.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-size: 0.92rem;
  font-weight: 700;
  color: #0b3c5d;
  margin-bottom: 0.6rem;
  letter-spacing: 0.3px;
}

.form-group input {
  background: rgba(255,255,255,0.95);
  border: 1px solid #dbe2ea;
  border-radius: 18px;
  padding: 1rem 1.1rem;
  font-size: 0.97rem;
  color: #1e293b;
  transition: 0.22s ease;
  box-shadow: inset 0 1px 2px rgba(15,23,42,0.02);
}

.form-group input::placeholder {
  color: #94a3b8;
}

.form-group input:focus {
  outline: none;
  border-color: #3fbac2;
  background: white;
  box-shadow:
    0 0 0 5px rgba(63,186,194,0.14),
    0 10px 20px rgba(63,186,194,0.10);
  transform: translateY(-1px);
}

/* ALERTAS */
.alert {
  position: relative;
  z-index: 2;

  margin-top: 1.5rem;
  padding: 1rem 1.2rem;
  border-radius: 16px;
  font-weight: 700;
  font-size: 0.95rem;
}

.error-alert {
  background: rgba(239,68,68,0.10);
  color: #b91c1c;
  border: 1px solid rgba(239,68,68,0.18);
}

.success-alert {
  background: rgba(34,197,94,0.10);
  color: #166534;
  border: 1px solid rgba(34,197,94,0.18);
}

/* BUTTONS */
.button-group {
  position: relative;
  z-index: 2;

  margin-top: 2rem;
  display: flex;
  justify-content: flex-end;
}

.submit-button {
  border: none;

  background:
    linear-gradient(
      135deg,
      #0b3c5d 0%,
      #14527d 55%,
      #3fbac2 100%
    );

  color: white;

  padding: 1rem 1.8rem;

  border-radius: 18px;

  font-weight: 700;
  font-size: 1rem;

  cursor: pointer;

  min-width: 240px;

  transition: 0.22s ease;

  box-shadow:
    0 16px 30px rgba(11,60,93,0.22),
    0 4px 10px rgba(63,186,194,0.16);
}

.submit-button:hover {
  transform: translateY(-3px) scale(1.01);
  box-shadow:
    0 20px 34px rgba(11,60,93,0.28),
    0 8px 18px rgba(63,186,194,0.18);
}

.submit-button:active {
  transform: scale(0.99);
}

.submit-button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
  transform: none;
}

/* MOBILE */
@media(max-width:768px){

  .page-create-crianca {
    padding: 1rem;
  }

  .page-title {
    font-size: 2rem;
  }

  .form-container {
    padding: 1.4rem;
    border-radius: 24px;
  }

  .button-group {
    justify-content: stretch;
  }

  .submit-button {
    width: 100%;
    min-width: unset;
  }
}

</style>