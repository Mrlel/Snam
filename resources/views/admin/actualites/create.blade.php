@extends('layouts.admin')

@section('content')
<style>
    :root {
        --ci-orange: #FF8200;
        --ci-green: #009A44;
    }
    .form-container {
        border-top: 5px solid var(--ci-orange);
        border-bottom: 5px solid var(--ci-green);
    }
    .input-group-text {
        background-color: #f8f9fa;
        color: var(--ci-green);
    }
    .btn-ivoire {
        background: linear-gradient(to right, var(--ci-orange), #ffae42);
        color: white;
        border: none;
        transition: 0.3s;
    }
    .btn-ivoire:hover {
        background: var(--ci-green);
        color: white;
        transform: scale(1.02);
    }
    .form-label { font-weight: 600; color: #444; }
</style>


    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card form-container shadow-lg border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <div class="bg-success rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-newspaper text-white"></i>
                    </div>
                    <h2 class="h4 mb-0 fw-bold">Nouvelle Actualité <span class="text-muted fw-normal" style="font-size: 0.8rem;">| SNAM Admin</span></h2>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-triangle me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('actualites.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="form-label">Titre de l'actualité</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-type-h1"></i></span>
                                    <input type="text" name="titre" class="form-control" placeholder="Titre accrocheur..." value="{{ old('titre') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Catégorie</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                    <input type="text" name="categorie" class="form-control" placeholder="Ex: Communiqué" value="{{ old('categorie') }}" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Libellé (Bref résumé)</label>
                                <input type="text" name="libelle" class="form-control" value="{{ old('libelle') }}" placeholder="Une courte phrase d'introduction" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Corps de l'actualité</label>
                                <textarea name="description" class="form-control" rows="6" placeholder="Rédigez le contenu de l'article ici..." required>{{ old('description') }}</textarea>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Date de publication</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="date_actualite" class="form-control" value="{{ old('date_actualite', date('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Image illustrative</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-image"></i></span>
                                    <input type="file" name="image" class="form-control" accept="image/*" required>
                                </div>
                                <small class="text-muted">Format recommandé : 1200x800px (max 2Mo)</small>
                            </div>

                            <div class="col-12 d-flex align-items-center justify-content-between mt-5 bg-light p-3 rounded border">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="est_dans_carrousel" value="0">
                                    <input class="form-check-input" type="checkbox" name="est_dans_carrousel" id="switchCarrousel" value="1" {{ old('est_dans_carrousel') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="switchCarrousel">Épingler à la une (Carrousel)</label>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="{{ route('actualites.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Annuler</a>
                                    <button type="submit" class="btn btn-ivoire px-5 py-2 fw-bold shadow-sm rounded-pill">
                                        <i class="bi bi-cloud-arrow-up me-2"></i> Publier l'actualité
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection