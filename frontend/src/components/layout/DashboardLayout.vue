<template>
  <div class="dashboard-layout">
    <!-- HEADER -->
    <Header />

    <!-- CONTEÚDO -->
    <div class="columns is-gapless is-fullheight">
      
      <!-- SIDEBAR -->
      <div class="column is-narrow">
        <Sidebar />
      </div>

      <!-- ÁREA PRINCIPAL -->
      <div class="column dashboard-content">
        <router-view />
      </div>

    </div>
  </div>
</template>

<script setup>
    import Header from '@/components/layout/Header.vue';
    import Sidebar from '@/components/layout/Sidebar.vue';
</script>

<style scoped>
.dashboard-layout {
  min-height: 100vh;
  background-color: #f8fafc; /* fundo geral claro */
}

.dashboard-content {
  padding: 2rem;
  background-color: #f8fafc; /* MESMO fundo da sidebar */
}
</style>
