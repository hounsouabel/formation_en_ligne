<template>
  <div class="formations-page">
    <NavBar />
    
    <!-- Hero Section avec image de fond agricole -->
    <section class="hero-section">
      <div class="hero-overlay"></div>
      <div class="hero-content container">
        <h1>Formez-vous aux métiers de l'agriculture moderne</h1>
        <p class="subtitle">Développez vos compétences avec nos formations expertes, accessibles en ligne et en présentiel</p>
        
        <div class="search-container">
          <div class="search-bar">
            <input type="text" placeholder="Rechercher une formation, un domaine...">
            <div class="search-bar">
              <button   >
                <font-awesome-icon :icon="faSearch" class="search-icon" />
            </button>
            </div>
          </div>
          <br>
          <div class="search-tags">
            <span>Populaire :</span>
            <a href="#">Agroécologie</a>
            <a href="#">Permaculture</a>
            <a href="#">Hydroponie</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Catégories de formations -->
    <section class="categories-section">
      <div class="container">
        <h2 class="section-title">Explorez par catégorie</h2>
        <p class="section-subtitle">Découvrez nos domaines d'expertise</p>
        
        <div class="categories-grid">
          <div class="category-card">
            <div class="category-icon">
              <i class="fas fa-leaf"></i>
            </div>
            <h3>Agriculture Biologique</h3>
            <p>12 formations</p>
          </div>
          
          <div class="category-card">
            <div class="category-icon">
              <i class="fas fa-tractor"></i>
            </div>
            <h3>Machinisme Agricole</h3>
            <p>8 formations</p>
          </div>
          
          <div class="category-card">
            <div class="category-icon">
              <i class="fas fa-water"></i>
            </div>
            <h3>Gestion de l'Eau</h3>
            <p>5 formations</p>
          </div>
          
          <div class="category-card">
            <div class="category-icon">
              <i class="fas fa-tree"></i>
            </div>
            <h3>Agroforesterie</h3>
            <p>7 formations</p>
          </div>
          
          <div class="category-card">
            <div class="category-icon">
              <i class="fas fa-seedling"></i>
            </div>
            <h3>Horticulture</h3>
            <p>9 formations</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Formations populaires -->
    <section class="featured-courses">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Nos formations populaires</h2>
          <p class="section-subtitle">Les préférées de nos apprenants</p>
          <router-link to="/toutes-les-formations" class="view-all">Voir toutes les formations <i class="fas fa-arrow-right"></i></router-link>
        </div>
        
        <div class="courses-grid">
          <!-- Formation 1 -->
          <div class="course-card">
            <div class="course-badge">Nouveau</div>
            <div class="course-image" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80')"></div>
            <div class="course-content">
              <div class="course-category">Agriculture Biologique</div>
              <h3 class="course-title">Maîtrise des cultures bio</h3>
              <p class="course-description">Apprenez les techniques essentielles pour une agriculture respectueuse de l'environnement...</p>
              
              <div class="course-meta">
                <div class="course-level">Débutant</div>
                <div class="course-duration"><i class="far fa-clock"></i> 8 semaines</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€149</span>
                  <span class="original-price">€199</span>
                </div>
                <router-link to="/formation/culture-biologique" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
          
          <!-- Formation 2 -->
          <div class="course-card">
            <div class="course-badge bestseller">Best-seller</div>
            <div class="course-image" style="background-image: url('https://images.unsplash.com/photo-1470114716159-e389f8712fda?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80')"></div>
            <div class="course-content">
              <div class="course-category">Élevage</div>
              <h3 class="course-title">Élevage durable et éthique</h3>
              <p class="course-description">Découvrez les meilleures pratiques pour un élevage respectueux des animaux et de l'environnement...</p>
              
              <div class="course-meta">
                <div class="course-level">Intermédiaire</div>
                <div class="course-duration"><i class="far fa-clock"></i> 6 semaines</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€179</span>
                </div>
                <router-link to="/formation/elevage-durable" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
          
          <!-- Formation 3 -->
          <div class="course-card">
            <div class="course-image" style="background-image: url('https://images.unsplash.com/photo-1516259762381-22954d7d3ad2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80')"></div>
            <div class="course-content">
              <div class="course-category">Gestion de l'Eau</div>
              <h3 class="course-title">Techniques d'irrigation avancées</h3>
              <p class="course-description">Optimisez votre consommation d'eau avec des systèmes d'irrigation intelligents...</p>
              
              <div class="course-meta">
                <div class="course-level">Avancé</div>
                <div class="course-duration"><i class="far fa-clock"></i> 4 semaines</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€129</span>
                  <span class="original-price">€159</span>
                </div>
                <router-link to="/formation/gestion-de-leau" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
          
          <!-- Formation 4 -->
          <div class="course-card">
            <div class="course-badge">Promo</div>
            <div class="course-image" style="background-image: url('https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80')"></div>
            <div class="course-content">
              <div class="course-category">Agroforesterie</div>
              <h3 class="course-title">Introduction à l'agroforesterie</h3>
              <p class="course-description">Intégrez les arbres dans vos systèmes agricoles pour une production diversifiée et durable...</p>
              
              <div class="course-meta">
                <div class="course-level">Débutant</div>
                <div class="course-duration"><i class="far fa-clock"></i> 5 semaines</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€99</span>
                  <span class="original-price">€129</span>
                </div>
                <router-link to="/formation/agroforesterie" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section témoignages -->
    <section class="testimonials-section">
      <div class="container">
        <h2 class="section-title">Ce que disent nos apprenants</h2>
        <p class="section-subtitle">Ils ont transformé leur pratique agricole</p>
        
        <div class="testimonials-slider">
          <div class="testimonial-card">
            <div class="testimonial-content">
              <div class="quote-icon">
                <i class="fas fa-quote-left"></i>
              </div>
              <p class="testimonial-text">La formation en agriculture biologique a complètement changé ma façon de cultiver. Les techniques apprises m'ont permis d'augmenter mes rendements tout en respectant l'environnement.</p>
            </div>
            <div class="testimonial-author">
              <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Marie D." class="author-avatar">
              <div class="author-info">
                <h4>Marie D.</h4>
                <p>Agricultrice en Bourgogne</p>
              </div>
            </div>
          </div>
          
          <div class="testimonial-card">
            <div class="testimonial-content">
              <div class="quote-icon">
                <i class="fas fa-quote-left"></i>
              </div>
              <p class="testimonial-text">Excellente formation sur l'élevage durable. Les modules sont très bien structurés et les formateurs sont des experts accessibles. Je recommande vivement !</p>
            </div>
            <div class="testimonial-author">
              <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Pierre L." class="author-avatar">
              <div class="author-info">
                <h4>Pierre L.</h4>
                <p>Éleveur en Normandie</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
      <div class="container">
        <div class="cta-content">
          <h2>Prêt à transformer votre exploitation agricole ?</h2>
          <p>Inscrivez-vous dès maintenant et bénéficiez de 20% de réduction sur votre première formation.</p>
          <button class="cta-btn"><a href="choixprofile">Commencer maintenant</a></button>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
      <div class="footer-top">
        <div class="container">
          <div class="footer-grid">
            <div class="footer-col about-col">
              <h3>AgriFormation</h3>
              <p>La plateforme de référence pour les formations agricoles en ligne. Nous connectons les agriculteurs avec les meilleurs experts du secteur.</p>
              <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
              </div>
            </div>
            
            <div class="footer-col">
              <h4>Formations</h4>
              <ul>
                <li><a href="#">Agriculture Biologique</a></li>
                <li><a href="#">Élevage Durable</a></li>
                <li><a href="#">Gestion de l'Eau</a></li>
                <li><a href="#">Agroforesterie</a></li>
                <li><a href="#">Machinisme Agricole</a></li>
              </ul>
            </div>
            
            <div class="footer-col">
              <h4>Entreprise</h4>
              <ul>
                <li><a href="#">À propos</a></li>
                <li><a href="#">Nos formateurs</a></li>
                <li><a href="#">Carrières</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact</a></li>
              </ul>
            </div>
            
            <div class="footer-col">
              <h4>Support</h4>
              <ul>
                <li><a href="#">Centre d'aide</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Conditions d'utilisation</a></li>
                <li><a href="#">Politique de confidentialité</a></li>
                <li><a href="#">Mentions légales</a></li>
              </ul>
            </div>
            
            <div class="footer-col newsletter-col">
              <h4>Newsletter</h4>
              <p>Abonnez-vous pour recevoir nos dernières formations et offres spéciales.</p>
              <form class="newsletter-form">
                <input type="email" placeholder="Votre email">
                <button type="submit"><i class="fas fa-paper-plane"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>
      
      <div class="footer-bottom">
        <div class="container">
          <div class="footer-bottom-content">
            <p>&copy; 2025 AgriFormation. Tous droits réservés.</p>
            <div class="payment-methods">
              <i class="fab fa-cc-visa"></i>
              <i class="fab fa-cc-mastercard"></i>
              <i class="fab fa-cc-paypal"></i>
              <i class="fab fa-cc-apple-pay"></i>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faSearch } from '@fortawesome/free-solid-svg-icons';
export default {
  name: 'FormationsPage',
  components: {
    NavBar,
    FontAwesomeIcon
  },
  data() {
    return {
      faSearch,
    };
  },

};
import '../Styles/FormationPage.css';
</script>

