@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier la Correction')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/typography.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/katex.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/editor.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/quill/katex.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/quill/quill.js')}}"></script>
@endsection

@section('content')
    @php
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
            'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
            'submitted' => ['label' => 'Soumis', 'color' => 'info'],
            'under_review' => ['label' => 'En examen', 'color' => 'warning'],
            'approved' => ['label' => 'Approuvé', 'color' => 'success'],
            'rejected' => ['label' => 'Rejeté', 'color' => 'danger'],
            'completed' => ['label' => 'Terminé', 'color' => 'dark']
        ];

        $statusInfo = $statusLabels[$correction->status] ?? $statusLabels['submitted'];
        $isReadOnly = in_array($correction->status, ['completed', 'approved']);
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- Header -->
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
                                <h4 class="card-title mb-1">🇸🇳 Modifier la Correction {{ $correction->reference_number }}</h4>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                    @if($isReadOnly)
                                        <span class="badge bg-label-info">
                                            <i class="mdi mdi-lock-outline me-1"></i>Lecture seule
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @if(!$isReadOnly)
                                <button type="button" class="btn btn-success" onclick="saveForm()">
                                    <i class="mdi mdi-content-save-outline me-1"></i>Enregistrer
                                </button>
                            @endif
                            <a href="{{ route('civil-status.corrections.show', $correction->id) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-eye-outline me-1"></i>Voir détails
                            </a>
                            <a href="{{ route('civil-status.corrections.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if($isReadOnly)
                <div class="alert alert-info mb-4">
                    <div class="d-flex align-items-center">
                        <i class="mdi mdi-information-outline me-2"></i>
                        <div>
                            <strong>Information :</strong> Cette demande de correction ne peut plus être modifiée car elle a été {{ $correction->status === 'completed' ? 'terminée' : 'approuvée' }}.
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('civil-status.corrections.update', $correction->id) }}" enctype="multipart/form-data" id="correctionForm">
                @csrf
                @method('PUT')

                <div class="row">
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
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="applicant_first_name" name="applicant_first_name" 
                                                   value="{{ $correction->applicant_first_name }}" {{ $isReadOnly ? 'readonly' : '' }} required>
                                            <label for="applicant_first_name">Prénom *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="applicant_last_name" name="applicant_last_name" 
                                                   value="{{ $correction->applicant_last_name }}" {{ $isReadOnly ? 'readonly' : '' }} required>
                                            <label for="applicant_last_name">Nom de famille *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control" id="applicant_phone" name="applicant_phone" 
                                                   value="{{ $correction->applicant_phone }}" {{ $isReadOnly ? 'readonly' : '' }} required>
                                            <label for="applicant_phone">Téléphone *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="applicant_email" name="applicant_email" 
                                                   value="{{ $correction->applicant_email }}" {{ $isReadOnly ? 'readonly' : '' }} required>
                                            <label for="applicant_email">Email *</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="applicant_address" name="applicant_address" 
                                                      style="height: 80px" {{ $isReadOnly ? 'readonly' : '' }} required>{{ $correction->applicant_address }}</textarea>
                                            <label for="applicant_address">Adresse complète *</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du document -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-info rounded-circle">
                                            <i class="mdi mdi-file-document-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Document à corriger</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select" id="document_type" name="document_type" {{ $isReadOnly ? 'disabled' : '' }} required>
                                                <option value="">Sélectionner le type</option>
                                                <option value="birth" {{ $correction->document_type === 'birth' ? 'selected' : '' }}>Acte de naissance</option>
                                                <option value="marriage" {{ $correction->document_type === 'marriage' ? 'selected' : '' }}>Acte de mariage</option>
                                                <option value="death" {{ $correction->document_type === 'death' ? 'selected' : '' }}>Acte de décès</option>
                                                <option value="recognition" {{ $correction->document_type === 'recognition' ? 'selected' : '' }}>Acte de reconnaissance</option>
                                            </select>
                                            <label for="document_type">Type de document *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="original_document_number" name="original_document_number" 
                                                   value="{{ $correction->original_document_number }}" {{ $isReadOnly ? 'readonly' : '' }} required>
                                            <label for="original_document_number">Numéro du document *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" id="original_document_date" name="original_document_date" 
                                                   value="{{ $correction->original_document_date }}" {{ $isReadOnly ? 'readonly' : '' }} required>
                                            <label for="original_document_date">Date du document *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select" id="correction_type" name="correction_type" {{ $isReadOnly ? 'disabled' : '' }} required>
                                                <option value="">Type de correction</option>
                                                <option value="material_error" {{ $correction->correction_type === 'material_error' ? 'selected' : '' }}>Erreur matérielle</option>
                                                <option value="omission" {{ $correction->correction_type === 'omission' ? 'selected' : '' }}>Omission</option>
                                                <option value="addition" {{ $correction->correction_type === 'addition' ? 'selected' : '' }}>Addition</option>
                                                <option value="rectification" {{ $correction->correction_type === 'rectification' ? 'selected' : '' }}>Rectification</option>
                                            </select>
                                            <label for="correction_type">Type de correction *</label>
                                        </div>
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
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="error_description" name="error_description" 
                                                      style="height: 120px" {{ $isReadOnly ? 'readonly' : '' }} required>{{ $correction->error_description }}</textarea>
                                            <label for="error_description">Description de l'erreur *</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="correction_requested" name="correction_requested" 
                                                      style="height: 120px" {{ $isReadOnly ? 'readonly' : '' }} required>{{ $correction->correction_requested }}</textarea>
                                            <label for="correction_requested">Correction demandée *</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="justification" name="justification" 
                                                      style="height: 150px" {{ $isReadOnly ? 'readonly' : '' }} required>{{ $correction->justification }}</textarea>
                                            <label for="justification">Justification *</label>
                                        </div>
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
                                    <span class="text-muted">Frais</span>
                                    <span class="fw-bold text-primary">{{ number_format($correction->fees_amount, 2) }}€</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-muted">Délai</span>
                                    <span class="fw-medium">{{ $correction->processing_time }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-muted">Créé le</span>
                                    <span class="fw-medium">{{ $correction->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-muted">Modifié le</span>
                                    <span class="fw-medium">{{ $correction->updated_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        @if(!$isReadOnly)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="mdi mdi-cog-outline me-2"></i>
                                        Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-success" onclick="saveForm()">
                                            <i class="mdi mdi-content-save-outline me-2"></i>Enregistrer
                                        </button>
                                        <button type="button" class="btn btn-outline-info" onclick="saveDraft()">
                                            <i class="mdi mdi-content-save-edit-outline me-2"></i>Brouillon
                                        </button>
                                        <button type="button" class="btn btn-outline-warning" onclick="resetForm()">
                                            <i class="mdi mdi-refresh me-2"></i>Réinitialiser
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Aide -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-help-circle-outline me-2"></i>
                                    Aide
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="mdi mdi-lightbulb-outline me-2"></i>
                                        Conseils
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Décrivez précisément l'erreur à corriger</li>
                                        <li>Joignez les pièces justificatives</li>
                                        <li>Vérifiez les informations avant soumission</li>
                                        <li>Contactez le consulat en cas de doute</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('page-script')
        <script>
            $(document).ready(function() {
                $('.form-select').select2({
                    theme: 'bootstrap-5',
                    width: '100%'
                });
            });

            function saveForm() {
                const form = document.getElementById('correctionForm');
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                Swal.fire({
                    title: 'Enregistrer les modifications',
                    text: 'Voulez-vous enregistrer les modifications ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, enregistrer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }

            function saveDraft() {
                Swal.fire({
                    title: 'Sauvegarder comme brouillon',
                    text: 'Voulez-vous sauvegarder cette correction comme brouillon ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#17a2b8',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, sauvegarder',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'save_as_draft';
                        input.value = '1';
                        document.getElementById('correctionForm').appendChild(input);
                        
                        saveForm();
                    }
                });
            }

            function resetForm() {
                Swal.fire({
                    title: 'Réinitialiser le formulaire',
                    text: 'Toutes les modifications non sauvegardées seront perdues !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#fd7e14',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, réinitialiser',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            }
        </script>
    @endpush
@endsection
