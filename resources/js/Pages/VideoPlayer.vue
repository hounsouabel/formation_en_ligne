<template>
  <div>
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
      class="video-js vjs-default-skin" 
      controls
    ></video>
    
    <div v-if="useCamera" class="camera-controls">
      <button @click="toggleCamera">{{ cameraActive ? 'Arrêter' : 'Activer' }} la caméra</button>
      <select v-model="selectedCamera" @change="changeCamera">
        <option v-for="device in videoDevices" :key="device.deviceId" :value="device.deviceId">
          {{ device.label || `Caméra ${device.deviceId}` }}
        </option>
      </select>
    </div>
  </div>
</template>

<script>
import videojs from 'video.js'
import 'video.js/dist/video-js.css'

export default {
  name: 'VideoPlayer',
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
      mediaStream: null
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
      this.player = videojs(this.$refs.videoPlayer, this.options, () => {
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
    }
  }
}
</script>

<style scoped>
.camera-preview {
  width: 100%;
  max-height: 500px;
  background: #000;
  border-radius: 8px;
}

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
</style>