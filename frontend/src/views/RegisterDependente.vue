<template>
    <div>
        <div v-if="loading">Carregando...</div>

        <div v-else-if="erro">Erro ao carregar tipo de dependente</div>

        <RegisterProfessor v-else-if="typeDependente == 'professor'"/>
        <RegisterCrianca v-else-if="typeDependente == 'crianca'"/>
        <RegisterRelatorio v-else-if="typeDependente == 'relatorio'"/>
        <RegisterAcompanhamento v-else-if="typeDependente == 'acompanhamento'"/>
        <RegisterSessao v-else-if="typeDependente == 'agenda'"/>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import RegisterProfessor from '@/components/register/dependentes/RegisterProfessor.vue';
import RegisterCrianca from '@/components/register/dependentes/RegisterCrianca.vue';
import RegisterRelatorio from '@/components/register/dependentes/RegisterRelatorio.vue';
import RegisterAcompanhamento from '@/components/register/dependentes/RegisterAcompanhamento.vue';
import RegisterSessao from '@/components/register/dependentes/RegisterSessao.vue';

const route = useRoute();

const typeDependente = ref(null);
const typeDependenteId = ref(null);

const erro = ref(false);
const loading = ref(true);

onMounted(async() => {
    try{
        typeDependente.value = route.params.typeDependente;
        typeDependenteId.value = route.params.id;
    }
    catch(e){
        erro.value = true;
    }
    finally{
        loading.value = false;
    }
});
</script>