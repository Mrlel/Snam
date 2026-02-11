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
            <h3 class="fw-bold text-dark mb-1">Gestion des Flash Infos</h3>
            <p class="text-muted small">Publiez et gérez les actualités défilantes de la page d'accueil.</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-success shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#addFlashModal">
                <i class="fas fa-plus me-2"></i> Nouvelle Flash Info
            </button>
        </div>
    </div>
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Message</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                <tbody>
                    @forelse($flashInfos as $info)
                    
<div class="modal fade" id="editFlashModal{{ $info->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Modifier le Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('flash-infos.update', $info->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Message à diffuser</label>
                        <textarea name="contenu" class="form-control border-2" rows="4" required>{{ old('contenu', $info->contenu) }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">État de publication</label>
                        <select name="statut" class="form-select border-2">
                            <option value="1" {{ $info->statut == 1 ? 'selected' : '' }}>Activer immédiatement</option>
                            <option value="0" {{ $info->statut == 0 ? 'selected' : '' }}>Enregistrer en brouillon</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-muted fw-bold text-decoration-none" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning px-4 rounded-pill fw-bold">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
</div>
                        <tr>
                            <td class="ps-4 text-muted fw-bold">#{{ $info->id }}</td>
                            <td>
                                <div class="flash-content py-2">
                                    {{ Str::limit($info->contenu, 100) }}
                                </div>
                            </td>
                             <td class="text-center">
                                @if($info->statut)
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
                                <div class="small fw-bold text-dark"><i class="bi bi-calendar3 me-2 text-warning"></i>{{ \Carbon\Carbon::parse($info->created_at)->translatedFormat('d M Y') }}</div>
                                <div class="small text-muted"><i class="bi bi-clock me-2"></i>{{ \Carbon\Carbon::parse($info->created_at)->format('H:i') }}</div>
                            </td>
                            <td class="text-end pe-4">
                               <button class="btn action-btn text-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editFlashModal{{ $info->id }}"
                                        title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form action="{{ route('flash-infos.destroy',$info) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn action-btn" 
                                            data-bs-toggle="tooltip" title="Supprimer"
                                            onclick="return confirm('Supprimer définitivement cette info ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-folder-x fs-1 text-muted opacity-25"></i>
                                <p class="text-muted mt-2">Aucune donnée disponible</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>



<div class="modal fade" id="addFlashModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Nouveau Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('flash-infos.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Message à diffuser</label>
                        <textarea name="contenu" class="form-control border-2" rows="4" placeholder="Tapez votre message ici..." required></textarea>
                        <div class="form-text text-muted">Soyez concis, le message défile en haut du site.</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">État de publication</label>
                        <select name="statut" class="form-select border-2">
                            <option value="1">Activer immédiatement</option>
                            <option value="0">Enregistrer en brouillon</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-success px-4 rounded-pill">Publier maintenant</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
