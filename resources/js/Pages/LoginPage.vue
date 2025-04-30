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
        // Ici, vous implémenterez la logique de connexion de l'utilisateur.
        // Cela impliquera généralement d'envoyer une requête à votre backend
        // avec les informations d'identification (email et mot de passe).
  
        console.log('Tentative de connexion avec:', this.email, this.motdepasse);
  
        // Exemple de requête (vous devrez adapter cela à votre API):
        // fetch('/api/login', {
        //   method: 'POST',
        //   headers: {
        //     'Content-Type': 'application/json',
        //   },
        //   body: JSON.stringify({
        //     email: this.email,
        //     password: this.motdepasse,
        //   }),
        // })
        // .then(response => response.json())
        // .then(data => {
        //   if (data.success) {
        //     // Rediriger l'utilisateur vers la page d'accueil ou une autre page après la connexion
        //     this.$router.push('/');
        //   } else {
        //     // Afficher un message d'erreur à l'utilisateur
        //     alert('Identifiants incorrects.');
        //   }
        // })
        // .catch(error => {
        //   console.error('Erreur lors de la connexion:', error);
        //   alert('Une erreur s\'est produite lors de la connexion.');
        // });
      },
    },
  };
  import '../Styles/Login.css';
  </script>
  
  