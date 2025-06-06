<template>
    <div>
        <header>
        <nav class="navbare">
            <div class="logos">
               <img :src="logos" alt="AgriLearn Logo">
                <h1>Agrivision</h1>
            </div>
            <ul class="nav-links">
                <li><a href="/home">Accueil</a></li>
                <li><a href="formation">Formations</a></li>
                <li><a href="live">Live</a></li>
                <li><a href="userhistory">Historique</a></li>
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
import logos from '../../images/logos.jpg'; // Chemin relatif

export default {
  name: 'NavBar',
  data() {
    return {
      logos,
    };
  },
  methods: {
    handleLogout() {
      // Votre logique de déconnexion ici
      console.log("Déconnexion de l'utilisateur");
      window.location.href = '/login';
    }
  }
};
import '../Styles/NavBar.css';
</script>