<template>
  <div class="auth-page">
    <NavBar />
    <section>
      <div>
        <div class="auth-layout">
          <!-- Image Column -->
          <div class="auth-image">
            <div class="welcome-text">
              <h1>Bienvenue sur <span>Agrivision</span></h1>
              <p>Connectez-vous pour accéder à vos formations et ressources.</p>
            </div>
            <img :src="connexion_image" alt="Image de connexion" />
          </div>

          <!-- Form Column -->
          <div class="auth-form">
            <h2>Se connecter</h2>
            <form @submit.prevent="login">
              <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" v-model="email" required />
              </div>
              <div class="form-group password-input">
                <label for="motdepasse">Mot de passe</label>
                <input
                  :type="passwordVisible ? 'text' : 'password'"
                  id="motdepasse"
                  v-model="motdepasse"
                  required
                />
                <font-awesome-icon
                  :icon="passwordVisible ? faEyeSlash : faEye"
                  class="eye-icon"
                  @click="togglePasswordVisibility"
                  
                />
              </div>
              <button type="submit" class="btn-primary" :disabled="loading">
                Se connecter
              </button>
              <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            </form>
            <p class="signup-link">
              Pas encore de compte ? <a href="/choixprofile">Inscrivez-vous</a>
            </p>
            <p class="forgot-password">
              <a href="#">Mot de passe oublié ?</a>
            </p>
          </div>
        </div>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons';
import axios from 'axios';
import connexion_image from '../../images/connexion-image.png';

export default {
  name: 'LoginPage',
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon,
  },
  data() {
    return {
      email: '',
      motdepasse: '',
      passwordVisible: false,
      loading: false,
      errorMessage: '',
      faEye,
      faEyeSlash,
      connexion_image,
    };
  },
  methods: {
    togglePasswordVisibility() {
      this.passwordVisible = !this.passwordVisible;
    },
    async login() {
      this.loading = true;
      this.errorMessage = '';

      // Vérification admin en dur
      if (
        this.email === 'hounsouabel24@gmail.com' &&
        this.motdepasse === 'JOYEUX2005'
      ) {
        window.location.href = '/dashboard-admin';
        return;
      }

      try {
        const response = await axios.post('/api/login', {
          email: this.email,
          password: this.motdepasse,
        });

        // Redirection selon le backend
        window.location.href = response.data.redirect_url;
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