<template>
  <section class="section-professores">

    <!-- TÍTULO -->
    <div class="header">
      <h1 class="titulo">
        Professores
      </h1>

      <p class="subtitulo">
        Gerencie os professores cadastrados na academia.
      </p>
    </div>

    <!-- BOTÃO ADICIONAR -->
    <button
      type="button"
      class="add-button"
      @click="pushStoreProfessor()"
    >
      + Adicionar Professor
    </button>

    <!-- LOADING -->
    <div v-if="loading" class="loading">
      Carregando professores...
    </div>

    <!-- LISTAGEM -->
    <div v-else>

      <div
        v-for="p in professores"
        :key="p.id_professor"
        class="professor-card"
      >
        <div class="card-content">

          <!-- ESQUERDA -->
          <div class="left-side">
            <p class="professor-nome">
              {{ p.nome }}
            </p>
          </div>

          <!-- MEIO -->
          <div class="middle-side">

            <div class="detail-item">
              <span class="label">Graduação</span>

              <p class="professor-info">
                {{ p.graduacao || 'Não informada' }}
              </p>
            </div>

            <div class="detail-item">
              <span class="label">Especialização</span>

              <p class="professor-info">
                {{ p.especializacao || 'Não informada' }}
              </p>
            </div>

          </div>

          <!-- DIREITA -->
          <div class="actions">
            <button
              type="button"
              class="details-button"
              @click="pushDetails(p.id_professor)"
            >
              Ver detalhes
            </button>
          </div>

        </div>
      </div>

      <!-- VAZIO -->
      <div
        v-if="professores.length === 0"
        class="empty-state"
      >
        Nenhum professor encontrado.
      </div>

    </div>
  </section>
</template>

<script setup>
import { onMounted,ref } from 'vue';
import { getProfessores } from '@/api/services/ProfessorService';
import router from '@/router';

const professores = ref([])
const loading = ref(true)

function pushStoreProfessor(){
    router.push('/register/professor');
}

function pushDetails(id_professor){
    router.push(`/details/professor/${id_professor}`);
}

onMounted(async() => {
    try {
        const responseProfessores = await getProfessores();
        professores.value = responseProfessores.data;
    }  catch (e){
        console.error('Erro ao carregar professores:', e);
    } finally {
        loading.value = false;
    }
})
</script>

<style scoped>

/* ===== PÁGINA ===== */
.section-professores {
  background-color: #f5f7fa;
  min-height: 100vh;
  padding: 2rem;
}

/* ===== HEADER ===== */
.header {
  margin-bottom: 1.5rem;
}

.titulo {
  font-size: 2rem;
  font-weight: 700;
  color: #0b3c5d;
  margin-bottom: 0.3rem;
}

.subtitulo {
  color: #6b7280;
  font-size: 0.95rem;
}

/* ===== BOTÃO ===== */
.add-button {
  background-color: #0b3c5d;
  color: white;
  border: none;
  border-radius: 12px;
  padding: 0.85rem 1.3rem;
  font-weight: 600;
  cursor: pointer;
  margin-bottom: 2rem;
  transition: all 0.25s ease;
}

.add-button:hover {
  background-color: #14527d;
  transform: translateY(-2px);
}

/* ===== CARD ===== */
.professor-card {
  background-color: #ffffff;
  border-left: 5px solid #3fbac2;
  border-radius: 14px;
  padding: 1.3rem;
  margin-bottom: 1rem;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.25s ease;
}

.professor-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12);
}

/* ===== CONTEÚDO ===== */
.card-content {
  display: grid;
  grid-template-columns: 1fr 1fr auto;
  align-items: center;
  gap: 2rem;
}

/* ===== ESQUERDA ===== */
.left-side {
  display: flex;
  align-items: center;
}

.professor-nome {
  font-size: 1.15rem;
  font-weight: 700;
  color: #0b3c5d;
}

/* ===== MEIO ===== */
.middle-side {
  display: flex;
  justify-content: center;
  gap: 3rem;
}

.detail-item {
  display: flex;
  flex-direction: column;
}

.label {
  font-size: 0.8rem;
  font-weight: 700;
  text-transform: uppercase;
  color: #94a3b8;
  margin-bottom: 0.25rem;
}

.professor-info {
  color: #475569;
  font-size: 0.95rem;
  font-weight: 500;
}

/* ===== DIREITA ===== */
.actions {
  display: flex;
  justify-content: flex-end;
}

/* ===== BOTÃO DETALHES ===== */
.details-button {
  background-color: #3fbac2;
  color: white;
  border: none;
  border-radius: 10px;
  padding: 0.7rem 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.details-button:hover {
  background-color: #2ea7af;
  transform: scale(1.03);
}

/* ===== LOADING ===== */
.loading {
  color: #6b7280;
  text-align: center;
  margin-top: 2rem;
  font-size: 1rem;
}

/* ===== EMPTY ===== */
.empty-state {
  background-color: white;
  border-radius: 14px;
  padding: 2rem;
  text-align: center;
  color: #94a3b8;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
}

/* ===== RESPONSIVO ===== */
@media (max-width: 768px){

  .card-content {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }

  .middle-side {
    justify-content: flex-start;
    flex-direction: column;
    gap: 1rem;
  }

  .actions {
    width: 100%;
  }

  .details-button {
    width: 100%;
  }
}

</style>