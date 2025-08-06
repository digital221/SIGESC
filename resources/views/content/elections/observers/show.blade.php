@extends('layouts/contentNavbarLayout')

@section('title', 'Détails Observateur - SIGESC')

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

    // Activity Timeline Chart
    const timelineOptions = {
        chart: {
            type: 'area',
            height: 200,
            toolbar: { show: false },
            sparkline: { enabled: true }
        },
        series: [{
            name: 'Activité',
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
        xaxis: {
            categories: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
        },
        tooltip: {
            theme: 'dark'
        }
    };

    if (document.querySelector("#activityChart")) {
        const activityChart = new ApexCharts(document.querySelector("#activityChart"), timelineOptions);
        activityChart.render();
    }

    // Access Level Chart
    const accessOptions = {
        chart: {
            type: 'radialBar',
            height: 200
        },
        series: [{{ $observer->access_level === 'full' ? 100 : ($observer->access_level === 'advanced' ? 75 : 50) }}],
        colors: ['#28c76f'],
        plotOptions: {
            radialBar: {
                hollow: {
                    size: '70%'
                },
                dataLabels: {
                    name: {
                        fontSize: '14px',
                        fontWeight: 600,
                        color: '#5e5873'
                    },
                    value: {
                        fontSize: '16px',
                        fontWeight: 700,
                        color: '#28c76f'
                    }
                }
            }
        },
        labels: ['Niveau d\'Accès']
    };

    if (document.querySelector("#accessChart")) {
        const accessChart = new ApexCharts(document.querySelector("#accessChart"), accessOptions);
        accessChart.render();
    }

    // Handle workflow actions
    $('.workflow-action').on('click', function(e) {
        e.preventDefault();
        
        const action = $(this).data('action');
        const observerId = {{ $observer->id }};
        const actionText = $(this).text().trim();
        
        Swal.fire({
            title: `Confirmer l'action`,
            text: `Êtes-vous sûr de vouloir ${actionText.toLowerCase()} cet observateur ?`,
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
                performWorkflowAction(action, observerId);
            }
        });
    });

    function performWorkflowAction(action, observerId) {
        // Show loading
        Swal.fire({
            title: 'Traitement en cours...',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: `/observers/${observerId}/${action}`,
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

    // Handle document download
    $('.download-document').on('click', function(e) {
        e.preventDefault();
        
        const documentPath = $(this).data('path');
        const documentName = $(this).data('name');
        
        // Create temporary link for download
        const link = document.createElement('a');
        link.href = `/storage/${documentPath}`;
        link.download = documentName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        toastr.success(`Téléchargement de ${documentName} commencé`);
    });

    // Handle print
    $('#printObserver').on('click', function() {
        window.print();
    });

    // Handle export
    $('#exportObserver').on('click', function() {
        const observerId = {{ $observer->id }};
        window.location.href = `/observers/${observerId}/export`;
    });

    // Handle send notification
    $('#sendNotification').on('click', function() {
        const observerId = {{ $observer->id }};
        
        Swal.fire({
            title: 'Envoyer une notification',
            html: `
                <div class="mb-3">
                    <label class="form-label">Type de notification</label>
                    <select id="notificationType" class="form-select">
                        <option value="accreditation">Confirmation d'accréditation</option>
                        <option value="assignment">Assignation bureau de vote</option>
                        <option value="reminder">Rappel mission</option>
                        <option value="custom">Message personnalisé</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea id="notificationMessage" class="form-control" rows="3" placeholder="Votre message..."></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Envoyer',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-outline-secondary'
            },
            buttonsStyling: false,
            preConfirm: () => {
                const type = document.getElementById('notificationType').value;
                const message = document.getElementById('notificationMessage').value;
                
                if (!message.trim()) {
                    Swal.showValidationMessage('Veuillez saisir un message');
                    return false;
                }
                
                return { type, message };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                sendNotification(observerId, result.value.type, result.value.message);
            }
        });
    });

    function sendNotification(observerId, type, message) {
        $.ajax({
            url: `/observers/${observerId}/notify`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                type: type,
                message: message
            },
            success: function(response) {
                toastr.success('Notification envoyée avec succès');
            },
            error: function(xhr) {
                toastr.error('Erreur lors de l\'envoi de la notification');
            }
        });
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
                <i class="mdi mdi-account-eye-outline me-2"></i>{{ $observer->full_name }}
            </h4>
            <p class="mb-0 text-muted">
                {{ ucfirst(str_replace('_', ' ', $observer->observer_type)) }} - {{ $observer->organization }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-info" id="printObserver" data-bs-toggle="tooltip" title="Imprimer">
                <i class="mdi mdi-printer"></i>
            </button>
            <button type="button" class="btn btn-outline-success" id="exportObserver" data-bs-toggle="tooltip" title="Exporter PDF">
                <i class="mdi mdi-download"></i>
            </button>
            <button type="button" class="btn btn-outline-primary" id="sendNotification" data-bs-toggle="tooltip" title="Envoyer notification">
                <i class="mdi mdi-send"></i>
            </button>
            <a href="{{ route('observers.edit', $observer) }}" class="btn btn-primary">
                <i class="mdi mdi-pencil me-1"></i>Modifier
            </a>
            <a href="{{ route('observers.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Observer Information -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-details-outline me-2"></i>Informations de l'Observateur
                    </h5>
                    <span class="badge bg-{{ $observer->status === 'accredited' ? 'success' : ($observer->status === 'pending' ? 'warning' : 'secondary') }}">
                        {{ ucfirst($observer->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium text-muted">Numéro:</td>
                                    <td>{{ $observer->observer_number }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Email:</td>
                                    <td>
                                        <a href="mailto:{{ $observer->email }}">{{ $observer->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Téléphone:</td>
                                    <td>{{ $observer->phone ?: 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Nationalité:</td>
                                    <td>{{ $observer->nationality ?: 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Pièce d'identité:</td>
                                    <td>{{ $observer->id_number ?: 'Non renseignée' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium text-muted">Type:</td>
                                    <td>
                                        <span class="badge bg-light-primary">
                                            {{ ucfirst(str_replace('_', ' ', $observer->observer_type)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Organisation:</td>
                                    <td>{{ $observer->organization }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Fonction:</td>
                                    <td>{{ $observer->position ?: 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Niveau d'accès:</td>
                                    <td>
                                        <span class="badge bg-{{ $observer->access_level === 'full' ? 'success' : ($observer->access_level === 'advanced' ? 'info' : 'secondary') }}">
                                            {{ ucfirst($observer->access_level) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Accrédité le:</td>
                                    <td>{{ $observer->accreditation_date ? $observer->accreditation_date->format('d/m/Y') : 'Non défini' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($observer->organization_address)
                    <div class="mt-3">
                        <h6 class="fw-medium">Adresse Organisation</h6>
                        <p class="text-muted mb-0">{{ $observer->organization_address }}</p>
                    </div>
                    @endif

                    @if($observer->experience)
                    <div class="mt-3">
                        <h6 class="fw-medium">Expérience</h6>
                        <p class="text-muted mb-0">{{ $observer->experience }}</p>
                    </div>
                    @endif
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
                    @if($observer->election)
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-lg me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="mdi mdi-vote mdi-24px"></i>
                            </span>
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $observer->election->title }}</h6>
                            <small class="text-muted">
                                {{ $observer->election->election_date->format('d/m/Y') }} - 
                                <span class="badge bg-{{ $observer->election->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($observer->election->status) }}
                                </span>
                            </small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Période de validité</small>
                            <p class="mb-2">
                                Du {{ $observer->valid_from ? $observer->valid_from->format('d/m/Y') : 'Non défini' }}
                                au {{ $observer->valid_until ? $observer->valid_until->format('d/m/Y') : 'Non défini' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Bureaux assignés</small>
                            <p class="mb-2">
                                <span class="badge bg-info">{{ $observer->votingStations->count() }} bureau(x)</span>
                            </p>
                        </div>
                    </div>

                    @if($observer->votingStations->count() > 0)
                    <div class="mt-3">
                        <h6 class="fw-medium mb-2">Bureaux de Vote Assignés</h6>
                        <div class="row">
                            @foreach($observer->votingStations as $station)
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center">
                                    <i class="mdi mdi-map-marker text-primary me-2"></i>
                                    <div>
                                        <small class="fw-medium">{{ $station->name }}</small><br>
                                        <small class="text-muted">{{ $station->city }}, {{ $station->country }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-4">
                        <i class="mdi mdi-vote-outline mdi-48px text-muted mb-3"></i>
                        <p class="text-muted">Aucune élection assignée</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Documents -->
            @if($observer->accreditation_documents && count($observer->accreditation_documents) > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-file-document-outline me-2"></i>Documents d'Accréditation
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($observer->accreditation_documents as $document)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="avatar avatar-sm me-3">
                                    <span class="avatar-initial rounded bg-label-info">
                                        <i class="mdi mdi-file-pdf-box"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ basename($document) }}</h6>
                                    <small class="text-muted">Document d'accréditation</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary download-document" 
                                        data-path="{{ $document }}" data-name="{{ basename($document) }}">
                                    <i class="mdi mdi-download"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Notes and Requirements -->
            @if($observer->special_requirements || $observer->notes)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-note-text-outline me-2"></i>Notes et Exigences
                    </h5>
                </div>
                <div class="card-body">
                    @if($observer->special_requirements)
                    <div class="mb-3">
                        <h6 class="fw-medium">Exigences Spéciales</h6>
                        <p class="text-muted">{{ $observer->special_requirements }}</p>
                    </div>
                    @endif

                    @if($observer->notes)
                    <div>
                        <h6 class="fw-medium">Notes Administratives</h6>
                        <p class="text-muted mb-0">{{ $observer->notes }}</p>
                    </div>
                    @endif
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
                        @if($observer->status === 'pending')
                        <button type="button" class="btn btn-success workflow-action" data-action="accredit">
                            <i class="mdi mdi-certificate me-2"></i>Accréditer
                        </button>
                        @endif

                        @if($observer->status === 'accredited')
                        <button type="button" class="btn btn-warning workflow-action" data-action="revoke">
                            <i class="mdi mdi-certificate-off me-2"></i>Révoquer Accréditation
                        </button>
                        @endif

                        @if($observer->status !== 'revoked')
                        <a href="{{ route('observers.edit', $observer) }}" class="btn btn-primary">
                            <i class="mdi mdi-pencil me-2"></i>Modifier
                        </a>
                        @endif

                        <button type="button" class="btn btn-info" id="sendNotification">
                            <i class="mdi mdi-send me-2"></i>Envoyer Notification
                        </button>

                        <button type="button" class="btn btn-outline-secondary" id="printObserver">
                            <i class="mdi mdi-printer me-2"></i>Imprimer Fiche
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
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-md mx-auto mb-2">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        <i class="mdi mdi-map-marker mdi-20px"></i>
                                    </span>
                                </div>
                                <span class="fw-medium">{{ $observer->votingStations->count() }}</span>
                                <small class="text-muted">Bureaux Assignés</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex flex-column">
                                <div class="avatar avatar-md mx-auto mb-2">
                                    <span class="avatar-initial rounded bg-label-success">
                                        <i class="mdi mdi-calendar-check mdi-20px"></i>
                                    </span>
                                </div>
                                <span class="fw-medium">
                                    {{ $observer->accreditation_date ? $observer->accreditation_date->diffInDays(now()) : 0 }}
                                </span>
                                <small class="text-muted">Jours depuis accréditation</small>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Chart -->
                    <div class="mt-4">
                        <h6 class="fw-medium mb-2">Activité Récente</h6>
                        <div id="activityChart"></div>
                    </div>
                </div>
            </div>

            <!-- Access Level -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-shield-account-outline me-2"></i>Niveau d'Accès
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div id="accessChart"></div>
                    <div class="mt-3">
                        <h6 class="fw-medium">{{ ucfirst($observer->access_level) }}</h6>
                        <p class="text-muted mb-0">
                            @switch($observer->access_level)
                                @case('full')
                                    Accès complet à tous les bureaux et processus
                                    @break
                                @case('advanced')
                                    Accès aux bureaux sélectionnés
                                    @break
                                @default
                                    Accès de base pour observation générale
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-timeline-clock-outline me-2"></i>Historique
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="timeline mb-0">
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-primary"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Observateur créé</h6>
                                    <small class="text-muted">{{ $observer->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Création du profil observateur</p>
                            </div>
                        </li>

                        @if($observer->accreditation_date)
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-success"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Accréditation</h6>
                                    <small class="text-muted">{{ $observer->accreditation_date->format('d/m/Y') }}</small>
                                </div>
                                <p class="mb-0">Observateur accrédité pour la mission</p>
                            </div>
                        </li>
                        @endif

                        @if($observer->votingStations->count() > 0)
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-info"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Assignation bureaux</h6>
                                    <small class="text-muted">{{ $observer->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Assigné à {{ $observer->votingStations->count() }} bureau(x) de vote</p>
                            </div>
                        </li>
                        @endif

                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-secondary"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Dernière modification</h6>
                                    <small class="text-muted">{{ $observer->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">Profil mis à jour</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
