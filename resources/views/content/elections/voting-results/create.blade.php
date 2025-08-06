@extends('layouts/contentNavbarLayout')

@section('title', 'Nouveau Résultat de Vote - SIGESC')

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

    // Load candidates based on election selection
    $('#election_id').on('change', function() {
        const electionId = $(this).val();
        if (electionId) {
            $.ajax({
                url: `/elections/${electionId}/candidates`,
                method: 'GET',
                success: function(candidates) {
                    let html = '';
                    candidates.forEach(function(candidate, index) {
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
                                                   min="0" placeholder="0" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    $('#candidates-container').html(html);
                    
                    // Re-bind event listeners
                    $('.candidate-votes').on('input', calculateTotalVotes);
                },
                error: function() {
                    toastr.error('Erreur lors du chargement des candidats');
                }
            });
        } else {
            $('#candidates-container').empty();
        }
    });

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
            localStorage.setItem('voting_result_draft', formData);
            
            // Show save indicator
            $('.auto-save-indicator').removeClass('d-none').addClass('d-flex');
            setTimeout(function() {
                $('.auto-save-indicator').removeClass('d-flex').addClass('d-none');
            }, 2000);
        }, 30000); // Every 30 seconds
    }

    // Load draft if exists
    const draft = localStorage.getItem('voting_result_draft');
    if (draft) {
        // Parse and populate form
        const params = new URLSearchParams(draft);
        params.forEach((value, key) => {
            const input = $(`[name="${key}"]`);
            if (input.length) {
                input.val(value).trigger('change');
            }
        });
        
        toastr.info('Brouillon restauré automatiquement');
    }

    startAutoSave();

    // Clear draft on successful submit
    $('#votingResultForm').on('submit', function() {
        localStorage.removeItem('voting_result_draft');
        clearInterval(autoSaveInterval);
    });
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
                                <img src="{{ Auth::user()->avatar ?? asset('assets/img/avatars/1.png') }}" 
                                     alt="{{ Auth::user()->name }}" class="rounded-circle">
                            </div>
                            <div>
                                <h4 class="text-white mb-1">
                                    <i class="mdi mdi-chart-box-outline me-2"></i>Nouveau Résultat de Vote
                                </h4>
                                <p class="text-white-50 mb-0">Saisir les résultats officiels d'un bureau de vote</p>
                                <small class="text-white-75">
                                    <i class="mdi mdi-account me-1"></i>{{ Auth::user()->name }} • 
                                    <i class="mdi mdi-clock-outline me-1"></i>{{ now()->format('d/m/Y à H:i') }}
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <div class="auto-save-indicator d-none align-items-center">
                                <div class="spinner-border spinner-border-sm text-white me-2" role="status"></div>
                                <small class="text-white-75">Sauvegarde automatique...</small>
                            </div>
                            <a href="{{ route('voting-results.index') }}" class="btn btn-outline-light">
                                <i class="mdi mdi-arrow-left me-1"></i>
                                Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Indicator -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Progression de la saisie</h6>
                <span class="badge bg-primary">Étape 1/3</span>
            </div>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar" role="progressbar" style="width: 33%"></div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-primary fw-medium">Informations générales</small>
                <small class="text-muted">Candidats</small>
                <small class="text-muted">Validation</small>
            </div>
        </div>
    </div>

    <form id="votingResultForm" action="{{ route('voting-results.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Section 1: Informations Générales -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-information-outline me-2 text-primary"></i>
                    Informations Générales
                </h5>
                <p class="card-subtitle text-muted mb-0">Sélection de l'élection et du bureau de vote</p>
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
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select select2 @error('voting_station_id') is-invalid @enderror" 
                                    id="voting_station_id" name="voting_station_id" required>
                                <option value="">Sélectionner un bureau</option>
                                @foreach($votingStations as $station)
                                    <option value="{{ $station->id }}" {{ old('voting_station_id') == $station->id ? 'selected' : '' }}>
                                        {{ $station->name }} - {{ $station->city }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="voting_station_id">Bureau de Vote *</label>
                        </div>
                        @error('voting_station_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control @error('registered_voters') is-invalid @enderror" 
                                   id="registered_voters" name="registered_voters" 
                                   value="{{ old('registered_voters') }}" min="0" required>
                            <label for="registered_voters">Électeurs Inscrits *</label>
                        </div>
                        @error('registered_voters')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-information-outline text-info me-1"></i>
                            Nombre total d'électeurs inscrits dans ce bureau
                        </small>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control" id="total_votes" name="total_votes" 
                                   value="{{ old('total_votes') }}" readonly>
                            <label for="total_votes">Total Votes</label>
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-calculator text-warning me-1"></i>
                            Calculé automatiquement
                        </small>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control" id="participation_rate" name="participation_rate" 
                                   value="{{ old('participation_rate') }}" step="0.01" readonly>
                            <label for="participation_rate">Taux de Participation (%)</label>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar participation-progress" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="participation-text text-muted">0%</small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="time" class="form-control flatpickr-time @error('opening_time') is-invalid @enderror" 
                                   id="opening_time" name="opening_time" value="{{ old('opening_time', '08:00') }}">
                            <label for="opening_time">Heure d'Ouverture</label>
                        </div>
                        @error('opening_time')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="time" class="form-control flatpickr-time @error('closing_time') is-invalid @enderror" 
                                   id="closing_time" name="closing_time" value="{{ old('closing_time', '18:00') }}">
                            <label for="closing_time">Heure de Fermeture</label>
                        </div>
                        @error('closing_time')
                            <div class="form-text text-danger">{{ $message }}</div>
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
                    <div class="col-12 text-center py-4">
                        <i class="mdi mdi-account-search mdi-48px text-muted mb-3"></i>
                        <p class="text-muted">Sélectionnez d'abord une élection pour voir les candidats</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Détails des Votes -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-vote-outline me-2 text-primary"></i>
                    Détails des Votes
                </h5>
                <p class="card-subtitle text-muted mb-0">Votes nuls, blancs et observations</p>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control @error('null_votes') is-invalid @enderror" 
                                   id="null_votes" name="null_votes" value="{{ old('null_votes', 0) }}" min="0">
                            <label for="null_votes">Votes Nuls</label>
                        </div>
                        @error('null_votes')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-close-circle-outline text-danger me-1"></i>
                            Bulletins non valides ou détériorés
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control @error('blank_votes') is-invalid @enderror" 
                                   id="blank_votes" name="blank_votes" value="{{ old('blank_votes', 0) }}" min="0">
                            <label for="blank_votes">Votes Blancs</label>
                        </div>
                        @error('blank_votes')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-checkbox-blank-outline text-warning me-1"></i>
                            Bulletins vides ou sans choix
                        </small>
                    </div>

                    <div class="col-12">
                        <div class="form-floating form-floating-outline">
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Observations particulières, incidents, etc." style="height: 120px;">{{ old('notes') }}</textarea>
                            <label for="notes">Notes et Observations</label>
                        </div>
                        @error('notes')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-note-text-outline text-info me-1"></i>
                            Décrivez tout incident ou observation importante pendant le vote
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Documents Justificatifs -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-file-document-outline me-2 text-primary"></i>
                    Documents Justificatifs
                </h5>
                <p class="card-subtitle text-muted mb-0">Procès-verbaux et pièces justificatives</p>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="file" class="form-control @error('official_report') is-invalid @enderror" 
                                   id="official_report" name="official_report" accept=".pdf,.jpg,.jpeg,.png">
                            <label for="official_report">Procès-Verbal Officiel</label>
                        </div>
                        @error('official_report')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-file-pdf-box text-danger me-1"></i>
                            PDF, JPG, PNG - Max 5MB
                        </small>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="file" class="form-control @error('additional_documents') is-invalid @enderror" 
                                   id="additional_documents" name="additional_documents[]" multiple 
                                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            <label for="additional_documents">Documents Supplémentaires</label>
                        </div>
                        @error('additional_documents')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="mdi mdi-file-multiple text-info me-1"></i>
                            Plusieurs fichiers autorisés
                        </small>
                    </div>
                </div>

                <!-- Informations importantes -->
                <div class="alert alert-info mt-3">
                    <div class="d-flex align-items-start">
                        <i class="mdi mdi-information-outline me-2 mt-1"></i>
                        <div>
                            <h6 class="alert-heading mb-1">Documents requis</h6>
                            <p class="mb-0">Le procès-verbal officiel signé est obligatoire pour valider les résultats. Les documents supplémentaires peuvent inclure des photos des bulletins, des rapports d'incidents, etc.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('voting-results.index') }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="draft" class="btn btn-outline-primary">
                            <i class="mdi mdi-content-save me-1"></i>Sauvegarder en Brouillon
                        </button>
                        <button type="submit" name="action" value="submit" class="btn btn-primary">
                            <i class="mdi mdi-send me-1"></i>Soumettre les Résultats
                        </button>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="mdi mdi-shield-check text-success me-1"></i>
                        Vos données sont sauvegardées automatiquement toutes les 30 secondes
                    </small>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
