@extends('layouts.admin')

@section('title', 'Événements')

@section('content')
<style>
    :root {
        --ci-orange: #FF8200;
        --ci-green: #009A44;
    }
    .table-img {
        width: 70px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    /* Header Orange */
    .table thead {
        background-color: var(--ci-orange) !important;
        color: white !important;
    }
    .table thead th {
        border: none;
        padding: 15px !important;
    }
    /* Boutons d'action */
    .btn-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: 0.2s;
        text-decoration: none;
    }
    .btn-edit { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    .btn-edit:hover { background: #ffc107; color: #fff; }
    
    .btn-delete { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .btn-delete:hover { background: #dc3545; color: #fff; }

    .event-title { font-weight: 700; color: #333; margin-bottom: 2px; }
    .event-libelle { font-size: 0.85rem; color: #6c757d; line-height: 1.2; display: block; }
</style>
<div class="container-fluid py-4">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="h3 mb-0 fw-bold">Gestion des Événements</h2>
            <p class="text-muted small">Portail d'administration SNAM</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('evenements.create') }}" class="btn btn-success shadow-sm px-4">
                <i class="bi bi-plus-lg me-2"></i> Nouvel événement
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Événement</th>
                        <th>Date & Heure</th>
                        <th>Lieu</th>
                        <th>Date de publication</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($evenements as $evenement)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $evenement->image ? asset('storage/' . $evenement->image) : 'https://via.placeholder.com/70x50' }}" 
                                         class="table-img me-3" alt="Event">
                                    <div style="max-width: 300px;">
                                        <span class="badge bg-success bg-opacity-10 text-success mb-1" style="font-size: 0.7rem;">{{ $evenement->type }}</span>
                                        <div class="event-title text-truncate">{{ $evenement->titre }}</div>
                                        <span class="event-libelle text-truncate">{{ $evenement->libelle }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><i class="bi bi-calendar3 me-2 text-warning"></i>{{ \Carbon\Carbon::parse($evenement->date_evenement)->translatedFormat('d M Y') }}</div>
                                <div class="small text-muted"><i class="bi bi-clock me-2"></i>{{ substr($evenement->heure_debut, 0, 4) }} - {{ substr($evenement->heure_fin, 0, 5) }}</div>
                            </td>
                            <td>
                                <div class="small text-muted text-truncate" style="max-width: 150px;">
                                    <i class="bi bi-geo-alt-fill me-1 text-danger"></i> {{ $evenement->lieu }}
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($evenement->created_at)->translatedFormat('d M Y H:i') }}
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('evenements.edit', $evenement) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('evenements.destroy', $evenement) }}" method="POST" onsubmit="return confirm('Supprimer cet élément ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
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

    <div class="mt-4">
        {{ $evenements->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection