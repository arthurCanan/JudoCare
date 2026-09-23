<template>
  <section class="register-page">

    <div class="register-card">

      <div class="header">
        <h1>Cadastro da Família</h1>

        <p>
          Complete suas informações para começar a acompanhar o desenvolvimento da criança.
        </p>
      </div>

      <form
        @submit.prevent="handleStore"
        class="register-form"
      >

        <div class="field">
          <label>Nome do Responsável</label>

          <input
            v-model="nome_responsavel"
            type="text"
            placeholder="Digite o nome do responsável"
          >
        </div>

        <div class="field">
          <label>Telefone</label>

          <input
            v-model="telefone"
            type="text"
            placeholder="(51) 99999-9999"
          >
        </div>

        <div class="field">
          <label>Necessidades Especiais</label>

          <input
            v-model="necessidades_especiais"
            type="text"
            placeholder="Informe as necessidades especiais da criança"
          >
        </div>

        <div class="field">
          <label>Cidade</label>

          <input
            v-model="cidade"
            type="text"
            placeholder="Digite sua cidade"
          >
        </div>

        <div
          v-if="erro"
          class="error-box"
        >
          {{ erro }}
        </div>

        <button
          type="submit"
          class="submit-button"
        >
          Finalizar Cadastro
        </button>

      </form>

    </div>

  </section>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

import { store as familiaStore } from '@/api/services/FamiliaService'

import {
    getLoggedUser
} from '@/api/services/AuthService'

const nome_responsavel = ref('')
const telefone = ref('')
const necessidades_especiais = ref('')
const cidade = ref('')
const erro = ref(null)

const router = useRouter()

async function handleStore() {

    try {

        const responseUser =
            await getLoggedUser();

        await familiaStore(
            responseUser.user.sub,
            nome_responsavel.value,
            telefone.value,
            necessidades_especiais.value,
            cidade.value
        )

        router.push('/dashboard')

    } catch (error) {

        console.log(error)
        console.log(error.response)

        erro.value =
            'Erro ao finalizar cadastro.'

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
    radial-gradient(circle at top left,
      rgba(20,184,166,.20),
      transparent 35%),
    radial-gradient(circle at bottom right,
      rgba(11,60,93,.15),
      transparent 40%),
    linear-gradient(
      135deg,
      #f8fbfd,
      #eef7f8
    );
}

.register-card {
  width: 100%;
  max-width: 650px;

  background: white;

  border-radius: 30px;

  padding: 2.5rem;

  box-shadow:
    0 25px 60px rgba(15,23,42,.12);

  position: relative;
}

.register-card::before {
  content: '';

  position: absolute;

  top: 0;
  left: 0;
  right: 0;

  height: 8px;

  background:
    linear-gradient(
      90deg,
      #14b8a6,
      #0b3c5d,
      #facc15
    );

  border-radius: 30px 30px 0 0;
}

.header {
  text-align: center;
  margin-bottom: 2rem;
}

.header h1 {
  margin: 0;

  color: #0b3c5d;

  font-size: 2rem;

  font-weight: 900;
}

.header p {
  margin-top: .7rem;

  color: #64748b;

  line-height: 1.6;
}

.register-form {
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
}

.field {
  display: flex;
  flex-direction: column;
}

.field label {
  margin-bottom: .5rem;

  font-weight: 700;

  color: #0b3c5d;
}

.field input {
  padding: 1rem;

  border: 2px solid #e2e8f0;

  border-radius: 14px;

  font-size: .95rem;

  transition: .2s;
}

.field input:focus {
  outline: none;

  border-color: #14b8a6;

  box-shadow:
    0 0 0 4px
    rgba(20,184,166,.15);
}

.submit-button {
  margin-top: 1rem;

  border: none;

  padding: 1rem;

  border-radius: 14px;

  background:
    linear-gradient(
      135deg,
      #0b3c5d,
      #14527d
    );

  color: white;

  font-size: 1rem;

  font-weight: 800;

  cursor: pointer;

  transition: .25s ease;
}

.submit-button:hover {
  transform: translateY(-2px);

  box-shadow:
    0 12px 24px
    rgba(11,60,93,.25);
}

.error-box {
  background: #fff7ed;

  border-left: 4px solid #facc15;

  color: #92400e;

  padding: 1rem;

  border-radius: 12px;
}

@media(max-width:768px){

  .register-page {
    padding: 1rem;
  }

  .register-card {
    padding: 1.5rem;
  }

  .header h1 {
    font-size: 1.7rem;
  }
}

</style>