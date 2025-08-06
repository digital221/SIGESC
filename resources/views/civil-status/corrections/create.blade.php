@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Correction')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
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
                                <div class="avatar-initial bg-label-warning rounded-circle">
                                    <i class="mdi mdi-file-edit-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Nouvelle Correction</h4>
                                <p class="text-muted mb-0">Correction d'acte d'état civil</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.corrections.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('civil-status.corrections.store') }}" enctype="multipart/form-data" id="correctionForm">
                @csrf
                
                <div class="row">
                    <!-- Formulaire principal -->
                    <div class="col-xl-8 col-lg-7 col-md-7">
                        <!-- Type de correction -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-format-list-bulleted me-2"></i>
                                    Type de correction
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('document_type') is-invalid @enderror" 
                                                    id="document_type" name="document_type" required>
                                                <option value="">Sélectionner le type d'acte</option>
                                                <option value="birth" {{ old('document_type') == 'birth' ? 'selected' : '' }}>Acte de naissance</option>
                                                <option value="marriage" {{ old('document_type') == 'marriage' ? 'selected' : '' }}>Acte de mariage</option>
                                                <option value="death" {{ old('document_type') == 'death' ? 'selected' : '' }}>Acte de décès</option>
                                                <option value="recognition" {{ old('document_type') == 'recognition' ? 'selected' : '' }}>Acte de reconnaissance</option>
                                            </select>
                                            <label for="document_type">Type d'acte à corriger *</label>
                                            @error('document_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('correction_type') is-invalid @enderror" 
                                                    id="correction_type" name="correction_type" required>
                                                <option value="">Sélectionner le type de correction</option>
                                                <option value="material_error" {{ old('correction_type') == 'material_error' ? 'selected' : '' }}>Erreur matérielle</option>
                                                <option value="omission" {{ old('correction_type') == 'omission' ? 'selected' : '' }}>Omission</option>
                                                <option value="addition" {{ old('correction_type') == 'addition' ? 'selected' : '' }}>Addition</option>
                                                <option value="rectification" {{ old('correction_type') == 'rectification' ? 'selected' : '' }}>Rectification</option>
                                            </select>
                                            <label for="correction_type">Type de correction *</label>
                                            @error('correction_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('original_document_number') is-invalid @enderror" 
                                                   id="original_document_number" name="original_document_number" 
                                                   value="{{ old('original_document_number') }}" 
                                                   required>
                                            <label for="original_document_number">N° de l'acte original *</label>
                                            @error('original_document_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('original_document_date') is-invalid @enderror" 
                                                   id="original_document_date" name="original_document_date" 
                                                   value="{{ old('original_document_date') }}" 
                                                   required>
                                            <label for="original_document_date">Date de l'acte original *</label>
                                            @error('original_document_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations à corriger -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-pencil-outline me-2"></i>
                                    Informations à corriger
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('current_information') is-invalid @enderror" 
                                                      id="current_information" name="current_information" 
                                                      style="height: 100px" required>{{ old('current_information') }}</textarea>
                                            <label for="current_information">Information actuelle (erronée) *</label>
                                            @error('current_information')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('corrected_information') is-invalid @enderror" 
                                                      id="corrected_information" name="corrected_information" 
                                                      style="height: 100px" required>{{ old('corrected_information') }}</textarea>
                                            <label for="corrected_information">Information corrigée *</label>
                                            @error('corrected_information')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('correction_reason') is-invalid @enderror" 
                                                      id="correction_reason" name="correction_reason" 
                                                      style="height: 100px" required>{{ old('correction_reason') }}</textarea>
                                            <label for="correction_reason">Motif de la correction *</label>
                                            @error('correction_reason')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du demandeur -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-account-outline me-2"></i>
                                    Informations du demandeur
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('applicant_first_name') is-invalid @enderror" 
                                                   id="applicant_first_name" name="applicant_first_name" 
                                                   value="{{ old('applicant_first_name') }}" 
                                                   required>
                                            <label for="applicant_first_name">Prénom(s) du demandeur *</label>
                                            @error('applicant_first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('applicant_last_name') is-invalid @enderror" 
                                                   id="applicant_last_name" name="applicant_last_name" 
                                                   value="{{ old('applicant_last_name') }}" 
                                                   required>
                                            <label for="applicant_last_name">Nom de famille du demandeur *</label>
                                            @error('applicant_last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('relationship_to_person') is-invalid @enderror" 
                                                    id="relationship_to_person" name="relationship_to_person" required>
                                                <option value="">Sélectionner le lien</option>
                                                <option value="self" {{ old('relationship_to_person') == 'self' ? 'selected' : '' }}>Intéressé(e)</option>
                                                <option value="parent" {{ old('relationship_to_person') == 'parent' ? 'selected' : '' }}>Parent</option>
                                                <option value="child" {{ old('relationship_to_person') == 'child' ? 'selected' : '' }}>Enfant</option>
                                                <option value="spouse" {{ old('relationship_to_person') == 'spouse' ? 'selected' : '' }}>Époux/Épouse</option>
                                                <option value="sibling" {{ old('relationship_to_person') == 'sibling' ? 'selected' : '' }}>Frère/Sœur</option>
                                                <option value="legal_representative" {{ old('relationship_to_person') == 'legal_representative' ? 'selected' : '' }}>Représentant légal</option>
                                                <option value="other" {{ old('relationship_to_person') == 'other' ? 'selected' : '' }}>Autre</option>
                                            </select>
                                            <label for="relationship_to_person">Lien avec la personne concernée *</label>
                                            @error('relationship_to_person')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('applicant_birth_date') is-invalid @enderror" 
                                                   id="applicant_birth_date" name="applicant_birth_date" 
                                                   value="{{ old('applicant_birth_date') }}" 
                                                   required>
                                            <label for="applicant_birth_date">Date de naissance *</label>
                                            @error('applicant_birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('applicant_birth_place') is-invalid @enderror" 
                                                   id="applicant_birth_place" name="applicant_birth_place" 
                                                   value="{{ old('applicant_birth_place') }}" 
                                                   required>
                                            <label for="applicant_birth_place">Lieu de naissance *</label>
                                            @error('applicant_birth_place')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('applicant_nationality') is-invalid @enderror" 
                                                   id="applicant_nationality" name="applicant_nationality" 
                                                   value="{{ old('applicant_nationality', 'Sénégalaise') }}" 
                                                   required>
                                            <label for="applicant_nationality">Nationalité *</label>
                                            @error('applicant_nationality')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('applicant_profession') is-invalid @enderror" 
                                                   id="applicant_profession" name="applicant_profession" 
                                                   value="{{ old('applicant_profession') }}">
                                            <label for="applicant_profession">Profession</label>
                                            @error('applicant_profession')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('applicant_address') is-invalid @enderror" 
                                                      id="applicant_address" name="applicant_address" 
                                                      style="height: 80px" required>{{ old('applicant_address') }}</textarea>
                                            <label for="applicant_address">Adresse du demandeur *</label>
                                            @error('applicant_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control @error('applicant_phone') is-invalid @enderror" 
                                                   id="applicant_phone" name="applicant_phone" 
                                                   value="{{ old('applicant_phone') }}" 
                                                   required>
                                            <label for="applicant_phone">Téléphone *</label>
                                            @error('applicant_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control @error('applicant_email') is-invalid @enderror" 
                                                   id="applicant_email" name="applicant_email" 
                                                   value="{{ old('applicant_email') }}">
                                            <label for="applicant_email">Email</label>
                                            @error('applicant_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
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
                                <div class="alert alert-info">
                                    <i class="mdi mdi-information-outline me-2"></i>
                                    <strong>Documents requis :</strong> Copie de l'acte original, pièce d'identité du demandeur, documents prouvant la correction demandée.
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="original_document" class="form-label">Copie de l'acte original *</label>
                                        <input type="file" class="form-control @error('original_document') is-invalid @enderror" 
                                               id="original_document" name="original_document" 
                                               accept=".pdf,.jpg,.jpeg,.png" required>
                                        @error('original_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="applicant_id_document" class="form-label">Pièce d'identité du demandeur *</label>
                                        <input type="file" class="form-control @error('applicant_id_document') is-invalid @enderror" 
                                               id="applicant_id_document" name="applicant_id_document" 
                                               accept=".pdf,.jpg,.jpeg,.png" required>
                                        @error('applicant_id_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="proof_documents" class="form-label">Documents prouvant la correction *</label>
                                        <input type="file" class="form-control @error('proof_documents') is-invalid @enderror" 
                                               id="proof_documents" name="proof_documents[]" 
                                               accept=".pdf,.jpg,.jpeg,.png" multiple required>
                                        @error('proof_documents')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="additional_documents" class="form-label">Documents additionnels</label>
                                        <input type="file" class="form-control @error('additional_documents') is-invalid @enderror" 
                                               id="additional_documents" name="additional_documents[]" 
                                               accept=".pdf,.jpg,.jpeg,.png" multiple>
                                        @error('additional_documents')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-xl-4 col-lg-5 col-md-5">
                        <!-- Actions -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-cog-outline me-2"></i>
                                    Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary" name="action" value="draft">
                                        <i class="mdi mdi-content-save me-2"></i>Enregistrer comme brouillon
                                    </button>
                                    
                                    <button type="submit" class="btn btn-warning" name="action" value="submit">
                                        <i class="mdi mdi-send me-2"></i>Soumettre la demande
                                    </button>
                                    
                                    <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                        <i class="mdi mdi-arrow-left me-2"></i>Annuler
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Informations importantes -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-information-outline me-2"></i>
                                    Informations importantes
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading mb-2">
                                        <i class="mdi mdi-alert-outline me-1"></i>
                                        À noter
                                    </h6>
                                    <p class="mb-0">La correction d'un acte d'état civil nécessite une justification et des documents probants.</p>
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                            <i class="mdi mdi-clock-outline"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Délai de traitement</small>
                                        <p class="mb-0 fw-medium">15-30 jours ouvrables</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-warning rounded-circle">
                                            <i class="mdi mdi-currency-eur"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Frais consulaires</small>
                                        <p class="mb-0 fw-medium">30€</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-0">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-info rounded-circle">
                                            <i class="mdi mdi-file-certificate-outline"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Validité</small>
                                        <p class="mb-0 fw-medium">Permanente</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-note-text-outline me-2"></i>
                                    Notes et commentaires
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="form-floating">
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" 
                                              style="height: 120px" 
                                              placeholder="Ajoutez des notes ou commentaires additionnels...">{{ old('notes') }}</textarea>
                                    <label for="notes">Notes et commentaires</label>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                // Initialize Select2
                $('.form-select').select2({
                    theme: 'bootstrap-5',
                    width: '100%'
                });

                // Initialize Flatpickr for date inputs
                $('.form-control[type="date"]').flatpickr({
                    dateFormat: 'Y-m-d',
                    locale: 'fr'
                });

                // Form validation
                $('#correctionForm').on('submit', function(e) {
                    let isValid = true;
                    
                    // Check required fields
                    $(this).find('[required]').each(function() {
                        if (!$(this).val()) {
                            isValid = false;
                            $(this).addClass('is-invalid');
                        } else {
                            $(this).removeClass('is-invalid');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Erreur de validation',
                            text: 'Veuillez remplir tous les champs obligatoires.',
                            icon: 'error',
                            confirmButtonColor: '#696cff'
                        });
                    }
                });

                // Auto-save functionality
                let autoSaveTimer;
                $('input, textarea, select').on('change', function() {
                    clearTimeout(autoSaveTimer);
                    autoSaveTimer = setTimeout(function() {
                        // Auto-save logic here
                        console.log('Auto-saving...');
                    }, 5000);
                });

                // Real-time validation
                $('input[required], select[required], textarea[required]').on('blur', function() {
                    if ($(this).val()) {
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    } else {
                        $(this).removeClass('is-valid').addClass('is-invalid');
                    }
                });
            });
        </script>
    @endpush
@endsection
