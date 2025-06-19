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
            <a href="#" @click.prevent="handleProtectedLink($event, '/formation')">Formations</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink($event, '/live')">Live</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink($event, '/userhistory')">Historique</a>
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
            <div class="logout-container" @click="handleLogout">
              <i class="fas fa-sign-out-alt logout-icon"></i>
              <span class="logout-tooltip">Déconnexion</span>
            </div>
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
      isAuthenticated: false,
    };
  },
  mounted() {
    // Vérifie si l'apprenant est connecté (par exemple, présence d'un token ou d'un flag)
    this.isAuthenticated = !!localStorage.getItem('apprenant_connected');
  },
  methods: {
    handleLogout() {
      // Déconnexion : retire le flag et redirige
      localStorage.removeItem('apprenant_connected');
      this.isAuthenticated = false;
      window.location.href = '/login';
    },
    handleProtectedLink(event, url) {
      if (!this.isAuthenticated) {
        event.preventDefault();
        // Stocke la page demandée pour rediriger après connexion
        localStorage.setItem('after_login_redirect', url);
        window.location.href = '/login';
      } else {
        window.location.href = url;
      }
    }
  },
  watch: {
    // Pour réagir à un changement d'état ailleurs dans l'app
    isAuthenticated(val) {
      // Optionnel : actions supplémentaires si besoin
    }
  }
};
import '../Styles/NavBar.css';
</script>