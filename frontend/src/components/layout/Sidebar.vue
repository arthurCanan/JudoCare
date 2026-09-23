<template>
<aside class="menu sidebar">
  <ul class="menu-list">
    <li v-for="item in menu" :key="item.label">
      <router-link
        :to="item.to"
        class="sidebar-link"
      >
        {{ item.label }}
      </router-link>
    </li>
  </ul>
</aside>

</template>


<script setup>
    import { useAuthStore } from '@/stores/authStore';
    import { computed } from 'vue';

    const auth = useAuthStore();
    const menu = computed(() => {
        switch (auth.tipoUsuario){
            case 'FAMILIA':
                return [
                    { label: 'Início', to: '/dashboard' },
                    { label: 'Minhas Crianças', to: '/dashboard/criancas' },
                    { label: 'Acompanhamentos', to: '/dashboard/acompanhamentos' },
                    { label: 'Relatórios', to: '/dashboard/relatoriosFamilia' },
                    { label: 'Solicitar Matrícula', to: '/dashboard/matricula/solicitacao'}
                ];
  
            case 'PSICOLOGO':
              return [
                  { label: 'Início', to: '/dashboard' },
                  { label: 'Acompanhamentos', to: '/dashboard/acompanhamentosPsico' },
                  { label: 'Relatórios', to: '/dashboard/relatorios' },
                  { label: 'Agenda Completa', to: '/dashboard/agenda' }
              ];
            
            case 'ACADEMIA':
                return [
                    { label: 'Início', to: '/dashboard' },
                    { label: 'Matrículas', to: '/dashboard/matriculas' },
                    { label: 'Professores', to: '/dashboard/professores' },
                    { label: 'solicitações', to: '/dashboard/solicitacoes'},
                    { label: 'Relatórios', to: '/dashboard/relatoriosAcademia' }
                ];


            default:
                return [];
        }
    })

</script>

<style scoped>
.sidebar {
  width: 250px;
  background-color: #f8fafc;
  padding: 1.25rem;
  border-right: 1px solid #e5e7eb;
  min-height: 100vh;
}

.menu-label {
  color: #64748b;
  font-size: 0.75rem;
  letter-spacing: 0.05em;
  margin-bottom: 0.75rem;
}

.sidebar-link {
  margin-bottom: 4vh;  
  padding: 0.9rem 1rem;
  font-size: 1rem;
  border-radius: 10px;
  color: #5b7db5;
}

.sidebar-link:hover {
  background-color: #e2f6f7;
}

.router-link-active {
  background-color: #1e293b;
  color: #3fbac2;
}

</style>