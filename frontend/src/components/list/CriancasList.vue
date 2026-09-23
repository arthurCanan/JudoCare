<template>
  <section class="page-criancas">

    <!-- HEADER -->
    <div class="page-header">

      <div>
        <h1 class="page-title">
          Minhas Crianças
        </h1>

        <p class="page-subtitle">
          Acompanhe informações, matrícula e evolução das crianças cadastradas.
        </p>
      </div>

      <router-link
        to="/register/crianca"
        class="new-button"
      >
        + Nova Criança
      </router-link>

    </div>

    <!-- LOADING -->
    <div
      v-if="loading"
      class="status-message"
    >
      Carregando crianças...
    </div>

    <!-- EMPTY -->
    <div
      v-else-if="criancas.length === 0"
      class="empty-box"
    >

      <h2>
        Nenhuma criança cadastrada
      </h2>

      <p>
        Cadastre uma criança para começar o acompanhamento.
      </p>

    </div>

    <!-- GRID -->
    <div
      v-else
      class="criancas-grid"
    >

      <div
        v-for="c in criancas"
        :key="c.id_crianca"
        class="crianca-card"
      >

        <!-- TOP -->
        <div class="card-top">

          <div>

            <p class="card-label">
              Criança
            </p>

            <h2 class="crianca-nome">
              {{ c.nome }}
            </h2>

          </div>

          <div class="idade-badge">
            {{ getIdade(c.data_nascimento) }}
          </div>

        </div>

        <!-- INFO -->
        <div class="info-group">

          <div class="info-item">

            <span>
              Diagnóstico
            </span>

            <p>
              {{ c.diagnostico || 'Não informado' }}
            </p>

          </div>

          <div class="info-item">

            <span>
              Data de nascimento
            </span>

            <p>
              {{ formatarData(c.data_nascimento) }}
            </p>

          </div>

        </div>

        <!-- STATUS -->
        <div class="status-grid">

          <div
            class="status-card matricula"
          >

            <span>
              Matrícula
            </span>

            <strong>
              {{
                c.matricula
                  ? 'Matriculada'
                  : 'Não matriculada'
              }}
            </strong>

          </div>

          <div
            class="status-card acompanhamento"
          >

            <span>
              Acompanhamento
            </span>

            <strong>
              {{
                c.acompanhamento
                  ? 'Em acompanhamento'
                  : 'Sem acompanhamento'
              }}
            </strong>

          </div>

        </div>

        <!-- ACTIONS -->
        <div class="button-group">

          <router-link
            :to="`/details/crianca/${c.id_crianca}`"
            class="details-button"
          >
            Ver Perfil
          </router-link>

        </div>

      </div>

    </div>

  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';

import {
    getCriancas
} from '@/api/services/CriancaService';

const criancas = ref([]);
const loading = ref(true);

function getIdade(dataNascimento){

    if(!dataNascimento){
        return 'Idade não informada';
    }

    const hoje = new Date();
    const nascimento = new Date(dataNascimento);

    let idade =
        hoje.getFullYear() -
        nascimento.getFullYear();

    const mes =
        hoje.getMonth() -
        nascimento.getMonth();

    if(
        mes < 0 ||
        (
            mes === 0 &&
            hoje.getDate() < nascimento.getDate()
        )
    ){
        idade--;
    }

    return idade + ' anos';
}

function formatarData(data){

    if(!data){
        return 'Não informada';
    }

    return new Date(data)
        .toLocaleDateString('pt-BR');
}

onMounted(async() => {

    try{

        const response = await getCriancas();

        criancas.value = response.data;

    } catch(e){

        console.log(e);

    } finally {

        loading.value = false;
    }
});
</script>

<style scoped>

