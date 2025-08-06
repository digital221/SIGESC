@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvelle Élection - SIGESC')

{{-- Vendor styles removed due to missing files --}}

{{-- Vendor scripts removed due to missing files --}}

@section('page-script')
<script>
$(document).ready(function() {
    // Form validation and progress tracking
    function updateProgress() {
        const totalFields = 5;
        let filledFields = 0;
        
        // Check required fields
        if ($('#title').val().trim()) filledFields++;
        if ($('#type').val()) filledFields++;
        if ($('#start_date').val()) filledFields++;
        if ($('#end_date').val()) filledFields++;
        if ($('#description').val().trim()) filledFields++;
        
        const progress = Math.round((filledFields / totalFields) * 100);
        $('.progress-bar').css('width', progress + '%').text(progress + '%');
    }
    
    // Update progress on input change
    $('input, select, textarea').on('input change', updateProgress);
    
    // Initial progress update
    updateProgress();
});

    // Election type change handler
    $('#election_type').on('change', function() {
        const type = $(this).val();
        const descriptions = {
            'presidential': 'Élection présidentielle avec candidats individuels',
            'legislative': 'Élections législatives avec listes de candidats',
            'local': 'Élections locales pour les conseils municipaux',
            'referendum': 'Référendum avec questions Oui/Non',
            'other': 'Autre type d\'élection personnalisé'
        };
        
        $('.election-type-description').text(descriptions[type] || '');
        updateProgress();
    });

    // Consular post change handler
    $('#consular_post_id').on('change', function() {
        const postId = $(this).val();
        if (postId) {
            loadVotingStations(postId);
        }
        updateProgress();
    });

    function loadVotingStations(postId) {
        $.ajax({
            url: `/consular-posts/${postId}/voting-stations`,
            method: 'GET',
            success: function(stations) {
                let html = '<h6 class="mb-3">Bureaux de Vote</h6><div class="row">';
                
                stations.forEach(function(station) {
                    html += `
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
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
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                $('#voting-stations-container').html(html);
            }
        });
    }

    // Auto-save functionality
    let autoSaveInterval = setInterval(function() {
        const formData = $('#electionForm').serialize();
        localStorage.setItem('election_draft', formData);
        
        $('.auto-save-indicator').removeClass('d-none').addClass('d-flex');
        setTimeout(function() {
            $('.auto-save-indicator').removeClass('d-flex').addClass('d-none');
        }, 2000);
    }, 30000);

    // Form validation
    $('#electionForm').on('submit', function(e) {
        let isValid = true;
        
        const requiredFields = ['title', 'election_type', 'election_date', 'registration_start', 'registration_end', 'consular_post_id'];
        requiredFields.forEach(function(field) {
            const input = $(`[name="${field}"]`);
            if (!input.val()) {
                input.addClass('is-invalid');
                isValid = false;
            } else {
                input.removeClass('is-invalid').addClass('is-valid');
            }
        });
        
        if ($('input[name="voting_stations[]"]:checked').length === 0) {
            toastr.warning('Veuillez sélectionner au moins un bureau de vote');
            isValid = false;
        }
        
        if (quill) {
            $('#description').val(quill.root.innerHTML);
        }
        
        if (!isValid) {
            e.preventDefault();
            toastr.error('Veuillez corriger les erreurs du formulaire');
            return false;
        }
        
        localStorage.removeItem('election_draft');
        clearInterval(autoSaveInterval);
        
        $('.btn-submit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Création...');
    });

    // Real-time validation
    $('input, select, textarea').on('blur change keyup', function() {
        updateProgress();
    });

    // Initialize
    updateProgress();
});
</script>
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
                                    <i class="mdi mdi-vote-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Nouvelle Élection Consulaire</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Créer et configurer une élection démocratique SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark fs-6">Brouillon</span>
                            <a href="{{ route('elections.index') }}" class="btn btn-outline-light btn-sm">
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
                        <a href="{{ route('elections.index') }}">Gestion Élections</a>
                    </li>
                    <li class="breadcrumb-item active">Nouvelle Élection</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Progress Indicator -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Progression de la création</h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="step-indicator badge bg-primary">Étape 1/5</span>
                    <span class="progress-percentage badge bg-light-primary">0%</span>
                </div>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-gradient-primary" role="progressbar" style="width: 0%"></div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-muted">Informations</small>
                <small class="text-muted">Calendrier</small>
                <small class="text-muted">Lieux</small>
                <small class="text-muted">Description</small>
                <small class="text-muted">Paramètres</small>
            </div>
        </div>
    </div>

    <form id="electionForm" action="{{ route('elections.store') }}" method="POST">
        @csrf
        
    <!-- Formulaire principal -->
    <div class="row">
        <div class="col-12">
            <form id="electionForm" action="{{ route('elections.store') }}" method="POST">
                @csrf
                
                <!-- Section 1: Informations de base -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-information-outline me-2 text-primary"></i>
                            Informations de l'élection
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Détails généraux et configuration de base</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" 
                                           placeholder="Titre de l'élection" required>
                                    <label for="title">Titre de l'élection *</label>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="election_number" name="election_number" 
                                           value="{{ old('election_number', 'ELE-' . date('Y-m-d-') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)) }}" 
                                           placeholder="Numéro d'élection" readonly>
                                    <label for="election_number">Numéro d'élection</label>
                                </div>
                                <div class="form-text">Généré automatiquement</div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select @error('election_type') is-invalid @enderror" 
                                            id="election_type" name="election_type" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="presidential" {{ old('election_type') === 'presidential' ? 'selected' : '' }}>
                                            Présidentielle
                                        </option>
                                        <option value="legislative" {{ old('election_type') === 'legislative' ? 'selected' : '' }}>
                                            Législative
                                        </option>
                                        <option value="local" {{ old('election_type') === 'local' ? 'selected' : '' }}>
                                            Locale
                                        </option>
                                        <option value="referendum" {{ old('election_type') === 'referendum' ? 'selected' : '' }}>
                                            Référendum
                                        </option>
                                        <option value="other" {{ old('election_type') === 'other' ? 'selected' : '' }}>
                                            Autre
                                        </option>
                                    </select>
                                    <label for="election_type">Type d'élection *</label>
                                    @error('election_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text election-type-description"></div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control flatpickr-date @error('election_date') is-invalid @enderror" 
                                           id="election_date" name="election_date" value="{{ old('election_date') }}" 
                                           placeholder="Date de l'élection" required>
                                    <label for="election_date">Date de l'élection *</label>
                                    @error('election_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <!-- Section 2: Calendrier électoral -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-calendar-clock me-2 text-info"></i>
                            Calendrier électoral
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Périodes d'inscription et de vote</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control flatpickr-datetime @error('registration_start') is-invalid @enderror" 
                                           id="registration_start" name="registration_start" value="{{ old('registration_start') }}" 
                                           placeholder="Début des inscriptions" required>
                                    <label for="registration_start">Début des inscriptions *</label>
                                    @error('registration_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control flatpickr-datetime @error('registration_end') is-invalid @enderror" 
                                           id="registration_end" name="registration_end" value="{{ old('registration_end') }}" 
                                           placeholder="Fin des inscriptions" required>
                                    <label for="registration_end">Fin des inscriptions *</label>
                                    @error('registration_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control flatpickr-datetime @error('voting_start') is-invalid @enderror" 
                                           id="voting_start" name="voting_start" value="{{ old('voting_start') }}" 
                                           placeholder="Début du vote">
                                    <label for="voting_start">Début du vote</label>
                                    @error('voting_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control flatpickr-datetime @error('voting_end') is-invalid @enderror" 
                                           id="voting_end" name="voting_end" value="{{ old('voting_end') }}" 
                                           placeholder="Fin du vote">
                                    <label for="voting_end">Fin du vote</label>
                                    @error('voting_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Localisation et bureaux de vote -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-map-marker-outline me-2 text-success"></i>
                            Localisation et bureaux de vote
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Poste consulaire et configuration géographique</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select @error('consular_post_id') is-invalid @enderror" 
                                            id="consular_post_id" name="consular_post_id" required>
                                        <option value="">Sélectionner un poste consulaire</option>
                                        <option value="1" {{ old('consular_post_id') == '1' ? 'selected' : '' }}>
                                            Ambassade du Sénégal - Paris (France)
                                        </option>
                                        <option value="2" {{ old('consular_post_id') == '2' ? 'selected' : '' }}>
                                            Consulat Général - New York (États-Unis)
                                        </option>
                                        <option value="3" {{ old('consular_post_id') == '3' ? 'selected' : '' }}>
                                            Consulat - Madrid (Espagne)
                                        </option>
                                        <option value="4" {{ old('consular_post_id') == '4' ? 'selected' : '' }}>
                                            Consulat - Rome (Italie)
                                        </option>
                                    </select>
                                    <label for="consular_post_id">Poste consulaire *</label>
                                    @error('consular_post_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select @error('timezone') is-invalid @enderror" 
                                            id="timezone" name="timezone">
                                        <option value="UTC" {{ old('timezone') === 'UTC' ? 'selected' : '' }}>UTC</option>
                                        <option value="Europe/Paris" {{ old('timezone') === 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                                        <option value="America/New_York" {{ old('timezone') === 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                                        <option value="Africa/Dakar" {{ old('timezone', 'Africa/Dakar') === 'Africa/Dakar' ? 'selected' : '' }}>Africa/Dakar</option>
                                    </select>
                                    <label for="timezone">Fuseau horaire</label>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Bureaux de vote dynamiques -->
                        <div id="voting-stations-container" class="mt-4">
                            <div class="alert alert-info d-flex align-items-center" role="alert">
                                <i class="mdi mdi-information-outline me-3"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Bureaux de vote</h6>
                                    <p class="mb-0">Sélectionnez d'abord un poste consulaire pour afficher les bureaux de vote disponibles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Description et instructions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-text-box-outline me-2 text-warning"></i>
                            Description et instructions
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Détails de l'élection et consignes aux électeurs</p>
                    </div>
                    <div class="card-body">
                        <!-- Éditeur de texte riche pour la description -->
                        <div class="mb-4">
                            <label class="form-label fw-medium" for="description">
                                <i class="mdi mdi-file-document-outline me-1"></i>
                                Description détaillée de l'élection
                            </label>
                            <div id="description-editor" class="border rounded" style="height: 200px;"></div>
                            <input type="hidden" id="description" name="description" value="{{ old('description') }}">
                            <div class="form-text text-muted">
                                <i class="mdi mdi-information-outline me-1"></i>
                                Utilisez l'éditeur pour formater votre description (gras, italique, listes, etc.)
                            </div>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                              id="instructions" name="instructions" 
                                              placeholder="Instructions spéciales pour les électeurs" 
                                              style="height: 120px;">{{ old('instructions') }}</textarea>
                                    <label for="instructions">Instructions de vote</label>
                                    @error('instructions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                              id="requirements" name="requirements" 
                                              placeholder="Conditions requises pour voter" 
                                              style="height: 120px;">{{ old('requirements') }}</textarea>
                                    <label for="requirements">Conditions de participation</label>
                                    @error('requirements')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 5: Paramètres et configuration -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-cog-outline me-2 text-secondary"></i>
                            Paramètres et configuration
                        </h5>
                        <p class="card-subtitle text-muted mb-0">Configuration technique et options avancées</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" class="form-control @error('max_voters_per_station') is-invalid @enderror" 
                                           id="max_voters_per_station" name="max_voters_per_station" 
                                           value="{{ old('max_voters_per_station', 500) }}" 
                                           min="50" max="2000" placeholder="500">
                                    <label for="max_voters_per_station">Max électeurs par bureau</label>
                                    @error('max_voters_per_station')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" class="form-control @error('min_age') is-invalid @enderror" 
                                           id="min_age" name="min_age" value="{{ old('min_age', 18) }}" 
                                           min="16" max="25" placeholder="18">
                                    <label for="min_age">Âge minimum requis</label>
                                    @error('min_age')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Brouillon</option>
                                        <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Programmée</option>
                                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                    </select>
                                    <label for="status">Statut initial</label>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Options avancées -->
                        <div class="mt-4">
                            <h6 class="fw-medium mb-3">
                                <i class="mdi mdi-tune-vertical me-1"></i>
                                Options avancées
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-check form-switch form-check-lg">
                                        <input class="form-check-input" type="checkbox" id="allow_online_registration" 
                                               name="allow_online_registration" value="1" 
                                               {{ old('allow_online_registration', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allow_online_registration">
                                            <span class="fw-medium">Inscription en ligne</span>
                                            <small class="d-block text-muted">Autoriser l'inscription des électeurs via le portail web</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch form-check-lg">
                                        <input class="form-check-input" type="checkbox" id="require_id_verification" 
                                               name="require_id_verification" value="1" 
                                               {{ old('require_id_verification', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="require_id_verification">
                                            <span class="fw-medium">Vérification d'identité</span>
                                            <small class="d-block text-muted">Exiger la vérification des pièces d'identité</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch form-check-lg">
                                        <input class="form-check-input" type="checkbox" id="send_notifications" 
                                               name="send_notifications" value="1" 
                                               {{ old('send_notifications', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="send_notifications">
                                            <span class="fw-medium">Notifications automatiques</span>
                                            <small class="d-block text-muted">Envoyer des notifications par email et SMS</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('elections.index') }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="draft" class="btn btn-outline-primary">
                            <i class="mdi mdi-content-save me-1"></i>Sauvegarder en Brouillon
                        </button>
                        <button type="submit" name="action" value="schedule" class="btn btn-primary btn-submit" disabled>
                            <i class="mdi mdi-calendar-check me-1"></i>Programmer l'Élection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
