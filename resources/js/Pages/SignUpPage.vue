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
    <Footer />
  </div>
</template>

<script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  import Footer from '/resources/js/Pages/Footer.vue';
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
  import { faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons';

  export default {
    name: "SignUpPage",
    components: {
      NavBar,
      Footer,
      FontAwesomeIcon,
    },
    data() {
      return {
        nom: '',
        prenom: '',
        email: '',
        phone: '',
        motdepasse: '',
        confirmation: '',
        errorMessage: '',
        successMessage: '',
        loading: false,
        passwordVisible: false,
        confirmationVisible: false,
        faEye,
        faEyeSlash,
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
      },
      togglePasswordVisibility() {
        this.passwordVisible = !this.passwordVisible;
      },
      toggleConfirmationVisibility() {
        this.confirmationVisible = !this.confirmationVisible;
      },
    },
  };
  import '../Styles/SignUp.css';
</script>


