@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détail Acte de Reconnaissance')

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
                                    <i class="mdi mdi-account-check-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Acte de Reconnaissance #{{ $recognition->reference_number ?? 'REC-2025-001' }}</h4>
                                <p class="card-text mb-0 opacity-75">
                                    {{ ($recognition->child_first_name ?? 'Aminata') . ' ' . ($recognition->child_last_name ?? 'DIALLO') }} - Service État Civil SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($recognition->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $recognition->status ?? 'Brouillon' }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column: Informations de l'enfant -->
        <div class="col-lg-8">
            <!-- Informations de l'enfant -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-baby-face-outline me-2"></i>
                        Informations de l'enfant
                    </h5>
                    <small class="text-muted">{{ $recognition->created_at ? $recognition->created_at->format('d/m/Y H:i') : 'Non défini' }}</small>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-semibold">{{ $recognition->child_first_name ?? 'Aminata' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom de famille</label>
                            <p class="fw-semibold">{{ $recognition->child_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-calendar me-1"></i>
                                {{ $recognition->child_birth_date ? \Carbon\Carbon::parse($recognition->child_birth_date)->format('d/m/Y') : '15/03/2024' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-map-marker me-1"></i>
                                {{ $recognition->child_birth_place ?? 'Hôpital Aristide Le Dantec, Dakar' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Sexe</label>
                            <p class="fw-semibold">
                                @if(($recognition->child_gender ?? 'F') == 'F')
                                    <span class="badge bg-label-pink">Féminin</span>
                                @else
                                    <span class="badge bg-label-primary">Masculin</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Type de reconnaissance</label>
                            <p class="fw-semibold">
                                <span class="badge bg-label-success">{{ ucfirst($recognition->recognition_type ?? 'paternelle') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations du parent reconnaissant -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-heart me-2"></i>
                        Informations du parent reconnaissant
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-semibold">{{ $recognition->parent_first_name ?? 'Mamadou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom de famille</label>
                            <p class="fw-semibold">{{ $recognition->parent_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-calendar me-1"></i>
                                {{ $recognition->parent_birth_date ? \Carbon\Carbon::parse($recognition->parent_birth_date)->format('d/m/Y') : '10/08/1985' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-map-marker me-1"></i>
                                {{ $recognition->parent_birth_place ?? 'Thiès, Sénégal' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Profession</label>
                            <p class="fw-semibold">{{ $recognition->parent_profession ?? 'Commerçant' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nationalité</label>
                            <p class="fw-semibold">
                                <span class="badge bg-label-primary">{{ $recognition->parent_nationality ?? 'Sénégalaise' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Téléphone</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-phone me-1"></i>
                                {{ $recognition->parent_phone ?? '+221 77 987 65 43' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Adresse</label>
                            <p class="fw-semibold">{{ $recognition->parent_address ?? 'Médina, Dakar' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations de la mère (si reconnaissance paternelle) -->
            @if(($recognition->recognition_type ?? 'paternelle') == 'paternelle')
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-heart-outline me-2"></i>
                            Informations de la mère
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Prénom(s)</label>
                                <p class="fw-semibold">{{ $recognition->mother_first_name ?? 'Aïssatou' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Nom de famille</label>
                                <p class="fw-semibold">{{ $recognition->mother_last_name ?? 'FALL' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Date de naissance</label>
                                <p class="fw-semibold">
                                    <i class="mdi mdi-calendar me-1"></i>
                                    {{ $recognition->mother_birth_date ? \Carbon\Carbon::parse($recognition->mother_birth_date)->format('d/m/Y') : '25/12/1992' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Lieu de naissance</label>
                                <p class="fw-semibold">
                                    <i class="mdi mdi-map-marker me-1"></i>
                                    {{ $recognition->mother_birth_place ?? 'Saint-Louis, Sénégal' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Documents et pièces jointes -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                        Documents justificatifs
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @if($recognition->birth_certificate ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-success rounded">
                                            <i class="mdi mdi-certificate"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Acte de naissance</h6>
                                        <small class="text-muted">acte_naissance_{{ $recognition->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($recognition->parent_identity_document ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-primary rounded">
                                            <i class="mdi mdi-card-account-details"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Pièce d'identité parent</h6>
                                        <small class="text-muted">cni_parent_{{ $recognition->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($recognition->witness_statements ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-warning rounded">
                                            <i class="mdi mdi-account-group"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Témoignages</h6>
                                        <small class="text-muted">temoignages_{{ $recognition->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($recognition->consent_document ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-info rounded">
                                            <i class="mdi mdi-file-sign"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Consentement</h6>
                                        <small class="text-muted">consentement_{{ $recognition->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Informations administratives -->
        <div class="col-lg-4">
            <!-- Statut et workflow -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-cog-outline me-2"></i>
                        Statut administratif
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @switch($recognition->status ?? 'draft')
                                @case('draft')
                                    <div class="avatar avatar-sm">
                                        <div class="avatar-initial bg-warning rounded">
                                            <i class="mdi mdi-pencil"></i>
                                        </div>
                                    </div>
                                    @break
                                @case('submitted')
                                    <div class="avatar avatar-sm">
                                        <div class="avatar-initial bg-info rounded">
                                            <i class="mdi mdi-send"></i>
                                        </div>
                                    </div>
                                    @break
                                @case('validated')
                                    <div class="avatar avatar-sm">
                                        <div class="avatar-initial bg-success rounded">
                                            <i class="mdi mdi-check"></i>
                                        </div>
                                    </div>
                                    @break
                                @case('registered')
                                    <div class="avatar avatar-sm">
                                        <div class="avatar-initial bg-primary rounded">
                                            <i class="mdi mdi-bookmark-check"></i>
                                        </div>
                                    </div>
                                    @break
                            @endswitch
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0">{{ ucfirst($recognition->status ?? 'draft') }}</h6>
                            <small class="text-muted">Dernière mise à jour: {{ $recognition->updated_at ? $recognition->updated_at->format('d/m/Y H:i') : 'Jamais' }}</small>
                        </div>
                    </div>

                    <div class="timeline timeline-advance">
                        <div class="timeline-item">
                            <span class="timeline-indicator timeline-indicator-success">
                                <i class="mdi mdi-check"></i>
                            </span>
                            <div class="timeline-event">
                                <div class="timeline-header">
                                    <h6 class="mb-0">Création</h6>
                                    <small class="text-muted">{{ $recognition->created_at ? $recognition->created_at->format('d/m/Y H:i') : '15/01/2025 10:30' }}</small>
                                </div>
                                <p class="mb-0">Acte créé par {{ $recognition->created_by ?? 'Admin SIGESC' }}</p>
                            </div>
                        </div>

                        @if(in_array($recognition->status ?? 'draft', ['submitted', 'validated', 'registered']))
                            <div class="timeline-item">
                                <span class="timeline-indicator timeline-indicator-primary">
                                    <i class="mdi mdi-send"></i>
                                </span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Soumission</h6>
                                        <small class="text-muted">{{ $recognition->submitted_at ? $recognition->submitted_at->format('d/m/Y H:i') : '15/01/2025 11:00' }}</small>
                                    </div>
                                    <p class="mb-0">Soumis pour validation</p>
                                </div>
                            </div>
                        @endif

                        @if(in_array($recognition->status ?? 'draft', ['validated', 'registered']))
                            <div class="timeline-item">
                                <span class="timeline-indicator timeline-indicator-info">
                                    <i class="mdi mdi-check-circle"></i>
                                </span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Validation</h6>
                                        <small class="text-muted">{{ $recognition->validated_at ? $recognition->validated_at->format('d/m/Y H:i') : '16/01/2025 14:20' }}</small>
                                    </div>
                                    <p class="mb-0">Validé par {{ $recognition->validated_by ?? 'Superviseur SIGESC' }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-lightning-bolt me-2"></i>
                        Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @can('update', $recognition ?? new \App\Models\CivilStatus())
                            <a href="{{ route('civil-status.recognitions.edit', $recognition->id ?? 1) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil me-2"></i>Modifier l'acte
                            </a>
                        @endcan

                        <button type="button" class="btn btn-primary">
                            <i class="mdi mdi-download me-2"></i>Télécharger PDF
                        </button>

                        <button type="button" class="btn btn-info">
                            <i class="mdi mdi-printer me-2"></i>Imprimer
                        </button>

                        @if(($recognition->status ?? 'draft') == 'draft')
                            <button type="button" class="btn btn-success">
                                <i class="mdi mdi-send me-2"></i>Soumettre pour validation
                            </button>
                        @endif

                        @if(($recognition->status ?? 'draft') == 'submitted')
                            @can('validate', $recognition ?? new \App\Models\CivilStatus())
                                <button type="button" class="btn btn-success">
                                    <i class="mdi mdi-check me-2"></i>Valider l'acte
                                </button>
                                <button type="button" class="btn btn-danger">
                                    <i class="mdi mdi-close me-2"></i>Rejeter
                                </button>
                            @endcan
                        @endif

                        <a href="{{ route('civil-status.recognitions.index') }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Actions workflow
    const workflowButtons = document.querySelectorAll('[data-action]');
    
    workflowButtons.forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            const recognitionId = {{ $recognition->id ?? 1 }};
            
            // Implement workflow actions
            console.log(`Action ${action} for recognition ID ${recognitionId}`);
        });
    });
    
    // Print functionality
    const printButton = document.querySelector('.btn:has(.mdi-printer)');
    if (printButton) {
        printButton.addEventListener('click', function() {
            window.print();
        });
    }
});
</script>
@endsection
