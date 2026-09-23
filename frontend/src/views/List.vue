<template>
    <div>
        <component :is="componentAtual"/>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import ProfessoresList from '@/components/list/ProfessoresList.vue';
import MatriculasList from '@/components/list/MatriculasList.vue';
import SolicitacoesList from '@/components/list/SolicitacoesList.vue';
import CriancasList from '@/components/list/CriancasList.vue';
import AcompanhamentosList from '@/components/list/AcompanhamentosList.vue';
import AgendaList from '@/components/list/AgendaList.vue';
import AcompanhamentosPsicoList from '@/components/list/AcompanhamentosPsicoList.vue';
import RelatoriosList from '@/components/list/RelatoriosList.vue';
import RelatorioFamiliaList from '@/components/list/RelatorioFamiliaList.vue';
import RelatoriosAcademia from '@/components/list/RelatoriosAcademia.vue';

const route = useRoute();

const componentsMap = {
    'professores': ProfessoresList,
    'matriculas': MatriculasList,
    'solicitacoes': SolicitacoesList,
    'criancas': CriancasList,
    'acompanhamentos': AcompanhamentosList,
    'acompanhamentosPsico': AcompanhamentosPsicoList,
    'agenda': AgendaList,
    'relatorios': RelatoriosList,
    'relatoriosFamilia': RelatorioFamiliaList,
    'relatoriosAcademia': RelatoriosAcademia
};

const componentAtual = computed(() => {
    return componentsMap[route.params.typeList] || null;
});

</script>