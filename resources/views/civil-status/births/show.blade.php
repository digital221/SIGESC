@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Déclaration de Naissance #' . $record->record_number)

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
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
                                    <i class="mdi mdi-baby-face-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Déclaration de Naissance</h4>
                                <p class="text-muted mb-0">Numéro: {{ $record->record_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            @if($record->status === 'draft')
                                <a href="{{ route('civil-status.births.edit', $record->id) }}" class="btn btn-primary">
                                    <i class="mdi mdi-pencil-outline me-1"></i>Modifier
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Status and Timeline -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-timeline-outline me-2"></i>Statut et Progression
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                @php
                                    $statusConfig = [
                                        'draft' => ['class' => 'bg-label-secondary', 'text' => 'Brouillon', 'icon' => 'mdi-file-document-edit-outline'],
                                        'pending' => ['class' => 'bg-label-warning', 'text' => 'En attente', 'icon' => 'mdi-clock-outline'],
                                        'validated' => ['class' => 'bg-label-info', 'text' => 'Validée', 'icon' => 'mdi-check-circle-outline'],
                                        'registered' => ['class' => 'bg-label-success', 'text' => 'Enregistrée', 'icon' => 'mdi-bookmark-outline'],
                                        'delivered' => ['class' => 'bg-label-primary', 'text' => 'Livrée', 'icon' => 'mdi-truck-delivery-outline'],
                                    ];
                                    $status = $statusConfig[$record->status] ?? ['class' => 'bg-label-secondary', 'text' => $record->status, 'icon' => 'mdi-help-circle-outline'];
                                @endphp
                                <span class="badge {{ $status['class'] }} me-2">
                                    <i class="mdi {{ $status['icon'] }} me-1"></i>{{ $status['text'] }}
                                </span>
                                <small class="text-muted">Créée le {{ $record->created_at->format('d/m/Y à H:i') }}</small>
                            </div>

                            <!-- Timeline -->
                            <div class="timeline">
                                <div class="timeline-item {{ $record->created_at ? 'timeline-item-success' : '' }}">
                                    <span class="timeline-indicator timeline-indicator-success">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="timeline-title">Déclaration créée</h6>
                                            <small class="text-muted">{{ $record->created_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Déclaration de naissance initiée par {{ $record->creator->name ?? 'Système' }}</p>
                                    </div>
                                </div>

                                @if($record->status !== 'draft')
                                    <div class="timeline-item {{ in_array($record->status, ['validated', 'registered', 'delivered']) ? 'timeline-item-info' : '' }}">
                                        <span class="timeline-indicator timeline-indicator-info">
                                            <i class="mdi mdi-check"></i>
                                        </span>
                                        <div class="timeline-event">
                                            <div class="timeline-header">
                                                <h6 class="timeline-title">Validation</h6>
                                                <small class="text-muted">{{ $record->validated_at ? $record->validated_at->format('d/m/Y H:i') : 'En cours...' }}</small>
                                            </div>
                                            <p class="mb-0">
                                                @if($record->validator)
                                                    Validée par {{ $record->validator->name }}
                                                @else
                                                    En attente de validation
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                @if(in_array($record->status, ['registered', 'delivered']))
                                    <div class="timeline-item timeline-item-success">
                                        <span class="timeline-indicator timeline-indicator-success">
                                            <i class="mdi mdi-bookmark"></i>
                                        </span>
                                        <div class="timeline-event">
                                            <div class="timeline-header">
                                                <h6 class="timeline-title">Enregistrement</h6>
                                                <small class="text-muted">{{ $record->registered_at ? $record->registered_at->format('d/m/Y H:i') : 'N/A' }}</small>
                                            </div>
                                            <p class="mb-0">Acte de naissance officiellement enregistré</p>
                                        </div>
                                    </div>
                                @endif

                                @if($record->status === 'delivered')
                                    <div class="timeline-item timeline-item-primary">
                                        <span class="timeline-indicator timeline-indicator-primary">
                                            <i class="mdi mdi-truck-delivery"></i>
                                        </span>
                                        <div class="timeline-event">
                                            <div class="timeline-header">
                                                <h6 class="timeline-title">Livraison</h6>
                                                <small class="text-muted">{{ $record->delivered_at ? $record->delivered_at->format('d/m/Y H:i') : 'N/A' }}</small>
                                            </div>
                                            <p class="mb-0">Document livré à {{ $record->delivered_to ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Child Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-baby-face-outline me-2"></i>Informations de l'enfant
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Prénom</label>
                                    <p class="fw-medium">{{ $record->record_details['child_first_name'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Nom de famille</label>
                                    <p class="fw-medium">{{ $record->record_details['child_last_name'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Sexe</label>
                                    <p class="fw-medium">
                                        @if(($record->record_details['child_gender'] ?? '') === 'M')
                                            <i class="mdi mdi-human-male text-primary me-1"></i>Masculin
                                        @elseif(($record->record_details['child_gender'] ?? '') === 'F')
                                            <i class="mdi mdi-human-female text-danger me-1"></i>Féminin
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Date de naissance</label>
                                    <p class="fw-medium">
                                        @if($record->record_details['birth_date'] ?? null)
                                            {{ \Carbon\Carbon::parse($record->record_details['birth_date'])->format('d/m/Y') }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted">Lieu de naissance</label>
                                    <p class="fw-medium">{{ $record->record_details['birth_place'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Parents Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-account-multiple-outline me-2"></i>Informations des parents
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <!-- Father -->
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">
                                        <i class="mdi mdi-account-outline me-1"></i>Père
                                    </h6>
                                    <div class="mb-2">
                                        <label class="form-label text-muted small">Nom complet</label>
                                        <p class="fw-medium mb-1">
                                            {{ $record->record_details['father_first_name'] ?? '' }} 
                                            {{ $record->record_details['father_last_name'] ?? '' }}
                                        </p>
                                    </div>
                                    @if($record->record_details['father_birth_date'] ?? null)
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Date de naissance</label>
                                            <p class="mb-1">{{ \Carbon\Carbon::parse($record->record_details['father_birth_date'])->format('d/m/Y') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Mother -->
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">
                                        <i class="mdi mdi-account-outline me-1"></i>Mère
                                    </h6>
                                    <div class="mb-2">
                                        <label class="form-label text-muted small">Nom complet</label>
                                        <p class="fw-medium mb-1">
                                            {{ $record->record_details['mother_first_name'] ?? '' }} 
                                            {{ $record->record_details['mother_last_name'] ?? '' }}
                                        </p>
                                    </div>
                                    @if($record->record_details['mother_birth_date'] ?? null)
                                        <div class="mb-2">
                                            <label class="form-label text-muted small">Date de naissance</label>
                                            <p class="mb-1">{{ \Carbon\Carbon::parse($record->record_details['mother_birth_date'])->format('d/m/Y') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    @if($record->record_details['notes'] ?? null)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="mdi mdi-note-text-outline me-2"></i>Notes additionnelles
                                </h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $record->record_details['notes'] }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Actions -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-cog-outline me-2"></i>Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if($record->status === 'pending')
                                    <button type="button" class="btn btn-info" onclick="validateRecord()">
                                        <i class="mdi mdi-check-circle-outline me-1"></i>Valider la déclaration
                                    </button>
                                @endif

                                @if($record->status === 'validated')
                                    <button type="button" class="btn btn-success" onclick="registerRecord()">
                                        <i class="mdi mdi-bookmark-outline me-1"></i>Enregistrer l'acte
                                    </button>
                                @endif

                                @if($record->status === 'registered')
                                    <button type="button" class="btn btn-primary" onclick="deliverRecord()">
                                        <i class="mdi mdi-truck-delivery-outline me-1"></i>Marquer comme livré
                                    </button>
                                @endif

                                <button type="button" class="btn btn-outline-primary" onclick="printRecord()">
                                    <i class="mdi mdi-printer-outline me-1"></i>Imprimer
                                </button>

                                <button type="button" class="btn btn-outline-info" onclick="exportRecord()">
                                    <i class="mdi mdi-download-outline me-1"></i>Exporter PDF
                                </button>

                                @if($record->status === 'draft')
                                    <hr>
                                    <button type="button" class="btn btn-outline-danger" onclick="deleteRecord()">
                                        <i class="mdi mdi-delete-outline me-1"></i>Supprimer
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-truck-delivery-outline me-2"></i>Informations de livraison
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label text-muted">Mode de livraison</label>
                                <p class="fw-medium">
                                    @php
                                        $deliveryMethods = [
                                            'pickup' => 'Retrait au consulat',
                                            'mail' => 'Envoi postal',
                                            'diplomatic_bag' => 'Valise diplomatique'
                                        ];
                                    @endphp
                                    {{ $deliveryMethods[$record->record_details['delivery_method'] ?? ''] ?? 'N/A' }}
                                </p>
                            </div>

                            @if($record->status === 'delivered')
                                <div class="mb-3">
                                    <label class="form-label text-muted">Livré à</label>
                                    <p class="fw-medium">{{ $record->delivered_to ?? 'N/A' }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted">Date de livraison</label>
                                    <p class="fw-medium">{{ $record->delivered_at ? $record->delivered_at->format('d/m/Y H:i') : 'N/A' }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- System Information -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-information-outline me-2"></i>Informations système
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <label class="form-label text-muted small">Créé par</label>
                                <p class="mb-1">{{ $record->creator->name ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-muted small">Date de création</label>
                                <p class="mb-1">{{ $record->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            @if($record->updated_at != $record->created_at)
                                <div class="mb-2">
                                    <label class="form-label text-muted small">Dernière modification</label>
                                    <p class="mb-1">{{ $record->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            @endif
                            <div class="mb-2">
                                <label class="form-label text-muted small">Poste consulaire</label>
                                <p class="mb-0">{{ $record->consularPost->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
        <script>
            // Validate record
            function validateRecord() {
                Swal.fire({
                    title: 'Valider la déclaration',
                    text: 'Êtes-vous sûr de vouloir valider cette déclaration de naissance ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider',
                    cancelButtonText: 'Annuler',
                    customClass: {
                        confirmButton: 'btn btn-info',
                        cancelButton: 'btn btn-outline-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/civil-status/births/{{ $record->id }}/validate`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                notes: 'Validation depuis la vue détaillée'
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Validée !', data.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Erreur', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                        });
                    }
                });
            }

            // Register record
            function registerRecord() {
                Swal.fire({
                    title: 'Enregistrer l\'acte',
                    text: 'Êtes-vous sûr de vouloir enregistrer cet acte de naissance ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, enregistrer',
                    cancelButtonText: 'Annuler',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-outline-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/civil-status/births/{{ $record->id }}/register`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Enregistré !', data.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Erreur', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                        });
                    }
                });
            }

            // Print record
            function printRecord() {
                window.print();
            }

            // Export record
            function exportRecord() {
                // Implement PDF export functionality
                alert('Fonctionnalité d\'export PDF à implémenter');
            }

            // Delete record
            function deleteRecord() {
                Swal.fire({
                    title: 'Supprimer la déclaration',
                    text: 'Êtes-vous sûr de vouloir supprimer cette déclaration ? Cette action est irréversible.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-outline-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/civil-status/births/{{ $record->id }}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => {
                            if (response.ok) {
                                Swal.fire('Supprimée !', 'La déclaration a été supprimée.', 'success').then(() => {
                                    window.location.href = '{{ route("civil-status.births.index") }}';
                                });
                            } else {
                                Swal.fire('Erreur', 'Erreur lors de la suppression', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                        });
                    }
                });
            }
        </script>
    @endpush
@endsection
