<template>
  <div>
    <Navbar />
    <div class="chapter-container" v-if="cour && module && categorie">
      <!-- Navigation hiérarchique -->
      <nav class="navigation">
        <a :href="`/categoriecontainer/${categorie.id}`" class="nav-link">{{ categorie.nom }}</a>
        <span class="nav-separator">›</span>
        <a :href="`/cour/${cour.id}`" class="nav-link">{{ cour.titre }}</a>
        <span class="nav-separator">›</span>
        <span class="nav-current">{{ module.titre }}</span>
      </nav>

      <!-- En-tête du chapitre -->
      <header class="chapter-header">
        <h1 class="chapter-title">{{ module.titre }}</h1>
        <p class="chapter-description">{{ cour.description }}</p>
        
        <div class="chapter-stats">
          <div class="stat-item">
            <i class="fas fa-book-open stat-icon"></i>
            <span>{{ lessons.length }} leçons</span>
          </div>
          <div class="stat-item">
            <i class="fas fa-clock stat-icon"></i>
            <span v-if="totalVideoDuration > 0">{{ totalVideoDuration }} minutes</span>
          </div>
        </div>
      </header>

      <!-- Liste des leçons -->
      <main class="lessons-grid">
        <article 
          v-for="(lecon, index) in lessons" 
          :key="lecon.id" 
          class="lesson-card"
          @click="openLessonContent(lecon)"
        >
          <div class="lesson-header">
            <span class="lesson-number">Leçon {{ index + 1 }}</span>
            <span v-if="lecon.is_completed" class="completion-badge">
              <i class="fas fa-check-circle"></i> Terminé
            </span>
          </div>
          
          <div class="lesson-body">
            <h3 class="lesson-title">{{ lecon.titre }}</h3>
            <p class="lesson-summary">{{ lecon.summary }}</p>
          </div>
          <div class="lesson-footer">
            <span
              class="lesson-type"
              :class="[lecon.contenu, { 'disabled': !lecon.content_uploaded }]"
              :style="{ cursor: lecon.content_uploaded ? 'pointer' : 'not-allowed' }"
              @click.stop="openLessonType(lecon)"
              @keydown.enter.stop="openLessonType(lecon)"
              tabindex="0"
            >
              <i :class="getLessonTypeIcon(lecon.contenu)"></i>
              {{ getLessonTypeLabel(lecon.contenu) }}
            </span>
            <span class="lesson-duration" v-if="lecon.duree">
              <i class="fas fa-clock"></i> {{ parseDuration(lecon.duree) }} min
            </span>
            <div class="lesson-actions">
              <button 
                v-if="isFormateur" 
                class="upload-btn"
                @click.stop="openFileUpload(lecon)"
              >
                <i class="fas fa-upload"></i> Uploader
              </button>
              <span v-else class="lesson-status">
                {{ getLessonStatus(lecon) }}
              </span>
            </div>
          </div>
        </article>
      </main>

      <!-- Modal pour l'upload de fichiers -->
      <div v-if="showUploadModal" class="upload-modal">
        <div class="modal-content">
          <h3>Uploader du contenu pour {{ currentLesson.titre }}</h3>
          <form @submit.prevent="handleFileUpload">
            <div class="form-group">
              <label v-if="currentLesson.contenu === 'video'">Fichier vidéo</label>
              <label v-else-if="currentLesson.contenu === 'document'">Fichier document</label>
              <input 
                type="file" 
                :accept="getFileAccept()"
                @change="handleFileChange"
                ref="fileInput"
                required
              >
            </div>
            <div class="form-actions">
              <button type="button" @click="closeUploadModal">Annuler</button>
              <button type="submit">Uploader</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script>
import Navbar from '/resources/js/Pages/NavBar.vue'
import Footer from '/resources/js/Pages/Footer.vue';

