<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>Inscription</h2>
        <form @submit.prevent="register">
          <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" v-model="nom" required />
          </div>
          <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" v-model="prenom" required />
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" v-model="email" required />
          </div>
          <div class="form-group">
            <label for="phone">Téléphone</label>
            <input type="text" id="phone" v-model="phone" required />
          </div>
          <div class="form-group">
            <label for="motdepasse">Mot de passe</label>
            <input type="password" id="motdepasse" v-model="motdepasse" required />
          </div>
          <div class="form-group">
            <label for="confirmation">Confirmer le mot de passe</label>
            <input type="password" id="confirmation" v-model="confirmation" required />
          </div>
          <button type="submit" class="btn-primary" :disabled="loading">S'inscrire</button>
          <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
          <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        </form>
      </div>
    </section>
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import axios from 'axios';

export default {
  name: "SignUpPage",
  components: {
    NavBar,
  },
  data() {
    return {
      nom: '',
      prenom: '',
      email: '',
      phone: '',
      motdepasse: '',
      confirmation: '',
      loading: false,
      successMessage: '',
      errorMessage: '',
    };
  },
  methods: {
    async register() {
      if (this.motdepasse !== this.confirmation) {
        this.errorMessage = "Les mots de passe ne correspondent pas.";
        return;
      }

      this.loading = true;
      this.errorMessage = '';
      this.successMessage = '';

      try {
        const response = await axios.post('/api/register', {
          nom: this.nom,
          prenom: this.prenom,
          email: this.email,
          phone: this.phone,
          motdepasse: this.motdepasse,
          motdepasse_confirmation: this.confirmation, // Nécessaire pour la validation "confirmed"
        });

        this.successMessage = response.data.message;
        this.loading = false;

        // Redirection après succès
        setTimeout(() => {
          window.location.href = '/';
        }, 1500);
      } catch (error) {
        if (error.response && error.response.data.errors) {
          this.errorMessage = Object.values(error.response.data.errors).flat().join(', ');
        } else {
          this.errorMessage = "Une erreur est survenue. Veuillez réessayer.";
        }
        this.loading = false;
      }
    },
  },
};
import '../Styles/SignUp.css';
</script>

  
  
