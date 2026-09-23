<template>
  <section class="landing-page">

    <!-- HERO -->
    <section class="hero">

      <div class="hero-content">

        <span class="hero-tag">
          Inclusão • Desenvolvimento • Judô
        </span>

        <h1>
          Conectando famílias, academias e profissionais através do judô
        </h1>

        <p class="hero-description">
          O JudoCare aproxima famílias, academias e psicólogos em uma única
          plataforma, facilitando o acompanhamento e o desenvolvimento das
          crianças.
        </p>

        <div class="hero-buttons">

          <button
            class="btn-primary"
            @click="redirectLogin"
          >
            Entrar
          </button>

          <button
            class="btn-secondary"
            @click="redirectRegister"
          >
            Cadastrar
          </button>

        </div>

      </div>


    </section>

    <!-- ESTATÍSTICAS -->
    <section class="stats">

      <div class="stat-card">
        <h3>3 Perfis</h3>
        <p>Famílias, Academias e Psicólogos</p>
      </div>

      <div class="stat-card">
        <h3>100%</h3>
        <p>Informações centralizadas</p>
      </div>

      <div class="stat-card">
        <h3>24h</h3>
        <p>Acesso online aos dados</p>
      </div>

    </section>

    <!-- COMO FUNCIONA -->
    <section class="section">

      <h2>Como Funciona</h2>

      <div class="cards">

        <div class="card card-1">

          <span class="step-number">1</span>

          <h3>Cadastre-se</h3>

          <p>
            Crie sua conta como família, academia ou psicólogo.
          </p>

        </div>

        <div class="card card-2">

          <span class="step-number">2</span>

          <h3>Encontre Academias</h3>

          <p>
            Visualize academias cadastradas e preparadas para receber crianças.
          </p>

        </div>

        <div class="card card-3">

          <span class="step-number">3</span>

          <h3>Acompanhe a Evolução</h3>

          <p>
            Tenha acesso aos acompanhamentos realizados pelos profissionais.
          </p>

        </div>

      </div>

    </section>

    <!-- BENEFÍCIOS -->
    <section class="benefits">

      <div class="section">

        <h2>Benefícios da Plataforma</h2>

        <div class="benefits-grid">

          <div class="benefit-card">

            <h3>Famílias</h3>

            <ul>
              <li>✓ Busca simplificada de academias</li>
              <li>✓ Histórico da criança</li>
              <li>✓ Acompanhamento profissional</li>
              <li>✓ Comunicação centralizada</li>
            </ul>

          </div>

          <div class="benefit-card">

            <h3>Academias</h3>

            <ul>
              <li>✓ Gestão de matrículas</li>
              <li>✓ Controle de alunos</li>
              <li>✓ Maior visibilidade</li>
              <li>✓ Comunicação facilitada</li>
            </ul>

          </div>

          <div class="benefit-card">

            <h3>Psicólogos</h3>

            <ul>
              <li>✓ Registro de acompanhamentos</li>
              <li>✓ Histórico integrado</li>
              <li>✓ Relatórios organizados</li>
              <li>✓ Trabalho colaborativo</li>
            </ul>

          </div>

        </div>

      </div>

    </section>

    <!-- SOBRE -->
    <section class="about">

      <div class="about-content">

        <div class="about-text">

          <h2>Por que o Judô?</h2>

          <p>
            O judô é muito mais do que um esporte. Ele contribui para o
            desenvolvimento físico, emocional e social, fortalecendo valores
            como respeito, disciplina, concentração e convivência.
          </p>

          <p>
            O JudoCare busca utilizar esses benefícios para aproximar famílias
            e profissionais em um ambiente seguro e organizado.
          </p>

        </div>

        <div class="about-image placeholder">

          <img src="../assets/images/pqJudo.jpeg" alt="Criancas sentadas em tatame rindo e brincando">
          

        </div>

      </div>

    </section>

    <!-- CTA -->
    <section class="cta">

      <h2>
        Faça parte da rede JudoCare
      </h2>

      <p>
        Conectando pessoas, promovendo inclusão e fortalecendo o desenvolvimento
        através do judô.
      </p>

      <button
        class="btn-cta"
        @click="redirectRegister"
      >
        Começar Agora
      </button>

    </section>

    <!-- RODAPÉ -->
    <footer class="footer">

      <h3>JudoCare</h3>

      <p>
        Conectando famílias, academias e profissionais.
      </p>

      <span>
        © 2026 JudoCare
      </span>

    </footer>

  </section>
</template>

<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

function redirectLogin() {
  router.push('/login');
}

function redirectRegister() {
  router.push('/register');
}
</script>

<style scoped>

.landing-page {
  min-height: 100vh;
  background: #ffffff;
}

/* HERO */

.hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 60px;

  padding: 100px 10%;

  background: linear-gradient(
    135deg,
    #0f2744,
    #16385f
  );

  color: white;
}

.hero-content {
  flex: 1;
}

.hero-tag {
  display: inline-block;

  background: rgba(255,255,255,0.15);

  padding: 8px 16px;

  border-radius: 999px;

  margin-bottom: 20px;

  font-size: .9rem;
}

