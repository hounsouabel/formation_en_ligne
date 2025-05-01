<template>
    <div class="auth-page">
      <NavBar />
      <section class="auth-section">
        <div class="auth-container">
          <h2>Devenir Formateur</h2>
          <form @submit.prevent="submitFormateur">
            <div class="form-group">
              <label for="nom">Nom</label>
              <input type="text" id="nom" v-model="form.nom" required>
            </div>
            <div class="form-group">
              <label for="prenom">Prénom</label>
              <input type="text" id="prenom" v-model="form.prenom" required>
            </div>
            <div class="form-group">
              <label for="email">Adresse e-mail</label>
              <input type="email" id="email" v-model="form.email" required>
            </div>
            <div class="form-group">
              <label for="telephone">Numéro de téléphone (optionnel)</label>
              <input type="tel" id="telephone" v-model="form.telephone">
            </div>
            <div class="form-group">
              <label for="pays">Pays de résidence</label>
              <input type="text" id="pays" v-model="form.pays" required>
            </div>
            <div class="form-group">
              <label for="domaines">Domaine(s) d'expertise</label>
              <input type="text" id="domaines" v-model="form.domaines" placeholder="Séparer par des virgules" required>
              <small class="form-text text-muted">Indiquez les domaines dans lesquels vous souhaitez former.</small>
            </div>
            <div class="form-group">
              <label for="format_formations">Curriculum Vitae</label>
              <PdfViewer/>
            </div>
           
            <button type="submit" class="btn btn-primary" :disabled="loading">
              <span v-if="loading">Envoi en cours...</span>
              <span v-else>Envoyer la candidature</span>
            </button>
            <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
          </form>
        </div>
      </section>
    </div>
  </template>
  
  <script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  import PdfViewer from '/resources/js/Pages/PdfViewer.vue';
  
  export default {
    name: "Formulaire",
    components: {
      NavBar,
      PdfViewer
    },
    data() {
      return {
        form: {
          nom: '',
          prenom: '',
          email: '',
          telephone: '',
          pays: '',
          domaines: '',
          experience: '',
          motivation: '',
          idees_formations: '',
          niveau_formations: '',
          format_formations: '',
          linkedin: '',
        },
        loading: false,
        errorMessage: '',
        successMessage: '',
      };
    },
    methods: {
      submitFormateur() {
        this.errorMessage = '';
        this.successMessage = '';
        this.loading = true;
      },
    },
  };
  import '../Styles/Formulaire.css';
  </script>
  
  