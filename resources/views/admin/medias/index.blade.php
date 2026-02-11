@extends('layouts.admin')

@section('title', 'Médias')

@section('content')
<style>
    :root {
        --snam-orange: #FF8200;
        --snam-green: #009A44;
        --snam-dark: #1a1d21;
    }

    .table-container {
        border-radius: 15px;
        background: #fff;
        border-top: 4px solid var(--snam-green);
    }

    .table tbody tr:hover {
        background-color: rgba(0, 154, 68, 0.02);
    }

    .table-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #fff;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .badge-type {
        background-color: var(--snam-orange);
        color: white;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.65rem;
    }

    .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: 0.3s;
        border: none;
        text-decoration: none;
    }

    .btn-edit { background-color: rgba(255, 130, 0, 0.1); color: var(--snam-orange); }
    .btn-edit:hover { background-color: var(--snam-orange); color: white; }

    .btn-delete { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .btn-delete:hover { background-color: #dc3545; color: white; }

    .event-title { font-weight: 700; color: var(--snam-dark); font-size: 0.95rem; }
</style>

<div class="container-fluid py-4">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="h3 mb-1 fw-bold"><i class="fas fa-photo-video text-success me-2"></i>Gestion des Médias</h2>
            <p class="text-muted small mb-0">Administration de la médiathèque SNAM</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('medias.create') }}" class="btn btn-success shadow px-4 fw-bold">
                <i class="fas fa-plus-circle me-2"></i> Nouveau média
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm table-container">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Média & Catégorie</th>
                        <th>Date de l'événement</th>
                        <th>Publication</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medias as $media)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center py-2">
                                    <div class="position-relative">
                                        {{-- Correction : Accès à la relation images() et au champ fichier --}}
                                        @php $premiereImage = $media->images->first(); @endphp
                                        
                                        <img src="{{ $premiereImage ? asset('storage/' . $premiereImage->fichier) : asset('images/default-media.jpg') }}" 
                                             class="table-img me-3 shadow-sm" alt="Thumbnail">
                                        
                                        @if($media->images->count() > 1)
                                            <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-dark border border-white" 
                                                  style="font-size: 0.6rem; margin-right: 12px; transform: translate(25%, 25%);">
                                                +{{ $media->images->count() - 1 }}
                                            </span>
                                        @endif
                                    </div>
                                    <div style="max-width: 250px;">
                                        <span class="badge badge-type mb-1 text-uppercase">{{ $media->type }}</span>
                                        <div class="event-title text-truncate">{{ $media->titre }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark">
                                    <i class="far fa-calendar-alt me-1 text-success"></i> 
                                    {{ \Carbon\Carbon::parse($media->date)->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted fw-light">
                                    <i class="fas fa-history me-1"></i> {{ $media->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('medias.edit', $media) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="fas fa-pen-nib"></i>
                                    </a>
                                    
                                    <form action="{{ route('medias.destroy', $media) }}" method="POST" onsubmit="return confirm('Voulez-vous supprimer ce média et toutes ses images ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="opacity-50">
                                    <i class="fas fa-images fa-4x mb-3 text-muted"></i>
                                    <h5 class="text-muted">Aucun média enregistré</h5>
                                    <p class="small text-muted">Cliquez sur le bouton "Nouveau média" pour commencer.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($medias->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4 px-2">
        <div class="text-muted small">
            Affichage de {{ $medias->firstItem() }} à {{ $medias->lastItem() }} sur {{ $medias->total() }} médias
        </div>
        <div>
            {{ $medias->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection