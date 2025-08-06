@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Résultat - SIGESC')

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

    // Initialize time picker
    $('.flatpickr-time').flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: 'H:i',
        time_24hr: true
    });

    // Auto-calculate participation rate
    function calculateParticipationRate() {
        const registered = parseInt($('#registered_voters').val()) || 0;
        const totalVotes = parseInt($('#total_votes').val()) || 0;
        
        if (registered > 0) {
            const rate = ((totalVotes / registered) * 100).toFixed(2);
            $('#participation_rate').val(rate);
            
            // Update progress bar
            $('.participation-progress').css('width', rate + '%');
            $('.participation-text').text(rate + '%');
            
            // Color coding
            if (rate >= 70) {
                $('.participation-progress').removeClass('bg-warning bg-danger').addClass('bg-success');
            } else if (rate >= 50) {
                $('.participation-progress').removeClass('bg-success bg-danger').addClass('bg-warning');
            } else {
                $('.participation-progress').removeClass('bg-success bg-warning').addClass('bg-danger');
            }
        }
    }

    // Auto-calculate total votes
    function calculateTotalVotes() {
        let total = 0;
        $('.candidate-votes').each(function() {
            total += parseInt($(this).val()) || 0;
        });
        
        const nullVotes = parseInt($('#null_votes').val()) || 0;
        const blankVotes = parseInt($('#blank_votes').val()) || 0;
        
        total += nullVotes + blankVotes;
        $('#total_votes').val(total);
        
        calculateParticipationRate();
    }

    // Event listeners for calculations
    $('#registered_voters, #null_votes, #blank_votes').on('input', calculateTotalVotes);
    $('.candidate-votes').on('input', calculateTotalVotes);

    // Load candidates on page load
    loadCandidates();

    function loadCandidates() {
        const electionId = $('#election_id').val();
        if (electionId) {
            $.ajax({
                url: `/elections/${electionId}/candidates`,
                method: 'GET',
                success: function(candidates) {
                    let html = '';
                    const existingVotes = @json($votingResult->candidate_votes ?? []);
                    
                    candidates.forEach(function(candidate, index) {
                        const votes = existingVotes[candidate.id] || 0;
                        html += `
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="avatar avatar-sm me-2">
                                                <img src="${candidate.photo_url || '/assets/img/avatars/default.png'}" 
                                                     alt="${candidate.full_name}" class="rounded-circle">
                                            </div>
                                            <div>
                                                <h6 class="mb-0">${candidate.full_name}</h6>
                                                <small class="text-muted">${candidate.party || 'Indépendant'}</small>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Nombre de voix</label>
                                            <input type="number" name="candidate_votes[${candidate.id}]" 
                                                   class="form-control candidate-votes" 
                                                   min="0" value="${votes}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    $('#candidates-container').html(html);
                    
                    // Re-bind event listeners and recalculate
                    $('.candidate-votes').on('input', calculateTotalVotes);
                    calculateTotalVotes();
                },
                error: function() {
                    toastr.error('Erreur lors du chargement des candidats');
                }
            });
        }
    }

    // Form validation
    $('#votingResultForm').on('submit', function(e) {
        const registered = parseInt($('#registered_voters').val()) || 0;
        const total = parseInt($('#total_votes').val()) || 0;
        
        if (total > registered) {
            e.preventDefault();
            toastr.error('Le nombre total de votes ne peut pas dépasser le nombre d\'électeurs inscrits');
            return false;
        }
        
        // Check if all candidates have votes entered
        let hasEmptyVotes = false;
        $('.candidate-votes').each(function() {
            if ($(this).val() === '') {
                hasEmptyVotes = true;
                return false;
            }
        });
        
        if (hasEmptyVotes) {
            e.preventDefault();
            toastr.warning('Veuillez saisir le nombre de voix pour tous les candidats (0 si aucune voix)');
            return false;
        }
    });

    // Auto-save functionality
    let autoSaveInterval;
    function startAutoSave() {
        autoSaveInterval = setInterval(function() {
            const formData = $('#votingResultForm').serialize();
            localStorage.setItem(`voting_result_edit_${{{ $votingResult->id }}}`, formData);
            
            // Show save indicator
            $('.auto-save-indicator').removeClass('d-none').addClass('d-flex');
            setTimeout(function() {
                $('.auto-save-indicator').removeClass('d-flex').addClass('d-none');
            }, 2000);
        }, 30000); // Every 30 seconds
    }

    startAutoSave();

    // Clear auto-save on successful submit
    $('#votingResultForm').on('submit', function() {
        localStorage.removeItem(`voting_result_edit_${{{ $votingResult->id }}}`);
        clearInterval(autoSaveInterval);
    });

    // Status restrictions
    const currentStatus = '{{ $votingResult->status }}';
    if (['validated', 'published'].includes(currentStatus)) {
        // Disable form if validated or published
        $('#votingResultForm input, #votingResultForm select, #votingResultForm textarea').prop('disabled', true);
        $('.btn-submit').prop('disabled', true);
        
        // Show warning
        toastr.warning('Ce résultat ne peut plus être modifié car il a été ' + 
                      (currentStatus === 'validated' ? 'validé' : 'publié'));
    }

    // Initial calculation
    calculateTotalVotes();
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-pencil-outline me-2"></i>Modifier Résultat de Vote
            </h4>
            <p class="mb-0 text-muted">
                {{ $votingResult->election->title }} - {{ $votingResult->votingStation->name }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <div class="auto-save-indicator d-none align-items-center">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                <small class="text-muted">Sauvegarde automatique...</small>
            </div>
            <a href="{{ route('voting-results.show', $votingResult->id) }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-eye me-1"></i>Voir
            </a>
            <a href="{{ route('voting-results.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    @if(in_array($votingResult->status, ['validated', 'published']))
        <div class="alert alert-warning d-flex align-items-center mb-4">
            <i class="mdi mdi-alert-circle-outline me-2"></i>
            <div>
                <strong>Attention :</strong> Ce résultat a été {{ $votingResult->status === 'validated' ? 'validé' : 'publié' }} 
                et ne peut plus être modifié. Contactez un administrateur si des corrections sont nécessaires.
            </div>
        </div>
    @endif

    @if($votingResult->status === 'rejected')
        <div class="alert alert-danger d-flex align-items-center mb-4">
            <i class="mdi mdi-close-circle-outline me-2"></i>
            <div>
                <strong>Résultat rejeté :</strong> {{ $votingResult->rejection_reason ?? 'Aucune raison spécifiée' }}
            </div>
        </div>
    @endif

    <!-- Progress Indicator -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Statut actuel</h6>
                <span class="badge bg-{{ $votingResult->status_color }}">{{ $votingResult->status_display }}</span>
            </div>
            <div class="progress" style="height: 6px;">
                @php
                    $progress = match($votingResult->status) {
                        'draft' => 25,
                        'submitted' => 50,
                        'validated' => 75,
                        'published' => 100,
                        'rejected' => 25,
                        default => 25
                    };
                @endphp
                <div class="progress-bar bg-{{ $votingResult->status_color }}" role="progressbar" style="width: {{ $progress }}%"></div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="{{ $votingResult->status === 'draft' ? 'text-primary fw-medium' : 'text-muted' }}">Brouillon</small>
                <small class="{{ $votingResult->status === 'submitted' ? 'text-primary fw-medium' : 'text-muted' }}">Soumis</small>
                <small class="{{ $votingResult->status === 'validated' ? 'text-primary fw-medium' : 'text-muted' }}">Validé</small>
                <small class="{{ $votingResult->status === 'published' ? 'text-primary fw-medium' : 'text-muted' }}">Publié</small>
            </div>
        </div>
    </div>

    <form id="votingResultForm" action="{{ route('voting-results.update', $votingResult->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- General Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-information-outline me-2"></i>Informations Générales
                </h5>
                <span class="badge bg-light-primary">Obligatoire</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="election_id">Élection <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('election_id') is-invalid @enderror" 
                                id="election_id" name="election_id" required>
                            @foreach($elections as $election)
                                <option value="{{ $election->id }}" {{ $votingResult->election_id == $election->id ? 'selected' : '' }}>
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
                            @foreach($votingStations as $station)
                                <option value="{{ $station->id }}" {{ $votingResult->voting_station_id == $station->id ? 'selected' : '' }}>
                                    {{ $station->name }} - {{ $station->city }}
                                </option>
                            @endforeach
                        </select>
                        @error('voting_station_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="registered_voters">Électeurs Inscrits <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('registered_voters') is-invalid @enderror" 
                               id="registered_voters" name="registered_voters" 
                               value="{{ old('registered_voters', $votingResult->registered_voters) }}" min="0" required>
                        @error('registered_voters')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="total_votes">Total Votes</label>
                        <input type="number" class="form-control" id="total_votes" name="total_votes" 
                               value="{{ old('total_votes', $votingResult->total_votes) }}" readonly>
                        <small class="text-muted">Calculé automatiquement</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="participation_rate">Taux de Participation (%)</label>
                        <input type="number" class="form-control" id="participation_rate" name="participation_rate" 
                               value="{{ old('participation_rate', $votingResult->participation_rate) }}" step="0.01" readonly>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar participation-progress" role="progressbar" 
                                 style="width: {{ $votingResult->participation_rate }}%"></div>
                        </div>
                        <small class="participation-text text-muted">{{ number_format($votingResult->participation_rate, 1) }}%</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="opening_time">Heure d'Ouverture</label>
                        <input type="time" class="form-control flatpickr-time @error('opening_time') is-invalid @enderror" 
                               id="opening_time" name="opening_time" 
                               value="{{ old('opening_time', $votingResult->opening_time ? \Carbon\Carbon::parse($votingResult->opening_time)->format('H:i') : '') }}">
                        @error('opening_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="closing_time">Heure de Fermeture</label>
                        <input type="time" class="form-control flatpickr-time @error('closing_time') is-invalid @enderror" 
                               id="closing_time" name="closing_time" 
                               value="{{ old('closing_time', $votingResult->closing_time ? \Carbon\Carbon::parse($votingResult->closing_time)->format('H:i') : '') }}">
                        @error('closing_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Candidates Results -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-group-outline me-2"></i>Résultats par Candidat
                </h5>
            </div>
            <div class="card-body">
                <div class="row" id="candidates-container">
                    <!-- Candidates will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Vote Details -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-vote-outline me-2"></i>Détails des Votes
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="null_votes">Votes Nuls</label>
                        <input type="number" class="form-control @error('null_votes') is-invalid @enderror" 
                               id="null_votes" name="null_votes" 
                               value="{{ old('null_votes', $votingResult->null_votes) }}" min="0">
                        @error('null_votes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="blank_votes">Votes Blancs</label>
                        <input type="number" class="form-control @error('blank_votes') is-invalid @enderror" 
                               id="blank_votes" name="blank_votes" 
                               value="{{ old('blank_votes', $votingResult->blank_votes) }}" min="0">
                        @error('blank_votes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="notes">Notes et Observations</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" name="notes" rows="3" 
                              placeholder="Observations particulières, incidents, etc.">{{ old('notes', $votingResult->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-outline me-2"></i>Documents Justificatifs
                </h5>
            </div>
            <div class="card-body">
                <!-- Existing Documents -->
                @if($votingResult->official_report || $votingResult->additional_documents)
                    <div class="mb-4">
                        <h6 class="mb-3">Documents actuels</h6>
                        
                        @if($votingResult->official_report)
                            <div class="d-flex align-items-center justify-content-between mb-2 p-2 border rounded">
                                <div class="d-flex align-items-center">
                                    <i class="mdi mdi-file-pdf-box text-danger me-2 mdi-24px"></i>
                                    <div>
                                        <p class="mb-0 fw-medium">Procès-Verbal Officiel</p>
                                        <small class="text-muted">{{ basename($votingResult->official_report) }}</small>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ Storage::url($votingResult->official_report) }}" 
                                       target="_blank" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="removeDocument('official_report')">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                        
                        @if($votingResult->additional_documents)
                            @php $additionalDocs = json_decode($votingResult->additional_documents, true) ?? []; @endphp
                            @foreach($additionalDocs as $index => $doc)
                                <div class="d-flex align-items-center justify-content-between mb-2 p-2 border rounded">
                                    <div class="d-flex align-items-center">
                                        <i class="mdi mdi-file-document text-primary me-2"></i>
                                        <span>{{ basename($doc) }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ Storage::url($doc) }}" target="_blank" 
                                           class="btn btn-sm btn-outline-primary me-1">
                                            <i class="mdi mdi-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="removeAdditionalDocument({{ $index }})">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endif

                <!-- New Documents -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="official_report">
                            {{ $votingResult->official_report ? 'Remplacer le ' : '' }}Procès-Verbal Officiel
                        </label>
                        <input type="file" class="form-control @error('official_report') is-invalid @enderror" 
                               id="official_report" name="official_report" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">PDF, JPG, PNG - Max 5MB</small>
                        @error('official_report')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="additional_documents">Ajouter Documents Supplémentaires</label>
                        <input type="file" class="form-control @error('additional_documents') is-invalid @enderror" 
                               id="additional_documents" name="additional_documents[]" multiple 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <small class="text-muted">Plusieurs fichiers autorisés</small>
                        @error('additional_documents')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('voting-results.show', $votingResult->id) }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <div class="d-flex gap-2">
                        @if(!in_array($votingResult->status, ['validated', 'published']))
                            <button type="submit" name="action" value="draft" class="btn btn-outline-primary btn-submit">
                                <i class="mdi mdi-content-save me-1"></i>Sauvegarder
                            </button>
                            @if($votingResult->status === 'draft')
                                <button type="submit" name="action" value="submit" class="btn btn-primary btn-submit">
                                    <i class="mdi mdi-send me-1"></i>Soumettre
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Hidden inputs for document removal -->
<form id="removeDocumentForm" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function removeDocument(type) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        // Add hidden input to mark document for removal
        $('#votingResultForm').append(`<input type="hidden" name="remove_${type}" value="1">`);
        
        // Hide the document display
        $(event.target).closest('.d-flex').hide();
        
        toastr.success('Document marqué pour suppression');
    }
}

function removeAdditionalDocument(index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        // Add hidden input to mark document for removal
        $('#votingResultForm').append(`<input type="hidden" name="remove_additional_${index}" value="1">`);
        
        // Hide the document display
        $(event.target).closest('.d-flex').hide();
        
        toastr.success('Document marqué pour suppression');
    }
}
</script>
@endsection
