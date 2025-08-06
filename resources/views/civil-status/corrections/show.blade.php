@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de la Correction')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('content')
    @php
        // Données simulées pour la démonstration
        $correction = (object) [
            'id' => 1,
            'reference_number' => 'COR-2025-AMB-0001',
            'status' => 'under_review',
            'document_type' => 'birth',
            'correction_type' => 'material_error',
            'applicant_first_name' => 'Ousmane',
            'applicant_last_name' => 'DIALLO',
            'applicant_phone' => '+33 6 12 34 56 78',
            'applicant_email' => 'ousmane.diallo@email.com',
            'applicant_address' => '15 rue de la République, 75011 Paris',
            'original_document_number' => 'NAISS-2020-DAK-0123',
            'original_document_date' => '2020-03-15',
            'error_description' => 'Erreur dans l\'orthographe du prénom : "Ousmane" au lieu de "Ousman"',
            'correction_requested' => 'Corriger le prénom de "Ousman" vers "Ousmane"',
            'justification' => 'Erreur de saisie lors de l\'enregistrement initial. Pièces d\'identité jointes comme preuves.',
            'fees_amount' => 25.00,
            'processing_time' => '10-15 jours',
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(2)
        ];

        $statusLabels = [
            'draft' => ['label' => 'Brouillon', 'color' => 'secondary', 'icon' => 'mdi-file-outline'],
            'submitted' => ['label' => 'Soumis', 'color' => 'info', 'icon' => 'mdi-send-outline'],
            'under_review' => ['label' => 'En examen', 'color' => 'warning', 'icon' => 'mdi-eye-outline'],
            'approved' => ['label' => 'Approuvé', 'color' => 'success', 'icon' => 'mdi-check-circle-outline'],
            'rejected' => ['label' => 'Rejeté', 'color' => 'danger', 'icon' => 'mdi-close-circle-outline'],
            'completed' => ['label' => 'Terminé', 'color' => 'dark', 'icon' => 'mdi-check-all']
        ];

        $statusInfo = $statusLabels[$correction->status] ?? $statusLabels['submitted'];

        $docTypeLabels = [
            'birth' => ['label' => 'Acte de naissance', 'color' => 'success', 'icon' => 'mdi-baby-face-outline'],
            'marriage' => ['label' => 'Acte de mariage', 'color' => 'danger', 'icon' => 'mdi-heart-outline'],
            'death' => ['label' => 'Acte de décès', 'color' => 'dark', 'icon' => 'mdi-account-remove-outline'],
            'recognition' => ['label' => 'Acte de reconnaissance', 'color' => 'info', 'icon' => 'mdi-account-check-outline']
        ];

        $docTypeInfo = $docTypeLabels[$correction->document_type] ?? $docTypeLabels['birth'];

        $corrTypeLabels = [
            'material_error' => ['label' => 'Erreur matérielle', 'color' => 'warning'],
            'omission' => ['label' => 'Omission', 'color' => 'info'],
            'addition' => ['label' => 'Addition', 'color' => 'success'],
            'rectification' => ['label' => 'Rectification', 'color' => 'primary']
        ];

        $corrTypeInfo = $corrTypeLabels[$correction->correction_type] ?? $corrTypeLabels['material_error'];
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- Header avec actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-warning rounded-circle">
                                    <i class="mdi mdi-file-edit-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Correction {{ $correction->reference_number }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-label-{{ $statusInfo['color'] }}">
                                        <i class="{{ $statusInfo['icon'] }} me-1"></i>{{ $statusInfo['label'] }}
                                    </span>
                                    <span class="badge bg-label-{{ $docTypeInfo['color'] }}">
                                        <i class="{{ $docTypeInfo['icon'] }} me-1"></i>{{ $docTypeInfo['label'] }}
                                    </span>
                                    <span class="badge bg-label-{{ $corrTypeInfo['color'] }}">{{ $corrTypeInfo['label'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.corrections.edit', $correction->id) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-cog-outline me-1"></i>Actions
                                </button>
                                <ul class="dropdown-menu">
                                    @if($correction->status === 'submitted')
                                        <li><a class="dropdown-item text-info" href="#" onclick="startReview()">
                                            <i class="mdi mdi-eye-outline me-2"></i>Commencer l'examen
                                        </a></li>
                                    @endif
                                    @if($correction->status === 'under_review')
                                        <li><a class="dropdown-item text-success" href="#" onclick="approveCorrection()">
                                            <i class="mdi mdi-check-circle-outline me-2"></i>Approuver
                                        </a></li>
                                        <li><a class="dropdown-item text-danger" href="#" onclick="rejectCorrection()">
                                            <i class="mdi mdi-close-circle-outline me-2"></i>Rejeter
                                        </a></li>
                                    @endif
                                    @if($correction->status === 'approved')
                                        <li><a class="dropdown-item text-primary" href="#" onclick="completeCorrection()">
                                            <i class="mdi mdi-check-all me-2"></i>Marquer comme terminé
                                        </a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#" onclick="generatePDF()">
                                        <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
                                    </a></li>
                                    <li><a class="dropdown-item" href="#" onclick="sendNotification()">
                                        <i class="mdi mdi-send-outline me-2"></i>Envoyer notification
                                    </a></li>
                                </ul>
                            </div>
                            <a href="{{ route('civil-status.corrections.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-lg-8">
                    <!-- Informations du demandeur -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-account-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <h5 class="mb-0">Informations du demandeur</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Nom complet</label>
                                    <p class="fw-medium">{{ $correction->applicant_first_name }} {{ $correction->applicant_last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Téléphone</label>
                                    <p class="fw-medium">{{ $correction->applicant_phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Email</label>
                                    <p class="fw-medium">{{ $correction->applicant_email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Adresse</label>
                                    <p class="fw-medium">{{ $correction->applicant_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails de la correction -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                        <i class="mdi mdi-file-edit-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <h5 class="mb-0">Détails de la correction</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Document original</label>
                                    <p class="fw-medium">{{ $correction->original_document_number }}</p>
                                    <small class="text-muted">Date : {{ \Carbon\Carbon::parse($correction->original_document_date)->format('d/m/Y') }}</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Type de correction</label>
                                    <p class="fw-medium">
                                        <span class="badge bg-label-{{ $corrTypeInfo['color'] }}">{{ $corrTypeInfo['label'] }}</span>
                                    </p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Description de l'erreur</label>
                                    <div class="alert alert-warning">
                                        <i class="mdi mdi-alert-outline me-2"></i>
                                        {{ $correction->error_description }}
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Correction demandée</label>
                                    <div class="alert alert-info">
                                        <i class="mdi mdi-information-outline me-2"></i>
                                        {{ $correction->correction_requested }}
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Justification</label>
                                    <p class="fw-medium">{{ $correction->justification }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents joints -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-paperclip mdi-20px"></i>
                                    </div>
                                </div>
                                <h5 class="mb-0">Documents joints</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @php
                                    $documents = [
                                        ['name' => 'Pièce d\'identité du demandeur', 'file' => 'piece_identite.pdf', 'size' => '2.3 MB', 'type' => 'pdf'],
                                        ['name' => 'Document original à corriger', 'file' => 'acte_original.pdf', 'size' => '1.8 MB', 'type' => 'pdf'],
                                        ['name' => 'Justificatifs supplémentaires', 'file' => 'justificatifs.pdf', 'size' => '3.1 MB', 'type' => 'pdf']
                                    ];
                                @endphp
                                @foreach($documents as $document)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 border rounded">
                                            <div class="avatar me-3">
                                                <div class="avatar-initial bg-label-danger rounded">
                                                    <i class="mdi mdi-file-pdf-box mdi-20px"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0">{{ $document['name'] }}</h6>
                                                <small class="text-muted">{{ $document['file'] }} ({{ $document['size'] }})</small>
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#"><i class="mdi mdi-eye-outline me-2"></i>Voir</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="mdi mdi-download me-2"></i>Télécharger</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Informations de traitement -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-information-outline me-2"></i>
                                Informations de traitement
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Statut actuel</span>
                                <span class="badge bg-label-{{ $statusInfo['color'] }}">
                                    <i class="{{ $statusInfo['icon'] }} me-1"></i>{{ $statusInfo['label'] }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Frais</span>
                                <span class="fw-bold text-primary">{{ number_format($correction->fees_amount, 2) }}€</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Délai de traitement</span>
                                <span class="fw-medium">{{ $correction->processing_time }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Date de création</span>
                                <span class="fw-medium">{{ $correction->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted">Dernière mise à jour</span>
                                <span class="fw-medium">{{ $correction->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline du workflow -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-timeline-outline me-2"></i>
                                Historique
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="timeline timeline-advance">
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-success"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Demande créée</h6>
                                            <small class="text-muted">{{ $correction->created_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Demande de correction initialisée par {{ $correction->applicant_first_name }} {{ $correction->applicant_last_name }}</p>
                                    </div>
                                </li>
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-info"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Demande soumise</h6>
                                            <small class="text-muted">{{ $correction->created_at->addHours(2)->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Dossier complet soumis pour examen</p>
                                    </div>
                                </li>
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-warning"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Examen en cours</h6>
                                            <small class="text-muted">{{ $correction->updated_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Dossier en cours d'examen par l'agent consulaire</p>
                                    </div>
                                </li>
                                @if($correction->status === 'approved')
                                    <li class="timeline-item timeline-item-transparent">
                                        <span class="timeline-point timeline-point-success"></span>
                                        <div class="timeline-event">
                                            <div class="timeline-header">
                                                <h6 class="mb-0">Correction approuvée</h6>
                                                <small class="text-muted">Aujourd'hui</small>
                                            </div>
                                            <p class="mb-0">Demande de correction approuvée et validée</p>
                                        </div>
                                    </li>
                                @endif
                            </ul>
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
                                <button class="btn btn-outline-primary" onclick="generatePDF()">
                                    <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
                                </button>
                                <button class="btn btn-outline-info" onclick="sendNotification()">
                                    <i class="mdi mdi-send-outline me-2"></i>Envoyer notification
                                </button>
                                <button class="btn btn-outline-success" onclick="printDocument()">
                                    <i class="mdi mdi-printer me-2"></i>Imprimer
                                </button>
                                <button class="btn btn-outline-warning" onclick="exportData()">
                                    <i class="mdi mdi-export me-2"></i>Exporter données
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
            // Workflow actions
            function startReview() {
                Swal.fire({
                    title: 'Commencer l\'examen',
                    text: 'Voulez-vous commencer l\'examen de cette demande de correction ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#17a2b8',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, commencer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call would go here
                        Swal.fire(
                            'Examen commencé !',
                            'L\'examen de la demande de correction a été commencé.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function approveCorrection() {
                Swal.fire({
                    title: 'Approuver la correction',
                    text: 'Voulez-vous approuver cette demande de correction ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, approuver',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call would go here
                        Swal.fire(
                            'Correction approuvée !',
                            'La demande de correction a été approuvée avec succès.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function rejectCorrection() {
                Swal.fire({
                    title: 'Rejeter la correction',
                    input: 'textarea',
                    inputLabel: 'Motif du rejet',
                    inputPlaceholder: 'Veuillez préciser le motif du rejet...',
                    inputAttributes: {
                        'aria-label': 'Motif du rejet'
                    },
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Rejeter',
                    cancelButtonText: 'Annuler',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Vous devez préciser un motif de rejet !';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call would go here
                        Swal.fire(
                            'Correction rejetée !',
                            'La demande de correction a été rejetée.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function completeCorrection() {
                Swal.fire({
                    title: 'Marquer comme terminé',
                    text: 'Voulez-vous marquer cette correction comme terminée ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6f42c1',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, terminer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call would go here
                        Swal.fire(
                            'Correction terminée !',
                            'La demande de correction a été marquée comme terminée.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            // Utility functions
            function generatePDF() {
                Swal.fire({
                    title: 'Génération PDF',
                    text: 'Génération du document PDF en cours...',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Simulate PDF generation
                setTimeout(() => {
                    Swal.fire(
                        'PDF généré !',
                        'Le document PDF a été généré avec succès.',
                        'success'
                    );
                }, 2000);
            }

            function sendNotification() {
                Swal.fire({
                    title: 'Envoyer une notification',
                    html: `
                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label">Type de notification</label>
                                <select class="form-select" id="notificationType">
                                    <option value="email">Email</option>
                                    <option value="sms">SMS</option>
                                    <option value="whatsapp">WhatsApp</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" id="notificationMessage" rows="3" placeholder="Votre message..."></textarea>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#17a2b8',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Envoyer',
                    cancelButtonText: 'Annuler',
                    preConfirm: () => {
                        const type = document.getElementById('notificationType').value;
                        const message = document.getElementById('notificationMessage').value;
                        
                        if (!message) {
                            Swal.showValidationMessage('Veuillez saisir un message');
                            return false;
                        }
                        
                        return { type, message };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Notification envoyée !',
                            `Notification ${result.value.type} envoyée avec succès.`,
                            'success'
                        );
                    }
                });
            }

            function printDocument() {
                window.print();
            }

            function exportData() {
                Swal.fire({
                    title: 'Exporter les données',
                    html: `
                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label">Format d'export</label>
                                <select class="form-select" id="exportFormat">
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                    <option value="word">Word</option>
                                </select>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#fd7e14',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Exporter',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const format = document.getElementById('exportFormat').value;
                        Swal.fire(
                            'Export en cours !',
                            `Export au format ${format.toUpperCase()} en cours...`,
                            'success'
                        );
                    }
                });
            }
        </script>
    @endpush
@endsection
