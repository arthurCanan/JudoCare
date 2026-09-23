<script setup>
import {
    getCriancaById,
    deleteCrianca,
    updateCrianca
} from '@/api/services/CriancaService';

import {
    getFamiliaForCrianca
} from '@/api/services/FamiliaService';

import {
    getMatriculaByIdCrianca
} from '@/api/services/MatriculaService';

import {
    getAcompanhamentoByIdCrianca
} from '@/api/services/AcompanhamentoService';

import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import router from '@/router';

const route = useRoute();

const crianca = ref(null);
const familia = ref(null);

const matricula = ref(null);
const acompanhamento = ref(null);

const loading = ref(true);
const erro = ref(false);

/* EDIT */
const editMode = ref(false);

const form = ref({
    nome: '',
    data_nascimento: '',
    diagnostico: ''
});

function calcularIdade(dataNascimento){

    if(!dataNascimento){
        return 'Não informada';
    }

    const hoje = new Date();
    const nascimento = new Date(dataNascimento);

    let idade = hoje.getFullYear() - nascimento.getFullYear();

    const mes = hoje.getMonth() - nascimento.getMonth();

    if(
        mes < 0 ||
        (mes === 0 && hoje.getDate() < nascimento.getDate())
    ){
        idade--;
    }

    return idade;
}

function formatarData(data){

    if(!data){
        return 'Não informada';
    }

    return new Date(data).toLocaleDateString('pt-BR');
}

async function callDelete(){

    try{

        if(confirm('Tem certeza que deseja excluir esta criança?')){

            await deleteCrianca(route.params.id);

            alert('Criança excluída com sucesso!');

            router.push('/dashboard');
        }

    } catch(e){
        console.log(e);
    }
}

/* UPDATE */
async function salvarCrianca(){

    try {

        const response = await updateCrianca(
            route.params.id,
            form.value.nome,
            form.value.data_nascimento,
            form.value.diagnostico
        );

        console.log(response.data);

        crianca.value = {
            ...crianca.value,
            ...form.value
        };

        editMode.value = false;

        alert('Dados atualizados com sucesso!');

    } catch(e){
        console.log(e);
    }
}

