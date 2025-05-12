<template>
  <div>
    <header>
      <nav class="navbar">
        <div class="logo">
          <img :src="logo" alt="Agrivision Logo" class="logo-img">
          <h1></h1>
        </div>
        <ul class="nav-links" :class="{ 'open': isMenuOpen }">
          <li><a href="/">Accueil</a></li>
          <li><a href="formation">Formations</a></li>
          <li><a href="liveview">Live</a></li>
          <li><a href="/userhistory">Historique</a></li>
          <li><a href="#">A propos</a></li>
          <li><a href="/contactus">Contact</a></li>
          

        </ul>
        <div class="auth-buttons">
          <button class="btn btn-login"><a href="/login">Connexion</a></button>
          <button class="btn btn-signup"><a href="/choixprofile">Inscription</a></button>
          <div class="logout-container" @click="handleLogout">
            <font-awesome-icon :icon="faSignOutAlt" />
            <span class="logout-tooltip">Déconnexion</span>
          </div>
        </div>
        <div class="menu-icon" @click="toggleMenu">
          <font-awesome-icon :icon="faBars" />
        </div>
      </nav>
    </header>
  </div>
</template>
<script>
import logo from '../../images/logo.jpg'; // Chemin relatif

export default {
  name: 'NavBar',
  data() {
    return {
      logo,
    };
  },
};
</script>

<script>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faSignOutAlt, faBars } from '@fortawesome/free-solid-svg-icons';
import logo from '../../images/logo.jpg';
import '../Styles/NavBar.css';

export default {
  name: 'NavBar',
  components: {
    FontAwesomeIcon,
  },
  data() {
    return {
      logo,
      faSignOutAlt,
      faBars,
      isMenuOpen: false, // État pour contrôler l'ouverture du menu
    };
  },
  methods: {
    handleLogout() {
      // Votre logique de déconnexion ici
      console.log("Déconnexion de l'utilisateur");
      // Redirection vers la page de login par exemple
      window.location.href = '/login';
    },
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen;
    },
  },
};
</script>

