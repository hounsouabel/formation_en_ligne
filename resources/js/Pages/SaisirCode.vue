<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>Validation du code</h2>
        <form @submit.prevent="submitCode">
          <div class="form-group">
            <label for="code">Code reçu par mail</label>
            <input type="text" id="code" v-model="code" required maxlength="10" />
          </div>
          <button type="submit" class="btn btn-primary" :disabled="loading">
            <span v-if="loading">Vérification...</span>
            <span v-else>Valider</span>
          </button>
          <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        </form>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import axios from 'axios';

export default {
  name: "SaisirCode",
  components: { NavBar, Footer },
  data() {
    return {
      code: '',
      loading: false,
      errorMessage: '',
      email: localStorage.getItem('pending_formateur_email') || '',
    };
  },
  methods: {
    async submitCode() {
      this.loading = true;
      this.errorMessage = '';
      try {
        const response = await axios.post('/verify-code', {
          email: this.email,
          code: this.code,
        });
        // Nettoie le localStorage
        localStorage.removeItem('pending_formateur_email');
        window.location.href = response.data.redirect_url;
      } catch (error) {
        if (error.response && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          this.errorMessage = "Erreur lors de la vérification du code.";
        }
        this.loading = false;
      }
    }
  }
};
</script>
<style scoped>
.error-message {
  color: red;
  margin-top: 10px;
}
</style>