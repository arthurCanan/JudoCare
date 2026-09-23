<template>
        <main>
            <DashboardFamilia v-if="tipoUsuario === 'FAMILIA'" />
            <DashboardPsicologo v-if="tipoUsuario === 'PSICOLOGO'" />
            <DashboardAcademia v-if="tipoUsuario === 'ACADEMIA'" />
        </main>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useAuthStore } from '@/stores/authStore';

import DashboardFamilia from '@/components/dashboard/DashboardFamilia.vue';
import DashboardPsicologo from '@/components/dashboard/DashboardPsicologo.vue';
import DashboardAcademia from '@/components/dashboard/DashboardAcademia.vue';

const auth = useAuthStore();
const tipoUsuario = computed(() => auth.usuario?.tipo_usuario ?? null);
</script>

