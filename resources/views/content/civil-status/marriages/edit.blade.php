@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Acte de Mariage')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-pencil-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Modifier Acte de Mariage</h4>
                                <p class="card-text mb-0 opacity-75">
                                    #{{ $marriage->reference_number ?? 'MAR-2025-001' }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($marriage->status ?? 'draft')
                                @case('draft')
                                    <span class="badge bg-light text-dark fs-6">Brouillon</span>
                                    @break
                                @case('submitted')
                                    <span class="badge bg-info fs-6">Soumis</span>
                                    @break
                                @case('validated')
                                    <span class="badge bg-success fs-6">Validé</span>
                                    @break
                                @case('registered')
                                    <span class="badge bg-primary fs-6">Enregistré</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary fs-6">{{ $marriage->status ?? 'Brouillon' }}</span>
                            @endswitch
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

    <!-- Form -->
    <form method="POST" action="{{ route('civil-status.marriages.update', $marriage->id ?? 1) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                        <div class="form-floating">
                            <input type="date" class="form-control @error('marriage_date') is-invalid @enderror" 
                                   id="marriage_date" name="marriage_date" 
                                   value="{{ old('marriage_date', $marriage->marriage_date ?? '2025-02-14') }}" required>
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
                                   value="{{ old('marriage_place', $marriage->marriage_place ?? 'Mairie de Dakar') }}" 
                                   placeholder="Lieu du mariage" required>
                            <label for="marriage_place">Lieu du mariage *</label>
                            @error('marriage_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Type de mariage -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('marriage_type') is-invalid @enderror" 
                                    id="marriage_type" name="marriage_type" required>
                                <option value="">Sélectionner le type</option>
                                <option value="civil" {{ old('marriage_type', $marriage->marriage_type ?? 'civil') == 'civil' ? 'selected' : '' }}>Civil</option>
                                <option value="religieux" {{ old('marriage_type', $marriage->marriage_type ?? 'civil') == 'religieux' ? 'selected' : '' }}>Religieux</option>
                                <option value="mixte" {{ old('marriage_type', $marriage->marriage_type ?? 'civil') == 'mixte' ? 'selected' : '' }}>Civil et Religieux</option>
                            </select>
                            <label for="marriage_type">Type de mariage *</label>
                            @error('marriage_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Régime matrimonial -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('matrimonial_regime') is-invalid @enderror" 
                                    id="matrimonial_regime" name="matrimonial_regime" required>
                                <option value="">Sélectionner le régime</option>
                                <option value="communaute_biens" {{ old('matrimonial_regime', $marriage->matrimonial_regime ?? 'communaute_biens') == 'communaute_biens' ? 'selected' : '' }}>Communauté de biens</option>
                                <option value="separation_biens" {{ old('matrimonial_regime', $marriage->matrimonial_regime ?? 'communaute_biens') == 'separation_biens' ? 'selected' : '' }}>Séparation de biens</option>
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
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('husband_first_name') is-invalid @enderror" 
                                   id="husband_first_name" name="husband_first_name" 
                                   value="{{ old('husband_first_name', $marriage->husband_first_name ?? 'Amadou') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="husband_first_name">Prénom(s) de l'époux *</label>
                            @error('husband_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('husband_last_name') is-invalid @enderror" 
                                   id="husband_last_name" name="husband_last_name" 
                                   value="{{ old('husband_last_name', $marriage->husband_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom" required>
                            <label for="husband_last_name">Nom de l'époux *</label>
                            @error('husband_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('husband_birth_date') is-invalid @enderror" 
                                   id="husband_birth_date" name="husband_birth_date" 
                                   value="{{ old('husband_birth_date', $marriage->husband_birth_date ?? '1985-05-10') }}" required>
                            <label for="husband_birth_date">Date de naissance *</label>
                            @error('husband_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('husband_profession') is-invalid @enderror" 
                                   id="husband_profession" name="husband_profession" 
                                   value="{{ old('husband_profession', $marriage->husband_profession ?? 'Ingénieur') }}" 
                                   placeholder="Profession">
                            <label for="husband_profession">Profession</label>
                            @error('husband_profession')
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
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('wife_first_name') is-invalid @enderror" 
                                   id="wife_first_name" name="wife_first_name" 
                                   value="{{ old('wife_first_name', $marriage->wife_first_name ?? 'Fatou') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="wife_first_name">Prénom(s) de l'épouse *</label>
                            @error('wife_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('wife_last_name') is-invalid @enderror" 
                                   id="wife_last_name" name="wife_last_name" 
                                   value="{{ old('wife_last_name', $marriage->wife_last_name ?? 'FALL') }}" 
                                   placeholder="Nom" required>
                            <label for="wife_last_name">Nom de l'épouse *</label>
                            @error('wife_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('wife_birth_date') is-invalid @enderror" 
                                   id="wife_birth_date" name="wife_birth_date" 
                                   value="{{ old('wife_birth_date', $marriage->wife_birth_date ?? '1990-08-20') }}" required>
                            <label for="wife_birth_date">Date de naissance *</label>
                            @error('wife_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('wife_profession') is-invalid @enderror" 
                                   id="wife_profession" name="wife_profession" 
                                   value="{{ old('wife_profession', $marriage->wife_profession ?? 'Enseignante') }}" 
                                   placeholder="Profession">
                            <label for="wife_profession">Profession</label>
                            @error('wife_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                            <div class="d-flex gap-2">
                                <a href="{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-2"></i>Retour aux détails
                                </a>
                                <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-info">
                                    <i class="mdi mdi-format-list-bulleted me-2"></i>Liste des actes
                                </a>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary">
                                    <i class="mdi mdi-content-save-outline me-2"></i>Sauvegarder brouillon
                                </button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="mdi mdi-check me-2"></i>Enregistrer les modifications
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
