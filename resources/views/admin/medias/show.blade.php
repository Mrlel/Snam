@extends('layouts.base')

@section('title', $media->titre . ' - Galerie')

@section('content')

<style>
    :root { 
        --snam-vert: #009A44; 
        --snam-orange: #FF8200; 
        --snam-rouge: #E74C3C; 
    }
    
    .text-snam-vert { color: var(--snam-vert) !important; }
    .bg-snam-vert { background-color: var(--snam-vert) !important; }
    .bg-snam-orange { background-color: var(--snam-orange) !important; }

    /* Lien retour stylisé */
    .back-link { 
        text-decoration: none; 
        font-size: 0.9rem;
        transition: all 0.3s ease; 
        font-weight: 600; 
        color: var(--snam-vert); 
    }
    .back-link:hover { color: var(--snam-orange); transform: translateX(-3px); }

    /* Boutons actions circulaires */
    .btn-action { 
        width: 40px; height: 40px; 
        transition: all 0.3s ease; 
        border: 1px solid #eee; 
        color: #666; 
        background: white;
    }
    .btn-action:hover { 
        background: var(--snam-vert); 
        color: white; 
        transform: translateY(-2px);
    }

    /* Visionneuse principale */
    .main-image-wrapper { 
        aspect-ratio: 16 / 9; 
        border-radius: 12px; 
        overflow: hidden; 
        background: #1a1a1a;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .main-image { transition: opacity 0.3s ease; object-fit: contain; width: 100%; height: 100%; }

    /* Contrôles sur l'image */
    .glass-nav { 
        background: rgba(255, 255, 255, 0.15); 
        backdrop-filter: blur(10px); 
        color: white; 
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: 0.3s;
    }
    .glass-nav:hover { background: var(--snam-vert); color: white; border-color: var(--snam-vert); }

    /* Grille de miniatures plus compacte */
    .thumbnails-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); 
        gap: 0.5rem; 
    }
    .thumb-card { 
        aspect-ratio: 1; 
        cursor: pointer; 
        border-radius: 8px; 
        overflow: hidden; 
        border: 2px solid transparent; 
        transition: 0.2s;
        opacity: 0.7;
    }
    .thumb-card:hover { opacity: 1; transform: scale(1.05); }
    .thumb-card.active { border-color: var(--snam-vert); opacity: 1; box-shadow: 0 4px 10px rgba(0,154,68,0.2); }

    /* Lightbox */
    #lightbox.active { display: flex !important; animation: fadeIn 0.3s ease; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>

