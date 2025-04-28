<template>
    <div>
        <NavBar /> 
     <!-- Hero Section -->
     <section class="hero">
        <div class="hero-content">
            <h2>Développez vos compétences avec Agrivision Holding Executive Adacemy</h2>
            <p>Accédez à des centaines de formations en ligne dans divers domaines agricoles et bien plus encore. Apprenez à votre rythme avec des experts du secteur.</p>
            <div class="search-bar">
                <input type="text" placeholder="Rechercher une formation...">
                <button><i class="fas fa-search">Rechercher</i></button>
            </div>
        </div>
    </section>
    <!-- Categories Section -->
    <section class="categories">
        <div class="section-title">
            <h3>Catégories populaires</h3>
            <p>Découvrez nos formations dans les domaines les plus demandés</p>
        </div>
        <div class="category-grid">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="category-info">
                    <h4>Agriculture durable</h4>
                    <p>24 formations</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-tractor"></i>
                </div>
                <div class="category-info">
                    <h4>Machinisme agricole</h4>
                    <p>18 formations</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="category-info">
                    <h4>Agroécologie</h4>
                    <p>15 formations</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="category-info">
                    <h4>Gestion d'exploitation</h4>
                    <p>22 formations</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Courses -->
    <section class="featured-courses">
        <div class="courses-container">
            <div class="section-title">
                <h3>Formations à la une</h3>
                <p>Découvrez nos formations les plus populaires</p>
            </div>
            <div class="course-tabs">
                <button class="tab-btn active">Toutes</button>
                <button class="tab-btn">Nouveautés</button>
                <button class="tab-btn">Populaires</button>
                <button class="tab-btn">Gratuites</button>
            </div>
            <div class="course-grid">
                <div class="course-card">
                    <div class="course-image">
                        <img src="https://via.placeholder.com/400x225" alt="Formation">
                        <div class="course-price">49€</div>
                    </div>
                    <div class="course-info">
                        <h4>Introduction à l'agriculture biologique</h4>
                        <div class="course-instructor">
                            <img src="https://via.placeholder.com/30" alt="Formateur">
                            <p>Dr. Jean Dupont</p>
                        </div>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> 8h</span>
                            <span><i class="far fa-user"></i> 125 étudiants</span>
                        </div>
                        <div class="course-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>(24)</span>
                        </div>
                        <button class="course-btn">Voir la formation</button>
                    </div>
                </div>
                <div class="course-card">
                    <div class="course-image">
                        <img src="https://via.placeholder.com/400x225" alt="Formation">
                        <div class="course-price free">Gratuit</div>
                    </div>
                    <div class="course-info">
                        <h4>Les bases de la permaculture</h4>
                        <div class="course-instructor">
                            <img src="https://via.placeholder.com/30" alt="Formateur">
                            <p>Marie Lambert</p>
                        </div>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> 5h</span>
                            <span><i class="far fa-user"></i> 342 étudiants</span>
                        </div>
                        <div class="course-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span>(42)</span>
                        </div>
                        <button class="course-btn">Voir la formation</button>
                    </div>
                </div>
                <div class="course-card">
                    <div class="course-image">
                        <img src="https://via.placeholder.com/400x225" alt="Formation">
                        <div class="course-price">79€</div>
                    </div>
                    <div class="course-info">
                        <h4>Gestion financière d'une exploitation</h4>
                        <div class="course-instructor">
                            <img src="https://via.placeholder.com/30" alt="Formateur">
                            <p>Pierre Martin</p>
                        </div>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> 12h</span>
                            <span><i class="far fa-user"></i> 87 étudiants</span>
                        </div>
                        <div class="course-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>(15)</span>
                        </div>
                        <button class="course-btn">Voir la formation</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h3>250+</h3>
                <p>Formations disponibles</p>
            </div>
            <div class="stat-item">
                <h3>15K+</h3>
                <p>Étudiants inscrits</p>
            </div>
            <div class="stat-item">
                <h3>50+</h3>
                <p>Experts formateurs</p>
            </div>
            <div class="stat-item">
                <h3>98%</h3>
                <p>Satisfaction</p>
            </div>
        </div>
    </section>
     <!-- Testimonials -->
     <section class="testimonials">
        <div class="testimonials-container">
            <div class="section-title">
                <h3>Témoignages</h3>
                <p>Ce que disent nos étudiants</p>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>Les formations sur AgriLearn m'ont permis d'acquérir des compétences pratiques que j'ai pu immédiatement appliquer dans mon exploitation. La qualité du contenu est exceptionnelle.</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://via.placeholder.com/50" alt="Étudiant">
                        <div class="author-info">
                            <h5>Thomas Leroy</h5>
                            <p>Agriculteur</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>En tant que débutant dans le domaine agricole, j'ai trouvé les cours très accessibles et bien structurés. Les formateurs sont disponibles et répondent rapidement aux questions.</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://via.placeholder.com/50" alt="Étudiant">
                        <div class="author-info">
                            <h5>Sophie Dubois</h5>
                            <p>Nouvelle agricultrice</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>La plateforme est intuitive et les formations sont de haute qualité. J'ai particulièrement apprécié les études de cas concrets qui illustrent parfaitement les concepts théoriques.</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://via.placeholder.com/50" alt="Étudiant">
                        <div class="author-info">
                            <h5>Marc Bertrand</h5>
                            <p>Ingénieur agronome</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h3>Prêt à développer vos compétences ?</h3>
            <p>Rejoignez notre communauté d'apprenants et accédez à des centaines de formations de qualité dans le domaine agricole.</p>
            <div class="cta-buttons">
                <button class="cta-btn btn-primary">Parcourir les formations</button>
                <button class="cta-btn btn-secondary"><a href="/formulaire">Devenir formateur</a></button>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h4>À propos d'AgriLearn</h4>
                <p>AgriLearn est la plateforme de référence pour les formations en ligne dans le domaine agricole. Nous connectons les apprenants avec les meilleurs experts du secteur.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Liens rapides</h4>
                <ul class="footer-links">
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#">Formations</a></li>
                    <li><a href="#">Formateurs</a></li>
                    <li><a href="#">Prix</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul class="footer-links">
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Centre d'aide</a></li>
                    <li><a href="#">Conditions d'utilisation</a></li>
                    <li><a href="#">Politique de confidentialité</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Abonnez-vous à notre newsletter pour recevoir les dernières actualités et offres spéciales.</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Votre email" style="width: 100%; padding: 0.75rem; margin-bottom: 0.5rem; border-radius: 5px; border: none;">
                    <button style="width: 100%; padding: 0.75rem; background-color: #125a28; color: white; border: none; border-radius: 5px; cursor: pointer;">S'abonner</button>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="copyright">
                &copy; 2025 AgriLearn. Tous droits réservés.
            </div>
            <ul class="footer-nav">
                <li><a href="#">Mentions légales</a></li>
                <li><a href="#">CGU</a></li>
                <li><a href="#">Cookies</a></li>
            </ul>
        </div>
    </footer>
    </div>
  </template>
  
  <script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  export default {
    name: "HomePage",
    components: {
    NavBar
  },
  };
  </script>
  
  <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Metropolis', sans-serif;
        }
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #FFFFFF 0%, #103F69 50%, #103F69 100%);
            color: white;
            padding: 5rem 5%;
            text-align: center;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .search-bar {
            display: flex;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-bar input {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 5px 0 0 5px;
            font-size: 1rem;
        }
        
        .search-bar button {
            padding: 0 1.5rem;
            background-color:  #006633;
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .search-bar button:hover {
            background-color:  #006633;
        }
        
        /* Categories Section */
        .categories {
            padding: 4rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h3 {
            font-size: 2rem;
            color:  #103F69;
            margin-bottom: 1rem;
        }
        
        .section-title p {
            color: #7f8c8d;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .category-card {
            background-color:  #E1E1D6;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .category-icon {
            background-color: #FFFFFF;
            padding: 2rem;
            text-align: center;
            font-size: 2.5rem;
            color:  #006633;
        }
        
        .category-info {
            padding: 1.5rem;
            text-align: center;
        }
        
        .category-info h4 {
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
        
        .category-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* Featured Courses */
        .featured-courses {
            padding: 4rem 5%;
            background-color: white;
        }
        
        .courses-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .course-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #ddd;
        }
        
        .tab-btn {
            padding: 0.75rem 1.5rem;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            color: #7f8c8d;
            position: relative;
        }
        
        .tab-btn.active {
            color: black;
        }
        
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color:  #006633;
        }
        
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .course-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .course-image {
            height: 180px;
            overflow: hidden;
            position: relative;
        }
        
        .course-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .course-card:hover .course-image img {
            transform: scale(1.1);
        }
        
        .course-price {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background-color:  #103F69;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .free {
            background-color:  #006633;
        }
        
        .course-info {
            padding: 1.5rem;
        }
        
        .course-info h4 {
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
        
        .course-instructor {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .course-instructor img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }
        
        .course-instructor p {
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .course-rating {
            display: flex;
            align-items: center;
            color: #f39c12;
        }
        
        .course-rating span {
            color: #7f8c8d;
            margin-left: 0.25rem;
        }
        
        .course-btn {
            display: block;
            width: 100%;
            padding: 0.75rem;
            background-color:  #006633;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .course-btn:hover {
            background-color:  #006633;
        }
        
        /* Stats Section */
        .stats {
            padding: 4rem 5%;
            background-color:  #103F69;
            color: white;
        }
        
        .stats-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            text-align: center;
        }
        
        .stat-item h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-item p {
            font-size: 1rem;
            opacity: 0.8;
        }
        
        /* Testimonials */
        .testimonials {
            padding: 4rem 5%;
            background-color: white;
        }
        
        .testimonials-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .testimonial-card {
            background-color: #E1E1D6;
            padding: 2rem;
            border-radius: 10px;
            position: relative;
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 1rem;
            left: 1rem;
            font-size: 4rem;
            color: rgba(0, 0, 0, 0.1);
            font-family: serif;
            line-height: 1;
        }
        
        .testimonial-content {
            margin-bottom: 1.5rem;
            font-style: italic;
            color: black;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .testimonial-author img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }
        
        .author-info h5 {
            margin-bottom: 0.25rem;
            color: var(--primary-color);
        }
        
        .author-info p {
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        /* CTA Section */
        .cta {
            padding: 5rem 5%;
            background: linear-gradient(135deg, #FFFFFF 0%, #103F69 50%, #103F69 100%);
            color: white;
            text-align: center;
        }
        
        .cta-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta h3 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
        
        .cta-btn {
            padding: 0.75rem 2rem;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
        }
        
        .btn-primary {
            background-color:  #006633;
            color: white;
            border: 2px solid  #006633;
        }
        
        .btn-primary:hover {
            background-color:  #006633;
            color: white;
        }
        
        .btn-secondary {
            background-color: white;
            border: 2px solid white;
        }
        .btn-secondary a {
            text-decoration: none;
            color: #006633;
        }
        
        .btn-secondary:hover {
            background-color: white;
            color:  #006633;
        }
        
        /* Footer */
        footer {
            background-color:  #1D1D1B;
            color: white;
            padding: 4rem 5% 2rem;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 3rem;
        }
        
        .footer-col h4 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            position: relative;
            padding-bottom: 0.75rem;
        }
        
        .footer-col h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: var(--secondary-color);
        }
        
        .footer-col p {
            margin-bottom: 1rem;
            opacity: 0.8;
            line-height: 1.6;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: white;
            opacity: 0.8;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        
        .footer-links a:hover {
            opacity: 1;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--secondary-color);
        }
        
        .footer-bottom {
            max-width: 1400px;
            margin: 3rem auto 0;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .copyright {
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .footer-nav {
            display: flex;
            list-style: none;
        }
        
        .footer-nav li {
            margin-left: 1.5rem;
        }
        
        .footer-nav a {
            color: white;
            opacity: 0.8;
            text-decoration: none;
            font-size: 0.9rem;
            transition: opacity 0.3s;
        }
        
        .footer-nav a:hover {
            opacity: 1;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 3rem;
            }
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
            }
            
            .nav-links {
                margin: 1.5rem 0;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .course-tabs {
                flex-wrap: wrap;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-btn {
                width: 100%;
                max-width: 300px;
            }
        }
        
        @media (max-width: 576px) {
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 0.5rem;
            }
            
            .auth-buttons {
                margin-top: 1rem;
            }
            
            .search-bar {
                flex-direction: column;
            }
            
            .search-bar input {
                border-radius: 5px;
                margin-bottom: 0.5rem;
            }
            
            .search-bar button {
                border-radius: 5px;
                padding: 1rem;
            }
        }
  </style>