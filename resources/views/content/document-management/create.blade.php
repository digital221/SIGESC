@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouveau Document GED')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/quill.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/quill/quill.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header moderne -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-folder-plus-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Nouveau Document GED</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Ajouter un document à la Gestion Électronique de Documents SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark fs-6">Brouillon</span>
                            <a href="{{ route('document-management.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="mdi mdi-arrow-left me-1"></i>
                                Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb breadcrumb-style1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            <i class="mdi mdi-home-outline"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('document-management.index') }}">GED & Archives</a>
                    </li>
                    <li class="breadcrumb-item active">Nouveau Document</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Formulaire principal -->
    <div class="row">
        <div class="col-12">
            <form id="documentForm" action="{{ route('document-management.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Section 1: Informations du document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-information-outline me-2 text-primary"></i>
                            Informations du document
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Détails et métadonnées du document</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="title" name="title" placeholder="Titre du document" required>
                                    <label for="title">Titre du document *</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="document_type" name="document_type" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="contract">Contrat</option>
                                        <option value="report">Rapport</option>
                                        <option value="certificate">Certificat</option>
                                        <option value="form">Formulaire</option>
                                        <option value="correspondence">Correspondance</option>
                                        <option value="procedure">Procédure</option>
                                        <option value="other">Autre</option>
                                    </select>
                                    <label for="document_type">Type de document *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="category_id" name="category_id">
                                        <option value="">Sélectionner une catégorie</option>
                                        <option value="1">Administratif</option>
                                        <option value="2">Juridique</option>
                                        <option value="3">Financier</option>
                                        <option value="4">Technique</option>
                                        <option value="5">RH</option>
                                        <option value="6">Communication</option>
                                    </select>
                                    <label for="category_id">Catégorie</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="classification_level" name="classification_level" required>
                                        <option value="">Niveau de classification</option>
                                        <option value="public">Public</option>
                                        <option value="internal">Interne</option>
                                        <option value="confidential">Confidentiel</option>
                                        <option value="secret">Secret</option>
                                    </select>
                                    <label for="classification_level">Classification *</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control" id="description" name="description" placeholder="Description du document" rows="3"></textarea>
                                    <label for="description">Description</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Téléchargement du fichier -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-cloud-upload me-2 text-success"></i>
                            Téléchargement du fichier
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Sélectionnez le fichier à ajouter à la GED</p>
                    </div>
                    <div class="card-body">
                        <div class="dropzone border-2 border-dashed rounded-3 p-4 text-center" id="uploadZone" style="border-color: #e7eef7 !important; background: #f8f9fa;">
                            <div class="mb-3">
                                <i class="mdi mdi-cloud-upload text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h6 class="text-dark mb-2">Glissez votre fichier ici</h6>
                            <p class="text-muted mb-2">ou <strong class="text-success">cliquez pour sélectionner</strong></p>
                            <input type="file" class="form-control d-none" id="fileInput" name="file" required>
                            <button type="button" class="btn btn-outline-success" onclick="document.getElementById('fileInput').click()">
                                <i class="mdi mdi-folder-outline me-2"></i>
                                Choisir un fichier
                            </button>
                            <div class="mt-3">
                                <span class="badge bg-light-primary text-primary me-2">PDF</span>
                                <span class="badge bg-light-success text-success me-2">DOC</span>
                                <span class="badge bg-light-info text-info me-2">XLS</span>
                                <span class="badge bg-light-warning text-warning">PPT</span>
                            </div>
                            <small class="text-muted d-block mt-2">Taille maximale: 10 MB</small>
                        </div>
                        
                        <!-- Prévisualisation du fichier -->
                        <div id="filePreview" class="mt-3" style="display: none;">
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i id="fileIcon" class="mdi mdi-file-outline me-3" style="font-size: 2rem;"></i>
                                <div class="flex-grow-1">
                                    <h6 id="fileName" class="alert-heading mb-1"></h6>
                                    <div class="d-flex align-items-center">
                                        <span id="fileSize" class="text-muted me-3"></span>
                                        <span id="fileType" class="badge bg-success"></span>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile()">
                                    <i class="mdi mdi-close"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Section 3: Métadonnées et classification -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-tag-outline me-2 text-warning"></i>
                            Métadonnées et classification
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Informations complémentaires et sécurité</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="language" name="language">
                                        <option value="fr" selected>Français</option>
                                        <option value="en">Anglais</option>
                                        <option value="es">Espagnol</option>
                                        <option value="ar">Arabe</option>
                                        <option value="wo">Wolof</option>
                                    </select>
                                    <label for="language">Langue du document</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="priority" name="priority">
                                        <option value="low">Faible</option>
                                        <option value="medium" selected>Moyenne</option>
                                        <option value="high">Élevée</option>
                                        <option value="urgent">Urgente</option>
                                    </select>
                                    <label for="priority">Priorité</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="department_id" name="department_id">
                                        <option value="">Sélectionner un département</option>
                                        <option value="1">Affaires Consulaires</option>
                                        <option value="2">Chancellerie</option>
                                        <option value="3">Services Économiques</option>
                                        <option value="4">Coopération</option>
                                        <option value="5">Administration</option>
                                    </select>
                                    <label for="department_id">Département</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="consular_post_id" name="consular_post_id">
                                        <option value="">Sélectionner un poste</option>
                                        <option value="1">Ambassade du Sénégal - Paris</option>
                                        <option value="2">Consulat Général - New York</option>
                                        <option value="3">Consulat - Madrid</option>
                                        <option value="4">Consulat - Rome</option>
                                    </select>
                                    <label for="consular_post_id">Poste consulaire</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="author" name="author" placeholder="Nom de l'auteur">
                                    <label for="author">Auteur</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="keywords" name="keywords" placeholder="Mots-clés séparés par des virgules">
                                    <label for="keywords">Mots-clés</label>
                                </div>
                                <div class="form-text">Ex: contrat, ambassade, visa, légalisation</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Actions et validation -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-check-circle-outline me-2 text-success"></i>
                            Validation et soumission
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Vérifiez les informations avant soumission</p>
                    </div>
                    <div class="card-body">
                        <!-- Résumé du document -->
                        <div class="alert alert-info d-flex align-items-start" role="alert">
                            <i class="mdi mdi-information-outline me-3 mt-1"></i>
                            <div>
                                <h6 class="alert-heading">Résumé du document</h6>
                                <div id="documentSummary" class="mb-0">
                                    <p class="mb-1"><strong>Titre:</strong> <span id="summaryTitle">-</span></p>
                                    <p class="mb-1"><strong>Type:</strong> <span id="summaryType">-</span></p>
                                    <p class="mb-1"><strong>Classification:</strong> <span id="summaryClassification">-</span></p>
                                    <p class="mb-0"><strong>Fichier:</strong> <span id="summaryFile">Aucun fichier sélectionné</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Options avancées -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="notify_users" name="notify_users" checked>
                                    <label class="form-check-label" for="notify_users">
                                        Notifier les utilisateurs concernés
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="auto_index" name="auto_index" checked>
                                    <label class="form-check-label" for="auto_index">
                                        Indexation automatique
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="version_control" name="version_control">
                                    <label class="form-check-label" for="version_control">
                                        Activer le contrôle de version
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="ocr_processing" name="ocr_processing">
                                    <label class="form-check-label" for="ocr_processing">
                                        Traitement OCR (reconnaissance de texte)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" class="btn btn-outline-secondary" id="saveDraft">
                                    <i class="mdi mdi-content-save-outline me-2"></i>
                                    Sauvegarder comme brouillon
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary" id="previewDocument">
                                    <i class="mdi mdi-eye-outline me-2"></i>
                                    Aperçu
                                </button>
                                <button type="submit" class="btn btn-success" id="submitDocument">
                                    <i class="mdi mdi-check me-2"></i>
                                    Ajouter le document
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

