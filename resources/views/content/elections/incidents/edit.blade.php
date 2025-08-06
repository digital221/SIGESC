@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Incident - SIGESC')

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
        locale: 'fr'
    });

    // Severity change handler
    $('#severity').on('change', function() {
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
        }
    }

    // Auto-save functionality
    let autoSaveInterval = setInterval(function() {
        const formData = $('#incidentForm').serialize();
        localStorage.setItem(`incident_edit_${{{ $incident->id }}}`, formData);
        
        $('.auto-save-indicator').removeClass('d-none').addClass('d-flex');
        setTimeout(function() {
            $('.auto-save-indicator').removeClass('d-flex').addClass('d-none');
        }, 2000);
    }, 30000);

    // Form validation
    $('#incidentForm').on('submit', function(e) {
        localStorage.removeItem(`incident_edit_${{{ $incident->id }}}`);
        clearInterval(autoSaveInterval);
        
        $('.btn-submit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Mise à jour...');
    });

    // Status restrictions
    const currentStatus = '{{ $incident->status }}';
    if (['resolved', 'closed'].includes(currentStatus)) {
        $('#incidentForm input, #incidentForm select, #incidentForm textarea').prop('disabled', true);
        $('.btn-submit').prop('disabled', true);
        toastr.warning('Cet incident ne peut plus être modifié');
    }

    // Remove evidence file function
    window.removeEvidenceFile = function(index) {
        if (confirm('Supprimer cette preuve ?')) {
            $('#incidentForm').append(`<input type="hidden" name="remove_evidence_${index}" value="1">`);
            $(`.evidence-file-${index}`).hide();
            toastr.success('Preuve marquée pour suppression');
        }
    };

    updateSeverityIndicator();
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-pencil-outline me-2"></i>Modifier Incident
            </h4>
            <p class="mb-0 text-muted">{{ $incident->incident_number }} - {{ $incident->title }}</p>
        </div>
        <div class="d-flex gap-2">
            <div class="auto-save-indicator d-none align-items-center">
                <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                <small class="text-muted">Sauvegarde...</small>
            </div>
            <a href="{{ route('incidents.show', $incident->id) }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-eye me-1"></i>Voir
            </a>
            <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    @if(in_array($incident->status, ['resolved', 'closed']))
        <div class="alert alert-warning d-flex align-items-center mb-4">
            <i class="mdi mdi-alert-circle-outline me-2"></i>
            <div>
                <strong>Attention :</strong> Cet incident a été {{ $incident->status === 'resolved' ? 'résolu' : 'fermé' }} 
                et ne peut plus être modifié.
            </div>
        </div>
    @endif

    <!-- Progress Indicator -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Statut actuel</h6>
                <span class="badge bg-{{ $incident->status_color }}">{{ $incident->status_display }}</span>
            </div>
            <div class="progress" style="height: 6px;">
                @php
                    $progress = match($incident->status) {
                        'reported' => 25,
                        'assigned' => 50,
                        'investigating' => 75,
                        'resolved' => 100,
                        default => 25
                    };
                @endphp
                <div class="progress-bar bg-{{ $incident->status_color }}" role="progressbar" style="width: {{ $progress }}%"></div>
            </div>
        </div>
    </div>

    <form id="incidentForm" action="{{ route('incidents.update', $incident->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-information-outline me-2"></i>Informations de Base
                </h5>
                <span class="badge severity-indicator bg-{{ $incident->severity_color }}">
                    {{ strtoupper($incident->severity) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label" for="title">Titre de l'Incident <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $incident->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Numéro d'Incident</label>
                        <input type="text" class="form-control" value="{{ $incident->incident_number }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="type">Type d'Incident <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="technical" {{ old('type', $incident->type) === 'technical' ? 'selected' : '' }}>Technique</option>
                            <option value="procedural" {{ old('type', $incident->type) === 'procedural' ? 'selected' : '' }}>Procédural</option>
                            <option value="security" {{ old('type', $incident->type) === 'security' ? 'selected' : '' }}>Sécurité</option>
                            <option value="fraud" {{ old('type', $incident->type) === 'fraud' ? 'selected' : '' }}>Fraude</option>
                            <option value="material" {{ old('type', $incident->type) === 'material' ? 'selected' : '' }}>Matériel</option>
                            <option value="other" {{ old('type', $incident->type) === 'other' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="severity">Niveau de Gravité <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('severity') is-invalid @enderror" id="severity" name="severity" required>
                            <option value="low" {{ old('severity', $incident->severity) === 'low' ? 'selected' : '' }}>Faible</option>
                            <option value="medium" {{ old('severity', $incident->severity) === 'medium' ? 'selected' : '' }}>Moyen</option>
                            <option value="high" {{ old('severity', $incident->severity) === 'high' ? 'selected' : '' }}>Élevé</option>
                            <option value="critical" {{ old('severity', $incident->severity) === 'critical' ? 'selected' : '' }}>Critique</option>
                        </select>
                        @error('severity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="election_id">Élection <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('election_id') is-invalid @enderror" id="election_id" name="election_id" required>
                            @foreach($elections as $election)
                                <option value="{{ $election->id }}" {{ old('election_id', $incident->election_id) == $election->id ? 'selected' : '' }}>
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
                        <select class="form-select select2 @error('voting_station_id') is-invalid @enderror" id="voting_station_id" name="voting_station_id" required>
                            @foreach($votingStations as $station)
                                <option value="{{ $station->id }}" {{ old('voting_station_id', $incident->voting_station_id) == $station->id ? 'selected' : '' }}>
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
                               id="occurred_at" name="occurred_at" 
                               value="{{ old('occurred_at', $incident->occurred_at->format('Y-m-d H:i')) }}" required>
                        @error('occurred_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="priority">Priorité</label>
                        <select class="form-select select2 @error('priority') is-invalid @enderror" id="priority" name="priority">
                            <option value="low" {{ old('priority', $incident->priority) === 'low' ? 'selected' : '' }}>Basse</option>
                            <option value="medium" {{ old('priority', $incident->priority) === 'medium' ? 'selected' : '' }}>Normale</option>
                            <option value="high" {{ old('priority', $incident->priority) === 'high' ? 'selected' : '' }}>Haute</option>
                            <option value="urgent" {{ old('priority', $incident->priority) === 'urgent' ? 'selected' : '' }}>Urgente</option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                    <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="5" required>{{ old('description', $incident->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="impact">Impact</label>
                    <textarea class="form-control @error('impact') is-invalid @enderror" 
                              id="impact" name="impact" rows="3">{{ old('impact', $incident->impact) }}</textarea>
                    @error('impact')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="immediate_actions">Actions Immédiates</label>
                    <textarea class="form-control @error('immediate_actions') is-invalid @enderror" 
                              id="immediate_actions" name="immediate_actions" rows="3">{{ old('immediate_actions', $incident->immediate_actions) }}</textarea>
                    @error('immediate_actions')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Evidence Files -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-camera-outline me-2"></i>Preuves
                </h5>
            </div>
            <div class="card-body">
                @if($incident->evidence_files)
                    <div class="mb-4">
                        <h6 class="mb-3">Preuves actuelles</h6>
                        @php $evidenceFiles = json_decode($incident->evidence_files, true) ?? []; @endphp
                        @foreach($evidenceFiles as $index => $evidence)
                            <div class="d-flex align-items-center justify-content-between mb-2 p-2 border rounded evidence-file-{{ $index }}">
                                <div class="d-flex align-items-center">
                                    <i class="mdi mdi-file-document text-primary me-2"></i>
                                    <span>{{ basename($evidence['file']) }}</span>
                                </div>
                                <div>
                                    <a href="{{ Storage::url($evidence['file']) }}" target="_blank" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeEvidenceFile({{ $index }})">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label" for="new_evidence_files">Ajouter Nouvelles Preuves</label>
                    <input type="file" class="form-control @error('new_evidence_files') is-invalid @enderror" 
                           id="new_evidence_files" name="new_evidence_files[]" multiple 
                           accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.mp4,.mov,.avi">
                    <small class="text-muted">Formats: JPG, PNG, PDF, DOC, MP4, MOV, AVI - Max 10MB</small>
                    @error('new_evidence_files')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="witnesses">Témoins</label>
                        <textarea class="form-control @error('witnesses') is-invalid @enderror" 
                                  id="witnesses" name="witnesses" rows="3">{{ old('witnesses', $incident->witnesses) }}</textarea>
                        @error('witnesses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="additional_info">Informations Complémentaires</label>
                        <textarea class="form-control @error('additional_info') is-invalid @enderror" 
                                  id="additional_info" name="additional_info" rows="3">{{ old('additional_info', $incident->additional_info) }}</textarea>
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
                    <i class="mdi mdi-account-check-outline me-2"></i>Assignation
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="assigned_to">Assigner à</label>
                        <select class="form-select select2 @error('assigned_to') is-invalid @enderror" id="assigned_to" name="assigned_to">
                            <option value="">Non assigné</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assigned_to', $incident->assigned_to) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->roles->first()->name ?? 'Employee' }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="expected_resolution">Résolution Attendue</label>
                        <input type="text" class="form-control flatpickr-datetime @error('expected_resolution') is-invalid @enderror" 
                               id="expected_resolution" name="expected_resolution" 
                               value="{{ old('expected_resolution', $incident->expected_resolution ? $incident->expected_resolution->format('Y-m-d H:i') : '') }}">
                        @error('expected_resolution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="resolution_notes">Notes de Résolution</label>
                    <textarea class="form-control @error('resolution_notes') is-invalid @enderror" 
                              id="resolution_notes" name="resolution_notes" rows="3">{{ old('resolution_notes', $incident->resolution_notes) }}</textarea>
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
                    <a href="{{ route('incidents.show', $incident->id) }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <div class="d-flex gap-2">
                        @if(!in_array($incident->status, ['resolved', 'closed']))
                            <button type="submit" name="action" value="update" class="btn btn-primary btn-submit">
                                <i class="mdi mdi-content-save me-1"></i>Mettre à Jour
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
