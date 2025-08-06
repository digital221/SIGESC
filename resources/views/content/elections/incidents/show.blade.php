@extends('layouts/contentNavbarLayout')

@section('title', 'Détails Incident - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
  'resources/assets/vendor/libs/apex-charts/apex-charts.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
  'resources/assets/vendor/libs/apex-charts/apexcharts.js'
])
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Status Timeline Chart
    const timelineData = @json($incident->status_history ?? []);
    if (timelineData.length > 0) {
        const timelineChart = new ApexCharts(document.querySelector("#timelineChart"), {
            series: [{
                name: 'Progression',
                data: timelineData.map((item, index) => ({
                    x: item.date,
                    y: index + 1,
                    status: item.status
                }))
            }],
            chart: {
                type: 'line',
                height: 200,
                toolbar: { show: false }
            },
            stroke: {
                curve: 'stepline',
                width: 3
            },
            colors: ['#696cff'],
            xaxis: {
                type: 'datetime',
                labels: {
                    format: 'dd/MM HH:mm'
                }
            },
            yaxis: {
                labels: {
                    formatter: function(val) {
                        const statuses = ['Signalé', 'Assigné', 'En cours', 'Résolu'];
                        return statuses[val - 1] || '';
                    }
                }
            },
            tooltip: {
                custom: function({series, seriesIndex, dataPointIndex, w}) {
                    const data = w.config.series[0].data[dataPointIndex];
                    return `<div class="p-2">
                        <strong>${data.status}</strong><br>
                        ${new Date(data.x).toLocaleString('fr-FR')}
                    </div>`;
                }
            }
        });
        timelineChart.render();
    }

    // Workflow Actions
    $('.workflow-action').on('click', function(e) {
        e.preventDefault();
        
        const action = $(this).data('action');
        const url = $(this).attr('href');
        const title = $(this).data('title') || 'Confirmer l\'action';
        const text = $(this).data('text') || 'Êtes-vous sûr de vouloir effectuer cette action ?';
        
        let inputField = '';
        if (action === 'assign' || action === 'escalate' || action === 'resolve') {
            inputField = `
                <textarea id="action-notes" class="swal2-textarea" placeholder="Notes ou commentaires..."></textarea>
            `;
        }
        
        Swal.fire({
            title: title,
            text: text,
            html: text + inputField,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, continuer',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-outline-secondary'
            },
            buttonsStyling: false,
            preConfirm: () => {
                const notes = document.getElementById('action-notes');
                return notes ? notes.value : '';
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Traitement en cours...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Send AJAX request
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'PATCH',
                        notes: result.value || ''
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Succès !',
                            text: response.message || 'Action effectuée avec succès',
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Une erreur est survenue';
                        Swal.fire({
                            title: 'Erreur !',
                            text: message,
                            icon: 'error',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        });
                    }
                });
            }
        });
    });

    // Add Evidence Modal
    $('#addEvidenceBtn').on('click', function() {
        Swal.fire({
            title: 'Ajouter une Preuve',
            html: `
                <div class="mb-3">
                    <label for="evidence-file" class="form-label">Fichier</label>
                    <input type="file" id="evidence-file" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.mp4,.mov,.avi">
                </div>
                <div class="mb-3">
                    <label for="evidence-description" class="form-label">Description</label>
                    <textarea id="evidence-description" class="form-control" rows="3" placeholder="Décrivez cette preuve..."></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Ajouter',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-outline-secondary'
            },
            buttonsStyling: false,
            preConfirm: () => {
                const file = document.getElementById('evidence-file').files[0];
                const description = document.getElementById('evidence-description').value;
                
                if (!file) {
                    Swal.showValidationMessage('Veuillez sélectionner un fichier');
                    return false;
                }
                
                return { file, description };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('evidence_file', result.value.file);
                formData.append('description', result.value.description);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                
                $.ajax({
                    url: `{{ route('incidents.add-evidence', $incident->id) }}`,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        toastr.success('Preuve ajoutée avec succès');
                        location.reload();
                    },
                    error: function(xhr) {
                        toastr.error('Erreur lors de l\'ajout de la preuve');
                    }
                });
            }
        });
    });

    // Export functions
    window.exportToPDF = function() {
        window.open(`{{ route('incidents.show', $incident->id) }}?export=pdf`, '_blank');
    };

    window.exportToExcel = function() {
        window.location.href = `{{ route('incidents.show', $incident->id) }}?export=excel`;
    };

    // Print function
    window.printIncident = function() {
        window.print();
    };

    // Auto-refresh for real-time updates
    let autoRefresh = setInterval(function() {
        // Check for status updates
        $.ajax({
            url: `{{ route('incidents.show', $incident->id) }}?ajax=1`,
            method: 'GET',
            success: function(response) {
                if (response.status !== '{{ $incident->status }}') {
                    location.reload();
                }
            }
        });
    }, 30000); // Every 30 seconds

    // Stop auto-refresh when user is inactive
    let inactiveTime = 0;
    $(document).on('mousemove keypress', function() {
        inactiveTime = 0;
    });
    
    setInterval(function() {
        inactiveTime++;
        if (inactiveTime >= 10) { // 5 minutes of inactivity
            clearInterval(autoRefresh);
        }
    }, 30000);
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-alert-circle-outline me-2"></i>Incident {{ $incident->incident_number }}
            </h4>
            <p class="mb-0 text-muted">{{ $incident->title }}</p>
        </div>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="mdi mdi-export me-1"></i>Exporter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:exportToPDF()">
                        <i class="mdi mdi-file-pdf-box me-2"></i>PDF
                    </a></li>
                    <li><a class="dropdown-item" href="javascript:exportToExcel()">
                        <i class="mdi mdi-file-excel-box me-2"></i>Excel
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="javascript:printIncident()">
                        <i class="mdi mdi-printer me-2"></i>Imprimer
                    </a></li>
                </ul>
            </div>
            <a href="{{ route('incidents.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Status and Actions -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Statut de l'Incident</h6>
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge bg-{{ $incident->status_color }} fs-6">
                                    {{ $incident->status_display }}
                                </span>
                                <span class="badge bg-{{ $incident->severity_color }}">
                                    {{ strtoupper($incident->severity) }}
                                </span>
                                <span class="badge bg-{{ $incident->priority_color }}">
                                    Priorité {{ strtoupper($incident->priority) }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @can('manage', $incident)
                                @if($incident->status === 'reported')
                                    <a href="{{ route('incidents.assign', $incident->id) }}" 
                                       class="btn btn-primary btn-sm workflow-action"
                                       data-action="assign"
                                       data-title="Assigner l'Incident"
                                       data-text="Assigner cet incident à un responsable ?">
                                        <i class="mdi mdi-account-check me-1"></i>Assigner
                                    </a>
                                @endif
                                @if(in_array($incident->status, ['assigned', 'investigating']))
                                    <a href="{{ route('incidents.escalate', $incident->id) }}" 
                                       class="btn btn-warning btn-sm workflow-action"
                                       data-action="escalate"
                                       data-title="Escalader l'Incident"
                                       data-text="Escalader vers un niveau supérieur ?">
                                        <i class="mdi mdi-arrow-up me-1"></i>Escalader
                                    </a>
                                @endif
                                @if(in_array($incident->status, ['assigned', 'investigating']))
                                    <a href="{{ route('incidents.resolve', $incident->id) }}" 
                                       class="btn btn-success btn-sm workflow-action"
                                       data-action="resolve"
                                       data-title="Résoudre l'Incident"
                                       data-text="Marquer cet incident comme résolu ?">
                                        <i class="mdi mdi-check me-1"></i>Résoudre
                                    </a>
                                @endif
                            @endcan
                            @can('edit', $incident)
                                @if(in_array($incident->status, ['reported', 'assigned']))
                                    <a href="{{ route('incidents.edit', $incident->id) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="mdi mdi-pencil me-1"></i>Modifier
                                    </a>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="mb-2">Temps de Résolution</h6>
                    @if($incident->status === 'resolved')
                        <h4 class="text-success mb-0">
                            {{ $incident->resolution_time ?? 'N/A' }}
                        </h4>
                        <small class="text-muted">Résolu</small>
                    @else
                        <h4 class="text-warning mb-0">
                            {{ $incident->elapsed_time ?? '0h 0m' }}
                        </h4>
                        <small class="text-muted">En cours</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Information -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-information-outline me-2"></i>Informations Générales
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Numéro</label>
                            <p class="mb-0 fw-medium">{{ $incident->incident_number }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Type</label>
                            <p class="mb-0">{{ $incident->type_display }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Élection</label>
                            <p class="mb-0 fw-medium">{{ $incident->election->title }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Bureau de Vote</label>
                            <p class="mb-0">{{ $incident->votingStation->name }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Date/Heure</label>
                            <p class="mb-0">{{ $incident->occurred_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Signalé par</label>
                            <p class="mb-0">{{ $incident->reportedBy->name ?? 'Système' }}</p>
                        </div>
                        @if($incident->assignedTo)
                            <div class="col-sm-6 mb-3">
                                <label class="form-label text-muted">Assigné à</label>
                                <p class="mb-0">{{ $incident->assignedTo->name }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label text-muted">Date d'assignation</label>
                                <p class="mb-0">{{ $incident->assigned_at ? \Carbon\Carbon::parse($incident->assigned_at)->format('d/m/Y à H:i') : 'N/A' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-chart-timeline me-2"></i>Progression
                    </h5>
                    <small class="text-muted">Temps réel</small>
                </div>
                <div class="card-body">
                    <div id="timelineChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description and Impact -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-text-box-outline me-2"></i>Description
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $incident->description }}</p>
                    
                    @if($incident->impact)
                        <h6 class="mb-2">Impact et Conséquences</h6>
                        <p class="mb-3 text-muted">{{ $incident->impact }}</p>
                    @endif
                    
                    @if($incident->immediate_actions)
                        <h6 class="mb-2">Actions Immédiates</h6>
                        <p class="mb-0 text-muted">{{ $incident->immediate_actions }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-camera-outline me-2"></i>Preuves et Documents
                    </h5>
                    @can('manage', $incident)
                        <button class="btn btn-sm btn-outline-primary" id="addEvidenceBtn">
                            <i class="mdi mdi-plus me-1"></i>Ajouter
                        </button>
                    @endcan
                </div>
                <div class="card-body">
                    @if($incident->evidence_files)
                        @php $evidenceFiles = json_decode($incident->evidence_files, true) ?? []; @endphp
                        @foreach($evidenceFiles as $evidence)
                            <div class="d-flex align-items-center mb-3">
                                @php
                                    $extension = pathinfo($evidence['file'], PATHINFO_EXTENSION);
                                    $icon = match(strtolower($extension)) {
                                        'pdf' => 'mdi-file-pdf-box text-danger',
                                        'doc', 'docx' => 'mdi-file-word-box text-primary',
                                        'jpg', 'jpeg', 'png' => 'mdi-file-image-box text-success',
                                        'mp4', 'mov', 'avi' => 'mdi-file-video-box text-warning',
                                        default => 'mdi-file-document-box text-secondary'
                                    };
                                @endphp
                                <i class="mdi {{ $icon }} me-2 mdi-24px"></i>
                                <div class="flex-grow-1">
                                    <p class="mb-0 fw-medium">{{ basename($evidence['file']) }}</p>
                                    @if(isset($evidence['description']))
                                        <small class="text-muted">{{ $evidence['description'] }}</small>
                                    @endif
                                </div>
                                <a href="{{ Storage::url($evidence['file']) }}" 
                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-eye"></i>
                                </a>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="mdi mdi-file-outline mdi-48px text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucune preuve jointe</p>
                        </div>
                    @endif
                    
                    @if($incident->witnesses)
                        <hr>
                        <h6 class="mb-2">Témoins</h6>
                        <p class="mb-0 text-muted">{{ $incident->witnesses }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Resolution and Notes -->
    @if($incident->status === 'resolved' || $incident->resolution_notes)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-check-circle-outline me-2"></i>Résolution
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($incident->resolution_notes)
                            <h6 class="mb-2">Notes de Résolution</h6>
                            <p class="mb-3">{{ $incident->resolution_notes }}</p>
                        @endif
                        
                        @if($incident->status === 'resolved')
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Résolu le</label>
                                    <p class="mb-0">{{ $incident->resolved_at ? \Carbon\Carbon::parse($incident->resolved_at)->format('d/m/Y à H:i') : 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Résolu par</label>
                                    <p class="mb-0">{{ $incident->resolvedBy->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Activity Timeline -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="mdi mdi-timeline-outline me-2"></i>Historique des Actions
            </h5>
        </div>
        <div class="card-body">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-point timeline-point-danger"></div>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">Incident signalé</h6>
                            <small class="text-muted">{{ $incident->created_at->format('d/m/Y à H:i') }}</small>
                        </div>
                        <p class="mb-0">Signalé par {{ $incident->reportedBy->name ?? 'Système' }}</p>
                    </div>
                </div>
                
                @if($incident->assigned_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-primary"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Incident assigné</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($incident->assigned_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Assigné à {{ $incident->assignedTo->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                @endif
                
                @if($incident->investigation_started_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-info"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Investigation démarrée</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($incident->investigation_started_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Investigation en cours</p>
                        </div>
                    </div>
                @endif
                
                @if($incident->escalated_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-warning"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Incident escaladé</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($incident->escalated_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Escaladé vers un niveau supérieur</p>
                        </div>
                    </div>
                @endif
                
                @if($incident->resolved_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-success"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Incident résolu</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($incident->resolved_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Résolu par {{ $incident->resolvedBy->name ?? 'Système' }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