<div class="container py-4">
    <a href="{{ route('galerie.index') }}" class="back-link d-inline-flex align-items-center mb-4">
        <i class="fas fa-arrow-left me-2"></i> Retour à la galerie
    </a>

    <div class="border-bottom pb-4 mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div class="flex-grow-1">
                <span class="badge rounded-pill px-3 py-2 mb-3 shadow-sm {{ $media->type == 'evenement' ? 'bg-snam-orange' : 'bg-snam-vert' }}">
                    {{ strtoupper($media->type) }}
                </span>
                <h2 class="display-10 fw-bold text-dark mb-2">{{ $media->titre }}</h2>
                
                <div class="d-flex flex-wrap gap-4 text-muted small">
                    <span><i class="fas fa-calendar-alt me-2 text-snam-vert"></i>{{ \Carbon\Carbon::parse($media->date)->translatedFormat('d F Y') }}</span>
                    <span><i class="fas fa-images me-2 text-snam-vert"></i>{{ $media->images->count() }} photos</span>
                    <span><i class="fas fa-clock me-2 text-snam-vert"></i>{{ $media->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-action rounded-circle bg-white d-flex align-items-center justify-content-center" onclick="toggleFavorite()">
                    <i class="far fa-heart"></i>
                </button>
                <button class="btn btn-action rounded-circle bg-white d-flex align-items-center justify-content-center" onclick="openShareModal()">
                    <i class="fas fa-share-alt"></i>
                </button>
            </div>
        </div>
    </div>

    @if($media->images->count() > 0)
        <div class="position-relative main-image-wrapper mb-4 group">
            <img id="mainImage" src="{{ asset('storage/' . $media->images->first()->fichier) }}" class="main-image" alt="{{ $media->titre }}">
            
            <div class="position-absolute top-50 start-0 translate-middle-y ps-3">
                <button class="btn glass-nav rounded-circle p-3" onclick="previousImage()"><i class="fas fa-chevron-left"></i></button>
            </div>
            <div class="position-absolute top-50 end-0 translate-middle-y pe-3">
                <button class="btn glass-nav rounded-circle p-3" onclick="nextImage()"><i class="fas fa-chevron-right"></i></button>
            </div>
            
            <div class="position-absolute bottom-0 end-0 m-3 d-flex gap-2">
                <div class="glass-nav px-3 py-1 rounded-pill small fw-bold">
                    <span id="currentIndex">1</span> / {{ $media->images->count() }}
                </div>
                <button class="glass-nav rounded-circle px-2 py-1" onclick="openLightbox()"><i class="fas fa-expand-alt"></i></button>
            </div>
        </div>

        <div class="mb-5">
            <p class="small text-muted fw-bold text-uppercase mb-3" style="font-size: 0.7rem; letter-spacing: 1px;">
                Album ({{ $media->images->count() }} photos)
            </p>
            <div class="thumbnails-grid">
                @foreach($media->images as $index => $image)
                    <div class="thumb-card {{ $index === 0 ? 'active' : '' }}" 
                         onclick="selectImage({{ $index }})" data-index="{{ $index }}">
                        <img src="{{ asset('storage/' . $image->fichier) }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-5 border rounded-4 bg-light">
            <i class="fas fa-image fa-2x text-muted mb-2"></i>
            <p class="text-muted small">Aucun visuel disponible.</p>
        </div>
    @endif
</div>

<div id="lightbox" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-95 d-none align-items-center justify-content-center" style="z-index: 9999;">
    <button class="btn text-white position-absolute top-0 end-0 m-4 fs-2" onclick="closeLightbox()">&times;</button>
    <img id="lightboxImage" src="" class="img-fluid" style="max-height: 90vh; border-radius: 8px;">
</div>

<script>
    const images = @json($media->images->pluck('fichier'));
    let currentIndex = 0;

    function updateGallery() {
        const mainImg = document.getElementById('mainImage');
        mainImg.style.opacity = '0.3';
        
        setTimeout(() => {
            mainImg.src = `/storage/${images[currentIndex]}`;
            mainImg.style.opacity = '1';
        }, 150);

        document.getElementById('currentIndex').textContent = currentIndex + 1;
        document.querySelectorAll('.thumb-card').forEach((t, i) => {
            t.classList.toggle('active', i === currentIndex);
        });
    }

    function selectImage(index) { currentIndex = index; updateGallery(); }
    function nextImage() { currentIndex = (currentIndex + 1) % images.length; updateGallery(); }
    function previousImage() { currentIndex = (currentIndex - 1 + images.length) % images.length; updateGallery(); }

    function openLightbox() {
        document.getElementById('lightboxImage').src = `/storage/${images[currentIndex]}`;
        document.getElementById('lightbox').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Raccourcis clavier
    document.addEventListener('keydown', (e) => {
        if(e.key === "ArrowRight") nextImage();
        if(e.key === "ArrowLeft") previousImage();
        if(e.key === "Escape") closeLightbox();
    });

    function toggleFavorite() {
        const icon = event.currentTarget.querySelector('i');
        icon.classList.toggle('fas');
        icon.classList.toggle('far');
    }

    function openShareModal() {
        if (navigator.share) {
            navigator.share({ title: '{{ $media->titre }}', url: window.location.href });
        } else {
            navigator.clipboard.writeText(window.location.href);
            alert("Lien copié dans le presse-papier !");
        }
    }
</script>

@endsection