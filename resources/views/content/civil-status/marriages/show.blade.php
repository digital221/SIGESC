@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détail Acte de Mariage')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-heart-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Acte de Mariage #{{ $marriage->reference_number ?? 'MAR-2025-001' }}</h4>
                                <p class="card-text mb-0 opacity-75">
                                    {{ ($marriage->husband_first_name ?? 'Amadou') . ' ' . ($marriage->husband_last_name ?? 'DIALLO') }} 
                                    & {{ ($marriage->wife_first_name ?? 'Fatou') . ' ' . ($marriage->wife_last_name ?? 'FALL') }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($marriage->status ?? 'draft')
                                @case('draft')
                                    <span class="badge bg-warning fs-6">Brouillon</span>
                                    @break
                                @case('submitted')
                                    <span class="badge bg-info fs-6">Soumis</span>
                                    @break
                                @case('validated')
                                    <span class="badge bg-light text-dark fs-6">Validé</span>
                                    @break
                                @case('registered')
                                    <span class="badge bg-primary fs-6">Enregistré</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary fs-6">{{ $marriage->status ?? 'Brouillon' }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <a href="{{ route('civil-status.marriages.edit', $marriage->id ?? 1) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            @if(($marriage->status ?? 'draft') == 'draft')
                                <button type="button" class="btn btn-info" onclick="updateStatus('submitted')">
                                    <i class="mdi mdi-send-outline me-2"></i>Soumettre
                                </button>
                            @endif
                            @if(($marriage->status ?? 'draft') == 'submitted')
                                <button type="button" class="btn btn-success" onclick="updateStatus('validated')">
                                    <i class="mdi mdi-check-circle-outline me-2"></i>Valider
                                </button>
                            @endif
                            @if(($marriage->status ?? 'draft') == 'validated')
                                <button type="button" class="btn btn-primary" onclick="updateStatus('registered')">
                                    <i class="mdi mdi-book-outline me-2"></i>Enregistrer
                                </button>
                            @endif
                            <button type="button" class="btn btn-outline-success" onclick="generateCertificate()">
                                <i class="mdi mdi-certificate me-2"></i>Générer acte
                            </button>
                            <button type="button" class="btn btn-outline-danger" onclick="printCertificate()">
                                <i class="mdi mdi-printer me-2"></i>Imprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Main Information -->
        <div class="col-lg-8">
            <!-- Informations du mariage -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-calendar-heart me-2"></i>Informations du mariage
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date du mariage</label>
                            <p class="fw-medium">{{ $marriage->marriage_date ?? '14/02/2025' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Heure</label>
                            <p class="fw-medium">{{ $marriage->marriage_time ?? '15:00' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu du mariage</label>
                            <p class="fw-medium">{{ $marriage->marriage_place ?? 'Mairie de Dakar' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Type de mariage</label>
                            <p class="fw-medium">
                                @switch($marriage->marriage_type ?? 'civil')
                                    @case('civil')
                                        <i class="mdi mdi-gavel text-primary me-1"></i>Civil
                                        @break
                                    @case('religieux')
                                        <i class="mdi mdi-church text-warning me-1"></i>Religieux
                                        @break
                                    @case('mixte')
                                        <i class="mdi mdi-heart-multiple text-success me-1"></i>Civil et Religieux
                                        @break
                                    @default
                                        {{ ucfirst($marriage->marriage_type ?? 'Civil') }}
                                @endswitch
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted">Régime matrimonial</label>
                            <p class="fw-medium">
                                @switch($marriage->matrimonial_regime ?? 'communaute_biens')
                                    @case('communaute_biens')
                                        <i class="mdi mdi-handshake text-success me-1"></i>Communauté de biens
                                        @break
                                    @case('separation_biens')
                                        <i class="mdi mdi-account-multiple-outline text-info me-1"></i>Séparation de biens
                                        @break
                                    @case('participation_acquets')
                                        <i class="mdi mdi-scale-balance text-warning me-1"></i>Participation aux acquêts
                                        @break
                                    @default
                                        {{ ucfirst(str_replace('_', ' ', $marriage->matrimonial_regime ?? 'Communauté de biens')) }}
                                @endswitch
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations de l'époux -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-account-tie me-2"></i>Informations de l'époux
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-medium">{{ $marriage->husband_first_name ?? 'Amadou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom</label>
                            <p class="fw-medium">{{ $marriage->husband_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-medium">{{ $marriage->husband_birth_date ?? '10/05/1985' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-medium">{{ $marriage->husband_birth_place ?? 'Thiès, Sénégal' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Profession</label>
                            <p class="fw-medium">{{ $marriage->husband_profession ?? 'Ingénieur' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nationalité</label>
                            <p class="fw-medium">{{ ucfirst($marriage->husband_nationality ?? 'sénégalaise') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations de l'épouse -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-account-heart me-2"></i>Informations de l'épouse
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-medium">{{ $marriage->wife_first_name ?? 'Fatou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom</label>
                            <p class="fw-medium">{{ $marriage->wife_last_name ?? 'FALL' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-medium">{{ $marriage->wife_birth_date ?? '20/08/1990' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-medium">{{ $marriage->wife_birth_place ?? 'Saint-Louis, Sénégal' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Profession</label>
                            <p class="fw-medium">{{ $marriage->wife_profession ?? 'Enseignante' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nationalité</label>
                            <p class="fw-medium">{{ ucfirst($marriage->wife_nationality ?? 'sénégalaise') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations administratives -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-file-document-outline me-2"></i>Informations administratives
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Numéro de référence</label>
                            <p class="fw-medium">{{ $marriage->reference_number ?? 'MAR-2025-001' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date d'enregistrement</label>
                            <p class="fw-medium">{{ $marriage->created_at ? $marriage->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Agent enregistreur</label>
                            <p class="fw-medium">{{ $marriage->user->name ?? 'Moussa NDIAYE' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Consulat</label>
                            <p class="fw-medium">{{ $marriage->consular_post ?? 'Consulat Général du Sénégal à Paris' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Status & Actions -->
        <div class="col-lg-4">
            <!-- Statut et progression -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-progress-check me-2"></i>Progression
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ ($marriage->status ?? 'draft') == 'draft' ? 'active' : 'completed' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Création brouillon</h6>
                                <p class="timeline-text">{{ $marriage->created_at ? $marriage->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($marriage->status ?? 'draft') == 'submitted' ? 'active' : (in_array($marriage->status ?? 'draft', ['validated', 'registered']) ? 'completed' : '') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Soumission</h6>
                                <p class="timeline-text">
                                    @if(in_array($marriage->status ?? 'draft', ['submitted', 'validated', 'registered']))
                                        {{ now()->addMinutes(30)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($marriage->status ?? 'draft') == 'validated' ? 'active' : (($marriage->status ?? 'draft') == 'registered' ? 'completed' : '') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Validation</h6>
                                <p class="timeline-text">
                                    @if(in_array($marriage->status ?? 'draft', ['validated', 'registered']))
                                        {{ now()->addHours(1)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($marriage->status ?? 'draft') == 'registered' ? 'active completed' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Enregistrement officiel</h6>
                                <p class="timeline-text">
                                    @if(($marriage->status ?? 'draft') == 'registered')
                                        {{ now()->addHours(2)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-file-document-multiple-outline me-2"></i>Documents
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="mdi mdi-certificate text-success me-2"></i>
                                <span>Certificats de célibat</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="mdi mdi-baby-face-outline text-primary me-2"></i>
                                <span>Actes de naissance</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="mdi mdi-card-account-details-outline text-info me-2"></i>
                                <span>Pièces d'identité</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                        @if($marriage->medical_certificate ?? false)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <i class="mdi mdi-hospital-box text-warning me-2"></i>
                                    <span>Certificat médical</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-eye-outline"></i>
                                </button>
                            </div>
                        @endif
                        @if(($marriage->status ?? 'draft') != 'draft')
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <i class="mdi mdi-heart text-danger me-2"></i>
                                    <span>Acte de mariage</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="downloadCertificate()">
                                    <i class="mdi mdi-download"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-chart-line me-2"></i>Statistiques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Mariages ce mois</span>
                        <span class="fw-medium">{{ $statistics['marriages_this_month'] ?? 23 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Délai moyen</span>
                        <span class="fw-medium">{{ $statistics['average_processing_time'] ?? '3.2' }} jours</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Taux validation</span>
                        <span class="fw-medium text-success">{{ $statistics['validation_rate'] ?? '96' }}%</span>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-lightning-bolt me-2"></i>Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="duplicateRecord()">
                            <i class="mdi mdi-content-copy me-2"></i>Dupliquer l'acte
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="createExtract()">
                            <i class="mdi mdi-file-document-plus me-2"></i>Créer extrait
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="sendNotification()">
                            <i class="mdi mdi-email-send me-2"></i>Notifier époux
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="addNote()">
                            <i class="mdi mdi-note-plus me-2"></i>Ajouter note
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
// Update status function
function updateStatus(newStatus) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut ?')) {
        fetch(`{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour du statut');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la mise à jour');
        });
    }
}

// Generate certificate function
function generateCertificate() {
    window.open(`{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}/generate-certificate`, '_blank');
}

// Print certificate function
function printCertificate() {
    window.print();
}

// Download certificate function
function downloadCertificate() {
    window.open(`{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}/download`, '_blank');
}

// Quick actions
function duplicateRecord() {
    if (confirm('Créer un nouvel acte basé sur celui-ci ?')) {
        window.location.href = `{{ route('civil-status.marriages.create') }}?duplicate={{ $marriage->id ?? 1 }}`;
    }
}

function createExtract() {
    window.location.href = `{{ route('civil-status.extracts.create') }}?marriage_id={{ $marriage->id ?? 1 }}`;
}

function sendNotification() {
    if (confirm('Envoyer une notification aux époux ?')) {
        fetch(`{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}/notify`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Notification envoyée avec succès');
            } else {
                alert('Erreur lors de l\'envoi de la notification');
            }
        });
    }
}

function addNote() {
    const note = prompt('Ajouter une note :');
    if (note) {
        fetch(`{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}/add-note`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ note: note })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de l\'ajout de la note');
            }
        });
    }
}

// Timeline styles
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e7e7ff;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        
        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #e7e7ff;
            border: 2px solid #fff;
        }
        
        .timeline-item.active .timeline-marker {
            background: #696cff;
        }
        
        .timeline-item.completed .timeline-marker {
            background: #71dd37;
        }
        
        .timeline-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .timeline-text {
            font-size: 12px;
            color: #a8b1bb;
            margin: 0;
        }
        
        .timeline-item.active .timeline-title {
            color: #696cff;
        }
        
        .timeline-item.completed .timeline-title {
            color: #71dd37;
        }
    `;
    document.head.appendChild(style);
});
</script>
@endsection
