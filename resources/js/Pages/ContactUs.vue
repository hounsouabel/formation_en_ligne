<template>
    <div>
        <NavBar/>
        <header>
        <div class="container">
            <h1>Contactez-nous</h1>
            <p>Nous sommes à votre écoute pour toute question, suggestion ou demande d'assistance</p>
        </div>
        </header>
        <div class="container">
        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div class="contact-method">
                    <h3>Support téléphonique</h3>
                    <p>Nos équipes sont disponibles pour vous aider aux horaires suivants :</p>
                    <p><strong>Lundi-Vendredi:</strong> 8h-18h30min</p>
                    <p><strong>Samedi:</strong> 9h-13h</p>
                    
                    <div class="contact-info">
                        <i class="fas fa-phone"></i>
                        <br><br><br>
                        <div>
                            <strong>WhatsApp:</strong>
                            <p>+229 01 65 67 90 90</p>
                        </div>
                    </div>
            
                    <div class="contact-info">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Urgences:</strong>
                            <p>+229 01 65 67 90 90</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-method">
                    <h3>Adresse email</h3>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Contact général:</strong>
                            <p>agrivisionholding@gmail.com</p>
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
    <footer>
        <div class="container">
            <p>© 2025 Agrivision Holding. Tous droits réservés.</p>
        </div>
    </footer>
    </div>
</template>

<script>
    import NavBar from '/resources/js/Pages/NavBar.vue';
    export default {
    name: "ContactUs",
    components:{
    NavBar
    },
}
</script>

<style scoped>
       
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #FFFFFF;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #103F69, #FFFFFF);
            color: #FFFFFF;
            padding: 20px 0;
            text-align: center;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            margin-bottom: 10px;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .contact-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .contact-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .contact-method {
            margin-bottom: 30px;
        }
        
        .contact-method h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .contact-info i {
            margin-right: 10px;
            color: var(--secondary-color);
        }
        
        .suggestion-form {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s ease;
        }
        
        input:focus, textarea:focus, select:focus {
            border-color: var(--secondary-color);
            outline: none;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        button {
            background-color: #103F69;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease;
            width: 100%;
        }
        
        button:hover {
            background-color: #103F69;
        }
        
        .success-message {
            display: none;
            background-color: #006633;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
        }
        
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: #FFFFFF;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
