```vue
<template>
  <section class="section matriculas-page">
    <!-- TÍTULO -->
    <div class="mb-5">
      <h1 class="title has-text-primary">
        Lista de Matrículas
      </h1>

      <br>

      <p class="subtitle is-6 has-text-grey">
        Visualize e acompanhe todas as matrículas cadastradas.
      </p>
    </div>

    <!-- LOADING -->
    <div v-if="loading" class="has-text-centered py-6">
      <button class="button is-loading is-white">
        Carregando
      </button>
    </div>

    <!-- LISTAGEM -->
    <div v-else>
      <div
        v-for="m in matriculas"
        :key="m.id_matricula"
        class="box matricula-box"
      >
        <div class="columns is-vcentered is-mobile is-multiline">

          <!-- INFORMAÇÕES -->
          <div class="column is-6-desktop is-12-mobile">
            <p class="matricula-id">
              Matrícula #{{ m.id_matricula }}
            </p>

            <p class="crianca-nome">
              {{ m.crianca || 'Criança não informada' }}
            </p>

            <p class="responsavel">
              Responsável:
              {{ m.responsavel || 'Não informado' }}
            </p>
          </div>

          <!-- STATUS -->
          <div class="column is-3-desktop is-6-mobile has-text-centered">
            <span
              class="tag is-medium"
              :class="
                m.status_matricula === 'ATIVA'
                  ? 'tag-ativa'
                  : 'tag-inativa'
              "
            >
              {{ m.status_matricula }}
            </span>

            <p class="data-matricula mt-2">
              {{ m.data_matricula }}
            </p>
          </div>

          <!-- AÇÕES -->
          <div class="column is-3-desktop is-6-mobile has-text-right-desktop has-text-centered-mobile">
            <button
              class="button is-info is-light detalhes-btn"
              @click="pushDetails(m.id_matricula)"
            >
              Ver detalhes
            </button>
          </div>
        </div>
      </div>

      <!-- SEM RESULTADOS -->
      <div
        v-if="matriculas.length === 0"
        class="box has-text-centered vazio-box"
      >
        <p class="has-text-grey">
          Nenhuma matrícula encontrada.
        </p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { getMatriculas } from '@/api/services/MatriculaService';
import router from '@/router';
import { onMounted, ref } from 'vue';

const matriculas = ref([]);
const loading = ref(true);

function pushDetails(id_matricula){
    router.push(`/details/matricula/${id_matricula}`);
}

onMounted(async() => {
    try {
        const responseMatriculas = await getMatriculas();
        matriculas.value = responseMatriculas.data;
    } catch (e) {
        console.log('Erro ao carregar matrículas: ', e);
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.matriculas-page {
  background-color: #f5f7fa;
  min-height: 100vh;
}

/* ===== CARD ===== */
.matricula-box {
  border-left: 5px solid #3fbac2;
  background-color: #ffffff;
  border-radius: 14px;
  padding: 1.3rem;
  margin-bottom: 1rem;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.25s ease;
}

.matricula-box:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12);
}

/* ===== TEXTOS ===== */
.matricula-id {
  font-size: 0.8rem;
  color: #94a3b8;
  margin-bottom: 0.3rem;
}

.crianca-nome {
  font-size: 1.1rem;
  font-weight: 700;
  color: #0b3c5d;
}

.responsavel {
  font-size: 0.92rem;
  color: #6b7280;
  margin-top: 0.2rem;
}

/* ===== TAGS ===== */
.tag-ativa {
  background-color: #3fbac2;
  color: #ffffff;
}

.tag-inativa {
  background-color: #e5e7eb;
  color: #475569;
}

/* ===== DATA ===== */
.data-matricula {
  font-size: 0.82rem;
  color: #94a3b8;
}

/* ===== BOTÃO ===== */
.detalhes-btn {
  border-radius: 10px;
  font-weight: 600;
  transition: 0.2s ease;
}

.detalhes-btn:hover {
  transform: scale(1.03);
}

/* ===== VAZIO ===== */
.vazio-box {
  border-radius: 14px;
  padding: 2rem;
  background-color: #ffffff;
}
</style>
```
