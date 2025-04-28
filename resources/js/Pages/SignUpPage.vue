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
  </script>
  
  <style scoped>
  .auth-page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }
  
  .auth-section {
    flex-grow: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem 5%;
    background-color: #f5f7fa;
  }
  
  .auth-container {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
  }
  
  .auth-container h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
  }
  
  .form-group {
    margin-bottom: 1rem;
  }
  
  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--dark-color);
    font-weight: 500;
  }
  
  .form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
  }
  
  .btn-primary {
    display: block;
    width: 100%;
    padding: 0.75rem;
    background-color: #103F69;
    color: white;
    border: none;
    border-radius: 5px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .btn-primary:hover {
    background-color:  #103F69;
  }
  
  .login-link {
    text-align: center;
    margin-top: 1rem;
    color: #7f8c8d;
    font-size: 0.9rem;
  }
  
  .login-link a {
    color:  #103F69;
    text-decoration: none;
    font-weight: 500;
  }
  
  .login-link a:hover {
    text-decoration: underline;
  }
  
  /* Style pour le bouton actif dans la navigation */
  .auth-buttons .active {
    background-color:  #103F69;
    color: white;
  }
  
  .auth-buttons .active:hover {
    background-color:  #103F69;
    color: white;
  }
  </style>