export default {
  name: 'ChapterLessons',
  components: {
    Navbar,
    Footer,
  },
  props: {
    cour: Object,
    module: Object,
    categorie: Object,
    isFormateur: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      showUploadModal: false,
      currentLesson: null,
      selectedFile: null
    }
  },
  computed: {
    lessons() {
      return (this.module.lecons || []).map(lecon => ({
        ...lecon,
        content_uploaded: true
      }));
    },
    totalVideoDuration() {
      const lessons = Array.isArray(this.lessons) ? this.lessons : [];
      return lessons
        .filter(l => l.contenu === 'video')
        .reduce((sum, l) => sum + this.parseDuration(l.duree), 0)
    }
  },
  methods: {
    getLessonTypeIcon(type) {
      if (type === 'video') return 'fas fa-video'
      if (type === 'document') return 'fas fa-file-alt'
      if (type === 'live') return 'fas fa-broadcast-tower'
      return 'fas fa-question'
    },
    getLessonTypeLabel(type) {
      const labels = {
        'video': 'Vidéo',
        'document': 'Document',
        'live': 'Live'
      };
      return labels[type] || 'Contenu';
    },
    getLessonStatus(lecon) {
      if (!lecon.content_uploaded) return 'Contenu non disponible';
      if (lecon.is_completed) return 'Terminé';
      return 'À commencer';
    },
    parseDuration(duree) {
      if (!duree) return 0
      const match = duree.match(/(\d{2})h(\d{2})min(\d{2})s/)
      if (!match) return 0
      const [, h, min, s] = match.map(Number)
      return h * 60 + min + (s > 0 ? 1 : 0)
    },
    openLessonType(lecon) {
  console.log('openLessonType called', lecon);
  if (!lecon.content_uploaded) return;
  if (lecon.contenu === 'video') {
    window.location.href = `/lecon/video/${lecon.id}`;
  } else if (lecon.contenu === 'document') {
    window.location.href = `/lecon/document/${lecon.id}`;
  }
},
    openLessonContent(lecon) {
      console.log('openLessonContent called', lecon);
      if (!this.isFormateur && lecon.content_uploaded) {
        if (lecon.contenu === 'video') {
          window.location.href = `/lecon/video/${lecon.id}`;
        } else if (lecon.contenu === 'document') {
          this.openLessonDocument(lecon);
        } else {
          this.$emit('view-lesson', lecon);
        }
      } else if (this.isFormateur) {
        this.openFileUpload(lecon);
      }
    },
    openLessonDocument(lecon) {
      if (lecon.contenu === 'document' && lecon.document_url) {
        window.location.href = `/lecon/document/${lecon.id}`;
      }
    },
    openFileUpload(lecon) {
      this.currentLesson = lecon;
      this.showUploadModal = true;
      this.selectedFile = null;
    },
    closeUploadModal() {
      this.showUploadModal = false;
      this.currentLesson = null;
    },
    getFileAccept() {
      if (this.currentLesson?.contenu === 'video') return 'video/*';
      if (this.currentLesson?.contenu === 'document') return '.pdf,.doc,.docx,.ppt,.pptx,.txt';
      return '*';
    },
    handleFileChange(event) {
      this.selectedFile = event.target.files[0];
    },
    handleFileUpload() {
      if (!this.selectedFile) return;
      
      const formData = new FormData();
      formData.append('file', this.selectedFile);
      formData.append('lesson_id', this.currentLesson.id);
      
      axios.post('/api/lessons/upload', formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      .then(response => {
        this.$emit('lesson-updated', {
          ...this.currentLesson,
          content_uploaded: true,
          content_url: response.data.fileUrl
        });
        
        this.closeUploadModal();
      })
      .catch(error => {
        console.error('Upload error:', error);
        alert("Une erreur s'est produite lors de l'upload");
      });
    }
  }
}
</script>

<style scoped>
:root {
  --primary: #4f46e5;
  --primary-light: #e8edff;
  --secondary: #3b0764;
  --success: #06b6d4;
  --text: #1f2937;
  --text-light: #6b7280;
  --border: #e5e7eb;
  --bg: #f9fafb;
  --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.chapter-container {
  max-width: 900px;
  margin: 0 auto;
  padding: 2.5rem 1.5rem;
  font-family: 'Inter', system-ui, sans-serif;
  color: var(--text);
}

.navigation {
  display: flex;
  align-items: center;
  margin-bottom: 2rem;
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--text-light);
}

.nav-link {
  color: var(--primary);
  text-decoration: none;
  transition: var(--transition);
  padding: 0.25rem 0.5rem;
  border-radius: 6px;
}

.nav-link:hover {
  background: var(--primary-light);
  color: var(--secondary);
}

