<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-containers">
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

  export default {
    name: 'LoginPage',
    components: {
      NavBar,
      FontAwesomeIcon,
    },
    data() {
      return {
        email: '',
        motdepasse: '',
        passwordVisible: false,
        faEye,
        faEyeSlash,
      };
    },
    methods: {
      login() {
        // ... votre logique de connexion ...
      },
      togglePasswordVisibility() {
        this.passwordVisible = !this.passwordVisible;
      },
    },
  };
  import '../Styles/Login.css';
</script>