@section('page-script')
<script>
$(document).ready(function() {
    // Initialisation des composants
    initializeComponents();
    initializeFileUpload();
    initializeFormValidation();
    initializeRealTimeUpdates();
    
    function initializeComponents() {
        // Select2 pour les selects
        $('.form-select').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
        
        // Flatpickr pour les dates
        if ($('#expiry_date').length) {
            $('#expiry_date').flatpickr({
                dateFormat: 'd/m/Y',
                locale: 'fr'
            });
        }
    }
    
    function initializeFileUpload() {
        const uploadZone = $('#uploadZone');
        const fileInput = $('#fileInput');
        const filePreview = $('#filePreview');
        
        // Drag & Drop
        uploadZone.on('dragover dragenter', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('border-primary bg-light-primary');
        });
        
        uploadZone.on('dragleave dragend', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('border-primary bg-light-primary');
        });
        
        uploadZone.on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('border-primary bg-light-primary');
            
            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                handleFileSelection(files[0]);
            }
        });
        
        // Click upload
        uploadZone.on('click', function() {
            fileInput.click();
        });
        
        fileInput.on('change', function() {
            if (this.files && this.files[0]) {
                handleFileSelection(this.files[0]);
            }
        });
    }
    
    function handleFileSelection(file) {
        // Validation du fichier
        const allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif'];
        const fileExtension = file.name.split('.').pop().toLowerCase();
        const maxSize = 10 * 1024 * 1024; // 10MB
        
        if (!allowedTypes.includes(fileExtension)) {
            showAlert('error', 'Type de fichier non autorisé');
            return;
        }
        
        if (file.size > maxSize) {
            showAlert('error', 'Fichier trop volumineux (max 10MB)');
            return;
        }
        
        // Affichage de la prévisualisation
        displayFilePreview(file);
        updateDocumentSummary();
    }
    
    function displayFilePreview(file) {
        const fileIcon = getFileIcon(file.name);
        const fileSize = formatFileSize(file.size);
        const fileType = file.name.split('.').pop().toUpperCase();
        
        $('#fileIcon').attr('class', `mdi ${fileIcon} me-3`).css('font-size', '2rem');
        $('#fileName').text(file.name);
        $('#fileSize').text(fileSize);
        $('#fileType').text(fileType);
        
        $('#filePreview').show();
        $('#uploadZone').hide();
    }
    
    function getFileIcon(filename) {
        const extension = filename.split('.').pop().toLowerCase();
        const iconMap = {
            'pdf': 'mdi-file-pdf-box',
            'doc': 'mdi-file-word-box',
            'docx': 'mdi-file-word-box',
            'xls': 'mdi-file-excel-box',
            'xlsx': 'mdi-file-excel-box',
            'ppt': 'mdi-file-powerpoint-box',
            'pptx': 'mdi-file-powerpoint-box',
            'jpg': 'mdi-file-image-box',
            'jpeg': 'mdi-file-image-box',
            'png': 'mdi-file-image-box',
            'gif': 'mdi-file-image-box'
        };
        return iconMap[extension] || 'mdi-file-outline';
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    window.removeFile = function() {
        $('#fileInput').val('');
        $('#filePreview').hide();
        $('#uploadZone').show();
        updateDocumentSummary();
    }
    
    function initializeFormValidation() {
        $('#documentForm').on('submit', function(e) {
            e.preventDefault();
            
            if (validateForm()) {
                submitForm();
            }
        });
    }
    
    function validateForm() {
        let isValid = true;
        
        // Validation des champs requis
        const requiredFields = ['title', 'document_type', 'classification_level', 'file'];
        
        requiredFields.forEach(function(field) {
            const element = $(`#${field}`);
            if (!element.val() || element.val().trim() === '') {
                element.addClass('is-invalid');
                isValid = false;
            } else {
                element.removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            showAlert('error', 'Veuillez remplir tous les champs obligatoires');
        }
        
        return isValid;
    }
    
    function submitForm() {
        const formData = new FormData($('#documentForm')[0]);
        
        // Affichage du loader
        $('#submitDocument').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-2"></i>Traitement...');
        
        $.ajax({
            url: $('#documentForm').attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                showAlert('success', 'Document ajouté avec succès!');
                setTimeout(() => {
                    window.location.href = '{{ route("document-management.index") }}';
                }, 2000);
            },
            error: function(xhr) {
                let message = 'Erreur lors de l\'ajout du document';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showAlert('error', message);
                $('#submitDocument').prop('disabled', false).html('<i class="mdi mdi-check me-2"></i>Ajouter le document');
            }
        });
    }
    
    function initializeRealTimeUpdates() {
        // Mise à jour en temps réel du résumé
        $('#title, #document_type, #classification_level').on('change keyup', function() {
            updateDocumentSummary();
        });
    }
    
    function updateDocumentSummary() {
        const title = $('#title').val() || '-';
        const type = $('#document_type option:selected').text() || '-';
        const classification = $('#classification_level option:selected').text() || '-';
        const fileName = $('#fileName').text() || 'Aucun fichier sélectionné';
        
        $('#summaryTitle').text(title);
        $('#summaryType').text(type);
        $('#summaryClassification').text(classification);
        $('#summaryFile').text(fileName);
    }
    
    // Actions des boutons
    $('#saveDraft').on('click', function() {
        $('<input>').attr({
            type: 'hidden',
            name: 'status',
            value: 'draft'
        }).appendTo('#documentForm');
        
        $('#documentForm').submit();
    });
    
    $('#previewDocument').on('click', function() {
        // Logique de prévisualisation
        showAlert('info', 'Fonctionnalité de prévisualisation en développement');
    });
    
    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 
                          type === 'warning' ? 'alert-warning' : 'alert-info';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="mdi mdi-${type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'information'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('.container-xxl').prepend(alertHtml);
        
        // Auto-dismiss après 5 secondes
        setTimeout(() => {
            $('.alert').alert('close');
        }, 5000);
    }
});
</script>
@endsection
</div>
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
@endsection

