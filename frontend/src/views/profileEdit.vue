<template>
    <ProfileEditAcademia v-if="typeProfileEdit === 'academia'"></ProfileEditAcademia>
</template>

<script setup>
import ProfileEditAcademia from '@/components/profileEdit/profileEditAcademia.vue';
import { useRoute } from 'vue-router';
import { ref, onMounted } from 'vue';

    const route = useRoute();

    const typeProfileEdit = ref(null);

    const loading = ref(true);
    const erro = ref(false);

    onMounted(async() => {
        try {
        typeProfileEdit.value = route.params.typeProfile;
        } catch (e) {
            erro.value = true;
        } finally {
            loading.value = false;
        }
        
    });
</script>