onMounted(async() => {

    try{

        const response = await getCriancaById(route.params.id);

        crianca.value = response.data;

        /* preencher form */
        form.value = {
            nome: crianca.value.nome,
            data_nascimento: crianca.value.data_nascimento,
            diagnostico: crianca.value.diagnostico
        };

        try{
            const familiaResponse =
                await getFamiliaForCrianca(route.params.id);

            familia.value = familiaResponse.data;

        } catch(e){
            familia.value = null;
        }

        try{
            const matriculaResponse =
                await getMatriculaByIdCrianca(route.params.id);

            matricula.value = matriculaResponse.data;

        } catch(e){
            matricula.value = null;
        }

        try{
            const acompanhamentoResponse =
                await getAcompanhamentoByIdCrianca(route.params.id);

            acompanhamento.value = acompanhamentoResponse.data;

        } catch(e){
            acompanhamento.value = null;
        }

    } catch(e){
        erro.value = true;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
  <section class="page-crianca">

    <button
      class="back-button"
      @click="$router.back()"
    >
      ← Voltar
    </button>

    <div v-if="loading" class="status-message">
      Carregando...
    </div>

    <div v-else-if="erro" class="status-message">
      Criança não encontrada.
    </div>

    <div v-else class="crianca-container">

      <!-- TOPO -->
      <div class="top-grid">

        <div class="info-section crianca-highlight">

          <p class="section-label">
            Criança
          </p>

          <h1 class="main-title">
            {{ crianca.nome }}
          </h1>

          <div class="info-list">

            <p class="info-item">
              <span>Idade:</span>
              {{ calcularIdade(crianca.data_nascimento) }} anos
            </p>

            <p class="info-item">
              <span>Data de nascimento:</span>
              {{ formatarData(crianca.data_nascimento) }}
            </p>

            <p class="info-item">
              <span>Diagnóstico:</span>
              {{ crianca.diagnostico || 'Não informado' }}
            </p>

          </div>

        </div>

        <div class="info-section familia-highlight">

          <p class="section-label">
            Família
          </p>

          <h2 class="secondary-title">
            {{ familia?.nome_responsavel || 'Responsável não informado' }}
          </h2>

          <div class="info-list">

            <p class="info-item">
              <span>Telefone:</span>
              {{ familia?.telefone || 'Não informado' }}
            </p>

            <p class="info-item">
              <span>Cidade:</span>
              {{ familia?.cidade || 'Não informada' }}
            </p>

            <p class="info-item">
              <span>Necessidades especiais:</span>
              {{ familia?.necessidades_especiais || 'Não informado' }}
            </p>

          </div>

        </div>

      </div>

      <!-- SITUAÇÃO -->
      <div class="situacao-grid">

        <div class="situacao-card matricula-card">
          <p class="situacao-label">Matrícula</p>
          <h3>{{ matricula ? 'Matriculada' : 'Não matriculada' }}</h3>
        </div>

        <div class="situacao-card acompanhamento-card">
          <p class="situacao-label">Acompanhamento</p>
          <h3>{{ acompanhamento ? 'Em acompanhamento' : 'Sem acompanhamento' }}</h3>
        </div>

      </div>

      <!-- FORM -->
      <h2 class="form-title">
        Dados da criança
      </h2>

      <div class="form-box">

        <div class="form-group">
          <label>Nome</label>
          <input type="text" v-model="form.nome" :disabled="!editMode">
        </div>

        <div class="form-group">
          <label>Data de nascimento</label>
          <input type="date" v-model="form.data_nascimento" :disabled="!editMode">
        </div>

        <div class="form-group">
          <label>Diagnóstico</label>
          <input type="text" v-model="form.diagnostico" :disabled="!editMode">
        </div>

      </div>

      <!-- BOTÕES -->
      <div class="button-group">

        <button
          v-if="!editMode"
          class="action-button"
          @click="editMode = true"
        >
          Editar dados
        </button>

        <button
          v-else
          class="action-button"
          @click="salvarCrianca"
        >
          Salvar alterações
        </button>

        <button
          class="action-button delete-button"
          @click="callDelete"
        >
          Excluir criança
        </button>

      </div>

    </div>

  </section>
</template>

<style scoped>

.page-crianca {
  background-color: #ffffff;
  min-height: 100vh;
  padding: 2rem;
}

.back-button {
  background-color: #ffffff;
  border: 2px solid #3fbac2;
  color: #0b3c5d;
  padding: 0.75rem 1rem;
  border-radius: 12px;
  margin-bottom: 1.5rem;
  cursor: pointer;
  font-weight: 700;
  transition: 0.2s ease;
}

.back-button:hover {
  background-color: #3fbac2;
  color: white;
}

.status-message {
  text-align: center;
  margin-top: 4rem;
  color: #0b3c5d;
  font-size: 1rem;
  font-weight: 600;
}

.crianca-container {
  background-color: white;
  border-radius: 22px;
  padding: 2rem;
  border: 1px solid #dbe2ea;
  box-shadow: 0 10px 30px rgba(11, 60, 93, 0.08);
}

/* TOPO */
.top-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.info-section {
  padding: 1.5rem;
  border-radius: 20px;
  background: #f8fbfc;
}

.crianca-highlight {
  border-left: 6px solid #3fbac2;
}

.familia-highlight {
  border-left: 6px solid #facc15;
}

.section-label {
  font-size: 0.82rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-weight: 800;
  margin-bottom: 0.7rem;
  color: #3fbac2;
}

.main-title {
  font-size: 2rem;
  font-weight: 800;
  color: #0b3c5d;
  margin-bottom: 1rem;
  word-break: break-word;
}

.secondary-title {
  font-size: 1.4rem;
  font-weight: 700;
  color: #0b3c5d;
  margin-bottom: 1rem;
}

.info-list {
  display: flex;
  flex-direction: column;
  gap: 0.7rem;
}

.info-item {
  color: #334155;
  border-left: 3px solid #3fbac2;
  padding-left: 0.8rem;
  line-height: 1.4;
}

.info-item span {
  font-weight: 700;
  color: #0b3c5d;
}

/* SITUAÇÃO */
.situacao-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.situacao-card {
  border-radius: 20px;
  padding: 1.5rem;
  color: white;
  min-height: 120px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  transition: 0.2s ease;
}

.situacao-card:hover {
  transform: translateY(-3px);
}

.matricula-card {
  background: linear-gradient(135deg, #3fbac2, #0b3c5d);
}

.acompanhamento-card {
  background: linear-gradient(135deg, #facc15, #eab308);
  color: #0b3c5d;
}

.situacao-label {
  font-size: 0.9rem;
  font-weight: 700;
  opacity: 0.95;
}

.situacao-card h3 {
  font-size: 1.4rem;
  font-weight: 800;
  margin-top: 0.6rem;
  text-align: center;
}

/* FORM */
.form-title {
  font-size: 1.35rem;
  font-weight: 800;
  color: #0b3c5d;
  margin-bottom: 1.5rem;
}

.form-box {
  background-color: #f8fbfc;
  border-radius: 18px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid #dbe2ea;
}

.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 1.2rem;
}

.form-group:last-child {
  margin-bottom: 0;
}

.form-group label {
  font-size: 0.92rem;
  font-weight: 700;
  color: #0b3c5d;
  margin-bottom: 0.45rem;
}

.form-group input {
  border: 1px solid #cbd5e1;
  border-radius: 12px;
  padding: 0.9rem 1rem;
  font-size: 0.95rem;
  background-color: white;
}

.form-group input:disabled {
  background-color: #eef6f7;
  color: #475569;
  cursor: not-allowed;
}

/* BOTÕES */
.button-group {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.action-button {
  border: none;
  border-radius: 12px;
  padding: 0.9rem 1.4rem;
  font-weight: 700;
  cursor: pointer;
  transition: 0.2s ease;
  font-size: 0.95rem;
}

.delete-button {
  background-color: #dc2626;
  color: white;
}

.delete-button:hover {
  background-color: #b91c1c;
  transform: translateY(-2px);
}

@media (max-width: 768px){

  .page-crianca {
    padding: 1rem;
  }

  .crianca-container {
    padding: 1.2rem;
  }

  .main-title {
    font-size: 1.5rem;
  }

  .secondary-title {
    font-size: 1.15rem;
  }

  .situacao-card h3 {
    font-size: 1.2rem;
  }

  .button-group {
    flex-direction: column;
  }

  .action-button {
    width: 100%;
  }
}

.action-button {
  border: none;
  border-radius: 12px;
  padding: 0.9rem 1.4rem;
  font-weight: 700;
  cursor: pointer;
  transition: 0.2s ease;
  font-size: 0.95rem;
}

/* BOTÃO EDITAR / SALVAR */
.button-group button:not(.delete-button) {
  background: linear-gradient(135deg, #3fbac2, #0b3c5d);
  color: white;
  box-shadow: 0 8px 18px rgba(63, 186, 194, 0.25);
}

.button-group button:not(.delete-button):hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(63, 186, 194, 0.35);
}

/* estado específico quando está em edição (opcional, mas melhora UX) */
.button-group button:active {
  transform: scale(0.98);
}

</style>