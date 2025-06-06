<template>
  <div>
    <Navbar />
    <div class="live-container">
      <!-- Navigation hiérarchique -->
      <nav class="navigation">
        <a href="/categoriecontainer/1" class="nav-link">Catégorie Exemple</a>
        <span class="nav-separator">›</span>
        <a href="/cour/1" class="nav-link">Cours Exemple</a>
        <span class="nav-separator">›</span>
        <span class="nav-current">Leçon en Direct</span>
      </nav>

      <!-- Main Live Section -->
      <main class="live-content">
        <div class="video-section">
          <h1 class="live-title">Leçon en Direct</h1>
          <div class="video-player">
            <div class="live-status online">
              <i class="fas fa-circle"></i> En direct
            </div>
            <!-- Placeholder for video player -->
            <div class="video-placeholder">
              <video
                src="#"
                controls
                autoplay
                class="live-video"
              ></video>
            </div>
          </div>

          <div class="video-info">
            <p class="live-description">
              Description de la leçon en direct. Rejoignez-nous pour une session interactive avec votre formateur.
            </p>
            <div class="live-stats">
              <div class="stat-item">
                <i class="fas fa-users stat-icon"></i>
                <span>150 spectateurs</span>
              </div>
              <div class="stat-item">
                <i class="fas fa-clock stat-icon"></i>
                <span>1h30min</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Chat Section -->
        <aside class="chat-section">
          <h2 class="chat-title">Discussion en direct</h2>
          <div class="chat-messages">
            <div class="chat-message">
              <span class="message-user">Jean Dupont</span>
              <p class="message-text">Super cours, merci pour les explications !</p>
              <span class="message-time">11:15</span>
            </div>
            <div class="chat-message own-message">
              <span class="message-user">Vous</span>
              <p class="message-text">Une question sur le dernier point ?</p>
              <span class="message-time">11:16</span>
            </div>
          </div>
          <form class="chat-form">
            <input
              type="text"
              placeholder="Écrire un message..."
              class="chat-input"
            />
            <button type="submit" class="send-btn">
              <i class="fas fa-paper-plane"></i>
            </button>
          </form>
        </aside>
      </main>
    </div>
    <Footer />
  </div>
</template>

<script>
import Navbar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';

export default {
  name: 'LiveLesson',
  components: {
    Navbar,
    Footer,
  },
};
</script>

<style scoped>
/* Variables */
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

/* Layout */
.live-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2.5rem 1.5rem;
  font-family: 'Inter', system-ui, sans-serif;
  color: var(--text);
}

/* Navigation */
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

/* Live Content */
.live-content {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 2rem;
}

.video-section {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.live-title {
  font-size: 2.5rem;
  font-weight: 800;
  color: var(--text);
  background: linear-gradient(to right, var(--primary), var(--secondary));
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  line-height: 1.3;
}

.video-player {
  position: relative;
  background: var(--bg);
  border-radius: 12px;
  box-shadow: var(--card-shadow);
  overflow: hidden;
}

.live-status {
  position: absolute;
  top: 1rem;
  left: 1rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.4rem 0.9rem;
  border-radius: 20px;
  font-size: 0.9rem;
  font-weight: 500;
  z-index: 10;
}

.live-status.online {
  background: var(--success);
  color: white;
}

.live-status i {
  font-size: 0.8rem;
}

.video-placeholder {
  width: 100%;
  aspect-ratio: 16 / 9;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #1f2937;
}

.live-video {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.live-description {
  color: var(--text-light);
  font-size: 1.1rem;
  line-height: 1.7;
  margin-bottom: 1rem;
}

.live-stats {
  display: flex;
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

/* Chat Section */
.chat-section {
  background: white;
  border-radius: 12px;
  box-shadow: var(--card-shadow);
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  height: 500px;
}

.chat-title {
  font-size: 1.5rem;
  font-weight: 600;
  color: var(--text);
  margin-bottom: 1rem;
}

.chat-messages {
  flex: 1;
  overflow-y: auto;
  margin-bottom: 1rem;
  padding-right: 0.5rem;
}

.chat-message {
  margin-bottom: 1rem;
  padding: 0.75rem;
  border-radius: 8px;
  background: var(--bg);
}

.chat-message.own-message {
  background: var(--primary-light);
  margin-left: 2rem;
}

.message-user {
  font-weight: 600;
  color: var(--primary);
  font-size: 0.9rem;
}

.message-text {
  margin: 0.5rem 0;
  font-size: 0.95rem;
  color: var(--text);
}

.message-time {
  font-size: 0.8rem;
  color: var(--text-light);
}

.chat-form {
  display: flex;
  gap: 0.5rem;
  align-items: center;
}

.chat-input {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid var(--border);
  border-radius: 6px;
  font-size: 0.95rem;
}

.chat-input:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px var(--primary-light);
}

.send-btn {
  background: var(--primary);
  color: white;
  border: none;
  padding: 0.75rem;
  border-radius: 6px;
  cursor: pointer;
  transition: var(--transition);
}

.send-btn:hover {
  background: var(--secondary);
}

/* Responsive */
@media (max-width: 768px) {
  .live-container {
    padding: 2rem 1rem;
  }

  .live-content {
    grid-template-columns: 1fr;
  }

  .live-title {
    font-size: 2rem;
  }

  .chat-section {
    height: 400px;
  }

  .live-stats {
    flex-direction: column;
    gap: 1rem;
  }
}
</style>