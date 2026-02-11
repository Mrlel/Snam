@extends('layouts.base')
@section('content')
    <style>
        
        main {
            flex: 1;
        }

       

        /* Icon Circles */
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

        .icon-circle.orange {
            background: var(--orange-snam);
        }

        .icon-circle.red {
            background: var(--rouge-snam);
        }

        /* Cards */
        .card-custom {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .card-custom-img {
            height: 200px;
            overflow: hidden;
        }

        .card-custom-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card-custom:hover .card-custom-img img {
            transform: scale(1.05);
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 100%;
            background: var(--vert-snam);
        }

        .timeline-item {
            margin-bottom: 3rem;
            position: relative;
        }

        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: 0;
            margin-right: 52%;
            text-align: right;
        }

        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 52%;
            margin-right: 0;
            text-align: left;
        }

        .timeline-marker {
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 30px;
            height: 30px;
            background: white;
            border: 3px solid var(--vert-snam);
            border-radius: 50%;
            z-index: 10;
        }

        .timeline-content {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .timeline-content h4 {
            color: var(--vert-snam);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .timeline-content p {
            color: #666;
            margin: 0;
        }

        /* Values Grid */
        .value-box {
            text-align: center;
            padding: 2rem;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .value-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .value-box h4 {
            color: var(--vert-snam);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .value-box p {
            color: #666;
            margin: 0;
            font-size: 0.95rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .section-title h2 {
                font-size: 1.5rem;
            }

            .timeline::before {
                left: 15px;
            }

            .timeline-item:nth-child(odd) .timeline-content,
            .timeline-item:nth-child(even) .timeline-content {
                margin-left: 60px;
                margin-right: 0;
                text-align: left;
            }

            .timeline-marker {
                left: 15px;
            }
        }

        .institutional-content {
    font-size: 16px;
    line-height: 1.8;
    text-align: justify;
}

.institutional-photo {
    float: left;
    width: 550px;
    margin: 0 25px 15px 0;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* RESPONSIVE : on annule le float sur mobile */
@media (max-width: 768px) {
    .institutional-photo {
        float: none;
        display: block;
        margin: 0 auto 20px;
        width: 100%;
        max-width: 350px;
    }
}

    </style>
</head>
<body>
  
    <!-- Main Content -->
    <main>
 <section class="py-5 bg-white">
    <div class="container">

        <h2 class="fw-bold text-success mb-2">
            Secrétariat National en charge de l’Animation et de la Mobilisation
        </h2>
        <h5 class="text-muted mb-4">(SNAM)</h5>

        <div class="institutional-content">

            <!-- PHOTO FLOTTANTE -->
            <img src="ph.jpeg"
                 alt="Général 6 Étoiles Blé Guirao Jean Débadéa"
                 class="institutional-photo">

            <!-- TEXTE ENROULÉ AUTOUR -->
            <p>
                <strong>Parti :</strong> RHDP (Rassemblement des Houphouëtistes pour la Démocratie et la Paix)
            </p>

            <p>
                Le <strong>Secrétariat National en charge de l’Animation et de la Mobilisation (SNAM)</strong>
                est une structure opérationnelle stratégique du RHDP. Il a pour mission d’assurer la mobilisation
                permanente des militants, l’animation politique sur le terrain et le renforcement de
                l’engagement citoyen autour des idéaux et orientations du parti.
            </p>

            <p>
                Placé sous la coordination du
                <strong>Général 6 Étoiles Blé Guirao Jean Débadéa</strong>, militant historique et homme de terrain,
                le SNAM s’appuie sur une équipe de <strong>50 membres</strong>, sélectionnés pour leurs compétences,
                leur loyauté et leur capacité à impulser la dynamique politique dans leurs zones d’action
                respectives.
            </p>

            <p>
                Les missions du SNAM couvrent notamment la mobilisation politique permanente, l’animation
                des structures locales du parti, le renforcement de la cohésion militante, l’appui stratégique
                aux campagnes électorales, la communication politique de proximité et la remontée régulière
                des informations du terrain vers la direction du parti.
            </p>

            <p>
                Par ses méthodes d’action fondées sur des missions de terrain régulières, des stratégies ciblées,
                des formations des militants et un appui logistique aux coordinations locales, le SNAM joue un
                rôle central dans la stratégie de proximité du RHDP.
            </p>

            <p>
                Il constitue le lien direct entre la direction du parti et les bases militantes, contribuant ainsi
                au rayonnement du RHDP et à la consolidation de ses acquis sur l’ensemble du territoire national.
            </p>

        </div>

    </div>
</section>



        <!-- Mission, Vision, Values Section -->
        <section class="container p-5 rounded bg-light">
    <div class="">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">Mission, Vision et Valeurs</h2>
        </div>

        <div class="row g-4">
            <!-- Mission -->
            <div class="col-md-6 col-lg-4">
                <div class="value-box">
                    <div class="icon-circle mx-auto mb-3">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4>Notre Mission</h4>
                    <p>
                        Mobiliser et animer la base militante du RHDP sur l’ensemble du territoire national,
                        en assurant une proximité constante avec les populations et en consolidant
                        la cohésion et la dynamique du parti.
                    </p>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-md-6 col-lg-4">
                <div class="value-box">
                    <div class="icon-circle orange mx-auto mb-3">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h4>Notre Vision</h4>
                    <p>
                        Faire du SNAM un moteur de mobilisation dynamique, discipliné et stratégique,
                        capable de soutenir efficacement les actions politiques et de garantir
                        durablement les victoires du RHDP.
                    </p>
                </div>
            </div>

            <!-- Valeurs -->
            <div class="col-md-6 col-lg-4">
                <div class="value-box">
                    <div class="icon-circle red mx-auto mb-3">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Nos Valeurs</h4>
                    <p class="py-4">
                        Engagement, loyauté, discipline, cohésion, proximité avec les populations
                        et exemplarité dans l’action politique et militante.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


        <!-- Key Actions Section -->
<section class="container p-5 rounded bg-light">
    <div class="">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">Nos Domaines d'Action</h2>
        </div>

        <div class="row g-4">

            <!-- Mobilisation militante -->
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div>
                        <div class="icon-circle bg-success text-white d-flex align-items-center justify-content-center" 
                             style="width:50px; height:50px; font-size:1.2rem; margin-bottom:0;">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2">Mobilisation militante</h5>
                        <p class="text-muted small mb-0">
                            Fédérer, motiver et encadrer les militants autour des actions et des objectifs du RHDP.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Animation politique -->
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div>
                        <div class="icon-circle bg-warning text-white d-flex align-items-center justify-content-center" 
                             style="width:50px; height:50px; font-size:1.2rem; margin-bottom:0;">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2">Animation politique</h5>
                        <p class="text-muted small mb-0">
                            Organiser des activités de proximité (meetings, tournées, sensibilisations, campagnes).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Encadrement des structures de base -->
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div>
                        <div class="icon-circle bg-danger text-white d-flex align-items-center justify-content-center" 
                             style="width:50px; height:50px; font-size:1.2rem; margin-bottom:0;">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2">Encadrement des structures de base</h5>
                        <p class="text-muted small mb-0">
                            Superviser les coordinations locales, comités de base, jeunes et femmes du parti.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Communication de terrain -->
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div>
                        <div class="icon-circle bg-info text-white d-flex align-items-center justify-content-center" 
                             style="width:50px; height:50px; font-size:1.2rem; margin-bottom:0;">
                            <i class="bi bi-chat-dots-fill"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2">Communication de terrain</h5>
                        <p class="text-muted small mb-0">
                            Relayer les messages du parti et du Président, et contrer la désinformation.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Préparation électorale -->
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div>
                        <div class="icon-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                             style="width:50px; height:50px; font-size:1.2rem; margin-bottom:0;">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2">Préparation électorale</h5>
                        <p class="text-muted small mb-0">
                            Contribuer à la stratégie de campagne et à la mobilisation pour assurer la victoire des candidats du RHDP.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


        <!-- CTA Section -->
        <section class="container py-5">
            <div class="">
                <div class="rounded-3 p-5 text-center">
                    <h3 class="fw-bold mb-3">Ensemble pour une Côte d'Ivoire Dynamique</h3>
                    <p class="lead text-muted mb-4">
                        Rejoignez-nous dans cette mission de mobilisation et de développement communautaire.
                    </p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="/contact" class="btn btn-success">Nous Contacter</a>
                        <a href="/" class="btn btn-outline-success">Retour à l'Accueil</a>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
@endsection