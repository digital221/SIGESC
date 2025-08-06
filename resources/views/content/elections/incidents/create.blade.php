@extends('layouts/contentNavbarLayout')

@section('title', 'Nouveau Incident - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/dropzone/dropzone.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/dropzone/dropzone.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js'
])
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: 'Sélectionner...',
        allowClear: true
    });

    // Initialize date/time picker
    $('.flatpickr-datetime').flatpickr({
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        locale: 'fr',
        defaultDate: new Date()
    });

    // Initialize Dropzone for evidence files
    let evidenceDropzone = null;
    if (document.querySelector("#evidence-dropzone")) {
        evidenceDropzone = new Dropzone("#evidence-dropzone", {
            url: "#", // Will be handled by form submission
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 5,
            maxFiles: 10,
            maxFilesize: 10, // MB
            acceptedFiles: ".jpg,.jpeg,.png,.pdf,.doc,.docx,.mp4,.mov,.avi",
            addRemoveLinks: true,
            dictDefaultMessage: '<i class="mdi mdi-cloud-upload mdi-48px text-muted mb-3"></i><br>Glissez-déposez vos preuves ici ou cliquez pour sélectionner',
            dictRemoveFile: "Supprimer",
            dictCancelUpload: "Annuler",
            dictUploadCanceled: "Upload annulé",
            dictInvalidFileType: "Type de fichier non autorisé",
            dictFileTooBig: "Fichier trop volumineux (max 10MB)",
            dictMaxFilesExceeded: "Nombre maximum de fichiers dépassé",
            
            init: function() {
                const dz = this;
                
                // Handle form submission
                $('#incidentForm').on('submit', function(e) {
                    e.preventDefault();
                    
                    if (dz.getQueuedFiles().length > 0) {
                        dz.processQueue();
                    } else {
                        // Submit form normally if no files
                        this.submit();
                    }
                });
                
                // Handle successful upload
                this.on("successmultiple", function(files, response) {
                    // Add file paths to form
                    files.forEach((file, index) => {
                        if (response.files && response.files[index]) {
                            $('#incidentForm').append(`<input type="hidden" name="evidence_files[]" value="${response.files[index]}">`);
                        }
                    });
                    
                    // Submit form
                    $('#incidentForm')[0].submit();
                });
                
                this.on("error", function(file, message) {
                    toastr.error(`Erreur upload ${file.name}: ${message}`);
                });
            }
        });
    }

    // Severity change handler
    $('#severity').on('change', function() {
        const severity = $(this).val();
        const priorityField = $('#priority');
        const assignedToField = $('#assigned_to');
        
        // Auto-set priority based on severity
        switch(severity) {
            case 'critical':
                priorityField.val('urgent').trigger('change');
                break;
            case 'high':
                priorityField.val('high').trigger('change');
                break;
            case 'medium':
                priorityField.val('medium').trigger('change');
                break;
            case 'low':
                priorityField.val('low').trigger('change');
                break;
        }
        
        // Auto-assign for critical incidents
        if (severity === 'critical' && assignedToField.find('option[data-role="supervisor"]').length > 0) {
            const supervisorOption = assignedToField.find('option[data-role="supervisor"]').first();
            assignedToField.val(supervisorOption.val()).trigger('change');
            toastr.info('Incident critique assigné automatiquement au superviseur');
        }
        
        updateSeverityIndicator();
    });

    // Update severity indicator
    function updateSeverityIndicator() {
        const severity = $('#severity').val();
        const indicator = $('.severity-indicator');
        
        indicator.removeClass('bg-success bg-warning bg-danger bg-dark');
        
        switch(severity) {
            case 'critical':
                indicator.addClass('bg-danger').html('<i class="mdi mdi-alert-circle me-1"></i>CRITIQUE');
                break;
            case 'high':
                indicator.addClass('bg-warning').html('<i class="mdi mdi-alert me-1"></i>ÉLEVÉE');
                break;
            case 'medium':
                indicator.addClass('bg-warning').html('<i class="mdi mdi-alert-outline me-1"></i>MOYENNE');
                break;
            case 'low':
                indicator.addClass('bg-success').html('<i class="mdi mdi-information me-1"></i>FAIBLE');
                break;
            default:
                indicator.addClass('bg-secondary').html('<i class="mdi mdi-help me-1"></i>NON DÉFINIE');
        }
    }

    // Type change handler
    $('#type').on('change', function() {
        const type = $(this).val();
        updateTypeDescription(type);
    });

    function updateTypeDescription(type) {
        const descriptions = {
            'technical': 'Problèmes liés au matériel, logiciel ou infrastructure technique',
            'procedural': 'Non-respect des procédures électorales ou erreurs de processus',
            'security': 'Problèmes de sécurité, accès non autorisé ou menaces',
            'fraud': 'Suspicion de fraude électorale ou manipulation des votes',
            'material': 'Problèmes avec le matériel électoral (urnes, bulletins, etc.)',
            'other': 'Autres types d\'incidents non catégorisés'
        };
        
        const description = descriptions[type] || '';
        $('.type-description').text(description);
    }

    // Auto-save functionality
    let autoSaveInterval;
    function startAutoSave() {
        autoSaveInterval = setInterval(function() {
            const formData = $('#incidentForm').serialize();
            localStorage.setItem('incident_draft', formData);
            
            // Show save indicator
            $('.auto-save-indicator').removeClass('d-none').addClass('d-flex');
            setTimeout(function() {
                $('.auto-save-indicator').removeClass('d-flex').addClass('d-none');
            }, 2000);
        }, 30000); // Every 30 seconds
    }

    // Load draft if exists
    const draft = localStorage.getItem('incident_draft');
    if (draft) {
        const params = new URLSearchParams(draft);
        params.forEach((value, key) => {
            const input = $(`[name="${key}"]`);
            if (input.length) {
                if (input.hasClass('select2')) {
                    input.val(value).trigger('change');
                } else {
                    input.val(value);
                }
            }
        });
        
        toastr.info('Brouillon restauré automatiquement');
        updateSeverityIndicator();
    }

    startAutoSave();

    // Clear draft on successful submit
    $('#incidentForm').on('submit', function() {
        localStorage.removeItem('incident_draft');
        clearInterval(autoSaveInterval);
    });

    // Form validation
    $('#incidentForm').on('submit', function(e) {
        let isValid = true;
        
        // Check required fields
        const requiredFields = ['title', 'type', 'severity', 'election_id', 'voting_station_id', 'description'];
        requiredFields.forEach(function(field) {
            const input = $(`[name="${field}"]`);
            if (!input.val()) {
                input.addClass('is-invalid');
                isValid = false;
            } else {
                input.removeClass('is-invalid').addClass('is-valid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            toastr.error('Veuillez remplir tous les champs obligatoires');
            return false;
        }
        
        // Show loading
        $('.btn-submit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Création en cours...');
    });

    // Real-time validation
    $('input[required], select[required], textarea[required]').on('blur change', function() {
        if ($(this).val()) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });

    // Initialize indicators
    updateSeverityIndicator();
    updateTypeDescription($('#type').val());
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-alert-circle-outline me-2"></i>Signaler un Incident
            </h4>
            <p class="mb-0 text-muted">Déclarer un incident électoral pour suivi et résolution</p>
        </div>
        <div class="d-flex gap-2">
            <div class="auto-save-indicator d-none align-items-center">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                <small class="text-muted">Sauvegarde automatique...</small>
            </div>
            <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Progress Indicator -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Progression du signalement</h6>
                <span class="badge bg-primary">Étape 1/3</span>
            </div>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar" role="progressbar" style="width: 33%"></div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-primary fw-medium">Informations générales</small>
                <small class="text-muted">Détails & Preuves</small>
                <small class="text-muted">Assignation</small>
            </div>
        </div>
    </div>

    <form id="incidentForm" action="{{ route('incidents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Basic Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-information-outline me-2"></i>Informations de Base
                </h5>
                <span class="badge severity-indicator bg-secondary">
                    <i class="mdi mdi-help me-1"></i>NON DÉFINIE
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" 
                                   placeholder="Résumé court de l'incident" required>
                            <label for="title">Titre de l'Incident *</label>
                        </div>
                        @error('title')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-information-outline text-info me-1"></i>
                            Décrivez brièvement l'incident en quelques mots
                        </small>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" id="incident_number" name="incident_number" 
                                   value="{{ old('incident_number', 'INC-' . date('Y-m-d-') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)) }}" 
                                   readonly>
                            <label for="incident_number">Numéro d'Incident</label>
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-lock text-warning me-1"></i>
                            Généré automatiquement
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Sélectionner le type</option>
                                <option value="technical" {{ old('type') === 'technical' ? 'selected' : '' }}>
                                    <i class="mdi mdi-cog"></i> Technique
                                </option>
                                <option value="procedural" {{ old('type') === 'procedural' ? 'selected' : '' }}>
                                    <i class="mdi mdi-file-document"></i> Procédural
                                </option>
                                <option value="security" {{ old('type') === 'security' ? 'selected' : '' }}>
                                    <i class="mdi mdi-shield-alert"></i> Sécurité
                                </option>
                                <option value="fraud" {{ old('type') === 'fraud' ? 'selected' : '' }}>
                                    <i class="mdi mdi-alert-octagon"></i> Fraude
                                </option>
                                <option value="material" {{ old('type') === 'material' ? 'selected' : '' }}>
                                    <i class="mdi mdi-package-variant"></i> Matériel
                                </option>
                                <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>
                                    <i class="mdi mdi-help-circle"></i> Autre
                                </option>
                            </select>
                            <label for="type">Type d'Incident *</label>
                        </div>
                        @error('type')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted type-description">
                            <i class="mdi mdi-information-outline text-info me-1"></i>
                            Sélectionnez la catégorie qui correspond le mieux
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="severity">Niveau de Gravité <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('severity') is-invalid @enderror" 
                                id="severity" name="severity" required>
                            <option value="">Évaluer la gravité</option>
                            <option value="low" {{ old('severity') === 'low' ? 'selected' : '' }}>
                                Faible - Impact minimal
                            </option>
                            <option value="medium" {{ old('severity') === 'medium' ? 'selected' : '' }}>
                                Moyen - Impact modéré
                            </option>
                            <option value="high" {{ old('severity') === 'high' ? 'selected' : '' }}>
                                Élevé - Impact important
                            </option>
                            <option value="critical" {{ old('severity') === 'critical' ? 'selected' : '' }}>
                                Critique - Impact majeur
                            </option>
                        </select>
                        @error('severity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="election_id">Élection Concernée <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('election_id') is-invalid @enderror" 
                                id="election_id" name="election_id" required>
                            <option value="">Sélectionner une élection</option>
                            @foreach($elections as $election)
                                <option value="{{ $election->id }}" {{ old('election_id') == $election->id ? 'selected' : '' }}>
                                    {{ $election->title }} ({{ $election->election_date->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('election_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="voting_station_id">Bureau de Vote <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('voting_station_id') is-invalid @enderror" 
                                id="voting_station_id" name="voting_station_id" required>
                            <option value="">Sélectionner un bureau</option>
                            @foreach($votingStations as $station)
                                <option value="{{ $station->id }}" {{ old('voting_station_id') == $station->id ? 'selected' : '' }}>
                                    {{ $station->name }} - {{ $station->city }}
                                </option>
                            @endforeach
                        </select>
                        @error('voting_station_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="occurred_at">Date et Heure <span class="text-danger">*</span></label>
                        <input type="text" class="form-control flatpickr-datetime @error('occurred_at') is-invalid @enderror" 
                               id="occurred_at" name="occurred_at" value="{{ old('occurred_at') }}" required>
                        @error('occurred_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="priority">Priorité de Traitement</label>
                        <select class="form-select select2 @error('priority') is-invalid @enderror" 
                                id="priority" name="priority">
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>
                                Basse - Traitement différé
                            </option>
                            <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>
                                Normale - Traitement standard
                            </option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>
                                Haute - Traitement prioritaire
                            </option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>
                                Urgente - Traitement immédiat
                            </option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Description -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-text-box-outline me-2"></i>Description Détaillée
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="description">Description de l'Incident <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="5" 
                              placeholder="Décrivez l'incident en détail : contexte, déroulement, conséquences..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="impact">Impact et Conséquences</label>
                    <textarea class="form-control @error('impact') is-invalid @enderror" 
                              id="impact" name="impact" rows="3" 
                              placeholder="Décrivez l'impact sur le processus électoral, les électeurs, etc.">{{ old('impact') }}</textarea>
                    @error('impact')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="immediate_actions">Actions Immédiates Prises</label>
                    <textarea class="form-control @error('immediate_actions') is-invalid @enderror" 
                              id="immediate_actions" name="immediate_actions" rows="3" 
                              placeholder="Décrivez les mesures prises immédiatement après l'incident">{{ old('immediate_actions') }}</textarea>
                    @error('immediate_actions')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Evidence and Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-camera-outline me-2"></i>Preuves et Documents
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Fichiers de Preuve</label>
                    <div id="evidence-dropzone" class="dropzone">
                        <div class="dz-message text-center">
                            <i class="mdi mdi-cloud-upload mdi-48px text-muted mb-3"></i>
                            <h6>Glissez-déposez vos preuves ici</h6>
                            <p class="text-muted">ou cliquez pour sélectionner des fichiers</p>
                            <small class="text-muted">
                                Formats acceptés: JPG, PNG, PDF, DOC, MP4, MOV, AVI<br>
                                Taille max: 10MB par fichier - Maximum 10 fichiers
                            </small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="witnesses">Témoins Présents</label>
                        <textarea class="form-control @error('witnesses') is-invalid @enderror" 
                                  id="witnesses" name="witnesses" rows="3" 
                                  placeholder="Noms et contacts des témoins de l'incident">{{ old('witnesses') }}</textarea>
                        @error('witnesses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="additional_info">Informations Complémentaires</label>
                        <textarea class="form-control @error('additional_info') is-invalid @enderror" 
                                  id="additional_info" name="additional_info" rows="3" 
                                  placeholder="Autres informations pertinentes">{{ old('additional_info') }}</textarea>
                        @error('additional_info')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignment -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-check-outline me-2"></i>Assignation et Suivi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="assigned_to">Assigner à</label>
                        <select class="form-select select2 @error('assigned_to') is-invalid @enderror" 
                                id="assigned_to" name="assigned_to">
                            <option value="">Assignation automatique</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                        data-role="{{ $user->roles->first()->name ?? 'employee' }}"
                                        {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->roles->first()->name ?? 'Employee' }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Laissez vide pour assignation automatique selon la gravité</small>
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="expected_resolution">Résolution Attendue</label>
                        <input type="text" class="form-control flatpickr-datetime @error('expected_resolution') is-invalid @enderror" 
                               id="expected_resolution" name="expected_resolution" value="{{ old('expected_resolution') }}">
                        <small class="text-muted">Date limite souhaitée pour la résolution</small>
                        @error('expected_resolution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="resolution_notes">Notes pour la Résolution</label>
                    <textarea class="form-control @error('resolution_notes') is-invalid @enderror" 
                              id="resolution_notes" name="resolution_notes" rows="3" 
                              placeholder="Instructions ou suggestions pour la résolution de l'incident">{{ old('resolution_notes') }}</textarea>
                    @error('resolution_notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="draft" class="btn btn-outline-primary">
                            <i class="mdi mdi-content-save me-1"></i>Sauvegarder en Brouillon
                        </button>
                        <button type="submit" name="action" value="report" class="btn btn-primary btn-submit">
                            <i class="mdi mdi-send me-1"></i>Signaler l'Incident
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
