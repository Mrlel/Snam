@extends('layouts.admin')

@section('content')
<style>
    :root {
        --ci-orange: #FF8200;
        --ci-green: #009A44;
    }
    .form-container {
        border-top: 5px solid #6c757d; /* Couleur grise pour différencier de la création */
        border-bottom: 5px solid var(--ci-green);
    }
    .current-img-preview {
        width: 150px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #ddd;
    }
    .btn-update {
        background: var(--ci-green);
        color: white;
        border: none;
        transition: 0.3s;
    }
    .btn-update:hover {
        background: var(--ci-orange);
        color: white;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card form-container shadow-lg border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="bg-secondary rounded-circle p-2 me-3">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <h2 class="h4 mb-0 fw-bold">Modifier : <span class="text-muted">{{ $evenement->titre }}</span></h2>
                    </div>
                    <a href="{{ route('evenements.index') }}" class="btn btn-sm btn-outline-secondary">Retour</a>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('evenements.update', $evenement->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="form-label">Titre de l'événement</label>
                                <input type="text" name="titre" class="form-control" value="{{ old('titre', $evenement->titre) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select" required>
                                    @foreach(['Atelier', 'Conférence', 'Réunion', 'Cérémonie', 'Presse'] as $type)
                                        <option value="{{ $type }}" {{ $evenement->type == $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Libellé court</label>
                                <input type="text" name="libelle" class="form-control" value="{{ old('libelle', $evenement->libelle) }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Description </label>
                                <textarea name="description" class="form-control" rows="15" required>{{ old('description', $evenement->description) }}</textarea>
                            </div>

                           <div class="col-md-4">
                                <label class="form-label">Date</label>
                                <input type="date" name="date_evenement" class="form-control" 
                                    value="{{ old('date_evenement', \Carbon\Carbon::parse($evenement->date_evenement)->format('Y-m-d')) }}" 
                                    required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Lieu</label>
                                <input type="text" name="lieu" class="form-control" value="{{ old('lieu', $evenement->lieu) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Heure de début</label>
                                <input type="time" name="heure_debut" class="form-control" value="{{ old('heure_debut', \Carbon\Carbon::parse($evenement->heure_debut)->format('H:i')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Heure de fin</label>
                                <input type="time" name="heure_fin" class="form-control" value="{{ old('heure_fin', \Carbon\Carbon::parse($evenement->heure_fin)->format('H:i')) }}" required>
                            </div>

                            <div class="col-12 mt-4 p-3 bg-light rounded">
                                <label class="form-label d-block mb-3 fw-bold">Image de l'événement</label>
                                <div class="d-flex align-items-center gap-4">
                                    <div>
                                        <p class="small text-muted mb-1">Actuelle :</p>
                                        <img src="{{ asset('storage/' . $evenement->image) }}" class="current-img-preview" alt="Preview">
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="small text-muted mb-1">Remplacer par :</p>
                                        <input type="file" name="image" class="form-control shadow-sm">
                                    </div>
                                </div>
                            </div>

                       
                                
                                <button type="submit" class="btn btn-update px-5 py-2 fw-bold shadow-sm">
                                    <i class="fas fa-sync-alt me-2"></i> Mettre à jour les données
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