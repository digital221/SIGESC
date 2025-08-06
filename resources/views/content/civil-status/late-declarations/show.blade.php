@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détail Déclaration Tardive')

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
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-clock-alert-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Déclaration Tardive #{{ $lateDeclaration->reference_number ?? 'DT-2025-001' }}</h4>
                                <p class="card-text mb-0 opacity-75">
                                    {{ ($lateDeclaration->child_first_name ?? 'Ousmane') . ' ' . ($lateDeclaration->child_last_name ?? 'NDIAYE') }} - Service État Civil SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($lateDeclaration->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $lateDeclaration->status ?? 'Brouillon' }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert for late declaration -->
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <h6 class="alert-heading">
            <i class="mdi mdi-alert-outline me-2"></i>Déclaration tardive
        </h6>
        <p class="mb-0">
            <strong>⚠️ ATTENTION :</strong> Cette déclaration concerne une naissance survenue il y a plus de 30 jours. 
            Une procédure spéciale et des justifications supplémentaires sont requises.
        </p>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                    <small class="text-muted">{{ $lateDeclaration->created_at ? $lateDeclaration->created_at->format('d/m/Y H:i') : 'Non défini' }}</small>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Prénom(s)</label>
                            <p class="fw-semibold">{{ $lateDeclaration->child_first_name ?? 'Ousmane' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom de famille</label>
                            <p class="fw-semibold">{{ $lateDeclaration->child_last_name ?? 'NDIAYE' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-calendar me-1"></i>
                                {{ $lateDeclaration->birth_date ? \Carbon\Carbon::parse($lateDeclaration->birth_date)->format('d/m/Y') : '10/11/2024' }}
                                <span class="badge bg-label-warning ms-2">
                                    {{ $lateDeclaration->birth_date ? \Carbon\Carbon::parse($lateDeclaration->birth_date)->diffInDays(now()) : '72' }} jours
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lieu de naissance</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-map-marker me-1"></i>
                                {{ $lateDeclaration->birth_place ?? 'Domicile familial, Pikine' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Sexe</label>
                            <p class="fw-semibold">
                                @if(($lateDeclaration->gender ?? 'M') == 'F')
                                    <span class="badge bg-label-pink">Féminin</span>
                                @else
                                    <span class="badge bg-label-primary">Masculin</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Poids à la naissance</label>
                            <p class="fw-semibold">{{ $lateDeclaration->birth_weight ?? '3.2' }} kg</p>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-muted">Motif de la déclaration tardive</label>
                            <p class="fw-semibold text-warning">
                                <i class="mdi mdi-alert-circle me-1"></i>
                                {{ $lateDeclaration->late_reason ?? 'Accouchement à domicile non assisté, méconnaissance des délais légaux' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations des parents -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account-multiple me-2"></i>
                        Informations des parents
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Père -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="mdi mdi-account-tie me-2"></i>Père
                            </h6>
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label text-muted">Nom complet</label>
                                    <p class="fw-semibold">{{ $lateDeclaration->father_name ?? 'Ibrahima NDIAYE' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Date de naissance</label>
                                    <p class="fw-semibold">
                                        <i class="mdi mdi-calendar me-1"></i>
                                        {{ $lateDeclaration->father_birth_date ? \Carbon\Carbon::parse($lateDeclaration->father_birth_date)->format('d/m/Y') : '05/03/1980' }}
                                    </p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Lieu de naissance</label>
                                    <p class="fw-semibold">{{ $lateDeclaration->father_birth_place ?? 'Kaolack, Sénégal' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Profession</label>
                                    <p class="fw-semibold">{{ $lateDeclaration->father_profession ?? 'Mécanicien' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Nationalité</label>
                                    <p class="fw-semibold">
                                        <span class="badge bg-label-primary">{{ $lateDeclaration->father_nationality ?? 'Sénégalaise' }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Mère -->
                        <div class="col-md-6">
                            <h6 class="text-pink mb-3">
                                <i class="mdi mdi-account-heart me-2"></i>Mère
                            </h6>
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label text-muted">Nom complet</label>
                                    <p class="fw-semibold">{{ $lateDeclaration->mother_name ?? 'Mame Diarra SECK' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Date de naissance</label>
                                    <p class="fw-semibold">
                                        <i class="mdi mdi-calendar me-1"></i>
                                        {{ $lateDeclaration->mother_birth_date ? \Carbon\Carbon::parse($lateDeclaration->mother_birth_date)->format('d/m/Y') : '18/07/1985' }}
                                    </p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Lieu de naissance</label>
                                    <p class="fw-semibold">{{ $lateDeclaration->mother_birth_place ?? 'Rufisque, Sénégal' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Profession</label>
                                    <p class="fw-semibold">{{ $lateDeclaration->mother_profession ?? 'Couturière' }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Nationalité</label>
                                    <p class="fw-semibold">
                                        <span class="badge bg-label-primary">{{ $lateDeclaration->mother_nationality ?? 'Sénégalaise' }}</span>
                                    </p>
                                </div>
                            </div>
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
                            <p class="fw-semibold">{{ $lateDeclaration->declarant_name ?? 'Ibrahima NDIAYE' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Lien avec l'enfant</label>
                            <p class="fw-semibold">
                                <span class="badge bg-label-info">{{ $lateDeclaration->declarant_relationship ?? 'Père' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Téléphone</label>
                            <p class="fw-semibold">
                                <i class="mdi mdi-phone me-1"></i>
                                {{ $lateDeclaration->declarant_phone ?? '+221 76 543 21 09' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Adresse</label>
                            <p class="fw-semibold">{{ $lateDeclaration->declarant_address ?? 'Pikine, Dakar' }}</p>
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
                        @if($lateDeclaration->medical_certificate ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-success rounded">
                                            <i class="mdi mdi-file-check"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Certificat médical</h6>
                                        <small class="text-muted">certificat_medical_{{ $lateDeclaration->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($lateDeclaration->parents_identity_documents ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-primary rounded">
                                            <i class="mdi mdi-card-account-details"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Pièces d'identité parents</h6>
                                        <small class="text-muted">cni_parents_{{ $lateDeclaration->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($lateDeclaration->witness_statements ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-warning rounded">
                                            <i class="mdi mdi-account-group"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Témoignages</h6>
                                        <small class="text-muted">temoignages_{{ $lateDeclaration->id ?? '1' }}.pdf</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($lateDeclaration->justification_documents ?? true)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-danger rounded">
                                            <i class="mdi mdi-file-alert"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Justificatifs du retard</h6>
                                        <small class="text-muted">justificatifs_{{ $lateDeclaration->id ?? '1' }}.pdf</small>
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
                            @switch($lateDeclaration->status ?? 'draft')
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
                            <h6 class="mb-0">{{ ucfirst($lateDeclaration->status ?? 'draft') }}</h6>
                            <small class="text-muted">Dernière mise à jour: {{ $lateDeclaration->updated_at ? $lateDeclaration->updated_at->format('d/m/Y H:i') : 'Jamais' }}</small>
                        </div>
                    </div>

                    <!-- Délai de déclaration -->
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="mdi mdi-clock-alert me-2"></i>Délai dépassé
                        </h6>
                        <p class="mb-0">
                            Déclaration effectuée avec <strong>{{ $lateDeclaration->birth_date ? \Carbon\Carbon::parse($lateDeclaration->birth_date)->diffInDays(now()) : '72' }} jours</strong> de retard.
                            <br><small class="text-muted">Délai légal : 30 jours maximum</small>
                        </p>
                    </div>

                    <div class="timeline timeline-advance">
                        <div class="timeline-item">
                            <span class="timeline-indicator timeline-indicator-success">
                                <i class="mdi mdi-check"></i>
                            </span>
                            <div class="timeline-event">
                                <div class="timeline-header">
                                    <h6 class="mb-0">Création</h6>
                                    <small class="text-muted">{{ $lateDeclaration->created_at ? $lateDeclaration->created_at->format('d/m/Y H:i') : '22/01/2025 16:45' }}</small>
                                </div>
                                <p class="mb-0">Déclaration créée par {{ $lateDeclaration->created_by ?? 'Admin SIGESC' }}</p>
                            </div>
                        </div>

                        @if(in_array($lateDeclaration->status ?? 'draft', ['submitted', 'validated', 'registered']))
                            <div class="timeline-item">
                                <span class="timeline-indicator timeline-indicator-primary">
                                    <i class="mdi mdi-send"></i>
                                </span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Soumission</h6>
                                        <small class="text-muted">{{ $lateDeclaration->submitted_at ? $lateDeclaration->submitted_at->format('d/m/Y H:i') : '22/01/2025 17:00' }}</small>
                                    </div>
                                    <p class="mb-0">Soumis pour examen spécial</p>
                                </div>
                            </div>
                        @endif

                        @if(in_array($lateDeclaration->status ?? 'draft', ['validated', 'registered']))
                            <div class="timeline-item">
                                <span class="timeline-indicator timeline-indicator-info">
                                    <i class="mdi mdi-check-circle"></i>
                                </span>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Validation</h6>
                                        <small class="text-muted">{{ $lateDeclaration->validated_at ? $lateDeclaration->validated_at->format('d/m/Y H:i') : '23/01/2025 10:30' }}</small>
                                    </div>
                                    <p class="mb-0">Validé par {{ $lateDeclaration->validated_by ?? 'Superviseur SIGESC' }}</p>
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
                        @can('update', $lateDeclaration ?? new \App\Models\CivilStatus())
                            <a href="{{ route('civil-status.late-declarations.edit', $lateDeclaration->id ?? 1) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil me-2"></i>Modifier la déclaration
                            </a>
                        @endcan

                        <button type="button" class="btn btn-primary">
                            <i class="mdi mdi-download me-2"></i>Télécharger PDF
                        </button>

                        <button type="button" class="btn btn-info">
                            <i class="mdi mdi-printer me-2"></i>Imprimer
                        </button>

                        @if(($lateDeclaration->status ?? 'draft') == 'draft')
                            <button type="button" class="btn btn-success">
                                <i class="mdi mdi-send me-2"></i>Soumettre pour examen
                            </button>
                        @endif

                        @if(($lateDeclaration->status ?? 'draft') == 'submitted')
                            @can('validate', $lateDeclaration ?? new \App\Models\CivilStatus())
                                <button type="button" class="btn btn-success">
                                    <i class="mdi mdi-check me-2"></i>Valider la déclaration
                                </button>
                                <button type="button" class="btn btn-danger">
                                    <i class="mdi mdi-close me-2"></i>Rejeter
                                </button>
                            @endcan
                        @endif

                        <a href="{{ route('civil-status.late-declarations.index') }}" class="btn btn-outline-secondary">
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
            const lateDeclarationId = {{ $lateDeclaration->id ?? 1 }};
            
            // Implement workflow actions
            console.log(`Action ${action} for late declaration ID ${lateDeclarationId}`);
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
