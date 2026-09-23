<template>
  <section class="page-professor">

    <!-- BOTÃO VOLTAR -->
    <button
      class="back-button"
      @click="$router.back()"
    >
      ← Voltar
    </button>

    <!-- LOADING -->
    <div
      v-if="loading"
      class="status-message"
    >
      Carregando...
    </div>

    <!-- ERRO -->
    <div
      v-else-if="erro"
      class="status-message"
    >
      Professor não encontrado.
    </div>

    <!-- CONTEÚDO -->
    <div
      v-else
      class="professor-container"
    >

      <!-- INFORMAÇÕES -->
      <div class="top-info">

        <!-- ACADEMIA -->
        <div class="info-section">
          <p class="section-label">
            Academia
          </p>

          <h1 class="main-title">
            {{ academia.nome_fantasia }}
          </h1>

          <div class="info-list">
            <p class="info-item">
              <span>Cidade:</span>
              {{ academia.cidade }}
            </p>

            <p class="info-item">
              <span>Telefone:</span>
              {{ academia.telefone }}
            </p>

            <p class="info-item">
              <span>Endereço:</span>
              {{ academia.endereco }}
            </p>
          </div>
        </div>

        <!-- PROFESSOR -->
        <div class="info-section professor-highlight">

          <p class="section-label">
            Professor
          </p>

          <h2 class="main-title">
            {{ professor.nome }}
          </h2>

          <div class="info-list">

            <p class="info-item">
              <span>Graduação:</span>
              {{ professor.graduacao }}
            </p>

            <p class="info-item">
              <span>Especialização:</span>
              {{ professor.especializacao }}
            </p>

          </div>
        </div>

      </div>

      <!-- TÍTULO -->
      <h2 class="form-title">
        Editar Dados
      </h2>

      <!-- FORM DESABILITADO -->
      <div
        v-if="!fieldsAbled"
        class="form-box"
      >
        <form>

          <div class="form-group">
            <label for="nome">
              Nome
            </label>

            <input
              type="text"
              v-model="professor.nome"
              placeholder="Nome"
              disabled
            >
          </div>

          <div class="form-group">
            <label for="graduacao">
              Graduação
            </label>

            <input
              type="text"
              v-model="professor.graduacao"
              placeholder="Graduação"
              disabled
            >
          </div>

          <div class="form-group">
            <label for="especializacao">
              Especialização
            </label>

            <input
              type="text"
              v-model="professor.especializacao"
              placeholder="Especialização"
              disabled
            >
          </div>

        </form>
      </div>

      <!-- FORM EDIÇÃO -->
      <div
        v-else
        class="form-box"
      >
        <form @submit.prevent="callUpdate">

          <div class="form-group">
            <label for="nome">
              Nome
            </label>

            <input
              type="text"
              v-model="nomeInput"
              placeholder="Nome"
            >
          </div>

          <div class="form-group">
            <label for="graduacao">
              Graduação
            </label>

            <input
              type="text"
              v-model="graduacaoInput"
              placeholder="Graduação"
            >
          </div>

          <div class="form-group">
            <label for="especializacao">
              Especialização
            </label>

            <input
              type="text"
              v-model="especializacaoInput"
              placeholder="Especialização"
            >
          </div>

          <button
            type="submit"
            class="action-button primary-button"
          >
            Atualizar professor
          </button>

        </form>
      </div>

      <!-- SUCESSO -->
      <p
        v-if="sucesso"
        class="success-message"
      >
        Professor atualizado com sucesso!
      </p>

      <!-- BOTÕES -->
      <div class="button-group">

        <button
          v-if="!fieldsAbled"
          class="action-button edit-button"
          @click="ableFields(true)"
        >
          Editar professor
        </button>

        <button
          v-else
          class="action-button cancel-button"
          @click="ableFields(false)"
        >
          Cancelar edição
        </button>

        <button
          class="action-button delete-button"
          @click="callDelete"
        >
          Excluir professor
        </button>

      </div>

    </div>
  </section>
</template>

<script setup>
import { getProfessorById, updateProfessor, deleteProfessor } from '@/api/services/ProfessorService';
import { getAcademiaById } from '@/api/services/AcademiaService';
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import router from '@/router';

const route = useRoute();

const professor = ref(null);
const academia = ref(null);
const fieldsAbled = ref(false);

const nomeInput = ref('');
const graduacaoInput = ref('');
const especializacaoInput = ref('');

const sucesso = ref(false);
const loading = ref(true);
const erro = ref(false);

function ableSucces(){
  sucesso.value = true;

  setTimeout(() => {
    sucesso.value = false;
  }, 5000);
}

function ableFields(ativaOuDesativaEdicao) {
  if(ativaOuDesativaEdicao == true) {
    nomeInput.value = professor.value.nome;
    graduacaoInput.value = professor.value.graduacao || '';
    especializacaoInput.value = professor.value.especializacao || '';
  }
  fieldsAbled.value = ativaOuDesativaEdicao;
}

