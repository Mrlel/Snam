@extends('layouts.admin')

@section('content')
<style>
    .admin-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
  
    .badge-status {
        padding: 0.5em 1em;
        border-radius: 50rem;
        font-weight: 500;
    }

    .action-btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        margin: 0 2px;
        border: none;
        background: #f8f9fa;
    }
    .action-btn:hover { transform: translateY(-2px); }
    .flash-content {
        max-width: 400px;
        color: #444;
        font-weight: 400;
    }
</style>

<div class="container-fluid px-4 py-4">

    <div class="row align-items-center mb-4">
        <div class="col">
            <h3 class="fw-bold text-dark mb-1">Gestion des agendas</h3>
            <p class="text-muted small">Publiez et gérez les agendas de la page d'accueil.</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-success shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#addFlashModal">
                <i class="fas fa-plus me-2"></i> Ajouter un Agenda
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Titre & Description</th>
                        <th class="text-center">Statut</th>
                        <th>Date de l'événement</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendas as $agenda)
                        <tr>
                            <td class="ps-4 text-muted fw-bold">#{{ $agenda->id }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $agenda->title }}</div>
                                <div class="flash-content small text-muted text-truncate" style="max-width: 250px;">
                                    {{ $agenda->description }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($agenda->publier)
                                    <span class="badge bg-light-success text-success border border-success px-3 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> Publié
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border px-3 rounded-pill">
                                        <i class="bi bi-dash-circle me-1"></i> Brouillon
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-bold text-dark">
                                    <i class="bi bi-calendar3 me-2 text-warning"></i>
                                    {{ \Carbon\Carbon::parse($agenda->event_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn action-btn text-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editFlashModal{{ $agenda->id }}"
                                        title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form action="{{ route('agendas.destroy', $agenda->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn action-btn text-danger" 
                                            onclick="return confirm('Voulez-vous vraiment supprimer cet agenda ?')"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- Modal de Modification (Placé ici, mais rattaché à l'ID de la ligne) --}}
                        <div class="modal fade" id="editFlashModal{{ $agenda->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header bg-warning text-dark">
                                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Modifier l'Agenda</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="{{ route('agendas.update', $agenda->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body p-4 text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Titre de l'agenda</label>
                                                <input type="text" name="title" class="form-control border-2 @error('title') is-invalid @enderror" value="{{ old('title', $agenda->title) }}" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Date de l'événement</label>
                                                <input type="date" name="event_date" class="form-control border-2" value="{{ \Carbon\Carbon::parse($agenda->event_date)->format('Y-m-d') }}" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Description</label>
                                                <textarea name="description" class="form-control border-2" rows="3">{{ old('description', $agenda->description) }}</textarea>
                                            </div>
                                            
                                            <div class="mb-2">
                                                <div class="form-check form-switch">
                                                    <input type="hidden" name="publier" value="0"> {{-- Sécurité si décoché --}}
                                                    <input class="form-check-input" type="checkbox" name="publier" value="1" id="publierEdit{{ $agenda->id }}" {{ $agenda->publier ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-bold" for="publierEdit{{ $agenda->id }}">Publier immédiatement</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-warning px-4 fw-bold">Mettre à jour</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-folder-x fs-1 text-muted opacity-25"></i>
                                <p class="text-muted mt-2">Aucun agenda enregistré pour le moment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal d'Ajout (En dehors de la boucle) --}}
<div class="modal fade" id="addFlashModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Nouvel Agenda</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('agendas.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre de l'agenda</label>
                        <input type="text" name="title" class="form-control border-2 @error('title') is-invalid @enderror" placeholder="Ex: Réunion annuelle" required value="{{ old('title') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date de l'événement</label>
                        <input type="date" name="event_date" class="form-control border-2" required value="{{ old('event_date', date('Y-m-d')) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control border-2" rows="3" placeholder="Détails de l'événement...">{{ old('description') }}</textarea>
                    </div>
                    
                    <div class="mb-2">
                        <div class="form-check form-switch">
                            <input type="hidden" name="publier" value="0">
                            <input class="form-check-input" type="checkbox" name="publier" value="1" id="publierAdd" checked>
                            <label class="form-check-label fw-bold" for="publierAdd">Rendre public dès l'enregistrement</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success px-4  fw-bold">Enregistrer l'agenda</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection