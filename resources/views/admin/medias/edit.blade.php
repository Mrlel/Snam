@extends('layouts.admin')

@section('title', 'Modifier le Média')

@section('content')
<style>
    :root {
        --snam-vert: #009A44;
        --snam-orange: #FF8200;
        --snam-rouge: #E74C3C;
    }

    /* ===== Tabs ===== */
    .nav-tabs {
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 2rem;
    }

    .nav-tabs .nav-link {
        color: #666;
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        font-weight: 600;
        padding: 1rem 1.5rem;
    }

    .nav-tabs .nav-link:hover {
        color: var(--snam-vert);
        border-bottom-color: var(--snam-orange);
    }

    .nav-tabs .nav-link.active {
        color: var(--snam-vert);
        background: none;
        border-bottom-color: var(--snam-vert);
    }

    /* ===== Current Images ===== */
    .images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 1.5rem;
        padding: 2rem;
        background: #fafbfc;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        margin-top: 1.5rem;
    }

    .image-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 10px;
        overflow: hidden;
        background: white;
        border: 2px solid #e0e0e0;
        transition: all 0.3s ease;
        cursor: grab;
    }

    .image-item:active {
        cursor: grabbing;
    }

    .image-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        border-color: var(--snam-vert);
    }

    .image-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-item:hover .image-overlay {
        opacity: 1;
    }

    .image-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        color: white;
    }

    .image-btn.delete {
        background: var(--snam-rouge);
    }

    .image-btn.delete:hover {
        background: #c0392b;
        transform: scale(1.1);
    }

    .image-order {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        background: var(--snam-orange);
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .image-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 0.5rem;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        color: white;
        font-size: 0.7rem;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ===== Upload Zone (Add Images) ===== */
    .upload-zone-edit {
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        padding: 40px 30px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .upload-zone-edit:hover,
    .upload-zone-edit.dragover {
        border-color: var(--snam-vert);
        background: rgba(0, 154, 68, 0.03);
    }

    .upload-zone-edit.dragover {
        border-color: var(--snam-orange);
        background: rgba(255, 130, 0, 0.08);
        box-shadow: 0 0 0 3px rgba(255, 130, 0, 0.1);
    }

    .upload-zone-edit i {
        font-size: 2rem;
        color: #999;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }

    .upload-zone-edit.dragover i {
        color: var(--snam-orange);
        transform: scale(1.1);
    }

    .upload-zone-edit h6 {
        color: #333;
        margin: 0.5rem 0;
        font-weight: 600;
    }

    /* ===== Empty State ===== */
    .images-empty {
        grid-column: 1 / -1;
        padding: 3rem;
        text-align: center;
        color: #999;
    }

    .images-empty i {
        font-size: 2.5rem;
        color: #ddd;
        margin-bottom: 1rem;
    }

    /* ===== Alert Box ===== */
    .alert-info {
        background: #d1ecf1;
        border: 1px solid #bee5eb;
        color: #0c5460;
        border-radius: 8px;
    }

    /* ===== Card ===== */
    .card-custom {
        border-top: 4px solid var(--snam-orange);
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .form-label {
        color: #333;
        font-weight: 600;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label i {
        color: var(--snam-vert);
    }

    /* ===== Buttons ===== */
    .btn-success {
        background-color: var(--snam-vert);
        border-color: var(--snam-vert);
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background-color: #007a35;
        border-color: #007a35;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 154, 68, 0.3);
    }

    .btn-light {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        transition: all 0.3s ease;
    }

    .btn-light:hover {
        background-color: #e2e6ea;
        border-color: #dae0e5;
    }

    /* ===== Validation ===== */
    .is-invalid {
        border-color: var(--snam-rouge) !important;
    }

    .invalid-feedback {
        display: block;
        color: var(--snam-rouge);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    /* ===== Toast ===== */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        max-width: 400px;
    }

    .toast-notification.success {
        background: var(--snam-vert);
    }

    .toast-notification.error {
        background: var(--snam-rouge);
    }

    .toast-notification.warning {
        background: var(--snam-orange);
    }

    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* ===== Modal ===== */
    .modal-content {
        border: none;
        border-radius: 12px;
    }

    .modal-header {
        background: linear-gradient(135deg, var(--snam-vert), var(--snam-orange));
        color: white;
        border: none;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .images-grid {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 1rem;
            padding: 1.5rem;
        }

        .image-item {
            border-radius: 8px;
        }

        .nav-tabs .nav-link {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .images-grid {
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 0.75rem;
            padding: 1rem;
        }

        .upload-zone-edit {
            padding: 30px 20px;
        }

        .upload-zone-edit i {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <a href="{{ route('medias.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
            <h3 class="fw-bold text-dark mt-2">
                <i class="fas fa-edit text-success me-2"></i>Modifier le Média
            </h3>
        </div>
    </div>

    @include('layouts.message')

    <!-- Form Card -->
    <div class="card shadow-sm border-0 card-custom">
        <div class="card-body p-4">
            <form action="{{ route('medias.update', $media) }}" method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                @method('PUT')

                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images" type="button" role="tab">
                            <i class="fas fa-images me-2"></i>Images ({{ $media->images->count() }})
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- Info Tab -->
                    <div class="tab-pane fade show active" id="info" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-heading"></i>Titre
                                </label>
                                <input 
                                    type="text" 
                                    name="titre" 
                                    class="form-control form-control-lg border-2 @error('titre') is-invalid @enderror" 
                                    value="{{ old('titre', $media->titre) }}"
                                    required>
                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-tag"></i>Catégorie
                                </label>
                                <select name="type" class="form-select form-select-lg border-2 @error('type') is-invalid @enderror" required>
                                    <option value="galerie" @selected(old('type', $media->type) === 'galerie')>Galerie Photos</option>
                                    <option value="evenement" @selected(old('type', $media->type) === 'evenement')>Événement</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-calendar"></i>Date
                                </label>
                                <input 
                                    type="date" 
                                    name="date" 
                                    class="form-control form-control-lg border-2 @error('date') is-invalid @enderror" 
                                    value="{{ old('date', \Carbon\Carbon::parse($media->date)->format('Y-m-d')) }}"
                                    required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Images Tab -->
                    <div class="tab-pane fade" id="images" role="tabpanel">
                        <!-- Current Images -->
                        <h5 class="mb-3 fw-bold">
                            <i class="fas fa-image me-2" style="color: var(--snam-vert);"></i>Images actuelles
                        </h5>
                        
                        @if($media->images->count() > 0)
                            <div class="images-grid" id="imagesGrid">
                                @foreach($media->images as $image)
                                    <div class="image-item" data-id="{{ $image->id }}">
                                        <img src="{{ asset('storage/' . $image->fichier) }}" alt="Image {{ $loop->iteration }}">
                                        <div class="image-order">{{ $loop->iteration }}</div>
                                        <div class="image-overlay">
                                            <button type="button" class="image-btn delete" onclick="deleteImage({{ $image->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="image-info">{{ basename($image->fichier) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Aucune image associée à ce média.
                            </div>
                        @endif

                        <!-- Add New Images -->
                        <h5 class="mt-4 mb-3 fw-bold">
                            <i class="fas fa-plus me-2" style="color: var(--snam-vert);"></i>Ajouter des images
                        </h5>
                        
                        <div class="upload-zone-edit" id="dropZoneEdit" onclick="document.getElementById('newImages').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <h6>Glissez-déposez les images ici</h6>
                            <p class="text-muted mb-0">ou <span class="text-success fw-bold">parcourez</span></p>
                            <input 
                                type="file" 
                                id="newImages" 
                                name="images[]" 
                                class="d-none" 
                                accept="image/*" 
                                multiple>
                        </div>

                        <!-- Preview New Images -->
                        <div id="newImagesPreview" class="mt-3"></div>

                        <!-- Hidden inputs for images to delete -->
                        <div id="imagesToDelete"></div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-5 pt-4 border-top d-flex justify-content-end gap-3">
                    <a href="{{ route('medias.index') }}" class="btn btn-light px-4 fw-bold">
                        <i class="fas fa-times me-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Image Modal -->
<div class="modal fade" id="deleteImageModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Supprimer l'image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cette image ?</p>
                <p class="text-danger small">⚠️ Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-2"></i>Supprimer
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    const newImagesInput = document.getElementById('newImages');
    const dropZoneEdit = document.getElementById('dropZoneEdit');
    const newImagesPreview = document.getElementById('newImagesPreview');
    const imagesToDeleteContainer = document.getElementById('imagesToDelete');
    let selectedNewFiles = new DataTransfer();
    let imageToDelete = null;
    const MAX_FILE_SIZE = 5 * 1024 * 1024;

    // ===== Drag & Drop =====
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZoneEdit.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZoneEdit.addEventListener(eventName, () => dropZoneEdit.classList.add('dragover'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZoneEdit.addEventListener(eventName, () => dropZoneEdit.classList.remove('dragover'), false);
    });

    dropZoneEdit.addEventListener('drop', (e) => {
        const droppedFiles = Array.from(e.dataTransfer.files || []);
        handleNewFiles(droppedFiles);
    });

    newImagesInput.addEventListener('change', function() {
        handleNewFiles(Array.from(this.files || []));
    });

    function handleNewFiles(files) {
        const validFiles = [];
        const errors = [];

        files.forEach((file) => {
            if (!file.type.startsWith('image/')) {
                errors.push(`${file.name}: n'est pas une image`);
                return;
            }
            if (file.size > MAX_FILE_SIZE) {
                errors.push(`${file.name}: dépasse 5MB`);
                return;
            }
            validFiles.push(file);
        });

        if (errors.length > 0) {
            showToast(errors.join('\n'), 'error');
            return;
        }

        validFiles.forEach(file => {
            selectedNewFiles.items.add(file);
        });

        newImagesInput.files = selectedNewFiles.files;
        updateNewImagesPreview();
    }

    function updateNewImagesPreview() {
        newImagesPreview.innerHTML = '';
        const files = Array.from(selectedNewFiles.files || []);

        if (files.length > 0) {
            const grid = document.createElement('div');
            grid.className = 'images-grid mt-3';

            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const item = document.createElement('div');
                    item.className = 'image-item';
                    item.innerHTML = `
                        <img src="${e.target.result}" alt="${file.name}">
                        <div class="image-overlay">
                            <button type="button" class="image-btn delete" onclick="removeNewImage(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="image-info">${file.name}</div>
                    `;
                    grid.appendChild(item);
                };
                reader.readAsDataURL(file);
            });

            newImagesPreview.appendChild(grid);
        }
    }

    function removeNewImage(index) {
        const dt = new DataTransfer();
        const files = Array.from(selectedNewFiles.files || []);

        files.forEach((file, i) => {
            if (i !== index) dt.items.add(file);
        });

        selectedNewFiles = dt;
        newImagesInput.files = dt.files;
        updateNewImagesPreview();
        showToast('Image supprimée', 'warning');
    }

    // ===== Delete Existing Image =====
    function deleteImage(imageId) {
        imageToDelete = imageId;
        new bootstrap.Modal(document.getElementById('deleteImageModal')).show();
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
        if (!imageToDelete) return;

        try {
            const response = await fetch(`/medias/${imageToDelete}/delete`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                const item = document.querySelector(`[data-id="${imageToDelete}"]`);
                if (item) {
                    item.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => item.remove(), 300);
                }

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'images_to_delete[]';
                hiddenInput.value = imageToDelete;
                imagesToDeleteContainer.appendChild(hiddenInput);

                bootstrap.Modal.getInstance(document.getElementById('deleteImageModal')).hide();
                imageToDelete = null;

                showToast('Image supprimée avec succès', 'success');
            } else {
                showToast('Erreur lors de la suppression', 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            showToast('Une erreur est survenue', 'error');
        }
    });

    // ===== Toast Notification =====
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideInRight 0.3s ease reverse';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // ===== Initialize =====
    console.log('✏️ Vue modification média initialisée');
</script>

@endsection