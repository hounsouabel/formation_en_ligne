<template>
  <div class="video-page-container">
    <div class="main-content">
      <!-- Lecteur vidéo ou caméra -->
      <div class="video-container">
        <!-- Affichage du flux caméra -->
        <video 
          v-if="useCamera" 
          ref="cameraPreview" 
          autoplay 
          playsinline
          class="camera-preview"
        ></video>
        
        <!-- Lecteur pour les flux externes -->
        <video 
          v-else
          ref="videoPlayer" 
          class="video-js vjs-default-skin video-player" 
          controls
        ></video>
        
        <!-- Contrôles de la caméra -->
        <div v-if="useCamera" class="camera-controls">
              <button @click="toggleCamera">{{ cameraActive ? 'Arrêter' : 'Activer' }} la caméra</button>
          <select v-model="selectedCamera" @change="changeCamera">
            <option v-for="device in videoDevices" :key="device.deviceId" :value="device.deviceId">
              {{ device.label || `Caméra ${device.deviceId}` }}
            </option>
          </select>
        </div>
        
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
            <button class="action-btn"><i class="fas fa-share"></i>Share </button>
            <button class="action-btn more-btn"><i class="fas fa-ellipsis-h"></i></button>
          </div>
        </div>
      </div>
      
      <!-- Liste des suggestions -->
      <div class="suggestions-sidebar">
        <div v-for="video in suggestedVideos" :key="video.id" class="suggested-video" @click="changeVideo(video)">
          <img :src="video.thumbnail" class="videoThumbnail">
          <div class="video-details">
            <h4>{{ video.title }}</h4>
            <p>{{ video.channel }}</p>
            <div class="video-stats">
              <span>{{ video.views }} vues</span>
              <span> • </span>
              <span>{{ video.date }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import videojs from 'video.js'
import 'video.js/dist/video-js.css'

export default {
  name0: 'VideoPlayer',
  props: {
    options: {
      type: Object,
      default: () => ({})
    },
    useCamera: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      player: null,
      cameraActive: false,
      videoDevices: [],
      selectedCamera: '',
      mediaStream: null,
      currentVideo: {
        id: 1,
        title: "Une Amitié Inattendue | Tessa Thompson (Thor) | Film Complet en Français | Comédie Dramatique",
        views: "1,07 M",
        date: "il y a 2 semaines",
        channel: "Boxoffice | TEEN",
        subscribers: "1,07 M d'abonnés",
        likes: "10 k",
        channelAvatar: "https://via.placeholder.com/40",
      },
      suggestedVideos: [
        {
          id: 2,
          title: "Escort Girl Pour Payer Ses études (2019) | Alexandra...",
          channel: "Movie Surf | French Thriller",
          views: "693 k",
          date: "il y a 1 an",
          thumbnail: "https://via.placeholder.com/110x62",
          src: "https://example.com/videos/escort-girl.mp4" // Ajoute une source valide
        },
        {
          id: 3,
          title: "Women Prison | Film Complet en Français | Suspense",
          channel: "Boxoffice | Films Complets en F...",
          views: "931 k",
          date: "il y a 1 mois",
          thumbnail: "https://via.placeholder.com/110x62",
          src: "https://example.com/videos/women-prison.mp4" // Ajoute une source valide
        },
        {
          id: 4,
          title: "MOI ET MOI - ARGENT ET AFFAIRES",
          channel: "FERICHTY247",
          views: "1,4 M",
          date: "il y a 3 semaines",
          thumbnail: "https://via.placeholder.com/110x62",
          src: "https://example.com/videos/moi-et-moi.mp4" // Ajoute une source valide
        },
      ]
    }
  },
  async mounted() {
    if (!this.useCamera) {
      this.initializePlayer()
    } else {
      await this.getVideoDevices()
    }
  },
  beforeDestroy() {
    if (this.player) {
      this.player.dispose()
    }
    this.stopCamera()
  },
  methods: {
    initializePlayer() {
      this.player = videojs(this.$refs.videoPlayer, {
        ...this.options,
        sources: [{
          src: this.currentVideo.src || 'https://example.com/video.mp4',
          type: 'video/mp4'
        }],
        controls: true,
        autoplay: false,
        responsive: true,
        fluid: true
      }, () => {
        this.$emit('ready', this.player)
      })
    },
    
    async getVideoDevices() {
      try {
        const devices = await navigator.mediaDevices.enumerateDevices()
        this.videoDevices = devices.filter(device => device.kind === 'videoinput')
        
        if (this.videoDevices.length > 0) {
          this.selectedCamera = this.videoDevices[0].deviceId
        }
      } catch (error) {
        console.error('Erreur lors de la récupération des appareils:', error)
      }
    },
    
    async toggleCamera() {
      if (this.cameraActive) {
        this.stopCamera()
      } else {
        await this.startCamera()
      }
    },
    
    async startCamera() {
      try {
        const constraints = {
          video: { 
            deviceId: this.selectedCamera ? { exact: this.selectedCamera } : undefined,
            width: { ideal: 1280 },
            height: { ideal: 720 }
          }
        }
        
        this.mediaStream = await navigator.mediaDevices.getUserMedia(constraints)
        this.$refs.cameraPreview.srcObject = this.mediaStream
        this.cameraActive = true
        this.$emit('camera-started', this.mediaStream)
        
      } catch (error) {
        console.error('Erreur lors de l\'activation de la caméra:', error)
        alert(`Impossible d'accéder à la caméra: ${error.message}`)
      }
    },
    
    stopCamera() {
      if (this.mediaStream) {
        this.mediaStream.getTracks().forEach(track => track.stop())
        this.mediaStream = null
      }
      
      if (this.$refs.cameraPreview) {
        this.$refs.cameraPreview.srcObject = null
      }
      
      this.cameraActive = false
      this.$emit('camera-stopped')
    },
    
    async changeCamera() {
      if (this.cameraActive) {
        this.stopCamera()
        await this.startCamera()
      }
    },
    
    changeVideo(video) {
      if (!this.useCamera) {
        this.currentVideo = video
        this.player.src({ src: video.src, type: 'video/mp4' })
        this.player.load()
        this.player.play()
      }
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

/* Style du lecteur vidéo et de la caméra */
.camera-preview,
.video-player {
  width: 100%;
  aspect-ratio: 16/9;
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Contrôles de la caméra */
.camera-controls {
  margin-top: 10px;
  display: flex;
  gap: 10px;
}

.camera-controls button {
  padding: 8px 16px;
  background: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.camera-controls select {
  padding: 8px;
  border-radius: 4px;
  border: 1px solid #ddd;
  flex-grow: 1;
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

.videoThumbnail {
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

  .camera-preview,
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

  .videoThumbnail {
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

  .camera-controls {
    flex-direction: column;
  }

  .camera-controls button,
  .camera-controls select {
    width: 100%;
  }
}
</style>