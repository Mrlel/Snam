@extends('layouts.admin')

@section('title', 'Actualités')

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
    .table thead {
        background-color: var(--ci-orange) !important;
        color: white !important;
    }
    .table thead th {
        border: none;
        padding: 15px !important;
    }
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

    .news-title { font-weight: 700; color: #333; margin-bottom: 2px; }
    .news-libelle { font-size: 0.85rem; color: #6c757d; line-height: 1.2; display: block; }
</style>
<div class="container-fluid py-4">
    {{-- Header --}}
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="h3 mb-0 fw-bold">Gestion des Actualités</h2>
            <p class="text-muted small">Informations et communications du SNAM</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('actualites.create') }}" class="btn btn-success shadow-sm px-4">
                <i class="bi bi-plus-lg me-2"></i> Ajouter une actualité
            </a>
        </div>
    </div>

    {{-- Tableau Card --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Actualités</th>
                        <th>Catégorie</th>
                        <th>Date de publication</th>
                        <th class="text-center">Carrousel</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actualites as $a)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $a->image ? asset('storage/'.$a->image) : 'https://via.placeholder.com/70x50' }}" 
                                         class="table-img me-3" alt="Actu">
                                    <div style="max-width: 350px;">
                                        <div class="news-title text-truncate">{{ $a->titre }}</div>
                                        <span class="news-libelle text-truncate">{{ $a->libelle }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark px-3 py-2 rounded-pill" style="font-size: 0.75rem;">
                                    <i class="bi bi-tag-fill me-1"></i> {{ $a->categorie }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark">
                                    <i class="bi bi-calendar-event me-2 text-warning"></i>
                                    {{ $a->date_actualite ? $a->date_actualite->format('d M Y') : 'Non définie' }}
                                </div>
                            </td>
                              <td class="text-center">
                                @if($a->est_dans_carrousel)
                                    <span class="badge bg-light-success text-success border border-success px-3 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> Oui
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border px-3 rounded-pill">
                                        <i class="bi bi-dash-circle me-1"></i> Non
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('actualites.edit', $a) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('actualites.destroy', $a) }}" method="POST" onsubmit="return confirm('Supprimer cette actualité ?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-newspaper fs-1 opacity-25"></i>
                                <p class="mt-2">Aucune actualité disponible</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $actualites->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection