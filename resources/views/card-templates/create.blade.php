@extends('layouts.app')

@section('title', 'Créer un Template')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-plus me-2"></i>
                            Créer un Template de Carte
                        </h4>
                        <a href="{{ route('card-templates.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>
                            Retour à la liste
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Informations sur les limites -->
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>
                            Informations importantes
                        </h6>
                        <ul class="mb-0">
                            <li><strong>Taille maximum :</strong> 2MB par fichier</li>
                            <li><strong>Formats acceptés :</strong> PNG, JPG, JPEG, SVG, PDF</li>
                            <li><strong>Résolution recommandée :</strong> 300 DPI minimum</li>
                            <li><strong>Dimensions :</strong> 85.6 × 53.98 mm (format carte de crédit)</li>
                        </ul>
                    </div>

                    <form action="{{ route('card-templates.store') }}" method="POST" enctype="multipart/form-data" id="templateForm">
                        @csrf
                        
                        <!-- Informations de base -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom du template <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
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
                                        <option value="consular" {{ old('template_type') === 'consular' ? 'selected' : '' }}>Consulaire</option>
                                        <option value="diplomatic" {{ old('template_type') === 'diplomatic' ? 'selected' : '' }}>Diplomatique</option>
                                        <option value="service" {{ old('template_type') === 'service' ? 'selected' : '' }}>Service</option>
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
                                      id="description" name="description" rows="3" 
                                      placeholder="Description du template...">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Upload des fichiers -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Fichier Recto</label>
                                    <div class="upload-area @error('front_template') border-danger @enderror" 
                                         id="frontUploadArea" onclick="document.getElementById('front_template').click()">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-2">Glissez-déposez votre fichier ici ou cliquez pour parcourir</p>
                                        <small class="text-muted">PNG, JPG, JPEG, SVG, PDF - Max 2MB</small>
                                    </div>
                                    <input type="file" id="front_template" name="front_template" 
                                           class="d-none @error('front_template') is-invalid @enderror" 
                                           accept=".png,.jpg,.jpeg,.svg,.pdf">
                                    @error('front_template')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div id="frontFileInfo" class="file-info d-none">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong id="frontFileName"></strong>
                                                <div class="file-size" id="frontFileSize"></div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile('front')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Fichier Verso</label>
                                    <div class="upload-area @error('back_template') border-danger @enderror" 
                                         id="backUploadArea" onclick="document.getElementById('back_template').click()">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-2">Glissez-déposez votre fichier ici ou cliquez pour parcourir</p>
                                        <small class="text-muted">PNG, JPG, JPEG, SVG, PDF - Max 2MB</small>
                                    </div>
                                    <input type="file" id="back_template" name="back_template" 
                                           class="d-none @error('back_template') is-invalid @enderror" 
                                           accept=".png,.jpg,.jpeg,.svg,.pdf">
                                    @error('back_template')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div id="backFileInfo" class="file-info d-none">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong id="backFileName"></strong>
                                                <div class="file-size" id="backFileSize"></div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile('back')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Configuration avancée -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-cogs me-2"></i>
                                    Configuration avancée (optionnel)
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="dimensions" class="form-label">Dimensions (JSON)</label>
                                            <textarea class="form-control @error('dimensions') is-invalid @enderror" 
                                                      id="dimensions" name="dimensions" rows="3" 
                                                      placeholder='{"width": 85.6, "height": 53.98, "dpi": 300}'>{{ old('dimensions') }}</textarea>
                                            @error('dimensions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="colors" class="form-label">Couleurs (JSON)</label>
                                            <textarea class="form-control @error('colors') is-invalid @enderror" 
                                                      id="colors" name="colors" rows="3" 
                                                      placeholder='{"primary": "#1e3a8a", "secondary": "#dc2626"}'>{{ old('colors') }}</textarea>
                                            @error('colors')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="fonts" class="form-label">Polices (JSON)</label>
                                            <textarea class="form-control @error('fonts') is-invalid @enderror" 
                                                      id="fonts" name="fonts" rows="3" 
                                                      placeholder='{"primary": {"family": "Inter", "weight": "600"}}'>{{ old('fonts') }}</textarea>
                                            @error('fonts')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="styles" class="form-label">Styles CSS (JSON)</label>
                                            <textarea class="form-control @error('styles') is-invalid @enderror" 
                                                      id="styles" name="styles" rows="3" 
                                                      placeholder='{"border-radius": "8px", "box-shadow": "0 2px 4px rgba(0,0,0,0.1)"}'>{{ old('styles') }}</textarea>
                                            @error('styles')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="security_features" class="form-label">Fonctionnalités de sécurité (JSON)</label>
                                            <textarea class="form-control @error('security_features') is-invalid @enderror" 
                                                      id="security_features" name="security_features" rows="3" 
                                                      placeholder='{"watermark": true, "hologram": false}'>{{ old('security_features') }}</textarea>
                                            @error('security_features')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Options -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="version" class="form-label">Version</label>
                                    <input type="text" class="form-control @error('version') is-invalid @enderror" 
                                           id="version" name="version" value="{{ old('version', '1.0') }}" 
                                           placeholder="1.0">
                                    @error('version')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Template actif
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('card-templates.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                Annuler
                            </a>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary" onclick="previewTemplate()">
                                    <i class="fas fa-eye me-1"></i>
                                    Aperçu
                                </button>
                                <button type="submit" class="btn btn-success" id="submitBtn">
                                    <i class="fas fa-save me-1"></i>
                                    Créer le template
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aperçu du template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Contenu de l'aperçu -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Configuration
const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB
const ALLOWED_TYPES = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml', 'application/pdf'];

document.addEventListener('DOMContentLoaded', function() {
    setupFileUpload('front');
    setupFileUpload('back');
    setupFormValidation();
    setupJSONValidation();
});

function setupFileUpload(side) {
    const fileInput = document.getElementById(`${side}_template`);
    const uploadArea = document.getElementById(`${side}UploadArea`);
    const fileInfo = document.getElementById(`${side}FileInfo`);

    // Drag & Drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0], side);
        }
    });

    // Sélection de fichier
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0], side);
        }
    });
}