.page-criancas {
  min-height: 100vh;
  background:
    radial-gradient(circle at top left, #d9f4f2 0%, transparent 30%),
    linear-gradient(135deg, #f8fbfd 0%, #eef7f8 100%);
  padding: 2rem;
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
  font-size: 2.2rem;
  font-weight: 800;
  color: #0b3c5d;
}

.page-subtitle {
  margin-top: 0.4rem;
  color: #64748b;
  font-size: 0.98rem;
}

.new-button {
  background: linear-gradient(
    135deg,
    #3fbac2,
    #2f9fa7
  );
  color: white;
  padding: 0.9rem 1.3rem;
  border-radius: 12px;
  font-weight: 700;
  text-decoration: none;
  transition: 0.2s ease;
  box-shadow: 0 8px 20px rgba(63,186,194,0.25);
}

.new-button:hover {
  transform: translateY(-2px);
}

/* STATUS */
.status-message {
  text-align: center;
  margin-top: 4rem;
  color: #64748b;
  font-size: 1rem;
}

/* EMPTY */
.empty-box {
  background: white;
  border-radius: 22px;
  padding: 3rem 2rem;
  text-align: center;
  box-shadow: 0 10px 24px rgba(0,0,0,0.06);
}

.empty-box h2 {
  color: #0b3c5d;
  font-size: 1.5rem;
  font-weight: 800;
}

.empty-box p {
  margin-top: 0.6rem;
  color: #64748b;
}

/* GRID */
.criancas-grid {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(320px, 1fr));
  gap: 1.5rem;
}

/* CARD */
.crianca-card {
  background: white;
  border-radius: 24px;
  padding: 1.6rem;
  box-shadow: 0 12px 28px rgba(15,23,42,0.08);
  border-top: 6px solid #3fbac2;
  transition: 0.25s ease;
}

.crianca-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 32px rgba(15,23,42,0.12);
}

/* TOP */
.card-top {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  align-items: flex-start;
  margin-bottom: 1.5rem;
}

.card-label {
  text-transform: uppercase;
  font-size: 0.75rem;
  letter-spacing: 1px;
  color: #3fbac2;
  font-weight: 700;
  margin-bottom: 0.4rem;
}

.crianca-nome {
  font-size: 1.5rem;
  font-weight: 800;
  color: #0b3c5d;
  line-height: 1.2;
}

.idade-badge {
  background-color: #facc15;
  color: #0b3c5d;
  padding: 0.5rem 0.9rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 800;
  white-space: nowrap;
}

/* INFO */
.info-group {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.info-item {
  background-color: #f8fafc;
  border-radius: 14px;
  padding: 1rem;
}

.info-item span {
  display: block;
  font-size: 0.72rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #64748b;
  font-weight: 700;
  margin-bottom: 0.4rem;
}

.info-item p {
  color: #1e293b;
  font-weight: 600;
  line-height: 1.4;
}

/* STATUS CARDS */
.status-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-top: 1.4rem;
}

.status-card {
  border-radius: 16px;
  padding: 1rem;
  color: white;
}

.status-card span {
  display: block;
  font-size: 0.78rem;
  opacity: 0.9;
  margin-bottom: 0.5rem;
}

.status-card strong {
  font-size: 1rem;
  font-weight: 800;
}

.matricula {
  background: linear-gradient(
    135deg,
    #3fbac2,
    #2f9fa7
  );
}

.acompanhamento {
  background: linear-gradient(
    135deg,
    #0b3c5d,
    #14527d
  );
}

/* BUTTON */
.button-group {
  margin-top: 1.5rem;
}

.details-button {
  width: 100%;
  display: inline-flex;
  justify-content: center;
  align-items: center;
  background-color: #0b3c5d;
  color: white;
  padding: 0.95rem 1rem;
  border-radius: 14px;
  text-decoration: none;
  font-weight: 700;
  transition: 0.2s ease;
}

.details-button:hover {
  background-color: #14527d;
}

/* MOBILE */
@media(max-width:768px){

  .page-criancas {
    padding: 1rem;
  }

  .page-title {
    font-size: 1.8rem;
  }

  .crianca-card {
    padding: 1.2rem;
  }

  .status-grid {
    grid-template-columns: 1fr;
  }

  .card-top {
    flex-direction: column;
  }

  .idade-badge {
    align-self: flex-start;
  }

  .new-button {
    width: 100%;
    justify-content: center;
    text-align: center;
  }
}

</style>