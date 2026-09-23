<template>
<header class="header is-flex is-align-items-center is-justify-content-space-between">
    <div class="brand">
        <button
            v-if="route.meta.showBack"
            class="button is-small is-light mr-3"
            @click="voltar"
        >
            <--
        </button>
        <p class="title is-5">JudoCare</p>
    </div>



    <div class="breadcrumb-area">
        {{ breadCrumb || 'Dashboard' }}
    </div>

    <div class="user-area">
        <span class="username">{{ auth.usuario?.nome }}</span>
        <button class="button is-small is-warning is-light" @click="confirmaAcao">
            Sair
        </button>
    </div>
</header>
</template>

<script setup>
    import { useAuthStore } from '@/stores/authStore';
    import { useRouter } from 'vue-router';
    import { useRoute } from 'vue-router';
    import { computed } from 'vue';

    const auth = useAuthStore();
    const router = useRouter();
    const route = useRoute();

    const breadCrumb = computed(() => {
        if(route.meta.breadcrumb !== 'List') {
            return route.meta.breadcrumb || 'Dashboard';
        }
        return `${route.params.typeList} List` || 'Dashboard';
    });

    function sair() {
        auth.logout();
        router.push('/');
    }

    function confirmaAcao(){
        if(confirm('Deseja Realmente Sair?')){
            sair();
        }
    }

    function voltar(){
        if(window.history.length > 1){
            router.back();
        } else {
            router.push('/dashboard');
        }
    }
</script>

<style scoped>
.header {
  height: 72px; /* um pouco mais grosso */
  padding: 0 1.75rem;
  background-color: #1e293b;
  color: #ffffff;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}


/* Marca */
.brand .title {
  color: #14b8a6; /* verde água */
  margin: 0;
  font-weight: 600;
}

/* Breadcrumb central */
.breadcrumb-area {
  font-size: 0.95rem;
  font-weight: 500;
  color: #e5e7eb;
  background: rgba(255, 255, 255, 0.08);
  padding: 0.35rem 0.75rem;
  border-radius: 6px;
}

/* Área do usuário */
.user-area {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.username {
  font-size: 0.9rem;
  color: #e5e7eb;
}

/* Ajuste fino no botão Bulma */
.button.is-warning.is-light {
  background-color: #facc15;
  border: none;
  font-weight: 600;
}

.button.is-warning.is-light:hover {
  background-color: #eab308;
}
</style>