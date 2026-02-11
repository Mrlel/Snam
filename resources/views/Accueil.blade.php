@extends('layouts.base')
@section('content')
    <style>
        /* Hero Carousel */
        .hero-carousel {
            height: 500px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .hero-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, transparent 100%);
            padding: 2rem;
        }

        .hero-badge {
            display: inline-block;
            background: var(--vert-snam);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
        }

        .hero-title {
            color: white;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .hero-date {
            color: #ddd;
            font-size: 0.85rem;
        }

        .slider-controls {
            position: absolute;
            top: 50%;
            width: 100%;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 1rem;
            z-index: 10;
        }

        .slider-btn {
            background: rgba(255,255,255,0.9);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gris-fonce);
        }

        .slider-btn:hover {
            background: white;
            transform: scale(1.1);
        }

        .slider-dots {
            position: absolute;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.5rem;
            z-index: 10;
        }

        .slider-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background: white;
            width: 25px;
            border-radius: 5px;
        }

        /* Activities Section */
        .activities-section {
            height: 500px;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .activities-section::-webkit-scrollbar {
            display: none;
        }

        .activities-title {
            background-color: var(--orange-snam);
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding: 0.5rem 1rem;
            border-bottom: 1px dashed #ccc;

        }

        .activity-item {
            display: flex;
            gap: 15px;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed #eee;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            transform: translateX(5px);
            text-decoration: none;
            color: inherit;
        }

        .activity-image {
            flex-shrink: 0;
            width: 110px;
            height: 110px;
        }

        .activity-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .activity-badge {
            display: inline-block;
            background: var(--vert-snam);
            color: white;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 0.7rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .activity-item h5 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #333;
            line-height: 1.3;
            margin-bottom: 5px;
        }

        .activity-date {
            font-size: 0.75rem;
            color: #666;
            margin-top: 2px;
        }

        /* CTA Section */
        .icon-circle {
            width: 70px;
            height: 70px;
            background: var(--vert-snam);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .cta-box {
            background: white;
            padding: 2.5rem;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .cta-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .btn-snam {
            background-color: var(--vert-snam);
            color: white;
            border-radius: 6px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }

        .btn-snam:hover {
            background-color: var(--rouge-snam);
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Event Cards */
        .card-event {
            border: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .card-event:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .event-img-container {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .event-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .date-overlay {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--vert-snam);
            color: white;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            text-align: center;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .date-day {
            display: block;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .date-month {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        /* Responsive */
        @media (max-width: 992px) {
            .hero-container {
                grid-template-columns: 1fr !important;
            }

            .hero-carousel {
                height: 400px;
            }

            .activities-section {
                height: auto;
                max-height: none;
            }
        }

        @media (max-width: 768px) {
            .hero-carousel {
                height: 350px;
            }

            .hero-title {
                font-size: 1.1rem;
            }

            .header-title h1 {
                font-size: 1.3rem;
            }

        }



</style>
    <!-- Hero Section -->
    <section id="accueil" class="py-4">
        <div class="container px-3">
            <div class="row g-4">
                <!-- Carousel -->
                <div class="col-lg-8">
                    <div class="hero-carousel">
                        <div style="position: relative; width: 100%; height: 100%;">
                            @forelse($slides as $index => $slide)
                                <a href="{{ route('actualite.detail', $slide) }}" class="hero-slide {{ $index === 0 ? 'active' : '' }}" style="text-decoration: none; display: block;">
                                    <img src="{{ $slide->image ? asset('storage/' . $slide->image) : 'https://via.placeholder.com/1200x500' }}" alt="{{ $slide->titre }}">
                                    <div class="hero-overlay">
                                        <span class="hero-badge">{{ strtoupper($slide->categorie) }}</span>
                                        <h2 class="hero-title">{{ $slide->titre }}</h2>
                                        <p class="hero-date"><i class="far fa-calendar-alt me-2"></i>{{ \Carbon\Carbon::parse($slide->date_actualite)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
                                    </div>
                                </a>
                            @empty
                                <div class="hero-slide active">
                                    <img src="https://via.placeholder.com/1200x500" alt="Aucune actualité">
                                    <div class="hero-overlay">
                                        <span class="hero-badge">ACTUALITÉS</span>
                                        <h2 class="hero-title">Aucune actualité disponible</h2>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        
                        <div class="slider-controls">
                            <button class="slider-btn" id="prevSlide" aria-label="Précédent">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="slider-btn" id="nextSlide" aria-label="Suivant">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        
                        <div class="slider-dots">
                            @forelse($slides as $index => $slide)
                                <div class="slider-dot {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></div>
                            @empty
                                <div class="slider-dot active" data-slide="0"></div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Actualités -->
                <div class="col-lg-4">
                    <div class="activities-section">
                        <h3 class="activities-title">Actualités</h3>
                        
                        @forelse($actualites as $actualite)
                            <a href="{{ route('actualite.detail', $actualite) }}" class="activity-item">
                                <div class="activity-image">
                                    <img src="{{ $actualite->image ? asset('storage/' . $actualite->image) : 'https://via.placeholder.com/110x110' }}" alt="{{ $actualite->titre }}">
                                </div>
                                <div>
                                    <span class="activity-badge">{{ strtoupper($actualite->categorie) }}</span>
                                    <h5>{{ $actualite->titre }}</h5>
                                    <div class="activity-date">
                                        <i class="far fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($actualite->date_actualite)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="activity-item">
                                <div>
                                    <p class="text-muted">Aucune actualité disponible</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="evenements" class="py-3">
        <div class="container p-4 rounded bg-light">
            <div class="d-flex justify-content-between align-items-end mb-2 flex-wrap gap-3">
                <div>
                    <h6 class="text-success text-uppercase fw-bold mb-2">Agenda</h6>
                    <h2 class="display-7 fw-bold">Nos Événements</h2>
                </div>
                <a href="/media/#actualites" class="btn btn-outline-success rounded-pill px-4">Voir tout</a>
            </div>

            <div class="row g-3">
                 @forelse($evenements as $evenement)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3"> 
            <div class="card card-event h-100 shadow-sm">
                <div class="event-img-container" style="height: 160px; overflow: hidden;"> <img src="{{ $evenement->image ? asset('storage/' . $evenement->image) : 'https://via.placeholder.com/400x250' }}" class="w-100 h-100" alt="{{ $evenement->titre }}" style="object-fit: cover;">
                    <div class="date-overlay">
                        <span class="date-day small">{{ \Carbon\Carbon::parse($evenement->date_evenement)->format('d') }}</span>
                        <span class="date-month" style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($evenement->date_evenement)->locale('fr')->isoFormat('MMM') }}</span>
                    </div>
                </div>
                
                <div class="card-body p-3"> <div class="mb-1">
                        <span class="badge bg-success bg-opacity-10 text-success" style="font-size: 0.7rem;">{{ $evenement->type }}</span>
                    </div>
                    <h6 class="card-title fw-bold mb-2 text-truncate">{{ $evenement->titre }}</h6>
                    <p class="card-text text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $evenement->libelle }}
                    </p>
                    
                    <hr class="my-2 text-muted opacity-25">
                    
                    <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-1">
                        <small class="text-muted" style="font-size: 0.75rem;">
                            <i class="fas fa-clock me-1"></i>
                            @if($evenement->heure_debut && $evenement->heure_fin)
                                {{ \Carbon\Carbon::parse($evenement->heure_debut)->format('H:i') }}
                            @else
                                {{ \Carbon\Carbon::parse($evenement->date_evenement)->format('d/m/y') }}
                            @endif
                        </small>
                        <a href="{{ route('evenement.detail', $evenement) }}" class="text-success text-decoration-none fw-bold small" style="font-size: 0.8rem;">Détails</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-muted text-center">Aucun événement à venir</p>
        </div>
    @endforelse
</div>
        </div>
    </section><style>
    /* Ajustement de la grille pour 4 éléments */
    .cta-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* 2 colonnes égales */
        gap: 1.25rem;
    }

    .cta-box-small {
        display: block;
        padding: 1.25rem;
        background: #fff;
        border-radius: 12px;
        text-decoration: none !important;
        color: inherit;
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .cta-box-small:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: var(--snam-vert);
    }

    .img-profile-cta {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid;
        margin-bottom: 1rem;
    }

    .img-profile-cta img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Responsive : 1 seule colonne sur mobile */
    @media (max-width: 576px) {
        .cta-grid { grid-template-columns: 1fr; }
    }
</style>

<section class="container p-3 rounded my-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-5">
            <h6 class="text-success text-uppercase fw-bold mb-2">Engagement Citoyen</h6>
            <h2 class="display-6 fw-bold mb-4">Participez au développement de notre nation</h2>
            <p class="lead text-muted mb-4" style="font-size: 1rem;">
                Le SNAM est à votre écoute. Ensemble, mobilisons nos énergies pour une Côte d'Ivoire plus solidaire et dynamique.
            </p>
            <a href="#contact" class="btn btn-success px-4 py-2 rounded-pill fw-bold">Nous rejoindre</a>
        </div>

        <div class="col-lg-7">
            <div class="cta-grid">
                <a href="{{ route('president') }}" class="cta-box-small">
                    <div class="img-profile-cta" style="border-color: var(--snam-orange);">
                        <img src="o.jpg" alt="Président">
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Mot du Président de la République</h6>
                    <p class="small text-muted mb-0" style="font-size: 0.75rem;">Vision pour l'émergence nationale.</p>
                </a>

                <a href="{{ route('directoire') }}" class="cta-box-small">
                    <div class="img-profile-cta" style="border-color: #2c3e50;"> <img src="dir.jpeg" alt="Président du Directoire">
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Mot du Président du Directoire</h6>
                    <p class="small text-muted mb-0" style="font-size: 0.75rem;">Orientations stratégiques et gouvernance.</p>
                </a>

                <a href="{{ route('secretariat') }}" class="cta-box-small">
                    <div class="img-profile-cta" style="border-color: #95a5a6;">
                        <img src="se.png" alt="Secrétaire Exécutif">
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Mot du Secrétaire Exécutif</h6>
                    <p class="small text-muted mb-0" style="font-size: 0.75rem;">Mise en œuvre des projets citoyens.</p>
                </a>

                <a href="{{ route('snam') }}" class="cta-box-small">
                    <div class="img-profile-cta" style="border-color: var(--snam-vert);">
                        <img src="/sn.jpg" alt="SNAM">
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Mot du SNAM</h6>
                    <p class="small text-muted mb-0" style="font-size: 0.75rem;">Échanges et proximité avec les citoyens.</p>
                </a>
            </div>
        </div>
    </div>
</section>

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
@endsection