@section('page-script')
<script>
let currentStep = 1;
let quillEditor;
let selectedFile = null;

$(document).ready(function() {
    // Initialiser les composants
    initializeComponents();
    setupEventListeners();
});

function initializeComponents() {
    // Select2
    $('.form-select').select2({
        theme: 'bootstrap-5'
    });

    // Flatpickr pour les dates
    $('#expiry_date').flatpickr({
        dateFormat: 'Y-m-d',
        locale: 'fr'
    });

    // Quill Editor
    quillEditor = new Quill('#descriptionEditor', {
        theme: 'snow',
        placeholder: 'Décrivez le document...'
    });
}

function setupEventListeners() {
    // Upload de fichier
    $('#fileInput').on('change', handleFileSelect);
    $('#uploadZone').on('click', () => $('#fileInput').click());
    
    // Drag & Drop
    $('#uploadZone').on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });
    
    $('#uploadZone').on('dragleave', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
    });
    
    $('#uploadZone').on('drop', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });

    // Navigation entre étapes
    $('#nextStep1').on('click', () => goToStep(2));
    $('#nextStep2').on('click', () => goToStep(3));
    $('#nextStep3').on('click', () => goToStep(4));
    $('#prevStep2').on('click', () => goToStep(1));
    $('#prevStep3').on('click', () => goToStep(2));
    $('#prevStep4').on('click', () => goToStep(3));

    // Soumission du formulaire
    $('#documentForm').on('submit', handleFormSubmit);
}