.hero h1 {
  font-size: 3.8rem;
  line-height: 1.1;
  margin-bottom: 25px;
}

.hero-description {
  font-size: 1.15rem;
  line-height: 1.8;
  max-width: 650px;
}

.hero-buttons {
  display: flex;
  gap: 15px;
  margin-top: 35px;
}

.hero-image {
  flex: 1;
}

/* BOTÕES */

.btn-primary,
.btn-secondary,
.btn-cta {
  border: none;
  cursor: pointer;
  font-weight: bold;
  border-radius: 12px;
  padding: 14px 28px;
  transition: .3s;
}

.btn-primary {
  background: #ffc857;
  color: #0f2744;
}

.btn-secondary {
  background: #2ec4b6;
  color: white;
}

.btn-cta {
  background: #ffc857;
  color: #0f2744;
  font-size: 1rem;
}

.btn-primary:hover,
.btn-secondary:hover,
.btn-cta:hover {
  transform: translateY(-3px);
}

/* PLACEHOLDERS */

.placeholder {
  min-height: 350px;

  border: 3px dashed #2ec4b6;

  border-radius: 20px;

  display: flex;
  justify-content: center;
  align-items: center;

  text-align: center;

  color: #2ec4b6;

  font-weight: bold;

  background: rgba(255,255,255,0.08);
}

.map-placeholder {
  min-height: 450px;
  background: white;
}

/* ESTATÍSTICAS */

.stats {
  display: flex;
  justify-content: center;
  gap: 25px;

  margin-top: -45px;
  padding: 0 10%;
}

.stat-card {
  flex: 1;

  background: white;

  border-radius: 18px;

  padding: 25px;

  text-align: center;

  box-shadow: 0 8px 25px rgba(0,0,0,.08);
}

.stat-card h3 {
  color: #0f2744;
  margin-bottom: 10px;
}

.stat-card p {
  color: #666;
}

/* SEÇÕES */

.section {
  padding: 90px 10%;
}

.section h2 {
  text-align: center;
  color: #0f2744;
  font-size: 2.2rem;
  margin-bottom: 50px;
}

/* COMO FUNCIONA */

.cards {
  display: flex;
  gap: 25px;
}

.card {
  flex: 1;

  background: white;

  padding: 30px;

  border-radius: 18px;

  box-shadow: 0 6px 20px rgba(0,0,0,.08);
}

.card-1 {
  border-top: 6px solid #2ec4b6;
}

.card-2 {
  border-top: 6px solid #ffc857;
}

.card-3 {
  border-top: 6px solid #0f2744;
}

.step-number {
  width: 45px;
  height: 45px;

  display: flex;
  align-items: center;
  justify-content: center;

  border-radius: 50%;

  background: #2ec4b6;

  color: white;

  font-weight: bold;

  margin-bottom: 20px;
}

.card h3 {
  color: #0f2744;
  margin-bottom: 15px;
}

.card p {
  color: #555;
  line-height: 1.6;
}

/* BENEFÍCIOS */

.benefits {
  background: #eef8f7;
}

.benefits-grid {
  display: flex;
  gap: 25px;
}

.benefit-card {
  flex: 1;

  background: white;

  padding: 30px;

  border-radius: 18px;

  box-shadow: 0 6px 20px rgba(0,0,0,.08);
}

.benefit-card h3 {
  color: #0f2744;
  margin-bottom: 20px;
}

.benefit-card ul {
  list-style: none;
  padding: 0;
}

.benefit-card li {
  margin-bottom: 12px;
  color: #444;
}

/* SOBRE */

.about {
  background: white;
}

.about-content {
  display: flex;
  gap: 50px;
  align-items: center;

  padding: 90px 10%;
}

.about-text {
  flex: 1;
}

.about-text h2 {
  color: #0f2744;
  margin-bottom: 20px;
  font-size: 2.2rem;
}

.about-text p {
  color: #555;
  line-height: 1.9;
  margin-bottom: 20px;
}

.about-image {
  flex: 1;
  background: #f8fffe;
}

/* MAPA */

.map-section {
  background: #f4f8fb;
}

/* CTA */

.cta {
  padding: 100px 10%;

  text-align: center;

  background: linear-gradient(
    135deg,
    #0f2744,
    #2ec4b6
  );

  color: white;
}

.cta h2 {
  font-size: 2.5rem;
  margin-bottom: 20px;
}

.cta p {
  max-width: 700px;
  margin: 0 auto 35px;
  line-height: 1.8;
}

/* FOOTER */

.footer {
  background: #08182c;

  color: white;

  text-align: center;

  padding: 40px 20px;
}

.footer h3 {
  margin-bottom: 10px;
}

.footer p {
  margin-bottom: 10px;
  color: #c9d2dc;
}

.footer span {
  color: #8fa3b8;
}

/* RESPONSIVO */

@media (max-width: 900px) {

  .hero,
  .cards,
  .benefits-grid,
  .about-content {
    flex-direction: column;
  }

  .hero {
    text-align: center;
  }

  .hero-buttons {
    justify-content: center;
  }

  .hero h1 {
    font-size: 2.8rem;
  }

  .stats {
    flex-direction: column;
  }

}
</style>