<template>
  <div class="video-page-container">
    <div class="main-content">
      <!-- Lecteur vidéo et informations -->
      <div class="video-container">
        <video-player :options="videoOptions" />
        
        <!-- Informations sur la vidéo -->
        <div class="video-info">
          <h1>{{ currentVideo.title }}</h1>
          <div class="video-meta">
            <div class="channel-info">
              <img :src="currentVideo.channelAvatar" class="channel-avatar">
              <span class="channel-name">{{ currentVideo.channel }}</span>
              <span class="subscribers">{{ currentVideo.subscribers }}</span>
            </div>
            <button class="subscribe-btn">S'abonner</button>
          </div>
          <div class="video-actions">
            <button class="action-btn"><i class="fas fa-thumbs-up"></i> {{ currentVideo.likes || '10 k' }}</button>
            <button class="action-btn"><i class="fas fa-thumbs-down"></i></button>
            <button class="action-btn"><i class="fas fa-share"></i> Partager</button>
            <button class="action-btn more-btn"><i class="fas fa-ellipsis-h"></i></button>
          </div>
        </div>
        
        <!-- Section commentaires (non visible dans l'image mais incluse pour complétude) -->
        <div class="comments-section">
          <h3>Commentaires</h3>
          <div class="comment-form">
            <textarea v-model="newComment" placeholder="Ajouter un commentaire..."></textarea>
            <button @click="addComment">Publier</button>
          </div>
          <div class="comments-list">
            <div v-for="comment in comments" :key="comment.id" class="comment">
              <img :src="comment.user.avatar" class="user-avatar">
              <div class="comment-content">
                <strong>{{ comment.user.name }}</strong>
                <p>{{ comment.text }}</p>
                <small>{{ comment.date }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Liste des suggestions -->
      <div class="suggestions-sidebar">
        <div v-for="video in suggestedVideos" :key="video.id" class="suggested-video" @click="changeVideo(video)">
          <img :src="video.thumbnail" class="video-thumbnail">
          <div class="video-details">
            <h4>{{ video.title }}</h4>
            <p>{{ video.channel }}</p>
            <div class="video-stats">
              <span>{{ video.views }} vues</span>
              <span>•</span>
              <span>{{ video.date }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VideoPlayer from './VideoPlayer.vue'

export default {
  components: {
    VideoPlayer
  },
  data() {
    return {
      currentVideo: {
        id: 1,
        title: "Une Amitié Inattendue | Tessa Thompson (Thor) | Film Complet en Français | Comédie Dramatique",
        views: "1,07 M",
        date: "il y a 2 semaines",
        channel: "Boxoffice | TEEN",
        subscribers: "1,07 M d'abonnés",
        likes: "10 k",
        channelAvatar: "https://via.placeholder.com/40", // Remplace par une URL réelle si nécessaire
      },
      newComment: "",
      comments: [
        {
          id: 1,
          user: {
            name: "Jean Dupont",
            avatar: "https://i.pravatar.cc/40?img=1"
          },
          text: "Très bon film, j'ai adoré la performance de Tessa Thompson !",
          date: "il y a 2 jours"
        },
        {
          id: 2,
          user: {
            name: "Marie Martin",
            avatar: "https://i.pravatar.cc/40?img=2"
          },
          text: "La fin m'a vraiment surprise, je ne m'y attendais pas du tout.",
          date: "il y a 1 jour"
        }
      ],
      suggestedVideos: [
        {
          id: 2,
          title: "Escort Girl Pour Payer Ses études (2019) | Alexandra...",
          channel: "Movie Surf | French Thriller",
          views: "693 k",
          date: "il y a 1 an",
          thumbnail: "https://via.placeholder.com/110x62"
        },
        {
          id: 3,
          title: "Women Prison | Film Complet en Français | Suspense",
          channel: "Boxoffice | Films Complets en F...",
          views: "931 k",
          date: "il y a 1 mois",
          thumbnail: "https://via.placeholder.com/110x62"
        },
        {
          id: 4,
          title: "MOI ET MOI - ARGENT ET AFFAIRES",
          channel: "FERICHTY247",
          views: "1,4 M",
          date: "il y a 3 semaines",
          thumbnail: "https://via.placeholder.com/110x62"
        },
        {
          id: 5,
          title: "FASHIONISTA | Film Complet en Français | Comédie",
          channel: "myChiKbAA",
          views: "654 k",
          date: "il y a 1 an",
          thumbnail: "https://via.placeholder.com/110x62"
        },
        {
          id: 6,
          title: "La fausse baby-sitter | Film Thriller Complet en Français !",
          channel: "The Best Of Thriller",
          views: "55 k",
          date: "il y a 3 jours",
          thumbnail: "https://via.placeholder.com/110x62",
          isNew: true
        }
      ],
      videoOptions: {
        autoplay: false,
        controls: true,
        sources: [{
          src: 'https://example.com/video.mp4',
          type: 'video/mp4'
        }]
      }
    }
  },
  methods: {
    addComment() {
      if (this.newComment.trim()) {
        this.comments.unshift({
          id: Date.now(),
          user: {
            name: "Vous",
            avatar: "https://i.pravatar.cc/40?img=5"
          },
          text: this.newComment,
          date: "à l'instant"
        })
        this.newComment = ""
      }
    },
    changeVideo(video) {
      this.currentVideo = video
    }
  }
}
</script>

<style scoped>
.video-page-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 20px;
}

.main-content {
  display: flex;
  gap: 20px;
}

.video-container {
  flex: 2;
  min-width: 0;
}

.suggestions-sidebar {
  flex: 1;
  max-width: 400px;
}

/* Style du lecteur vidéo */
.video-player {
  width: 100%;
  aspect-ratio: 16/9;
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Informations sur la vidéo */
.video-info {
  margin-top: 15px;
}

.video-info h1 {
  font-size: 1.25rem;
  font-weight: 500;
  margin: 0;
  line-height: 1.4;
}

.video-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 10px 0;
}

.channel-info {
  display: flex;
  align-items: center;
  gap: 10px;
}

.channel-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
}

.channel-name {
  font-size: 0.9rem;
  font-weight: 500;
  color: #333;
}

.subscribers {
  font-size: 0.85rem;
  color: #606060;
  margin-left: 5px;
}

.subscribe-btn {
  background: #000;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 20px;
  cursor: pointer;
  font-size: 0.9rem;
  font-weight: 500;
}

.subscribe-btn:hover {
  background: #333;
}

/* Boutons d'action */
.video-actions {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.action-btn {
  background: #f0f0f0;
  border: none;
  padding: 8px 16px;
  border-radius: 20px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 0.9rem;
  color: #333;
}

.action-btn i {
  font-size: 1rem;
}

.action-btn:hover {
  background: #e0e0e0;
}

.more-btn {
  padding: 8px;
}

/* Section commentaires */
.comments-section {
  margin-top: 40px;
  padding-top: 20px;
  border-top: 1px solid #eee;
}

.comments-section h3 {
  font-size: 1.1rem;
  margin-bottom: 20px;
}

.comment-form textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #ddd;
  border-radius: 8px;
  resize: vertical;
  min-height: 90px;
  margin-bottom: 12px;
  font-size: 0.9rem;
}

.comment-form button {
  background: #065fd4;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 20px;
  cursor: pointer;
  font-size: 0.9rem;
}

.comments-list {
  margin-top: 20px;
}

.comment {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 1px solid #eee;
}

.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
}

