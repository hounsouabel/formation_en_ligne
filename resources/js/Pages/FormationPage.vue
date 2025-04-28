<template>
    <div class="formations-page">
      
      <NavBar />
      <section class="hero-section">
        <div class="hero-content">
          <h1>Découvrez nos formations agricoles</h1>
          <p>Développez vos compétences et expertise dans divers domaines de l'agriculture grâce à nos cours en ligne de qualité.</p>
          <div class="search-bar">
            <input type="text" placeholder="Rechercher une formation...">
            <button class="btn btn-secondary">Rechercher</button>
          </div>
        </div>
      </section>
  
      <section class="formations-list-section">
        <div class="container">
          <h2>Nos formations populaires</h2>
          <div class="formations-grid">
            <div class="formation-card">
              <img src="https://via.placeholder.com/300/87CEEB/FFFFFF?Text=Culture%20Biologique" alt="Culture Biologique">
              <h3>Culture Biologique</h3>
              <p>Apprenez les techniques essentielles pour une agriculture respectueuse de l'environnement.</p>
              <router-link to="/formation/culture-biologique" class="btn btn-primary">En savoir plus</router-link>
            </div>
            <div class="formation-card">
              <img src="https://via.placeholder.com/300/98FB98/FFFFFF?Text=Élevage%20Durable" alt="Élevage Durable">
              <h3>Élevage Durable</h3>
              <p>Découvrez les meilleures pratiques pour un élevage éthique et productif.</p>
              <router-link to="/formation/elevage-durable" class="btn btn-primary">En savoir plus</router-link>
            </div>
            <div class="formation-card">
              <img src="https://via.placeholder.com/300/F0E68C/FFFFFF?Text=Gestion%20de%20l'Eau" alt="Gestion de l'Eau">
              <h3>Gestion de l'Eau</h3>
              <p>Maîtrisez les techniques d'irrigation et de conservation de l'eau en agriculture.</p>
              <router-link to="/formation/gestion-de-leau" class="btn btn-primary">En savoir plus</router-link>
            </div>
            <div class="formation-card">
              <img src="https://via.placeholder.com/300/FFA07A/FFFFFF?Text=Agroforesterie" alt="Agroforesterie">
              <h3>Agroforesterie</h3>
              <p>Intégrez les arbres dans vos systèmes agricoles pour une production diversifiée.</p>
              <router-link to="/formation/agroforesterie" class="btn btn-primary">En savoir plus</router-link>
            </div>
            </div>
          <div class="view-all-button">
            <router-link to="/toutes-les-formations" class="btn btn-secondary">Voir toutes les formations</router-link>
          </div>
        </div>
      </section>
  
      <footer>
        <div class="footer-container">
          <div class="footer-col">
            <h4>À propos d'Agrivision Holding Executive Academy</h4>
            <p>Agrivision Holding Executive Academy est la plateforme de référence pour les formations en ligne dans le domaine agricole. Nous connectons les apprenants avec les meilleurs experts du secteur.</p>
            <div class="social-links">
              <a href="#"><i class="fab fa-facebook-f"></i></a>
              <a href="#"><i class="fab fa-twitter"></i></a>
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
              <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
          </div>
          <div class="footer-col">
            <h4>Liens rapides</h4>
            <ul class="footer-links">
              <li><router-link to="/">Accueil</router-link></li>
              <li><router-link to="/formations">Formations</router-link></li>
              <li><a href="#">Formateurs</a></li>
              <li><a href="#">Prix</a></li>
              <li><a href="#">Blog</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Support</h4>
            <ul class="footer-links">
              <li><a href="#">FAQ</a></li>
              <li><a href="#">Centre d'aide</a></li>
              <li><a href="#">Conditions d'utilisation</a></li>
              <li><a href="#">Politique de confidentialité</a></li>
              <li><a href="#">Contact</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Newsletter</h4>
            <p>Abonnez-vous à notre newsletter pour recevoir les dernières actualités et offres spéciales.</p>
            <div class="newsletter-form">
              <input type="email" placeholder="Votre email" style="width: 100%; padding: 0.75rem; margin-bottom: 0.5rem; border-radius: 5px; border: none;">
              <button style="width: 100%; padding: 0.75rem; background-color: var(--secondary-color); color: white; border: none; border-radius: 5px; cursor: pointer;">S'abonner</button>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <div class="copyright">
            &copy; 2025 AgriLearn. Tous droits réservés.
          </div>
          <ul class="footer-nav">
            <li><a href="#">Mentions légales</a></li>
            <li><a href="#">CGU</a></li>
            <li><a href="#">Cookies</a></li>
          </ul>
        </div>
      </footer>
    </div>
  </template>
  
  <script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  export default {
    name: 'FormationsPage',
    components: {
    NavBar
  },
  };
  </script>
  
