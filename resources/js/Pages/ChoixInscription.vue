<template>
    
    <div>
        <NavBar/>
        <div class="container">
        <header class="header"> 
            <div class="container">
                <h1>Choisissez votre profil</h1>
                <p class="subtitle">Sélectionnez le type de compte que vous souhaitez créer</p>
            </div>
        </header>
        
        <div class="choice-cards">
            <div class="choice-card student" id="studentCard">
                <div class="choice-icon">
                    <font-awesome-icon :icon="faUserGraduate" />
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
                <button class="btn btn-secondary2 pulse" id="studentBtn"><a href="/signup">S'inscrire comme étudiant</a></button>
            </div>
            
            <div class="choice-card" id="teacherCard">
                <div class="choice-icon">
                    <font-awesome-icon :icon="faChalkboardUser" />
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
                <button class="btn btn-primary1 pulse" id="teacherBtn"><a href="/formulaire">S'inscrire comme formateur</a></button>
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
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
  import { faUserGraduate } from '@fortawesome/free-solid-svg-icons'
  import { faChalkboardUser } from '@fortawesome/free-solid-svg-icons'

  
  export default {
    name: "ChoixInscription",
    components:{
    NavBar,
    FontAwesomeIcon
    },
    data() {
    return {
        faChalkboardUser,
        faUserGraduate,
    }
  }
}
import '../Styles/ChoixInscription.css';
</script>