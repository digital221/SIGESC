@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Déclaration de Décès')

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
                                <div class="avatar-initial bg-label-dark rounded-circle">
                                    <i class="mdi mdi-account-remove-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Déclaration de Décès</h4>
                                <p class="text-muted mb-0">Enregistrement d'un décès dans les registres consulaires</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.deaths.index') }}" class="btn btn-outline-secondary">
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
                            <i class="mdi mdi-file-document-multiple-outline me-1"></i>Documents obligatoires pour la déclaration de décès
                        </h6>
                        <ul class="mb-2">
                            <li>Certificat médical de décès (original)</li>
                            <li>Pièce d'identité du défunt (copie)</li>
                            <li>Acte de naissance du défunt (si disponible)</li>
                            <li>Pièce d'identité du déclarant</li>
                            <li>Justificatif du lien avec le défunt</li>
                        </ul>
                        <small class="text-muted">La déclaration doit être effectuée dans les plus brefs délais.</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('civil-status.deaths.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Informations du décès -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-calendar-remove-outline me-2"></i>
                            Informations du décès
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Date du décès -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('death_date') is-invalid @enderror" 
                                           id="death_date" name="death_date" 
                                           value="{{ old('death_date') }}" 
                                           max="{{ date('Y-m-d') }}" required>
                                    <label for="death_date">Date du décès *</label>
                                    @error('death_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Heure du décès -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="time" class="form-control @error('death_time') is-invalid @enderror" 
                                           id="death_time" name="death_time" 
                                           value="{{ old('death_time') }}">
                                    <label for="death_time">Heure du décès</label>
                                    @error('death_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lieu du décès -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('death_place') is-invalid @enderror" 
                                           id="death_place" name="death_place" 
                                           value="{{ old('death_place') }}" 
                                           placeholder="Lieu du décès (ville, pays)" required>
                                    <label for="death_place">Lieu du décès *</label>
                                    @error('death_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Cause du décès -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('death_cause') is-invalid @enderror" 
                                            id="death_cause" name="death_cause" required>
                                        <option value="">Sélectionner la cause</option>
                                        <option value="natural" {{ old('death_cause') == 'natural' ? 'selected' : '' }}>Mort naturelle</option>
                                        <option value="accident" {{ old('death_cause') == 'accident' ? 'selected' : '' }}>Accident</option>
                                        <option value="illness" {{ old('death_cause') == 'illness' ? 'selected' : '' }}>Maladie</option>
                                        <option value="other" {{ old('death_cause') == 'other' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                    <label for="death_cause">Cause du décès *</label>
                                    @error('death_cause')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Informations du défunt -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-outline me-2"></i>
                            Informations du défunt
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Prénom du défunt -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('deceased_first_name') is-invalid @enderror" 
                                           id="deceased_first_name" name="deceased_first_name" 
                                           value="{{ old('deceased_first_name') }}" 
                                           placeholder="Prénom du défunt" required>
                                    <label for="deceased_first_name">Prénom du défunt *</label>
                                    @error('deceased_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nom du défunt -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('deceased_last_name') is-invalid @enderror" 
                                           id="deceased_last_name" name="deceased_last_name" 
                                           value="{{ old('deceased_last_name') }}" 
                                           placeholder="Nom du défunt" required>
                                    <label for="deceased_last_name">Nom du défunt *</label>
                                    @error('deceased_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Date de naissance -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('deceased_birth_date') is-invalid @enderror" 
                                           id="deceased_birth_date" name="deceased_birth_date" 
                                           value="{{ old('deceased_birth_date') }}" 
                                           max="{{ date('Y-m-d') }}" required>
                                    <label for="deceased_birth_date">Date de naissance *</label>
                                    @error('deceased_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lieu de naissance -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('deceased_birth_place') is-invalid @enderror" 
                                           id="deceased_birth_place" name="deceased_birth_place" 
                                           value="{{ old('deceased_birth_place') }}" 
                                           placeholder="Lieu de naissance" required>
                                    <label for="deceased_birth_place">Lieu de naissance *</label>
                                    @error('deceased_birth_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sexe -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('deceased_gender') is-invalid @enderror" 
                                            id="deceased_gender" name="deceased_gender" required>
                                        <option value="">Sélectionner le sexe</option>
                                        <option value="male" {{ old('deceased_gender') == 'male' ? 'selected' : '' }}>Masculin</option>
                                        <option value="female" {{ old('deceased_gender') == 'female' ? 'selected' : '' }}>Féminin</option>
                                    </select>
                                    <label for="deceased_gender">Sexe *</label>
                                    @error('deceased_gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nationalité -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('deceased_nationality') is-invalid @enderror" 
                                           id="deceased_nationality" name="deceased_nationality" 
                                           value="{{ old('deceased_nationality', 'Sénégalaise') }}" 
                                           placeholder="Nationalité" required>
                                    <label for="deceased_nationality">Nationalité *</label>
                                    @error('deceased_nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Profession -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('deceased_profession') is-invalid @enderror" 
                                           id="deceased_profession" name="deceased_profession" 
                                           value="{{ old('deceased_profession') }}" 
                                           placeholder="Profession du défunt">
                                    <label for="deceased_profession">Profession</label>
                                    @error('deceased_profession')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Situation matrimoniale -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('marital_status') is-invalid @enderror" 
                                            id="marital_status" name="marital_status">
                                        <option value="">Sélectionner la situation</option>
                                        <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Célibataire</option>
                                        <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Marié(e)</option>
                                        <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>Divorcé(e)</option>
                                        <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>Veuf/Veuve</option>
                                    </select>
                                    <label for="marital_status">Situation matrimoniale</label>
                                    @error('marital_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Informations du déclarant -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-voice me-2"></i>
                            Informations du déclarant
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Prénom du déclarant -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('declarant_first_name') is-invalid @enderror" 
                                           id="declarant_first_name" name="declarant_first_name" 
                                           value="{{ old('declarant_first_name') }}" 
                                           placeholder="Prénom du déclarant" required>
                                    <label for="declarant_first_name">Prénom du déclarant *</label>
                                    @error('declarant_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nom du déclarant -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('declarant_last_name') is-invalid @enderror" 
                                           id="declarant_last_name" name="declarant_last_name" 
                                           value="{{ old('declarant_last_name') }}" 
                                           placeholder="Nom du déclarant" required>
                                    <label for="declarant_last_name">Nom du déclarant *</label>
                                    @error('declarant_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lien avec le défunt -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('relationship_to_deceased') is-invalid @enderror" 
                                            id="relationship_to_deceased" name="relationship_to_deceased" required>
                                        <option value="">Sélectionner le lien</option>
                                        <option value="spouse" {{ old('relationship_to_deceased') == 'spouse' ? 'selected' : '' }}>Époux/Épouse</option>
                                        <option value="child" {{ old('relationship_to_deceased') == 'child' ? 'selected' : '' }}>Enfant</option>
                                        <option value="parent" {{ old('relationship_to_deceased') == 'parent' ? 'selected' : '' }}>Parent</option>
                                        <option value="sibling" {{ old('relationship_to_deceased') == 'sibling' ? 'selected' : '' }}>Frère/Sœur</option>
                                        <option value="relative" {{ old('relationship_to_deceased') == 'relative' ? 'selected' : '' }}>Autre parent</option>
                                        <option value="friend" {{ old('relationship_to_deceased') == 'friend' ? 'selected' : '' }}>Ami(e)</option>
                                        <option value="official" {{ old('relationship_to_deceased') == 'official' ? 'selected' : '' }}>Autorité</option>
                                    </select>
                                    <label for="relationship_to_deceased">Lien avec le défunt *</label>
                                    @error('relationship_to_deceased')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Téléphone du déclarant -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control @error('declarant_phone') is-invalid @enderror" 
                                           id="declarant_phone" name="declarant_phone" 
                                           value="{{ old('declarant_phone') }}" 
                                           placeholder="Téléphone du déclarant">
                                    <label for="declarant_phone">Téléphone</label>
                                    @error('declarant_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Adresse du déclarant -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control @error('declarant_address') is-invalid @enderror" 
                                              id="declarant_address" name="declarant_address" 
                                              placeholder="Adresse du déclarant" 
                                              style="height: 80px">{{ old('declarant_address') }}</textarea>
                                    <label for="declarant_address">Adresse du déclarant</label>
                                    @error('declarant_address')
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
                                <div class="document-upload-area" id="documentUploadArea" 
                                     style="border: 2px dashed #d4d8dd; border-radius: 0.375rem; padding: 2rem; text-align: center; cursor: pointer;">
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

                <!-- Section 5: Informations complémentaires -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-information-outline me-2"></i>
                            Informations complémentaires
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Mode de livraison -->
                            <div class="col-md-6">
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

                            <!-- Urgence -->
                            <div class="col-md-6">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" id="is_urgent" name="is_urgent" 
                                           value="1" {{ old('is_urgent') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_urgent">
                                        Traitement urgent (+15€)
                                    </label>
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
                                <a href="{{ route('civil-status.deaths.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="mdi mdi-close me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-dark">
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

                // Initialize Flatpickr
                $('.form-control[type="date"], .form-control[type="time"]').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: true,
                    locale: 'fr'
                });

                // Document upload functionality
                const uploadArea = document.getElementById('documentUploadArea');
                const fileInput = document.getElementById('documents');
                const uploadedFilesDiv = document.getElementById('uploadedFiles');

                uploadArea.addEventListener('click', () => {
                    fileInput.click();
                });

                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.style.borderColor = '#696cff';
                    uploadArea.style.backgroundColor = '#f0f2ff';
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.style.borderColor = '#d4d8dd';
                    uploadArea.style.backgroundColor = 'transparent';
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.style.borderColor = '#d4d8dd';
                    uploadArea.style.backgroundColor = 'transparent';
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
                        fileDiv.className = 'uploaded-file d-flex align-items-center p-2 mb-2 border rounded';
                        fileDiv.innerHTML = `
                            <i class="mdi mdi-file-document-outline text-primary me-2"></i>
                            <div class="flex-grow-1">
                                <div class="fw-medium">${file.name}</div>
                                <small class="text-muted">${(file.size / 1024).toFixed(1)} KB</small>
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
