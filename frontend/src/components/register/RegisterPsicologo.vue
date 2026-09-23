<template>

<div class="register-page">

    <div class="register-card">

        <div class="header">

            <h1>Cadastro do Psicólogo</h1>

            <p>
                Complete suas informações profissionais para começar a utilizar a plataforma.
            </p>

        </div>

        <form @submit.prevent="handleStore">

            <div class="field">

                <label for="nome">
                    Nome Completo
                </label>

                <input
                    v-model="nome"
                    type="text"
                    id="nome"
                    placeholder="Digite seu nome"
                >

            </div>

            <div class="field">

                <label for="crp">
                    CRP
                </label>

                <input
                    v-model="crp"
                    type="text"
                    id="crp"
                    placeholder="Ex: 07/12345"
                >

            </div>

            <div class="field">

                <label for="especialidade">
                    Especialidade
                </label>

                <input
                    v-model="especialidade"
                    type="text"
                    id="especialidade"
                    placeholder="Ex: Psicologia Infantil"
                >

            </div>

            <div class="field">

                <label for="cidade">
                    Cidade
                </label>

                <input
                    v-model="cidade"
                    type="text"
                    id="cidade"
                    placeholder="Ex: Porto Alegre"
                >

            </div>

            <div
                v-if="erro"
                class="error"
            >
                {{ erro }}
            </div>

            <button
                type="submit"
                class="submit-btn"
            >
                Finalizar Cadastro
            </button>

        </form>

    </div>

</div>

</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { store as psicoStore } from '@/api/services/PsicologoService'

const nome = ref('')
const crp = ref('')
const especialidade = ref('')
const cidade = ref('')
const erro = ref(null)

const auth = useAuthStore()
const router = useRouter()

/*console.log({
  id_usuario: auth.usuario.id_usuario,
  nome: nome.value,
  crp: crp.value,
  especialidade: especialidade.value,
  cidade: cidade.value
})*/


async function handleStore() {
  try {
    await psicoStore(
        auth.usuario.id_usuario,
        nome.value,
        crp.value,
        especialidade.value,
        cidade.value
    )
    router.push(`/dashboard`)
  } catch (error) {
  console.log(error)
  console.log(error.response)
  erro.value = 'Erro ao fazer login. Verifique suas credenciais.'
}
}

</script>

<style scoped>

.register-page{

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:2rem;

    background:
    radial-gradient(
        circle at top left,
        rgba(20,184,166,.20),
        transparent 35%
    ),

    radial-gradient(
        circle at bottom right,
        rgba(11,60,93,.15),
        transparent 40%
    ),

    linear-gradient(
        135deg,
        #f8fbfd,
        #eef7f8
    );
}

.register-card{

    width:100%;
    max-width:650px;

    background:white;

    padding:2.5rem;

    border-radius:28px;

    box-shadow:
    0 20px 40px
    rgba(15,23,42,.08);

    border-top:8px solid #14b8a6;
}

.header{

    text-align:center;

    margin-bottom:2rem;
}

.header h1{

    color:#0b3c5d;

    font-size:2rem;

    font-weight:900;

    margin:0;
}

.header p{

    margin-top:.75rem;

    color:#64748b;

    line-height:1.5;
}

form{

    display:flex;
    flex-direction:column;

    gap:1.2rem;
}

.field{

    display:flex;
    flex-direction:column;
}

.field label{

    margin-bottom:.45rem;

    font-weight:700;

    color:#0b3c5d;
}

.field input{

    padding:1rem;

    border:2px solid #e2e8f0;

    border-radius:14px;

    font-size:.95rem;

    transition:.2s;
}

.field input:focus{

    outline:none;

    border-color:#14b8a6;

    box-shadow:
    0 0 0 4px
    rgba(20,184,166,.15);
}

.submit-btn{

    margin-top:.8rem;

    border:none;

    background:
    linear-gradient(
        135deg,
        #0b3c5d,
        #14527d
    );

    color:white;

    padding:1rem;

    border-radius:14px;

    font-size:1rem;

    font-weight:800;

    cursor:pointer;

    transition:.2s;

    box-shadow:
    0 12px 24px
    rgba(11,60,93,.18);
}

.submit-btn:hover{

    transform:translateY(-2px);

    background:
    linear-gradient(
        135deg,
        #14527d,
        #0b3c5d
    );
}

.error{

    background:#fef3c7;

    color:#92400e;

    padding:1rem;

    border-radius:12px;

    border-left:5px solid #facc15;

    font-weight:600;
}

@media(max-width:768px){

    .register-page{

        padding:1rem;
    }

    .register-card{

        padding:1.5rem;
    }

    .header h1{

        font-size:1.7rem;
    }
}

</style>