@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier la Reconnaissance')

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
                                <div class="avatar-initial bg-label-success rounded-circle">
                                    <i class="mdi mdi-account-check-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Modifier la Reconnaissance</h4>
                                <p class="text-muted mb-0">{{ $recognition->reference_number ?? 'REC-2025-AMB-0001' }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.recognitions.show', $recognition->id ?? 1) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('civil-status.recognitions.update', $recognition->id ?? 1) }}" enctype="multipart/form-data" id="recognitionEditForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Formulaire principal -->
                    <div class="col-xl-8 col-lg-7 col-md-7">
                        <!-- Type de reconnaissance -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-format-list-bulleted me-2"></i>
                                    Type de reconnaissance
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('recognition_type') is-invalid @enderror" 
                                                    id="recognition_type" name="recognition_type" required>
                                                <option value="">Sélectionner le type</option>
                                                <option value="paternity" {{ old('recognition_type', $recognition->recognition_type ?? 'paternity') == 'paternity' ? 'selected' : '' }}>Reconnaissance de paternité</option>
                                                <option value="maternity" {{ old('recognition_type', $recognition->recognition_type) == 'maternity' ? 'selected' : '' }}>Reconnaissance de maternité</option>
                                                <option value="both" {{ old('recognition_type', $recognition->recognition_type) == 'both' ? 'selected' : '' }}>Reconnaissance des deux parents</option>
                                            </select>
                                            <label for="recognition_type">Type de reconnaissance *</label>
                                            @error('recognition_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('recognition_date') is-invalid @enderror" 
                                                   id="recognition_date" name="recognition_date" 
                                                   value="{{ old('recognition_date', $recognition->recognition_date ?? '2025-01-15') }}" 
                                                   required>
                                            <label for="recognition_date">Date de reconnaissance *</label>
                                            @error('recognition_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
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
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('child_first_name') is-invalid @enderror" 
                                                   id="child_first_name" name="child_first_name" 
                                                   value="{{ old('child_first_name', $recognition->child_first_name ?? 'Aminata') }}" 
                                                   required>
                                            <label for="child_first_name">Prénom(s) de l'enfant *</label>
                                            @error('child_first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('child_last_name') is-invalid @enderror" 
                                                   id="child_last_name" name="child_last_name" 
                                                   value="{{ old('child_last_name', $recognition->child_last_name ?? 'DIOP') }}" 
                                                   required>
                                            <label for="child_last_name">Nom de famille de l'enfant *</label>
                                            @error('child_last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('child_gender') is-invalid @enderror" 
                                                    id="child_gender" name="child_gender" required>
                                                <option value="">Sélectionner le sexe</option>
                                                <option value="male" {{ old('child_gender', $recognition->child_gender) == 'male' ? 'selected' : '' }}>Masculin</option>
                                                <option value="female" {{ old('child_gender', $recognition->child_gender ?? 'female') == 'female' ? 'selected' : '' }}>Féminin</option>
                                            </select>
                                            <label for="child_gender">Sexe de l'enfant *</label>
                                            @error('child_gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('child_birth_date') is-invalid @enderror" 
                                                   id="child_birth_date" name="child_birth_date" 
                                                   value="{{ old('child_birth_date', $recognition->child_birth_date ?? '2023-08-15') }}" 
                                                   required>
                                            <label for="child_birth_date">Date de naissance *</label>
                                            @error('child_birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('child_birth_place') is-invalid @enderror" 
                                                   id="child_birth_place" name="child_birth_place" 
                                                   value="{{ old('child_birth_place', $recognition->child_birth_place ?? 'Paris, France') }}" 
                                                   required>
                                            <label for="child_birth_place">Lieu de naissance *</label>
                                            @error('child_birth_place')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('child_nationality') is-invalid @enderror" 
                                                   id="child_nationality" name="child_nationality" 
                                                   value="{{ old('child_nationality', $recognition->child_nationality ?? 'Sénégalaise') }}" 
                                                   required>
                                            <label for="child_nationality">Nationalité *</label>
                                            @error('child_nationality')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('birth_certificate_number') is-invalid @enderror" 
                                                   id="birth_certificate_number" name="birth_certificate_number" 
                                                   value="{{ old('birth_certificate_number', $recognition->birth_certificate_number ?? 'ACT-2023-0123') }}">
                                            <label for="birth_certificate_number">N° acte de naissance</label>
                                            @error('birth_certificate_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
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
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('parent_first_name') is-invalid @enderror" 
                                                   id="parent_first_name" name="parent_first_name" 
                                                   value="{{ old('parent_first_name', $recognition->parent_first_name ?? 'Moussa') }}" 
                                                   required>
                                            <label for="parent_first_name">Prénom(s) du parent *</label>
                                            @error('parent_first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('parent_last_name') is-invalid @enderror" 
                                                   id="parent_last_name" name="parent_last_name" 
                                                   value="{{ old('parent_last_name', $recognition->parent_last_name ?? 'FALL') }}" 
                                                   required>
                                            <label for="parent_last_name">Nom de famille du parent *</label>
                                            @error('parent_last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('parent_birth_date') is-invalid @enderror" 
                                                   id="parent_birth_date" name="parent_birth_date" 
                                                   value="{{ old('parent_birth_date', $recognition->parent_birth_date ?? '1985-03-12') }}" 
                                                   required>
                                            <label for="parent_birth_date">Date de naissance *</label>
                                            @error('parent_birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('parent_birth_place') is-invalid @enderror" 
                                                   id="parent_birth_place" name="parent_birth_place" 
                                                   value="{{ old('parent_birth_place', $recognition->parent_birth_place ?? 'Dakar, Sénégal') }}" 
                                                   required>
                                            <label for="parent_birth_place">Lieu de naissance *</label>
                                            @error('parent_birth_place')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('parent_nationality') is-invalid @enderror" 
                                                   id="parent_nationality" name="parent_nationality" 
                                                   value="{{ old('parent_nationality', $recognition->parent_nationality ?? 'Sénégalaise') }}" 
                                                   required>
                                            <label for="parent_nationality">Nationalité *</label>
                                            @error('parent_nationality')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('parent_profession') is-invalid @enderror" 
                                                   id="parent_profession" name="parent_profession" 
                                                   value="{{ old('parent_profession', $recognition->parent_profession ?? 'Ingénieur') }}">
                                            <label for="parent_profession">Profession</label>
                                            @error('parent_profession')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('parent_address') is-invalid @enderror" 
                                                      id="parent_address" name="parent_address" 
                                                      style="height: 80px" required>{{ old('parent_address', $recognition->parent_address ?? '123 Avenue de la République, 75011 Paris') }}</textarea>
                                            <label for="parent_address">Adresse du parent *</label>
                                            @error('parent_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control @error('parent_phone') is-invalid @enderror" 
                                                   id="parent_phone" name="parent_phone" 
                                                   value="{{ old('parent_phone', $recognition->parent_phone ?? '+33 6 12 34 56 78') }}" 
                                                   required>
                                            <label for="parent_phone">Téléphone *</label>
                                            @error('parent_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control @error('parent_email') is-invalid @enderror" 
                                                   id="parent_email" name="parent_email" 
                                                   value="{{ old('parent_email', $recognition->parent_email ?? 'moussa.fall@email.com') }}">
                                            <label for="parent_email">Email</label>
                                            @error('parent_email')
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
                                    <strong>Documents requis :</strong> Acte de naissance de l'enfant, pièce d'identité du parent, justificatifs de filiation si disponibles.
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="child_birth_certificate" class="form-label">Acte de naissance de l'enfant</label>
                                        <input type="file" class="form-control @error('child_birth_certificate') is-invalid @enderror" 
                                               id="child_birth_certificate" name="child_birth_certificate" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="text-muted">Laissez vide pour conserver le document existant</small>
                                        @error('child_birth_certificate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="parent_id_document" class="form-label">Pièce d'identité du parent</label>
                                        <input type="file" class="form-control @error('parent_id_document') is-invalid @enderror" 
                                               id="parent_id_document" name="parent_id_document" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="text-muted">Laissez vide pour conserver le document existant</small>
                                        @error('parent_id_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="parent_birth_certificate" class="form-label">Acte de naissance du parent</label>
                                        <input type="file" class="form-control @error('parent_birth_certificate') is-invalid @enderror" 
                                               id="parent_birth_certificate" name="parent_birth_certificate" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="text-muted">Laissez vide pour conserver le document existant</small>
                                        @error('parent_birth_certificate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="additional_documents" class="form-label">Documents additionnels</label>
                                        <input type="file" class="form-control @error('additional_documents') is-invalid @enderror" 
                                               id="additional_documents" name="additional_documents[]" 
                                               accept=".pdf,.jpg,.jpeg,.png" multiple>
                                        <small class="text-muted">Nouveaux documents à ajouter</small>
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
                                    <button type="submit" class="btn btn-primary" name="action" value="update">
                                        <i class="mdi mdi-content-save me-2"></i>Enregistrer les modifications
                                    </button>
                                    
                                    <button type="submit" class="btn btn-success" name="action" value="submit">
                                        <i class="mdi mdi-send me-2"></i>Enregistrer et soumettre
                                    </button>
                                    
                                    <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                        <i class="mdi mdi-arrow-left me-2"></i>Annuler
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Informations système -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-information-outline me-2"></i>
                                    Informations système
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
                                        <small class="text-muted">Créé le</small>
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

                                <div class="d-flex align-items-center mb-0">
                                    <div class="avatar avatar-sm me-3">
                                        <div class="avatar-initial bg-label-warning rounded-circle">
                                            <i class="mdi mdi-update"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Dernière modification</small>
                                        <p class="mb-0 fw-medium">{{ $recognition->updated_at?->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}</p>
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
                                              placeholder="Ajoutez des notes ou commentaires additionnels...">{{ old('notes', $recognition->notes ?? '') }}</textarea>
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
                $('#recognitionEditForm').on('submit', function(e) {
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
