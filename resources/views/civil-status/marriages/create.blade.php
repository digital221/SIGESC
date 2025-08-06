@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Déclaration de Mariage')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('page-style')
    <style>
    /* Ensure Select2 matches Materio form-floating styles */
    .form-floating .select2-container {
        position: relative;
        width: 100% !important;
    }

    .form-floating .select2-container .select2-selection--single {
        height: calc(3.4375rem + 2px) !important;
        padding: 1.625rem 0.875rem 0.625rem !important;
        border: 1px solid #d4d8dd;
        border-radius: 0.375rem;
        background-color: #fff;
        font-size: 0.9375rem;
    }

    .form-floating .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0;
        padding-right: 0;
        color: #566a7f;
        line-height: 1.5;
    }

    .form-floating .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(3.4375rem + 2px);
        right: 0.875rem;
    }

    .form-floating .select2-container--focus .select2-selection--single,
    .form-floating .select2-container--open .select2-selection--single {
        border-color: #696cff;
        outline: 0;
    }

    /* Fix label positioning with Select2 */
    .form-floating > .select2-container ~ label {
        opacity: 0.65;
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
    }

    /* Ensure Select2 dropdown has proper z-index */
    .select2-dropdown {
        z-index: 9999;
    }

    .document-upload-area {
        border: 2px dashed #d4d8dd;
        border-radius: 0.375rem;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .document-upload-area:hover {
        border-color: #696cff;
        background-color: #f8f9ff;
    }

    .document-upload-area.dragover {
        border-color: #696cff;
        background-color: #f0f2ff;
        transform: scale(1.02);
    }

    .uploaded-file {
        display: flex;
        align-items: center;
        padding: 0.5rem;
        margin: 0.25rem 0;
        background-color: #f8f9fa;
        border-radius: 0.375rem;
        border: 1px solid #e3e6ea;
    }

    .uploaded-file .file-info {
        flex-grow: 1;
        margin-left: 0.5rem;
    }

    .uploaded-file .file-name {
        font-weight: 500;
        color: #566a7f;
    }

    .uploaded-file .file-size {
        font-size: 0.75rem;
        color: #a8b1bb;
    }
    </style>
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
                                <div class="avatar-initial bg-label-danger rounded-circle">
                                    <i class="mdi mdi-heart-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Déclaration de Mariage</h4>
                                <p class="text-muted mb-0">Enregistrement d'un nouveau mariage dans les registres consulaires</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerte documents obligatoires -->
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <div class="avatar avatar-sm me-3">
                        <div class="avatar-initial bg-label-info rounded-circle">
                            <i class="mdi mdi-information-outline mdi-20px"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">
                            <i class="mdi mdi-file-document-multiple-outline me-1"></i>Documents obligatoires pour la déclaration de mariage
                        </h6>
                        <ul class="mb-2">
                            <li>Actes de naissance des époux (originaux ou copies certifiées)</li>
                            <li>Certificats de célibat ou de non-remariage</li>
                            <li>Pièces d'identité des époux (copies)</li>
                            <li>Certificat de mariage civil (si applicable)</li>
                            <li>Justificatifs de domicile à l'étranger</li>
                        </ul>
                        <small class="text-muted">Tous les documents doivent être en français ou traduits par un traducteur assermenté.</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('civil-status.marriages.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Informations du mariage -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-heart-outline me-2"></i>
                            Informations du mariage
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Date du mariage -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('marriage_date') is-invalid @enderror" 
                                           id="marriage_date" name="marriage_date" 
                                           value="{{ old('marriage_date') }}" 
                                           max="{{ date('Y-m-d') }}" required>
                                    <label for="marriage_date">Date du mariage *</label>
                                    @error('marriage_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lieu du mariage -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('marriage_place') is-invalid @enderror" 
                                           id="marriage_place" name="marriage_place" 
                                           value="{{ old('marriage_place') }}" 
                                           placeholder="Lieu du mariage (ville, pays)" required>
                                    <label for="marriage_place">Lieu du mariage *</label>
                                    @error('marriage_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Type de cérémonie -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('ceremony_type') is-invalid @enderror" 
                                            id="ceremony_type" name="ceremony_type" required>
                                        <option value="">Sélectionner le type de cérémonie</option>
                                        <option value="civil" {{ old('ceremony_type') == 'civil' ? 'selected' : '' }}>Mariage civil</option>
                                        <option value="religious" {{ old('ceremony_type') == 'religious' ? 'selected' : '' }}>Mariage religieux</option>
                                        <option value="both" {{ old('ceremony_type') == 'both' ? 'selected' : '' }}>Civil et religieux</option>
                                    </select>
                                    <label for="ceremony_type">Type de cérémonie *</label>
                                    @error('ceremony_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Régime matrimonial -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('matrimonial_regime') is-invalid @enderror" 
                                            id="matrimonial_regime" name="matrimonial_regime">
                                        <option value="">Sélectionner le régime matrimonial</option>
                                        <option value="community" {{ old('matrimonial_regime') == 'community' ? 'selected' : '' }}>Communauté de biens</option>
                                        <option value="separation" {{ old('matrimonial_regime') == 'separation' ? 'selected' : '' }}>Séparation de biens</option>
                                        <option value="participation" {{ old('matrimonial_regime') == 'participation' ? 'selected' : '' }}>Participation aux acquêts</option>
                                    </select>
                                    <label for="matrimonial_regime">Régime matrimonial</label>
                                    @error('matrimonial_regime')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Informations de l'époux -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-outline me-2"></i>
                            Informations de l'époux
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Prénom de l'époux -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_first_name') is-invalid @enderror" 
                                           id="husband_first_name" name="husband_first_name" 
                                           value="{{ old('husband_first_name') }}" 
                                           placeholder="Prénom de l'époux" required>
                                    <label for="husband_first_name">Prénom de l'époux *</label>
                                    @error('husband_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nom de l'époux -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_last_name') is-invalid @enderror" 
                                           id="husband_last_name" name="husband_last_name" 
                                           value="{{ old('husband_last_name') }}" 
                                           placeholder="Nom de l'époux" required>
                                    <label for="husband_last_name">Nom de l'époux *</label>
                                    @error('husband_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Date de naissance de l'époux -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('husband_birth_date') is-invalid @enderror" 
                                           id="husband_birth_date" name="husband_birth_date" 
                                           value="{{ old('husband_birth_date') }}" 
                                           max="{{ date('Y-m-d', strtotime('-18 years')) }}" required>
                                    <label for="husband_birth_date">Date de naissance de l'époux *</label>
                                    @error('husband_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lieu de naissance de l'époux -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_birth_place') is-invalid @enderror" 
                                           id="husband_birth_place" name="husband_birth_place" 
                                           value="{{ old('husband_birth_place') }}" 
                                           placeholder="Lieu de naissance de l'époux" required>
                                    <label for="husband_birth_place">Lieu de naissance de l'époux *</label>
                                    @error('husband_birth_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Profession de l'époux -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_profession') is-invalid @enderror" 
                                           id="husband_profession" name="husband_profession" 
                                           value="{{ old('husband_profession') }}" 
                                           placeholder="Profession de l'époux">
                                    <label for="husband_profession">Profession de l'époux</label>
                                    @error('husband_profession')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nationalité de l'époux -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_nationality') is-invalid @enderror" 
                                           id="husband_nationality" name="husband_nationality" 
                                           value="{{ old('husband_nationality', 'Sénégalaise') }}" 
                                           placeholder="Nationalité de l'époux" required>
                                    <label for="husband_nationality">Nationalité de l'époux *</label>
                                    @error('husband_nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Informations de l'épouse -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-outline me-2"></i>
                            Informations de l'épouse
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Prénom de l'épouse -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_first_name') is-invalid @enderror" 
                                           id="wife_first_name" name="wife_first_name" 
                                           value="{{ old('wife_first_name') }}" 
                                           placeholder="Prénom de l'épouse" required>
                                    <label for="wife_first_name">Prénom de l'épouse *</label>
                                    @error('wife_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nom de l'épouse -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_last_name') is-invalid @enderror" 
                                           id="wife_last_name" name="wife_last_name" 
                                           value="{{ old('wife_last_name') }}" 
                                           placeholder="Nom de l'épouse" required>
                                    <label for="wife_last_name">Nom de l'épouse *</label>
                                    @error('wife_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Date de naissance de l'épouse -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('wife_birth_date') is-invalid @enderror" 
                                           id="wife_birth_date" name="wife_birth_date" 
                                           value="{{ old('wife_birth_date') }}" 
                                           max="{{ date('Y-m-d', strtotime('-18 years')) }}" required>
                                    <label for="wife_birth_date">Date de naissance de l'épouse *</label>
                                    @error('wife_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lieu de naissance de l'épouse -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_birth_place') is-invalid @enderror" 
                                           id="wife_birth_place" name="wife_birth_place" 
                                           value="{{ old('wife_birth_place') }}" 
                                           placeholder="Lieu de naissance de l'épouse" required>
                                    <label for="wife_birth_place">Lieu de naissance de l'épouse *</label>
                                    @error('wife_birth_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Profession de l'épouse -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_profession') is-invalid @enderror" 
                                           id="wife_profession" name="wife_profession" 
                                           value="{{ old('wife_profession') }}" 
                                           placeholder="Profession de l'épouse">
                                    <label for="wife_profession">Profession de l'épouse</label>
                                    @error('wife_profession')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nationalité de l'épouse -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_nationality') is-invalid @enderror" 
                                           id="wife_nationality" name="wife_nationality" 
                                           value="{{ old('wife_nationality', 'Sénégalaise') }}" 
                                           placeholder="Nationalité de l'épouse" required>
                                    <label for="wife_nationality">Nationalité de l'épouse *</label>
                                    @error('wife_nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Documents justificatifs -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                            Documents justificatifs
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Upload des documents -->
                            <div class="col-12">
                                <div class="document-upload-area" id="documentUploadArea">
                                    <div class="upload-content">
                                        <i class="mdi mdi-cloud-upload-outline mdi-48px text-primary mb-3"></i>
                                        <h6 class="mb-2">Glissez-déposez vos documents ici</h6>
                                        <p class="text-muted mb-3">ou cliquez pour sélectionner les fichiers</p>
                                        <input type="file" id="documents" name="documents[]" multiple 
                                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" 
                                               class="d-none">
                                        <button type="button" class="btn btn-primary" onclick="document.getElementById('documents').click()">
                                            <i class="mdi mdi-file-plus-outline me-1"></i>Sélectionner les fichiers
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Liste des fichiers uploadés -->
                                <div id="uploadedFiles" class="mt-3"></div>
                                
                                <small class="text-muted">
                                    Formats acceptés : PDF, JPG, PNG, DOC, DOCX (max. 5MB par fichier)
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 5: Informations de livraison -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-truck-delivery-outline me-2"></i>
                            Mode de livraison
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <select class="form-select @error('delivery_method') is-invalid @enderror" 
                                            id="delivery_method" name="delivery_method" required>
                                        <option value="">Choisir le mode de livraison</option>
                                        <option value="pickup" {{ old('delivery_method') == 'pickup' ? 'selected' : '' }}>
                                            Retrait au consulat
                                        </option>
                                        <option value="mail" {{ old('delivery_method') == 'mail' ? 'selected' : '' }}>
                                            Envoi postal
                                        </option>
                                        <option value="diplomatic_bag" {{ old('delivery_method') == 'diplomatic_bag' ? 'selected' : '' }}>
                                            Valise diplomatique
                                        </option>
                                    </select>
                                    <label for="delivery_method">Mode de livraison *</label>
                                    @error('delivery_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Notes additionnelles -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" 
                                              placeholder="Notes additionnelles" 
                                              style="height: 100px">{{ old('notes') }}</textarea>
                                    <label for="notes">Notes additionnelles</label>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    Je certifie que les informations fournies sont exactes et complètes *
                                </label>
                            </div>
                            <div>
                                <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="mdi mdi-close me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="mdi mdi-content-save-outline me-1"></i>Enregistrer la déclaration
                                </button>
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
                    allowInput: true,
                    locale: 'fr'
                });

                // Document upload functionality
                const uploadArea = document.getElementById('documentUploadArea');
                const fileInput = document.getElementById('documents');
                const uploadedFilesDiv = document.getElementById('uploadedFiles');

                // Click to upload
                uploadArea.addEventListener('click', () => {
                    fileInput.click();
                });

                // Drag and drop
                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragover');
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');
                    handleFiles(e.dataTransfer.files);
                });

                fileInput.addEventListener('change', (e) => {
                    handleFiles(e.target.files);
                });

                function handleFiles(files) {
                    uploadedFilesDiv.innerHTML = '';
                    Array.from(files).forEach((file, index) => {
                        if (file.size > 5 * 1024 * 1024) {
                            alert(`Le fichier ${file.name} est trop volumineux (max. 5MB)`);
                            return;
                        }

                        const fileDiv = document.createElement('div');
                        fileDiv.className = 'uploaded-file';
                        fileDiv.innerHTML = `
                            <i class="mdi mdi-file-document-outline text-primary"></i>
                            <div class="file-info">
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${(file.size / 1024).toFixed(1)} KB</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()">
                                <i class="mdi mdi-delete-outline"></i>
                            </button>
                        `;
                        uploadedFilesDiv.appendChild(fileDiv);
                    });
                }

                // Form submission validation
                document.querySelector('form').addEventListener('submit', function(e) {
                    const termsChecked = document.getElementById('terms').checked;
                    if (!termsChecked) {
                        e.preventDefault();
                        alert('Veuillez accepter les conditions avant de soumettre.');
                        return false;
                    }

                    // Show loading state
                    const submitBtn = document.querySelector('button[type="submit"]');
                    submitBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Enregistrement en cours...';
                    submitBtn.disabled = true;
                });
            });
        </script>
    @endpush
@endsection
