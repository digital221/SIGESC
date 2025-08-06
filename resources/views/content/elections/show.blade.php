@extends('layouts/contentNavbarLayout')

@section('title', 'Détails Élection - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/apex-charts/apex-charts.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/apex-charts/apexcharts.js'
])
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Participation Chart
    const participationOptions = {
        chart: {
            type: 'radialBar',
            height: 250
        },
        series: [{{ $election->getParticipationRate() }}],
        colors: ['#28c76f'],
        plotOptions: {
            radialBar: {
                hollow: {
                    size: '70%'
                },
                dataLabels: {
                    name: {
                        fontSize: '16px',
                        fontWeight: 600,
                        color: '#5e5873'
                    },
                    value: {
                        fontSize: '24px',
                        fontWeight: 700,
                        color: '#28c76f',
                        formatter: function (val) {
                            return val + '%'
                        }
                    }
                }
            }
        },
        labels: ['Taux de Participation']
    };

    if (document.querySelector("#participationChart")) {
        const participationChart = new ApexCharts(document.querySelector("#participationChart"), participationOptions);
        participationChart.render();
    }

    // Results Chart
    const resultsData = @json($election->getResultsData());
    const resultsOptions = {
        chart: {
            type: 'donut',
            height: 300
        },
        series: resultsData.votes,
        labels: resultsData.candidates,
        colors: ['#696cff', '#ff6384', '#4bc0c0', '#ff9f40', '#9966ff', '#ffcd56'],
        plotOptions: {
            pie: {
                donut: {
                    size: '60%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Votes',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        }
                    }
                }
            }
        },
        legend: {
            position: 'bottom'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    if (document.querySelector("#resultsChart")) {
        const resultsChart = new ApexCharts(document.querySelector("#resultsChart"), resultsOptions);
        resultsChart.render();
    }

    // Timeline Chart
    const timelineOptions = {
        chart: {
            type: 'area',
            height: 200,
            toolbar: { show: false },
            sparkline: { enabled: true }
        },
        series: [{
            name: 'Inscriptions',
            data: [12, 19, 15, 27, 22, 34, 28, 31, 25, 18, 29, 35]
        }],
        colors: ['#696cff'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3,
                stops: [0, 90, 100]
            }
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        tooltip: {
            theme: 'dark'
        }
    };

    if (document.querySelector("#timelineChart")) {
        const timelineChart = new ApexCharts(document.querySelector("#timelineChart"), timelineOptions);
        timelineChart.render();
    }

    // Handle workflow actions
    $('.workflow-action').on('click', function(e) {
        e.preventDefault();
        
        const action = $(this).data('action');
        const electionId = {{ $election->id }};
        const actionText = $(this).text().trim();
        
        Swal.fire({
            title: `Confirmer l'action`,
            text: `Êtes-vous sûr de vouloir ${actionText.toLowerCase()} cette élection ?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-outline-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                performWorkflowAction(action, electionId);
            }
        });
    });

    function performWorkflowAction(action, electionId) {
        Swal.fire({
            title: 'Traitement en cours...',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: `/elections/${electionId}/${action}`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                Swal.fire({
                    title: 'Succès !',
                    text: response.message || 'Action effectuée avec succès',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let message = 'Une erreur est survenue';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    title: 'Erreur',
                    text: message,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                });
            }
        });
    }

    // Handle export
    $('#exportElection').on('click', function() {
        const electionId = {{ $election->id }};
        window.location.href = `/elections/${electionId}/export`;
    });

    // Handle print
    $('#printElection').on('click', function() {
        window.print();
    });

    // Real-time updates
    setInterval(function() {
        if ('{{ $election->status }}' === 'in_progress') {
            // Refresh statistics
            $.ajax({
                url: `/elections/{{ $election->id }}/stats`,
                method: 'GET',
                success: function(data) {
                    $('.total-voters').text(data.total_voters);
                    $('.votes-cast').text(data.votes_cast);
                    $('.participation-rate').text(data.participation_rate + '%');
                }
            });
        }
    }, 30000); // Every 30 seconds
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="mdi mdi-vote-outline me-2"></i>{{ $election->title }}
            </h4>
            <p class="mb-0 text-muted">
                {{ ucfirst(str_replace('_', ' ', $election->election_type)) }} - 
                {{ $election->election_date->format('d/m/Y') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-info" id="printElection" data-bs-toggle="tooltip" title="Imprimer">
                <i class="mdi mdi-printer"></i>
            </button>
            <button type="button" class="btn btn-outline-success" id="exportElection" data-bs-toggle="tooltip" title="Exporter">
                <i class="mdi mdi-download"></i>
            </button>
            <a href="{{ route('elections.edit', $election) }}" class="btn btn-primary">
                <i class="mdi mdi-pencil me-1"></i>Modifier
            </a>
            <a href="{{ route('elections.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Election Information -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-information-outline me-2"></i>Informations de l'Élection
                    </h5>
                    <span class="badge bg-{{ $election->status === 'active' ? 'success' : ($election->status === 'scheduled' ? 'info' : ($election->status === 'completed' ? 'secondary' : 'warning')) }}">
                        {{ ucfirst($election->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium text-muted">Numéro:</td>
                                    <td>{{ $election->election_number }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Type:</td>
                                    <td>
                                        <span class="badge bg-light-primary">
                                            {{ ucfirst(str_replace('_', ' ', $election->election_type)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Date d'élection:</td>
                                    <td>{{ $election->election_date->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Poste consulaire:</td>
                                    <td>{{ $election->consularPost->name ?? 'Non défini' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Fuseau horaire:</td>
                                    <td>{{ $election->timezone ?? 'UTC' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium text-muted">Inscriptions:</td>
                                    <td>
                                        {{ $election->registration_start?->format('d/m/Y H:i') }} - 
                                        {{ $election->registration_end?->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Vote:</td>
                                    <td>
                                        {{ $election->voting_start?->format('d/m/Y H:i') }} - 
                                        {{ $election->voting_end?->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Âge minimum:</td>
                                    <td>{{ $election->min_age ?? 18 }} ans</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Max électeurs/bureau:</td>
                                    <td>{{ $election->max_voters_per_station ?? 500 }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Créée le:</td>
                                    <td>{{ $election->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($election->description)
                    <div class="mt-3">
                        <h6 class="fw-medium">Description</h6>
                        <div class="text-muted">{!! $election->description !!}</div>
                    </div>
                    @endif

                    @if($election->instructions)
                    <div class="mt-3">
                        <h6 class="fw-medium">Instructions de Vote</h6>
                        <p class="text-muted mb-0">{{ $election->instructions }}</p>
                    </div>
                    @endif

                    @if($election->requirements)
                    <div class="mt-3">
                        <h6 class="fw-medium">Conditions de Participation</h6>
                        <p class="text-muted mb-0">{{ $election->requirements }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Voting Stations -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-map-marker-multiple me-2"></i>Bureaux de Vote
                    </h5>
                </div>
                <div class="card-body">
                    @if($election->votingStations->count() > 0)
                    <div class="row">
                        @foreach($election->votingStations as $station)
                        <div class="col-md-6 mb-3">
                            <div class="card border">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <span class="avatar-initial rounded bg-label-primary">
                                                <i class="mdi mdi-map-marker"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $station->name }}</h6>
                                            <small class="text-muted">
                                                {{ $station->city }}, {{ $station->country }}<br>
                                                Capacité: {{ $station->capacity }} électeurs
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-{{ $station->status === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($station->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="mdi mdi-map-marker-off-outline mdi-48px text-muted mb-3"></i>
                        <p class="text-muted">Aucun bureau de vote assigné</p>
                        <a href="{{ route('elections.edit', $election) }}" class="btn btn-outline-primary">
                            Assigner des bureaux
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Candidates -->
            @if($election->candidates->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-multiple me-2"></i>Candidats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($election->candidates as $candidate)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md me-3">
                                    <span class="avatar-initial rounded bg-label-info">
                                        {{ substr($candidate->full_name, 0, 2) }}
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $candidate->full_name }}</h6>
                                    <small class="text-muted">
                                        {{ $candidate->party ?? 'Indépendant' }}
                                        @if($candidate->votes_count)
                                        - {{ $candidate->votes_count }} votes
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Results -->
            @if($election->status === 'completed' && $election->votingResults->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-chart-pie me-2"></i>Résultats
                    </h5>
                </div>
                <div class="card-body">
                    <div id="resultsChart"></div>
                    
                    <div class="table-responsive mt-4">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Rang</th>
                                    <th>Candidat</th>
                                    <th>Votes</th>
                                    <th>Pourcentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($election->getOrderedResults() as $index => $result)
                                <tr>
                                    <td>
                                        <span class="badge bg-{{ $index === 0 ? 'success' : ($index === 1 ? 'info' : 'secondary') }}">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td>{{ $result->candidate->full_name }}</td>
                                    <td>{{ number_format($result->votes_count) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ $result->percentage }}%</span>
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar" style="width: {{ $result->percentage }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-lightning-bolt-outline me-2"></i>Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($election->status === 'draft')
                        <button type="button" class="btn btn-success workflow-action" data-action="activate">
                            <i class="mdi mdi-play me-2"></i>Activer l'Élection
                        </button>
                        @endif

                        @if($election->status === 'scheduled')
                        <button type="button" class="btn btn-primary workflow-action" data-action="start-voting">
                            <i class="mdi mdi-vote me-2"></i>Démarrer le Vote
                        </button>
                        @endif

                        @if($election->status === 'in_progress')
                        <button type="button" class="btn btn-warning workflow-action" data-action="complete">
                            <i class="mdi mdi-check-circle me-2"></i>Finaliser l'Élection
                        </button>
                        @endif

                        @if(in_array($election->status, ['draft', 'scheduled']))
                        <a href="{{ route('elections.edit', $election) }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-pencil me-2"></i>Modifier
                        </a>
                        @endif

                        <a href="{{ route('voters.index', ['election' => $election->id]) }}" class="btn btn-outline-info">
                            <i class="mdi mdi-account-group me-2"></i>Gérer Électeurs
                        </a>

                        <a href="{{ route('electoral-agents.index', ['election' => $election->id]) }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-account-tie me-2"></i>Agents Électoraux
                        </a>

                        <button type="button" class="btn btn-outline-success" id="exportElection">
                            <i class="mdi mdi-download me-2"></i>Exporter Données
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-chart-line me-2"></i>Statistiques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-4">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-md mx-auto mb-2">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        <i class="mdi mdi-account-group mdi-20px"></i>
                                    </span>
                                </div>
                                <span class="fw-medium total-voters">{{ $election->voters->count() }}</span>
                                <small class="text-muted">Électeurs Inscrits</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-md mx-auto mb-2">
                                    <span class="avatar-initial rounded bg-label-success">
                                        <i class="mdi mdi-vote mdi-20px"></i>
                                    </span>
                                </div>
                                <span class="fw-medium votes-cast">{{ $election->votes->count() }}</span>
                                <small class="text-muted">Votes Exprimés</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-md mx-auto mb-2">
                                    <span class="avatar-initial rounded bg-label-info">
                                        <i class="mdi mdi-map-marker mdi-20px"></i>
                                    </span>
                                </div>
                                <span class="fw-medium">{{ $election->votingStations->count() }}</span>
                                <small class="text-muted">Bureaux de Vote</small>
                            </div>
                        </div>
                    </div>

                    <!-- Participation Chart -->
                    <div class="text-center">
                        <h6 class="fw-medium mb-2">Taux de Participation</h6>
                        <div id="participationChart"></div>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-timeline-clock-outline me-2"></i>Activité Récente
                    </h5>
                </div>
                <div class="card-body">
                    <div id="timelineChart"></div>
                    
                    <ul class="timeline mt-3 mb-0">
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-primary"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Élection créée</h6>
                                    <small class="text-muted">{{ $election->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Création de l'élection {{ $election->title }}</p>
                            </div>
                        </li>

                        @if($election->status !== 'draft')
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-success"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Élection activée</h6>
                                    <small class="text-muted">{{ $election->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Ouverture des inscriptions</p>
                            </div>
                        </li>
                        @endif

                        @if($election->status === 'completed')
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-info"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Élection terminée</h6>
                                    <small class="text-muted">{{ $election->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Clôture du scrutin et dépouillement</p>
                            </div>
                        </li>
                        @endif

                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-secondary"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Dernière modification</h6>
                                    <small class="text-muted">{{ $election->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Mise à jour des informations</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Settings -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-cog-outline me-2"></i>Paramètres
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Inscription en ligne</span>
                        <span class="badge bg-{{ $election->allow_online_registration ? 'success' : 'secondary' }}">
                            {{ $election->allow_online_registration ? 'Activée' : 'Désactivée' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Vérification d'identité</span>
                        <span class="badge bg-{{ $election->require_id_verification ? 'success' : 'secondary' }}">
                            {{ $election->require_id_verification ? 'Requise' : 'Optionnelle' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Notifications</span>
                        <span class="badge bg-{{ $election->send_notifications ? 'success' : 'secondary' }}">
                            {{ $election->send_notifications ? 'Activées' : 'Désactivées' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
