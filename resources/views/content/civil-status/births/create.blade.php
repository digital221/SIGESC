@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvel Acte de Naissance')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-lg me-3">
                            <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                <i class="mdi mdi-baby-face-outline mdi-36px text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="card-title text-white mb-1">Nouvel Acte de Naissance</h4>
                            <p class="card-text mb-0 opacity-75">
                                Enregistrement d'une nouvelle naissance - Service État Civil SIGESC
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
        <p class="mb-2">Pour enregistrer un acte de naissance, vous devez fournir :</p>
        <ul class="mb-0">
            <li><strong>Certificat médical de naissance</strong> (hôpital/maternité)</li>
            <li><strong>Pièces d'identité des parents</strong> (passeport, CNI)</li>
            <li><strong>Acte de mariage des parents</strong> (si applicable)</li>
        </ul>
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
                    <!-- Prénom(s) -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('child_first_name') is-invalid @enderror" 
                                   id="child_first_name" name="child_first_name" 
                                   value="{{ old('child_first_name') }}" placeholder="Prénom(s)" required>
                            <label for="child_first_name">Prénom(s) *</label>
                            @error('child_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-account-outline text-info me-1"></i>
                            Saisissez tous les prénoms de l'enfant
                        </small>
                    </div>

                    <!-- Nom de famille -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('child_last_name') is-invalid @enderror" 
                                   id="child_last_name" name="child_last_name" 
                                   value="{{ old('child_last_name') }}" placeholder="Nom de famille" required>
                            <label for="child_last_name">Nom de famille *</label>
                            @error('child_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-account-outline text-info me-1"></i>
                            Nom de famille de l'enfant
                        </small>
                    </div>

                    <!-- Sexe -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('child_gender') is-invalid @enderror" 
                                    id="child_gender" name="child_gender" required>
                                <option value="">Sélectionner le sexe</option>
                                <option value="M" {{ old('child_gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('child_gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            <label for="child_gender">Sexe *</label>
                            @error('child_gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-gender-male-female text-primary me-1"></i>
                            Sexe de l'enfant selon l'état civil
                        </small>
                    </div>

                    <!-- Date de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                   id="birth_date" name="birth_date" 
                                   value="{{ old('birth_date') }}" required>
                            <label for="birth_date">Date de naissance *</label>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-calendar-outline text-success me-1"></i>
                            Date exacte de naissance de l'enfant
                        </small>
                    </div>

                    <!-- Lieu de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                                   id="birth_place" name="birth_place" 
                                   value="{{ old('birth_place') }}" placeholder="Lieu de naissance" required>
                            <label for="birth_place">Lieu de naissance *</label>
                            @error('birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-map-marker-outline text-warning me-1"></i>
                            Ville ou localité de naissance
                        </small>
                    </div>

                    <!-- Pays de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('birth_country') is-invalid @enderror" 
                                    id="birth_country" name="birth_country" required>
                                <option value="">Sélectionner le pays</option>
                                <option value="SN" {{ old('birth_country') == 'SN' ? 'selected' : '' }}>Sénégal</option>
                                <option value="FR" {{ old('birth_country') == 'FR' ? 'selected' : '' }}>France</option>
                                <!-- Add more countries as needed -->
                            </select>
                            <label for="birth_country">Pays de naissance *</label>
                            @error('birth_country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="mdi mdi-earth text-info me-1"></i>
                            Pays où a eu lieu la naissance
                        </small>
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
                <!-- Père -->
                <h6 class="text-primary mb-3">
                    <i class="mdi mdi-account-tie me-2"></i>Père
                </h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_first_name') is-invalid @enderror" 
                                   id="father_first_name" name="father_first_name" 
                                   value="{{ old('father_first_name') }}" placeholder="Prénom(s) du père">
                            <label for="father_first_name">Prénom(s) du père</label>
                            @error('father_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_last_name') is-invalid @enderror" 
                                   id="father_last_name" name="father_last_name" 
                                   value="{{ old('father_last_name') }}" placeholder="Nom du père">
                            <label for="father_last_name">Nom du père</label>
                            @error('father_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Mère -->
                <h6 class="text-primary mb-3">
                    <i class="mdi mdi-account-heart me-2"></i>Mère
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_first_name') is-invalid @enderror" 
                                   id="mother_first_name" name="mother_first_name" 
                                   value="{{ old('mother_first_name') }}" placeholder="Prénom(s) de la mère" required>
                            <label for="mother_first_name">Prénom(s) de la mère *</label>
                            @error('mother_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_last_name') is-invalid @enderror" 
                                   id="mother_last_name" name="mother_last_name" 
                                   value="{{ old('mother_last_name') }}" placeholder="Nom de la mère" required>
                            <label for="mother_last_name">Nom de la mère *</label>
                            @error('mother_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                    Documents justificatifs
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Certificat médical -->
                    <div class="col-md-6">
                        <label class="form-label">Certificat médical de naissance *</label>
                        <input type="file" class="form-control @error('medical_certificate') is-invalid @enderror" 
                               id="medical_certificate" name="medical_certificate" 
                               accept=".pdf,.jpg,.jpeg,.png" required>
                        @error('medical_certificate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pièces d'identité parents -->
                    <div class="col-md-6">
                        <label class="form-label">Pièces d'identité des parents *</label>
                        <input type="file" class="form-control @error('parents_id') is-invalid @enderror" 
                               id="parents_id" name="parents_id[]" 
                               accept=".pdf,.jpg,.jpeg,.png" multiple required>
                        @error('parents_id')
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
                            <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary">
                                    <i class="mdi mdi-content-save-outline me-2"></i>Sauvegarder brouillon
                                </button>
                                <button type="submit" class="btn btn-primary">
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
            console.log('Auto-saving form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);
});
</script>
@endsection