async function callUpdate(){
  try{
    await updateProfessor(
      route.params.id, 
      professor.value.id_academia, 
      nomeInput.value, 
      graduacaoInput.value, 
      especializacaoInput.value
    );
    const professorResponse = await getProfessorById(route.params.id);
    professor.value = professorResponse.data;
    ableFields(false); 
    ableSucces();
  } catch(e) {
    console.error('Erro ao atualizar professor:', e);
  }
}

async function callDelete(){
  try {
    if(confirm('Tem certeza que deseja excluir este professor?')){
      await deleteProfessor(route.params.id);
      alert('Professor excluído com sucesso!');
      router.push('/dashboard');
    }
  } catch(e) {
    console.error('Erro ao excluir professor:', e);
  }
}

onMounted(async() => {
    try {
       const idProfessor = route.params.id;
       const professorResponse = await getProfessorById(idProfessor); 
       professor.value = professorResponse.data; 

       const idAcademia = professor.value.id_academia;
       const academiaResponse = await getAcademiaById(idAcademia);
       academia.value = academiaResponse.data;
    } catch (e) {
        erro.value = true;
    } finally {
        loading.value = false;
    }  
});
</script>

<style scoped>

/* ===== PÁGINA ===== */
.page-professor {
  background-color: #f5f7fa;
  min-height: 100vh;
  padding: 2rem;
}

/* ===== BOTÃO VOLTAR ===== */
.back-button {
  background-color: white;
  border: 1px solid #dbe2ea;
  color: #334155;
  padding: 0.75rem 1rem;
  border-radius: 10px;
  margin-bottom: 1.5rem;
  cursor: pointer;
  font-weight: 600;
  transition: 0.2s ease;
}

.back-button:hover {
  background-color: #f1f5f9;
  transform: translateX(-2px);
}

/* ===== STATUS ===== */
.status-message {
  text-align: center;
  margin-top: 4rem;
  color: #64748b;
  font-size: 1rem;
}

/* ===== CONTAINER ===== */
.professor-container {
  background-color: #ffffff;
  border-radius: 18px;
  padding: 2rem;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

/* ===== TOPO ===== */
.top-info {
  display: flex;
  flex-direction: column;
  gap: 2rem;
  margin-bottom: 2.5rem;
}

/* ===== SEÇÕES ===== */
.info-section {
  padding-bottom: 1.5rem;
  border-bottom: 2px solid #e2e8f0;
}

.professor-highlight {
  border-bottom-color: #3fbac2;
}

/* ===== LABEL ===== */
.section-label {
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #3fbac2;
  font-weight: 700;
  margin-bottom: 0.7rem;
}

/* ===== TÍTULOS ===== */
.main-title {
  font-size: 2rem;
  font-weight: 800;
  color: #0b3c5d;
  margin-bottom: 1rem;
}

/* ===== INFOS ===== */
.info-list {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
}

.info-item {
  color: #475569;
  font-size: 1rem;
  padding-left: 0.7rem;
  border-left: 3px solid #cbd5e1;
}

.info-item span {
  font-weight: 700;
  color: #334155;
}

/* ===== TÍTULO FORM ===== */
.form-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: #0b3c5d;
  margin-bottom: 1.5rem;
}

/* ===== FORM ===== */
.form-box {
  background-color: #f8fafc;
  border-radius: 14px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
}

/* ===== INPUTS ===== */
.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 1.2rem;
}

.form-group label {
  font-size: 0.9rem;
  font-weight: 600;
  color: #334155;
  margin-bottom: 0.45rem;
}

.form-group input {
  border: 1px solid #dbe2ea;
  border-radius: 10px;
  padding: 0.85rem 1rem;
  font-size: 0.95rem;
  background-color: white;
  transition: 0.2s ease;
}

.form-group input:focus {
  outline: none;
  border-color: #3fbac2;
  box-shadow: 0 0 0 3px rgba(63,186,194,0.15);
}

.form-group input:disabled {
  background-color: #edf2f7;
  color: #64748b;
}

/* ===== BOTÕES ===== */
.button-group {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.action-button {
  border: none;
  border-radius: 10px;
  padding: 0.8rem 1.2rem;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s ease;
}

/* ===== CORES ===== */
.primary-button {
  background-color: #3fbac2;
  color: white;
}

.primary-button:hover {
  background-color: #2ea7af;
}

.edit-button {
  background-color: #0b3c5d;
  color: white;
}

.edit-button:hover {
  background-color: #14527d;
}

.cancel-button {
  background-color: #e2e8f0;
  color: #334155;
}

.cancel-button:hover {
  background-color: #cbd5e1;
}

.delete-button {
  background-color: #ef4444;
  color: white;
}

.delete-button:hover {
  background-color: #dc2626;
}

/* ===== SUCESSO ===== */
.success-message {
  margin-bottom: 1rem;
  color: #16a34a;
  font-weight: 600;
}

/* ===== RESPONSIVO ===== */
@media (max-width: 768px){

  .page-professor {
    padding: 1rem;
  }

  .main-title {
    font-size: 1.5rem;
  }

  .button-group {
    flex-direction: column;
  }

  .action-button {
    width: 100%;
  }
}

</style>