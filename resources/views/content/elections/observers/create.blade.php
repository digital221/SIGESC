@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvel Observateur - SIGESC')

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

    // Initialize date picker
    $('.flatpickr-date').flatpickr({
        dateFormat: 'Y-m-d',
        locale: 'fr'
    });

    // Initialize Dropzone for documents
    let documentsDropzone = null;
    if (document.querySelector("#documents-dropzone")) {
        documentsDropzone = new Dropzone("#documents-dropzone", {
            url: "#", // Will be handled by form submission
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 5,
            maxFiles: 5,
            maxFilesize: 5, // MB
            acceptedFiles: ".jpg,.jpeg,.png,.pdf,.doc,.docx",
            addRemoveLinks: true,
            dictDefaultMessage: '<i class="mdi mdi-cloud-upload mdi-48px text-muted mb-3"></i><br>Documents d\'accréditation',
            dictRemoveFile: "Supprimer",
            dictCancelUpload: "Annuler",
            dictUploadCanceled: "Upload annulé",
            dictInvalidFileType: "Type de fichier non autorisé",
            dictFileTooBig: "Fichier trop volumineux (max 5MB)",
            dictMaxFilesExceeded: "Nombre maximum de fichiers dépassé",
            
            init: function() {
                const dz = this;
                
                // Handle form submission
                $('#observerForm').on('submit', function(e) {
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
                            $('#observerForm').append(`<input type="hidden" name="accreditation_documents[]" value="${response.files[index]}">`);
                        }
                    });
                    
                    // Submit form
                    $('#observerForm')[0].submit();
                });
                
                this.on("error", function(file, message) {
                    toastr.error(`Erreur upload ${file.name}: ${message}`);
                });
            }
        });
    }

    // Observer type change handler
    $('#observer_type').on('change', function() {
        const type = $(this).val();
        updateTypeDescription(type);
        updateAccessLevelOptions(type);
    });

    function updateTypeDescription(type) {
        const descriptions = {
            'national': 'Observateur national représentant une organisation locale',
            'international': 'Observateur international d\'une organisation étrangère',
            'media': 'Représentant des médias accrédité pour couvrir les élections',
            'civil_society': 'Membre d\'une organisation de la société civile',
            'political_party': 'Représentant d\'un parti politique',
            'independent': 'Observateur indépendant sans affiliation'
        };
        
        const description = descriptions[type] || '';
        $('.type-description').text(description);
    }

    function updateAccessLevelOptions(type) {
        const accessLevelField = $('#access_level');
        
        // Reset options
        accessLevelField.empty();
        
        let options = [];
        switch(type) {
            case 'international':
                options = [
                    { value: 'full', text: 'Accès Complet - Tous les bureaux et processus' },
                    { value: 'advanced', text: 'Accès Avancé - Bureaux sélectionnés' },
                    { value: 'basic', text: 'Accès de Base - Observation générale' }
                ];
                break;
            case 'national':
                options = [
                    { value: 'advanced', text: 'Accès Avancé - Bureaux sélectionnés' },
                    { value: 'basic', text: 'Accès de Base - Observation générale' }
                ];
                break;
            case 'media':
                options = [
                    { value: 'basic', text: 'Accès de Base - Couverture médiatique' }
                ];
                break;
            default:
                options = [
                    { value: 'basic', text: 'Accès de Base - Observation générale' }
                ];
        }
        
        options.forEach(option => {
            accessLevelField.append(`<option value="${option.value}">${option.text}</option>`);
        });
        
        // Set default value
        if (options.length > 0) {
            accessLevelField.val(options[0].value);
        }
        
        accessLevelField.trigger('change');
    }

    // Election change handler - load voting stations
    $('#election_id').on('change', function() {
        const electionId = $(this).val();
        if (electionId) {
            loadVotingStations(electionId);
        } else {
            $('#voting_stations_container').empty();
        }
    });

    function loadVotingStations(electionId) {
        $.ajax({
            url: `/elections/${electionId}/voting-stations`,
            method: 'GET',
            success: function(stations) {
                let html = '<h6 class="mb-3">Bureaux de Vote Assignés</h6>';
                html += '<div class="row">';
                
                stations.forEach(function(station) {
                    html += `
                        <div class="col-md-6 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="voting_stations[]" value="${station.id}" 
                                       id="station_${station.id}">
                                <label class="form-check-label" for="station_${station.id}">
                                    <strong>${station.name}</strong><br>
                                    <small class="text-muted">${station.city}, ${station.country}</small>
                                </label>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                $('#voting_stations_container').html(html);
            },
            error: function() {
                toastr.error('Erreur lors du chargement des bureaux de vote');
            }
        });
    }

    // Auto-save functionality
    let autoSaveInterval;
    function startAutoSave() {
        autoSaveInterval = setInterval(function() {
            const formData = $('#observerForm').serialize();
            localStorage.setItem('observer_draft', formData);
            
            // Show save indicator
            $('.auto-save-indicator').removeClass('d-none').addClass('d-flex');
            setTimeout(function() {
                $('.auto-save-indicator').removeClass('d-flex').addClass('d-none');
            }, 2000);
        }, 30000); // Every 30 seconds
    }

    // Load draft if exists
    const draft = localStorage.getItem('observer_draft');
    if (draft) {
        const params = new URLSearchParams(draft);
        params.forEach((value, key) => {
            const input = $(`[name="${key}"]`);
            if (input.length) {
                if (input.hasClass('select2')) {
                    input.val(value).trigger('change');
                } else if (input.attr('type') === 'checkbox') {
                    input.prop('checked', true);
                } else {
                    input.val(value);
                }
            }
        });
        
        toastr.info('Brouillon restauré automatiquement');
    }

    startAutoSave();

    // Clear draft on successful submit
    $('#observerForm').on('submit', function() {
        localStorage.removeItem('observer_draft');
        clearInterval(autoSaveInterval);
    });

    // Form validation
    $('#observerForm').on('submit', function(e) {
        let isValid = true;
        
        // Check required fields
        const requiredFields = ['full_name', 'observer_type', 'organization', 'election_id', 'email'];
        requiredFields.forEach(function(field) {
            const input = $(`[name="${field}"]`);
            if (!input.val()) {
                input.addClass('is-invalid');
                isValid = false;
            } else {
                input.removeClass('is-invalid').addClass('is-valid');
            }
        });
        
        // Check if at least one voting station is selected
        if ($('input[name="voting_stations[]"]:checked').length === 0) {
            toastr.warning('Veuillez sélectionner au moins un bureau de vote');
            isValid = false;
        }
        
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

    // Initialize
    updateTypeDescription($('#observer_type').val());
    updateAccessLevelOptions($('#observer_type').val());
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-account-eye-outline me-2"></i>Nouvel Observateur Électoral
            </h4>
            <p class="mb-0 text-muted">Accréditer un observateur pour le suivi des élections</p>
        </div>
        <div class="d-flex gap-2">
            <div class="auto-save-indicator d-none align-items-center">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                <small class="text-muted">Sauvegarde automatique...</small>
            </div>
            <a href="{{ route('observers.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Progress Indicator -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Progression de l'accréditation</h6>
                <span class="badge bg-primary">Étape 1/4</span>
            </div>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar" role="progressbar" style="width: 25%"></div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-primary fw-medium">Informations personnelles</small>
                <small class="text-muted">Organisation</small>
                <small class="text-muted">Assignation</small>
                <small class="text-muted">Documents</small>
            </div>
        </div>
    </div>

    <form id="observerForm" action="{{ route('observers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-outline me-2"></i>Informations Personnelles
                </h5>
                <span class="badge bg-light-primary">Obligatoire</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                                   id="full_name" name="full_name" value="{{ old('full_name') }}" 
                                   placeholder="Nom et prénom de l'observateur" required>
                            <label for="full_name">Nom Complet *</label>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-account-outline text-info me-1"></i>
                            Nom et prénom complets de l'observateur électoral
                        </small>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" id="observer_number" name="observer_number" 
                                   value="{{ old('observer_number', 'OBS-' . date('Y-m-d-') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)) }}" 
                                   readonly>
                            <label for="observer_number">Numéro d'Observateur</label>
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-identifier text-success me-1"></i>
                            Généré automatiquement par le système
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" 
                                   placeholder="email@exemple.com" required>
                            <label for="email">Email *</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-email-outline text-primary me-1"></i>
                            Adresse email pour les communications officielles
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}" 
                                   placeholder="+221 XX XXX XX XX">
                            <label for="phone">Téléphone</label>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-phone-outline text-warning me-1"></i>
                            Numéro de téléphone pour contact d'urgence
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('nationality') is-invalid @enderror" 
                                   id="nationality" name="nationality" value="{{ old('nationality') }}" 
                                   placeholder="Nationalité de l'observateur">
                            <label for="nationality">Nationalité</label>
                        </div>
                        @error('nationality')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-flag-outline text-info me-1"></i>
                            Nationalité de l'observateur électoral
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('id_number') is-invalid @enderror" 
                                   id="id_number" name="id_number" value="{{ old('id_number') }}" 
                                   placeholder="Passeport, CNI, etc.">
                            <label for="id_number">Numéro d'Identité</label>
                        </div>
                        @error('id_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-card-account-details-outline text-warning me-1"></i>
                            Passeport, CNI ou autre pièce d'identité
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organization Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-office-building-outline me-2"></i>Informations Organisation
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select select2 @error('observer_type') is-invalid @enderror" 
                                    id="observer_type" name="observer_type" required>
                                <option value="">Sélectionner le type</option>
                                <option value="national" {{ old('observer_type') === 'national' ? 'selected' : '' }}>
                                    National
                                </option>
                                <option value="international" {{ old('observer_type') === 'international' ? 'selected' : '' }}>
                                    International
                                </option>
                                <option value="media" {{ old('observer_type') === 'media' ? 'selected' : '' }}>
                                    Média
                                </option>
                                <option value="civil_society" {{ old('observer_type') === 'civil_society' ? 'selected' : '' }}>
                                    Société Civile
                                </option>
                                <option value="political_party" {{ old('observer_type') === 'political_party' ? 'selected' : '' }}>
                                    Parti Politique
                                </option>
                                <option value="independent" {{ old('observer_type') === 'independent' ? 'selected' : '' }}>
                                    Indépendant
                                </option>
                            </select>
                            <label for="observer_type">Type d'Observateur *</label>
                        </div>
                        <small class="text-muted type-description"></small>
                        @error('observer_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select select2 @error('access_level') is-invalid @enderror" 
                                    id="access_level" name="access_level">
                                <!-- Options will be populated by JavaScript -->
                            </select>
                            <label for="access_level">Niveau d'Accès</label>
                        </div>
                        @error('access_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('organization') is-invalid @enderror" 
                                   id="organization" name="organization" value="{{ old('organization') }}" 
                                   placeholder="Nom de l'organisation représentée" required>
                            <label for="organization">Organisation *</label>
                        </div>
                        @error('organization')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                   id="position" name="position" value="{{ old('position') }}" 
                                   placeholder="Fonction dans l'organisation">
                            <label for="position">Fonction</label>
                        </div>
                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <textarea class="form-control @error('organization_address') is-invalid @enderror" 
                                      id="organization_address" name="organization_address" rows="2" 
                                      placeholder="Adresse complète de l'organisation">{{ old('organization_address') }}</textarea>
                            <label for="organization_address">Adresse Organisation</label>
                        </div>
                        @error('organization_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <textarea class="form-control @error('experience') is-invalid @enderror" 
                                      id="experience" name="experience" rows="2" 
                                      placeholder="Expérience en observation électorale">{{ old('experience') }}</textarea>
                            <label for="experience">Expérience</label>
                        </div>
                        @error('experience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Election Assignment -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-vote-outline me-2"></i>Assignation Électorale
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select select2 @error('election_id') is-invalid @enderror" 
                                    id="election_id" name="election_id" required>
                                <option value="">Sélectionner une élection</option>
                                @foreach($elections as $election)
                                    <option value="{{ $election->id }}" {{ old('election_id') == $election->id ? 'selected' : '' }}>
                                        {{ $election->title }} ({{ $election->election_date->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            <label for="election_id">Élection *</label>
                        </div>
                        @error('election_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control flatpickr-date @error('accreditation_date') is-invalid @enderror" 
                                   id="accreditation_date" name="accreditation_date" 
                                   value="{{ old('accreditation_date', date('Y-m-d')) }}">
                            <label for="accreditation_date">Date d'Accréditation</label>
                        </div>
                        @error('accreditation_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control flatpickr-date @error('valid_from') is-invalid @enderror" 
                                   id="valid_from" name="valid_from" value="{{ old('valid_from') }}">
                            <label for="valid_from">Valide du</label>
                        </div>
                        @error('valid_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control flatpickr-date @error('valid_until') is-invalid @enderror" 
                                   id="valid_until" name="valid_until" value="{{ old('valid_until') }}">
                            <label for="valid_until">Valide jusqu'au</label>
                        </div>
                        @error('valid_until')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Voting Stations Assignment -->
                <div id="voting_stations_container" class="mt-4">
                    <div class="text-center py-4">
                        <i class="mdi mdi-map-marker-outline mdi-48px text-muted mb-3"></i>
                        <p class="text-muted">Sélectionnez d'abord une élection pour voir les bureaux de vote</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-outline me-2"></i>Documents d'Accréditation
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Documents Justificatifs</label>
                    <div id="documents-dropzone" class="dropzone">
                        <div class="dz-message text-center">
                            <i class="mdi mdi-cloud-upload mdi-48px text-muted mb-3"></i>
                            <h6>Glissez-déposez vos documents ici</h6>
                            <p class="text-muted">ou cliquez pour sélectionner des fichiers</p>
                            <small class="text-muted">
                                Documents requis: Lettre de mission, Pièce d'identité, CV<br>
                                Formats acceptés: PDF, JPG, PNG, DOC - Max 5MB par fichier
                            </small>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="special_requirements">Exigences Spéciales</label>
                    <textarea class="form-control @error('special_requirements') is-invalid @enderror" 
                              id="special_requirements" name="special_requirements" rows="3" 
                              placeholder="Besoins d'accessibilité, restrictions alimentaires, etc.">{{ old('special_requirements') }}</textarea>
                    @error('special_requirements')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="notes">Notes Administratives</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" name="notes" rows="3" 
                              placeholder="Notes internes pour l'administration">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('observers.index') }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="draft" class="btn btn-outline-primary">
                            <i class="mdi mdi-content-save me-1"></i>Sauvegarder en Brouillon
                        </button>
                        <button type="submit" name="action" value="accredit" class="btn btn-primary btn-submit">
                            <i class="mdi mdi-certificate me-1"></i>Accréditer l'Observateur
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
