@extends('layouts.base')

@section('title', 'Médiathèque - Galerie Publique')

@section('content')
<style>
    :root { 
        --snam-vert: #009A44; 
        --snam-orange: #FF8200; 
        --snam-rouge: #E74C3C; 
    }

    /* Filters - Plus compacts */
    .filter-section { border-bottom: 1px solid #eee; background: #fff; position: sticky; top: 0; z-index: 100; }
    .filter-btn {
        padding: 0.4rem 1.2rem;
        border: 1.5px solid var(--snam-vert);
        background: transparent;
        color: var(--snam-vert);
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    .filter-btn.active, .filter-btn:hover { background: var(--snam-vert); color: #fff; }

    /* Media Grid - Cartes plus petites pour voir plus de contenu */
    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.25rem;
    }
    
    .media-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        text-decoration: none !important; color: inherit;
        background: #fff;
    }
    .media-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    
    /* Image - Hauteur réduite */
    .card-img-wrapper { height: 160px; position: relative; overflow: hidden; background: #f0f0f0; }
    .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
    .media-card:hover .card-img-wrapper img { transform: scale(1.08); }

    /* Badge compteur de photos moderne */
    .photo-counter {
        position: absolute; bottom: 10px; right: 10px;
        padding: 2px 10px; border-radius: 6px;
        font-size: 0.7rem; font-weight: bold; 
        background: rgba(0, 0, 0, 0.6); color: #fff; 
        backdrop-filter: blur(4px); z-index: 2;
    }

    /* Texte réduit */
    .media-content { padding: 0.85rem; }
    .media-title { 
        font-size: 0.95rem; 
        font-weight: 700; 
        margin-bottom: 0.4rem; 
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 2.6em; /* Fixe la hauteur pour l'alignement */
    }
    .media-date { font-size: 0.75rem; color: #777; margin-bottom: 0; }

    .empty-state { padding: 4rem 0; text-align: center; color: #ccc; }
</style>

<div class="filter-section py-3 mb-4">
    <div class="container d-flex flex-wrap justify-content-center gap-2">
        <button class="filter-btn active" onclick="filterType('all', this)">Tous</button>
        <button class="filter-btn" onclick="filterType('galerie', this)">Galeries</button>
        <button class="filter-btn" onclick="filterType('evenement', this)">Événements</button>
        <button class="filter-btn" onclick="filterType('document', this)">Documents</button>
    </div>
</div>

<div class="container pb-5">
    <div class="media-grid" id="mediaGrid">
        @forelse($medias as $media)
            @php
                $cover = $media->images->first();
                $path = $cover ? asset('storage/' . $cover->fichier) : 'https://via.placeholder.com/400x300?text=No+Image';
            @endphp
            <a href="{{ route('galerie.show', $media) }}" class="media-card item-card" data-type="{{ $media->type }}">
                <div class="card-img-wrapper">
                    <span class="photo-counter">
                        <i class="fas fa-camera me-1"></i> {{ $media->images->count() }}
                    </span>
                    <img src="{{ $path }}" alt="{{ $media->titre }}" loading="lazy">
                </div>
                <div class="media-content">
                    <h3 class="media-title">{{ $media->titre }}</h3>
                    <p class="media-date">
                        <i class="far fa-calendar-alt me-1 text-snam-vert"></i> 
                        {{ \Carbon\Carbon::parse($media->date)->translatedFormat('d M Y') }}
                    </p>
                </div>
            </a>
        @empty
            <div class="empty-state w-100">
                <i class="fas fa-folder-open fa-3x mb-3"></i>
                <h5>Aucun média disponible</h5>
            </div>
        @endforelse
    </div>
</div>

<script>
    function filterType(type, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const items = document.querySelectorAll('.item-card');
        items.forEach(item => {
            if(type === 'all' || item.dataset.type === type) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endsection