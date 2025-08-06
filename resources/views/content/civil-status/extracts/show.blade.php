@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détail Extrait d\'Acte')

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
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-file-document-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Extrait d'Acte #{{ $extract->reference_number ?? 'EXT-2025-001' }}</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Détail de la demande d'extrait - Service État Civil SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($extract->status ?? 'pending')
                                @case('pending')
                                    <span class="badge bg-warning fs-6">En attente</span>
                                    @break
                                @case('processing')
                                    <span class="badge bg-info fs-6">En cours</span>
                                    @break
                                @case('ready')
                                    <span class="badge bg-success fs-6">Prêt</span>
                                    @break
                                @case('delivered')
                                    <span class="badge bg-primary fs-6">Livré</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary fs-6">{{ $extract->status ?? 'Inconnu' }}</span>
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
                            <a href="{{ route('civil-status.extracts.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <a href="{{ route('civil-status.extracts.edit', $extract->id ?? 1) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            @if(($extract->status ?? 'pending') == 'pending')
                                <button type="button" class="btn btn-info" onclick="updateStatus('processing')">
                                    <i class="mdi mdi-cog-outline me-2"></i>Marquer en cours
                                </button>
                            @endif
                            @if(($extract->status ?? 'pending') == 'processing')
                                <button type="button" class="btn btn-success" onclick="updateStatus('ready')">
                                    <i class="mdi mdi-check-circle-outline me-2"></i>Marquer prêt
                                </button>
                            @endif
                            @if(($extract->status ?? 'pending') == 'ready')
                                <button type="button" class="btn btn-primary" onclick="updateStatus('delivered')">
                                    <i class="mdi mdi-truck-delivery-outline me-2"></i>Marquer livré
                                </button>
                            @endif
                            <button type="button" class="btn btn-outline-success" onclick="generateDocument()">
                                <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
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
            <!-- Informations générales -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-information-outline me-2"></i>Informations générales
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Référence</label>
                            <p class="fw-medium">{{ $extract->reference_number ?? 'EXT-2025-001' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Type d'acte</label>
                            <p class="fw-medium">
                                @switch($extract->document_type ?? 'naissance')
                                    @case('naissance')
                                        <i class="mdi mdi-baby-face-outline text-primary me-1"></i>Acte de naissance
                                        @break
                                    @case('mariage')
                                        <i class="mdi mdi-heart-outline text-success me-1"></i>Acte de mariage
                                        @break
                                    @case('deces')
                                        <i class="mdi mdi-cross text-dark me-1"></i>Acte de décès
                                        @break
                                    @default
                                        <i class="mdi mdi-file-document-outline text-info me-1"></i>{{ $extract->document_type ?? 'Naissance' }}
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Type d'extrait</label>
                            <p class="fw-medium">
                                @switch($extract->extract_type ?? 'simple')
                                    @case('simple')
                                        Extrait simple
                                        @break
                                    @case('integral')
                                        Copie intégrale
                                        @break
                                    @case('multilingual')
                                        Extrait multilingue
                                        @break
                                    @default
                                        {{ ucfirst($extract->extract_type ?? 'Simple') }}
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Quantité</label>
                            <p class="fw-medium">{{ $extract->quantity ?? 1 }} exemplaire(s)</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de demande</label>
                            <p class="fw-medium">{{ now()->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Traitement</label>
                            <p class="fw-medium">
                                @if($extract->is_urgent ?? false)
                                    <span class="badge bg-danger">
                                        <i class="mdi mdi-fire me-1"></i>Urgent
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark">Normal</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personne concernée -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-account-outline me-2"></i>Personne concernée
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-medium">{{ $extract->subject_first_name ?? 'Amadou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom</label>
                            <p class="fw-medium">{{ $extract->subject_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-medium">{{ $extract->subject_birth_date ?? '15/03/1990' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-medium">{{ $extract->subject_birth_place ?? 'Dakar, Sénégal' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom du père</label>
                            <p class="fw-medium">{{ $extract->father_name ?? 'Mamadou DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom de la mère</label>
                            <p class="fw-medium">{{ $extract->mother_name ?? 'Fatou FALL' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Demandeur -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-account-circle-outline me-2"></i>Demandeur
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom complet</label>
                            <p class="fw-medium">{{ ($extract->requester_first_name ?? 'Amadou') . ' ' . ($extract->requester_last_name ?? 'DIALLO') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Relation</label>
                            <p class="fw-medium">
                                @switch($extract->relationship ?? 'self')
                                    @case('self')
                                        Moi-même
                                        @break
                                    @case('parent')
                                        Parent
                                        @break
                                    @case('child')
                                        Enfant
                                        @break
                                    @case('spouse')
                                        Conjoint(e)
                                        @break
                                    @case('legal_representative')
                                        Représentant légal
                                        @break
                                    @default
                                        {{ ucfirst($extract->relationship ?? 'Autre') }}
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Téléphone</label>
                            <p class="fw-medium">{{ $extract->requester_phone ?? '+33 1 23 45 67 89' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Email</label>
                            <p class="fw-medium">{{ $extract->requester_email ?? 'amadou.diallo@email.com' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted">Adresse</label>
                            <p class="fw-medium">{{ $extract->requester_address ?? '123 Rue de la République, 75001 Paris, France' }}</p>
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
                        <div class="timeline-item {{ ($extract->status ?? 'pending') == 'pending' ? 'active' : 'completed' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Demande reçue</h6>
                                <p class="timeline-text">{{ now()->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($extract->status ?? 'pending') == 'processing' ? 'active' : (in_array($extract->status ?? 'pending', ['ready', 'delivered']) ? 'completed' : '') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">En cours de traitement</h6>
                                <p class="timeline-text">
                                    @if(in_array($extract->status ?? 'pending', ['processing', 'ready', 'delivered']))
                                        {{ now()->addHours(1)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($extract->status ?? 'pending') == 'ready' ? 'active' : (($extract->status ?? 'pending') == 'delivered' ? 'completed' : '') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Prêt à retirer</h6>
                                <p class="timeline-text">
                                    @if(in_array($extract->status ?? 'pending', ['ready', 'delivered']))
                                        {{ now()->addHours(2)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item {{ ($extract->status ?? 'pending') == 'delivered' ? 'active completed' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Livré</h6>
                                <p class="timeline-text">
                                    @if(($extract->status ?? 'pending') == 'delivered')
                                        {{ now()->addHours(3)->format('d/m/Y H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Coût et paiement -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-calculator me-2"></i>Coût et paiement
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Coût unitaire :</span>
                        <span>{{ number_format($extract->unit_cost ?? 2000) }} FCFA</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Quantité :</span>
                        <span>{{ $extract->quantity ?? 1 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total :</span>
                        <span>{{ number_format(($extract->unit_cost ?? 2000) * ($extract->quantity ?? 1)) }} FCFA</span>
                    </div>
                    @if($extract->is_urgent ?? false)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Traitement urgent :</span>
                            <span>{{ number_format((($extract->unit_cost ?? 2000) * ($extract->quantity ?? 1)) * 0.5) }} FCFA</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total :</strong>
                        <strong class="text-primary">{{ number_format($extract->total_cost ?? 2000) }} FCFA</strong>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-label-{{ ($extract->payment_status ?? 'pending') == 'paid' ? 'success' : 'warning' }}">
                            {{ ($extract->payment_status ?? 'pending') == 'paid' ? 'Payé' : 'En attente de paiement' }}
                        </span>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">Mode : {{ ucfirst($extract->payment_method ?? 'Espèces') }}</small>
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
                                <i class="mdi mdi-card-account-details-outline text-primary me-2"></i>
                                <span>Pièce d'identité</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                        @if(($extract->relationship ?? 'self') != 'self')
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <i class="mdi mdi-file-document-outline text-info me-2"></i>
                                    <span>Justificatif de relation</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-eye-outline"></i>
                                </button>
                            </div>
                        @endif
                        @if(($extract->status ?? 'pending') != 'pending')
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <i class="mdi mdi-file-pdf-box text-danger me-2"></i>
                                    <span>Extrait généré</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="downloadDocument()">
                                    <i class="mdi mdi-download"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Notes et observations -->
            @if($extract->purpose ?? false)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-note-text-outline me-2"></i>Notes
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $extract->purpose ?? 'Aucune note particulière.' }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
// Update status function
function updateStatus(newStatus) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut ?')) {
        fetch(`{{ route('civil-status.extracts.show', $extract->id ?? 1) }}/status`, {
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

// Generate document function
function generateDocument() {
    window.open(`{{ route('civil-status.extracts.show', $extract->id ?? 1) }}/generate-pdf`, '_blank');
}

// Download document function
function downloadDocument() {
    window.open(`{{ route('civil-status.extracts.show', $extract->id ?? 1) }}/download`, '_blank');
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
