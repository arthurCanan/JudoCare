<template>
  <section class="login-page">
    <div class="login-container">

      <div class="card login-card">
        <button
            class="button is-small is-light mr-3 button-showBack"
            @click="voltar"
        >
            <
        </button>
        <div class="card-content">

          <h1 class="title has-text-centered brand">
            JudoCare
          </h1>

          <br>

          <p class="subtitle has-text-centered has-text-grey">
            Acesse sua conta
          </p>

          <form @submit.prevent="handleLogin">

            <!-- EMAIL -->
            <div class="field">
              <label class="label">Email</label>
              <div class="control">
                <input
                  class="input"
                  type="email"
                  v-model="email"
                  placeholder="seu@email.com"
                />
              </div>
            </div>

            <!-- SENHA -->
            <div class="field">
              <label class="label">Senha</label>
              <div class="control">
                <input
                  class="input"
                  type="password"
                  v-model="senha"
                  placeholder="••••••••"
                />
              </div>
            </div>

            <p v-if="erro" class="has-text-danger mb-3">
              {{ erro }}
            </p>

            <br><br>

            <button class="button is-primary is-fullwidth login-button">
              Entrar
            </button>
          </form>

        </div>
      </div>

    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'


const email = ref('')
const senha = ref('')
const erro = ref(null)

const auth = useAuthStore()
const router = useRouter()

async function handleLogin() {
  try {
    await auth.login(email.value, senha.value);
    router.push(`/dashboard`)
  } catch (error) {
  console.log(error)
  console.log(error.response)
  erro.value = 'Erro ao fazer login. Verifique suas credenciais.'
}
}

function voltar(){
        if(window.history.length < 1){
            router.back();
        } else {
            router.push('/');
        }
    }

</script>

<style scoped>

/* FUNDO BRANCO */
.login-page {
  background-color: #f0f0f0;
  min-height: 100vh;
  display: flex;
  align-items: flex-start; /* muda aqui */
  justify-content: center;
  padding-top: 8vh; /* distância do topo */
  
}

/* CONTAINER LIMITADO */
.login-container {
  width: 100%;
  max-width: 600px;
  height: 100vh;
  position: relative;
  padding: 1rem;
}

/* CARD */
.login-card {
  border-radius: 14px;
  box-shadow: 0 10px 25px rgba(10, 10, 10, 0.08);
  border-top: 6px solid #3fbac2; /* verde água */
  background-color: #ffffff;
  position: absolute;
  top: 170px;
  width: 100%;
}

.label {
  color: #192a4b;
  font-size: 20px;
  font-weight: 700;
}

.input {
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
}

.input:focus {
  border-color: #3fbac2;
  box-shadow: 0 0 0 0.125em rgba(63,186,194,0.25);
}

/* MARCA */
.brand {
  color: #192a4b;
  font-weight: 700;
}

/* BOTÃO */
.login-button {
  background-color: #3fbac2;
  color: white;
  border: none;
  font-weight: 600;
}

.login-button:hover {
  background-color: #2fa7af;
}

.button-showBack{
  background-color: #ffffff;
  font-size: 20px;
  border-radius: 100px;
  margin-top: 10px;
}

.button-showBack:hover{
  border-radius: 100px;
}

</style>