<style scoped>
  .formations-page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }
  
  .hero-content {
    max-width: 800px;
    margin: 0 auto;
  }
  
  .hero-content h1 {
    font-size: 2.5rem;
    color: #103F69;
    margin-bottom: 1rem;
  }
  
  .hero-content p {
    font-size: 1.1rem;
    color: var(--dark-color);
    line-height: 1.7;
    margin-bottom: 2rem;
  }
  
  .search-bar {
    display: flex;
    max-width: 500px;
    margin: 0 auto;
  }
  
  .search-bar input[type="text"] {
    flex-grow: 1;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px 0 0 5px;
    font-size: 1rem;
    outline: none;
  }
  
  .search-bar button {
    background-color: var(--secondary-color);
    color: white;
    border: none;
    padding: 0.75rem 1.25rem;
    border-radius: 0 5px 5px 0;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .search-bar button:hover {
    background-color: #2980b9;
  }
  
  .formations-list-section {
    padding: 3rem 5%;
  }
  
  .container {
    max-width: 1200px;
    margin: 0 auto;
  }
  
  .formations-list-section h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 2rem;
    text-align: center;
  }
  
  .formations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
  }
  
  .formation-card {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s;
  }
  
  .formation-card:hover {
    transform: translateY(-5px);
  }
  
  .formation-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }
  
  .formation-card h3 {
    padding: 1rem;
    font-size: 1.2rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
  }
  
  .formation-card p {
    padding: 0 1rem 1rem;
    font-size: 0.95rem;
    color: var(--dark-color);
    line-height: 1.6;
  }
  
  .formation-card .btn-primary {
    display: block;
    width: calc(100% - 2rem);
    margin: 1rem;
    padding: 0.75rem;
    text-align: center;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    background-color: var(--secondary-color);
    border: none;
    transition: background-color 0.3s;
  }
  
  .formation-card .btn-primary:hover {
    background-color: #2980b9;
  }
  
  .view-all-button {
    text-align: center;
    margin-top: 3rem;
  }
  
  .view-all-button .btn-secondary {
    background-color: white;
    color: var(--secondary-color);
    border: 2px solid var(--secondary-color);
    padding: 0.75rem 1.5rem;
    border-radius: 5px;
    font-size: 1rem;
    text-decoration: none;
    transition: background-color 0.3s, color 0.3s;
  }
  
  .view-all-button .btn-secondary:hover {
    background-color: rgba(52, 152, 219, 0.1);
  }
  
  footer {
    background-color: #333;
    color: #fff;
    padding: 2rem 5%;
  }
  
  .footer-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
  }
  
  .footer-col h4 {
    font-size: 1.1rem;
    margin-bottom: 1rem;
    border-bottom: 2px solid var(--secondary-color);
    padding-bottom: 0.5rem;
  }
  
  .footer-col p {
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 1rem;
  }
  
  .social-links a {
    display: inline-block;
    height: 40px;
    width: 40px;
    background-color: rgba(255, 255, 255, 0.2);
    margin-right: 0.5rem;
    text-align: center;
    line-height: 40px;
    border-radius: 50%;
    color: #fff;
    transition: background-color 0.3s;
  }
  
  .social-links a:hover {
    background-color: var(--secondary-color);
  }
  
  .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .footer-links li {
    margin-bottom: 0.5rem;
  }
  
  .footer-links li a {
    text-decoration: none;
    color: #ddd;
    font-size: 0.9rem;
    transition: color 0.3s;
  }
  
  .footer-links li a:hover {
    color: var(--secondary-color);
  }
  
  .newsletter-form input[type="email"] {
    border: none;
    padding: 0.75rem;
    border-radius: 5px;
    margin-bottom: 0.5rem;
    width: 100%;
    box-sizing: border-box;
  }
  
  .newsletter-form button {
    background-color: var(--secondary-color);
    color: white;
    border: none;
    padding: 0.75rem;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s;
  }
  
  .newsletter-form button:hover {
    background-color: #2980b9;
  }
  
  .footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid #555;
    font-size: 0.8rem;
  }
  
  .footer-nav {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
  }
  
  .footer-nav li {
    margin-left: 1rem;
  }
  
  .footer-nav li a {
    color: #ccc;
    text-decoration: none;
    transition: color 0.3s;
  }
  
  .footer-nav li a:hover {
    color: var(--secondary-color);
  }
</style>
  
  
