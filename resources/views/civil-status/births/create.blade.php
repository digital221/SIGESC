@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Naissance')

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
                                <div class="avatar-initial bg-label-success rounded-circle">
                                    <i class="mdi mdi-baby-face-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Déclaration de Naissance</h4>
                                <p class="text-muted mb-0">Enregistrement d'une nouvelle naissance dans les registres consulaires</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-secondary">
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
                            <i class="mdi mdi-file-document-multiple-outline me-1"></i>Documents obligatoires pour la déclaration de naissance
                        </h6>
                        <ul class="mb-2">
                            <li>Certificat médical de naissance (original)</li>
                            <li>Pièces d'identité des parents (copies)</li>
                            <li>Acte de mariage des parents (si applicable)</li>
                            <li>Justificatif de domicile à l'étranger</li>
                        </ul>
                        <small class="text-muted">Tous les documents doivent être en français ou traduits par un traducteur assermenté.</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('civil-status.births.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Informations de l'enfant -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-baby-face-outline me-2"></i>
                            Informations de l'enfant
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Prénom de l'enfant -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('child_first_name') is-invalid @enderror" 
                                           id="child_first_name" name="child_first_name" 
                                           value="{{ old('child_first_name') }}" 
                                           placeholder="Prénom de l'enfant" required>
                                    <label for="child_first_name">Prénom de l'enfant *</label>
                                    @error('child_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nom de famille de l'enfant -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('child_last_name') is-invalid @enderror" 
                                           id="child_last_name" name="child_last_name" 
                                           value="{{ old('child_last_name') }}" 
                                           placeholder="Nom de famille de l'enfant" required>
                                    <label for="child_last_name">Nom de famille de l'enfant *</label>
                                    @error('child_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sexe de l'enfant -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('child_gender') is-invalid @enderror" 
                                            id="child_gender" name="child_gender" required>
                                        <option value="">Sélectionner le sexe</option>
                                        <option value="M" {{ old('child_gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                                        <option value="F" {{ old('child_gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                                    </select>
                                    <label for="child_gender">Sexe de l'enfant *</label>
                                    @error('child_gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Date de naissance -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                           id="birth_date" name="birth_date" 
                                           value="{{ old('birth_date') }}" 
                                           max="{{ date('Y-m-d') }}" required>
                                    <label for="birth_date">Date de naissance *</label>
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lieu de naissance -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                                           id="birth_place" name="birth_place" 
                                           value="{{ old('birth_place') }}" 
                                           placeholder="Lieu de naissance (ville, pays)" required>
                                    <label for="birth_place">Lieu de naissance *</label>
                                    @error('birth_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Informations des parents -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-multiple-outline me-2"></i>
                            Informations des parents
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Père -->
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">
                                    <i class="mdi mdi-account-outline me-1"></i>Père
                                </h6>
                                
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('father_first_name') is-invalid @enderror" 
                                           id="father_first_name" name="father_first_name" 
                                           value="{{ old('father_first_name') }}" 
                                           placeholder="Prénom du père" required>
                                    <label for="father_first_name">Prénom du père *</label>
                                    @error('father_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('father_last_name') is-invalid @enderror" 
                                           id="father_last_name" name="father_last_name" 
                                           value="{{ old('father_last_name') }}" 
                                           placeholder="Nom du père" required>
                                    <label for="father_last_name">Nom du père *</label>
                                    @error('father_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-floating">
                                    <input type="date" class="form-control @error('father_birth_date') is-invalid @enderror" 
                                           id="father_birth_date" name="father_birth_date" 
                                           value="{{ old('father_birth_date') }}" 
                                           max="{{ date('Y-m-d', strtotime('-18 years')) }}">
                                    <label for="father_birth_date">Date de naissance du père</label>
                                    @error('father_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Mère -->
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">
                                    <i class="mdi mdi-account-outline me-1"></i>Mère
                                </h6>
                                
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('mother_first_name') is-invalid @enderror" 
                                           id="mother_first_name" name="mother_first_name" 
                                           value="{{ old('mother_first_name') }}" 
                                           placeholder="Prénom de la mère" required>
                                    <label for="mother_first_name">Prénom de la mère *</label>
                                    @error('mother_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control @error('mother_last_name') is-invalid @enderror" 
                                           id="mother_last_name" name="mother_last_name" 
                                           value="{{ old('mother_last_name') }}" 
                                           placeholder="Nom de la mère" required>
                                    <label for="mother_last_name">Nom de la mère *</label>
                                    @error('mother_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-floating">
                                    <input type="date" class="form-control @error('mother_birth_date') is-invalid @enderror" 
                                           id="mother_birth_date" name="mother_birth_date" 
                                           value="{{ old('mother_birth_date') }}" 
                                           max="{{ date('Y-m-d', strtotime('-18 years')) }}">
                                    <label for="mother_birth_date">Date de naissance de la mère</label>
                                    @error('mother_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Documents justificatifs -->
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

                <!-- Section 4: Informations de livraison -->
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
                                <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="mdi mdi-close me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-success">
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
