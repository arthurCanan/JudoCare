<template>
    <main v-if="tipoUsuario">
        <RegisterFamilia v-if="tipoUsuario == 'FAMILIA'"/>
        <RegisterAcademia v-if="tipoUsuario == 'ACADEMIA'"/>
        <RegisterPsicologo v-if="tipoUsuario == 'PSICOLOGO'"/>
    </main>
</template>

<script setup>
    import { computed, onMounted } from 'vue';
    import { useAuthStore } from '@/stores/authStore';

    import RegisterFamilia from '@/components/register/RegisterFamilia.vue';
    import RegisterAcademia from '@/components/register/RegisterAcademia.vue';
    import RegisterPsicologo from '@/components/register/RegisterPsicologo.vue';

    const auth = useAuthStore();

    const tipoUsuario = computed(() => auth.tipoUsuario ?? null);

    onMounted(() => {
        console.log('Tipo de usuário:', auth.tipoUsuario);
        console.log('Usuário completo:', auth.usuario);
        console.log("Store na nova tela:", auth.usuario)
    })
</script>