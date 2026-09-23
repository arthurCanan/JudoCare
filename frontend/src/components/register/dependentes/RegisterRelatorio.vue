<script setup>
import { ref } from 'vue';
import { useRoute } from 'vue-router';

import router from '@/router';

import {
    createRelatorio
} from '@/api/services/RelatoriosService';

const route = useRoute();

const salvando = ref(false);

const form = ref({
    titulo: '',
    descricao: '',
    conteudo: '',
    observacoes: '',
    atencao: null,
    interacao_social: null,
    controle_emocional: null,
    comunicacao: null,
    status_relatorio: 'EM_CRIACAO'
});

async function salvar() {

    try {

        salvando.value = true;

        const idAcompanhamento =
            route.params.id;

        await createRelatorio(
            idAcompanhamento,
            form.value
        );

        alert('Relatório criado com sucesso');

        router.back();

    } catch (e) {

        alert('Erro ao criar relatório');

    } finally {

        salvando.value = false;

    }
}
</script>

<template>

<section class="page">

    <div class="header">

        <div>
            <h1>Novo Relatório</h1>
            <p>
                Registre uma nova avaliação psicológica.
            </p>
        </div>

        <button
            class="back"
            @click="router.back()"
        >
            ← Voltar
        </button>

    </div>

    <form
        class="form-card"
        @submit.prevent="salvar"
    >

        <div class="field">
            <label>Título</label>

            <input
                v-model="form.titulo"
                required
            >
        </div>

        <div class="field">
            <label>Descrição</label>

            <textarea
                v-model="form.descricao"
                rows="3"
                required
            />
        </div>

        <div class="field">
            <label>Conteúdo</label>

            <textarea
                v-model="form.conteudo"
                rows="8"
                required
            />
        </div>

        <div class="field">
            <label>Observações</label>

            <textarea
                v-model="form.observacoes"
                rows="4"
            />
        </div>

        <div class="metric-grid">

            <div class="field">
                <label>Atenção</label>

                <input
                    v-model="form.atencao"
                    type="number"
                    min="0"
                    max="10"
                >
            </div>

            <div class="field">
                <label>Interação Social</label>

                <input
                    v-model="form.interacao_social"
                    type="number"
                    min="0"
                    max="10"
                >
            </div>

            <div class="field">
                <label>Controle Emocional</label>

                <input
                    v-model="form.controle_emocional"
                    type="number"
                    min="0"
                    max="10"
                >
            </div>

            <div class="field">
                <label>Comunicação</label>

                <input
                    v-model="form.comunicacao"
                    type="number"
                    min="0"
                    max="10"
                >
            </div>

        </div>

        <div class="actions">

            <button
                type="button"
                class="cancel"
                @click="router.back()"
            >
                Cancelar
            </button>

            <button
                class="save"
                :disabled="salvando"
            >
                {{
                    salvando
                        ? 'Salvando...'
                        : 'Criar Relatório'
                }}
            </button>

        </div>

    </form>

</section>

</template>

<style scoped>

.page{
    min-height:100vh;
    padding:2rem;

    background:
    radial-gradient(circle at top left,
    rgba(20,184,166,.20),
    transparent 40%),

    radial-gradient(circle at bottom right,
    rgba(30,64,175,.15),
    transparent 45%),

    linear-gradient(
      135deg,
      #f8fbfd,
      #eef7f8
    );
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:2rem;
}

.header h1{
    color:#0b3c5d;
    margin:0;
    font-size:2.2rem;
}

.header p{
    color:#64748b;
}

.back{
    background:white;
    border:none;
    padding:.9rem 1.2rem;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
    color:#0b3c5d;
    box-shadow:0 10px 24px rgba(0,0,0,.08);
}

.form-card{
    background:white;
    border-radius:28px;
    padding:2rem;
    box-shadow:0 18px 40px rgba(0,0,0,.08);
}

.field{
    display:flex;
    flex-direction:column;
    margin-bottom:1.2rem;
}

.field label{
    margin-bottom:.5rem;
    font-weight:700;
    color:#0b3c5d;
}

.field input,
.field textarea,
.field select{
    border:1px solid #dbe3ea;
    border-radius:14px;
    padding:1rem;
    font-size:.95rem;
}

.field textarea{
    resize:vertical;
}

.metric-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(180px,1fr));
    gap:1rem;
}

.actions{
    display:flex;
    justify-content:flex-end;
    gap:1rem;
    margin-top:2rem;
}

.cancel{
    border:none;
    background:#e2e8f0;
    color:#334155;
    padding:1rem 1.5rem;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
}

.save{
    border:none;

    background:
    linear-gradient(
        135deg,
        #14b8a6,
        #0b3c5d
    );

    color:white;

    padding:1rem 1.5rem;

    border-radius:14px;

    font-weight:700;

    cursor:pointer;
}

.save:hover{
    transform:translateY(-2px);
}

@media(max-width:768px){

    .page{
        padding:1rem;
    }

    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:1rem;
    }

    .actions{
        flex-direction:column;
    }

    .save,
    .cancel{
        width:100%;
    }
}

</style>