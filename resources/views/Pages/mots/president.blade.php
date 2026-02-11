@extends('layouts.base')
@section('content')
<style>
    /* Styles existants conservés */
    main { flex: 1; }
    .icon-circle { width: 60px; height: 60px; background: var(--vert-snam); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.3rem; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .icon-circle.orange { background: var(--orange-snam); }
    .icon-circle.red { background: var(--rouge-snam); }
    
    /* Nouveau style Sidebar */
    .sidebar-card {
        border: none;
        border-radius: 10px;
        background-color: #f8f9fa;
        padding: 20px;
        top: 20px; /* La sidebar reste fixe au scroll */
        margin-bottom: 20px;
    }
    .sidebar-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--vert-snam);
        border-bottom: 2px solid var(--vert-snam);
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    .sidebar-link {
        display: block;
        padding: 8px 0;
        color: #444;
        text-decoration: none;
        transition: 0.3s;
        border-bottom: 1px solid #eee;
    }
    .sidebar-link:hover { color: var(--vert-snam); padding-left: 5px; }

    /* Ajustement Photo */
    .institutional-photo { float: left; width: 100%; max-width: 450px; margin: 0 25px 15px 0; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .institutional-content { font-size: 15px; line-height: 1.7; text-align: justify; }

   
</style>

<main class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <section class="bg-white mb-5">
                    <h2 class="fw-bold text-success mb-2">Mot du Président de la République</h2>
                    <h6 class="text-muted mb-4">Son Excellence Allassane Ouattara</h6>

                    <div class="institutional-content">
                        <img src="o.jpg" alt="Général 6 Étoiles Blé Guirao" class="institutional-photo">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Adipisci repellat delectus quae earum, provident optio id laborum cum quis aspernatur, velit dicta quia accusantium, obcaecati assumenda sed reprehenderit eius ducimus!
                        Repudiandae repellendus quibusdam doloribus nihil unde eveniet, nesciunt quaerat consequuntur tempora, voluptatum aut perspiciatis neque! Cumque incidunt blanditiis nostrum voluptates deleniti, similique ipsa laudantium! At, magni. Dolore corporis repellat unde.
                        Blanditiis velit optio quisquam ut. Ratione error explicabo, neque blanditiis quo asperiores est quaerat amet, quae temporibus fuga, voluptatum quasi? Corrupti facilis libero nobis repellat asperiores molestias, tempora quaerat officia.
                        Minima quis voluptatibus cum facere minus vel, quasi ea ipsam iure doloremque enim a ducimus nihil, obcaecati sequi sapiente recusandae eveniet harum suscipit, saepe rerum accusantium blanditiis. Praesentium, libero? Illo.
                        Ullam vitae impedit veritatis quas porro rem in harum totam soluta, eligendi quod natus repellat doloribus unde. Numquam perspiciatis ipsam rerum distinctio nobis nulla porro optio tempora quo, quaerat quidem. </div>
                </section>
            </div>

            <div class="col-lg-3">
                <div class="sidebar-card shadow-sm">
                    <h5 class="sidebar-title">Navigation</h5>
                    <a href="#" class="sidebar-link"><i class="fas fa-chevron-right me-2 small"></i>Actualités</a>
                    <a href="#" class="sidebar-link"><i class="fas fa-chevron-right me-2 small"></i>Événements</a>
                    <a href="#" class="sidebar-link"><i class="fas fa-chevron-right me-2 small"></i>Organigramme</a>
                    <a href="#" class="sidebar-link"><i class="fas fa-chevron-right me-2 small"></i>Adhésion</a>
                </div>

                <div class="sidebar-card shadow-sm">
                    <h5 class="sidebar-title">Contact SNAM</h5>
                    <p class="small mb-2"><i class="fas fa-map-marker-alt text-success me-2"></i> Siège RHDP, Abidjan</p>
                    <p class="small mb-2"><i class="fas fa-phone text-success me-2"></i> +225 00 00 00 00</p>
                    <p class="small"><i class="fas fa-envelope text-success me-2"></i> contact@snam-rhdp.ci</p>
                    <a href="/contact" class="btn btn-sm btn-success w-100 mt-2">Écrire au Secrétariat</a>
                </div>

                <div class="sidebar-card shadow-sm text-center">
                    <h5 class="sidebar-title">Suivez-nous</h5>
                    <div class="d-flex justify-content-around">
                        <a href="#" class="text-primary fs-4"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-info fs-4"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-danger fs-4"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection