@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détail Acte de Naissance')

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
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-baby-face-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Acte de Naissance #{{ $birth->reference_number ?? 'NAI-2025-001' }}</h4>
                                <p class="card-text mb-0 opacity-75">
                                    {{ ($birth->child_first_name ?? 'Amadou') . ' ' . ($birth->child_last_name ?? 'DIALLO') }} - Service État Civil SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($birth->status ?? 'draft')
                                @case('draft')
                                    <span class="badge bg-warning fs-6">Brouillon</span>
                                    @break
                                @case('submitted')
                                    <span class="badge bg-info fs-6">Soumis</span>
                                    @break
                                @case('validated')
                                    <span class="badge bg-success fs-6">Validé</span>
                                    @break
                                @case('registered')
                                    <span class="badge bg-primary fs-6">Enregistré</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary fs-6">{{ $birth->status ?? 'Brouillon' }}</span>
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
                            <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <a href="{{ route('civil-status.births.edit', $birth->id ?? 1) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            @if(($birth->status ?? 'draft') == 'draft')
                                <button type="button" class="btn btn-info" onclick="updateStatus('submitted')">
                                    <i class="mdi mdi-send-outline me-2"></i>Soumettre
                                </button>
                            @endif
                            @if(($birth->status ?? 'draft') == 'submitted')
                                <button type="button" class="btn btn-success" onclick="updateStatus('validated')">
                                    <i class="mdi mdi-check-circle-outline me-2"></i>Valider
                                </button>
                            @endif
                            @if(($birth->status ?? 'draft') == 'validated')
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
            <!-- Informations de l'enfant -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-baby-face-outline me-2"></i>Informations de l'enfant
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-medium">{{ $birth->child_first_name ?? 'Amadou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom de famille</label>
                            <p class="fw-medium">{{ $birth->child_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Sexe</label>
                            <p class="fw-medium">
                                @if(($birth->child_gender ?? 'M') == 'M')
                                    <i class="mdi mdi-gender-male text-primary me-1"></i>Masculin
                                @else
                                    <i class="mdi mdi-gender-female text-pink me-1"></i>Féminin
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-medium">{{ $birth->birth_date ?? '15/03/2025' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Heure de naissance</label>
                            <p class="fw-medium">{{ $birth->birth_time ?? '14:30' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-medium">{{ $birth->birth_place ?? 'Hôpital Principal de Dakar' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Pays de naissance</label>
                            <p class="fw-medium">
                                @switch($birth->birth_country ?? 'SN')
                                    @case('SN')
                                        🇸🇳 Sénégal
                                        @break
                                    @case('FR')
                                        🇫🇷 France
                                        @break
                                    @default
                                        {{ $birth->birth_country ?? 'Sénégal' }}
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nationalité</label>
                            <p class="fw-medium">{{ ucfirst($birth->child_nationality ?? 'sénégalaise') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations des parents -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-account-multiple-outline me-2"></i>Informations des parents
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Père -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="mdi mdi-account-tie me-2"></i>Père
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-medium">{{ $birth->father_first_name ?? 'Mamadou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom</label>
                            <p class="fw-medium">{{ $birth->father_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-medium">{{ $birth->father_birth_date ?? '10/05/1985' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Profession</label>
                            <p class="fw-medium">{{ $birth->father_profession ?? 'Ingénieur' }}</p>
                        </div>
                    </div>

                    <!-- Mère -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="mdi mdi-account-heart me-2"></i>Mère
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-medium">{{ $birth->mother_first_name ?? 'Fatou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom</label>
                            <p class="fw-medium">{{ $birth->mother_last_name ?? 'FALL' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-medium">{{ $birth->mother_birth_date ?? '20/08/1990' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Profession</label>
                            <p class="fw-medium">{{ $birth->mother_profession ?? 'Enseignante' }}</p>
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
                            <p class="fw-medium">{{ $birth->reference_number ?? 'NAI-2025-001' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date d'enregistrement</label>
                            <p class="fw-medium">{{ $birth->created_at ? $birth->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Agent enregistreur</label>
                            <p class="fw-medium">{{ $birth->user->name ?? 'Moussa NDIAYE' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Consulat</label>
                            <p class="fw-medium">{{ $birth->consular_post ?? 'Consulat Général du Sénégal à Paris' }}</p>
                        </div>
                        @if($birth->observations ?? false)
                            <div class="col-12">
                                <label class="form-label text-muted">Observations</label>
                                <p class="fw-medium">{{ $birth->observations }}</p>
                            </div>
                        @endif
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
                        <div class="timeline-item {{ ($birth->status ?? 'draft') == 'draft' ? 'active' : 'completed' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Création brouillon</h6>
                                <p class="timeline-text">{{ $birth->created_at ? $birth->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($birth->status ?? 'draft') == 'submitted' ? 'active' : (in_array($birth->status ?? 'draft', ['validated', 'registered']) ? 'completed' : '') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Soumission</h6>
                                <p class="timeline-text">
                                    @if(in_array($birth->status ?? 'draft', ['submitted', 'validated', 'registered']))
                                        {{ now()->addMinutes(30)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($birth->status ?? 'draft') == 'validated' ? 'active' : (($birth->status ?? 'draft') == 'registered' ? 'completed' : '') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Validation</h6>
                                <p class="timeline-text">
                                    @if(in_array($birth->status ?? 'draft', ['validated', 'registered']))
                                        {{ now()->addHours(1)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($birth->status ?? 'draft') == 'registered' ? 'active completed' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Enregistrement officiel</h6>
                                <p class="timeline-text">
                                    @if(($birth->status ?? 'draft') == 'registered')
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
                                <i class="mdi mdi-hospital-box text-success me-2"></i>
                                <span>Certificat médical</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="mdi mdi-card-account-details-outline text-info me-2"></i>
                                <span>Pièces d'identité parents</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                        @if(($birth->status ?? 'draft') != 'draft')
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <i class="mdi mdi-certificate text-primary me-2"></i>
                                    <span>Acte de naissance</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="downloadCertificate()">
                                    <i class="mdi mdi-download"></i>
                                </button>
                            </div>
                        @endif
                        @if($birth->signature ?? false)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <i class="mdi mdi-draw text-warning me-2"></i>
                                    <span>Signature électronique</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-eye-outline"></i>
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
                        <span class="text-muted">Naissances ce mois</span>
                        <span class="fw-medium">{{ $statistics['births_this_month'] ?? 45 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Délai moyen</span>
                        <span class="fw-medium">{{ $statistics['average_processing_time'] ?? '2.5' }} jours</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Taux validation</span>
                        <span class="fw-medium text-success">{{ $statistics['validation_rate'] ?? '98' }}%</span>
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
                            <i class="mdi mdi-email-send me-2"></i>Notifier parents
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
        fetch(`{{ route('civil-status.births.show', $birth->id ?? 1) }}/status`, {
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
    window.open(`{{ route('civil-status.births.show', $birth->id ?? 1) }}/generate-certificate`, '_blank');
}

// Print certificate function
function printCertificate() {
    window.print();
}

// Download certificate function
function downloadCertificate() {
    window.open(`{{ route('civil-status.births.show', $birth->id ?? 1) }}/download`, '_blank');
}

// Quick actions
function duplicateRecord() {
    if (confirm('Créer un nouvel acte basé sur celui-ci ?')) {
        window.location.href = `{{ route('civil-status.births.create') }}?duplicate={{ $birth->id ?? 1 }}`;
    }
}

function createExtract() {
    window.location.href = `{{ route('civil-status.extracts.create') }}?birth_id={{ $birth->id ?? 1 }}`;
}

function sendNotification() {
    if (confirm('Envoyer une notification aux parents ?')) {
        fetch(`{{ route('civil-status.births.show', $birth->id ?? 1) }}/notify`, {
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
        fetch(`{{ route('civil-status.births.show', $birth->id ?? 1) }}/add-note`, {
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
