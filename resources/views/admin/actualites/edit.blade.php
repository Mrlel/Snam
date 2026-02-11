@extends('layouts.admin')

@section('content')
<style>
    :root {
        --ci-orange: #FF8200;
        --ci-green: #009A44;
    }
    .form-container {
        border-top: 5px solid #6c757d; /* Gris pour le mode édition */
        border-bottom: 5px solid var(--ci-green);
    }
    .current-img-preview {
        width: 180px;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        border: 3px solid #f8f9fa;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .input-group-text { background-color: #f8f9fa; color: var(--ci-orange); }
    
    .btn-update {
        background: var(--ci-green);
        color: white;
        border: none;
        transition: 0.3s;
    }
    .btn-update:hover {
        background: var(--ci-orange);
        color: white;
        transform: translateY(-2px);
    }
    .form-label { font-weight: 600; color: #444; }
</style>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card form-container shadow-lg border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="bg-secondary rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-pencil-square text-white"></i>
                        </div>
                        <h2 class="h4 mb-0 fw-bold">Modifier l'Actualité</h2>
                    </div>
                    <a href="{{ route('actualites.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('actualites.update', $actualite->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="form-label">Titre</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-type-h1"></i></span>
                                    <input type="text" name="titre" class="form-control" value="{{ old('titre', $actualite->titre) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Catégorie</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                    <input type="text" name="categorie" class="form-control" value="{{ old('categorie', $actualite->categorie) }}" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Libellé (Bref résumé)</label>
                                <input type="text" name="libelle" class="form-control" value="{{ old('libelle', $actualite->libelle) }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Contenu détaillé</label>
                                <textarea name="description" class="form-control" rows="8" required>{{ old('description', $actualite->description) }}</textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Date de l'info</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
                                    <input type="date" name="date_actualite" class="form-control" value="{{ old('date_actualite', $actualite->date_actualite ? $actualite->date_actualite->format('Y-m-d') : '') }}" required>
                                </div>
                            </div>

                            <div class="col-12 mt-4 p-4 bg-light rounded-3 border">
                                <label class="form-label d-block mb-3"><i class="bi bi-image me-2"></i>Image de l'actualité</label>
                                <div class="row align-items-center">
                                    <div class="col-md-auto mb-3 mb-md-0">
                                        <p class="small text-muted mb-2 text-center">Image actuelle</p>
                                        <img src="{{ asset('storage/' . $actualite->image) }}" class="current-img-preview" alt="Preview">
                                    </div>
                                    <div class="col-md">
                                        <p class="small text-muted mb-2">Remplacer l'image (laisser vide pour conserver l'actuelle)</p>
                                        <input type="file" name="image" class="form-control shadow-sm" accept="image/*">
                                        <div class="form-text mt-2">Format suggéré : 16:9 (ex: 1200x675px)</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex align-items-center justify-content-between mt-5 p-3 border-top">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="est_dans_carrousel" value="0">
                                    <input class="form-check-input" type="checkbox" name="est_dans_carrousel" id="switchCarrousel" value="1" {{ old('est_dans_carrousel', $actualite->est_dans_carrousel) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="switchCarrousel">Maintenir à la une (Carrousel)</label>
                                </div>
                                
                                <button type="submit" class="btn btn-update px-5 py-2 fw-bold shadow-sm rounded-pill">
                                    <i class="bi bi-arrow-repeat me-2"></i> Mettre à jour l'actualité
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection