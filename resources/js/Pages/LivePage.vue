<template>
  <div class="instructor-live-container">
    <!-- En-tête -->
     <NavBar />
    <header class="header">
      <h1 class="title">Session de Formation en Direct</h1>
      <div class="live-controls">
        <button @click="toggleLive" :class="['live-btn', { 'live-active': isLive }]">
          {{ isLive ? 'Arrêter le Live' : 'Démarrer le Live' }}
        </button>
      </div>
    </header>

    <!-- Zone principale -->
    <main class="main-content">
      <!-- Zone vidéo du formateur -->
      <div class="video-section">
        <div class="video-wrapper">
          <video ref="video" class="video-feed" autoplay muted></video>
          <div v-if="!isCameraOn" class="video-off-overlay">
            Caméra désactivée
          </div>
          <div class="video-controls">
            <button @click="toggleCamera" class="control-btn">
              <svg v-if="isCameraOn" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364A9 9 0 0112 3a9 9 0 016.364 15.364M3 3l18 18" />
              </svg>
              {{ isCameraOn ? 'Désactiver Caméra' : 'Activer Caméra' }}
            </button>
            <button @click="toggleMic" class="control-btn">
              <svg v-if="isMicOn" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
              </svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364A9 9 0 0112 3a9 9 0 016.364 15.364M3 3l18 18" />
              </svg>
              {{ isMicOn ? 'Désactiver Micro' : 'Activer Micro' }}
            </button>
          </div>
        </div>

        <!-- Liste des participants -->
        <div class="participants-section">
          <h2 class="section-title">Participants ({{ participants.length }})</h2>
          <div class="participants-list">
            <div v-for="(participant, index) in participants" :key="index" class="participant">
              {{ participant.name }}
            </div>
          </div>
        </div>
      </div>

      <!-- Section des commentaires -->
      <div class="comments-section">
        <h2 class="section-title">Commentaires</h2>
        <div class="comments-list">
          <div v-for="(comment, index) in comments" :key="index" class="comment">
            <span class="comment-user">{{ comment.user }}:</span>
            <span class="comment-text">{{ comment.text }}</span>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
import NavBar from './NavBar.vue'; 
export default {
  name: 'InstructorLive',
  components: {
    NavBar,
  },
  data() {
    return {
      isLive: false,
      isCameraOn: false,
      isMicOn: false,
      stream: null,
      participants: [
        { name: 'Étudiant 1' },
        { name: 'Étudiant 2' },
        { name: 'Étudiant 3' },
      ],
      comments: [
        { user: 'Étudiant 1', text: 'Merci pour la session !' },
        { user: 'Étudiant 2', text: 'Pouvez-vous répéter la dernière partie ?' },
      ],
    };
  },
  methods: {
    async toggleCamera() {
      if (!this.isCameraOn) {
        try {
          this.stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: this.isMicOn });
          this.$refs.video.srcObject = this.stream;
          this.isCameraOn = true;
        } catch (err) {
          console.error('Erreur lors de l\'accès à la caméra :', err);
        }
      } else {
        const videoTrack = this.stream?.getVideoTracks()[0];
        if (videoTrack) videoTrack.stop();
        this.isCameraOn = false;
      }
    },
    async toggleMic() {
      if (!this.isMicOn && !this.stream) {
        try {
          this.stream = await navigator.mediaDevices.getUserMedia({ video: this.isCameraOn, audio: true });
          this.$refs.video.srcObject = this.stream;
          this.isMicOn = true;
        } catch (err) {
          console.error('Erreur lors de l\'accès au micro :', err);
        }
      } else {
        const audioTrack = this.stream?.getAudioTracks()[0];
        if (audioTrack) {
          audioTrack.enabled = !audioTrack.enabled;
          this.isMicOn = audioTrack.enabled;
        } else {
          try {
            const newStream = await navigator.mediaDevices.getUserMedia({ video: this.isCameraOn, audio: true });
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = newStream;
            this.$refs.video.srcObject = this.stream;
            this.isMicOn = true;
          } catch (err) {
            console.error('Erreur lors de l\'accès au micro :', err);
          }
        }
      }
    },
    toggleLive() {
      this.isLive = !this.isLive;
      if (!this.isLive && this.stream) {
        this.stream.getTracks().forEach(track => track.stop());
        this.isCameraOn = false;
        this.isMicOn = false;
        this.stream = null;
      }
    },
  },
  beforeDestroy() {
    if (this.stream) {
      this.stream.getTracks().forEach(track => track.stop());
    }
  },
};
import '../Styles/LivePage.css';
</script>

