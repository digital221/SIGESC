@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Transcription')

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
        $transcription = (object) [
            'id' => 1,
            'reference_number' => 'TR-2025-AMB-0001',
            'status' => 'under_review',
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
            'mother_name' => 'Aissatou DIALLO'
        ];

        $canEdit = $transcription->status === 'draft' || $transcription->status === 'submitted';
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
                                <h4 class="card-title mb-1">🇸🇳 Modifier Transcription</h4>
                                <p class="text-muted mb-0">Référence: {{ $transcription->reference_number }}</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @if(!$canEdit)
                                <div class="alert alert-warning mb-0 py-2 px-3">
                                    <i class="mdi mdi-lock-outline me-1"></i>
                                    Modification limitée (statut: {{ $transcription->status }})
                                </div>
                            @endif
                            <a href="{{ route('civil-status.transcriptions.show', $transcription->id) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <form id="editTranscriptionForm" method="POST" action="{{ route('civil-status.transcriptions.update', $transcription->id) }}" enctype="multipart/form-data">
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
                                        <label for="act_type" class="form-label">Type d'acte <span class="text-danger">*</span></label>
                                        <select class="form-select" id="act_type" name="act_type" {{ !$canEdit ? 'disabled' : '' }} required>
                                            <option value="">Sélectionner le type</option>
                                            <option value="birth" {{ $transcription->act_type === 'birth' ? 'selected' : '' }}>Naissance</option>
                                            <option value="marriage" {{ $transcription->act_type === 'marriage' ? 'selected' : '' }}>Mariage</option>
                                            <option value="death" {{ $transcription->act_type === 'death' ? 'selected' : '' }}>Décès</option>
                                            <option value="divorce" {{ $transcription->act_type === 'divorce' ? 'selected' : '' }}>Divorce</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="origin_country" class="form-label">Pays d'origine <span class="text-danger">*</span></label>
                                        <select class="form-select" id="origin_country" name="origin_country" {{ !$canEdit ? 'disabled' : '' }} required>
                                            <option value="">Sélectionner le pays</option>
                                            <option value="France" {{ $transcription->origin_country === 'France' ? 'selected' : '' }}>France</option>
                                            <option value="Espagne" {{ $transcription->origin_country === 'Espagne' ? 'selected' : '' }}>Espagne</option>
                                            <option value="Italie" {{ $transcription->origin_country === 'Italie' ? 'selected' : '' }}>Italie</option>
                                            <option value="États-Unis" {{ $transcription->origin_country === 'États-Unis' ? 'selected' : '' }}>États-Unis</option>
                                            <option value="Canada" {{ $transcription->origin_country === 'Canada' ? 'selected' : '' }}>Canada</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="origin_city" class="form-label">Ville d'origine <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="origin_city" name="origin_city" 
                                               value="{{ $transcription->origin_city }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="event_date" class="form-label">Date de l'événement <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control flatpickr-input" id="event_date" name="event_date" 
                                               value="{{ $transcription->event_date }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-12">
                                        <label for="event_location" class="form-label">Lieu de l'événement <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="event_location" name="event_location" 
                                               value="{{ $transcription->event_location }}" {{ !$canEdit ? 'readonly' : '' }} required>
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
                                               value="{{ $transcription->applicant_first_name }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_last_name" class="form-label">Nom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="applicant_last_name" name="applicant_last_name" 
                                               value="{{ $transcription->applicant_last_name }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="relationship_to_subject" class="form-label">Qualité <span class="text-danger">*</span></label>
                                        <select class="form-select" id="relationship_to_subject" name="relationship_to_subject" {{ !$canEdit ? 'disabled' : '' }} required>
                                            <option value="">Sélectionner la qualité</option>
                                            <option value="self" {{ $transcription->relationship_to_subject === 'self' ? 'selected' : '' }}>Intéressé(e)</option>
                                            <option value="parent" {{ $transcription->relationship_to_subject === 'parent' ? 'selected' : '' }}>Parent</option>
                                            <option value="spouse" {{ $transcription->relationship_to_subject === 'spouse' ? 'selected' : '' }}>Conjoint(e)</option>
                                            <option value="child" {{ $transcription->relationship_to_subject === 'child' ? 'selected' : '' }}>Enfant</option>
                                            <option value="legal_representative" {{ $transcription->relationship_to_subject === 'legal_representative' ? 'selected' : '' }}>Représentant légal</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="applicant_phone" name="applicant_phone" 
                                               value="{{ $transcription->applicant_phone }}" {{ !$canEdit ? 'readonly' : '' }} required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="applicant_email" name="applicant_email" 
                                               value="{{ $transcription->applicant_email }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="applicant_address" class="form-label">Adresse <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="applicant_address" name="applicant_address" rows="2" 
                                                  {{ !$canEdit ? 'readonly' : '' }} required>{{ $transcription->applicant_address }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Détails spécifiques (naissance) -->
                        <div class="card mb-4" id="birth-details" style="{{ $transcription->act_type === 'birth' ? '' : 'display: none;' }}">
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
                                        <label for="subject_first_name" class="form-label">Prénom de l'enfant</label>
                                        <input type="text" class="form-control" id="subject_first_name" name="subject_first_name" 
                                               value="{{ $transcription->subject_first_name }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject_last_name" class="form-label">Nom de l'enfant</label>
                                        <input type="text" class="form-control" id="subject_last_name" name="subject_last_name" 
                                               value="{{ $transcription->subject_last_name }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject_gender" class="form-label">Sexe</label>
                                        <select class="form-select" id="subject_gender" name="subject_gender" {{ !$canEdit ? 'disabled' : '' }}>
                                            <option value="">Sélectionner</option>
                                            <option value="male" {{ $transcription->subject_gender === 'male' ? 'selected' : '' }}>Masculin</option>
                                            <option value="female" {{ $transcription->subject_gender === 'female' ? 'selected' : '' }}>Féminin</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="birth_time" class="form-label">Heure de naissance</label>
                                        <input type="time" class="form-control" id="birth_time" name="birth_time" 
                                               value="{{ $transcription->birth_time }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="father_name" class="form-label">Nom du père</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" 
                                               value="{{ $transcription->father_name }}" {{ !$canEdit ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="mother_name" class="form-label">Nom de la mère</label>
                                        <input type="text" class="form-control" id="mother_name" name="mother_name" 
                                               value="{{ $transcription->mother_name }}" {{ !$canEdit ? 'readonly' : '' }}>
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
                                        <div class="form-text">Documents requis: Acte original, traduction certifiée, apostille/légalisation</div>
                                    </div>
                                    
                                    <!-- Documents existants -->
                                    <div class="existing-documents">
                                        <h6 class="mb-3">Documents existants</h6>
                                        <div class="row g-2">
                                            @php
                                                $existingDocs = [
                                                    ['name' => 'Acte original', 'file' => 'acte_original.pdf'],
                                                    ['name' => 'Traduction certifiée', 'file' => 'traduction.pdf'],
                                                    ['name' => 'Apostille', 'file' => 'apostille.pdf']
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
                                                'approved' => ['label' => 'Approuvé', 'color' => 'primary'],
                                                'transcribed' => ['label' => 'Transcrit', 'color' => 'success'],
                                                'rejected' => ['label' => 'Rejeté', 'color' => 'danger']
                                            ];
                                            $statusInfo = $statusLabels[$transcription->status] ?? $statusLabels['draft'];
                                        @endphp
                                        <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                    </div>
                                </div>

                                @if($canEdit)
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Changer le statut</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" {{ $transcription->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                                            <option value="submitted" {{ $transcription->status === 'submitted' ? 'selected' : '' }}>Soumettre</option>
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
                                    <span>Frais de transcription:</span>
                                    <span class="fw-bold text-primary">35€</span>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Délai estimé: 15-20 jours</small>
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
                                    <a href="{{ route('civil-status.transcriptions.show', $transcription->id) }}" class="btn btn-outline-secondary">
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

                // Show/hide specific details based on act type
                $('#act_type').on('change', function() {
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
                $('#editTranscriptionForm').submit();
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
                        Swal.fire(
                            'Supprimé !',
                            'Le document a été supprimé.',
                            'success'
                        );
                    }
                });
            }

            // Form validation
            $('#editTranscriptionForm').on('submit', function(e) {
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
                            'La transcription a été mise à jour.',
                            'success'
                        ).then(() => {
                            window.location.href = "{{ route('civil-status.transcriptions.show', $transcription->id) }}";
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection
