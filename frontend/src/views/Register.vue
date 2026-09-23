<template>
  <section class="register-page">

    <div class="register-card">

      <button
        class="back-button"
        @click="voltar"
      >
        ← Voltar
      </button>

      <div class="header">
        <h1>Criar Conta</h1>
        <p>
          Cadastre-se para utilizar a plataforma JudoCare
        </p>
      </div>

      <form
        @submit.prevent="handleRegister"
        class="register-form"
      >

        <div class="field">
          <label>Nome</label>
          <input
            type="text"
            v-model="nome"
            placeholder="Digite seu nome"
          >
        </div>

        <div class="field">
          <label>Email</label>
          <input
            type="email"
            v-model="email"
            placeholder="Digite seu email"
          >
        </div>

        <div class="field">
          <label>Senha</label>
          <input
            type="password"
            v-model="senha"
            placeholder="Digite sua senha"
          >
        </div>

        <div class="field">
          <label>Categoria</label>

          <select v-model="tipo_usuario">
            <option value="">
              Selecione
            </option>

            <option value="ACADEMIA">
              Academia
            </option>

            <option value="FAMILIA">
              Família
            </option>

            <option value="PSICOLOGO">
              Psicólogo
            </option>
          </select>
        </div>

        <div
          v-if="erro"
          class="error-box"
        >
          {{ erro }}
        </div>

        <button
          type="submit"
          class="register-button"
        >
          Cadastrar
        </button>

      </form>

    </div>

  </section>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const email = ref('')
const senha = ref('')
const nome = ref('')
const tipo_usuario = ref('')
const erro = ref(null)

const auth = useAuthStore()
const router = useRouter()

async function handleRegister() {
  try {
    await auth.register(
      nome.value,
      email.value,
      senha.value,
      tipo_usuario.value
    )

    await auth.login(
      email.value,
      senha.value
    )

    router.push('/register/info')

  } catch (error) {
    console.log(error)
    console.log(error.response)

    erro.value =
      'Erro ao cadastrar usuário. Verifique os dados informados.'
  }
}

function voltar() {
  if (window.history.length < 1) {
    router.back()
  } else {
    router.push('/')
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
  max-width: 520px;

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

.back-button {
  border: none;

  background: #f1f5f9;

  color: #0b3c5d;

  padding: .8rem 1rem;

  border-radius: 12px;

  font-weight: 700;

  cursor: pointer;

  margin-bottom: 1.5rem;

  transition: .2s;
}

.back-button:hover {
  background: #0b3c5d;
  color: white;
}

.header {
  text-align: center;
  margin-bottom: 2rem;
}

.header h1 {
  color: #0b3c5d;
  font-size: 2rem;
  font-weight: 900;
  margin-bottom: .5rem;
}

.header p {
  color: #64748b;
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
  margin-bottom: .45rem;

  color: #0b3c5d;

  font-weight: 700;
}

.field input,
.field select {
  padding: 1rem;

  border: 2px solid #e2e8f0;

  border-radius: 14px;

  font-size: .95rem;

  transition: .2s;
}

.field input:focus,
.field select:focus {
  outline: none;

  border-color: #14b8a6;

  box-shadow:
    0 0 0 4px
    rgba(20,184,166,.15);
}

.register-button {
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

  font-weight: 800;

  font-size: 1rem;

  cursor: pointer;

  transition: .2s;
}

.register-button:hover {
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

  font-size: .9rem;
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