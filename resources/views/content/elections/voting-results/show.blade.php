@extends('layouts/contentNavbarLayout')

@section('title', 'Détails Résultat - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/apex-charts/apex-charts.scss',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/apex-charts/apexcharts.js',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'
])
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Results Distribution Chart
    const resultsData = @json($votingResult->candidate_votes ?? []);
    const candidateNames = @json($candidates->pluck('full_name') ?? []);
    const candidateVotes = Object.values(resultsData);
    
    if (candidateVotes.length > 0) {
        const resultsChart = new ApexCharts(document.querySelector("#resultsChart"), {
            series: candidateVotes,
            chart: {
                type: 'donut',
                height: 300
            },
            labels: candidateNames,
            colors: ['#696cff', '#03c3ec', '#71dd37', '#ff3e1d', '#ffab00', '#8592a3'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '14px',
                                fontWeight: 600
                            },
                            value: {
                                show: true,
                                fontSize: '16px',
                                fontWeight: 600,
                                formatter: function (val) {
                                    return val + ' votes'
                                }
                            },
                            total: {
                                show: true,
                                showAlways: false,
                                label: 'Total',
                                fontSize: '14px',
                                fontWeight: 600,
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b
                                    }, 0) + ' votes'
                                }
                            }
                        }
                    }
                }
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 250
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        });
        resultsChart.render();
    }

    // Participation Chart
    const participationRate = {{ $votingResult->participation_rate ?? 0 }};
    const participationChart = new ApexCharts(document.querySelector("#participationChart"), {
        series: [participationRate],
        chart: {
            type: 'radialBar',
            height: 200
        },
        plotOptions: {
            radialBar: {
                hollow: {
                    size: '60%'
                },
                dataLabels: {
                    name: {
                        show: false
                    },
                    value: {
                        show: true,
                        fontSize: '24px',
                        fontWeight: 600,
                        formatter: function (val) {
                            return val.toFixed(1) + '%'
                        }
                    }
                }
            }
        },
        colors: [participationRate >= 70 ? '#71dd37' : participationRate >= 50 ? '#ffab00' : '#ff3e1d'],
        labels: ['Participation']
    });
    participationChart.render();

    // Workflow Actions
    $('.workflow-action').on('click', function(e) {
        e.preventDefault();
        
        const action = $(this).data('action');
        const url = $(this).attr('href');
        const title = $(this).data('title') || 'Confirmer l\'action';
        const text = $(this).data('text') || 'Êtes-vous sûr de vouloir effectuer cette action ?';
        
        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, continuer',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-outline-secondary'
            },
            buttonsStyling: false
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
                        _method: 'PATCH'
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

    // Export functions
    window.exportToPDF = function() {
        window.open(`{{ route('voting-results.show', $votingResult->id) }}?export=pdf`, '_blank');
    };

    window.exportToExcel = function() {
        window.location.href = `{{ route('voting-results.show', $votingResult->id) }}?export=excel`;
    };

    // Print function
    window.printResults = function() {
        window.print();
    };
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-chart-box-outline me-2"></i>Résultat de Vote
            </h4>
            <p class="mb-0 text-muted">
                {{ $votingResult->election->title }} - {{ $votingResult->votingStation->name }}
            </p>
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
                    <li><a class="dropdown-item" href="javascript:printResults()">
                        <i class="mdi mdi-printer me-2"></i>Imprimer
                    </a></li>
                </ul>
            </div>
            <a href="{{ route('voting-results.index') }}" class="btn btn-outline-secondary">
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
                            <h6 class="mb-1">Statut du Résultat</h6>
                            <span class="badge bg-{{ $votingResult->status_color }} fs-6">
                                {{ $votingResult->status_display }}
                            </span>
                        </div>
                        <div class="d-flex gap-2">
                            @can('validate', $votingResult)
                                @if($votingResult->status === 'submitted')
                                    <a href="{{ route('voting-results.validate', $votingResult->id) }}" 
                                       class="btn btn-success btn-sm workflow-action"
                                       data-action="validate"
                                       data-title="Valider le Résultat"
                                       data-text="Confirmer la validation de ce résultat ?">
                                        <i class="mdi mdi-check me-1"></i>Valider
                                    </a>
                                    <a href="{{ route('voting-results.reject', $votingResult->id) }}" 
                                       class="btn btn-danger btn-sm workflow-action"
                                       data-action="reject"
                                       data-title="Rejeter le Résultat"
                                       data-text="Motif de rejet requis. Continuer ?">
                                        <i class="mdi mdi-close me-1"></i>Rejeter
                                    </a>
                                @endif
                                @if($votingResult->status === 'validated')
                                    <a href="{{ route('voting-results.publish', $votingResult->id) }}" 
                                       class="btn btn-primary btn-sm workflow-action"
                                       data-action="publish"
                                       data-title="Publier le Résultat"
                                       data-text="Rendre ce résultat public ?">
                                        <i class="mdi mdi-publish me-1"></i>Publier
                                    </a>
                                @endif
                            @endcan
                            @can('edit', $votingResult)
                                @if(in_array($votingResult->status, ['draft', 'rejected']))
                                    <a href="{{ route('voting-results.edit', $votingResult->id) }}" 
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
                    <h6 class="mb-2">Taux de Participation</h6>
                    <div id="participationChart"></div>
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
                            <label class="form-label text-muted">Élection</label>
                            <p class="mb-0 fw-medium">{{ $votingResult->election->title }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Date</label>
                            <p class="mb-0">{{ $votingResult->election->election_date->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Bureau de Vote</label>
                            <p class="mb-0 fw-medium">{{ $votingResult->votingStation->name }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Localisation</label>
                            <p class="mb-0">{{ $votingResult->votingStation->city }}, {{ $votingResult->votingStation->country }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Heure d'Ouverture</label>
                            <p class="mb-0">{{ $votingResult->opening_time ? \Carbon\Carbon::parse($votingResult->opening_time)->format('H:i') : 'Non renseigné' }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label text-muted">Heure de Fermeture</label>
                            <p class="mb-0">{{ $votingResult->closing_time ? \Carbon\Carbon::parse($votingResult->closing_time)->format('H:i') : 'Non renseigné' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-chart-pie me-2"></i>Statistiques de Vote
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-lg mx-auto mb-2">
                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                        <i class="mdi mdi-account-group mdi-24px"></i>
                                    </span>
                                </div>
                                <span class="text-muted">Électeurs Inscrits</span>
                                <h4 class="mb-0">{{ number_format($votingResult->registered_voters) }}</h4>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-lg mx-auto mb-2">
                                    <span class="avatar-initial rounded-circle bg-label-success">
                                        <i class="mdi mdi-vote mdi-24px"></i>
                                    </span>
                                </div>
                                <span class="text-muted">Total Votes</span>
                                <h4 class="mb-0">{{ number_format($votingResult->total_votes) }}</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-lg mx-auto mb-2">
                                    <span class="avatar-initial rounded-circle bg-label-warning">
                                        <i class="mdi mdi-close-circle mdi-24px"></i>
                                    </span>
                                </div>
                                <span class="text-muted">Votes Nuls</span>
                                <h4 class="mb-0">{{ number_format($votingResult->null_votes) }}</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-lg mx-auto mb-2">
                                    <span class="avatar-initial rounded-circle bg-label-secondary">
                                        <i class="mdi mdi-minus-circle mdi-24px"></i>
                                    </span>
                                </div>
                                <span class="text-muted">Votes Blancs</span>
                                <h4 class="mb-0">{{ number_format($votingResult->blank_votes) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results by Candidate -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-group-outline me-2"></i>Résultats par Candidat
                    </h5>
                </div>
                <div class="card-body">
                    @if($candidates && count($candidates) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Rang</th>
                                        <th>Candidat</th>
                                        <th>Parti</th>
                                        <th class="text-center">Votes</th>
                                        <th class="text-center">Pourcentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $candidateVotes = $votingResult->candidate_votes ?? [];
                                        $totalValidVotes = $votingResult->total_votes - $votingResult->null_votes - $votingResult->blank_votes;
                                        $sortedCandidates = $candidates->sortByDesc(function($candidate) use ($candidateVotes) {
                                            return $candidateVotes[$candidate->id] ?? 0;
                                        });
                                        $rank = 1;
                                    @endphp
                                    @foreach($sortedCandidates as $candidate)
                                        @php
                                            $votes = $candidateVotes[$candidate->id] ?? 0;
                                            $percentage = $totalValidVotes > 0 ? ($votes / $totalValidVotes) * 100 : 0;
                                        @endphp
                                        <tr>
                                            <td>
                                                @if($rank === 1)
                                                    <span class="badge bg-warning">
                                                        <i class="mdi mdi-trophy me-1"></i>{{ $rank }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light-secondary">{{ $rank }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-2">
                                                        <img src="{{ $candidate->photo_url ?? '/assets/img/avatars/default.png' }}" 
                                                             alt="{{ $candidate->full_name }}" class="rounded-circle">
                                                    </div>
                                                    <span class="fw-medium">{{ $candidate->full_name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $candidate->party ?? 'Indépendant' }}</td>
                                            <td class="text-center">
                                                <span class="fw-bold">{{ number_format($votes) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <span class="me-2">{{ number_format($percentage, 1) }}%</span>
                                                    <div class="progress" style="width: 60px; height: 6px;">
                                                        <div class="progress-bar" style="width: {{ $percentage }}%"></div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @php $rank++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="mdi mdi-account-search mdi-48px text-muted mb-3"></i>
                            <p class="text-muted">Aucun candidat trouvé pour cette élection</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Répartition des Votes</h6>
                </div>
                <div class="card-body">
                    <div id="resultsChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes and Documents -->
    <div class="row mb-4">
        @if($votingResult->notes)
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-note-text-outline me-2"></i>Notes et Observations
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $votingResult->notes }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        <div class="col-md-{{ $votingResult->notes ? '6' : '12' }}">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-file-document-outline me-2"></i>Documents Justificatifs
                    </h5>
                </div>
                <div class="card-body">
                    @if($votingResult->official_report)
                        <div class="d-flex align-items-center mb-3">
                            <i class="mdi mdi-file-pdf-box text-danger me-2 mdi-24px"></i>
                            <div>
                                <p class="mb-0 fw-medium">Procès-Verbal Officiel</p>
                                <a href="{{ Storage::url($votingResult->official_report) }}" 
                                   target="_blank" class="text-primary">
                                    <i class="mdi mdi-eye me-1"></i>Voir le document
                                </a>
                            </div>
                        </div>
                    @endif
                    
                    @if($votingResult->additional_documents)
                        @php $additionalDocs = json_decode($votingResult->additional_documents, true) ?? []; @endphp
                        @foreach($additionalDocs as $doc)
                            <div class="d-flex align-items-center mb-2">
                                <i class="mdi mdi-file-document text-primary me-2"></i>
                                <a href="{{ Storage::url($doc) }}" target="_blank" class="text-primary">
                                    {{ basename($doc) }}
                                </a>
                            </div>
                        @endforeach
                    @endif
                    
                    @if(!$votingResult->official_report && !$votingResult->additional_documents)
                        <div class="text-center py-3">
                            <i class="mdi mdi-file-outline mdi-48px text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucun document joint</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="mdi mdi-timeline-outline me-2"></i>Historique des Actions
            </h5>
        </div>
        <div class="card-body">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-point timeline-point-primary"></div>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">Résultat créé</h6>
                            <small class="text-muted">{{ $votingResult->created_at->format('d/m/Y à H:i') }}</small>
                        </div>
                        <p class="mb-0">Résultat créé par {{ $votingResult->createdBy->name ?? 'Système' }}</p>
                    </div>
                </div>
                
                @if($votingResult->submitted_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-info"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Résultat soumis</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($votingResult->submitted_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Soumis pour validation</p>
                        </div>
                    </div>
                @endif
                
                @if($votingResult->validated_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-success"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Résultat validé</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($votingResult->validated_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Validé par {{ $votingResult->validatedBy->name ?? 'Système' }}</p>
                        </div>
                    </div>
                @endif
                
                @if($votingResult->published_at)
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-warning"></div>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Résultat publié</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($votingResult->published_at)->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">Rendu public</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