function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) {
        handleFile(file);
    }
}

function handleFile(file) {
    // Validation du fichier
    const allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif'];
    const fileExtension = file.name.split('.').pop().toLowerCase();
    const maxSize = 10 * 1024 * 1024; // 10MB

    if (!allowedTypes.includes(fileExtension)) {
        alert('Type de fichier non autorisé. Veuillez sélectionner un fichier valide.');
        return;
    }

    if (file.size > maxSize) {
        alert('Le fichier est trop volumineux. Taille maximale: 10MB.');
        return;
    }

    selectedFile = file;
    displayFilePreview(file);
    $('#nextStep1').prop('disabled', false);
}

function displayFilePreview(file) {
    const fileName = file.name;
    const fileSize = formatFileSize(file.size);
    const fileExtension = fileName.split('.').pop().toLowerCase();
    
    // Icône selon le type de fichier
    const iconClass = getFileIcon(fileExtension);
    
    $('#fileName').text(fileName);
    $('#fileSize').text(fileSize);
    $('#fileType').text(fileExtension.toUpperCase());
    $('#fileIcon').attr('class', `mdi ${iconClass} mdi-36px`);
    
    $('#uploadZone').hide();
    $('#filePreview').show();
}

function getFileIcon(extension) {
    const icons = {
        'pdf': 'mdi-file-pdf-box text-danger',
        'doc': 'mdi-file-word-box text-primary',
        'docx': 'mdi-file-word-box text-primary',
        'xls': 'mdi-file-excel-box text-success',
        'xlsx': 'mdi-file-excel-box text-success',
        'ppt': 'mdi-file-powerpoint-box text-warning',
        'pptx': 'mdi-file-powerpoint-box text-warning',
        'jpg': 'mdi-file-image-outline text-info',
        'jpeg': 'mdi-file-image-outline text-info',
        'png': 'mdi-file-image-outline text-info',
        'gif': 'mdi-file-image-outline text-info'
    };
    return icons[extension] || 'mdi-file-document-outline text-secondary';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function removeFile() {
    selectedFile = null;
    $('#fileInput').val('');
    $('#filePreview').hide();
    $('#uploadZone').show();
    $('#nextStep1').prop('disabled', true);
}

function goToStep(step) {
    // Validation avant de passer à l'étape suivante
    if (!validateCurrentStep()) {
        return;
    }

    // Masquer toutes les étapes
    for (let i = 1; i <= 4; i++) {
        $(`#stepCard${i}`).hide();
        $(`#step${i}`).removeClass('active completed');
    }

    // Marquer les étapes précédentes comme complétées
    for (let i = 1; i < step; i++) {
        $(`#step${i}`).addClass('completed');
    }

    // Afficher l'étape actuelle
    $(`#stepCard${step}`).show();
    $(`#step${step}`).addClass('active');
    
    currentStep = step;

    // Mettre à jour la révision si on arrive à l'étape 4
    if (step === 4) {
        updateReviewInfo();
    }
}

function validateCurrentStep() {
    switch (currentStep) {
        case 1:
            return selectedFile !== null;
        case 2:
            const title = $('#title').val().trim();
            const documentType = $('#document_type').val();
            return title !== '' && documentType !== '';
        case 3:
            const classification = $('#classification_level').val();
            return classification !== '';
        default:
            return true;
    }
}

function updateReviewInfo() {
    // Informations du fichier
    if (selectedFile) {
        $('#reviewFileName').text(selectedFile.name);
        $('#reviewFileSize').text(formatFileSize(selectedFile.size));
        $('#reviewFileType').text(selectedFile.name.split('.').pop().toUpperCase());
    }

    // Informations du document
    $('#reviewTitle').text($('#title').val());
    $('#reviewDocumentType').text($('#document_type option:selected').text());
    $('#reviewClassification').text($('#classification_level option:selected').text());
}

function handleFormSubmit(e) {
    e.preventDefault();
    
    // Récupérer le contenu de l'éditeur Quill
    $('#description').val(quillEditor.root.innerHTML);
    
    // Soumettre le formulaire
    this.submit();
}
</script>
@endsection
