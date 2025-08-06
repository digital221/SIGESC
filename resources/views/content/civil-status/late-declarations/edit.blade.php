@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Déclaration Tardive')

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
                                <h4 class="card-title text-white mb-1">Modifier Déclaration Tardive</h4>
                                <p class="card-text mb-0 opacity-75">
                                    #{{ $lateDeclaration->reference_number ?? 'DT-2025-001' }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($lateDeclaration->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $lateDeclaration->status ?? 'Brouillon' }}</span>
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

    <!-- Warning for late declaration -->
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <h6 class="alert-heading">
            <i class="mdi mdi-alert-outline me-2"></i>Déclaration tardive
        </h6>
        <p class="mb-0">
            <strong>⚠️ ATTENTION :</strong> Cette déclaration concerne une naissance survenue il y a plus de 30 jours. 
            Des justifications supplémentaires sont obligatoires.
        </p>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('civil-status.late-declarations.update', $lateDeclaration->id ?? 1) }}" enctype="multipart/form-data">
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
                                   value="{{ old('child_first_name', $lateDeclaration->child_first_name ?? 'Ousmane') }}" 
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
                                   value="{{ old('child_last_name', $lateDeclaration->child_last_name ?? 'NDIAYE') }}" 
                                   placeholder="Nom" required>
                            <label for="child_last_name">Nom de l'enfant *</label>
                            @error('child_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                   id="birth_date" name="birth_date" 
                                   value="{{ old('birth_date', $lateDeclaration->birth_date ?? '2024-11-10') }}" required>
                            <label for="birth_date">Date de naissance *</label>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                                   id="birth_place" name="birth_place" 
                                   value="{{ old('birth_place', $lateDeclaration->birth_place ?? 'Domicile familial, Pikine') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="birth_place">Lieu de naissance *</label>
                            @error('birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Sexe -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('gender') is-invalid @enderror" 
                                    id="gender" name="gender" required>
                                <option value="">Sélectionner le sexe</option>
                                <option value="M" {{ old('gender', $lateDeclaration->gender ?? 'M') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('gender', $lateDeclaration->gender ?? 'M') == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            <label for="gender">Sexe *</label>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Poids à la naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" step="0.1" class="form-control @error('birth_weight') is-invalid @enderror" 
                                   id="birth_weight" name="birth_weight" 
                                   value="{{ old('birth_weight', $lateDeclaration->birth_weight ?? '3.2') }}" 
                                   placeholder="Poids en kg">
                            <label for="birth_weight">Poids à la naissance (kg)</label>
                            @error('birth_weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Motif de la déclaration tardive -->
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control @error('late_reason') is-invalid @enderror" 
                                      id="late_reason" name="late_reason" 
                                      placeholder="Motif du retard" style="height: 100px" required>{{ old('late_reason', $lateDeclaration->late_reason ?? 'Accouchement à domicile non assisté, méconnaissance des délais légaux') }}</textarea>
                            <label for="late_reason">Motif de la déclaration tardive *</label>
                            @error('late_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Informations du père -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-tie me-2"></i>
                    Informations du père
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Nom complet père -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                   id="father_name" name="father_name" 
                                   value="{{ old('father_name', $lateDeclaration->father_name ?? 'Ibrahima NDIAYE') }}" 
                                   placeholder="Nom complet" required>
                            <label for="father_name">Nom complet du père *</label>
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance père -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('father_birth_date') is-invalid @enderror" 
                                   id="father_birth_date" name="father_birth_date" 
                                   value="{{ old('father_birth_date', $lateDeclaration->father_birth_date ?? '1980-03-05') }}" required>
                            <label for="father_birth_date">Date de naissance *</label>
                            @error('father_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance père -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_birth_place') is-invalid @enderror" 
                                   id="father_birth_place" name="father_birth_place" 
                                   value="{{ old('father_birth_place', $lateDeclaration->father_birth_place ?? 'Kaolack, Sénégal') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="father_birth_place">Lieu de naissance *</label>
                            @error('father_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Profession père -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_profession') is-invalid @enderror" 
                                   id="father_profession" name="father_profession" 
                                   value="{{ old('father_profession', $lateDeclaration->father_profession ?? 'Mécanicien') }}" 
                                   placeholder="Profession">
                            <label for="father_profession">Profession</label>
                            @error('father_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité père -->
                    <div class="col-md-12">
                        <div class="form-floating">
                            <select class="form-select @error('father_nationality') is-invalid @enderror" 
                                    id="father_nationality" name="father_nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('father_nationality', $lateDeclaration->father_nationality ?? 'sénégalaise') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('father_nationality', $lateDeclaration->father_nationality ?? 'sénégalaise') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="autre" {{ old('father_nationality', $lateDeclaration->father_nationality ?? 'sénégalaise') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="father_nationality">Nationalité *</label>
                            @error('father_nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Informations de la mère -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-heart me-2"></i>
                    Informations de la mère
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Nom complet mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_name') is-invalid @enderror" 
                                   id="mother_name" name="mother_name" 
                                   value="{{ old('mother_name', $lateDeclaration->mother_name ?? 'Mame Diarra SECK') }}" 
                                   placeholder="Nom complet" required>
                            <label for="mother_name">Nom complet de la mère *</label>
                            @error('mother_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('mother_birth_date') is-invalid @enderror" 
                                   id="mother_birth_date" name="mother_birth_date" 
                                   value="{{ old('mother_birth_date', $lateDeclaration->mother_birth_date ?? '1985-07-18') }}" required>
                            <label for="mother_birth_date">Date de naissance *</label>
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
                                   value="{{ old('mother_birth_place', $lateDeclaration->mother_birth_place ?? 'Rufisque, Sénégal') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="mother_birth_place">Lieu de naissance *</label>
                            @error('mother_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Profession mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_profession') is-invalid @enderror" 
                                   id="mother_profession" name="mother_profession" 
                                   value="{{ old('mother_profession', $lateDeclaration->mother_profession ?? 'Couturière') }}" 
                                   placeholder="Profession">
                            <label for="mother_profession">Profession</label>
                            @error('mother_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité mère -->
                    <div class="col-md-12">
                        <div class="form-floating">
                            <select class="form-select @error('mother_nationality') is-invalid @enderror" 
                                    id="mother_nationality" name="mother_nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('mother_nationality', $lateDeclaration->mother_nationality ?? 'sénégalaise') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('mother_nationality', $lateDeclaration->mother_nationality ?? 'sénégalaise') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="autre" {{ old('mother_nationality', $lateDeclaration->mother_nationality ?? 'sénégalaise') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="mother_nationality">Nationalité *</label>
                            @error('mother_nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Informations du déclarant -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-voice me-2"></i>
                    Informations du déclarant
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Nom complet déclarant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('declarant_name') is-invalid @enderror" 
                                   id="declarant_name" name="declarant_name" 
                                   value="{{ old('declarant_name', $lateDeclaration->declarant_name ?? 'Ibrahima NDIAYE') }}" 
                                   placeholder="Nom complet" required>
                            <label for="declarant_name">Nom complet du déclarant *</label>
                            @error('declarant_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lien avec l'enfant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('declarant_relationship') is-invalid @enderror" 
                                    id="declarant_relationship" name="declarant_relationship" required>
                                <option value="">Sélectionner le lien</option>
                                <option value="père" {{ old('declarant_relationship', $lateDeclaration->declarant_relationship ?? 'père') == 'père' ? 'selected' : '' }}>Père</option>
                                <option value="mère" {{ old('declarant_relationship', $lateDeclaration->declarant_relationship ?? 'père') == 'mère' ? 'selected' : '' }}>Mère</option>
                                <option value="grand-parent" {{ old('declarant_relationship', $lateDeclaration->declarant_relationship ?? 'père') == 'grand-parent' ? 'selected' : '' }}>Grand-parent</option>
                                <option value="tuteur" {{ old('declarant_relationship', $lateDeclaration->declarant_relationship ?? 'père') == 'tuteur' ? 'selected' : '' }}>Tuteur légal</option>
                                <option value="autre" {{ old('declarant_relationship', $lateDeclaration->declarant_relationship ?? 'père') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="declarant_relationship">Lien avec l'enfant *</label>
                            @error('declarant_relationship')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Téléphone déclarant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="tel" class="form-control @error('declarant_phone') is-invalid @enderror" 
                                   id="declarant_phone" name="declarant_phone" 
                                   value="{{ old('declarant_phone', $lateDeclaration->declarant_phone ?? '+221 76 543 21 09') }}" 
                                   placeholder="Téléphone">
                            <label for="declarant_phone">Téléphone du déclarant</label>
                            @error('declarant_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Adresse déclarant -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('declarant_address') is-invalid @enderror" 
                                   id="declarant_address" name="declarant_address" 
                                   value="{{ old('declarant_address', $lateDeclaration->declarant_address ?? 'Pikine, Dakar') }}" 
                                   placeholder="Adresse">
                            <label for="declarant_address">Adresse du déclarant</label>
                            @error('declarant_address')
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
                                <a href="{{ route('civil-status.late-declarations.show', $lateDeclaration->id ?? 1) }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-2"></i>Retour aux détails
                                </a>
                                <a href="{{ route('civil-status.late-declarations.index') }}" class="btn btn-outline-info">
                                    <i class="mdi mdi-format-list-bulleted me-2"></i>Liste des déclarations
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

    // Calculate days since birth
    const birthDateInput = document.getElementById('birth_date');
    
    function calculateDaysSinceBirth() {
        const birthDate = new Date(birthDateInput.value);
        const today = new Date();
        const diffTime = Math.abs(today - birthDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        if (diffDays > 30) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-warning mt-2';
            alertDiv.innerHTML = `<i class="mdi mdi-alert me-2"></i>Déclaration tardive : ${diffDays} jours depuis la naissance`;
            
            // Remove existing alert if any
            const existingAlert = birthDateInput.parentNode.querySelector('.alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            birthDateInput.parentNode.appendChild(alertDiv);
        }
    }
    
    birthDateInput.addEventListener('change', calculateDaysSinceBirth);
    
    // Initial calculation
    if (birthDateInput.value) {
        calculateDaysSinceBirth();
    }

    // Auto-save functionality
    const form = document.querySelector('form');
    let autoSaveTimer;
    
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            console.log('Auto-saving late declaration form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);
});
</script>
@endsection
