@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails du Décès')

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
                                <div class="avatar-initial bg-label-dark rounded-circle">
                                    <i class="mdi mdi-account-remove-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Détails du Décès</h4>
                                <p class="text-muted mb-0">{{ $death->reference_number ?? 'DEC-2025-AMB-0001' }}</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.deaths.edit', $death->id ?? 1) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                            </a>
                            <a href="{{ route('civil-status.deaths.index') }}" class="btn btn-outline-secondary">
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
                                $status = $death->status ?? 'submitted';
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
                                    <small class="text-muted">Dernière mise à jour : {{ $death->updated_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</small>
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

                    <!-- Informations du décès -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-calendar-remove-outline me-2"></i>
                                Informations du décès
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Date du décès</label>
                                    <p class="mb-0 fw-medium">{{ $death->death_date ?? '10 décembre 2024' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Heure du décès</label>
                                    <p class="mb-0 fw-medium">{{ $death->death_time ?? '14:30' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Lieu du décès</label>
                                    <p class="mb-0 fw-medium">{{ $death->death_place ?? 'Paris, France' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Cause du décès</label>
                                    @php
                                        $cause = $death->death_cause ?? 'natural';
                                        $causeLabels = [
                                            'natural' => ['label' => 'Mort naturelle', 'color' => 'info'],
                                            'accident' => ['label' => 'Accident', 'color' => 'danger'],
                                            'illness' => ['label' => 'Maladie', 'color' => 'warning'],
                                            'other' => ['label' => 'Autre', 'color' => 'secondary']
                                        ];
                                        $causeInfo = $causeLabels[$cause] ?? $causeLabels['natural'];
                                    @endphp
                                    <p class="mb-0">
                                        <span class="badge bg-label-{{ $causeInfo['color'] }}">{{ $causeInfo['label'] }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du défunt -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-account-outline me-2"></i>
                                Informations du défunt
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="border rounded p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-dark rounded-circle">
                                            <i class="mdi mdi-account mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h6 class="mb-0">Défunt</h6>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nom complet</label>
                                        <p class="mb-0 fw-medium">{{ $death->deceased_first_name ?? 'Amadou' }} {{ $death->deceased_last_name ?? 'FALL' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Sexe</label>
                                        <p class="mb-0">{{ $death->deceased_gender == 'male' ? 'Masculin' : 'Féminin' ?? 'Masculin' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Date de naissance</label>
                                        <p class="mb-0">{{ $death->deceased_birth_date ?? '20 mai 1950' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Lieu de naissance</label>
                                        <p class="mb-0">{{ $death->deceased_birth_place ?? 'Dakar, Sénégal' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nationalité</label>
                                        <p class="mb-0">{{ $death->deceased_nationality ?? 'Sénégalaise' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Profession</label>
                                        <p class="mb-0">{{ $death->deceased_profession ?? 'Retraité' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Situation matrimoniale</label>
                                        @php
                                            $maritalStatus = $death->marital_status ?? 'married';
                                            $maritalLabels = [
                                                'single' => 'Célibataire',
                                                'married' => 'Marié(e)',
                                                'divorced' => 'Divorcé(e)',
                                                'widowed' => 'Veuf/Veuve'
                                            ];
                                        @endphp
                                        <p class="mb-0">{{ $maritalLabels[$maritalStatus] ?? 'Marié(e)' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Âge au décès</label>
                                        @php
                                            $birthDate = $death->deceased_birth_date ?? '1950-05-20';
                                            $deathDate = $death->death_date ?? '2024-12-10';
                                            $age = \Carbon\Carbon::parse($birthDate)->diffInYears(\Carbon\Carbon::parse($deathDate));
                                        @endphp
                                        <p class="mb-0 fw-medium">{{ $age }} ans</p>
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
                            <div class="border rounded p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                            <i class="mdi mdi-account-voice mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h6 class="mb-0">Déclarant</h6>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nom complet</label>
                                        <p class="mb-0 fw-medium">{{ $death->declarant_first_name ?? 'Fatou' }} {{ $death->declarant_last_name ?? 'DIOP' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Lien avec le défunt</label>
                                        @php
                                            $relationship = $death->relationship_to_deceased ?? 'child';
                                            $relationshipLabels = [
                                                'spouse' => 'Époux/Épouse',
                                                'child' => 'Enfant',
                                                'parent' => 'Parent',
                                                'sibling' => 'Frère/Sœur',
                                                'relative' => 'Autre parent',
                                                'friend' => 'Ami(e)',
                                                'official' => 'Autorité'
                                            ];
                                        @endphp
                                        <p class="mb-0">{{ $relationshipLabels[$relationship] ?? 'Enfant' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Téléphone</label>
                                        <p class="mb-0">{{ $death->declarant_phone ?? '+33 6 12 34 56 78' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Adresse</label>
                                        <p class="mb-0">{{ $death->declarant_address ?? '123 Rue de la Paix, 75001 Paris' }}</p>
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
                                    ['name' => 'Certificat médical de décès', 'file' => 'certificat_medical_deces.pdf', 'status' => 'verified'],
                                    ['name' => 'Pièce d\'identité du défunt', 'file' => 'piece_identite_defunt.pdf', 'status' => 'verified'],
                                    ['name' => 'Acte de naissance du défunt', 'file' => 'acte_naissance_defunt.pdf', 'status' => 'pending'],
                                    ['name' => 'Pièce d\'identité du déclarant', 'file' => 'piece_identite_declarant.pdf', 'status' => 'verified'],
                                    ['name' => 'Justificatif du lien familial', 'file' => 'justificatif_lien.pdf', 'status' => 'verified']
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
                                    <small class="text-muted">Date de déclaration</small>
                                    <p class="mb-0 fw-medium">{{ $death->created_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-account-outline"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Déclaré par</small>
                                    <p class="mb-0 fw-medium">{{ $death->created_by ?? 'Agent consulaire' }}</p>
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
                                    <p class="mb-0 fw-medium">{{ $death->consular_fees ?? '20' }}€</p>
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
                                    <p class="mb-0 fw-medium">{{ $death->delivery_method ?? 'Retrait au consulat' }}</p>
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
                            @if(isset($death->notes) && $death->notes)
                                <p class="mb-3">{{ $death->notes }}</p>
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
