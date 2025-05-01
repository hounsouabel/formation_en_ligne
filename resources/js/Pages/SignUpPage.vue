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
import { Inertia } from '@inertiajs/inertia';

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
    register() {
      if (this.motdepasse !== this.confirmation) {
        this.errorMessage = "Les mots de passe ne correspondent pas.";
        return;
      }

      this.loading = true;

      const userData = {
        nom: this.nom,
        prenom: this.prenom,
        email: this.email,
        phone: this.phone,
        motdepasse: this.motdepasse,
      };

      Inertia.post('/register', userData, {
        onSuccess: () => {
          this.successMessage = "Inscription réussie ! Redirection en cours...";
          this.loading = false;
          setTimeout(() => {
            Inertia.visit('/');
          }, 1500);
        },
        onError: (errors) => {
          this.errorMessage = "Erreur lors de l'inscription.";
          this.loading = false;
        },
      });
    },
  },
};
</script>

<style scoped>
.auth-page {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.auth-section {
  flex-grow: 1;
}

.auth-container {
  max-width: 400px;
  margin: 0 auto;
  padding: 20px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
}

.form-group input {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.btn-primary {
  width: 100%;
  padding: 10px;
  background-color: #007bff;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn-primary:disabled {
  background-color: #ccc;
}

.success-message {
  color: green;
  margin-top: 10px;
}

.error-message {
  color: red;
  margin-top: 10px;
}
</style>