@extends('layouts.app')

@section('title', 'Modifier: ' . $cardTemplate->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Modifier: {{ $cardTemplate->name }}
                        </h4>
                        <div class="d-flex gap-2">
                            <a href="{{ route('card-templates.show', $cardTemplate) }}" class="btn btn-light btn-sm">
                                <i class="fas fa-eye me-1"></i>
                                Voir
                            </a>
                            <a href="{{ route('card-templates.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>
                                Liste
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>
                            Informations importantes
                        </h6>
                        <ul class="mb-0">
                            <li><strong>Taille maximum :</strong> 2MB par fichier</li>
                            <li><strong>Formats acceptés :</strong> PNG, JPG, JPEG, SVG, PDF</li>
                            <li><strong>Version :</strong> Sera incrémentée automatiquement si vous modifiez les fichiers</li>
                        </ul>
                    </div>

                    <form action="{{ route('card-templates.update', $cardTemplate) }}" method="POST" enctype="multipart/form-data" id="templateForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom du template <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $cardTemplate->name) }}" required>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="template_type" class="form-label">Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('template_type') is-invalid @enderror" 
                                            id="template_type" name="template_type" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="consular" {{ old('template_type', $cardTemplate->template_type) === 'consular' ? 'selected' : '' }}>Consulaire</option>
                                        <option value="diplomatic" {{ old('template_type', $cardTemplate->template_type) === 'diplomatic' ? 'selected' : '' }}>Diplomatique</option>
                                        <option value="service" {{ old('template_type', $cardTemplate->template_type) === 'service' ? 'selected' : '' }}>Service</option>
                                    </select>
                                    @error('template_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $cardTemplate->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Upload des fichiers -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Fichier Recto</label>
                                    
                                    @if($cardTemplate->front_template)
                                    <div class="current-file mb-3">
                                        <div class="card">
                                            <div class="card-body p-3">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>Fichier actuel:</strong>
                                                        <div class="text-muted small">{{ basename($cardTemplate->front_template) }}</div>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ Storage::url($cardTemplate->front_template) }}" 
                                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="upload-area @error('front_template') border-danger @enderror" 
                                         id="frontUploadArea" onclick="document.getElementById('front_template').click()">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-2">
                                            @if($cardTemplate->front_template)
                                            Remplacer le fichier recto
                                            @else
                                            Ajouter un fichier recto
                                            @endif
                                        </p>
                                        <small class="text-muted">PNG, JPG, JPEG, SVG, PDF - Max 2MB</small>
                                    </div>
                                    <input type="file" id="front_template" name="front_template" 
                                           class="d-none @error('front_template') is-invalid @enderror" 
                                           accept=".png,.jpg,.jpeg,.svg,.pdf">
                                    @error('front_template')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Fichier Verso</label>
                                    
                                    @if($cardTemplate->back_template)
                                    <div class="current-file mb-3">
                                        <div class="card">
                                            <div class="card-body p-3">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>Fichier actuel:</strong>
                                                        <div class="text-muted small">{{ basename($cardTemplate->back_template) }}</div>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ Storage::url($cardTemplate->back_template) }}" 
                                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="upload-area @error('back_template') border-danger @enderror" 
                                         id="backUploadArea" onclick="document.getElementById('back_template').click()">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-2">
                                            @if($cardTemplate->back_template)
                                            Remplacer le fichier verso
                                            @else
                                            Ajouter un fichier verso
                                            @endif
                                        </p>
                                        <small class="text-muted">PNG, JPG, JPEG, SVG, PDF - Max 2MB</small>
                                    </div>
                                    <input type="file" id="back_template" name="back_template" 
                                           class="d-none @error('back_template') is-invalid @enderror" 
                                           accept=".png,.jpg,.jpeg,.svg,.pdf">
                                    @error('back_template')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Options -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="version" class="form-label">Version</label>
                                    <input type="text" class="form-control @error('version') is-invalid @enderror" 
                                           id="version" name="version" value="{{ old('version', $cardTemplate->version) }}">
                                    @error('version')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', $cardTemplate->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Template actif
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('card-templates.show', $cardTemplate) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-warning" id="submitBtn">
                                <i class="fas fa-save me-1"></i>
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB

document.addEventListener('DOMContentLoaded', function() {
    setupFileUpload('front');
    setupFileUpload('back');
});

function setupFileUpload(side) {
    const fileInput = document.getElementById(`${side}_template`);
    const uploadArea = document.getElementById(`${side}UploadArea`);

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0], side);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0], side);
        }
    });
}

function handleFileSelect(file, side) {
    if (file.size > MAX_FILE_SIZE) {
        alert('La taille du fichier ne doit pas dépasser 2MB');
        return;
    }
    
    const uploadArea = document.getElementById(`${side}UploadArea`);
    uploadArea.innerHTML = `
        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
        <p class="mb-2">${file.name}</p>
        <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
    `;
}
</script>
@endpush

@push('styles')
<style>
.upload-area {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s ease;
    background: #f8f9fa;
    cursor: pointer;
}

.upload-area:hover, .upload-area.dragover {
    border-color: #0d6efd;
    background: #e7f1ff;
}

.card {
    border: none;
    border-radius: 10px;
}
</style>
@endpush
