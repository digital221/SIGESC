@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détail Acte de Décès')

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
            <div class="card bg-dark text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-cross-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Acte de Décès #{{ $death->reference_number ?? 'DEC-2025-001' }}</h4>
                                <p class="card-text mb-0 opacity-75">
                                    {{ ($death->deceased_first_name ?? 'Amadou') . ' ' . ($death->deceased_last_name ?? 'DIALLO') }} - Service État Civil SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($death->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $death->status ?? 'Brouillon' }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column: Informations du défunt -->
        <div class="col-lg-8">
            <!-- Informations personnelles -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-outline me-2"></i>
                        Informations du défunt
                    </h5>
                    <small class="text-muted">{{ $death->created_at ? $death->created_at->format('d/m/Y H:i') : 'Non défini' }}</small>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-semibold">{{ $death->deceased_first_name ?? 'Amadou' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom de famille</label>
                            <p class="fw-semibold">{{ $death->deceased_last_name ?? 'DIALLO' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-calendar me-1"></i>
                                {{ $death->birth_date ? \Carbon\Carbon::parse($death->birth_date)->format('d/m/Y') : '15/05/1950' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-map-marker me-1"></i>
                                {{ $death->birth_place ?? 'Dakar, Sénégal' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de décès</label>
                            <p class="fw-semibold text-danger">
                                <i class="mdi mdi-calendar-remove me-1"></i>
                                {{ $death->death_date ? \Carbon\Carbon::parse($death->death_date)->format('d/m/Y') : '20/01/2025' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de décès</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-hospital-building me-1"></i>
                                {{ $death->death_place ?? 'Hôpital Principal de Dakar' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Cause du décès</label>
                            <p class="fw-semibold">{{ $death->death_cause ?? 'Maladie naturelle' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Profession</label>
                            <p class="fw-semibold">{{ $death->profession ?? 'Retraité' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nationalité</label>
                            <p class="fw-semibold">
                                <span class="badge bg-label-primary">{{ $death->nationality ?? 'Sénégalaise' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Situation matrimoniale</label>
                            <p class="fw-semibold">{{ $death->marital_status ?? 'Marié(e)' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations du déclarant -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-voice me-2"></i>
                        Informations du déclarant
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom complet</label>
                            <p class="fw-semibold">{{ $death->declarant_name ?? 'Fatou FALL' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lien avec le défunt</label>
                            <p class="fw-semibold">
                                <span class="badge bg-label-info">{{ $death->declarant_relationship ?? 'Épouse' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Téléphone</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-phone me-1"></i>
                                {{ $death->declarant_phone ?? '+221 77 123 45 67' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Adresse</label>
                            <p class="fw-semibold">{{ $death->declarant_address ?? 'Plateau, Dakar' }}</p>
                        </div>
                    </div>
                </div>
            </div>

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
                        @if($death->medical_certificate ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-success rounded">
                                            <i class="mdi mdi-file-check"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Certificat médical</h6>
                                        <small class="text-muted">certificat_medical_{{ $death->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($death->identity_document ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-primary rounded">
                                            <i class="mdi mdi-card-account-details"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Pièce d'identité</h6>
                                        <small class="text-muted">cni_{{ $death->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($death->witness_statements ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-warning rounded">
                                            <i class="mdi mdi-account-group"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Témoignages</h6>
                                        <small class="text-muted">temoignages_{{ $death->id ?? '1' }}.pdf</small>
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
                            @switch($death->status ?? 'draft')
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
                            <h6 class="mb-0">{{ ucfirst($death->status ?? 'draft') }}</h6>
                            <small class="text-muted">Dernière mise à jour: {{ $death->updated_at ? $death->updated_at->format('d/m/Y H:i') : 'Jamais' }}</small>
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
                                    <small class="text-muted">{{ $death->created_at ? $death->created_at->format('d/m/Y H:i') : '20/01/2025 14:30' }}</small>
                                </div>
                                <p class="mb-0">Acte créé par {{ $death->created_by ?? 'Admin SIGESC' }}</p>
                            </div>
                        </div>

                        @if(in_array($death->status ?? 'draft', ['submitted', 'validated', 'registered']))
                            <div class="timeline-item">
                                <span class="timeline-indicator timeline-indicator-primary">
                                    <i class="mdi mdi-send"></i>
                                </span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Soumission</h6>
                                        <small class="text-muted">{{ $death->submitted_at ? $death->submitted_at->format('d/m/Y H:i') : '20/01/2025 15:00' }}</small>
                                    </div>
                                    <p class="mb-0">Soumis pour validation</p>
                                </div>
                            </div>
                        @endif

                        @if(in_array($death->status ?? 'draft', ['validated', 'registered']))
                            <div class="timeline-item">
                                <span class="timeline-indicator timeline-indicator-info">
                                    <i class="mdi mdi-check-circle"></i>
                                </span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Validation</h6>
                                        <small class="text-muted">{{ $death->validated_at ? $death->validated_at->format('d/m/Y H:i') : '21/01/2025 09:15' }}</small>
                                    </div>
                                    <p class="mb-0">Validé par {{ $death->validated_by ?? 'Superviseur SIGESC' }}</p>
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
                        @can('update', $death ?? new \App\Models\CivilStatus())
                            <a href="{{ route('civil-status.deaths.edit', $death->id ?? 1) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil me-2"></i>Modifier l'acte
                            </a>
                        @endcan

                        <button type="button" class="btn btn-primary">
                            <i class="mdi mdi-download me-2"></i>Télécharger PDF
                        </button>

                        <button type="button" class="btn btn-info">
                            <i class="mdi mdi-printer me-2"></i>Imprimer
                        </button>

                        @if(($death->status ?? 'draft') == 'draft')
                            <button type="button" class="btn btn-success">
                                <i class="mdi mdi-send me-2"></i>Soumettre pour validation
                            </button>
                        @endif

                        @if(($death->status ?? 'draft') == 'submitted')
                            @can('validate', $death ?? new \App\Models\CivilStatus())
                                <button type="button" class="btn btn-success">
                                    <i class="mdi mdi-check me-2"></i>Valider l'acte
                                </button>
                                <button type="button" class="btn btn-danger">
                                    <i class="mdi mdi-close me-2"></i>Rejeter
                                </button>
                            @endcan
                        @endif

                        <a href="{{ route('civil-status.deaths.index') }}" class="btn btn-outline-secondary">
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
            const deathId = {{ $death->id ?? 1 }};
            
            // Implement workflow actions
            console.log(`Action ${action} for death ID ${deathId}`);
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
