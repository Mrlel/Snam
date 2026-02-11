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

<div class="containers py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card form-container shadow-lg border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <div class="bg-success rounded-circle p-2 me-3">
                        <i class="fas fa-calendar-plus text-white"></i>
                    </div>
                    <h2 class="h4 mb-0 fw-bold">Nouvel Événement <span class="text-muted" style="font-size: 0.8rem;">| SNAM Administration</span></h2>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('evenements.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="form-label">Titre de l'événement</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                    <input type="text" name="titre" class="form-control" placeholder="Ex: Séminaire annuel..." value="{{ old('titre') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select" required>
                                    <option value="" disabled selected>Choisir...</option>
                                    <option value="Atelier">Atelier</option>
                                    <option value="Conférence">Conférence</option>
                                    <option value="Réunion">Réunion</option>
                                    <option value="Cérémonie">Cérémonie</option>
                                    <option value="Presse">Presse</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Libellé court (Accroche)</label>
                                <input type="text" name="libelle" class="form-control" value="{{ old('libelle') }}" placeholder="Une phrase résumant l'enjeu" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Description détaillée</label>
                                <textarea name="description" class="form-control" rows="15" placeholder="Détails de l'événement..." required>{{ old('description') }}</textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Date</label>
                                <input type="date" name="date_evenement" class="form-control" value="{{ old('date_evenement') }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Lieu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" name="lieu" class="form-control" placeholder="Ville, Commune, Salle..." value="{{ old('lieu') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Heure de début</label>
                                <input type="time" name="heure_debut" class="form-control" value="{{ old('heure_debut') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Heure de fin</label>
                                <input type="time" name="heure_fin" class="form-control" value="{{ old('heure_fin') }}" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Image de couverture</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <div class="form-text">Format recommandé : JPG ou PNG (max 2Mo)</div>
                            </div>

                            <div class="col-12 d-flex align-items-center justify-content-between mt-5 bg-light p-3 rounded">
                              <div class="form-check form-switch">
                                <input type="hidden" name="est_dans_carrousel" value="0">
                                
                                <input class="form-check-input" 
                                    type="checkbox" 
                                    name="est_dans_carrousel" 
                                    id="switchCarrousel" 
                                    value="1" 
                                    {{ old('est_dans_carrousel', $evenement->est_dans_carrousel ?? false) ? 'checked' : '' }}>
                                
                                <label class="form-check-label fw-bold" for="switchCarrousel">Mettre en avant au carrousel</label>
                            </div>
                                
                                <button type="submit" class="btn btn-ivoire px-5 py-2 fw-bold shadow-sm">
                                    <i class="fas fa-save me-2"></i> Enregistrer l'événement
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection