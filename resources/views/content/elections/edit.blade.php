@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Élection - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/quill/quill.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/quill/quill.js'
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

    // Initialize date/time pickers
    $('.flatpickr-date').flatpickr({
        dateFormat: 'Y-m-d',
        locale: 'fr'
    });

    $('.flatpickr-datetime').flatpickr({
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        locale: 'fr'
    });

    // Status-based restrictions
    const currentStatus = '{{ $election->status }}';
    const isCompleted = currentStatus === 'completed';
    const isInProgress = currentStatus === 'in_progress';
    
    if (isCompleted) {
        $('input, select, textarea').not('[name="_token"], [name="_method"]').prop('disabled', true);
        $('.btn-submit').prop('disabled', true);
        toastr.warning('Cette élection est terminée. Modifications limitées.');
    } else if (isInProgress) {
        $('input[name="title"], select[name="election_type"], input[name="election_date"]').prop('disabled', true);
        toastr.info('Vote en cours. Modifications limitées.');
    }

    // Initialize Quill editor
    let quill = null;
    if (document.querySelector('#description-editor')) {
        quill = new Quill('#description-editor', {
            theme: 'snow',
            placeholder: 'Description détaillée de l\'élection...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    ['link', 'blockquote'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['clean']
                ]
            }
        });

        quill.root.innerHTML = {!! json_encode($election->description ?? '') !!};

        quill.on('text-change', function() {
            $('#description').val(quill.root.innerHTML);
        });
    }

    // Consular post change handler
    $('#consular_post_id').on('change', function() {
        const postId = $(this).val();
        if (postId) {
            loadVotingStations(postId);
        }
    });

    function loadVotingStations(postId) {
        $.ajax({
            url: `/consular-posts/${postId}/voting-stations`,
            method: 'GET',
            success: function(stations) {
                let html = '<h6 class="mb-3">Bureaux de Vote</h6><div class="row">';
                
                const currentStations = @json($election->votingStations->pluck('id')->toArray());
                
                stations.forEach(function(station) {
                    const isChecked = currentStations.includes(station.id) ? 'checked' : '';
                    const isDisabled = isInProgress || isCompleted ? 'disabled' : '';
                    
                    html += `
                        <div class="col-md-6 mb-3">
                            <div class="card ${isChecked ? 'border-primary' : ''}">
                                <div class="card-body p-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="voting_stations[]" value="${station.id}" 
                                               id="station_${station.id}" ${isChecked} ${isDisabled}>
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

    // Form validation
    $('#electionForm').on('submit', function(e) {
        if (isCompleted) {
            e.preventDefault();
            toastr.error('Impossible de modifier une élection terminée');
            return false;
        }
        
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
        
        if (quill) {
            $('#description').val(quill.root.innerHTML);
        }
        
        if (!isValid) {
            e.preventDefault();
            toastr.error('Veuillez corriger les erreurs du formulaire');
            return false;
        }
        
        $('.btn-submit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Mise à jour...');
    });

    // Initialize
    const currentPostId = $('#consular_post_id').val();
    if (currentPostId) {
        loadVotingStations(currentPostId);
    }
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-pencil-outline me-2"></i>Modifier Élection
            </h4>
            <p class="mb-0 text-muted">{{ $election->title }} - {{ $election->election_number }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-{{ $election->status === 'active' ? 'success' : ($election->status === 'scheduled' ? 'info' : ($election->status === 'completed' ? 'secondary' : 'warning')) }} fs-6">
                {{ ucfirst($election->status) }}
            </span>
            <a href="{{ route('elections.show', $election) }}" class="btn btn-outline-info">
                <i class="mdi mdi-eye me-1"></i>Voir
            </a>
            <a href="{{ route('elections.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    @if($election->status === 'completed')
    <div class="alert alert-danger mb-4">
        <i class="mdi mdi-alert-circle-outline me-2"></i>
        <strong>Élection Terminée</strong> - Cette élection est terminée. Modifications limitées.
    </div>
    @elseif($election->status === 'in_progress')
    <div class="alert alert-warning mb-4">
        <i class="mdi mdi-clock-alert-outline me-2"></i>
        <strong>Vote en Cours</strong> - Modifications limitées aux paramètres non critiques.
    </div>
    @endif

    <form id="electionForm" action="{{ route('elections.update', $election) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-information-outline me-2"></i>Informations de Base
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label" for="title">Titre de l'Élection <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $election->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Numéro d'Élection</label>
                        <input type="text" class="form-control" value="{{ $election->election_number }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="election_type">Type d'Élection <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('election_type') is-invalid @enderror" 
                                id="election_type" name="election_type" required>
                            <option value="presidential" {{ old('election_type', $election->election_type) === 'presidential' ? 'selected' : '' }}>Présidentielle</option>
                            <option value="legislative" {{ old('election_type', $election->election_type) === 'legislative' ? 'selected' : '' }}>Législative</option>
                            <option value="local" {{ old('election_type', $election->election_type) === 'local' ? 'selected' : '' }}>Locale</option>
                            <option value="referendum" {{ old('election_type', $election->election_type) === 'referendum' ? 'selected' : '' }}>Référendum</option>
                            <option value="other" {{ old('election_type', $election->election_type) === 'other' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('election_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="election_date">Date de l'Élection <span class="text-danger">*</span></label>
                        <input type="text" class="form-control flatpickr-date @error('election_date') is-invalid @enderror" 
                               id="election_date" name="election_date" 
                               value="{{ old('election_date', $election->election_date?->format('Y-m-d')) }}" required>
                        @error('election_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-calendar-clock me-2"></i>Calendrier Electoral
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="registration_start">Début Inscriptions <span class="text-danger">*</span></label>
                        <input type="text" class="form-control flatpickr-datetime @error('registration_start') is-invalid @enderror" 
                               id="registration_start" name="registration_start" 
                               value="{{ old('registration_start', $election->registration_start?->format('Y-m-d H:i')) }}" required>
                        @error('registration_start')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="registration_end">Fin Inscriptions <span class="text-danger">*</span></label>
                        <input type="text" class="form-control flatpickr-datetime @error('registration_end') is-invalid @enderror" 
                               id="registration_end" name="registration_end" 
                               value="{{ old('registration_end', $election->registration_end?->format('Y-m-d H:i')) }}" required>
                        @error('registration_end')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="voting_start">Début du Vote</label>
                        <input type="text" class="form-control flatpickr-datetime @error('voting_start') is-invalid @enderror" 
                               id="voting_start" name="voting_start" 
                               value="{{ old('voting_start', $election->voting_start?->format('Y-m-d H:i')) }}">
                        @error('voting_start')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="voting_end">Fin du Vote</label>
                        <input type="text" class="form-control flatpickr-datetime @error('voting_end') is-invalid @enderror" 
                               id="voting_end" name="voting_end" 
                               value="{{ old('voting_end', $election->voting_end?->format('Y-m-d H:i')) }}">
                        @error('voting_end')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-map-marker-outline me-2"></i>Localisation
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="consular_post_id">Poste Consulaire <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('consular_post_id') is-invalid @enderror" 
                                id="consular_post_id" name="consular_post_id" required>
                            @foreach($consularPosts as $post)
                                <option value="{{ $post->id }}" {{ old('consular_post_id', $election->consular_post_id) == $post->id ? 'selected' : '' }}>
                                    {{ $post->name }} ({{ $post->city }}, {{ $post->country }})
                                </option>
                            @endforeach
                        </select>
                        @error('consular_post_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="timezone">Fuseau Horaire</label>
                        <select class="form-select select2 @error('timezone') is-invalid @enderror" 
                                id="timezone" name="timezone">
                            <option value="UTC" {{ old('timezone', $election->timezone) === 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="Europe/Paris" {{ old('timezone', $election->timezone) === 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                            <option value="America/New_York" {{ old('timezone', $election->timezone) === 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                            <option value="Africa/Dakar" {{ old('timezone', $election->timezone ?? 'Africa/Dakar') === 'Africa/Dakar' ? 'selected' : '' }}>Africa/Dakar</option>
                        </select>
                        @error('timezone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div id="voting-stations-container" class="mt-4">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="text-muted mt-2">Chargement des bureaux de vote...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-text-box-outline me-2"></i>Description
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="description">Description Détaillée</label>
                    <div id="description-editor" style="height: 200px;"></div>
                    <input type="hidden" id="description" name="description" value="{{ old('description', $election->description) }}">
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="instructions">Instructions de Vote</label>
                        <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                  id="instructions" name="instructions" rows="3">{{ old('instructions', $election->instructions) }}</textarea>
                        @error('instructions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="requirements">Conditions de Participation</label>
                        <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                  id="requirements" name="requirements" rows="3">{{ old('requirements', $election->requirements) }}</textarea>
                        @error('requirements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-cog-outline me-2"></i>Paramètres
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="max_voters_per_station">Max Électeurs/Bureau</label>
                        <input type="number" class="form-control @error('max_voters_per_station') is-invalid @enderror" 
                               id="max_voters_per_station" name="max_voters_per_station" 
                               value="{{ old('max_voters_per_station', $election->max_voters_per_station ?? 500) }}" 
                               min="50" max="2000">
                        @error('max_voters_per_station')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="min_age">Âge Minimum</label>
                        <input type="number" class="form-control @error('min_age') is-invalid @enderror" 
                               id="min_age" name="min_age" 
                               value="{{ old('min_age', $election->min_age ?? 18) }}" 
                               min="16" max="25">
                        @error('min_age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="status">Statut</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="draft" {{ old('status', $election->status) === 'draft' ? 'selected' : '' }}>Brouillon</option>
                            <option value="scheduled" {{ old('status', $election->status) === 'scheduled' ? 'selected' : '' }}>Programmée</option>
                            <option value="active" {{ old('status', $election->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="in_progress" {{ old('status', $election->status) === 'in_progress' ? 'selected' : '' }}>En cours</option>
                            <option value="completed" {{ old('status', $election->status) === 'completed' ? 'selected' : '' }}>Terminée</option>
                            <option value="cancelled" {{ old('status', $election->status) === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allow_online_registration" 
                                   name="allow_online_registration" value="1" 
                                   {{ old('allow_online_registration', $election->allow_online_registration) ? 'checked' : '' }}>
                            <label class="form-check-label" for="allow_online_registration">
                                Autoriser l'inscription en ligne
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="require_id_verification" 
                                   name="require_id_verification" value="1" 
                                   {{ old('require_id_verification', $election->require_id_verification) ? 'checked' : '' }}>
                            <label class="form-check-label" for="require_id_verification">
                                Exiger la vérification d'identité
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="send_notifications" 
                                   name="send_notifications" value="1" 
                                   {{ old('send_notifications', $election->send_notifications) ? 'checked' : '' }}>
                            <label class="form-check-label" for="send_notifications">
                                Envoyer des notifications automatiques
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('elections.show', $election) }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="mdi mdi-content-save me-1"></i>Mettre à Jour
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
