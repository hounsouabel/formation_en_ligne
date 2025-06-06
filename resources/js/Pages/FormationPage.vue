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
              <button>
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
          <div
            class="category-card"
            v-for="categorie in categories"
            :key="categorie.id"
            @click="showCategoryDetails(categorie)"
          >
            <div class="icon">
              <font-awesome-icon :icon="getCategoryIcon(categorie.nom)" />
            </div>
            <h3>{{ categorie.nom }}</h3>
            <p>{{ categorie.cours_count ?? 0 }} formations</p>
          </div>
        </div>
      </div>

      <!-- Modal pour afficher les détails de la catégorie -->
      <div class="category-modal" v-if="selectedCategory" @click.self="selectedCategory = null">
        <div class="modal-content">
          <button class="close-modal" @click="selectedCategory = null">
            <font-awesome-icon :icon="['fas', 'times']" />
          </button>
          
          <div class="modal-header">
            <div class="category-icon ">
              <font-awesome-icon :icon="getCategoryIcon(selectedCategory.nom)" />
            </div>
            <h2>{{ selectedCategory.nom }}</h2>
            <p>{{ selectedCategory.cours_count ?? 0 }} formations disponibles</p>
          </div>
          
          <div class="modal-body">
            <p v-if="selectedCategory.description">{{ selectedCategory.description }}</p>
            <p v-else>Découvrez nos formations spécialisées dans ce domaine passionnant.</p>
            
            <div class="popular-courses" v-if="selectedCategory.cours && selectedCategory.cours.length">
              <h3>Formations populaires</h3>
              <div class="courses-list">
                <div class="course-item" v-for="course in selectedCategory.cours.slice(0, 3)" :key="course.id">
                  <a :href="`/cour/${cour.slug}`">{{ cour.titre }}</a>
                </div>
              </div>
            </div>
            <button class="view-all-btn" @click="goToCategorieContainer(selectedCategory)">
              Voir toutes les formations
            </button>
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
          <a href="/toutes-les-formations" class="view-all">Voir toutes les formations</a>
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
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faSearch, faBook } from '@fortawesome/free-solid-svg-icons';
import axios from 'axios';
import { router } from '@inertiajs/vue3';

export default {
  name: 'FormationsPage',
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon
  },
  data() {
    return {
      faSearch,
      categories: [],
      selectedCategory: null
    };
  },
  mounted() {
    axios.get('/api/categories').then(res => {
      this.categories = res.data;
    });
  },
  methods: {
    getCategoryIcon(nom) {
      const icons = {
         
      };
      return icons[nom] || faBook;
    },

    goToCategorieContainer(categorie) {
      router.visit(`/categoriecontainer/${categorie.id}`);
    },
    
    async showCategoryDetails(categorie) {
      // Charge les détails supplémentaires si nécessaire
      if (!categorie.description) {
        try {
          const response = await axios.get(`/api/categories/${categorie.id}`);
          this.selectedCategory = response.data;
        } catch (error) {
          this.selectedCategory = categorie; // Utilise les données de base si l'API échoue
        }
      } else {
        this.selectedCategory = categorie;
      }
    }
  }
};

import '../Styles/FormationPage.css';
</script>
