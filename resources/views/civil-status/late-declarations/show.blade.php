@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de la Déclaration Tardive')

@section('content')
    @php
        $declaration = (object) [
            'id' => 1,
            'reference_number' => 'DT-2025-AMB-0001',
            'status' => 'under_review',
            'declaration_type' => 'birth',
            'event_date' => '2024-12-10',
            'event_location' => 'Paris, France',
            'delay_days' => 45,
            'delay_reason' => 'Hospitalisation prolongée de la mère suite à des complications post-accouchement.',
            'applicant_first_name' => 'Fatou',
            'applicant_last_name' => 'NDIAYE',
            'applicant_phone' => '+33 6 98 76 54 32',
            'applicant_email' => 'fatou.ndiaye@email.com',
            'applicant_address' => '25 avenue des Champs-Élysées, 75008 Paris',
            'relationship_to_subject' => 'parent',
            'child_first_name' => 'Aminata',
            'child_last_name' => 'NDIAYE',
            'child_gender' => 'female',
            'fees_amount' => 55.00,
            'processing_time' => '20-30 jours',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(1)
        ];

        $statusLabels = [
            'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
            'submitted' => ['label' => 'Soumis', 'color' => 'info'],
            'under_review' => ['label' => 'En examen', 'color' => 'warning'],
            'approved' => ['label' => 'Approuvé', 'color' => 'success'],
            'rejected' => ['label' => 'Rejeté', 'color' => 'danger'],
            'completed' => ['label' => 'Terminé', 'color' => 'dark']
        ];

        $statusInfo = $statusLabels[$declaration->status] ?? $statusLabels['submitted'];
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-clock-alert-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Déclaration Tardive {{ $declaration->reference_number }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                    <span class="badge bg-label-success">Naissance tardive</span>
                                    <span class="badge bg-label-warning">{{ $declaration->delay_days }} jours de retard</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.late-declarations.edit', $declaration->id) }}" class="btn btn-info">
                                <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-cog-outline me-1"></i>Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item text-success" href="#" onclick="approveDeclaration()">
                                        <i class="mdi mdi-check-circle-outline me-2"></i>Approuver
                                    </a></li>
                                    <li><a class="dropdown-item text-danger" href="#" onclick="rejectDeclaration()">
                                        <i class="mdi mdi-close-circle-outline me-2"></i>Rejeter
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#" onclick="generatePDF()">
                                        <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
                                    </a></li>
                                </ul>
                            </div>
                            <a href="{{ route('civil-status.late-declarations.index') }}" class="btn btn-outline-secondary">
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
                                    <p class="fw-medium">{{ $declaration->applicant_first_name }} {{ $declaration->applicant_last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Qualité</label>
                                    <p class="fw-medium">Parent</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Téléphone</label>
                                    <p class="fw-medium">{{ $declaration->applicant_phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Email</label>
                                    <p class="fw-medium">{{ $declaration->applicant_email }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Adresse</label>
                                    <p class="fw-medium">{{ $declaration->applicant_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails de l'événement -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-calendar-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <h5 class="mb-0">Détails de l'événement</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Date de l'événement</label>
                                    <p class="fw-medium">{{ \Carbon\Carbon::parse($declaration->event_date)->format('d/m/Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Lieu de l'événement</label>
                                    <p class="fw-medium">{{ $declaration->event_location }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Motif du retard</label>
                                    <div class="alert alert-warning">
                                        <i class="mdi mdi-alert-outline me-2"></i>
                                        {{ $declaration->delay_reason }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails de la naissance -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-baby-face-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <h5 class="mb-0">Détails de la naissance</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Prénom de l'enfant</label>
                                    <p class="fw-medium">{{ $declaration->child_first_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Nom de l'enfant</label>
                                    <p class="fw-medium">{{ $declaration->child_last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Sexe</label>
                                    <p class="fw-medium">
                                        <i class="mdi mdi-human-female text-danger me-1"></i>Féminin
                                    </p>
                                </div>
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
                                Informations
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Statut</span>
                                <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Total frais</span>
                                <span class="fw-bold text-primary">{{ number_format($declaration->fees_amount, 2) }}€</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Délai</span>
                                <span class="fw-medium">{{ $declaration->processing_time }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted">Créé le</span>
                                <span class="fw-medium">{{ $declaration->created_at->format('d/m/Y') }}</span>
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
                                <button class="btn btn-outline-primary" onclick="generatePDF()">
                                    <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
                                </button>
                                <button class="btn btn-outline-info" onclick="sendNotification()">
                                    <i class="mdi mdi-send-outline me-2"></i>Envoyer notification
                                </button>
                                <button class="btn btn-outline-success" onclick="printDocument()">
                                    <i class="mdi mdi-printer me-2"></i>Imprimer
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
            function approveDeclaration() {
                Swal.fire({
                    title: 'Approuver la déclaration',
                    text: 'Voulez-vous approuver cette déclaration tardive ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, approuver',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Déclaration approuvée !',
                            'La déclaration tardive a été approuvée.',
                            'success'
                        );
                    }
                });
            }

            function rejectDeclaration() {
                Swal.fire({
                    title: 'Rejeter la déclaration',
                    input: 'textarea',
                    inputLabel: 'Motif du rejet',
                    inputPlaceholder: 'Veuillez préciser le motif...',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Rejeter',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Déclaration rejetée !',
                            'La déclaration tardive a été rejetée.',
                            'success'
                        );
                    }
                });
            }

            function generatePDF() {
                Swal.fire(
                    'PDF généré !',
                    'Le document PDF a été généré avec succès.',
                    'success'
                );
            }

            function sendNotification() {
                Swal.fire(
                    'Notification envoyée !',
                    'La notification a été envoyée au demandeur.',
                    'success'
                );
            }

            function printDocument() {
                window.print();
            }
        </script>
    @endpush
@endsection
