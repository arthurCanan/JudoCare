<template>
  <div >
    <DetailsMatricula v-if="typeDetail === 'matricula'"/>
    <DetailsProfessor v-else-if="typeDetail === 'professor'"/>
    <DetailsCrianca v-else-if="typeDetail === 'crianca'"/>
  </div>
</template>

<script setup>
import DetailsCrianca from '@/components/details/DetailsCrianca.vue';
import DetailsMatricula from '@/components/details/DetailsMatricula.vue';
import DetailsProfessor from '@/components/details/DetailsProfessor.vue';
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const typeDetail = ref(null);

const loading = ref(true);
const erro = ref(false);

onMounted(async() => {
    try {
       typeDetail.value = route.params.typeDetail;
    } catch (e) {
        erro.value = true;
    } finally {
        loading.value = false;
    }
    
});
</script>