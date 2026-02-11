@extends('layouts.admin')

@section('title', 'Gestion des Médias')

@section('content')
<style>
    :root {
        --snam-vert: #009A44;
        --snam-orange: #FF8200;
        --snam-rouge: #E74C3C;
    }

    /* ===== Upload Zone ===== */
    .upload-zone {
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        padding: 50px 30px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        min-height: 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .upload-zone:hover {
        border-color: var(--snam-vert);
        background: rgba(0, 154, 68, 0.03);
        transform: translateY(-2px);
    }

    .upload-zone.dragover {
        border-color: var(--snam-orange);
        background: rgba(255, 130, 0, 0.08);
        box-shadow: 0 0 0 3px rgba(255, 130, 0, 0.1);
    }

    .upload-zone i {
        font-size: 3.5rem;
        color: #999;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .upload-zone.dragover i {
        color: var(--snam-orange);
        transform: scale(1.1);
    }

    .upload-zone h5 {
        color: #333;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .upload-zone p {
        color: #666;
        font-size: 0.95rem;
        margin: 0;
    }

    .upload-info {
        font-size: 0.85rem;
        color: #999;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e0e0e0;
    }

    /* ===== Preview Container ===== */
    .preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding: 2rem;
        background: #fafbfc;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
    }

    .preview-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 10px;
        overflow: hidden;
        background: white;
        border: 2px solid #e0e0e0;
        transition: all 0.3s ease;
        animation: slideIn 0.3s ease forwards;
    }

    .preview-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        border-color: var(--snam-vert);
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-overlay {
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

    .preview-item:hover .preview-overlay {
        opacity: 1;
    }

    .preview-btn {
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
    }

    .preview-btn.delete {
        background: var(--snam-rouge);
        color: white;
    }

    .preview-btn.delete:hover {
        background: #c0392b;
        transform: scale(1.1);
    }

    .preview-btn.move {
        background: var(--snam-vert);
        color: white;
    }

    .preview-btn.move:hover {
        background: #007a35;
        transform: scale(1.1);
    }

    .preview-info {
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

    /* ===== Empty State ===== */
    .preview-empty {
        grid-column: 1 / -1;
        padding: 3rem;
        text-align: center;
        color: #999;
        font-size: 0.95rem;
    }

    .preview-empty i {
        font-size: 2.5rem;
        color: #ddd;
        margin-bottom: 1rem;
    }

    /* ===== Progress Bar ===== */
    .upload-progress {
        display: none;
        margin-top: 2rem;
    }

    .upload-progress.active {
        display: block;
    }

    .progress-item {
        margin-bottom: 1.5rem;
        animation: slideIn 0.3s ease;
    }

    .progress-filename {
        font-size: 0.9rem;
        font-weight: 500;
        color: #333;
        margin-bottom: 0.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .progress-bar {
        height: 6px;
        border-radius: 10px;
        background: #e0e0e0;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--snam-vert), var(--snam-orange));
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    /* ===== Cards ===== */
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

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .upload-zone {
            padding: 30px 20px;
            min-height: 150px;
        }

        .upload-zone i {
            font-size: 2.5rem;
        }

        .preview-container {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 1rem;
            padding: 1.5rem;
        }

        .preview-item {
            border-radius: 8px;
        }
    }

    @media (max-width: 480px) {
        .preview-container {
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 0.75rem;
            padding: 1rem;
        }
    }

    /* ===== Toast Notification ===== */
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
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h3 class="fw-bold text-dark">
                <i class="fas fa-images text-success me-2"></i>Médiathèque
            </h3>
            <p class="text-muted">Enregistrez de nouvelles photos pour la galerie ou les actualités.</p>
        </div>
    </div>

    @include('layouts.message')

    <!-- Form Card -->
    <div class="card shadow-sm border-0 card-custom">
        <div class="card-body p-4">
            <form action="{{ route('medias.store') }}" method="POST" enctype="multipart/form-data" id="mediaForm">
                @csrf

                <div class="row g-4">
                    <!-- Titre -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fas fa-heading"></i>Titre de l'album / Média
                        </label>
                        <input 
                            type="text" 
                            name="titre" 
                            class="form-control form-control-lg border-2 @error('titre') is-invalid @enderror" 
                            placeholder="Ex: Cérémonie de remise..." 
                            value="{{ old('titre') }}"
                            required>
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>Catégorie
                        </label>
                        <select name="type" class="form-select form-select-lg border-2 @error('type') is-invalid @enderror" required>
                            <option value="">-- Sélectionner une catégorie --</option>
                            <option value="galerie" @selected(old('type') === 'galerie')>
                                <i class="bi bi-images"></i> Galerie Photos
                            </option>
                            <option value="evenement" @selected(old('type') === 'evenement')>
                                <i class="bi bi-calendar-event"></i> Événement
                            </option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fas fa-calendar"></i>Date de l'événement
                        </label>
                        <input 
                            type="date" 
                            name="date" 
                            class="form-control form-control-lg border-2 @error('date') is-invalid @enderror" 
                            value="{{ old('date', date('Y-m-d')) }}"
                            required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload Zone -->
                    <div class="col-md-12">
                        <label class="form-label">
                            <i class="fas fa-cloud-upload-alt"></i>Fichiers médias (Multi-sélection)
                        </label>
                        <div class="upload-zone" id="dropZone">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <h5>Glissez-déposez vos images ici</h5>
                            <p>ou <span class="text-success fw-bold">parcourez vos fichiers</span></p>
                            <div class="upload-info">
                                <small>Formats acceptés: JPG, PNG, JPEG, WebP • Taille max: 5MB par image • Max 50 images</small>
                            </div>
                            <input 
                                type="file" 
                                id="imageInput" 
                                name="images[]" 
                                class="d-none" 
                                accept="image/*" 
                                multiple>
                        </div>
                        @error('images')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @error('images.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Progress Bar -->
                    <div class="col-md-12">
                        <div class="upload-progress" id="uploadProgress">
                            <div id="progressContainer"></div>
                        </div>
                    </div>

                    <!-- Preview Container -->
                    <div class="col-md-12">
                        <div class="preview-container" id="previewContainer">
                            <div class="preview-empty">
                                <i class="fas fa-images"></i>
                                <p>Aucune image sélectionnée</p>
                            </div>
                        </div>
                    </div>

                    <!-- Image Count -->
                    <div class="col-md-12">
                        <div class="alert alert-info d-none" id="imageCountAlert" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong id="imageCountText">0 image(s) sélectionnée(s)</strong>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-5 pt-4 border-top d-flex justify-content-end gap-3">
                    <a href="{{ route('medias.index') }}" class="btn btn-light px-4 fw-bold text-muted">
                        <i class="fas fa-times me-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Enregistrer le média
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressContainer = document.getElementById('progressContainer');
    const mediaForm = document.getElementById('mediaForm');
    const submitBtn = document.getElementById('submitBtn');
    const imageCountAlert = document.getElementById('imageCountAlert');

    let selectedFiles = new DataTransfer();
    const MAX_FILES = 50;
    const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB

    // ===== Drag & Drop Events =====
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.add('dragover'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'), false);
    });

    // ===== Drop Handler =====
    dropZone.addEventListener('drop', (e) => {
        const droppedFiles = Array.from(e.dataTransfer.files || []);
        handleFiles(droppedFiles);
    });

    // ===== Click Handler =====
    dropZone.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', function() {
        handleFiles(Array.from(this.files || []));
    });

    // ===== Main File Handler =====
    function handleFiles(files) {
        const validFiles = [];
        const errors = [];

        // Valider les fichiers
        files.forEach((file, index) => {
            // Vérifier le type
            if (!file.type.startsWith('image/')) {
                errors.push(`${file.name}: n'est pas une image`);
                return;
            }

            // Vérifier la taille
            if (file.size > MAX_FILE_SIZE) {
                errors.push(`${file.name}: dépasse 5MB`);
                return;
            }

            validFiles.push(file);
        });

        // Vérifier le nombre total
        if (selectedFiles.items.length + validFiles.length > MAX_FILES) {
            errors.push(`Maximum ${MAX_FILES} images autorisées`);
        }

        // Afficher les erreurs
        if (errors.length > 0) {
            showToast(errors.join('\n'), 'error');
            return;
        }

        // Ajouter les fichiers
        validFiles.forEach(file => {
            selectedFiles.items.add(file);
        });

        imageInput.files = selectedFiles.files;
        updatePreview();
    }

    // ===== Update Preview =====
    function updatePreview() {
        previewContainer.innerHTML = '';
        const files = Array.from(selectedFiles.files || []);

        if (files.length === 0) {
            previewContainer.innerHTML = `
                <div class="preview-empty">
                    <i class="fas fa-images"></i>
                    <p>Aucune image sélectionnée</p>
                </div>
            `;
            imageCountAlert.classList.add('d-none');
            return;
        }

        // Mettre à jour le compteur
        imageCountAlert.classList.remove('d-none');
        document.getElementById('imageCountText').textContent = `${files.length} image(s) sélectionnée(s)`;

        // Créer les aperçus
        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const item = document.createElement('div');
                item.className = 'preview-item';
                item.innerHTML = `
                    <img src="${e.target.result}" class="preview-img" alt="${file.name}">
                    <div class="preview-overlay">
                        <button type="button" class="preview-btn delete" onclick="removeImage(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="preview-info">
                        ${file.name}
                    </div>
                `;
                previewContainer.appendChild(item);
            };
            reader.readAsDataURL(file);
        });
    }

    // ===== Remove Image =====
    function removeImage(index) {
        const dt = new DataTransfer();
        const files = Array.from(selectedFiles.files || []);
        
        files.forEach((file, i) => {
            if (i !== index) dt.items.add(file);
        });

        selectedFiles = dt;
        imageInput.files = dt.files;
        updatePreview();
        showToast('Image supprimée', 'warning');
    }

    // ===== Form Submission =====
    mediaForm.addEventListener('submit', function(e) {
        const files = Array.from(selectedFiles.files || []);

        if (files.length === 0) {
            e.preventDefault();
            showToast('Sélectionnez au moins une image', 'error');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement en cours...';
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
    console.log('📸 Système d\'upload multi-images initialisé');
</script>

@endsection