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
  </script>
  
  <style scoped>
  
  .auth-page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }
  
  .auth-section {
    flex-grow: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem 5%;
    background-color: #f5f7fa;
  }
  
  .auth-container {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
  }
  
  .auth-container h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
  }
  
  .form-group {
    margin-bottom: 1rem;
  }
  
  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--dark-color);
    font-weight: 500;
  }
  
  .form-group input[type="text"],
  .form-group input[type="email"],
  .form-group input[type="tel"],
  .form-group input[type="url"],
  .form-group select,
  .form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
  }
  
  .form-group textarea {
    resize: vertical; /* Permettre à l'utilisateur de redimensionner verticalement */
  }
  
  .form-text {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #6c757d;
  }
  
  .btn-primary {
    display: block;
    width: 100%;
    padding: 0.75rem;
    background-color: #103F69;
    color: white;
    border: none;
    border-radius: 5px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .btn-primary:hover {
    background-color: #103F69;
  }
  
  .btn-primary:disabled {
    background-color: #cccccc;
    color: #666666;
    cursor: not-allowed;
  }
  
  .error-message {
    color: red;
    margin-top: 1rem;
    text-align: center;
  }
  
  .success-message {
    color: green;
    margin-top: 1rem;
    text-align: center;
  }
  </style>