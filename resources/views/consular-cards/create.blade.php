@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Carte Consulaire')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/signature-pad/signature-pad.css')}}" />
    <style>
        .auto-save-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
        .conditional-field {
            display: none;
            animation: fadeIn 0.3s ease-in;
        }
        .conditional-field.show {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .upload-zone {
            border: 2px dashed #007bff;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-zone:hover {
            border-color: #0056b3;
            background-color: #f8f9fa;
        }
        .upload-zone.dragover {
            border-color: #28a745;
            background-color: #d4edda;
        }
        .file-preview {
            max-width: 100px;
            max-height: 100px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .progress-indicator {
            background: linear-gradient(90deg, #28a745 var(--progress, 0%), #e9ecef var(--progress, 0%));
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        .calculation-result {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .field-help {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        .signature-pad {
            border: 2px dashed #ddd;
            border-radius: 8px;
            cursor: crosshair;
        }
        .smart-search {
            position: relative;
        }
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
@endsection

@section('content')
    <!-- Auto-save Indicator -->
    <div id="autoSaveIndicator" class="auto-save-indicator" style="display: none;">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle me-1"></i>
            <span id="autoSaveText">Sauvegarde automatique...</span>
        </div>
    </div>

    <!-- Enhanced Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">🚀 Nouvelle Carte Consulaire - Mode Avancé</h4>
                            <p class="text-muted mb-0">Formulaire intelligent avec recherche avancée et sauvegarde automatique</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-info" id="toggleHelp" title="Aide contextuelle (F1)">
                                <i class="mdi mdi-help-circle me-1"></i>Aide
                            </button>
                            <button type="button" class="btn btn-outline-warning" id="autoSaveToggle" title="Sauvegarde automatique">
                                <i class="mdi mdi-content-save me-1"></i>Auto-save: ON
                            </button>
                            <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <a href="{{ route('citizens.create') }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-account-plus me-1"></i>Nouveau Citoyen
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-2">
                    <!-- Progress Indicator -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">Progression du formulaire</small>
                        <small class="text-muted"><span id="progressPercent">0</span>% complété</small>
                    </div>
                    <div class="progress-indicator" id="formProgress" style="--progress: 0%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-credit-card-plus me-2"></i>Informations de la carte
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('consular-cards.store') }}" id="createCardForm">
                        @csrf

                        <div class="row g-3">
                            <!-- Citizen Search Section -->
                            <div class="col-12">
                                <div class="card border">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-account-search me-2"></i>Recherche de Citoyen
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Search Input -->
                                        <div class="form-floating form-floating-outline mb-3">
                                            <input type="text" id="citizen_search" class="form-control"
                                                placeholder="Rechercher par nom, téléphone, passeport, ou CIN..."
                                                autocomplete="off" />
                                            <label for="citizen_search">Rechercher un citoyen</label>
                                        </div>

                                        <!-- Search Help Text -->
                                        <div class="form-text mb-3">
                                            <i class="mdi mdi-information-outline me-1"></i>
                                            Tapez le nom, prénom, téléphone, numéro de passeport ou CIN pour rechercher
                                        </div>

                                        <!-- Search Results -->
                                        <div id="search_results" style="display: none;">
                                            <h6 class="text-muted mb-2">Résultats de recherche :</h6>
                                            <div id="search_results_content"></div>
                                        </div>

                                        <!-- Selected Citizen -->
                                        <div id="selected_citizen" style="display: none;">
                                            <h6 class="text-success mb-2">
                                                <i class="mdi mdi-check-circle me-1"></i>Citoyen sélectionné :
                                            </h6>
                                            <div id="selected_citizen_content"></div>
                                        </div>

                                        <!-- Hidden Input for Selected Citizen -->
                                        <input type="hidden" id="citizen_id" name="citizen_id"
                                            value="{{ old('citizen_id') }}" />
                                        @error('citizen_id')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Documents Required -->
                            <div class="col-12 mt-4">
                                <div class="card border">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-file-document-multiple me-2"></i>Documents Requis
                                        </h6>
                                        <div class="badge bg-info">Étape 2/4</div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Upload Zone -->
                                        <div class="upload-zone" id="documentUploadZone">
                                            <div class="text-center">
                                                <i class="mdi mdi-cloud-upload" style="font-size: 3rem; color: #007bff;"></i>
                                                <h5 class="mt-3">Glissez-déposez vos documents ici</h5>
                                                <p class="text-muted">ou cliquez pour sélectionner les fichiers</p>
                                                <button type="button" class="btn btn-primary" id="selectFilesBtn">
                                                    <i class="mdi mdi-plus me-1"></i>Sélectionner les fichiers
                                                </button>
                                                <input type="file" id="documentFiles" name="documents[]" multiple 
                                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;">
                                            </div>
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <i class="mdi mdi-information-outline me-1"></i>
                                                    Formats acceptés : PDF, JPG, PNG, DOC, DOCX (max 5MB par fichier)
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- Required Documents Checklist -->
                                        <div class="mt-4">
                                            <h6 class="mb-3">📋 Documents obligatoires :</h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" id="doc_passport">
                                                        <label class="form-check-label" for="doc_passport">
                                                            🛂 Copie du passeport (toutes les pages)
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" id="doc_photo">
                                                        <label class="form-check-label" for="doc_photo">
                                                            📸 Photo d'identité récente (format consulaire)
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" id="doc_birth">
                                                        <label class="form-check-label" for="doc_birth">
                                                            📜 Acte de naissance (copie intégrale)
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" id="doc_residence">
                                                        <label class="form-check-label" for="doc_residence">
                                                            🏠 Justificatif de domicile
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" id="doc_nationality">
                                                        <label class="form-check-label" for="doc_nationality">
                                                            🇫🇷 Certificat de nationalité
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" id="doc_application">
                                                        <label class="form-check-label" for="doc_application">
                                                            📝 Formulaire de demande signé
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Uploaded Files Preview -->
                                        <div id="uploadedFiles" class="mt-4" style="display: none;">
                                            <h6 class="mb-3">📁 Fichiers téléchargés :</h6>
                                            <div id="filesList" class="row">
                                                <!-- Files will be displayed here -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Duplicate Check Alert -->
                            <div class="col-12">
                                <div id="duplicate_alert" class="alert alert-warning" style="display: none;">
                                    <div class="d-flex align-items-start">
                                        <i class="mdi mdi-alert-circle me-2 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <strong>Attention - Cartes existantes détectées !</strong>
                                            <div id="duplicate_details" class="mt-2"></div>
                                            <div class="mt-3">
                                                <button type="button" class="btn btn-sm btn-outline-warning"
                                                    id="view_existing_cards">
                                                    <i class="mdi mdi-eye me-1"></i>Voir les cartes existantes
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success ms-2"
                                                    id="continue_anyway">
                                                    <i class="mdi mdi-check me-1"></i>Continuer quand même
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Validity Information (Read-only) -->
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="validity_info" name="validity_info" class="form-control"
                                        value="Calculée automatiquement" readonly />
                                    <label for="validity_info">Durée de validité</label>
                                </div>
                                <div class="form-text" id="validity_details">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    <span id="validity_text">Durée configurée dans les paramètres système</span>
                                </div>
                            </div>

                            <!-- Card Type (Hidden, always standard) -->
                            <input type="hidden" id="card_type" name="card_type" value="standard" />

                            <!-- Notes -->
                            <div class="col-12">
                                <div class="card border">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-note-text-outline me-2"></i>Notes et Commentaires
                                        </h6>
                                        <div class="badge bg-warning">Étape 3/4</div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-floating form-floating-outline">
                                            <textarea id="notes" name="notes"
                                                class="form-control @error('notes') is-invalid @enderror"
                                                placeholder="Notes ou commentaires"
                                                style="height: 120px;" data-validation="optional">{{ old('notes') }}</textarea>
                                            <label for="notes">Notes (optionnel)</label>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="field-help">
                                            <i class="mdi mdi-lightbulb-outline me-1"></i>
                                            Ajoutez des informations complémentaires, circonstances particulières, ou instructions spéciales
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Automatic Calculations -->
                            <div class="col-12 mt-4">
                                <div id="calculationSection" class="calculation-result">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6 class="mb-1">💰 Frais de traitement</h6>
                                                <h4 id="calculatedFee">35€</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6 class="mb-1">⏱️ Délai de traitement</h6>
                                                <h4 id="processingTime">7-10 jours</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6 class="mb-1">📅 Validité</h6>
                                                <h4 id="cardValidity">5 ans</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6 class="mb-1">🎯 Numéro généré</h6>
                                                <h4 id="cardNumber">Auto</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Electronic Signature -->
                            <div class="col-12 mt-4">
                                <div class="card border">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-draw me-2"></i>Signature Électronique
                                        </h6>
                                        <div class="badge bg-success">Étape 4/4</div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <label class="form-label">Signature du demandeur</label>
                                                <div class="signature-pad" id="signaturePad" style="width: 100%; height: 200px; border: 2px dashed #ddd; border-radius: 8px;">
                                                    <canvas id="signatureCanvas" style="width: 100%; height: 100%;"></canvas>
                                                </div>
                                                <input type="hidden" id="signatureData" name="signature_data">
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clearSignature">
                                                        <i class="mdi mdi-eraser me-1"></i>Effacer
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-info" id="saveSignature">
                                                        <i class="mdi mdi-content-save me-1"></i>Sauvegarder
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="alert alert-info">
                                                    <h6><i class="mdi mdi-information-outline me-2"></i>Instructions</h6>
                                                    <ul class="mb-0 small">
                                                        <li>Signez dans le cadre ci-contre</li>
                                                        <li>Utilisez un stylet ou votre doigt</li>
                                                        <li>La signature sera intégrée à la carte</li>
                                                        <li>Vous pouvez effacer et recommencer</li>
                                                    </ul>
                                                </div>
                                                <div id="signaturePreview" class="mt-3" style="display: none;">
                                                    <h6 class="text-success">
                                                        <i class="mdi mdi-check-circle me-1"></i>Signature enregistrée
                                                    </h6>
                                                    <img id="signatureImage" class="img-fluid border rounded" alt="Signature">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Information Card -->
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="mdi mdi-information-outline me-2"></i>
                                    <div>
                                        <strong>Information :</strong> La carte sera créée avec le statut "En attente" et
                                        devra être approuvée avant impression.
                                        Un numéro de carte unique sera automatiquement généré lors de la création.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="mt-4 d-flex justify-content-between">
                            <div>
                                <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-1"></i>Annuler
                                </a>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary" id="submit_btn" disabled>
                                    <i class="mdi mdi-check me-1"></i>Créer la carte
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Existing Cards Modal -->
    <div class="modal fade" id="existingCardsModal" tabindex="-1" aria-labelledby="existingCardsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="existingCardsModalLabel">
                        <i class="mdi mdi-credit-card-multiple me-2"></i>Cartes Existantes
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="existing_cards_content">
                    <!-- Content loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Advanced Consular Card Form Management System
            class AdvancedConsularCardForm {
                constructor() {
                    this.autoSaveEnabled = true;
                    this.autoSaveInterval = 30000; // 30 seconds
                    this.formData = {};
                    this.uploadedFiles = [];
                    this.signaturePad = null;
                    this.searchTimeout = null;
                    this.selectedCitizen = null;
                    this.duplicateCheckAllowed = false;
                    this.init();
                }

                init() {
                    this.setupEventListeners();
                    this.setupAutoSave();
                    this.setupFileUpload();
                    this.setupSignaturePad();
                    this.setupRealTimeValidation();
                    this.setupKeyboardShortcuts();
                    this.setupCitizenSearch();
                    this.updateProgress();
                }

                // Event Listeners Setup
                setupEventListeners() {
                    // Real-time form validation
                    $('input, select, textarea').on('input change', (e) => {
                        this.validateField(e.target);
                        this.updateProgress();
                    });

                    // Help toggle
                    $('#toggleHelp').on('click', () => {
                        $('.field-help').toggle();
                    });

                    // Auto-save toggle
                    $('#autoSaveToggle').on('click', () => {
                        this.toggleAutoSave();
                    });
                }

                // Citizen Search Setup
                setupCitizenSearch() {
                    $('#citizen_search').on('input', (e) => {
                        const query = $(e.target).val().trim();

                        // Clear previous timeout
                        if (this.searchTimeout) {
                            clearTimeout(this.searchTimeout);
                        }

                        // Clear previous results and selection
                        $('#search_results').hide();
                        $('#selected_citizen').hide();
                        $('#duplicate_alert').hide();
                        $('#citizen_id').val('');
                        $('#submit_btn').prop('disabled', true);
                        this.selectedCitizen = null;
                        this.duplicateCheckAllowed = false;

                        if (query.length >= 2) {
                            // Show loading
                            $('#search_results_content').html(`
                                <div class="text-center py-3">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Recherche...</span>
                                    </div>
                                    <span class="ms-2">Recherche intelligente en cours...</span>
                                </div>
                            `);
                            $('#search_results').show();

                            // Debounce search
                            this.searchTimeout = setTimeout(() => {
                                this.searchCitizens(query);
                            }, 300);
                        }
                        
                        this.updateProgress();
                    });

                }

                // Search citizens with duplicate check
                searchCitizens(query) {
                    fetch(`/ajax/citizens/search?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.displaySearchResults(data.citizens);
                            } else {
                                $('#search_results_content').html(`
                                    <div class="alert alert-warning mb-0">
                                        <i class="mdi mdi-alert me-1"></i>
                                        ${data.message || 'Erreur lors de la recherche'}
                                    </div>
                                `);
                            }
                        })
                        .catch(error => {
                            console.error('Search error:', error);
                            $('#search_results_content').html(`
                                <div class="alert alert-danger mb-0">
                                    <i class="mdi mdi-alert-circle me-1"></i>
                                    Erreur lors de la recherche. Veuillez réessayer.
                                </div>
                            `);
                        });
                }

                // Auto-save functionality
                setupAutoSave() {
                    if (this.autoSaveEnabled) {
                        setInterval(() => {
                            this.autoSave();
                        }, this.autoSaveInterval);
                    }
                }

                autoSave() {
                    const formData = this.collectFormData();
                    
                    // Show auto-save indicator
                    $('#autoSaveIndicator').show();
                    $('#autoSaveText').text('Sauvegarde en cours...');

                    // Simulate auto-save (in real app, this would be an AJAX call)
                    setTimeout(() => {
                        localStorage.setItem('consular_card_form_draft', JSON.stringify(formData));
                        $('#autoSaveText').text('✓ Sauvegardé automatiquement');
                        
                        setTimeout(() => {
                            $('#autoSaveIndicator').fadeOut();
                        }, 2000);
                    }, 1000);
                }

                // File Upload System
                setupFileUpload() {
                    const uploadZone = $('#documentUploadZone');
                    const fileInput = $('#documentFiles');

                    // Click to select files
                    $('#selectFilesBtn, #documentUploadZone').on('click', () => {
                        fileInput.click();
                    });

                    // Drag and drop
                    uploadZone.on('dragover', (e) => {
                        e.preventDefault();
                        uploadZone.addClass('dragover');
                    });

                    uploadZone.on('dragleave', () => {
                        uploadZone.removeClass('dragover');
                    });

                    uploadZone.on('drop', (e) => {
                        e.preventDefault();
                        uploadZone.removeClass('dragover');
                        const files = e.originalEvent.dataTransfer.files;
                        this.handleFiles(files);
                    });

                    // File input change
                    fileInput.on('change', (e) => {
                        this.handleFiles(e.target.files);
                    });
                }

                handleFiles(files) {
                    Array.from(files).forEach(file => {
                        if (this.validateFile(file)) {
                            this.uploadedFiles.push(file);
                            this.displayFilePreview(file);
                        }
                    });
                    this.updateProgress();
                }

                validateFile(file) {
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

                    if (file.size > maxSize) {
                        alert(`Le fichier ${file.name} est trop volumineux (max 5MB)`);
                        return false;
                    }

                    if (!allowedTypes.includes(file.type)) {
                        alert(`Format de fichier non supporté: ${file.name}`);
                        return false;
                    }

                    return true;
                }

                displayFilePreview(file) {
                    $('#uploadedFiles').show();
                    const fileId = 'file_' + Date.now();
                    
                    const fileHtml = `
                        <div class="col-md-3 mb-3" id="${fileId}">
                            <div class="card">
                                <div class="card-body text-center p-2">
                                    <i class="mdi mdi-file" style="font-size: 2rem; color: #007bff;"></i>
                                    <h6 class="mt-2 mb-1" style="font-size: 0.8rem;">${file.name}</h6>
                                    <small class="text-muted">${(file.size / 1024).toFixed(1)} KB</small>
                                    <br>
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="advancedCardForm.removeFile('${fileId}')">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    $('#filesList').append(fileHtml);
                }

                removeFile(fileId) {
                    $(`#${fileId}`).remove();
                    if ($('#filesList').children().length === 0) {
                        $('#uploadedFiles').hide();
                    }
                    this.updateProgress();
                }

                // Signature Pad Setup
                setupSignaturePad() {
                    const canvas = document.getElementById('signatureCanvas');
                    if (canvas) {
                        this.signaturePad = new SignaturePad(canvas, {
                            backgroundColor: 'rgba(255, 255, 255, 0)',
                            penColor: 'rgb(0, 0, 0)'
                        });

                        // Clear signature
                        $('#clearSignature').on('click', () => {
                            this.signaturePad.clear();
                            $('#signaturePreview').hide();
                            $('#signatureData').val('');
                            this.updateProgress();
                        });

                        // Save signature
                        $('#saveSignature').on('click', () => {
                            if (!this.signaturePad.isEmpty()) {
                                const dataURL = this.signaturePad.toDataURL();
                                $('#signatureData').val(dataURL);
                                $('#signatureImage').attr('src', dataURL);
                                $('#signaturePreview').show();
                                this.updateProgress();
                            } else {
                                alert('Veuillez signer avant de sauvegarder.');
                            }
                        });
                    }
                }

                // Real-time Validation
                setupRealTimeValidation() {
                    $('input[required], select[required]').on('blur', (e) => {
                        this.validateField(e.target);
                    });
                }

                validateField(field) {
                    const $field = $(field);
                    const value = $field.val();
                    const isRequired = $field.attr('required') !== undefined;
                    
                    // Remove existing validation classes
                    $field.removeClass('is-valid is-invalid');
                    
                    if (isRequired && !value) {
                        $field.addClass('is-invalid');
                        return false;
                    } else if (value) {
                        $field.addClass('is-valid');
                        return true;
                    }
                    
                    return true;
                }

                // Progress Tracking
                updateProgress() {
                    const citizenSelected = this.selectedCitizen !== null;
                    const filesUploaded = this.uploadedFiles.length >= 3;
                    const signatureProvided = $('#signatureData').val() !== '';
                    const notesOptional = true; // Notes are optional
                    
                    let progress = 0;
                    if (citizenSelected) progress += 40;
                    if (filesUploaded) progress += 30;
                    if (signatureProvided) progress += 25;
                    if (notesOptional) progress += 5;
                    
                    $('#formProgress').css('--progress', progress + '%');
                    $('#progressPercent').text(Math.round(progress));
                    
                    // Enable/disable submit button
                    const canSubmit = citizenSelected && filesUploaded && signatureProvided;
                    $('#submit_btn').prop('disabled', !canSubmit);
                }

                // Keyboard Shortcuts
                setupKeyboardShortcuts() {
                    $(document).on('keydown', (e) => {
                        // F1 - Toggle help
                        if (e.key === 'F1') {
                            e.preventDefault();
                            $('#toggleHelp').click();
                        }
                        
                        // Ctrl+S - Manual save
                        if (e.ctrlKey && e.key === 's') {
                            e.preventDefault();
                            this.autoSave();
                        }
                    });
                }

                // Utility Methods
                collectFormData() {
                    const data = {};
                    $('#createCardForm').find('input, select, textarea').each(function() {
                        const $this = $(this);
                        data[$this.attr('name')] = $this.val();
                    });
                    return data;
                }

                toggleAutoSave() {
                    this.autoSaveEnabled = !this.autoSaveEnabled;
                    const status = this.autoSaveEnabled ? 'ON' : 'OFF';
                    $('#autoSaveToggle').html(`<i class="mdi mdi-content-save me-1"></i>Auto-save: ${status}`);
                }

                // Display search results
                displaySearchResults(citizens) {
                    if (citizens.length === 0) {
                        $('#search_results_content').html(`
                                                                            <div class="alert alert-info mb-0">
                                                                                <i class="mdi mdi-information-outline me-1"></i>
                                                                                Aucun citoyen trouvé.
                                                                                <a href="{{ route('citizens.create') }}" class="alert-link">Créer un nouveau citoyen</a>
                                                                            </div>
                                                                        `);
                        return;
                    }

                    let html = '<div class="list-group">';
                    citizens.forEach(citizen => {
                        const hasActiveCards = citizen.active_cards_count > 0;
                        const cardClass = hasActiveCards ? 'border-warning' : 'border-light';
                        const cardIcon = hasActiveCards ? 'mdi-alert-circle text-warning' : 'mdi-account text-primary';

                        html += `
                                                                            <div class="list-group-item list-group-item-action ${cardClass}"
                                                                                 data-citizen-id="${citizen.id}"
                                                                                 style="cursor: pointer;">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="avatar avatar-sm me-3">
                                                                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                                                                            ${citizen.initials}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <div class="d-flex justify-content-between align-items-start">
                                                                                            <div>
                                                                                                <h6 class="mb-1">${citizen.full_name}</h6>
                                                                                                <p class="mb-1 text-muted">
                                                                                                    <small>
                                                                                                        <strong>Code:</strong> ${citizen.citizen_code} |
                                                                                                        <strong>Tél:</strong> ${citizen.phone || 'N/A'} |
                                                                                                        <strong>Email:</strong> ${citizen.email || 'N/A'}
                                                                                                    </small>
                                                                                                </p>
                                                                                                ${citizen.passport_number ? `<p class="mb-0 text-muted"><small><strong>Passeport:</strong> ${citizen.passport_number}</small></p>` : ''}
                                                                                                ${citizen.identity_card_number ? `<p class="mb-0 text-muted"><small><strong>CIN:</strong> ${citizen.identity_card_number}</small></p>` : ''}
                                                                                            </div>
                                                                                            <div class="text-end">
                                                                                                <i class="mdi ${cardIcon} mdi-24px"></i>
                                                                                                ${hasActiveCards ? `<div class="badge bg-warning text-dark mt-1">${citizen.active_cards_count} carte(s)</div>` : ''}
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        `;
                    });
                    html += '</div>';

                    $('#search_results_content').html(html);

                    // Add click handlers
                    $('.list-group-item[data-citizen-id]').click(function () {
                        const citizenId = $(this).data('citizen-id');
                        const citizen = citizens.find(c => c.id === citizenId);
                        selectCitizen(citizen);
                    });
                }

                // Select citizen and check for duplicates
                function selectCitizen(citizen) {
                    selectedCitizen = citizen;
                    $('#citizen_id').val(citizen.id);

                    // Hide search results
                    $('#search_results').hide();

                    // Show selected citizen
                    $('#selected_citizen_content').html(`
                                                                        <div class="card border-success">
                                                                            <div class="card-body">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="avatar avatar-lg me-3">
                                                                                        <div class="avatar-initial bg-label-success rounded-circle">
                                                                                            ${citizen.initials}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="mb-1">${citizen.full_name}</h5>
                                                                                        <p class="mb-1 text-muted">
                                                                                            <strong>Code:</strong> ${citizen.citizen_code} |
                                                                                            <strong>Téléphone:</strong> ${citizen.phone || 'Non renseigné'}
                                                                                        </p>
                                                                                        <p class="mb-0 text-muted">
                                                                                            <strong>Email:</strong> ${citizen.email || 'Non renseigné'} |
                                                                                            <strong>Date de naissance:</strong> ${citizen.date_of_birth || 'Non renseignée'}
                                                                                        </p>
                                                                                    </div>
                                                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
                                                                                        <i class="mdi mdi-close"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    `);
                    $('#selected_citizen').show();

                    // Check for duplicates
                    if (citizen.active_cards_count > 0) {
                        checkDuplicates(citizen);
                    } else {
                        // No duplicates, enable submit
                        $('#submit_btn').prop('disabled', false);
                    }
                }

                // Check for duplicate cards
                function checkDuplicates(citizen) {
                    fetch(`/ajax/citizens/${citizen.id}/cards`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.cards.length > 0) {
                                displayDuplicateAlert(data.cards);
                            } else {
                                $('#submit_btn').prop('disabled', false);
                            }
                        })
                        .catch(error => {
                            console.error('Duplicate check error:', error);
                            $('#submit_btn').prop('disabled', false);
                        });
                }

                // Display duplicate alert
                function displayDuplicateAlert(cards) {
                    const activeCards = cards.filter(card => ['pending', 'approved', 'printed', 'delivered'].includes(card.status));

                    if (activeCards.length === 0) {
                        $('#submit_btn').prop('disabled', false);
                        return;
                    }

                    let html = `
                                                                        <p>Ce citoyen possède <strong>${activeCards.length} carte(s) consulaire(s) active(s)</strong> :</p>
                                                                        <ul class="mb-0">
                                                                    `;

                    activeCards.forEach(card => {
                        const statusBadge = getStatusBadge(card.status);
                        html += `
                                                                            <li>
                                                                                <strong>${card.card_number}</strong> - ${statusBadge}
                                                                                (Créée le ${card.created_at})
                                                                                ${card.expiry_date ? ` - Expire le ${card.expiry_date}` : ''}
                                                                            </li>
                                                                        `;
                    });

                    html += '</ul>';

                    $('#duplicate_details').html(html);
                    $('#duplicate_alert').show();

                    // Store cards for modal
                    $('#existing_cards_content').html(generateCardsTable(activeCards));
                }

                // Get status badge HTML
                function getStatusBadge(status) {
                    const badges = {
                        'pending': '<span class="badge bg-warning">En attente</span>',
                        'approved': '<span class="badge bg-success">Approuvée</span>',
                        'printed': '<span class="badge bg-info">Imprimée</span>',
                        'delivered': '<span class="badge bg-primary">Livrée</span>'
                    };
                    return badges[status] || `<span class="badge bg-secondary">${status}</span>`;
                }

                // Generate cards table for modal
                function generateCardsTable(cards) {
                    let html = `
                                                                        <div class="table-responsive">
                                                                            <table class="table table-hover">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>Numéro</th>
                                                                                        <th>Statut</th>
                                                                                        <th>Créée le</th>
                                                                                        <th>Expire le</th>
                                                                                        <th>Actions</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                    `;

                    cards.forEach(card => {
                        html += `
                                                                            <tr>
                                                                                <td><strong>${card.card_number}</strong></td>
                                                                                <td>${getStatusBadge(card.status)}</td>
                                                                                <td>${card.created_at}</td>
                                                                                <td>${card.expiry_date || 'Non définie'}</td>
                                                                                <td>
                                                                                    <a href="/consular-cards/${card.id}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                                                        <i class="mdi mdi-eye me-1"></i>Voir
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        `;
                    });

                    html += `
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    `;

                    return html;
                }

                // Event handlers for duplicate alert
                $('#view_existing_cards').click(function () {
                    $('#existingCardsModal').modal('show');
                });

                $('#continue_anyway').click(function () {
                    duplicateCheckAllowed = true;
                    $('#submit_btn').prop('disabled', false);
                    $('#duplicate_alert').removeClass('alert-warning').addClass('alert-info');
                    $('#duplicate_details').prepend(`
                                                                        <div class="alert alert-success alert-sm mb-2">
                                                                            <i class="mdi mdi-check me-1"></i>
                                                                            Vous avez choisi de continuer malgré l'existence de cartes actives.
                                                                        </div>
                                                                    `);
                });

                // Clear selection function
                window.clearSelection = function () {
                    $('#citizen_search').val('');
                    $('#search_results').hide();
                    $('#selected_citizen').hide();
                    $('#duplicate_alert').hide();
                    $('#citizen_id').val('');
                    $('#submit_btn').prop('disabled', true);
                    selectedCitizen = null;
                    duplicateCheckAllowed = false;
                };

                // Form validation
                $('#createCardForm').on('submit', function (e) {
                    const citizenId = $('#citizen_id').val();

                    if (!citizenId) {
                        e.preventDefault();
                        alert('Veuillez sélectionner un citoyen.');
                        $('#citizen_search').focus();
                        return false;
                    }

                    if (selectedCitizen && selectedCitizen.active_cards_count > 0 && !duplicateCheckAllowed) {
                        e.preventDefault();
                        alert('Ce citoyen possède déjà des cartes actives. Veuillez confirmer que vous souhaitez continuer.');
                        return false;
                    }
                });

                // Load card validity settings
                fetch('/ajax/settings/card-validity')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const years = data.validity_years || 10;
                            const expiryDate = new Date();
                            expiryDate.setFullYear(expiryDate.getFullYear() + years);

                            $('#validity_info').val(`${years} an${years > 1 ? 's' : ''} (jusqu'au ${expiryDate.toLocaleDateString('fr-FR')})`);
                            $('#validity_text').text(`Toutes les cartes consulaires sont valides ${years} an${years > 1 ? 's' : ''}`);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading validity settings:', error);
                        $('#validity_info').val('10 ans');
                        $('#validity_text').text('Durée par défaut : 10 ans');
                    });
            }

            // Initialize the advanced form
            let advancedCardForm;
            $(document).ready(function() {
                advancedCardForm = new AdvancedConsularCardForm();
                
                // Load saved draft if exists
                const savedDraft = localStorage.getItem('consular_card_form_draft');
                if (savedDraft) {
                    const data = JSON.parse(savedDraft);
                    // Populate form with saved data
                    Object.keys(data).forEach(key => {
                        $(`[name="${key}"]`).val(data[key]);
                    });
                    
                    // Show notification
                    $('#autoSaveIndicator').show();
                    $('#autoSaveText').text('✓ Brouillon restauré');
                    setTimeout(() => {
                        $('#autoSaveIndicator').fadeOut();
                    }, 3000);
                }
            });
        </script>
    @endpush
@endsection
