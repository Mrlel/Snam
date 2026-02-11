<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNAM - Secrétariat National chargé à l'Animation et à la Mobilisation</title>
    <link rel="icon" href="/snam.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --vert-snam: #009639;
            --rouge-snam: #ad2800ff;
            --orange-snam: #FF8200;
            --ivoire: #bbbba4ff;
            --gris-fonce: #2C3E50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--gris-fonce);
            background: #f5ebdcff;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Flash Info Banner */
        .flash-info-banner {
            background: #000;
            overflow: hidden;
            border-bottom: 2px solid var(--orange-snam);
        }

        .flash-title {
            background: var(--rouge-snam);
            color: white;
            padding: 0.3rem 1rem;
            font-weight: 700;
            font-size: 0.9rem;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .flash-text-wrapper {
            overflow: hidden;
            flex: 1;
        }

        .flash-text {
            display: inline-block;
            color: #fff;
            font-size: 0.9rem;
            white-space: nowrap;
            animation: scrollText 45s linear infinite;
            padding-left: 100%;
        }

        @keyframes scrollText {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* Header */
        .navbar {
            border-bottom: 3px solid var(--vert-snam);
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            padding: 1rem 1.5rem !important;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }


       
        /* Footer */
        footer {
            background: #000000;
            color: white;
        }

        footer a {
            color: white;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: var(--orange-snam);
        }

        @media (max-width: 768px) {
            .header-title h1 {
                font-size: 1.3rem;
            }

            .flash-title {
                font-size: 0.8rem;
                padding: 0.2rem 0.8rem;
            }

            .flash-text {
                font-size: 0.8rem;
            }
            
            .snam-title {
                display: none;
            }
        }
   
.parent {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    grid-template-rows: repeat(5, 1fr);
    gap: 8px;
}
    
.div2 {
    grid-column: span 2 / span 2;
    grid-row: span 5 / span 5;
    grid-column-start: 4;
    grid-row-start: 1;
    background-color: #b66a6aff;
}

.div3 {
    grid-row: span 5 / span 5;
    grid-column-start: 3;
    grid-row-start: 1;
    background-color: #b66a6aff;
}

.div4 {
    grid-column: span 2 / span 2;
    grid-row: span 5 / span 5;
    grid-column-start: 1;
    grid-row-start: 1;
    background-color: #b66a6aff;
}
        /* FOOTER GLOBAL */
.footer-snam {
    background-color: #000000;
    color: #ffffff;
    font-size: 14px;
}

/* TITRES */
.footer-title {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #3a393796;
}

/* PROGRAMMES */
.programme-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    overflow: auto;
    max-height: 200px;
    padding-right: 10px;
    scrollbar-width: thin;
    scrollbar-color: #08e625ff #2b2f33;
    /* For WebKit browsers */
    -ms-overflow-style: -ms-autohiding-scrollbar;
}

.programme-card {
    background-color: #2b2f33;
    border-left: 4px solid #47ad54ff;
    padding: 10px 15px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.programme-card h6 {
    margin-bottom: 4px;
    font-weight: 600;
    font-size: 13px;
}

.programme-card p {
    margin: 0;
    font-size: 12px;
    color: #cfd4da;
}
.programme-card .date-event {
    font-size: 11px;
    color: #ffc107;
    margin-top: 6px;
    font-weight: 500;
    text-transform: uppercase;
}
.programme-card:hover {
    background-color: #343a40;
    transform: translateX(3px);
}

/* LOGO */
.footer-logo {
    height: auto;
    width: 100%;
    object-fit: contain;
}

/* FACEBOOK */
.facebook-card {
    display: block;
    text-decoration: none;
    color: inherit;
}

.facebook-card img {
    width: 100%;
    border-radius: 6px;
    border: 1px solid #dee2e6;
    transition: transform 0.3s ease;
}

.facebook-card img:hover {
    transform: scale(1.02);
}

.facebook-text {
    margin-top: 8px;
    text-align: center;
    font-size: 13px;
    color: #f5a700ff;
}

/* DIVIDER */
.footer-divider {
    border-color: #3a3f44;
    margin: 30px 0;
}

/* BAS FOOTER */
.footer-bottom p {
    margin-bottom: 5px;
}

.footer-socials {
    margin-top: 10px;
}

.footer-socials a {
    color: #ffffff;
    margin: 0 10px;
    font-size: 18px;
    transition: color 0.3s ease;
}

.footer-socials a:hover {
    color: #ffc107;
}
  
    </style>
</head>
<body class="py-4">
 <div class="container bg-white p-4 shadow-sm">
       <!-- Flash Info Banner -->
 @if(isset($flashInfos) && $flashInfos->count() > 0)
<div class="flash-info-banner">
    <div class="container-fluid px-0">
        <div class="d-flex align-items-center">
            <span class="flash-title">Flash Infos</span>
            <div class="flash-text-wrapper">
                <div class="flash-text">
                   @foreach ($flashInfos as $flashInfo)
                       <span class="me-4">• {{ $flashInfo->contenu }}</span>
                   @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
       <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top bg-white">
        <div class="container d-flex justify-content-between">
            <div class="d-flex align-items-center gap-3" style="max-width: 60%;">
                <img src="/snam.png" alt="Logo SNAM" width="50" class="flex-shrink-0">
                <div class="snam-title">
                    <h1 class="fs-6 fw-bold mb-0 text-uppercase">Secrétariat National chargé à l'Animation et à la Mobilisation</h1>
                    <p class="small text-muted mb-0">RHDP - Ensemble, pour une Côte d’Ivoire solidaire</p>
                </div>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="/">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('presentation') }}">Présentation</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('media') }}">Médiathèque</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    @include('layouts.message')
     @yield('content')


    <!-- Footer -->
    <footer class="footer-snam mt-5">
    <div class="container pb-5">

        <div class="row align-items-stretch" style="background-color: #1f2327">

            <!-- PROGRAMME DU SNAM -->
            <div class="col-md-4 mb-4">
                <h5 class="footer-title text-white py-3">Agenda du SNAM </h5>

                <div class="programme-list">
                    @if(isset($agendas) && $agendas->isNotEmpty())
                    @foreach($agendas as $agenda)
                    <div class="programme-card">
                        <h6>{{ $agenda->title }} - <span class="date-event"><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($agenda->event_date)->format('d M Y') }}</span></h6>
                        <p>{{ Str::limit($agenda->description, 100) }}</p>
                    </div>
                    @endforeach
                    @else
                        <p class="text-muted small">Aucun agenda disponible pour le moment.</p>
                    @endif
                </div>
            </div>
            <!-- LOGO CENTRAL -->
           <div class="col-lg-4 col-md-6 text-center" style="margin: auto">
                    <img src="/logo.jpg" alt="Logo SNAM" class="img-fluid rounded shadow-sm mb-3" style="max-height: 120px;">
                    <p class="small text-secondary">
                        Engagé pour l'animation et la mobilisation citoyenne. 
                        Ensemble, bâtissons une Côte d’Ivoire solidaire.
                    </p>
            </div>

            <!-- FACEBOOK -->
            <div class="col-md-4 mb-4">
                <h5 class="footer-title text-white py-3">Facebook</h5>

                <a href="https://web.facebook.com/share/g/17zUdkj7LE/"
                   target="_blank"
                   class="facebook-card">

                    <img src="/rs.jpg"
                         alt="Facebook SNAM">

                    <div class="facebook-text">
                        Suivre le SNAM sur Facebook
                    </div>
                </a>
            </div>

        </div>


        <!-- BAS DU FOOTER -->
        <div class="footer-bottom text-center mt-5">
            <p>
                © 2025 <strong>SNAM</strong> — Secrétariat National chargé de l’Animation et de la Mobilisation
            </p>
            <p class="small">
                Tous droits réservés | République de Côte d'Ivoire
            </p>

            <div class="footer-socials">
                <a href="https://web.facebook.com/share/g/17zUdkj7LE/"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

    </div>
</footer>
</div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hero Slider
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slider-dot');
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        }

        document.getElementById('nextSlide').addEventListener('click', nextSlide);
        document.getElementById('prevSlide').addEventListener('click', prevSlide);

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        // Auto-play slider
        setInterval(nextSlide, 5000);

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Active navigation highlighting on scroll
        window.addEventListener('scroll', () => {
            let current = '';
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (window.scrollY >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });

        // Card animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Apply observer to event cards
        document.querySelectorAll('.card-event').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });

        // Navbar hide on scroll down, show on scroll up
        let lastScrollTop = 0;
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            let scrollTop = window.scrollY || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scroll DOWN
                navbar.style.transition = 'top 0.3s ease';
                navbar.style.top = '-80px';
            } else {
                // Scroll UP
                navbar.style.transition = 'top 0.3s ease';
                navbar.style.top = '0';
            }
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        }, false);
    </script>