@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Déclaration Tardive')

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
        $declaration = (object) [
            'id' => 1,
            'reference_number' => 'DT-2025-AMB-0001',
            'status' => 'under_review',
            'declaration_type' => 'birth',
            'event_date' => '2024-12-10',
            'event_location' => 'Paris, France',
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
            'birth_time' => '08:30'
        ];

        $canEdit = $declaration->status === 'draft' || $declaration->status === 'submitted';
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
                                    <i class="mdi mdi-pencil-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Modifier Déclaration Tardive</h4>
                                <p class="text-muted mb-0">Référence: {{ $declaration->reference_number }}</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @if(!$canEdit)
                                <div class="alert alert-warning mb-0 py-2 px-3">
                                    <i class="mdi mdi-lock-outline me-1"></i>
                                    Modification limitée (statut: {{ $declaration->status }})
                                </div>
                            @endif
                            <a href="{{ route('civil-status.late-declarations.show', $declaration->id) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <form id="editLateDeclarationForm" method="POST" action="{{ route('civil-status.late-declarations.update', $declaration->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Informations générales -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                            <i class="mdi mdi-information-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Informations générales</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="declaration_type" class="form-label">Type de déclaration <span class="text-danger">*</span></label>
                                        <select class="form-select" id="declaration_type" name="declaration_type" {{ !$canEdit ? 'disabled' : '' }} required>
                                            <option value="">Sélectionner le type</option>
                                            <option value="birth" {{ $declaration->declaration_type === 'birth' ? 'selected' : '' }}>Naissance tardive</option>
                                            <option value="marriage" {{ $declaration->declaration_type === 'marriage' ? 'selected' : '' }}>Mariage tardif</option>
                                            <option value="death" {{ $declaration->declaration_type === 'death' ? 'selected' : '' }}>Décès tardif</option>
                                            <option value="recognition" {{ $declaration->declaration_type === 'recognition' ? 'selected' : '' }}>Reconnaissance tardive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="event_date" class="form-label">Date de l'événement <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control flatpickr-input" id="event_date" name="event_date" 
                                               value="{{ $declaration->event_date }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-12">
                                        <label for="event_location" class="form-label">Lieu de l'événement <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="event_location" name="event_location" 
                                               value="{{ $declaration->event_location }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-12">
                                        <label for="delay_reason" class="form-label">Motif du retard <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="delay_reason" name="delay_reason" rows="3" 
                                                  {{ !$canEdit ? 'readonly' : '' }} required>{{ $declaration->delay_reason }}</textarea>
                                        <div class="form-text">Expliquez clairement les raisons du retard de déclaration</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du demandeur -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-info rounded-circle">
                                            <i class="mdi mdi-account-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Informations du demandeur</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="applicant_first_name" class="form-label">Prénom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="applicant_first_name" name="applicant_first_name" 
                                               value="{{ $declaration->applicant_first_name }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_last_name" class="form-label">Nom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="applicant_last_name" name="applicant_last_name" 
                                               value="{{ $declaration->applicant_last_name }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="relationship_to_subject" class="form-label">Qualité <span class="text-danger">*</span></label>
                                        <select class="form-select" id="relationship_to_subject" name="relationship_to_subject" {{ !$canEdit ? 'disabled' : '' }} required>
                                            <option value="">Sélectionner la qualité</option>
                                            <option value="self" {{ $declaration->relationship_to_subject === 'self' ? 'selected' : '' }}>Moi-même</option>
                                            <option value="parent" {{ $declaration->relationship_to_subject === 'parent' ? 'selected' : '' }}>Parent</option>
                                            <option value="spouse" {{ $declaration->relationship_to_subject === 'spouse' ? 'selected' : '' }}>Conjoint(e)</option>
                                            <option value="child" {{ $declaration->relationship_to_subject === 'child' ? 'selected' : '' }}>Enfant</option>
                                            <option value="sibling" {{ $declaration->relationship_to_subject === 'sibling' ? 'selected' : '' }}>Frère/Sœur</option>
                                            <option value="legal_representative" {{ $declaration->relationship_to_subject === 'legal_representative' ? 'selected' : '' }}>Représentant légal</option>
                                            <option value="other" {{ $declaration->relationship_to_subject === 'other' ? 'selected' : '' }}>Autre</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="applicant_phone" name="applicant_phone" 
                                               value="{{ $declaration->applicant_phone }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="applicant_email" name="applicant_email" 
                                               value="{{ $declaration->applicant_email }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_address" class="form-label">Adresse <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="applicant_address" name="applicant_address" rows="2" 
                                                  {{ !$canEdit ? 'readonly' : '' }} required>{{ $declaration->applicant_address }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Détails spécifiques (naissance) -->
                        <div class="card mb-4" id="birth-details" style="{{ $declaration->declaration_type === 'birth' ? '' : 'display: none;' }}">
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
                                        <label for="child_first_name" class="form-label">Prénom de l'enfant</label>
                                        <input type="text" class="form-control" id="child_first_name" name="child_first_name" 
                                               value="{{ $declaration->child_first_name }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="child_last_name" class="form-label">Nom de l'enfant</label>
                                        <input type="text" class="form-control" id="child_last_name" name="child_last_name" 
                                               value="{{ $declaration->child_last_name }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="child_gender" class="form-label">Sexe</label>
                                        <select class="form-select" id="child_gender" name="child_gender" {{ !$canEdit ? 'disabled' : '' }}>
                                            <option value="">Sélectionner</option>
                                            <option value="male" {{ $declaration->child_gender === 'male' ? 'selected' : '' }}>Masculin</option>
                                            <option value="female" {{ $declaration->child_gender === 'female' ? 'selected' : '' }}>Féminin</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="birth_time" class="form-label">Heure de naissance</label>
                                        <input type="time" class="form-control" id="birth_time" name="birth_time" 
                                               value="{{ $declaration->birth_time }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload de documents -->
                        @if($canEdit)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <div class="avatar-initial bg-label-warning rounded-circle">
                                                <i class="mdi mdi-paperclip mdi-20px"></i>
                                            </div>
                                        </div>
                                        <h5 class="mb-0">Documents justificatifs</h5>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="documents" class="form-label">Ajouter des documents</label>
                                        <input type="file" class="form-control" id="documents" name="documents[]" multiple 
                                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <div class="form-text">Formats acceptés: PDF, JPG, PNG, DOC, DOCX (max 5MB par fichier)</div>
                                    </div>
                                    
                                    <!-- Documents existants -->
                                    <div class="existing-documents">
                                        <h6 class="mb-3">Documents existants</h6>
                                        <div class="row g-2">
                                            @php
                                                $existingDocs = [
                                                    ['name' => 'Certificat médical', 'file' => 'certificat_medical.pdf'],
                                                    ['name' => 'Pièce d\'identité', 'file' => 'cni_mere.pdf']
                                                ];
                                            @endphp
                                            @foreach($existingDocs as $doc)
                                                <div class="col-md-6">
                                                    <div class="d-flex align-items-center p-2 border rounded">
                                                        <i class="mdi mdi-file-pdf-box text-danger me-2"></i>
                                                        <span class="flex-grow-1">{{ $doc['name'] }}</span>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDocument('{{ $doc['file'] }}')">
                                                            <i class="mdi mdi-delete-outline"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <!-- Statut et actions -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-cog-outline me-2"></i>
                                    Statut et actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Statut actuel</label>
                                    <div>
                                        @php
                                            $statusLabels = [
                                                'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
                                                'submitted' => ['label' => 'Soumis', 'color' => 'info'],
                                                'under_review' => ['label' => 'En examen', 'color' => 'warning'],
                                                'approved' => ['label' => 'Approuvé', 'color' => 'success'],
                                                'rejected' => ['label' => 'Rejeté', 'color' => 'danger']
                                            ];
                                            $statusInfo = $statusLabels[$declaration->status] ?? $statusLabels['draft'];
                                        @endphp
                                        <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                    </div>
                                </div>

                                @if($canEdit)
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Changer le statut</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" {{ $declaration->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                                            <option value="submitted" {{ $declaration->status === 'submitted' ? 'selected' : '' }}>Soumettre</option>
                                        </select>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label class="form-label">Notes administratives</label>
                                    <textarea class="form-control" name="admin_notes" rows="3" placeholder="Notes internes..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Informations de calcul -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-calculator me-2"></i>
                                    Calculs automatiques
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Frais consulaires:</span>
                                    <span class="fw-bold">40€</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Frais de retard:</span>
                                    <span class="fw-bold text-warning">15€</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Total:</span>
                                    <span class="fw-bold text-primary">55€</span>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Délai estimé: 20-30 jours</small>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    @if($canEdit)
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mdi mdi-content-save me-2"></i>Enregistrer les modifications
                                        </button>
                                        <button type="button" class="btn btn-outline-info" onclick="saveDraft()">
                                            <i class="mdi mdi-content-save-outline me-2"></i>Sauvegarder brouillon
                                        </button>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="mdi mdi-information-outline me-2"></i>
                                            Les modifications sont limitées pour ce statut
                                        </div>
                                    @endif
                                    <a href="{{ route('civil-status.late-declarations.show', $declaration->id) }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-arrow-left me-2"></i>Annuler
                                    </a>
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
                // Initialize flatpickr
                if ($('#event_date').length) {
                    $('#event_date').flatpickr({
                        dateFormat: 'Y-m-d',
                        maxDate: 'today'
                    });
                }

                // Initialize select2
                $('.form-select').select2({
                    theme: 'bootstrap-5'
                });

                // Show/hide specific details based on declaration type
                $('#declaration_type').on('change', function() {
                    const type = $(this).val();
                    
                    // Hide all specific sections
                    $('#birth-details').hide();
                    
                    // Show relevant section
                    if (type === 'birth') {
                        $('#birth-details').show();
                    }
                });
            });

            function saveDraft() {
                // Change status to draft before submitting
                $('#status').val('draft');
                $('#editLateDeclarationForm').submit();
            }

            function removeDocument(filename) {
                Swal.fire({
                    title: 'Supprimer le document',
                    text: 'Êtes-vous sûr de vouloir supprimer ce document ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Remove document logic here
                        Swal.fire(
                            'Supprimé !',
                            'Le document a été supprimé.',
                            'success'
                        );
                    }
                });
            }

            // Form validation
            $('#editLateDeclarationForm').on('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Enregistrer les modifications',
                    text: 'Voulez-vous enregistrer les modifications apportées ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0d6efd',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, enregistrer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Modifications enregistrées !',
                            'La déclaration tardive a été mise à jour.',
                            'success'
                        ).then(() => {
                            window.location.href = "{{ route('civil-status.late-declarations.show', $declaration->id) }}";
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection
