<template>
    <div>
        <header>
        <nav class="navbar">
            <div class="logo">
                <img :src="logo" alt="AgriLearn Logo">
                <h1>Agrivision</h1>
            </div>
            <ul class="nav-links">
                <li><a href="/">Accueil</a></li>
                <li><a href="formation">Formations</a></li>
                <li><a href="#">Formateurs</a></li>
                <li><a href="#">Entreprise</a></li>
                <li><a href="/contactus">Contact</a></li>
            </ul>
            <div class="auth-buttons">
                <button class="btn btn-login"><a href="/login">Connexion</a></button>
                <button class="btn btn-signup"><a href="/choixprofile">Inscription</a></button>
            </div>
        </nav>
      </header>
    </div>
</template>
<script>
import logo from '../../images/logo.jpg'; // Chemin relatif

export default {
  name: 'NavBar',
  data() {
    return {
      logo,
    };
  },
};
</script>

    <style scoped>
          
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color:  #103F69;
        }
        
        /* Header */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .logo h1 {
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            text-decoration: none;
            color: black;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color:  #103F69;
        }
        
        .auth-buttons .btn {
            margin-left: 1rem;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-login {
            
            background-color: transparent;
            border: 1px solid  #103F69;
            color:  #103F69;
        }
        .btn-login a{
            text-decoration: none;
            color :#103F69;
        }
        .btn-login:hover {
            background-color:  #103F69;
        }
        .btn-login a:hover {
            background-color:  #103F69;
            color: #FFFFFF;
        }
        
        .btn-signup {
           
            background-color:  #103F69;
            border: 1px solid  #103F69;
            color: #FFFFFF;
        }
        .btn-signup a{
            text-decoration: none;
            color :#FFFFFF;
        }
        .btn-signup:hover {
            background-color:  #103F69;
            border-color:  #103F69;
        }
    </style>
