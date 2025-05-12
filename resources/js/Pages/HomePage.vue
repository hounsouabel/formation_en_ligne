<template>
    <div>
        <NavBar /> 
     <!-- Hero Section -->
     <section class="hero">
        <div class="hero-content">
            <h2>Développez vos compétences avec Agrivision Holding Executive Adacemy</h2>
            <p>Accédez à des centaines de formations en ligne dans divers domaines agricoles et bien plus encore. Apprenez à votre rythme avec des experts du secteur.</p>
            <div class="search-bars">
                <input type="text" placeholder="Rechercher une formation...">
                <div class="search-bars">
                    <button>
                        <font-awesome-icon :icon="faSearch" />
                    </button>
                </div>
            </div>
        </div>
    </section>
    <!-- Categories Section -->
    <section class="categories">
        <div class="section-title">
            <h3>Catégories populaires</h3>
            <p>Découvrez nos formations dans les domaines les plus demandés</p>
        </div>
        <div class="category-grid">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="category-info">
                    <h4>Agriculture durable</h4>
                    <p>24 formations</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-tractor"></i>
                </div>
                <div class="category-info">
                    <h4>Machinisme agricole</h4>
                    <p>18 formations</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="category-info">
                    <h4>Agroécologie</h4>
                    <p>15 formations</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="category-info">
                    <h4>Gestion d'exploitation</h4>
                    <p>22 formations</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Courses -->
    <section class="featured-courses">
        <div class="courses-container">
            <div class="section-title">
                <h3>Formations à la une</h3>
                <p>Découvrez nos formations les plus populaires</p>
            </div>
            <div class="course-tabs">
                <button class="tab-btn active">Toutes</button>
                <button class="tab-btn">Nouveautés</button>
                <button class="tab-btn">Populaires</button>
                <button class="tab-btn">Gratuites</button>
            </div>
            <div class="course-grid">
                <div class="course-card">
                    <div class="course-image">
                        <img src="https://via.placeholder.com/400x225" alt="Formation">
                        <div class="course-price">49€</div>
                    </div>
                    <div class="course-info">
                        <h4>Introduction à l'agriculture biologique</h4>
                        <div class="course-instructor">
                            <img src="https://via.placeholder.com/30" alt="Formateur">
                            <p>Dr. Jean Dupont</p>
                        </div>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> 8h</span>
                            <span><i class="far fa-user"></i> 125 étudiants</span>
                        </div>
                        <div class="course-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>(24)</span>
                        </div>
                        <button class="course-btn">Voir la formation</button>
                    </div>
                </div>
                <div class="course-card">
                    <div class="course-image">
                        <img src="https://via.placeholder.com/400x225" alt="Formation">
                        <div class="course-price free">Gratuit</div>
                    </div>
                    <div class="course-info">
                        <h4>Les bases de la permaculture</h4>
                        <div class="course-instructor">
                            <img src="https://via.placeholder.com/30" alt="Formateur">
                            <p>Marie Lambert</p>
                        </div>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> 5h</span>
                            <span><i class="far fa-user"></i> 342 étudiants</span>
                        </div>
                        <div class="course-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span>(42)</span>
                        </div>
                        <button class="course-btn">Voir la formation</button>
                    </div>
                </div>
                <div class="course-card">
                    <div class="course-image">
                        <img src="https://via.placeholder.com/400x225" alt="Formation">
                        <div class="course-price">79€</div>
                    </div>
                    <div class="course-info">
                        <h4>Gestion financière d'une exploitation</h4>
                        <div class="course-instructor">
                            <img src="https://via.placeholder.com/30" alt="Formateur">
                            <p>Pierre Martin</p>
                        </div>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> 12h</span>
                            <span><i class="far fa-user"></i> 87 étudiants</span>
                        </div>
                        <div class="course-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>(15)</span>
                        </div>
                        <button class="course-btn">Voir la formation</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h3>250+</h3>
                <p>Formations disponibles</p>
            </div>
            <div class="stat-item">
                <h3>15K+</h3>
                <p>Étudiants inscrits</p>
            </div>
            <div class="stat-item">
                <h3>50+</h3>
                <p>Experts formateurs</p>
            </div>
            <div class="stat-item">
                <h3>98%</h3>
                <p>Satisfaction</p>
            </div>
        </div>
    </section>
     <!-- Testimonials -->
     <section class="testimonials">
        <div class="testimonials-container">
            <div class="section-title">
                <h3>Témoignages</h3>
                <p>Ce que disent nos étudiants</p>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>Les formations sur AgriLearn m'ont permis d'acquérir des compétences pratiques que j'ai pu immédiatement appliquer dans mon exploitation. La qualité du contenu est exceptionnelle.</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://via.placeholder.com/50" alt="Étudiant">
                        <div class="author-info">
                            <h5>Thomas Leroy</h5>
                            <p>Agriculteur</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>En tant que débutant dans le domaine agricole, j'ai trouvé les cours très accessibles et bien structurés. Les formateurs sont disponibles et répondent rapidement aux questions.</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://via.placeholder.com/50" alt="Étudiant">
                        <div class="author-info">
                            <h5>Sophie Dubois</h5>
                            <p>Nouvelle agricultrice</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>La plateforme est intuitive et les formations sont de haute qualité. J'ai particulièrement apprécié les études de cas concrets qui illustrent parfaitement les concepts théoriques.</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://via.placeholder.com/50" alt="Étudiant">
                        <div class="author-info">
                            <h5>Marc Bertrand</h5>
                            <p>Ingénieur agronome</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h3>Prêt à développer vos compétences ?</h3>
            <p>Rejoignez notre communauté d'apprenants et accédez à des centaines de formations de qualité dans le domaine agricole.</p>
            <div class="cta-buttons">
                <button class="cta-btn btn-primary01"><a href="/formation">Parcourir les formations</a></button>
                <button class="cta-btn btn-secondary02"><a href="/formulaire">Devenir formateur</a></button>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h4>À propos d'AgriLearn</h4>
                <p>AgriLearn est la plateforme de référence pour les formations en ligne dans le domaine agricole. Nous connectons les apprenants avec les meilleurs experts du secteur.</p>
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
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#">Formations</a></li>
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
                    <button style="width: 100%; padding: 0.75rem; background-color: #125a28; color: white; border: none; border-radius: 5px; cursor: pointer;">S'abonner</button>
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
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
  import { faSearch } from '@fortawesome/free-solid-svg-icons';
  import NavBar from '/resources/js/Pages/NavBar.vue';
  export default {
    name: "HomePage",
    components: {
    NavBar,
    FontAwesomeIcon,
    },
    data() {
      return {
        faSearch,
      };
    },
  };
  
  import '../Styles/HomePage.css';
  </script>
  
    