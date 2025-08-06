@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails du Mariage')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-danger rounded-circle">
                                    <i class="mdi mdi-heart-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Détails du Mariage</h4>
                                <p class="text-muted mb-0">{{ $marriage->reference_number ?? 'MAR-2025-AMB-0001' }}</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.marriages.edit', $marriage->id ?? 1) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                            </a>
                            <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-xl-8 col-lg-7 col-md-7">
                    <!-- Statut et workflow -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-timeline-outline me-2"></i>
                                Statut et progression
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $status = $marriage->status ?? 'submitted';
                                $statusLabels = [
                                    'draft' => ['label' => 'Brouillon', 'color' => 'secondary', 'icon' => 'mdi-file-document-edit-outline'],
                                    'submitted' => ['label' => 'Soumis', 'color' => 'info', 'icon' => 'mdi-send-outline'],
                                    'under_review' => ['label' => 'En examen', 'color' => 'warning', 'icon' => 'mdi-magnify'],
                                    'approved' => ['label' => 'Approuvé', 'color' => 'success', 'icon' => 'mdi-check-circle-outline'],
                                    'issued' => ['label' => 'Acte délivré', 'color' => 'primary', 'icon' => 'mdi-certificate-outline'],
                                    'collected' => ['label' => 'Retiré', 'color' => 'dark', 'icon' => 'mdi-package-variant-closed']
                                ];
                                $currentStatus = $statusLabels[$status] ?? $statusLabels['submitted'];
                            @endphp

                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-{{ $currentStatus['color'] }} rounded-circle">
                                        <i class="mdi {{ $currentStatus['icon'] }} mdi-20px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $currentStatus['label'] }}</h6>
                                    <small class="text-muted">Dernière mise à jour : {{ $marriage->updated_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</small>
                                </div>
                            </div>

                            <!-- Timeline -->
                            <div class="timeline timeline-center">
                                <div class="timeline-item {{ in_array($status, ['draft', 'submitted', 'under_review', 'approved', 'issued', 'collected']) ? 'timeline-item-success' : '' }}">
                                    <span class="timeline-indicator timeline-indicator-success">
                                        <i class="mdi mdi-send-outline"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Déclaration soumise</h6>
                                            <small class="text-muted">{{ $marriage->submitted_at?->format('d/m/Y H:i') ?? date('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Déclaration de mariage soumise par {{ $marriage->created_by ?? 'Agent consulaire' }}</p>
                                    </div>
                                </div>

                                <div class="timeline-item {{ in_array($status, ['under_review', 'approved', 'issued', 'collected']) ? 'timeline-item-warning' : '' }}">
                                    <span class="timeline-indicator timeline-indicator-warning">
                                        <i class="mdi mdi-magnify"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Examen en cours</h6>
                                            <small class="text-muted">{{ $marriage->review_started_at?->format('d/m/Y H:i') ?? '--' }}</small>
                                        </div>
                                        <p class="mb-0">Vérification des documents et informations</p>
                                    </div>
                                </div>

                                <div class="timeline-item {{ in_array($status, ['approved', 'issued', 'collected']) ? 'timeline-item-success' : '' }}">
                                    <span class="timeline-indicator timeline-indicator-success">
                                        <i class="mdi mdi-check-circle-outline"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Déclaration approuvée</h6>
                                            <small class="text-muted">{{ $marriage->approved_at?->format('d/m/Y H:i') ?? '--' }}</small>
                                        </div>
                                        <p class="mb-0">Approuvée par {{ $marriage->approved_by ?? 'Responsable état civil' }}</p>
                                    </div>
                                </div>

                                <div class="timeline-item {{ in_array($status, ['issued', 'collected']) ? 'timeline-item-primary' : '' }}">
                                    <span class="timeline-indicator timeline-indicator-primary">
                                        <i class="mdi mdi-certificate-outline"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Acte de mariage délivré</h6>
                                            <small class="text-muted">{{ $marriage->issued_at?->format('d/m/Y H:i') ?? '--' }}</small>
                                        </div>
                                        <p class="mb-0">Acte officiel généré et prêt</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions disponibles -->
                            <div class="mt-4">
                                <div class="d-flex gap-2 flex-wrap">
                                    @if($status === 'submitted')
                                        <button class="btn btn-warning btn-sm">
                                            <i class="mdi mdi-magnify me-1"></i>Commencer l'examen
                                        </button>
                                    @endif
                                    
                                    @if($status === 'under_review')
                                        <button class="btn btn-success btn-sm">
                                            <i class="mdi mdi-check-circle-outline me-1"></i>Approuver
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="mdi mdi-close-circle-outline me-1"></i>Rejeter
                                        </button>
                                    @endif
                                    
                                    @if($status === 'approved')
                                        <button class="btn btn-primary btn-sm">
                                            <i class="mdi mdi-certificate-outline me-1"></i>Générer l'acte
                                        </button>
                                    @endif
                                    
                                    @if(in_array($status, ['issued', 'collected']))
                                        <button class="btn btn-info btn-sm">
                                            <i class="mdi mdi-download me-1"></i>Télécharger l'acte
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du mariage -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-heart-outline me-2"></i>
                                Informations du mariage
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Date du mariage</label>
                                    <p class="mb-0 fw-medium">{{ $marriage->marriage_date ?? '15 décembre 2024' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Lieu du mariage</label>
                                    <p class="mb-0 fw-medium">{{ $marriage->marriage_place ?? 'Paris, France' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Type de cérémonie</label>
                                    @php
                                        $ceremonyType = $marriage->ceremony_type ?? 'civil';
                                        $ceremonyLabels = [
                                            'civil' => ['label' => 'Mariage civil', 'color' => 'info'],
                                            'religious' => ['label' => 'Mariage religieux', 'color' => 'warning'],
                                            'both' => ['label' => 'Civil et religieux', 'color' => 'success']
                                        ];
                                        $ceremony = $ceremonyLabels[$ceremonyType] ?? $ceremonyLabels['civil'];
                                    @endphp
                                    <p class="mb-0">
                                        <span class="badge bg-label-{{ $ceremony['color'] }}">{{ $ceremony['label'] }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Régime matrimonial</label>
                                    <p class="mb-0 fw-medium">{{ $marriage->matrimonial_regime ?? 'Communauté de biens' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations des époux -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-account-multiple-outline me-2"></i>
                                Informations des époux
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Époux -->
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar me-3">
                                                <div class="avatar-initial bg-label-primary rounded-circle">
                                                    <i class="mdi mdi-account mdi-20px"></i>
                                                </div>
                                            </div>
                                            <h6 class="mb-0">Époux</h6>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Nom complet</label>
                                            <p class="mb-0 fw-medium">{{ $marriage->husband_first_name ?? 'Jean' }} {{ $marriage->husband_last_name ?? 'DUPONT' }}</p>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Date de naissance</label>
                                            <p class="mb-0">{{ $marriage->husband_birth_date ?? '15 mars 1985' }}</p>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Lieu de naissance</label>
                                            <p class="mb-0">{{ $marriage->husband_birth_place ?? 'Dakar, Sénégal' }}</p>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Profession</label>
                                            <p class="mb-0">{{ $marriage->husband_profession ?? 'Ingénieur' }}</p>
                                        </div>
                                        
                                        <div class="mb-0">
                                            <label class="form-label text-muted small">Nationalité</label>
                                            <p class="mb-0">{{ $marriage->husband_nationality ?? 'Sénégalaise' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Épouse -->
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar me-3">
                                                <div class="avatar-initial bg-label-danger rounded-circle">
                                                    <i class="mdi mdi-account mdi-20px"></i>
                                                </div>
                                            </div>
                                            <h6 class="mb-0">Épouse</h6>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Nom complet</label>
                                            <p class="mb-0 fw-medium">{{ $marriage->wife_first_name ?? 'Marie' }} {{ $marriage->wife_last_name ?? 'MARTIN' }}</p>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Date de naissance</label>
                                            <p class="mb-0">{{ $marriage->wife_birth_date ?? '22 juillet 1987' }}</p>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Lieu de naissance</label>
                                            <p class="mb-0">{{ $marriage->wife_birth_place ?? 'Saint-Louis, Sénégal' }}</p>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Profession</label>
                                            <p class="mb-0">{{ $marriage->wife_profession ?? 'Médecin' }}</p>
                                        </div>
                                        
                                        <div class="mb-0">
                                            <label class="form-label text-muted small">Nationalité</label>
                                            <p class="mb-0">{{ $marriage->wife_nationality ?? 'Sénégalaise' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents justificatifs -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                                Documents justificatifs
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $documents = [
                                    ['name' => 'Acte de naissance époux', 'file' => 'acte_naissance_epoux.pdf', 'status' => 'verified'],
                                    ['name' => 'Acte de naissance épouse', 'file' => 'acte_naissance_epouse.pdf', 'status' => 'verified'],
                                    ['name' => 'Certificat de célibat époux', 'file' => 'certificat_celibat_epoux.pdf', 'status' => 'pending'],
                                    ['name' => 'Certificat de célibat épouse', 'file' => 'certificat_celibat_epouse.pdf', 'status' => 'verified'],
                                    ['name' => 'Pièces d\'identité', 'file' => 'pieces_identite.pdf', 'status' => 'verified']
                                ];
                            @endphp

                            <div class="row g-3">
                                @foreach($documents as $doc)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 border rounded">
                                            <div class="avatar me-3">
                                                <div class="avatar-initial bg-label-{{ $doc['status'] === 'verified' ? 'success' : 'warning' }} rounded-circle">
                                                    <i class="mdi mdi-file-document-outline mdi-20px"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0">{{ $doc['name'] }}</h6>
                                                <small class="text-muted">{{ $doc['file'] }}</small>
                                            </div>
                                            <div class="d-flex gap-1">
                                                @if($doc['status'] === 'verified')
                                                    <span class="badge bg-label-success">Vérifié</span>
                                                @else
                                                    <span class="badge bg-label-warning">En attente</span>
                                                @endif
                                                <button class="btn btn-sm btn-outline-primary">
                                                    <i class="mdi mdi-download"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-xl-4 col-lg-5 col-md-5">
                    <!-- Informations rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-information-outline me-2"></i>
                                Informations rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-calendar-outline"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Date de création</small>
                                    <p class="mb-0 fw-medium">{{ $marriage->created_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-account-outline"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Créé par</small>
                                    <p class="mb-0 fw-medium">{{ $marriage->created_by ?? 'Agent consulaire' }}</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-currency-eur"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Frais consulaires</small>
                                    <p class="mb-0 fw-medium">{{ $marriage->consular_fees ?? '30' }}€</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-0">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                        <i class="mdi mdi-truck-delivery-outline"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Mode de livraison</small>
                                    <p class="mb-0 fw-medium">{{ $marriage->delivery_method ?? 'Retrait au consulat' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes et commentaires -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-note-text-outline me-2"></i>
                                Notes et commentaires
                            </h5>
                        </div>
                        <div class="card-body">
                            @if(isset($marriage->notes) && $marriage->notes)
                                <p class="mb-3">{{ $marriage->notes }}</p>
                            @else
                                <p class="text-muted mb-3">Aucune note additionnelle pour cette déclaration.</p>
                            @endif

                            <div class="border-top pt-3">
                                <h6 class="mb-2">Ajouter un commentaire</h6>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control form-control-sm" placeholder="Votre commentaire...">
                                    <button class="btn btn-primary btn-sm">
                                        <i class="mdi mdi-send"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-lightning-bolt-outline me-2"></i>
                                Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary">
                                    <i class="mdi mdi-printer me-2"></i>Imprimer le dossier
                                </button>
                                <button class="btn btn-outline-info">
                                    <i class="mdi mdi-email-outline me-2"></i>Envoyer par email
                                </button>
                                <button class="btn btn-outline-success">
                                    <i class="mdi mdi-whatsapp me-2"></i>Notifier WhatsApp
                                </button>
                                <button class="btn btn-outline-warning">
                                    <i class="mdi mdi-history me-2"></i>Voir l'historique
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
        <script>
            $(document).ready(function() {
                // Workflow actions
                $('.btn-warning, .btn-success, .btn-danger, .btn-primary').on('click', function(e) {
                    e.preventDefault();
                    
                    const action = $(this).text().trim();
                    
                    Swal.fire({
                        title: 'Confirmer l\'action',
                        text: `Voulez-vous vraiment ${action.toLowerCase()} ?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#696cff',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Oui, confirmer',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Add workflow logic here
                            Swal.fire(
                                'Action effectuée !',
                                `L'action "${action}" a été effectuée avec succès.`,
                                'success'
                            );
                        }
                    });
                });

                // Comment submission
                $('.btn-primary[type="button"]').on('click', function() {
                    const comment = $(this).siblings('input').val();
                    if (comment.trim()) {
                        // Add comment logic here
                        $(this).siblings('input').val('');
                        
                        Swal.fire({
                            title: 'Commentaire ajouté !',
                            text: 'Votre commentaire a été ajouté avec succès.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });

                // Quick actions
                $('.btn-outline-primary, .btn-outline-info, .btn-outline-success, .btn-outline-warning').on('click', function(e) {
                    e.preventDefault();
                    
                    const action = $(this).text().trim();
                    
                    Swal.fire({
                        title: 'Action en cours...',
                        text: `${action} en cours de traitement.`,
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false
                    });
                });
            });
        </script>
    @endpush
@endsection
