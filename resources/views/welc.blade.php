<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service National d'Assistance Médicale - SNAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --orange-ivory: #f68b1e;
            --white-ivory: #fefaf5;
            --green-ivory: #00853f;
            --dark-green: #006633;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f2f2f2;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }

        /* Navbar Optimisée */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0);
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98);
            padding: 0.5rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--orange-ivory) !important;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            color: var(--dark-green) !important;
        }

        .navbar-brand i {
            animation: heartbeat 1.5s ease-in-out infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.1); }
            50% { transform: scale(1); }
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            transition: all 0.3s ease;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(246, 139, 30, 0.25);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28246, 139, 30, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .nav-link {
            font-weight: 500;
            color: #333 !important;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
            position: relative;
            padding: 0.5rem 1rem !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--orange-ivory), var(--green-ivory));
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 80%;
        }

        .nav-link:hover {
            color: var(--orange-ivory) !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: var(--orange-ivory) !important;
            font-weight: 600;
        }

        /* Hero Carousel Optimisé */
        .hero-carousel .carousel-item {
            height: 85vh;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .hero-carousel .carousel-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 133, 63, 0.3), rgba(246, 139, 30, 0.3));
            z-index: 1;
        }

        .hero-overlay {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4));
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            animation: fadeInUp 1s ease-out;
            max-width: 900px;
            padding: 0 1rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
            line-height: 1.2;
            background: linear-gradient(45deg, #fff, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            margin-bottom: 2rem;
            opacity: 0.95;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        /* Carousel Controls */
        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
        }

        .carousel-indicators {
            margin-bottom: 2rem;
        }

        .carousel-indicators [data-bs-target] {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 5px;
            background-color: rgba(255, 255, 255, 0.5);
            border: 2px solid white;
            transition: all 0.3s ease;
        }

        .carousel-indicators .active {
            width: 40px;
            border-radius: 6px;
            background-color: var(--orange-ivory);
        }

        /* Parallax Effect */
        .carousel-item.active {
            animation: zoomIn 10s ease-out;
        }

        @keyframes zoomIn {
            from {
                transform: scale(1.1);
            }
            to {
                transform: scale(1);
            }
        }

        /* Marquee */
        .marquee {
            background: #000000;
            overflow: hidden;
            white-space: nowrap;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .marquee-text {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 20s linear infinite;
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* Cards Section */
        .section-title {
            color: var(--dark-green);
            font-size: 2rem;
            position: relative;
        }

        .service-card {
            background: white;
            border: none;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        }

        .service-card .card-icon {
            width: 80px;
            height: 80px;
            background: black;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -40px auto 25px;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(246,139,30,0.4);
        }

        .service-card .card-title {
            color: var(--dark-green);
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .service-card .btn-service {
            color: black;
            border: 1px solid green;
            padding: 0.75rem 2rem;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .service-card .btn-service:hover {
              color: var(--orange-ivory);
            border: 1px solid var(--orange-ivory);
        }

        /* Footer */
        .footer {
            background: #000000;
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer h5 {
            color: var(--orange-ivory);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .footer-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: var(--orange-ivory);
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            color: white;
            border-radius: 50%;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--orange-ivory);
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.2rem; }
            .hero-subtitle { font-size: 1rem; }
            .marquee-text { font-size: 0.75rem; }
            .navbar-brand { font-size: 1.5rem; }
            .btn-hero { padding: 0.8rem 1.5rem; font-size: 1rem; }
            .hero-carousel .carousel-item { height: 70vh; }
            .nav-link { margin: 0.25rem 0; }
        }

        /* Accessibility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<body>
    <!-- Navigation Optimisée -->
    <nav class="navbar navbar-expand-lg fixed-top" role="navigation" aria-label="Navigation principale">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <span>SNAM</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#home">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Présentation</a></li>
                    <li class="nav-item"><a class="nav-link" href="#actualites">Média</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul> 
            </div>
        </div>
    </nav>

    <!-- Hero Carousel Optimisé -->
    <section id="home" class="hero-carousel">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" style="background-image: url('https://finances.gouv.ci/images/1-Examen-de-la-loi-de-finances-151225-750.jpg');">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">Service National d'Assistance Médicale</h1>
                            <p class="hero-subtitle">Votre santé, notre priorité nationale</p>
                        
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('https://finances.gouv.ci/images/1-UECIv-le-nouvel-ambassadeur-300.jpg');">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">Assistance médicale accessible</h1>
                            <p class="hero-subtitle">Couverture complète pour tous les ivoiriens</p>
                        
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('https://wallpaperchain.com/download/jujutsu-kaisen/jujutsu-kaisen-wallpaper-69.jpg');">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">Innovation au service de la santé</h1>
                            <p class="hero-subtitle">Technologie moderne pour des soins optimaux</p>
                           
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </section>

    <!-- Marquee -->
    <div class="marquee" role="region" aria-label="Annonce importante">
        <div class="marquee-text">
            🚨 Inscriptions ouvertes pour l'assistance médicale universelle 2026 | Couverture étendue aux soins dentaires | Nouveaux centres médicaux à Abidjan, Bouaké et Yamoussoukro 🚨
        </div>
    </div>

    <!-- Services -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">Nos Evennements</h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card service-card h-100">
                        <div class="card-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title">Hospitalisation</h5>
                            <p class="card-text">Prise en charge complète des frais d'hospitalisation dans tous les établissements conventionnés à travers le pays.</p>
                            <a href="#" class="btn btn-service mt-3">
                                <i class="fas fa-arrow-right me-2"></i>En savoir plus
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card service-card h-100">
                        <div class="card-icon">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title">Médicaments</h5>
                            <p class="card-text">Remboursement jusqu'à 90% des médicaments essentiels prescrits par votre médecin traitant.</p>
                            <a href="#" class="btn btn-service mt-3">
                                <i class="fas fa-arrow-right me-2"></i>En savoir plus
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card service-card h-100">
                        <div class="card-icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title">Consultations</h5>
                            <p class="card-text">Consultations médicales gratuites ou à tarif préférentiel dans notre réseau de partenaires.</p>
                            <a href="#" class="btn btn-service mt-3">
                                <i class="fas fa-arrow-right me-2"></i>En savoir plus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5><i class="fas fa-heartbeat me-2"></i>SNAM</h5>
                    <p>Service National d'Assistance Médicale du Ministère de la Santé et de l'Hygiène Publique de Côte d'Ivoire.</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Liens utiles</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">Ministère de la Santé</a></li>
                        <li><a href="#" class="footer-link">Conditions générales</a></li>
                        <li><a href="#" class="footer-link">Nos garanties</a></li>
                        <li><a href="#" class="footer-link">Documents</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-phone me-2"></i>+225 27 22 44 55 66</li>
                        <li><i class="fas fa-envelope me-2"></i>contact@snam.ci</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i>Plateau, Immeuble SNAM, Abidjan</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Réseaux sociaux</h5>
                    <div class="social-icons">
                        <a href="#" aria-label="Facebook SNAM"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter SNAM"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn SNAM"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="WhatsApp SNAM"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 SNAM - Ministère de la Santé et de l'Hygiène Publique. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect amélioré
        let lastScrollTop = 0;
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            lastScrollTop = scrollTop;
        });

        // Smooth scrolling pour les liens de navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const navbarHeight = document.querySelector('.navbar').offsetHeight;
                    const targetPosition = target.offsetTop - navbarHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Fermer le menu mobile après le clic
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse.classList.contains('show')) {
                        navbarCollapse.classList.remove('show');
                    }
                }
            });
        });

        // Active navbar link au scroll
        window.addEventListener('scroll', () => {
            let current = '';
            const sections = document.querySelectorAll('section');
            const navbarHeight = document.querySelector('.navbar').offsetHeight;
            const scrollY = window.scrollY + navbarHeight + 100;

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });

            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });

        // Pause du marquee au survol
        const marquee = document.querySelector('.marquee');
        marquee.addEventListener('mouseenter', () => {
            document.querySelector('.marquee-text').style.animationPlayState = 'paused';
        });
        marquee.addEventListener('mouseleave', () => {
            document.querySelector('.marquee-text').style.animationPlayState = 'running';
        });

        // Animation des cards
        document.querySelectorAll('.service-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-15px) scale(1.02)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Support de la navigation au clavier
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-user');
            }
        });

        // Préchargement des images du carousel
        const carouselImages = [
            'https://finances.gouv.ci/images/1-Examen-de-la-loi-de-finances-151225-750.jpg',
            'https://finances.gouv.ci/images/1-UECIv-le-nouvel-ambassadeur-300.jpg',
            'https://wallpaperchain.com/download/jujutsu-kaisen/jujutsu-kaisen-wallpaper-69.jpg'
        ];

        carouselImages.forEach(src => {
            const img = new Image();
            img.src = src;
        });
    </script>
</body>
</html>