@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvel Acte de Mariage')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/dropzone/dropzone.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/dropzone/dropzone.js'
])
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-lg me-3">
                            <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                <i class="mdi mdi-heart-outline mdi-36px text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="card-title text-white mb-1">Nouvel Acte de Mariage</h4>
                            <p class="card-text mb-0 opacity-75">
                                Enregistrement d'un nouveau mariage - Service État Civil SIGESC
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="alert-heading">
                <i class="mdi mdi-alert-circle-outline me-2"></i>Erreurs de validation
            </h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Documents obligatoires -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <h6 class="alert-heading">
            <i class="mdi mdi-information-outline me-2"></i>Documents obligatoires
        </h6>
        <p class="mb-2">Pour enregistrer un acte de mariage, vous devez fournir :</p>
        <ul class="mb-0">
            <li><strong>Certificats de célibat</strong> des deux époux</li>
            <li><strong>Actes de naissance</strong> des deux époux</li>
            <li><strong>Pièces d'identité</strong> des époux et témoins</li>
            <li><strong>Certificat médical prénuptial</strong></li>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('civil-status.marriages.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Informations du mariage -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-calendar-heart me-2"></i>
                    Informations du mariage
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Date du mariage -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="date" class="form-control @error('marriage_date') is-invalid @enderror" 
                                   id="marriage_date" name="marriage_date" 
                                   value="{{ old('marriage_date') }}" required>
                            <label for="marriage_date">Date du mariage *</label>
                            @error('marriage_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Heure du mariage -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="time" class="form-control @error('marriage_time') is-invalid @enderror" 
                                   id="marriage_time" name="marriage_time" 
                                   value="{{ old('marriage_time') }}">
                            <label for="marriage_time">Heure du mariage</label>
                            @error('marriage_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu du mariage -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('marriage_place') is-invalid @enderror" 
                                   id="marriage_place" name="marriage_place" 
                                   value="{{ old('marriage_place') }}" placeholder="Lieu" required>
                            <label for="marriage_place">Lieu du mariage *</label>
                            @error('marriage_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Type de mariage -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('marriage_type') is-invalid @enderror" 
                                    id="marriage_type" name="marriage_type" required>
                                <option value="">Sélectionner le type</option>
                                <option value="civil" {{ old('marriage_type') == 'civil' ? 'selected' : '' }}>Civil</option>
                                <option value="religieux" {{ old('marriage_type') == 'religieux' ? 'selected' : '' }}>Religieux</option>
                                <option value="mixte" {{ old('marriage_type') == 'mixte' ? 'selected' : '' }}>Mixte</option>
                            </select>
                            <label for="marriage_type">Type de mariage *</label>
                            @error('marriage_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Régime matrimonial -->
                    <div class="col-md-12">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('matrimonial_regime') is-invalid @enderror" 
                                    id="matrimonial_regime" name="matrimonial_regime" required>
                                <option value="">Sélectionner le régime</option>
                                <option value="communaute_biens" {{ old('matrimonial_regime') == 'communaute_biens' ? 'selected' : '' }}>Communauté de biens</option>
                                <option value="separation_biens" {{ old('matrimonial_regime') == 'separation_biens' ? 'selected' : '' }}>Séparation de biens</option>
                                <option value="participation_acquets" {{ old('matrimonial_regime') == 'participation_acquets' ? 'selected' : '' }}>Participation aux acquêts</option>
                            </select>
                            <label for="matrimonial_regime">Régime matrimonial *</label>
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
                    <i class="mdi mdi-account-tie me-2"></i>
                    Informations de l'époux
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) époux -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('husband_first_name') is-invalid @enderror" 
                                   id="husband_first_name" name="husband_first_name" 
                                   value="{{ old('husband_first_name') }}" placeholder="Prénom(s)" required>
                            <label for="husband_first_name">Prénom(s) de l'époux *</label>
                            @error('husband_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom époux -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('husband_last_name') is-invalid @enderror" 
                                   id="husband_last_name" name="husband_last_name" 
                                   value="{{ old('husband_last_name') }}" placeholder="Nom" required>
                            <label for="husband_last_name">Nom de l'époux *</label>
                            @error('husband_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance époux -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="date" class="form-control @error('husband_birth_date') is-invalid @enderror" 
                                   id="husband_birth_date" name="husband_birth_date" 
                                   value="{{ old('husband_birth_date') }}" required>
                            <label for="husband_birth_date">Date de naissance *</label>
                            @error('husband_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance époux -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('husband_birth_place') is-invalid @enderror" 
                                   id="husband_birth_place" name="husband_birth_place" 
                                   value="{{ old('husband_birth_place') }}" placeholder="Lieu de naissance" required>
                            <label for="husband_birth_place">Lieu de naissance *</label>
                            @error('husband_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Profession époux -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('husband_profession') is-invalid @enderror" 
                                   id="husband_profession" name="husband_profession" 
                                   value="{{ old('husband_profession') }}" placeholder="Profession">
                            <label for="husband_profession">Profession</label>
                            @error('husband_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité époux -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('husband_nationality') is-invalid @enderror" 
                                    id="husband_nationality" name="husband_nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('husband_nationality') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('husband_nationality') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="autre" {{ old('husband_nationality') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="husband_nationality">Nationalité *</label>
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
                    <i class="mdi mdi-account-heart me-2"></i>
                    Informations de l'épouse
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) épouse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('wife_first_name') is-invalid @enderror" 
                                   id="wife_first_name" name="wife_first_name" 
                                   value="{{ old('wife_first_name') }}" placeholder="Prénom(s)" required>
                            <label for="wife_first_name">Prénom(s) de l'épouse *</label>
                            @error('wife_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom épouse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('wife_last_name') is-invalid @enderror" 
                                   id="wife_last_name" name="wife_last_name" 
                                   value="{{ old('wife_last_name') }}" placeholder="Nom" required>
                            <label for="wife_last_name">Nom de l'épouse *</label>
                            @error('wife_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance épouse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="date" class="form-control @error('wife_birth_date') is-invalid @enderror" 
                                   id="wife_birth_date" name="wife_birth_date" 
                                   value="{{ old('wife_birth_date') }}" required>
                            <label for="wife_birth_date">Date de naissance *</label>
                            @error('wife_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance épouse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('wife_birth_place') is-invalid @enderror" 
                                   id="wife_birth_place" name="wife_birth_place" 
                                   value="{{ old('wife_birth_place') }}" placeholder="Lieu de naissance" required>
                            <label for="wife_birth_place">Lieu de naissance *</label>
                            @error('wife_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Profession épouse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('wife_profession') is-invalid @enderror" 
                                   id="wife_profession" name="wife_profession" 
                                   value="{{ old('wife_profession') }}" placeholder="Profession">
                            <label for="wife_profession">Profession</label>
                            @error('wife_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité épouse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('wife_nationality') is-invalid @enderror" 
                                    id="wife_nationality" name="wife_nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('wife_nationality') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('wife_nationality') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="autre" {{ old('wife_nationality') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="wife_nationality">Nationalité *</label>
                            @error('wife_nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                    Documents justificatifs
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Certificats de célibat -->
                    <div class="col-md-6">
                        <label class="form-label">Certificats de célibat *</label>
                        <input type="file" class="form-control @error('celibacy_certificates') is-invalid @enderror" 
                               id="celibacy_certificates" name="celibacy_certificates[]" 
                               accept=".pdf,.jpg,.jpeg,.png" multiple required>
                        <small class="text-muted">Certificats des deux époux</small>
                        @error('celibacy_certificates')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actes de naissance -->
                    <div class="col-md-6">
                        <label class="form-label">Actes de naissance *</label>
                        <input type="file" class="form-control @error('birth_certificates') is-invalid @enderror" 
                               id="birth_certificates" name="birth_certificates[]" 
                               accept=".pdf,.jpg,.jpeg,.png" multiple required>
                        <small class="text-muted">Actes des deux époux</small>
                        @error('birth_certificates')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pièces d'identité -->
                    <div class="col-md-6">
                        <label class="form-label">Pièces d'identité *</label>
                        <input type="file" class="form-control @error('identity_documents') is-invalid @enderror" 
                               id="identity_documents" name="identity_documents[]" 
                               accept=".pdf,.jpg,.jpeg,.png" multiple required>
                        <small class="text-muted">Époux, épouse et témoins</small>
                        @error('identity_documents')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Certificat médical -->
                    <div class="col-md-6">
                        <label class="form-label">Certificat médical prénuptial</label>
                        <input type="file" class="form-control @error('medical_certificate') is-invalid @enderror" 
                               id="medical_certificate" name="medical_certificate" 
                               accept=".pdf,.jpg,.jpeg,.png">
                        @error('medical_certificate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary">
                                    <i class="mdi mdi-content-save-outline me-2"></i>Sauvegarder brouillon
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="mdi mdi-check me-2"></i>Enregistrer l'acte
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
        $('.form-select').select2({
            placeholder: 'Sélectionner une option',
            allowClear: true
        });
    }

    // Auto-save functionality
    const form = document.querySelector('form');
    let autoSaveTimer;
    
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            console.log('Auto-saving marriage form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);
});
</script>
@endsection
