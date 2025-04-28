<template>
    <div>
        <NavBar/>
        <div class="container">
        <header>
            
            <div class="container">
                <h1>Choisissez votre profil</h1>
                <p class="subtitle">Sélectionnez le type de compte que vous souhaitez créer</p>
            </div>
        </header>
        
        <div class="choice-cards">
            <div class="choice-card student" id="studentCard">
                <div class="choice-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h2 class="choice-title">Étudiant</h2>
                <p class="choice-description">
                    Accédez à tous nos cours, suivez votre progression et obtenez des certifications.
                </p>
                <ul style="text-align: left; margin-bottom: 20px; padding-left: 20px;">
                    <li>Accès à tous les cours</li>
                    <li>Suivi de progression</li>
                    <li>Certifications</li>
                    <li>Communauté d'apprentissage</li>
                </ul>
                <br>
                <button class="btn btn-secondary pulse" id="studentBtn"><a href="/signup">S'inscrire comme étudiant</a></button>
            </div>
            
            <div class="choice-card" id="teacherCard">
                <div class="choice-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h2 class="choice-title">Formateur</h2>
                <p class="choice-description">
                    Créez et partagez vos cours, génez vos élèves et monétisez votre expertise.
                </p>
                <ul style="text-align: left; margin-bottom: 20px; padding-left: 20px;">
                    <li>Création de cours</li>
                    <li>Gestion des étudiants</li>
                    <li>Monétisation</li>
                    <li>Outils pédagogiques</li>
                </ul>
                <br>
                <button class="btn btn-primary pulse" id="teacherBtn"><a href="/formulaire">S'inscrire comme formateur</a></button>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="/login" class="btn" style="background: #006633; color: #FFFFFF;">J'ai déjà un compte</a>
        </div>
    </div>
    
    <footer>
        <p>© 2025 Agrivision Holding. Tous droits réservés.</p>
    </footer>
    </div>
    
</template>

<script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  export default {
    name: "ChoixInscription",
    components:{
    NavBar
    },
}
</script>

<style scoped>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --danger-color: #e74c3c;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #FFFFFF;
            color: var(--dark-color);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        header {
            text-align: center;
            margin-bottom: 40px;
            background: linear-gradient(135deg, #103F69, #FFFFFF);
        }
        
        
        
        h1 {
            color: var(--dark-color);
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #FFFFFF;
            font-size: 1.1rem;
        }
        
        .choice-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .choice-card {
            background:  #E1E1D6;
            border-radius: 10px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 3px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .choice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .choice-card.active {
            border-color: #103F69;
            background-color: #f8fafb;
        }
        
        .choice-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .student .choice-icon {
            color: var(--secondary-color);
        }
        
        .choice-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .choice-description {
            color: #7f8c8d;
            margin-bottom: 25px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-primary {
            background-color: #103F69;
            
        }
        .btn-primary a{
            text-decoration: none;
            color: #FFFFFF;
        }
        
        .btn-primary:hover {
            background-color: #103F69;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #103F69;
            
        }
        .btn-secondary a{
            text-decoration: none;
            color: #FFFFFF;
        }
        
        .btn-secondary:hover {
            background-color: #103F69;
            transform: translateY(-2px);
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }
        
        .action-buttons .btn {
            margin: 0 10px;
        }
        
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* Animation */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .choice-cards {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .action-buttons .btn {
                margin: 10px 0;
                width: 100%;
                max-width: 300px;
            }
        }
    </style>