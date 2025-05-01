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
            <div class="form-group">
              <label for="motdepasse">Mot de passe</label>
              <input type="password" id="motdepasse" v-model="motdepasse" required>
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
  export default {
    name: 'LoginPage',
    components: {
    NavBar
  },
    data() {
      return {
        email: '',
        motdepasse: '',
      };
    },
    methods: {
      login() {

        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
          alert('CSRF token manquant. Veuillez vérifier votre configuration.');
          return;
      }
        const userData = {
          email: this.email,
          password: this.motdepasse,
        };
  
        console.log('Tentative de connexion avec:', this.email, this.motdepasse);
  
        // Envoyer une requête POST au backend
        fetch('/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
          },
          body: JSON.stringify(userData),
        })
        .then(response => response.json())
      .then(data => {
        if (data.message === 'Connexion réussie !') {
          alert(data.message);
          window.location.href = '/'; // Rediriger vers la page d'accueil
        } else {
          alert(data.message); // Afficher un message d'erreur
       }
      })
      .catch(error => {
        console.error('Erreur lors de la connexion :', error);
        alert('Une erreur s\'est produite.');
      });
      },
    },
  };
  import '../Styles/Login.css';
  </script>
  
  