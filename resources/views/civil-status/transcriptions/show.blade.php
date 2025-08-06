@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de la Transcription')

@section('content')
    @php
        $transcription = (object) [
            'id' => 1,
            'reference_number' => 'TR-2025-AMB-0001',
            'status' => 'transcribed',
            'act_type' => 'birth',
            'origin_country' => 'France',
            'origin_city' => 'Paris',
            'event_date' => '1985-03-15',
            'event_location' => 'Hôpital Saint-Antoine, Paris 12ème',
            'applicant_first_name' => 'Amadou',
            'applicant_last_name' => 'FALL',
            'applicant_phone' => '+33 6 12 34 56 78',
            'applicant_email' => 'amadou.fall@email.com',
            'applicant_address' => '15 rue de la République, 75011 Paris',
            'relationship_to_subject' => 'self',
            'subject_first_name' => 'Amadou',
            'subject_last_name' => 'FALL',
            'subject_gender' => 'male',
            'birth_time' => '14:30',
            'father_name' => 'Ibrahima FALL',
            'mother_name' => 'Aissatou DIALLO',
            'transcription_number' => 'TR-SN-2025-001',
            'transcription_date' => '2025-01-22',
            'fees_amount' => 35.00,
            'processing_time' => '15-20 jours',
            'created_at' => now()->subDays(7),
            'updated_at' => now()->subDays(1)
        ];

        $statusLabels = [
            'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
            'submitted' => ['label' => 'Soumis', 'color' => 'info'],
            'under_review' => ['label' => 'En examen', 'color' => 'warning'],
            'approved' => ['label' => 'Approuvé', 'color' => 'primary'],
            'transcribed' => ['label' => 'Transcrit', 'color' => 'success'],
            'rejected' => ['label' => 'Rejeté', 'color' => 'danger']
        ];

        $statusInfo = $statusLabels[$transcription->status] ?? $statusLabels['submitted'];

        $typeLabels = [
            'birth' => ['label' => 'Naissance', 'icon' => 'mdi-baby-face-outline', 'color' => 'success'],
            'marriage' => ['label' => 'Mariage', 'icon' => 'mdi-heart-outline', 'color' => 'danger'],
            'death' => ['label' => 'Décès', 'icon' => 'mdi-account-remove-outline', 'color' => 'dark'],
            'divorce' => ['label' => 'Divorce', 'icon' => 'mdi-heart-broken-outline', 'color' => 'warning']
        ];

        $typeInfo = $typeLabels[$transcription->act_type] ?? $typeLabels['birth'];
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-file-document-multiple-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Transcription {{ $transcription->reference_number }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                    <span class="badge bg-label-{{ $typeInfo['color'] }}">
                                        <i class="{{ $typeInfo['icon'] }} me-1"></i>{{ $typeInfo['label'] }}
                                    </span>
                                    <span class="badge bg-label-info">{{ $transcription->origin_country }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.transcriptions.edit', $transcription->id) }}" class="btn btn-info">
                                <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-cog-outline me-1"></i>Actions
                                </button>
                                <ul class="dropdown-menu">
                                    @if($transcription->status === 'approved')
                                        <li><a class="dropdown-item text-primary" href="#" onclick="transcribeAct()">
                                            <i class="mdi mdi-file-document-plus-outline me-2"></i>Transcrire
                                        </a></li>
                                    @endif
                                    <li><a class="dropdown-item" href="#" onclick="generatePDF()">
                                        <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
                                    </a></li>
                                    <li><a class="dropdown-item" href="#" onclick="generateTranscript()">
                                        <i class="mdi mdi-certificate-outline me-2"></i>Générer acte transcrit
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#" onclick="sendNotification()">
                                        <i class="mdi mdi-send-outline me-2"></i>Envoyer notification
                                    </a></li>
                                </ul>
                            </div>
                            <a href="{{ route('civil-status.transcriptions.index') }}" class="btn btn-outline-secondary">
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
                                    <p class="fw-medium">{{ $transcription->applicant_first_name }} {{ $transcription->applicant_last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Qualité</label>
                                    <p class="fw-medium">Intéressé(e)</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Téléphone</label>
                                    <p class="fw-medium">{{ $transcription->applicant_phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Email</label>
                                    <p class="fw-medium">{{ $transcription->applicant_email }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Adresse</label>
                                    <p class="fw-medium">{{ $transcription->applicant_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails de l'acte original -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-file-document-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <h5 class="mb-0">Acte original à transcrire</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Type d'acte</label>
                                    <p class="fw-medium">
                                        <span class="badge bg-label-{{ $typeInfo['color'] }}">
                                            <i class="{{ $typeInfo['icon'] }} me-1"></i>{{ $typeInfo['label'] }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Pays d'origine</label>
                                    <p class="fw-medium">
                                        <span class="fi fi-fr me-2"></span>{{ $transcription->origin_country }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Ville d'origine</label>
                                    <p class="fw-medium">{{ $transcription->origin_city }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Date de l'événement</label>
                                    <p class="fw-medium">{{ \Carbon\Carbon::parse($transcription->event_date)->format('d/m/Y') }}</p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Lieu de l'événement</label>
                                    <p class="fw-medium">{{ $transcription->event_location }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails de la naissance -->
                    @if($transcription->act_type === 'birth')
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
                                        <label class="form-label text-muted">Prénom</label>
                                        <p class="fw-medium">{{ $transcription->subject_first_name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Nom</label>
                                        <p class="fw-medium">{{ $transcription->subject_last_name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Sexe</label>
                                        <p class="fw-medium">
                                            <i class="mdi mdi-human-male text-primary me-1"></i>Masculin
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Heure de naissance</label>
                                        <p class="fw-medium">{{ $transcription->birth_time }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Père</label>
                                        <p class="fw-medium">{{ $transcription->father_name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Mère</label>
                                        <p class="fw-medium">{{ $transcription->mother_name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Informations de transcription -->
                    @if($transcription->status === 'transcribed')
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-success rounded-circle">
                                            <i class="mdi mdi-check-circle-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Informations de transcription</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-success">
                                    <div class="d-flex align-items-center">
                                        <i class="mdi mdi-check-circle-outline me-2"></i>
                                        <div>
                                            <strong>Acte transcrit avec succès</strong><br>
                                            <small>L'acte a été transcrit dans les registres sénégalais le {{ \Carbon\Carbon::parse($transcription->transcription_date)->format('d/m/Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Numéro de transcription</label>
                                        <p class="fw-medium">{{ $transcription->transcription_number }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted">Date de transcription</label>
                                        <p class="fw-medium">{{ \Carbon\Carbon::parse($transcription->transcription_date)->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Documents joints -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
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
                                        ['name' => 'Acte de naissance original', 'file' => 'acte_naissance_original.pdf', 'size' => '2.1 MB', 'type' => 'pdf'],
                                        ['name' => 'Traduction certifiée', 'file' => 'traduction_certifiee.pdf', 'size' => '1.8 MB', 'type' => 'pdf'],
                                        ['name' => 'Apostille', 'file' => 'apostille.pdf', 'size' => '0.9 MB', 'type' => 'pdf'],
                                        ['name' => 'Pièce d\'identité demandeur', 'file' => 'cni_demandeur.pdf', 'size' => '0.7 MB', 'type' => 'pdf']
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
                                Informations
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Statut</span>
                                <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Frais consulaires</span>
                                <span class="fw-bold text-primary">{{ number_format($transcription->fees_amount, 2) }}€</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Délai de traitement</span>
                                <span class="fw-medium">{{ $transcription->processing_time }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="text-muted">Date de création</span>
                                <span class="fw-medium">{{ $transcription->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted">Dernière MAJ</span>
                                <span class="fw-medium">{{ $transcription->updated_at->format('d/m/Y') }}</span>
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
                                            <small class="text-muted">{{ $transcription->created_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Demande de transcription initialisée</p>
                                    </div>
                                </li>
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-info"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Demande soumise</h6>
                                            <small class="text-muted">{{ $transcription->created_at->addHours(2)->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Dossier complet soumis pour examen</p>
                                    </div>
                                </li>
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-warning"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Examen terminé</h6>
                                            <small class="text-muted">{{ $transcription->created_at->addDays(3)->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Dossier examiné et approuvé</p>
                                    </div>
                                </li>
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-success"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Acte transcrit</h6>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($transcription->transcription_date)->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Transcription effectuée dans les registres</p>
                                    </div>
                                </li>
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
                                <button class="btn btn-outline-success" onclick="generateTranscript()">
                                    <i class="mdi mdi-certificate-outline me-2"></i>Acte transcrit
                                </button>
                                <button class="btn btn-outline-info" onclick="sendNotification()">
                                    <i class="mdi mdi-send-outline me-2"></i>Envoyer notification
                                </button>
                                <button class="btn btn-outline-warning" onclick="printDocument()">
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
            function transcribeAct() {
                Swal.fire({
                    title: 'Transcrire l\'acte',
                    text: 'Voulez-vous procéder à la transcription de cet acte ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6f42c1',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, transcrire',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Acte transcrit !',
                            'L\'acte a été transcrit avec succès.',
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

            function generateTranscript() {
                Swal.fire(
                    'Acte transcrit généré !',
                    'L\'acte transcrit a été généré avec succès.',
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
