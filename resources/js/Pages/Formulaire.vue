<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>Devenir Formateur</h2>
        <form @submit.prevent="submitForm" enctype="multipart/form-data">
          <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" v-model="form.nom" required />
          </div>
          <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" v-model="form.prenom" required />
          </div>
          <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" v-model="form.email" required />
          </div>
          <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" v-model="form.password" required />
          </div>
          <div class="form-group">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" v-model="form.password_confirmation" required />
          </div>
          <div class="form-group">
            <label for="telephone">Numéro de téléphone</label>
            <input type="tel" id="telephone" v-model="form.telephone" />
          </div>
          <div class="form-group">
            <label for="domaines">Domaine(s) de formation</label>
            <input type="text" id="domaines" v-model="form.domaines" placeholder="Séparer par des virgules" required />
          </div>
          <div class="form-group">
            <label for="cv">Curriculum Vitae (PDF)</label>
            <input type="file" id="cv" accept="application/pdf" @change="onFileChange($event, 'cv')" required />
            <div v-if="cvPreview" class="cv-preview mt-2">
              <iframe :src="cvPreview" width="100%" height="300px"></iframe>
              <a :href="cvPreview" target="_blank" class="btn btn-link mt-1">Ouvrir le CV dans un nouvel onglet</a>
            </div>
          </div>
          <div class="form-group">
            <label for="photo">Photo (optionnel)</label>
            <input type="file" id="photo" accept="image/*" @change="onFileChange($event, 'photo')" />
            <div class="avatar-preview mt-2">
              <img
                v-if="photoPreview"
                :src="photoPreview"
                alt="Aperçu de la photo"
                class="avatar-img"
              />
              <img
                v-else
                :src="defaultAvatar"
                alt="Avatar par défaut"
                class="avatar-img"
              />
            </div>
          </div>
          <button type="submit" class="btn btn-primary" :disabled="loading">
            <span v-if="loading">Envoi en cours...</span>
            <span v-else>Envoyer les informations</span>
          </button>
        </form>
        <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import axios from 'axios';

export default {
  name: "Formulaire",
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon,
  },
  data() {
    return {
      form: {
        nom: '',
        prenom: '',
        email: '',
        telephone: '',
        domaines: '',
        password: '',
        password_confirmation: '',
      },
      cv: null,
      cvPreview: null,
      photo: null,
      photoPreview: null,
      loading: false,
      errorMessage: '',
      successMessage: '',
      defaultAvatar: '/images/default-avatar.jpeg',
    };
  },
  methods: {
    onFileChange(event, field) {
      const file = event.target.files[0];
      if (field === 'cv') {
        this.cv = file;
        if (file) {
          this.cvPreview = URL.createObjectURL(file);
        } else {
          this.cvPreview = null;
        }
      }
      if (field === 'photo') {
        this.photo = file;
        if (file) {
          const reader = new FileReader();
          reader.onload = (e) => {
            this.photoPreview = e.target.result;
          };
          reader.readAsDataURL(file);
        } else {
          this.photoPreview = null;
        }
      }
    },
    async submitForm() {
      this.loading = true;
      this.errorMessage = '';
      this.successMessage = '';
      const formData = new FormData();
      Object.keys(this.form).forEach(key => {
        formData.append(key, this.form[key]);
      });
      if (this.cv) formData.append('cv', this.cv);
      if (this.photo) formData.append('photo', this.photo);

      try {
        const response = await axios.post('/api/formateurs/register', formData, {
          headers: { 'Content-Type': 'multipart/form-data' },
        });
        this.successMessage = response.data.message;
        setTimeout(() => {
          window.location.href = response.data.redirect_url; // Redirection dynamique
        }, 1200);
      } catch (error) {
        if (error.response && error.response.data && error.response.data.errors) {
          this.errorMessage = Object.values(error.response.data.errors).flat().join(' ');
        } else if (error.response && error.response.data && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          this.errorMessage = 'Une erreur est survenue lors de l’enregistrement.';
        }
        this.loading = false;
      } finally {
        this.loading = false;
      }
    }
  }
};
import '../Styles/Formulaire.css';
</script>

<style scoped>
.success-message {
  color: green;
  margin-top: 10px;
}

.error-message {
  color: red;
  margin-top: 10px;
}

.avatar-preview {
  display: flex;
  align-items: center;
  min-height: 60px;
}
.avatar-img {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #ddd;
}
.cv-preview {
  margin-top: 10px;
}
</style>