function handleFileSelect(file, side) {
    // Validation du type
    if (!ALLOWED_TYPES.includes(file.type)) {
        showAlert('danger', `Format non supporté: ${file.type}. Formats acceptés: PNG, JPG, JPEG, SVG, PDF`);
        return;
    }

    // Validation de la taille
    const sizeInMB = file.size / (1024 * 1024);
    const isValidSize = file.size <= MAX_FILE_SIZE;

    // Afficher les informations du fichier
    const fileName = document.getElementById(`${side}FileName`);
    const fileSize = document.getElementById(`${side}FileSize`);
    const fileInfo = document.getElementById(`${side}FileInfo`);
    const uploadArea = document.getElementById(`${side}UploadArea`);

    fileName.textContent = file.name;
    fileSize.textContent = `${sizeInMB.toFixed(2)} MB`;
    fileSize.className = `file-size ${isValidSize ? 'size-ok' : 'size-warning'}`;

    if (!isValidSize) {
        fileSize.textContent += ' - TROP GROS!';
        showAlert('danger', `La taille du fichier ${side} ne doit pas dépasser 2MB. Taille actuelle: ${sizeInMB.toFixed(2)} MB`);
        return;
    }

    // Mettre à jour le fichier dans l'input
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    document.getElementById(`${side}_template`).files = dataTransfer.files;

    fileInfo.classList.remove('d-none');
    uploadArea.style.display = 'none';
}

function clearFile(side) {
    const fileInput = document.getElementById(`${side}_template`);
    const fileInfo = document.getElementById(`${side}FileInfo`);
    const uploadArea = document.getElementById(`${side}UploadArea`);

    fileInput.value = '';
    fileInfo.classList.add('d-none');
    uploadArea.style.display = 'block';
}

function setupFormValidation() {
    const form = document.getElementById('templateForm');
    
    form.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }
        
        // Désactiver le bouton pour éviter les doubles soumissions
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Création en cours...';
    });
}

function validateForm() {
    const name = document.getElementById('name').value.trim();
    const templateType = document.getElementById('template_type').value;

    if (!name) {
        showAlert('danger', 'Le nom du template est obligatoire');
        document.getElementById('name').focus();
        return false;
    }

    if (!templateType) {
        showAlert('danger', 'Le type de template est obligatoire');
        document.getElementById('template_type').focus();
        return false;
    }

    return true;
}

