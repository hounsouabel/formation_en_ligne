<template>
  <div>
      <header>
      <nav class="navbar">
          <div class="logo">
              <img :src="logo" alt="AgriLearn Logo">
              <h1>Agrivision</h1>
          </div>
          <ul class="nav-links">
              <li><a href="/">Accueil</a></li>
              <li><a href="formation">Formations</a></li>
              <li><a href="#">Formateurs</a></li>
              <li><a href="#">Entreprise</a></li>
              <li><a href="/contactus">Contact</a></li>
          </ul>
          <div class="auth-buttons">
              <button class="btn btn-login"><a href="/login">Connexion</a></button>
              <button class="btn btn-signup"><a href="/choixprofile">Inscription</a></button>
              <!-- Icône de déconnexion avec tooltip -->
              <div class="logout-container" @click="handleLogout">
                  <i class="fas fa-sign-out-alt logout-icon"></i>
                  <span class="logout-tooltip">Déconnexion</span>
              </div>
          </div>
      </nav>
    </header>
  </div>
</template>

<script>
import logo from '../../images/logo.jpg'; // Chemin relatif
import axios from 'axios';

export default {
name: 'NavBar',
data() {
  return {
    logo,
  };
},
methods: {
  async handleLogout() {
    try {
      // Appel API pour déconnecter l'utilisateur
      const response = await axios.post('/api/logout');
      console.log(response.data.message);

      // Redirection vers la page de connexion après déconnexion
      window.location.href = '/login';
    } catch (error) {
      console.error('Erreur lors de la déconnexion :', error);
      alert('Une erreur est survenue lors de la déconnexion. Veuillez réessayer.');
    }
  },
},
};
</script>

<style src="../Styles/NavBar.css"></style>