<template>
    <div class="user-history-container">
        <NavBar /> <br><br>
        <!-- Section Profil -->
    <div class="profile-section">
      <div class="profile-header">
        <div class="avatar-upload">
  <div v-if="user.photoUrl" class="profile-avatar-container">
    <img :src="user.photoUrl" class="profile-avatar" alt="Photo de profil">
  </div>
  <div v-else class="default-avatar">
    <font-awesome-icon :icon="faUser" />
  </div>
  <label for="avatar-upload" class="upload-btn">
    <font-awesome-icon :icon="faCamera" />
    <input 
      id="avatar-upload" 
      type="file" 
      accept="image/*" 
      @change="handleAvatarUpload"
      style="display: none;"
    >
  </label>
</div>
        <div class="profile-info">
          <h1>{{ user.firstName }} {{ user.lastName }}</h1>
          <p class="user-email">{{ user.email }}</p>
          <div class="profile-stats">
            <span><i class="fas fa-graduation-cap"></i> {{ userStats.coursesCompleted }} cours terminés</span>
            <span><i class="fas fa-medal"></i> {{ userStats.certificates }} certificats</span>
            <span><i class="fas fa-star"></i> Niveau {{ userStats.level }}</span>
          </div>
        </div>
      </div>
    </div>
      <!-- En-tête -->
      <div class="history-header">
        <h2>Mon Historique d'Apprentissage</h2>
        <div class="filter-controls">
          <select v-model="selectedFilter" class="filter-select">
            <option value="all">Tous les cours</option>
            <option value="completed">Complétés</option>
            <option value="in-progress">En cours</option>
            <option value="bookmarked">Favoris</option>
          </select>
          <input 
            type="text" 
            v-model="searchQuery" 
            placeholder="Rechercher dans l'historique..." 
            class="search-input"
          >
        </div>
      </div>
  
      <!-- Statistiques rapides -->
      <div class="quick-stats">
        <div class="stat-card">
          <div class="stat-value">{{ completedCourses }}</div>
          <div class="stat-label">Cours terminés</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ hoursWatched }}</div>
          <div class="stat-label">Heures de formation</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ certificates }}</div>
          <div class="stat-label">Certificats obtenus</div>
        </div>
      </div>
  
      <!-- Liste d'historique -->
      <div class="history-list">
        <div 
          v-for="item in filteredHistory" 
          :key="item.id" 
          class="history-item"
          :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
        >
          <div class="item-thumbnail">
            <img :src="item.thumbnail" :alt="item.title">
            <div v-if="item.status === 'completed'" class="completion-badge">
                <font-awesome-icon :icon="faCheck" />
              
            </div>
            <div v-else class="progress-indicator">
              <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
              <span>{{ item.progress }}%</span>
            </div>
          </div>
          
          <div class="item-details">
            <h3>{{ item.title }}</h3>
            <div class="item-meta">
              <span class="category">{{ item.category }}</span>
              <span class="duration">{{ item.duration }} heures</span>
              <span class="last-accessed">Dernier accès: {{ formatDate(item.lastAccessed) }}</span>
            </div>
            <p class="item-description">{{ item.description }}</p>
            
            <div class="item-actions">
              <button 
                v-if="item.status === 'in-progress'" 
                class="continue-btn"
                @click="continueCourse(item.id)"
              >
                Continuer
              </button>
              <button 
                v-if="item.status === 'completed'" 
                class="review-btn"
                @click="reviewCourse(item.id)"
              >
                Réviser
              </button>
              <button class="bookmark-btn" @click="toggleBookmark(item.id)">
                <font-awesome-icon :icon="isBookmarked ? fasBookmark : farBookmark" />
              </button>
              <button class="more-btn" @click="showDetails(item.id)">
                <font-awesome-icon :icon="faEllipsisV" />
              </button>
            </div>
          </div>
        </div>
      </div>
  
      
    </div>
  </template>
  
  <script>
 import NavBar from '/resources/js/Pages/NavBar.vue';
 import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
 import { faBookmark as fasBookmark } from '@fortawesome/free-solid-svg-icons'; // Icône de marque-page solide (si vous préférez)
 import { faBookmark as farBookmark } from '@fortawesome/free-regular-svg-icons'; // Icône de marque-page régulière (contour)
 import { faEllipsisV } from '@fortawesome/free-solid-svg-icons'; // Icône des trois points verticaux
 import { faCheck } from '@fortawesome/free-solid-svg-icons';
 import { faCamera } from '@fortawesome/free-solid-svg-icons'; 
 import { faUser } from '@fortawesome/free-solid-svg-icons';

 
 
  export default {
    name: 'UserHistory',
    components: {
    NavBar,
    FontAwesomeIcon,
    
  },
    data() {
      return {
        faEllipsisV,
        fasBookmark,
        farBookmark,
        isBookmarked: false,
        faCheck,
        faCamera,
        faUser,
        user: {
        firstName: 'Edma',
        lastName: 'Da Cruz',
        email: 'edmadacruz2@gmail.com',
        photoUrl: null,
      },
      userStats: {
        coursesCompleted: 12,
        certificates: 8,
        level: 3,
        hoursLearned: 45.5
      },
        selectedFilter: 'all',
        searchQuery: '',
        currentPage: 1,
        itemsPerPage: 5,
        historyItems: [
          // Exemple de données
          {
            id: 1,
            title: 'Introduction à Vue.js',
            description: 'Apprenez les bases de Vue.js pour développer des applications web modernes.',
            category: 'Développement Web',
            duration: 8,
            thumbnail: '/img/vue-course.jpg',
            status: 'completed',
            progress: 100,
            lastAccessed: '2023-05-15',
            bookmarked: true
          },
          {
            id: 2,
            title: 'UX Design Avancé',
            description: 'Techniques avancées pour concevoir des interfaces utilisateur exceptionnelles.',
            category: 'Design',
            duration: 12,
            thumbnail: '/img/ux-course.jpg',
            status: 'in-progress',
            progress: 65,
            lastAccessed: '2023-05-18',
            bookmarked: false
          },
          {
            id: 3,
            title: 'Introduction à Python',
            description: 'Un cours complet pour débuter avec Python.',
            category: 'Programmation',
            duration: 10,
            thumbnail: '/img/python-course.jpg',
            status: 'completed',
            progress: 100,
            lastAccessed: '2023-05-20',
            bookmarked: false
          },
          {
            id: 4,
            title: 'Marketing Digital 101',
            description: 'Les bases du marketing digital pour les débutants.',
            category: 'Marketing',
            duration: 6,
            thumbnail: '/img/marketing-course.jpg',
            status: 'in-progress',
            progress: 30,
            lastAccessed: '2023-05-22',
            bookmarked: true
          },
          {
            id: 5,
            title: 'Gestion de Projet Agile',
            description: 'Apprenez à gérer des projets avec la méthodologie Agile.',
            category: 'Gestion',
            duration: 15,
            thumbnail: '/img/agile-course.jpg',
            status: 'completed',
            progress: 100,
            lastAccessed: '2023-05-25',
            bookmarked: false
          },
          {
            id: 6,
            title: 'Introduction à l\'IA',
            description: 'Découvrez les concepts fondamentaux de l\'intelligence artificielle.',
            category: 'IA',
            duration: 20,
            thumbnail: '/img/ai-course.jpg',
            status: 'in-progress',
            progress: 50,
            lastAccessed: '2023-05-28',
            bookmarked: true
          }
          
        ]
      }
    },
    methods: {
    handleAvatarUpload(event) {
      const file = event.target.files[0];
      if (file) {
        // Ici vous pourriez uploader le fichier vers votre serveur
        // Pour l'instant, nous créons juste une URL locale pour l'aperçu
        this.user.photoUrl = URL.createObjectURL(file);
        
        // En production, vous voudrez:
        // 1. Uploader le fichier vers votre serveur
        // 2. Recevoir l'URL de l'image depuis le serveur
        // 3. Mettre à jour le profil utilisateur dans votre base de données
      }
    }
    },
    computed: {
      filteredHistory() {
        let filtered = this.historyItems;
        
        // Filtre par statut
        if (this.selectedFilter !== 'all') {
          filtered = filtered.filter(item => {
            if (this.selectedFilter === 'completed') return item.status === 'completed';
            if (this.selectedFilter === 'in-progress') return item.status === 'in-progress';
            if (this.selectedFilter === 'bookmarked') return item.bookmarked;
            return true;
          });
        }
        
        // Filtre de recherche
        if (this.searchQuery) {
          const query = this.searchQuery.toLowerCase();
          filtered = filtered.filter(item => 
            item.title.toLowerCase().includes(query) || 
            item.description.toLowerCase().includes(query) ||
            item.category.toLowerCase().includes(query))
        }
        
        // Pagination
        const start = (this.currentPage - 1) * this.itemsPerPage;
        return filtered.slice(start, start + this.itemsPerPage);
      },
      totalPages() {
        return Math.ceil(this.historyItems.length / this.itemsPerPage);
      },
      completedCourses() {
        return this.historyItems.filter(item => item.status === 'completed').length;
      },
      hoursWatched() {
        return this.historyItems.reduce((total, item) => {
          return total + (item.progress / 100) * item.duration;
        }, 0).toFixed(1);
      },
      certificates() {
        return this.historyItems.filter(item => item.status === 'completed').length;
      }
    },
    methods: {
      formatDate(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('fr-FR', options);
      },
      continueCourse(id) {
        // Logique pour continuer un cours
        console.log(`Continuer le cours ${id}`);
      },
      reviewCourse(id) {
        // Logique pour réviser un cours
        console.log(`Réviser le cours ${id}`);
      },
      toggleBookmark(id) {
        const item = this.historyItems.find(item => item.id === id);
        if (item) item.bookmarked = !item.bookmarked;
      },
      showDetails(id) {
        // Logique pour afficher plus de détails
        console.log(`Afficher détails pour ${id}`);
      },
      nextPage() {
        if (this.currentPage < this.totalPages) this.currentPage++;
      },
      prevPage() {
        if (this.currentPage > 1) this.currentPage--;
      }
    }
  }

import '../Styles/UserHistory.css';
  </script>
  
