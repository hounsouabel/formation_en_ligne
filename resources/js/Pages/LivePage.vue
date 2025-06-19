<template>
  <div>
    <NavBar />
    <section>
      <div>
        <div>
          <div class="auth-form">
            <!-- Liste des Lives -->
            <div class="live-header">
              <h2><font-awesome-icon :icon="faCircle" class="live-icon" /> Formations en Direct – Apprenez en Live !</h2>
            </div>
            <div class="live-list">
              <div 
                v-for="live in ongoingLives" 
                :key="live.id" 
                class="live-card"
              >
                <div class="live-badge">
                  <font-awesome-icon :icon="faCircle" class="live-icon" /> EN DIRECT
                </div>
                <div class="card-content">
                  <h3>{{ live.title }}</h3>
                  <p class="live-description">{{ live.description }}</p>
                  <div class="live-meta">
                    <span><font-awesome-icon :icon="faUserTie" /> {{ live.trainer }}</span>
                    <span><font-awesome-icon :icon="faHourglassHalf" /> {{ live.duration }}</span>
                  </div>
                </div>
                <div class="live-actions">
                  <a 
                    :href="live.link" 
                    class="join-button"
                    target="_blank"
                  >
                    Rejoindre
                  </a>
                  <span class="live-time">
                    <font-awesome-icon :icon="faClock" /> {{ live.startTime }}
                  </span>
                </div>
              </div>
            </div>

            <p v-if="ongoingLives.length === 0" class="empty-message">
              Aucun live en cours pour le moment.
            </p>
          </div>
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
import { faClock, faCircle, faUserTie, faHourglassHalf } from '@fortawesome/free-solid-svg-icons';

export default {
  name: 'LivePage',
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon
  },
  data() {
    return {
      lives: [
        {
          id: 1,
          title: "Marketing Digital Avancé",
          description: "Maîtrisez les outils Google Ads et Facebook Business avec des cas pratiques concrets pour booster vos campagnes.",
          trainer: "Jean Dupont",
          duration: "1h30",
          link: "https://meet.google.com/abc-xyz",
          status: "ongoing",
          startTime: "14:00"
        },
        {
          id: 2,
          title: "Gestion de Projet Agile",
          description: "Découvrez comment implémenter Scrum dans vos projets avec des retours d'expérience d'experts du secteur.",
          trainer: "Marie Martin",
          duration: "2h",
          link: "https://meet.google.com/def-uvw",
          status: "ongoing",
          startTime: "16:00"
        },
        {
          id: 3,
          title: "Développement Web Moderne",
          description: "Apprenez Vue.js et Tailwind CSS à travers un projet pratique de création de tableau de bord administrateur.",
          trainer: "Thomas Lambert",
          duration: "1h45",
          link: "https://meet.google.com/ghi-rst",
          status: "ongoing",
          startTime: "10:00"
        }
      ],
      faClock,
      faCircle,
      faUserTie,
      faHourglassHalf
    };
  },
  computed: {
    ongoingLives() {
      return this.lives.filter(live => live.status === 'ongoing');
    }
  }
};
</script>

<style scoped>
.auth-layout {
  max-width: 1200px;
  margin: 0 auto;
  padding: 1rem;
}

.auth-form {
  width: 100%;
}

.live-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  width: 100%;
}

.live-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  border: 1px solid #e0e0e0;
  border-radius: 10px;
  padding: 1rem;
  background: white;
  width: 100%;
  box-sizing: border-box;
}

.card-content {
  flex-grow: 1;
  padding-right: 1rem;
}

.live-actions {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.5rem;
}

.live-badge {
  display: inline-block;
  padding: 0.2rem 0.6rem;
  border-radius: 20px;
  font-size: 0.75em;
  background: white;
  color: red;
  margin-right: 1rem;
  white-space: nowrap;
  border: 1px solid red;
}

.live-icon {
  color: red;
  margin-right: 0.5rem;
}
.icon{
  color: var(--black);
}
.live-time {
  font-size: 0.8em;
  color: #555;
  white-space: nowrap;
}

h3 {
  font-size: 1.1rem;
  margin: 0 0 0.3rem 0;
  color: var(--black);
}

.live-description {
  color: #666;
  margin: 0.3rem 0;
  font-size: 0.9rem;
  line-height: 1.4;
}

.live-meta {
  display: flex;
  gap: 1rem;
  font-size: 0.8em;
  color: var(--black);
  margin-top: 0.5rem;
}

.live-meta span {
  display: flex;
  align-items: center;
  gap: 0.3rem;
}

.join-button {
  display: inline-block;
  padding: 0.4rem 0.8rem;
  font-size: 0.8rem;
  border-radius: 6px;
  background: var(--primary-color);
  color: white;
  text-decoration: none;
  transition: background 0.2s;
  white-space: nowrap;
}

.empty-message {
  text-align: center;
  color: #888;
  font-style: italic;
  padding: 2rem;
}

@media (max-width: 768px) {
  .live-card {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .card-content {
    padding-right: 0;
    margin: 0.5rem 0;
  }
  
  .live-actions {
    align-items: flex-end;
    width: 100%;
  }
  
  .join-button {
    align-self: flex-end;
  }
  
  .live-time {
    align-self: flex-end;
  }
}
</style>