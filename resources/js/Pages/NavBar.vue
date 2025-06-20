<template>
  <div>
    <header>
      <nav class="navbare">
        <div class="logos">
          <img :src="logos" alt="AgriLearn Logo">
        </div>
        <ul class="nav-links">
          <li>
            <a href="/home">Accueil</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/formation')">Formations</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/live')">Live</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/userhistory')">Historique</a>
          </li>
          <li><a href="#">Entreprise</a></li>
          <li><a href="/contactus">Contact</a></li>
        </ul>
        <div class="auth-buttons">
          <template v-if="!isAuthenticated">
            <button class="btn btn-login"><a href="/login">Connexion</a></button>
            <button class="btn btn-signup"><a href="/choixprofile">Inscription</a></button>
          </template>
          <template v-else>
            <button class="btn btn-logout" @click="handleLogout">Déconnexion</button>
          </template>
        </div>
      </nav>
    </header>
  </div>
</template>

<script>
import logos from '../../images/logos.jpg';

export default {
  name: 'NavBar',
  data() {
    return {
      logos,
      isAuthenticated: !!localStorage.getItem('apprenant_connected'),
    };
  },
  methods: {
    handleProtectedLink(url) {
      if (!localStorage.getItem('apprenant_connected')) {
        // Stocke la page voulue pour redirection après login
        localStorage.setItem('after_login_redirect', url);
        window.location.href = '/login';
      } else {
        window.location.href = url;
      }
    },
    handleLogout() {
      localStorage.removeItem('apprenant_connected');
      this.isAuthenticated = false;
      window.location.href = '/home';
    }
  },
  mounted() {
    // Met à jour l'état d'authentification au montage
    this.isAuthenticated = !!localStorage.getItem('apprenant_connected');
    // Permet de réagir à la déconnexion depuis d'autres onglets
    window.addEventListener('storage', () => {
      this.isAuthenticated = !!localStorage.getItem('apprenant_connected');
    });
  }
};
import '../Styles/NavBar.css';
</script>