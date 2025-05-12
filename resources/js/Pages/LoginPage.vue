<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>Se connecter</h2>
        <form @submit.prevent="login">
          <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" v-model="email" required />
          </div>
          <div class="form-group">
            <label for="motdepasse">Mot de passe</label>
            <input type="password" id="motdepasse" v-model="motdepasse" required />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="loading">Se connecter</button>
          <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        </form>
        <p class="signup-link">Pas encore de compte ? <a href="/signup">Inscrivez-vous</a></p>
      </div>
    </section>
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import axios from 'axios';

export default {
  name: 'LoginPage',
  components: {
    NavBar,
  },
  data() {
    return {
      email: '',
      motdepasse: '',
      loading: false,
      errorMessage: '',
    };
  },
  methods: {
    async login() {
      this.loading = true;
      this.errorMessage = '';

      try {
        const response = await axios.post('/api/login', {
          email: this.email,
          password: this.motdepasse,
        });

        alert(response.data.message);
        this.loading = false;

        // Redirection après connexion réussie
        window.location.href = '/';
      } catch (error) {
        if (error.response && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          this.errorMessage = 'Une erreur est survenue. Veuillez réessayer.';
        }
        this.loading = false;
      }
    },
  },
};
</script>

<style>
.error-message {
  color: red;
  margin-top: 10px;
}
</style>