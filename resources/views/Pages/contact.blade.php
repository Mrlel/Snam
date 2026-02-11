@extends('layouts.base')

@section('title', 'Contact - SNAM')

@section('content')
<style>
    :root { 
        --snam-vert: #009A44; 
        --snam-orange: #FF8200; 
    }

    /* En-tête de page */
    .contact-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 4rem 0;
        margin-bottom: -50px;
    }

    /* Cartes d'infos */
    .info-card {
        background-color: #fff;
        padding: 1.5rem;
        border-radius: 5px;
        height: 100%;
        transition: transform 0.3s ease;
    }
    .info-card:nth-child(1) {
        border: 1px solid var(--snam-vert);
    }
      .info-card:nth-child(2) {
        border: 1px solid var(--snam-orange);
    }
    .info-card:hover { transform: translateY(-5px); }
    .icon-circle {
        width: 50px; height: 50px;
        background: rgba(0, 154, 68, 0.1);
        color: var(--snam-vert);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; margin-bottom: 1rem;
    }

    /* Formulaire */
    .contact-form-container {
        background: #fff;
        padding: 2.5rem;
        border-radius: 5px;
        box-shadow: 0 1px 18px rgba(0,0,0,0.1);
    }
    .form-control {
        padding: 0.8rem 1rem;
        border-radius: 10px;
        border: 1px solid #eee;
        background-color: #f8f9fa;
    }
    .form-control:focus {
        border-color: var(--snam-vert);
        box-shadow: 0 0 0 0.25rem rgba(0, 154, 68, 0.1);
        background-color: #fff;
    }
    .btn-submit {
        background: var(--snam-orange);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 9px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-submit:hover {
        transform: scale(1.02);
        background: var(--snam-orange) !important;
    }

    /* Map */
    .map-container {
        height: 300px;
        border-radius: 15px;
        overflow: hidden;
        margin-top: 2rem;
        border: 1px solid #eee;
    }
</style>



<div class="container py-5" style="position: relative; z-index: 2;">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="d-flex flex-column gap-3">
                <div class="info-card">
                    <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                    <h5 class="fw-bold mb-1">Siège Social</h5>
                    <p class="text-muted small mb-0">Abidjan, Cocody Riviera, Rue des Ministres, Côte d'Ivoire</p>
                </div>

                <div class="info-card" style="border-left-color: var(--snam-orange);">
                    <div class="icon-circle" style="color: var(--snam-orange); background: rgba(255, 130, 0, 0.1);"><i class="fas fa-phone-alt"></i></div>
                    <h5 class="fw-bold mb-1">Téléphone</h5>
                    <p class="text-muted small mb-0">+225 00 00 00 00 00<br>+225 01 01 01 01 01</p>
                </div>
            </div>

            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127106.38285501744!2d-4.0583138!3d5.3484461!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc1ea5311459a51%3A0xad40bd020f2e0027!2sAbidjan!5e0!3m2!1sfr!2sci!4v1700000000000!5m2!1sfr!2sci" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="contact-form-container">
                <form action="{{ route('messages.store') }}" method="POST" id="contactForm" class="needs-validation" novalidate>
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom Complet</label>
                                    <input name="nom_complet" type="text" class="form-control" placeholder="Ex: Jean Koffi" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Adresse Email</label>
                                    <input name="email" type="email" class="form-control" placeholder="exemple@mail.ci" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sujet</label>
                                <select class="form-select" name="sujet" required>
                                    <option value="">Choisissez l'objet de votre message</option>
                                    <option>Demande d'information</option>
                                    <option>Adhésion au mouvement</option>
                                    <option>Collaboration</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Votre Message</label>
                                <textarea name="message_s" class="form-control" rows="5" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-submit w-100 shadow">Envoyer mon message</button>
                        </form>
            </div>
        </div>
    </div>
</div>

@endsection