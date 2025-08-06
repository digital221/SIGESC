@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de la Reconnaissance')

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
                                <div class="avatar-initial bg-label-success rounded-circle">
                                    <i class="mdi mdi-account-check-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Détails de la Reconnaissance</h4>
                                <p class="text-muted mb-0">{{ $recognition->reference_number ?? 'REC-2025-AMB-0001' }}</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.recognitions.edit', $recognition->id ?? 1) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                            </a>
                            <a href="{{ route('civil-status.recognitions.index') }}" class="btn btn-outline-secondary">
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
                                $status = $recognition->status ?? 'submitted';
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
                                    <small class="text-muted">Dernière mise à jour : {{ $recognition->updated_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</small>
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

                    <!-- Type de reconnaissance -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-format-list-bulleted me-2"></i>
                                Type de reconnaissance
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $type = $recognition->recognition_type ?? 'paternity';
                                $typeLabels = [
                                    'paternity' => ['label' => 'Reconnaissance de paternité', 'color' => 'primary', 'icon' => 'mdi-account-tie'],
                                    'maternity' => ['label' => 'Reconnaissance de maternité', 'color' => 'info', 'icon' => 'mdi-account-heart'],
                                    'both' => ['label' => 'Reconnaissance des deux parents', 'color' => 'success', 'icon' => 'mdi-account-multiple']
                                ];
                                $typeInfo = $typeLabels[$type] ?? $typeLabels['paternity'];
                            @endphp

                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-{{ $typeInfo['color'] }} rounded-circle">
                                        <i class="mdi {{ $typeInfo['icon'] }} mdi-20px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $typeInfo['label'] }}</h6>
                                    <small class="text-muted">Date de reconnaissance : {{ $recognition->recognition_date ?? '15 janvier 2025' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations de l'enfant -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-baby-face-outline me-2"></i>
                                Informations de l'enfant
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="border rounded p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-success rounded-circle">
                                            <i class="mdi mdi-baby-face-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h6 class="mb-0">Enfant reconnu</h6>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nom complet</label>
                                        <p class="mb-0 fw-medium">{{ $recognition->child_first_name ?? 'Aminata' }} {{ $recognition->child_last_name ?? 'DIOP' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Sexe</label>
                                        <p class="mb-0">{{ $recognition->child_gender == 'male' ? 'Masculin' : 'Féminin' ?? 'Féminin' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Date de naissance</label>
                                        <p class="mb-0">{{ $recognition->child_birth_date ?? '15 août 2023' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Lieu de naissance</label>
                                        <p class="mb-0">{{ $recognition->child_birth_place ?? 'Paris, France' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nationalité</label>
                                        <p class="mb-0">{{ $recognition->child_nationality ?? 'Sénégalaise' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">N° acte de naissance</label>
                                        <p class="mb-0">{{ $recognition->birth_certificate_number ?? 'ACT-2023-0123' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Âge actuel</label>
                                        @php
                                            $birthDate = $recognition->child_birth_date ?? '2023-08-15';
                                            $age = \Carbon\Carbon::parse($birthDate)->age;
                                        @endphp
                                        <p class="mb-0 fw-medium">{{ $age }} {{ $age > 1 ? 'ans' : 'an' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du parent reconnaissant -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-account-plus-outline me-2"></i>
                                Informations du parent reconnaissant
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="border rounded p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                            <i class="mdi mdi-account-plus-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h6 class="mb-0">Parent reconnaissant</h6>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nom complet</label>
                                        <p class="mb-0 fw-medium">{{ $recognition->parent_first_name ?? 'Moussa' }} {{ $recognition->parent_last_name ?? 'FALL' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Date de naissance</label>
                                        <p class="mb-0">{{ $recognition->parent_birth_date ?? '12 mars 1985' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Lieu de naissance</label>
                                        <p class="mb-0">{{ $recognition->parent_birth_place ?? 'Dakar, Sénégal' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Nationalité</label>
                                        <p class="mb-0">{{ $recognition->parent_nationality ?? 'Sénégalaise' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Profession</label>
                                        <p class="mb-0">{{ $recognition->parent_profession ?? 'Ingénieur' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Téléphone</label>
                                        <p class="mb-0">{{ $recognition->parent_phone ?? '+33 6 12 34 56 78' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Email</label>
                                        <p class="mb-0">{{ $recognition->parent_email ?? 'moussa.fall@email.com' }}</p>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Adresse</label>
                                        <p class="mb-0">{{ $recognition->parent_address ?? '123 Avenue de la République, 75011 Paris' }}</p>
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
                                    ['name' => 'Acte de naissance de l\'enfant', 'file' => 'acte_naissance_enfant.pdf', 'status' => 'verified'],
                                    ['name' => 'Pièce d\'identité du parent', 'file' => 'piece_identite_parent.pdf', 'status' => 'verified'],
                                    ['name' => 'Acte de naissance du parent', 'file' => 'acte_naissance_parent.pdf', 'status' => 'pending'],
                                    ['name' => 'Documents additionnels', 'file' => 'documents_additionnels.pdf', 'status' => 'verified']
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
                                    <small class="text-muted">Date de demande</small>
                                    <p class="mb-0 fw-medium">{{ $recognition->created_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</p>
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
                                    <p class="mb-0 fw-medium">{{ $recognition->created_by ?? 'Agent consulaire' }}</p>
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
                                    <p class="mb-0 fw-medium">{{ $recognition->consular_fees ?? '25' }}€</p>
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
                                    <p class="mb-0 fw-medium">{{ $recognition->delivery_method ?? 'Retrait au consulat' }}</p>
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
                            @if(isset($recognition->notes) && $recognition->notes)
                                <p class="mb-3">{{ $recognition->notes }}</p>
                            @else
                                <p class="text-muted mb-3">Aucune note additionnelle pour cette reconnaissance.</p>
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