.comment-content {
  flex: 1;
}

.comment-content p {
  margin: 8px 0;
  white-space: pre-line;
}

.comment-content small {
  color: #606060;
  font-size: 0.8rem;
}

/* Suggestions */
.suggested-video {
  display: flex;
  gap: 8px;
  margin-bottom: 12px;
  cursor: pointer;
  padding: 6px;
  border-radius: 4px;
}

.suggested-video:hover {
  background: #f5f5f5;
}

.video-thumbnail {
  width: 110px;
  height: 62px;
  border-radius: 4px;
  object-fit: cover;
}

.video-details {
  flex: 1;
}

.video-details h4 {
  font-size: 0.9rem;
  line-height: 1.2;
  margin: 0 0 3px 0;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.video-details p {
  color: #606060;
  font-size: 0.8rem;
  margin: 2px 0;
}

.video-stats {
  color: #606060;
  font-size: 0.75rem;
}

/* Responsivité */
@media (max-width: 900px) {
  .main-content {
    flex-direction: column;
  }

  .suggestions-sidebar {
    max-width: none;
  }

  .video-player {
    width: 100%;
    min-height: 200px;
  }
}

@media (max-width: 600px) {
  .video-info h1 {
    font-size: 1.1rem;
  }

  .channel-info {
    flex-direction: column;
    align-items: flex-start;
  }

  .subscribers {
    margin-left: 0;
  }

  .subscribe-btn {
    margin-top: 8px;
    width: 100%;
    text-align: center;
  }

  .video-actions {
    flex-wrap: wrap;
  }

  .suggested-video {
    gap: 6px;
  }

  .video-thumbnail {
    width: 90px;
    height: 51px;
  }

  .video-details h4 {
    font-size: 0.85rem;
  }

  .video-details p,
  .video-stats {
    font-size: 0.7rem;
  }
}
</style>