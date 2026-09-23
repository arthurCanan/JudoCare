<template>
      <section class="section register-professor">
    <h1 class="title has-text-primary">
      Cadastrar Professor
    </h1>

    <div class="card form-card">
      <div class="card-content">
        <div class="field">
          <label class="label">Nome</label>
          <div class="control">
            <input
              v-model="nome"
              class="input"
              type="text"
              placeholder="Nome do professor"
            />
          </div>
        </div>

        <div class="field">
          <label class="label">Graduação</label>
          <div class="control">
            <input
              v-model="graduacao"
              class="input"
              type="text"
              placeholder="Ex: Faixa Preta"
            />
          </div>
        </div>

        <div class="field">
          <label class="label">Especialização</label>
          <div class="control">
            <input
              v-model="especializacao"
              class="input"
              type="text"
              placeholder="Ex: Judô Infantil"
            />
          </div>
        </div>

        <div class="field mt-5">
          <div class="control">
            <button
              class="button-register is-primary is-fullwidth"
              @click="router.back()"
            >
              Voltar
            </button>

            <button
              class="button-register is-primary is-fullwidth"
              @click="cadastrarProfessor"
              :disabled="loading"
            >
              {{ loading ? 'Salvando...' : 'Cadastrar Professor' }}
            </button>
          </div>
        </div>

        <p v-if="erro" class="has-text-danger mt-3">
          {{ erro }}
        </p>

        <p v-if="sucesso" class="has-text-success mt-3">
          Professor cadastrado com sucesso!
        </p>

      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { store as storeProfessor} from '@/api/services/ProfessorService';
import { getLoggedAcademia } from '@/api/services/AcademiaService';
import { useRouter } from 'vue-router';

const router = useRouter();

const idAcademia = ref(null);
const idProfessor = null;
const nome = ref(null);
const graduacao = ref(null);
const especializacao = ref(null);

const erro = ref(false);
const sucesso = ref(false);
const loading = ref(false);

async function cadastrarProfessor() {
  erro.value = null
  sucesso.value = false

  const academia = await getLoggedAcademia();
  idAcademia.value = academia.data.id_academia;

  if (!idAcademia) {
    erro.value = "Academia não identificada."
    return
  }

  if (!nome.value || !graduacao.value) {
    erro.value = "Preencha os campos obrigatórios."
    return
  }

  loading.value = true


  try {
    await storeProfessor(
      idProfessor,
      idAcademia,
      nome.value,
      graduacao.value,
      especializacao.value
    )

    sucesso.value = true

    nome.value = ''
    graduacao.value = ''
    especializacao.value = ''

  } catch (e) {
    erro.value = "Erro ao cadastrar professor."
    console.error(e)
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.register-professor {
  background-color: #f5f7fa;
  min-height: 100vh;
}

.form-card {
  border-radius: 14px;
  background-color: #ffffff;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  margin: auto;
  border-top: 6px solid #192a4b; /* verde água */
}

.label {
  font-weight: 600;
  color: #3c444f;
}

.input {
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
  color: #192a4b;
}

.input:focus {
  border-color: #3fbac2;
  box-shadow: 0 0 0 0.125em rgba(63,186,194,0.25);
}

.button-register {
    background-color: #192a4b;
    color: white;
    border-radius: 8px;
    font-weight: 600;
    padding: 15px;
    width: 40%;
    margin-left: 60px;
}

.button-register:hover {
  background-color: #2fa7af;
}

.button-showBack {
  background-color: white;
  font-size: 20px;
  border-radius: 100px;
  margin-top: 10px;
}

.button-showBack:hover{
  border-radius: 100px;
}
</style>