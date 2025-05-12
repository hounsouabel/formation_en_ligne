<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>Devenir Formateur</h2>
        <form @submit.prevent="submitFormateur" v-if="!formateurId">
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
          <button type="submit" class="btn btn-primary" :disabled="loading">
            <span v-if="loading">Envoi en cours...</span>
            <span v-else>Envoyer les informations</span>
          </button>
        </form>

        <form @submit.prevent="uploadFiles" v-else>
          <div class="form-group">
            <label for="cv">Curriculum Vitae (PDF)</label>
            <PdfViewer ref="cvViewer" acceptType="pdf" @file-selected="handleFileUpload('cv')" />
          </div>
          <div class="form-group">
            <label for="photo">Photo (optionnel)</label>
            <PdfViewer ref="photoViewer" acceptType="image" @file-selected="handleFileUpload('photo')" />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="loading">
            <span v-if="loading">Téléchargement en cours...</span>
            <span v-else>Télécharger les fichiers</span>
          </button>
        </form>

        <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
      </div>
    </section>
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import PdfViewer from '/resources/js/Pages/PdfViewer.vue';
import axios from 'axios';

export default {
  name: "Formulaire",
  components: {
    NavBar,
    PdfViewer,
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
        cv: null,
        photo: null,
      },
      formateurId: null, // ID du formateur après l'enregistrement
      loading: false,
      errorMessage: '',
      successMessage: '',
    };
  },
  methods: {
    handleFileUpload(field) {
      return (file) => {
        console.log(`Fichier sélectionné pour ${field}:`, file);
        this.form[field] = file;
      };
    },
    async submitFormateur() {
      this.loading = true;
      this.errorMessage = '';
      this.successMessage = '';

      try {
        const response = await axios.post('/api/formateurs/register', this.form);
        this.formateurId = response.data.formateur_id;
        this.successMessage = response.data.message;
      } catch (error) {
        this.errorMessage = 'Une erreur est survenue lors de l’enregistrement.';
      } finally {
        this.loading = false;
      }
    },
    async uploadFiles() {
  this.loading = true;
  this.errorMessage = '';
  this.successMessage = '';

  const formData = new FormData();
  formData.append('cv', this.form.cv);
  formData.append('photo', this.form.photo);

  try {
    const response = await axios.post(`/api/formateurs/${this.formateurId}/upload-files`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    this.successMessage = response.data.message;

    // Redirection vers FormateurSuccess après succès
    setTimeout(() => {
      window.location.href = '/formateur-success';
    }, 1000);
  } catch (error) {
    this.errorMessage = 'Une erreur est survenue lors du téléchargement des fichiers.';
  } finally {
    this.loading = false;
  }
}
  },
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
</style>




  
  