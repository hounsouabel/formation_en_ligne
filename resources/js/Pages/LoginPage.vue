<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>Se connecter</h2>
        <form @submit.prevent="login">
          <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" v-model="email" required>
          </div>
          <div class="form-group password-input">
            <label for="motdepasse">Mot de passe</label>
            <input
              :type="passwordVisible ? 'text' : 'password'"
              id="motdepasse"
              v-model="motdepasse"
              required
            >
            <button
              type="button"
              class="toggle-password"
              @click="togglePasswordVisibility"
            >
              <font-awesome-icon :icon="passwordVisible ? faEyeSlash : faEye" />
            </button>
          </div>
          <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <p class="signup-link">Pas encore de compte ? <a href="/choixprofile" >Inscrivez-vous</a></p>
        <p class="forgot-password"><a href="#">Mot de passe oublié ?</a></p>
      </div>
    </section>
  </div>
</template>

<script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
  import { faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons';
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
  import '../Styles/Login.css';
</script>
<style>
.error-message {
  color: red;
  margin-top: 10px;
}
</style>
