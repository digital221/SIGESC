@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Observateur - SIGESC')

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

    // Status-based restrictions
    const currentStatus = '{{ $observer->status }}';
    const isRevoked = currentStatus === 'revoked';
    
    if (isRevoked) {
        $('input, select, textarea').not('[name="_token"], [name="_method"], [name="notes"]').prop('disabled', true);
        $('.btn-submit').prop('disabled', true);
        toastr.warning('Cet observateur a été révoqué. Modifications limitées.');
    }

    // Observer type change handler
    $('#observer_type').on('change', function() {
        const type = $(this).val();
        updateAccessLevelOptions(type);
    });

    function updateAccessLevelOptions(type) {
        const accessLevelField = $('#access_level');
        const currentValue = accessLevelField.val();
        
        accessLevelField.empty();
        
        let options = [];
        switch(type) {
            case 'international':
                options = [
                    { value: 'full', text: 'Accès Complet' },
                    { value: 'advanced', text: 'Accès Avancé' },
                    { value: 'basic', text: 'Accès de Base' }
                ];
                break;
            case 'national':
                options = [
                    { value: 'advanced', text: 'Accès Avancé' },
                    { value: 'basic', text: 'Accès de Base' }
                ];
                break;
            default:
                options = [{ value: 'basic', text: 'Accès de Base' }];
        }
        
        options.forEach(option => {
            accessLevelField.append(`<option value="${option.value}">${option.text}</option>`);
        });
        
        if (currentValue && accessLevelField.find(`option[value="${currentValue}"]`).length > 0) {
            accessLevelField.val(currentValue);
        }
        
        accessLevelField.trigger('change');
    }

    // Election change handler
    $('#election_id').on('change', function() {
        const electionId = $(this).val();
        if (electionId) {
            loadVotingStations(electionId);
        }
    });

    function loadVotingStations(electionId) {
        $.ajax({
            url: `/elections/${electionId}/voting-stations`,
            method: 'GET',
            success: function(stations) {
                let html = '<h6 class="mb-3">Bureaux de Vote</h6><div class="row">';
                
                const currentStations = @json($observer->votingStations->pluck('id')->toArray());
                
                stations.forEach(function(station) {
                    const isChecked = currentStations.includes(station.id) ? 'checked' : '';
                    html += `
                        <div class="col-md-6 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="voting_stations[]" value="${station.id}" 
                                       id="station_${station.id}" ${isChecked}>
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
            }
        });
    }

    // Form validation
    $('#observerForm').on('submit', function(e) {
        if (isRevoked) {
            e.preventDefault();
            toastr.error('Impossible de modifier un observateur révoqué');
            return false;
        }
        
        let isValid = true;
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
        
        if (!isValid) {
            e.preventDefault();
            toastr.error('Veuillez remplir tous les champs obligatoires');
            return false;
        }
        
        $('.btn-submit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Mise à jour...');
    });

    // Initialize
    updateAccessLevelOptions($('#observer_type').val());
    
    const currentElectionId = $('#election_id').val();
    if (currentElectionId) {
        loadVotingStations(currentElectionId);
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
                <i class="mdi mdi-account-edit-outline me-2"></i>Modifier Observateur
            </h4>
            <p class="mb-0 text-muted">{{ $observer->full_name }} - {{ $observer->observer_number }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-{{ $observer->status === 'accredited' ? 'success' : ($observer->status === 'pending' ? 'warning' : 'danger') }} fs-6">
                {{ ucfirst($observer->status) }}
            </span>
            <a href="{{ route('observers.show', $observer) }}" class="btn btn-outline-info">
                <i class="mdi mdi-eye me-1"></i>Voir
            </a>
            <a href="{{ route('observers.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    @if($observer->status === 'revoked')
    <div class="alert alert-danger mb-4">
        <i class="mdi mdi-alert-circle-outline me-2"></i>
        <strong>Observateur Révoqué</strong> - Modifications limitées aux notes administratives uniquement.
    </div>
    @endif

    <form id="observerForm" action="{{ route('observers.update', $observer) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-outline me-2"></i>Informations Personnelles
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label" for="full_name">Nom Complet <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                               id="full_name" name="full_name" value="{{ old('full_name', $observer->full_name) }}" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Numéro d'Observateur</label>
                        <input type="text" class="form-control" value="{{ $observer->observer_number }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $observer->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $observer->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="nationality">Nationalité</label>
                        <input type="text" class="form-control @error('nationality') is-invalid @enderror" 
                               id="nationality" name="nationality" value="{{ old('nationality', $observer->nationality) }}">
                        @error('nationality')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="id_number">Numéro d'Identité</label>
                        <input type="text" class="form-control @error('id_number') is-invalid @enderror" 
                               id="id_number" name="id_number" value="{{ old('id_number', $observer->id_number) }}">
                        @error('id_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="observer_type">Type d'Observateur <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('observer_type') is-invalid @enderror" 
                                id="observer_type" name="observer_type" required>
                            <option value="national" {{ old('observer_type', $observer->observer_type) === 'national' ? 'selected' : '' }}>National</option>
                            <option value="international" {{ old('observer_type', $observer->observer_type) === 'international' ? 'selected' : '' }}>International</option>
                            <option value="media" {{ old('observer_type', $observer->observer_type) === 'media' ? 'selected' : '' }}>Média</option>
                            <option value="civil_society" {{ old('observer_type', $observer->observer_type) === 'civil_society' ? 'selected' : '' }}>Société Civile</option>
                            <option value="political_party" {{ old('observer_type', $observer->observer_type) === 'political_party' ? 'selected' : '' }}>Parti Politique</option>
                            <option value="independent" {{ old('observer_type', $observer->observer_type) === 'independent' ? 'selected' : '' }}>Indépendant</option>
                        </select>
                        @error('observer_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="access_level">Niveau d'Accès</label>
                        <select class="form-select select2 @error('access_level') is-invalid @enderror" 
                                id="access_level" name="access_level">
                            <option value="basic" {{ old('access_level', $observer->access_level) === 'basic' ? 'selected' : '' }}>Accès de Base</option>
                            <option value="advanced" {{ old('access_level', $observer->access_level) === 'advanced' ? 'selected' : '' }}>Accès Avancé</option>
                            <option value="full" {{ old('access_level', $observer->access_level) === 'full' ? 'selected' : '' }}>Accès Complet</option>
                        </select>
                        @error('access_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label" for="organization">Organisation <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('organization') is-invalid @enderror" 
                               id="organization" name="organization" value="{{ old('organization', $observer->organization) }}" required>
                        @error('organization')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="position">Fonction</label>
                        <input type="text" class="form-control @error('position') is-invalid @enderror" 
                               id="position" name="position" value="{{ old('position', $observer->position) }}">
                        @error('position')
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
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="election_id">Élection <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('election_id') is-invalid @enderror" 
                                id="election_id" name="election_id" required>
                            @foreach($elections as $election)
                                <option value="{{ $election->id }}" {{ old('election_id', $observer->election_id) == $election->id ? 'selected' : '' }}>
                                    {{ $election->title }} ({{ $election->election_date->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('election_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="accreditation_date">Date d'Accréditation</label>
                        <input type="text" class="form-control flatpickr-date @error('accreditation_date') is-invalid @enderror" 
                               id="accreditation_date" name="accreditation_date" 
                               value="{{ old('accreditation_date', $observer->accreditation_date?->format('Y-m-d')) }}">
                        @error('accreditation_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div id="voting_stations_container" class="mt-4">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="text-muted mt-2">Chargement des bureaux de vote...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-note-text-outline me-2"></i>Notes et Exigences
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="special_requirements">Exigences Spéciales</label>
                    <textarea class="form-control @error('special_requirements') is-invalid @enderror" 
                              id="special_requirements" name="special_requirements" rows="3">{{ old('special_requirements', $observer->special_requirements) }}</textarea>
                    @error('special_requirements')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="notes">Notes Administratives</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" name="notes" rows="3">{{ old('notes', $observer->notes) }}</textarea>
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
                    <a href="{{ route('observers.show', $observer) }}" class="btn btn-outline-secondary">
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