.nav-separator {
  margin: 0 0.75rem;
  color: var(--text-light);
}

.nav-current {
  font-weight: 600;
  color: var(--text);
}

.chapter-header {
  margin-bottom: 3rem;
  text-align: center;
}

.chapter-title {
  font-size: 2.5rem;
  font-weight: 800;
  margin-bottom: 1rem;
  color: var(--text);
  line-height: 1.3;
  background: linear-gradient(to right, var(--primary), var(--secondary));
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.chapter-description {
  color: var(--text-light);
  margin: 0 auto 1.5rem;
  line-height: 1.7;
  max-width: 600px;
  font-size: 1.1rem;
}

.chapter-stats {
  display: flex;
  justify-content: center;
  gap: 2rem;
  background: var(--bg);
  padding: 1rem;
  border-radius: 8px;
  box-shadow: var(--card-shadow);
}

.stat-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 1rem;
  font-weight: 500;
  color: var(--text);
}

.stat-icon {
  color: var(--primary);
  font-size: 1.2rem;
}

.lessons-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 3rem;
}

.lesson-card {
  background: white;
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 1.75rem;
  cursor: pointer;
  transition: var(--transition);
  box-shadow: var(--card-shadow);
  position: relative;
  overflow: hidden;
}

.lesson-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
  border-color: var(--primary);
}

.lesson-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: var(--primary);
  transform: translateX(-100%);
  transition: var(--transition);
}

.lesson-card:hover::before {
  transform: translateX(0);
}

.lesson-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.25rem;
}

.lesson-number {
  font-weight: 700;
  color: var(--primary);
  font-size: 1.1rem;
}

.completion-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.85rem;
  background: var(--success);
  color: white;
  padding: 0.3rem 0.9rem;
  border-radius: 20px;
  font-weight: 500;
}

.lesson-body {
  margin-bottom: 1.5rem;
}

.lesson-title {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 0.75rem;
  color: var(--text);
}

.lesson-summary {
  color: var(--text-light);
  font-size: 0.95rem;
  line-height: 1.6;
}

.lesson-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.9rem;
}

.lesson-type {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.4rem 0.9rem;
  border-radius: 20px;
  font-weight: 500;
}

.lesson-type.video {
  background: var(--primary-light);
  color: var(--primary);
}

.lesson-type.document {
  background: #fef3c7;
  color: #d97706;
}

.lesson-type.live {
  background: #fce7f3;
  color: #db2777;
}

.lesson-type.disabled {
  opacity: 0.5;
}

.lesson-duration {
  color: var(--text-light);
  display: flex;
  align-items: center;
  gap: 0.4rem;
}

.upload-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  animation: fadeIn 0.3s ease;
}

.modal-content {
  background: white;
  padding: 2rem;
  border-radius: 12px;
  max-width: 550px;
  width: 90%;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  transform: scale(0.95);
  animation: scaleIn 0.3s ease forwards;
}

.modal-content h3 {
  margin-top: 0;
  margin-bottom: 1.5rem;
  font-size: 1.5rem;
  font-weight: 600;
  color: var(--text);
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.75rem;
  font-weight: 500;
  color: var(--text);
}

.form-group input[type="file"] {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid var(--border);
  border-radius: 6px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}

.form-actions button {
  padding: 0.75rem 1.5rem;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: var(--transition);
}

.form-actions button[type="submit"] {
  background: var(--primary);
  color: white;
  border: none;
}

.form-actions button[type="submit"]:hover {
  background: var(--secondary);
}

.form-actions button[type="button"] {
  background: var(--bg);
  border: 1px solid var(--border);
  color: var(--text);
}

.form-actions button[type="button"]:hover {
  background: #e5e7eb;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1;}
}

@keyframes scaleIn {
  from { transform: scale(0.95); }
  to { transform: scale(1); }
}

@media (max-width: 768px) {
  .chapter-container {
    padding: 2rem 1rem;
  }
  
  .chapter-title {
    font-size: 2rem;
  }
  
  .chapter-stats {
    flex-direction: column;
    gap: 1rem;
    padding: 0.75rem;
  }
  
  .lesson-card {
    padding: 1.5rem;
  }

  .lessons-grid {
    grid-template-columns: 1fr;
  }
}
</style>
