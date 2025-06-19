<template>
    <div>
        <NavBar/>
        <header class="header">
        <div class="container">
            <h1>Contactez-nous</h1>
            <p>Nous sommes à votre écoute pour toute question, suggestion ou demande d'assistance</p>
        </div>
        </header>
        <div class="container">
        <div class="contact-grid">
            <div class="contact-card"> 
                <div class="contact-icon">
                    <font-awesome-icon :icon="faPhone" />
                </div>
                <div class="contact-method">
                    <h3>Support téléphonique</h3>
                    <p>Nos équipes sont disponibles pour vous aider aux horaires suivants :</p>
                    <p><strong>Lundi-Vendredi:</strong> 8h-18h30min</p>
                    <p><strong>Samedi:</strong> 9h-13h</p>
                    
                    <div class="contact-info">
                        <font-awesome-icon :icon="faWhatsapp" />
                        <br><br><br>
                        <div>
                            <strong>WhatsApp:</strong>
                            <p><a href="https://wa.me/+22951070320" style="color: blue; text-decoration: underline;">https://wa.me/+22951070320</a></p>
                        </div>
                    </div>
            
                    <div class="contact-info">
                        <font-awesome-icon :icon="faPhone" />
                        <div>
                            <strong>Urgences:</strong>
                            <p><a href="tel:+22951070320" style="color: blue;">Appeler maintenant</a></p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-method">
                    <h3>Adresse email</h3>
                    <div class="contact-info">
                        <font-awesome-icon :icon="faEnvelope" />
                        <div>
                            <strong>Contact général:</strong>
                            <p><a href="agrivisionholding@gmail.com" style="color: blue; text-decoration: underline;">agrivisionholding@gmail.com</a></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-card suggestion-form">
                <h2>Faites-nous une suggestion</h2>
                <p>Vos idées nous aident à améliorer nos services. Partagez vos suggestions avec nous !</p>
                
                <form id="suggestionForm">
                    <div class="form-group">
                        <label for="name">Votre nom *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Votre email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Sujet de votre suggestion *</label>
                        <select id="subject" name="subject" required>
                            <option value="">-- Sélectionnez un sujet --</option>
                            <option value="product">Produit/Service</option>
                            <option value="website">Site web</option>
                            <option value="customer-service">Service client</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Votre suggestion *</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                    <button type="submit">Envoyer la suggestion</button>
                </form>
                
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> Merci pour votre suggestion ! Nous l'avons bien reçue et l'étudierons avec attention.
                </div>
            </div>
        </div>
    </div>
    <Footer />
    </div>
</template>

<script>
    import NavBar from '/resources/js/Pages/NavBar.vue';
    import Footer from '/resources/js/Pages/Footer.vue';
    import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
    import { faPhone } from '@fortawesome/free-solid-svg-icons'
    import { faWhatsapp } from '@fortawesome/free-brands-svg-icons'
    import { faEnvelope } from '@fortawesome/free-solid-svg-icons';

   export default {
    name: "ContactUs",
    components:{
    NavBar,
    Footer,
    FontAwesomeIcon
    },  
    data() {
    return {
        faPhone,
        faWhatsapp,
        faEnvelope
    }
  }
} 
import '../Styles/ContactUs.css';
</script>

