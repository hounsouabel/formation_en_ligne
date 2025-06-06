<template>
  <footer class="main-footer">
    <div class="footer-container">
      <!-- Colonne À propos -->
      <div class="footer-col">
        <h4>À propos d'Agrivision</h4>
        <p>Agrivision Holding Executive Academy est la plateforme de référence pour les formations professionnelles dans le domaine agricole.</p>
        <div class="social-links">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Colonne Liens rapides -->
      <div class="footer-col">
        <h4>Liens rapides</h4>
        <ul class="footer-links">
          <li><router-link to="/">Accueil</router-link></li>
          <li><router-link to="/formations">Formations</router-link></li>
          <li><router-link to="/formateurs">Formateurs</router-link></li>
          <li><router-link to="/tarifs">Tarifs</router-link></li>
          <li><router-link to="/blog">Blog</router-link></li>
        </ul>
      </div>

      <!-- Colonne Support -->
      <div class="footer-col">
        <h4>Support</h4>
        <ul class="footer-links">
          <li><router-link to="/faq">FAQ</router-link></li>
          <li><router-link to="/aide">Centre d'aide</router-link></li>
          <li><router-link to="/conditions">Conditions</router-link></li>
          <li><router-link to="/confidentialite">Confidentialité</router-link></li>
          <li><router-link to="/contact">Contact</router-link></li>
        </ul>
      </div>

      <!-- Colonne Newsletter -->
      <div class="footer-col">
        <h4>Newsletter</h4>
        <p>Abonnez-vous pour recevoir nos dernières actualités et offres.</p>
        <form class="newsletter-form" @submit.prevent="subscribeNewsletter">
          <input 
            type="email" 
            v-model="email" 
            placeholder="Votre email" 
            required
          >
          <button type="submit">S'abonner</button>
        </form>
      </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom">
      <div class="copyright">
        &copy; {{ new Date().getFullYear() }} Agrivision Holding. Tous droits réservés.
      </div>
      <ul class="footer-nav">
        <li><router-link to="/mentions-legales">Mentions légales</router-link></li>
        <li><router-link to="/cgu">CGU</router-link></li>
        <li><router-link to="/cookies">Cookies</router-link></li>
      </ul>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'Footer',
  data() {
    return {
      email: ''
    }
  },
  methods: {
    subscribeNewsletter() {
      // Ici vous pourriez ajouter la logique pour envoyer l'email à votre backend
      console.log('Email submitted:', this.email);
      alert('Merci pour votre inscription à notre newsletter!');
      this.email = '';
    }
  }
}
</script>

<style scoped>
.main-footer {
  background-color: #2c3e50;
  color: #ecf0f1;
  padding: 3rem 0 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
}

.footer-col h4 {
  color: #f8f9fa;
  margin-bottom: 1.5rem;
  font-size: 1.2rem;
  position: relative;
  padding-bottom: 0.5rem;
}

.footer-col h4::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 50px;
  height: 2px;
  background: #125a28;
}

.footer-col p {
  margin-bottom: 1rem;
  line-height: 1.6;
}

.social-links {
  display: flex;
  gap: 1rem;
  margin-top: 1.5rem;
}

.social-links a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  color: #ecf0f1;
  transition: all 0.3s ease;
}

.social-links a:hover {
  background: #125a28;
  transform: translateY(-3px);
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 0.8rem;
}

.footer-links a {
  color: #bdc3c7;
  transition: color 0.3s ease;
  text-decoration: none;
}

.footer-links a:hover {
  color: #125a28;
  padding-left: 5px;
}

.newsletter-form {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.newsletter-form input {
  padding: 0.75rem;
  border: none;
  border-radius: 4px;
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.newsletter-form input::placeholder {
  color: #bdc3c7;
}

.newsletter-form button {
  padding: 0.75rem;
  background: #125a28;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.newsletter-form button:hover {
  background: #0e4920;
}

.footer-bottom {
  background: rgba(0, 0, 0, 0.2);
  padding: 1.5rem 0;
  margin-top: 2rem;
}

.footer-bottom .footer-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 1rem;
}

.copyright {
  color: #bdc3c7;
  font-size: 0.9rem;
}

.footer-nav {
  display: flex;
  gap: 1.5rem;
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-nav a {
  color: #bdc3c7;
  font-size: 0.9rem;
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-nav a:hover {
  color: #125a28;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  
  .footer-col {
    text-align: center;
  }
  
  .footer-col h4::after {
    left: 50%;
    transform: translateX(-50%);
  }
  
  .social-links {
    justify-content: center;
  }
  
  .footer-bottom .footer-container {
    flex-direction: column;
  }
  
  .footer-nav {
    flex-wrap: wrap;
    justify-content: center;
  }
}
</style>