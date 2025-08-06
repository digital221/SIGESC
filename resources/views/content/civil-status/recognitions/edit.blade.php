@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Acte de Reconnaissance')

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
                                <h4 class="card-title text-white mb-1">Modifier Acte de Reconnaissance</h4>
                                <p class="card-text mb-0 opacity-75">
                                    #{{ $recognition->reference_number ?? 'REC-2025-001' }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($recognition->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $recognition->status ?? 'Brouillon' }}</span>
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
    <form method="POST" action="{{ route('civil-status.recognitions.update', $recognition->id ?? 1) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                    <!-- Prénom(s) enfant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('child_first_name') is-invalid @enderror" 
                                   id="child_first_name" name="child_first_name" 
                                   value="{{ old('child_first_name', $recognition->child_first_name ?? 'Aminata') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="child_first_name">Prénom(s) de l'enfant *</label>
                            @error('child_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom enfant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('child_last_name') is-invalid @enderror" 
                                   id="child_last_name" name="child_last_name" 
                                   value="{{ old('child_last_name', $recognition->child_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom" required>
                            <label for="child_last_name">Nom de l'enfant *</label>
                            @error('child_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance enfant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('child_birth_date') is-invalid @enderror" 
                                   id="child_birth_date" name="child_birth_date" 
                                   value="{{ old('child_birth_date', $recognition->child_birth_date ?? '2024-03-15') }}" required>
                            <label for="child_birth_date">Date de naissance *</label>
                            @error('child_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance enfant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('child_birth_place') is-invalid @enderror" 
                                   id="child_birth_place" name="child_birth_place" 
                                   value="{{ old('child_birth_place', $recognition->child_birth_place ?? 'Hôpital Aristide Le Dantec, Dakar') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="child_birth_place">Lieu de naissance *</label>
                            @error('child_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Sexe enfant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('child_gender') is-invalid @enderror" 
                                    id="child_gender" name="child_gender" required>
                                <option value="">Sélectionner le sexe</option>
                                <option value="M" {{ old('child_gender', $recognition->child_gender ?? 'F') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('child_gender', $recognition->child_gender ?? 'F') == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            <label for="child_gender">Sexe *</label>
                            @error('child_gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Type de reconnaissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('recognition_type') is-invalid @enderror" 
                                    id="recognition_type" name="recognition_type" required>
                                <option value="">Sélectionner le type</option>
                                <option value="paternelle" {{ old('recognition_type', $recognition->recognition_type ?? 'paternelle') == 'paternelle' ? 'selected' : '' }}>Reconnaissance paternelle</option>
                                <option value="maternelle" {{ old('recognition_type', $recognition->recognition_type ?? 'paternelle') == 'maternelle' ? 'selected' : '' }}>Reconnaissance maternelle</option>
                                <option value="conjointe" {{ old('recognition_type', $recognition->recognition_type ?? 'paternelle') == 'conjointe' ? 'selected' : '' }}>Reconnaissance conjointe</option>
                            </select>
                            <label for="recognition_type">Type de reconnaissance *</label>
                            @error('recognition_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Informations du parent reconnaissant -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-heart me-2"></i>
                    Informations du parent reconnaissant
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('parent_first_name') is-invalid @enderror" 
                                   id="parent_first_name" name="parent_first_name" 
                                   value="{{ old('parent_first_name', $recognition->parent_first_name ?? 'Mamadou') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="parent_first_name">Prénom(s) du parent *</label>
                            @error('parent_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('parent_last_name') is-invalid @enderror" 
                                   id="parent_last_name" name="parent_last_name" 
                                   value="{{ old('parent_last_name', $recognition->parent_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom" required>
                            <label for="parent_last_name">Nom du parent *</label>
                            @error('parent_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('parent_birth_date') is-invalid @enderror" 
                                   id="parent_birth_date" name="parent_birth_date" 
                                   value="{{ old('parent_birth_date', $recognition->parent_birth_date ?? '1985-08-10') }}" required>
                            <label for="parent_birth_date">Date de naissance *</label>
                            @error('parent_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('parent_birth_place') is-invalid @enderror" 
                                   id="parent_birth_place" name="parent_birth_place" 
                                   value="{{ old('parent_birth_place', $recognition->parent_birth_place ?? 'Thiès, Sénégal') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="parent_birth_place">Lieu de naissance *</label>
                            @error('parent_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Profession parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('parent_profession') is-invalid @enderror" 
                                   id="parent_profession" name="parent_profession" 
                                   value="{{ old('parent_profession', $recognition->parent_profession ?? 'Commerçant') }}" 
                                   placeholder="Profession">
                            <label for="parent_profession">Profession</label>
                            @error('parent_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('parent_nationality') is-invalid @enderror" 
                                    id="parent_nationality" name="parent_nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('parent_nationality', $recognition->parent_nationality ?? 'sénégalaise') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('parent_nationality', $recognition->parent_nationality ?? 'sénégalaise') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="autre" {{ old('parent_nationality', $recognition->parent_nationality ?? 'sénégalaise') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="parent_nationality">Nationalité *</label>
                            @error('parent_nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Téléphone parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="tel" class="form-control @error('parent_phone') is-invalid @enderror" 
                                   id="parent_phone" name="parent_phone" 
                                   value="{{ old('parent_phone', $recognition->parent_phone ?? '+221 77 987 65 43') }}" 
                                   placeholder="Téléphone">
                            <label for="parent_phone">Téléphone</label>
                            @error('parent_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Adresse parent -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('parent_address') is-invalid @enderror" 
                                   id="parent_address" name="parent_address" 
                                   value="{{ old('parent_address', $recognition->parent_address ?? 'Médina, Dakar') }}" 
                                   placeholder="Adresse">
                            <label for="parent_address">Adresse</label>
                            @error('parent_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Informations de la mère (si reconnaissance paternelle) -->
        <div class="card mb-4" id="mother-section" style="display: none;">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-heart-outline me-2"></i>
                    Informations de la mère
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_first_name') is-invalid @enderror" 
                                   id="mother_first_name" name="mother_first_name" 
                                   value="{{ old('mother_first_name', $recognition->mother_first_name ?? 'Aïssatou') }}" 
                                   placeholder="Prénom(s)">
                            <label for="mother_first_name">Prénom(s) de la mère</label>
                            @error('mother_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_last_name') is-invalid @enderror" 
                                   id="mother_last_name" name="mother_last_name" 
                                   value="{{ old('mother_last_name', $recognition->mother_last_name ?? 'FALL') }}" 
                                   placeholder="Nom">
                            <label for="mother_last_name">Nom de la mère</label>
                            @error('mother_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('mother_birth_date') is-invalid @enderror" 
                                   id="mother_birth_date" name="mother_birth_date" 
                                   value="{{ old('mother_birth_date', $recognition->mother_birth_date ?? '1992-12-25') }}">
                            <label for="mother_birth_date">Date de naissance</label>
                            @error('mother_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_birth_place') is-invalid @enderror" 
                                   id="mother_birth_place" name="mother_birth_place" 
                                   value="{{ old('mother_birth_place', $recognition->mother_birth_place ?? 'Saint-Louis, Sénégal') }}" 
                                   placeholder="Lieu de naissance">
                            <label for="mother_birth_place">Lieu de naissance</label>
                            @error('mother_birth_place')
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
                                <a href="{{ route('civil-status.recognitions.show', $recognition->id ?? 1) }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-2"></i>Retour aux détails
                                </a>
                                <a href="{{ route('civil-status.recognitions.index') }}" class="btn btn-outline-info">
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

    // Show/hide mother section based on recognition type
    const recognitionTypeSelect = document.getElementById('recognition_type');
    const motherSection = document.getElementById('mother-section');
    
    function toggleMotherSection() {
        const selectedType = recognitionTypeSelect.value;
        if (selectedType === 'paternelle' || selectedType === 'conjointe') {
            motherSection.style.display = 'block';
        } else {
            motherSection.style.display = 'none';
        }
    }
    
    // Initial check
    toggleMotherSection();
    
    // Listen for changes
    recognitionTypeSelect.addEventListener('change', toggleMotherSection);

    // Auto-save functionality
    const form = document.querySelector('form');
    let autoSaveTimer;
    
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            console.log('Auto-saving recognition form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);
});
</script>
@endsection
