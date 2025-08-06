@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Acte de Décès')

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
                                <h4 class="card-title text-white mb-1">Modifier Acte de Décès</h4>
                                <p class="card-text mb-0 opacity-75">
                                    #{{ $death->reference_number ?? 'DEC-2025-001' }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($death->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $death->status ?? 'Brouillon' }}</span>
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
    <form method="POST" action="{{ route('civil-status.deaths.update', $death->id ?? 1) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Section 1: Informations du défunt -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-outline me-2"></i>
                    Informations du défunt
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('deceased_first_name') is-invalid @enderror" 
                                   id="deceased_first_name" name="deceased_first_name" 
                                   value="{{ old('deceased_first_name', $death->deceased_first_name ?? 'Amadou') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="deceased_first_name">Prénom(s) du défunt *</label>
                            @error('deceased_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('deceased_last_name') is-invalid @enderror" 
                                   id="deceased_last_name" name="deceased_last_name" 
                                   value="{{ old('deceased_last_name', $death->deceased_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom" required>
                            <label for="deceased_last_name">Nom du défunt *</label>
                            @error('deceased_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                   id="birth_date" name="birth_date" 
                                   value="{{ old('birth_date', $death->birth_date ?? '1950-05-15') }}" required>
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
                                   value="{{ old('birth_place', $death->birth_place ?? 'Dakar, Sénégal') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="birth_place">Lieu de naissance *</label>
                            @error('birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de décès -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('death_date') is-invalid @enderror" 
                                   id="death_date" name="death_date" 
                                   value="{{ old('death_date', $death->death_date ?? '2025-01-20') }}" required>
                            <label for="death_date">Date de décès *</label>
                            @error('death_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de décès -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('death_place') is-invalid @enderror" 
                                   id="death_place" name="death_place" 
                                   value="{{ old('death_place', $death->death_place ?? 'Hôpital Principal de Dakar') }}" 
                                   placeholder="Lieu de décès" required>
                            <label for="death_place">Lieu de décès *</label>
                            @error('death_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Cause du décès -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('death_cause') is-invalid @enderror" 
                                   id="death_cause" name="death_cause" 
                                   value="{{ old('death_cause', $death->death_cause ?? 'Maladie naturelle') }}" 
                                   placeholder="Cause du décès" required>
                            <label for="death_cause">Cause du décès *</label>
                            @error('death_cause')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Profession -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('profession') is-invalid @enderror" 
                                   id="profession" name="profession" 
                                   value="{{ old('profession', $death->profession ?? 'Retraité') }}" 
                                   placeholder="Profession">
                            <label for="profession">Profession</label>
                            @error('profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('nationality') is-invalid @enderror" 
                                    id="nationality" name="nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('nationality', $death->nationality ?? 'sénégalaise') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('nationality', $death->nationality ?? 'sénégalaise') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="autre" {{ old('nationality', $death->nationality ?? 'sénégalaise') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="nationality">Nationalité *</label>
                            @error('nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Situation matrimoniale -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('marital_status') is-invalid @enderror" 
                                    id="marital_status" name="marital_status" required>
                                <option value="">Sélectionner le statut</option>
                                <option value="célibataire" {{ old('marital_status', $death->marital_status ?? 'marié') == 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                <option value="marié" {{ old('marital_status', $death->marital_status ?? 'marié') == 'marié' ? 'selected' : '' }}>Marié(e)</option>
                                <option value="divorcé" {{ old('marital_status', $death->marital_status ?? 'marié') == 'divorcé' ? 'selected' : '' }}>Divorcé(e)</option>
                                <option value="veuf" {{ old('marital_status', $death->marital_status ?? 'marié') == 'veuf' ? 'selected' : '' }}>Veuf/Veuve</option>
                            </select>
                            <label for="marital_status">Situation matrimoniale *</label>
                            @error('marital_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Informations du déclarant -->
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
                                   value="{{ old('declarant_name', $death->declarant_name ?? 'Fatou FALL') }}" 
                                   placeholder="Nom complet" required>
                            <label for="declarant_name">Nom complet du déclarant *</label>
                            @error('declarant_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lien avec le défunt -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('declarant_relationship') is-invalid @enderror" 
                                    id="declarant_relationship" name="declarant_relationship" required>
                                <option value="">Sélectionner le lien</option>
                                <option value="époux" {{ old('declarant_relationship', $death->declarant_relationship ?? 'épouse') == 'époux' ? 'selected' : '' }}>Époux</option>
                                <option value="épouse" {{ old('declarant_relationship', $death->declarant_relationship ?? 'épouse') == 'épouse' ? 'selected' : '' }}>Épouse</option>
                                <option value="fils" {{ old('declarant_relationship', $death->declarant_relationship ?? 'épouse') == 'fils' ? 'selected' : '' }}>Fils</option>
                                <option value="fille" {{ old('declarant_relationship', $death->declarant_relationship ?? 'épouse') == 'fille' ? 'selected' : '' }}>Fille</option>
                                <option value="parent" {{ old('declarant_relationship', $death->declarant_relationship ?? 'épouse') == 'parent' ? 'selected' : '' }}>Parent</option>
                                <option value="autre" {{ old('declarant_relationship', $death->declarant_relationship ?? 'épouse') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="declarant_relationship">Lien avec le défunt *</label>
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
                                   value="{{ old('declarant_phone', $death->declarant_phone ?? '+221 77 123 45 67') }}" 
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
                                   value="{{ old('declarant_address', $death->declarant_address ?? 'Plateau, Dakar') }}" 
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
                                <a href="{{ route('civil-status.deaths.show', $death->id ?? 1) }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-2"></i>Retour aux détails
                                </a>
                                <a href="{{ route('civil-status.deaths.index') }}" class="btn btn-outline-info">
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
            console.log('Auto-saving death form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);
});
</script>
@endsection
