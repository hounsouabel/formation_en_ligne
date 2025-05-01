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
    max-width: 400px;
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
    background-color:  #103F69;
    color:  #FFFFFF;
    border: none;
    border-radius: 5px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .btn-primary:hover {
    background-color:  #103F69;
  }
  
  .signup-link {
    text-align: center;
    margin-top: 1rem;
    color: #7f8c8d;
    font-size: 0.9rem;
  }
  
  .signup-link a {
    color:  #103F69;
    text-decoration: none;
    font-weight: 500;
  }
  
  .signup-link a:hover {
    text-decoration: underline;
  }
  
  .forgot-password {
    text-align: center;
    margin-top: 0.5rem;
    font-size: 0.9rem;
  }
  
  .forgot-password a {
    color: red;
    text-decoration: none;
  }
  
  .forgot-password a:hover {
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