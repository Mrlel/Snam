@extends('layouts.base')
@section('content')
    <style>
        /* Hero Banner */
        .event-hero {
            position: relative;
            height: 500px;
            overflow: hidden;
            border-radius: 0;
            background: linear-gradient(135deg, var(--vert-snam), var(--gris-fonce));
            display: flex;
            align-items: center;
            color: white;
            margin-bottom: 3rem;
        }

        .event-hero img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
        }

        .event-hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
        }

        .event-hero-content {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            padding: 3rem;
            max-width: 70%;
        }

        .event-badge {
            display: inline-block;
            background: var(--orange-snam);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .event-hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .event-hero-meta {
            display: flex;
            gap: 2rem;
            font-size: 1rem;
            flex-wrap: wrap;
        }

        .event-hero-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Content Section */
        .event-content {
            line-height: 1.8;
            font-size: 1.05rem;
            color: #444;
        }

        .event-content h2 {
            color: var(--vert-snam);
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-size: 1.8rem;
            border-bottom: 3px solid var(--orange-snam);
            padding-bottom: 0.5rem;
            display: inline-block;
        }

        .event-content h3 {
            color: var(--gris-fonce);
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .event-content p {
            margin-bottom: 1rem;
            text-align: justify;
        }

        .event-content img {
            max-width: 100%;
            height: auto;
            margin: 2rem 0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Event Info Box */
        .event-info-box {
            background: linear-gradient(135deg, var(--vert-snam), #006b2e);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            margin: 2rem 0;
        }

        .event-info-box h4 {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .info-row i {
            font-size: 1.3rem;
            flex-shrink: 0;
            margin-top: 0.25rem;
        }

        .info-row strong {
            display: block;
            margin-bottom: 0.25rem;
        }

        /* Sidebar Articles */
        .sidebar-articles {
            position: sticky;
            top: 120px;
        }

        .articles-title {
            color: var(--orange-snam);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px dashed #ccc;
        }

        .article-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px dashed #eee;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .article-item:hover {
            transform: translateX(5px);
        }

        .article-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .article-image {
            flex-shrink: 0;
            width: 90px;
            height: 90px;
            overflow: hidden;
            border-radius: 4px;
        }

        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-content h5 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gris-fonce);
            line-height: 1.3;
            margin-bottom: 0.5rem;
        }

        .article-badge {
            display: inline-block;
            background: var(--vert-snam);
            color: white;
            padding: 2px 6px;
            border-radius: 2px;
            font-size: 0.65rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .article-date {
            font-size: 0.75rem;
            color: #888;
            margin-top: 0.5rem;
        }

        .article-item:hover .article-content h5 {
            color: var(--vert-snam);
        }

        /* Share Buttons */
        .share-section {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 8px;
            margin: 3rem 0;
        }

        .share-section h4 {
            color: var(--gris-fonce);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .share-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }

        .share-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .share-btn-facebook {
            background: #1877F2;
        }

        .share-btn-facebook:hover {
            background: #165CD5;
        }

        .share-btn-twitter {
            background: #000;
        }

        .share-btn-twitter:hover {
            background: #333;
        }

        .share-btn-linkedin {
            background: #0A66C2;
        }

        .share-btn-linkedin:hover {
            background: #084399;
        }

        .share-btn-whatsapp {
            background: #25D366;
        }

        .share-btn-whatsapp:hover {
            background: #1ea853;
        }

        /* Footer */
        footer {
            background: var(--gris-fonce);
            color: white;
            margin-top: 5rem;
        }

        footer a {
            color: white;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: var(--orange-snam);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .event-hero-content {
                max-width: 100%;
                padding: 2rem;
            }

            .event-hero-title {
                font-size: 2rem;
            }

            .event-hero {
                height: 400px;
            }

            .sidebar-articles {
                position: static;
                margin-top: 3rem;
            }
        }

        @media (max-width: 768px) {
            .event-hero {
                height: 300px;
                margin-bottom: 2rem;
            }

            .event-hero-content {
                padding: 1.5rem;
            }

            .event-hero-title {
                font-size: 1.5rem;
            }

            .event-hero-meta {
                gap: 1rem;
                font-size: 0.9rem;
            }

            .event-content h2 {
                font-size: 1.5rem;
            }

            .event-content h3 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Hero Banner -->
    <div class="container">
        <div class="event-hero">
        <img src="{{ $evenement->image ? asset('storage/' . $evenement->image) : 'https://via.placeholder.com/1200x500' }}" alt="{{ $evenement->titre }}">
        <div class="event-hero-overlay"></div>
        <div class="event-hero-content">
            <span class="event-badge">{{ $evenement->type }}</span>
            <h1 class="event-hero-title">{{ $evenement->titre }}</h1>
            <div class="event-hero-meta">
                <div class="event-hero-meta-item">
                    <i class="far fa-calendar-alt"></i>
                    <span>{{ \Carbon\Carbon::parse($evenement->date_evenement)->locale('fr')->isoFormat('D MMMM YYYY') }}</span>
                </div>
                @if($evenement->heure_debut && $evenement->heure_fin)
                <div class="event-hero-meta-item">
                    <i class="far fa-clock"></i>
                    <span>{{ \Carbon\Carbon::parse($evenement->heure_debut)->format('H:i') }} - {{ \Carbon\Carbon::parse($evenement->heure_fin)->format('H:i') }}</span>
                </div>
                @endif
                @if($evenement->lieu)
                <div class="event-hero-meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $evenement->lieu }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    </div>

    <!-- Main Content -->
    <div class="container px-4 pb-5">
        <div class="row g-4">
            <!-- Article Content -->
            <div class="col-lg-8">
                <article class="event-content">
                    <h2>À propos de cet événement</h2>

                     @if($evenement->libelle)
                    <h3>{{ $evenement->libelle }}</h3>
                    @endif

                    <p>{{ $evenement->description }}</p>

                    <div class="event-info-box">
                        <h4><i class="fas fa-info-circle me-2"></i>Informations Pratiques</h4>
                        @if($evenement->lieu)
                        <div class="info-row">
                            <i class="fas fa-map-pin"></i>
                            <div>
                                <strong>Lieu</strong>
                                {{ $evenement->lieu }}
                            </div>
                        </div>
                        @endif
                        <div class="info-row">
                            <i class="fas fa-calendar"></i>
                            <div>
                                <strong>Date et heure</strong>
                                {{ \Carbon\Carbon::parse($evenement->date_evenement)->locale('fr')->isoFormat('D MMMM YYYY') }}
                                @if($evenement->heure_debut && $evenement->heure_fin)
                                    de {{ \Carbon\Carbon::parse($evenement->heure_debut)->format('H:i') }} à {{ \Carbon\Carbon::parse($evenement->heure_fin)->format('H:i') }}
                                @endif
                            </div>
                        </div>
                        @if($evenement->type)
                        <div class="info-row">
                            <i class="fas fa-tag"></i>
                            <div>
                                <strong>Type</strong>
                                {{ $evenement->type }}
                            </div>
                        </div>
                        @endif
                    </div>

                    
                    <!-- Share Section -->
                    <div class="share-section">
                        <h4><i class="fas fa-share-alt me-2"></i>Partager cet événement</h4>
                        <div class="share-buttons">
                            <a href="#" class="share-btn share-btn-facebook">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="#" class="share-btn share-btn-twitter">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="#" class="share-btn share-btn-linkedin">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </a>
                            <a href="#" class="share-btn share-btn-whatsapp">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Sidebar Articles -->
            <div class="col-lg-4">
                <div class="sidebar-articles">
                    <h3 class="articles-title">À lire aussi</h3>

                    @foreach($actualites->take(5) as $autreActualite)
                    <div class="article-item" onclick="window.location.href='{{ route('actualite.detail', $autreActualite) }}'">
                        <div class="article-image">
                            <img src="{{ $autreActualite->image ? asset('storage/' . $autreActualite->image) : 'https://via.placeholder.com/90x90' }}" alt="{{ $autreActualite->titre }}">
                        </div>
                        <div class="article-content">
                            <span class="article-badge">{{ strtoupper($autreActualite->categorie) }}</span>
                            <h5>{{ $autreActualite->titre }}</h5>
                            <div class="article-date">
                                <i class="far fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($autreActualite->date_actualite)->locale('fr')->isoFormat('D MMMM YYYY') }}
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if($actualites->count() < 5)
                        @foreach($evenements->where('id', '!=', $evenement->id)->take(5 - $actualites->count()) as $autreEvenement)
                        <div class="article-item" onclick="window.location.href='{{ route('evenement.detail', $autreEvenement) }}'">
                            <div class="article-image">
                                <img src="{{ $autreEvenement->image ? asset('storage/' . $autreEvenement->image) : 'https://via.placeholder.com/90x90' }}" alt="{{ $autreEvenement->titre }}">
                            </div>
                            <div class="article-content">
                                <span class="article-badge">{{ strtoupper($autreEvenement->type) }}</span>
                                <h5>{{ $autreEvenement->titre }}</h5>
                                <div class="article-date">
                                    <i class="far fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($autreEvenement->date_evenement)->locale('fr')->isoFormat('D MMMM YYYY') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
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

        // Navbar hide on scroll down, show on scroll up
        let lastScrollTop = 0;
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            let scrollTop = window.scrollY || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                navbar.style.transition = 'top 0.3s ease';
                navbar.style.top = '-80px';
            } else {
                navbar.style.transition = 'top 0.3s ease';
                navbar.style.top = '0';
            }
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        }, false);

        // Article item click redirect
        document.querySelectorAll('.article-item').forEach(item => {
            item.addEventListener('click', function() {
                // Rediriger vers le détail de l'article (à adapter selon vos besoins)
                window.location.href = '#';
            });
        });

        // Share button functionality
        document.querySelectorAll('.share-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const network = this.className.match(/share-btn-([\w]+)/)[1];
                const url = window.location.href;
                const title = document.querySelector('.event-hero-title').textContent;
                
                let shareUrl = '';
                switch(network) {
                    case 'facebook':
                        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                        break;
                    case 'twitter':
                        shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`;
                        break;
                    case 'linkedin':
                        shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`;
                        break;
                    case 'whatsapp':
                        shareUrl = `https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`;
                        break;
                }
                
                if (shareUrl) {
                    window.open(shareUrl, '_blank', 'width=600,height=400');
                }
            });
        });
    </script>

@endsection