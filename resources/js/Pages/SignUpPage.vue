<template>
    <div class="auth-page">
      <NavBar />
      <section class="auth-section">
        <div class="auth-container">
          <h2>Créer un compte</h2>
          <form @submit.prevent="register">
            <div class="form-group">
              <label for="nom">Nom</label>
              <input type="text" id="nom" v-model="nom" required>
            </div>
            <div class="form-group">
              <label for="prenom">Prénom</label>
              <input type="text" id="prenom" v-model="prenom" required>
            </div>
            <div class="form-group">
              <label for="email">Adresse e-mail</label>
              <input type="email" id="email" v-model="email" required>
            </div>
            <div class="form-group">
              <label for="email">Numero de télephone</label>
              <input type="phone" id="phone" v-model="phone" required>
            </div>
            <div class="form-group">
              <label for="motdepasse">Mot de passe</label>
              <input type="password" id="motdepasse" v-model="motdepasse" required>
            </div>
            <div class="form-group">
              <label for="confirmation">Confirmer le mot de passe</label>
              <input type="password" id="confirmation" v-model="confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary">S'inscrire</button>
          </form>
          <p class="login-link">Déjà un compte ? <a href="/login">Connectez-vous</a></p>
        </div>
      </section>
     
    </div>
  </template>
  
  <script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  export default {
    name: "SignUpPage",
    components:{
    NavBar
    },
    data() {
      return {
        nom: '',
        prenom: '',
        email: '',
        motdepasse: '',
        confirmation: '',
        errorMessage: '',
        successMessage: '',
        loading: false,
      };
    },

    methods: {
      register() {
        this.errorMessage = '';
      this.successMessage = '';
      this.loading = true;

      if (this.motdepasse !== this.confirmation) {
        this.errorMessage = "Les mots de passe ne correspondent pas.";
        this.loading = false;
        return;
      }

      const userData = {
        nom: this.nom,
        prenom: this.prenom,
        email: this.email,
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
          // Vous pouvez personnaliser l'affichage des erreurs ici
          this.loading = false;
        },
      });
      }
    },
  };
  import '../Styles/SignUp.css';
  </script>
  
  