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
        <h1>Nova Sessão de Agenda</h1>
        <p>
          Agende uma nova sessão para este acompanhamento.
        </p>
      </div>

      <div class="field">
        <label>Data e Hora da Sessão</label>

        <input
          v-model="dataHora"
          type="datetime-local"
        />
      </div>

      <div class="field">
        <label>Observações</label>

        <textarea
          v-model="observacao"
          rows="6"
          placeholder="Informe observações da sessão..."
        />
      </div>

      <div
        v-if="erro"
        class="error"
      >
        {{ erro }}
      </div>

      <button
        class="btn-submit"
        @click="salvar"
        :disabled="loading"
      >
        {{
          loading
            ? 'Agendando Sessão...'
            : 'Criar Sessão'
        }}
      </button>

    </div>

  </section>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';

import { createAgenda } from '@/api/services/AgendaService';

const router = useRouter();
const route = useRoute();

const idAcompanhamento =
    route.params.id;

const dataHora = ref('');
const observacao = ref('');

const erro = ref('');
const loading = ref(false);

async function salvar(){

    try{

        erro.value = '';
        loading.value = true;

        if(!dataHora.value){

            erro.value =
                'Informe a data e hora da sessão';

            return;
        }

        await createAgenda(
            idAcompanhamento,
            dataHora.value,
            observacao.value
        );

        router.push('/dashboard/agenda');

    } catch(e){

        console.log(e);


        erro.value =
            'Erro ao criar agenda';

    } finally {

        loading.value = false;
    }
}
</script>

<style scoped>

.register-page {
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 2rem;

    background:
        radial-gradient(
            circle at top left,
            rgba(63,186,194,.18),
            transparent 35%
        ),
        linear-gradient(
            135deg,
            #f8fbfd,
            #edf7fa
        );
}

.register-card {

    width: 100%;
    max-width: 900px;

    background: white;

    border-radius: 32px;

    padding: 3rem;

    box-shadow:
        0 20px 50px rgba(15,23,42,.10);

    border: 1px solid #dbeafe;
}

.back-button {

    background: transparent;

    border: 2px solid #0b3c5d;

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

.header {

    text-align: center;

    margin-bottom: 2.5rem;
}

.header h1 {

    font-size: 2.5rem;

    font-weight: 800;

    color: #0b3c5d;
}

.header p {

    margin-top: .75rem;

    font-size: 1rem;

    color: #64748b;
}

.field {

    display: flex;

    flex-direction: column;

    margin-bottom: 1.5rem;
}

.field label {

    font-weight: 700;

    color: #334155;

    margin-bottom: .6rem;
}

.field input,
.field textarea {

    width: 100%;

    padding: 1rem;

    border-radius: 16px;

    border: 1px solid #cbd5e1;

    font-size: 1rem;

    transition: .2s;
}

.field input:focus,
.field textarea:focus {

    outline: none;

    border-color: #3fbac2;

    box-shadow:
        0 0 0 4px rgba(63,186,194,.15);
}

.field textarea {

    resize: vertical;

    min-height: 180px;
}

.btn-submit {

    width: 100%;

    padding: 1.15rem;

    border: none;

    border-radius: 16px;

    cursor: pointer;

    font-size: 1rem;

    font-weight: 800;

    color: white;

    background:
        linear-gradient(
            135deg,
            #0b3c5d,
            #14527d
        );

    transition: .2s;
}

.btn-submit:hover {

    transform: translateY(-2px);

    box-shadow:
        0 12px 25px rgba(11,60,93,.20);
}

.btn-submit:disabled {

    opacity: .7;

    cursor: not-allowed;
}

.error {

    background: #fee2e2;

    color: #b91c1c;

    padding: 1rem;

    border-radius: 14px;

    margin-bottom: 1rem;

    border: 1px solid #fecaca;
}

@media(max-width:768px){

    .register-page{
        padding: 1rem;
    }

    .register-card{
        padding: 1.5rem;
    }

    .header h1{
        font-size: 2rem;
    }
}

</style>