function setupJSONValidation() {
    const jsonFields = ['dimensions', 'colors', 'fonts', 'styles', 'security_features'];
    
    jsonFields.forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field) {
            field.addEventListener('blur', function() {
                validateJSON(this);
            });
        }
    });
}

function validateJSON(field) {
    if (!field.value.trim()) return;
    
    try {
        JSON.parse(field.value);
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
    } catch (e) {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
        
        // Créer ou mettre à jour le message d'erreur
        let feedback = field.parentNode.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            field.parentNode.appendChild(feedback);
        }
        feedback.textContent = 'JSON invalide: ' + e.message;
    }
}

function previewTemplate() {
    const formData = new FormData(document.getElementById('templateForm'));
    const previewContent = document.getElementById('previewContent');
    
    // Générer l'aperçu
    let preview = '<div class="row">';
    
    // Informations de base
    preview += '<div class="col-md-6">';
    preview += '<h6>Informations de base</h6>';
    preview += '<table class="table table-sm">';
    preview += `<tr><td><strong>Nom:</strong></td><td>${formData.get('name') || 'Non défini'}</td></tr>`;
    preview += `<tr><td><strong>Type:</strong></td><td>${formData.get('template_type') || 'Non défini'}</td></tr>`;
    preview += `<tr><td><strong>Version:</strong></td><td>${formData.get('version') || '1.0'}</td></tr>`;
    preview += `<tr><td><strong>Actif:</strong></td><td>${formData.get('is_active') ? 'Oui' : 'Non'}</td></tr>`;
    preview += '</table>';
    preview += '</div>';
    
    // Fichiers
    preview += '<div class="col-md-6">';
    preview += '<h6>Fichiers</h6>';
    preview += '<table class="table table-sm">';
    
    const frontFile = formData.get('front_template');
    const backFile = formData.get('back_template');
    
    if (frontFile && frontFile.size > 0) {
        preview += `<tr><td><strong>Recto:</strong></td><td>${frontFile.name} (${(frontFile.size / 1024 / 1024).toFixed(2)} MB)</td></tr>`;
    } else {
        preview += '<tr><td><strong>Recto:</strong></td><td>Aucun fichier</td></tr>';
    }
    
    if (backFile && backFile.size > 0) {
        preview += `<tr><td><strong>Verso:</strong></td><td>${backFile.name} (${(backFile.size / 1024 / 1024).toFixed(2)} MB)</td></tr>`;
    } else {
        preview += '<tr><td><strong>Verso:</strong></td><td>Aucun fichier</td></tr>';
    }
    
    preview += '</table>';
    preview += '</div>';
    preview += '</div>';
    
    // Description
    if (formData.get('description')) {
        preview += `<div class="mt-3"><h6>Description</h6><p>${formData.get('description')}</p></div>`;
    }
    
    previewContent.innerHTML = preview;
    
    // Afficher le modal
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    modal.show();
}

function showAlert(type, message) {
    const alertContainer = document.createElement('div');
    alertContainer.className = `alert alert-${type} alert-dismissible fade show`;
    alertContainer.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insérer l'alerte au début du formulaire
    const form = document.getElementById('templateForm');
    form.insertBefore(alertContainer, form.firstChild);
    
    // Faire défiler vers le haut
    window.scrollTo({ top: 0, behavior: 'smooth' });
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

.upload-area:hover {
    border-color: #0d6efd;
    background: #e7f1ff;
}

.upload-area.dragover {
    border-color: #0d6efd;
    background: #e7f1ff;
    transform: scale(1.02);
}

.file-info {
    background: #e9ecef;
    border-radius: 6px;
    padding: 0.75rem;
    margin-top: 0.5rem;
}

.file-size {
    font-size: 0.875rem;
    color: #6c757d;
}

.size-warning {
    color: #dc3545;
    font-weight: bold;
}

.size-ok {
    color: #198754;
}

.card {
    border: none;
    border-radius: 10px;
}

.form-control:focus, .form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.btn {
    border-radius: 6px;
}

.alert {
    border-radius: 8px;
    border: none;
}

textarea {
    resize: vertical;
}

.is-valid {
    border-color: #198754;
}

.is-invalid {
    border-color: #dc3545;
}
</style>
@endpush
