@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouveau Citoyen')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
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
    .form-floating > .country-select ~ label {
        opacity: 0.65;
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
    }

    .form-floating > .country-select:focus ~ label,
    .form-floating > .country-select:not(:placeholder-shown) ~ label,
    .form-floating > .select2-container ~ label {
        opacity: 0.65;
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
    }

    /* Ensure Select2 dropdown has proper z-index */
    .select2-dropdown {
        z-index: 9999;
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
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-account-plus mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Nouveau Citoyen Sénégalais</h4>
                                <p class="text-muted mb-0">Enregistrement d'un nouveau citoyen dans le système consulaire
                                </p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('citizens.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if(!empty($suggestions))
                <!-- Alerte suggestions de données -->
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-start">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-lightbulb-on mdi-20px"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="alert-heading mb-1">
                                <i class="mdi mdi-auto-fix me-1"></i>Données suggérées détectées
                            </h6>
                            <p class="mb-2">Les champs suivants ont été automatiquement pré-remplis à partir de votre recherche
                                :</p>
                            <ul class="mb-2">
                                @if(!empty($suggestions['suggested_first_name']) || !empty($suggestions['suggested_last_name']))
                                    <li><strong>Nom :</strong> {{ $suggestions['suggested_first_name'] ?? '' }}
                                        {{ $suggestions['suggested_last_name'] ?? '' }}</li>
                                @endif
                                @if(!empty($suggestions['suggested_phone']))
                                    <li><strong>Téléphone :</strong> {{ $suggestions['suggested_phone'] }}</li>
                                @endif
                                @if(!empty($suggestions['suggested_email']))
                                    <li><strong>Email :</strong> {{ $suggestions['suggested_email'] }}</li>
                                @endif
                            </ul>
                            <small class="text-muted">Vous pouvez modifier ces informations si nécessaire.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Alerte documents obligatoires -->
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h6 class="alert-heading">
                    <i class="mdi mdi-alert-circle-outline me-2"></i>Documents obligatoires
                </h6>
                <p class="mb-0">
                    <strong>⚠️ ATTENTION :</strong> La <strong>photo du citoyen</strong> et le <strong>scan du
                        passeport</strong> sont désormais <strong>OBLIGATOIRES</strong> pour l'enregistrement.
                    Assurez-vous d'avoir ces documents avant de commencer la saisie.
                </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('citizens.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Informations personnelles -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-outline me-2"></i>
                            Informations personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Photo Upload -->
                            <div class="col-12">
                                <div class="card border border-primary">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-4">
                                            <div class="position-relative d-inline-block">
                                                <img id="photo-preview" src="{{ asset('assets/img/avatars/1.png') }}"
                                                    alt="Photo du citoyen"
                                                    class="rounded-circle border border-3 border-white shadow"
                                                    style="width: 120px; height: 120px; object-fit: cover;">
                                                <div class="position-absolute bottom-0 end-0">
                                                    <span class="badge bg-primary rounded-pill p-2">
                                                        <i class="mdi mdi-camera mdi-16px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <h5 class="mb-2 text-primary">Photo du citoyen *</h5>
                                        <p class="text-muted mb-3">Téléchargez une photo récente d'identité <span
                                                class="text-danger fw-bold">(OBLIGATOIRE)</span><br>
                                            <small class="text-muted">(Formats acceptés: JPG, PNG - Taille max: 2MB)</small>
                                        </p>

                                        <input type="file" id="photo" name="photo"
                                            class="form-control @error('photo') is-invalid @enderror" accept="image/*"
                                            style="display: none;">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button type="button" class="btn btn-primary"
                                                onclick="document.getElementById('photo').click()">
                                                <i class="mdi mdi-folder-image me-2"></i>Choisir fichier
                                            </button>
                                            <button type="button" class="btn btn-success" id="cameraBtn">
                                                <i class="mdi mdi-camera me-2"></i>Prendre photo
                                            </button>
                                        </div>
                                        @error('photo')
                                            <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="first_name" name="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror" placeholder="Prénom"
                                        value="{{ old('first_name', $suggestions['suggested_first_name'] ?? '') }}"
                                        required>
                                    <label for="first_name">Prénom *</label>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="last_name" name="last_name"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        placeholder="Nom de famille"
                                        value="{{ old('last_name', $suggestions['suggested_last_name'] ?? '') }}" required>
                                    <label for="last_name">Nom de famille *</label>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" id="date_of_birth" name="date_of_birth"
                                        class="form-control @error('date_of_birth') is-invalid @enderror"
                                        value="{{ old('date_of_birth') }}" required>
                                    <label for="date_of_birth">Date de naissance *</label>
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="place_of_birth" name="place_of_birth"
                                        class="form-control @error('place_of_birth') is-invalid @enderror"
                                        placeholder="Lieu de naissance" value="{{ old('place_of_birth') }}" required>
                                    <label for="place_of_birth">Lieu de naissance *</label>
                                    @error('place_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="gender" name="gender"
                                        class="form-select @error('gender') is-invalid @enderror" required>
                                        <option value="">Sélectionner le genre</option>
                                        <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                                        <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                                    </select>
                                    <label for="gender">Genre *</label>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="blood_group" name="blood_group"
                                        class="form-select @error('blood_group') is-invalid @enderror">
                                        <option value="">Sélectionner le groupe sanguin</option>
                                        <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                        <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                        <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                        <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                        <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                        <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                        <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                        <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                    </select>
                                    <label for="blood_group">Groupe sanguin</label>
                                    @error('blood_group')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="consulate_info" name="consulate_info" class="form-control"
                                        value="{{ \App\Services\ConsulateConfigService::getName() }} - {{ \App\Services\ConsulateConfigService::get('city') }}, {{ \App\Services\ConsulateConfigService::get('country') }}"
                                        readonly>
                                    <label for="consulate_info">Consulat de rattachement</label>
                                    <input type="hidden" name="consulate_id"
                                        value="{{ \App\Services\ConsulateConfigService::get('id', 1) }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Adresse email"
                                        value="{{ old('email', $suggestions['suggested_email'] ?? '') }}">
                                    <label for="email">Adresse email</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="tel" id="phone" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="Numéro de téléphone"
                                        value="{{ old('phone', $suggestions['suggested_phone'] ?? '') }}">
                                    <label for="phone">Numéro de téléphone</label>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="profession" name="profession"
                                        class="form-control @error('profession') is-invalid @enderror"
                                        placeholder="Profession ou activité" value="{{ old('profession') }}">
                                    <label for="profession">Profession ou activité</label>
                                    @error('profession')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Informations familiales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-group me-2"></i>
                            Informations familiales
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="father_name" name="father_name"
                                        class="form-control @error('father_name') is-invalid @enderror"
                                        placeholder="Nom complet du père" value="{{ old('father_name') }}">
                                    <label for="father_name">Nom complet du père</label>
                                    @error('father_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="mother_name" name="mother_name"
                                        class="form-control @error('mother_name') is-invalid @enderror"
                                        placeholder="Nom complet de la mère" value="{{ old('mother_name') }}">
                                    <label for="mother_name">Nom complet de la mère</label>
                                    @error('mother_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="marital_status" name="marital_status"
                                        class="form-select @error('marital_status') is-invalid @enderror">
                                        <option value="">Sélectionner le statut matrimonial</option>
                                        <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>
                                            Célibataire</option>
                                        <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>
                                            Marié(e)</option>
                                        <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>
                                            Divorcé(e)</option>
                                        <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>
                                            Veuf/Veuve</option>
                                    </select>
                                    <label for="marital_status">Statut matrimonial</label>
                                    @error('marital_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                                        class="form-control @error('emergency_contact_name') is-invalid @enderror"
                                        placeholder="Nom du contact d'urgence" value="{{ old('emergency_contact_name') }}">
                                    <label for="emergency_contact_name">Contact d'urgence (nom)</label>
                                    @error('emergency_contact_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone"
                                        class="form-control @error('emergency_contact_phone') is-invalid @enderror"
                                        placeholder="Téléphone du contact d'urgence"
                                        value="{{ old('emergency_contact_phone') }}">
                                    <label for="emergency_contact_phone">Contact d'urgence (téléphone)</label>
                                    @error('emergency_contact_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Documents d'identité -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-passport me-2"></i>
                            Documents d'identité
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Passport Information -->
                            <div class="col-12">
                                <div class="card border border-info">
                                    <div class="card-header bg-label-info">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-passport me-2"></i>
                                            Informations du passeport (obligatoire)
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="passport_number" name="passport_number"
                                                        class="form-control @error('passport_number') is-invalid @enderror"
                                                        placeholder="Numéro de passeport"
                                                        value="{{ old('passport_number') }}" required>
                                                    <label for="passport_number">Numéro de passeport *</label>
                                                    @error('passport_number')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="passport_issue_place" name="passport_issue_place"
                                                        class="form-control @error('passport_issue_place') is-invalid @enderror"
                                                        placeholder="Lieu de délivrance"
                                                        value="{{ old('passport_issue_place') }}">
                                                    <label for="passport_issue_place">Lieu de délivrance</label>
                                                    @error('passport_issue_place')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="date" id="passport_issue_date" name="passport_issue_date"
                                                        class="form-control @error('passport_issue_date') is-invalid @enderror"
                                                        value="{{ old('passport_issue_date') }}">
                                                    <label for="passport_issue_date">Date de délivrance</label>
                                                    @error('passport_issue_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="date" id="passport_expiry" name="passport_expiry"
                                                        class="form-control @error('passport_expiry') is-invalid @enderror"
                                                        value="{{ old('passport_expiry') }}" required>
                                                    <label for="passport_expiry">Date d'expiration *</label>
                                                    @error('passport_expiry')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <x-document-scanner inputId="passport_scan" inputName="passport_scan"
                                                    title="Scan du passeport"
                                                    description="Téléchargez ou scannez une copie du passeport"
                                                    acceptedFormats=".pdf,.jpg,.jpeg,.png" maxSize="5MB" :required="true" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- National ID Information -->
                            <div class="col-12">
                                <div class="card border border-success">
                                    <div class="card-header bg-label-success">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-card-account-details me-2"></i>
                                            Carte d'identité nationale (optionnel)
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="national_id" name="national_id"
                                                        class="form-control @error('national_id') is-invalid @enderror"
                                                        placeholder="Numéro CNI" value="{{ old('national_id') }}">
                                                    <label for="national_id">Numéro CNI</label>
                                                    @error('national_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="citizen_code" name="citizen_code"
                                                        class="form-control @error('citizen_code') is-invalid @enderror"
                                                        placeholder="Code citoyen (auto-généré)"
                                                        value="{{ old('citizen_code') }}" readonly>
                                                    <label for="citizen_code">Code citoyen (auto-généré)</label>
                                                    @error('citizen_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Adresse de résidence -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-map-marker me-2"></i>
                            Adresse de résidence
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="address" name="address"
                                        class="form-control @error('address') is-invalid @enderror"
                                        placeholder="Adresse complète" style="height: 100px;"
                                        required>{{ old('address') }}</textarea>
                                    <label for="address">Adresse complète *</label>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="city" name="city"
                                        class="form-control @error('city') is-invalid @enderror" placeholder="Ville"
                                        value="{{ old('city') }}" required>
                                    <label for="city">Ville *</label>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <x-country-select name="country" label="Pays de résidence" :required="true"
                                    placeholder="Sélectionner le pays de résidence" :value="old('country')" />
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="postal_code" name="postal_code"
                                        class="form-control @error('postal_code') is-invalid @enderror"
                                        placeholder="Code postal" value="{{ old('postal_code') }}">
                                    <label for="postal_code">Code postal</label>
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="notes" name="notes"
                                        class="form-control @error('notes') is-invalid @enderror"
                                        placeholder="Notes ou observations"
                                        style="height: 80px;">{{ old('notes') }}</textarea>
                                    <label for="notes">Notes ou observations (optionnel)</label>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Section -->
        <div class="card">
            <div class="card-body">
                <div class="alert alert-warning">
                    <h6 class="alert-heading">
                        <i class="mdi mdi-information-outline me-2"></i>Important
                    </h6>
                    <p class="mb-0">
                        En soumettant ce formulaire, vous certifiez que toutes les informations fournies sont
                        exactes et complètes.
                        Le dossier sera transmis aux services consulaires pour validation et traitement.
                    </p>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        <strong>Je certifie que toutes les informations fournies sont exactes et complètes.</strong>
                    </label>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('citizens.index') }}" class="btn btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="mdi mdi-check me-1"></i>Enregistrer le citoyen
                    </button>
                </div>
            </div>
        </div>
        </form>
    </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Photo preview with validation
                document.getElementById('photo').addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    const preview = document.getElementById('photo-preview');

                    if (file) {
                        // Validate file type
                        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                        if (!validTypes.includes(file.type)) {
                            alert('Veuillez sélectionner un fichier image valide (JPG, PNG)');
                            this.value = '';
                            return;
                        }

                        // Validate file size (2MB max)
                        if (file.size > 2 * 1024 * 1024) {
                            alert('La taille du fichier ne doit pas dépasser 2MB');
                            this.value = '';
                            return;
                        }

                        // Show preview
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            preview.src = e.target.result;
                            preview.style.border = '3px solid #28a745';
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // Reset to default image
                        preview.src = "{{ asset('assets/img/avatars/1.png') }}";
                        preview.style.border = '3px solid white';
                    }
                });

                // Camera functionality for photo
                document.getElementById('cameraBtn').addEventListener('click', function () {
                    // Vérifier si nous sommes sur HTTP et pas localhost
                    const isInsecureOrigin = window.location.protocol === 'http:' && 
                                            window.location.hostname !== 'localhost' && 
                                            window.location.hostname !== '127.0.0.1';
                    
                    if (isInsecureOrigin) {
                        // Afficher un message d'erreur convivial avec des alternatives
                        Swal.fire({
                            title: 'Accès à la caméra impossible',
                            html: `
                                <p>Votre navigateur ne peut pas accéder à la caméra car l'application est chargée via HTTP.</p>
                                <p>Alternatives :</p>
                                <ul class="text-start">
                                    <li>Utilisez le bouton "Choisir fichier" pour télécharger une photo existante</li>
                                    <li>Accédez à l'application via <code>https://</code> ou <code>localhost</code></li>
                                    <li>Prenez une photo avec votre appareil photo et téléchargez-la</li>
                                </ul>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Compris'
                        });
                    } else if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                        // Create camera modal
                        const modal = document.createElement('div');
                        modal.className = 'modal fade';
                        modal.setAttribute('tabindex', '-1');
                        modal.setAttribute('aria-labelledby', 'cameraModalLabel');
                        modal.setAttribute('aria-modal', 'true');
                        modal.setAttribute('role', 'dialog');
                        modal.innerHTML = `
                                                                                                <div class="modal-dialog modal-lg">
                                                                                                    <div class="modal-content">
                                                                                                        <div class="modal-header">
                                                                                                            <h5 class="modal-title" id="cameraModalLabel">Prendre une photo</h5>
                                                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                                                                        </div>
                                                                                                        <div class="modal-body text-center">
                                                                                                            <video id="camera-video" width="100%" height="300" autoplay></video>
                                                                                                            <canvas id="camera-canvas" style="display: none;"></canvas>
                                                                                                            <div class="mt-3">
                                                                                                                <button type="button" class="btn btn-success" id="capture-btn">
                                                                                                                    <i class="mdi mdi-camera me-2"></i>Capturer
                                                                                                                </button>
                                                                                                                <button type="button" class="btn btn-secondary" id="retake-btn" style="display: none;">
                                                                                                                    <i class="mdi mdi-refresh me-2"></i>Reprendre
                                                                                                                </button>
                                                                                                                <button type="button" class="btn btn-primary" id="use-photo-btn" style="display: none;">
                                                                                                                    <i class="mdi mdi-check me-2"></i>Utiliser cette photo
                                                                                                                </button>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            `;
                        document.body.appendChild(modal);

                        const modalInstance = new bootstrap.Modal(modal, {
                            backdrop: 'static',
                            keyboard: true
                        });

                        // Prevent aria-hidden issues
                        modal.addEventListener('shown.bs.modal', function () {
                            this.removeAttribute('aria-hidden');
                            // Ensure no aria-hidden on modal content
                            this.querySelector('.modal-content').removeAttribute('aria-hidden');
                        });

                        // Remove aria-hidden when modal is opening
                        modal.addEventListener('show.bs.modal', function () {
                            this.removeAttribute('aria-hidden');
                        });

                        modalInstance.show();

                        // Start camera
                        navigator.mediaDevices.getUserMedia({ video: true })
                            .then(function (stream) {
                                const video = modal.querySelector('#camera-video');
                                video.srcObject = stream;

                                // Capture photo
                                modal.querySelector('#capture-btn').addEventListener('click', function () {
                                    // Ensure modal accessibility
                                    this.removeAttribute('aria-hidden');
                                    modal.removeAttribute('aria-hidden');

                                    const canvas = modal.querySelector('#camera-canvas');
                                    const context = canvas.getContext('2d');
                                    canvas.width = video.videoWidth;
                                    canvas.height = video.videoHeight;
                                    context.drawImage(video, 0, 0);

                                    video.style.display = 'none';
                                    canvas.style.display = 'block';
                                    this.style.display = 'none';
                                    modal.querySelector('#retake-btn').style.display = 'inline-block';
                                    modal.querySelector('#use-photo-btn').style.display = 'inline-block';
                                });

                                // Retake photo
                                modal.querySelector('#retake-btn').addEventListener('click', function () {
                                    // Ensure modal accessibility
                                    this.removeAttribute('aria-hidden');
                                    modal.removeAttribute('aria-hidden');

                                    const video = modal.querySelector('#camera-video');
                                    const canvas = modal.querySelector('#camera-canvas');
                                    video.style.display = 'block';
                                    canvas.style.display = 'none';
                                    modal.querySelector('#capture-btn').style.display = 'inline-block';
                                    this.style.display = 'none';
                                    modal.querySelector('#use-photo-btn').style.display = 'none';
                                });

                                // Use photo
                                modal.querySelector('#use-photo-btn').addEventListener('click', function () {
                                    // Ensure this button doesn't have aria-hidden when focused
                                    this.removeAttribute('aria-hidden');
                                    modal.removeAttribute('aria-hidden');

                                    const canvas = modal.querySelector('#camera-canvas');
                                    canvas.toBlob(function (blob) {
                                        const file = new File([blob], 'camera-photo.jpg', { type: 'image/jpeg' });
                                        const dataTransfer = new DataTransfer();
                                        dataTransfer.items.add(file);
                                        document.getElementById('photo').files = dataTransfer.files;

                                        // Update preview
                                        const preview = document.getElementById('photo-preview');
                                        preview.src = canvas.toDataURL();
                                        preview.style.border = '3px solid #28a745';

                                        // Stop camera and close modal
                                        stream.getTracks().forEach(track => track.stop());
                                        modalInstance.hide();
                                    }, 'image/jpeg', 0.8);
                                });

                                // Continuous monitoring to prevent aria-hidden issues
                                const ariaMonitor = setInterval(() => {
                                    if (modal.style.display === 'block' || modal.classList.contains('show')) {
                                        if (modal.getAttribute('aria-hidden') === 'true') {
                                            modal.removeAttribute('aria-hidden');
                                            console.log('🔧 Removed aria-hidden from visible camera modal');
                                        }
                                    }
                                }, 50);

                                // Clean up when modal is closed
                                modal.addEventListener('hidden.bs.modal', function () {
                                    clearInterval(ariaMonitor);
                                    stream.getTracks().forEach(track => track.stop());
                                    document.body.removeChild(modal);
                                });
                            })
                            .catch(function (err) {
                                console.error('Erreur d\'accès à la caméra:', err);
                                alert('Impossible d\'accéder à la caméra. Veuillez vérifier les permissions.');
                                modalInstance.hide();
                            });
                    } else {
                        alert('Votre navigateur ne supporte pas l\'accès à la caméra.');
                    }
                });

                // Note: Passport scan handling is now managed by the document-scanner component

                // Auto-generate citizen code
                function generateCitizenCode() {
                    const firstName = document.getElementById('first_name').value.trim();
                    const lastName = document.getElementById('last_name').value.trim();
                    const consulateInfo = document.getElementById('consulate_info').value;

                    if (firstName && lastName) {
                        const consulateCode = consulateInfo.substring(0, 3).toUpperCase();
                        const code = 'SN' + consulateCode +
                            firstName.substring(0, 2).toUpperCase() +
                            lastName.substring(0, 2).toUpperCase() +
                            Math.random().toString(36).substring(2, 6).toUpperCase();
                        document.getElementById('citizen_code').value = code;
                    }
                }

                // Bind events for code generation
                ['first_name', 'last_name'].forEach(id => {
                    document.getElementById(id).addEventListener('change', generateCitizenCode);
                });

                // Initialize Select2
                $('.select2').select2({
                    placeholder: 'Sélectionner...',
                    allowClear: true
                });

                // Note: Country select initialization is handled by the country-select component

                // Global protection against aria-hidden on focused elements
                document.addEventListener('focusin', function (e) {
                    const focusedElement = e.target;
                    let currentElement = focusedElement;

                    // Check if any ancestor has aria-hidden="true"
                    while (currentElement && currentElement !== document.body) {
                        if (currentElement.getAttribute('aria-hidden') === 'true') {
                            currentElement.removeAttribute('aria-hidden');
                            console.log('🔧 Removed aria-hidden from ancestor of focused element:', currentElement);
                        }
                        currentElement = currentElement.parentElement;
                    }
                });

                // Specific protection for Bootstrap modals
                $(document).on('shown.bs.modal', '.modal', function () {
                    const modal = this;
                    modal.removeAttribute('aria-hidden');

                    // Monitor for any attempts to add aria-hidden back
                    const modalObserver = new MutationObserver(function (mutations) {
                        mutations.forEach(function (mutation) {
                            if (mutation.type === 'attributes' && mutation.attributeName === 'aria-hidden') {
                                if (modal.getAttribute('aria-hidden') === 'true' &&
                                    (modal.style.display === 'block' || modal.classList.contains('show'))) {
                                    modal.removeAttribute('aria-hidden');
                                    console.log('🔧 Prevented aria-hidden on visible modal');
                                }
                            }
                        });
                    });

                    modalObserver.observe(modal, { attributes: true, attributeFilter: ['aria-hidden'] });

                    // Clean up observer when modal is hidden
                    $(modal).one('hidden.bs.modal', function () {
                        modalObserver.disconnect();
                    });
                });

                // Set max date for birth date to today
                const birthDateInput = document.getElementById('date_of_birth');
                if (birthDateInput) {
                    birthDateInput.max = new Date().toISOString().split('T')[0];
                }

                // Form submission
                document.querySelector('form').addEventListener('submit', function (e) {
                    const termsChecked = document.getElementById('terms').checked;
                    if (!termsChecked) {
                        e.preventDefault();
                        alert('Veuillez accepter les conditions avant de soumettre.');
                        return false;
                    }

                    // Check if photo is uploaded
                    const photoInput = document.getElementById('photo');
                    if (!photoInput.files || photoInput.files.length === 0) {
                        e.preventDefault();
                        alert('⚠️ La photo du citoyen est OBLIGATOIRE. Veuillez télécharger une photo avant de continuer.');
                        photoInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return false;
                    }

                    // Check if passport scan is uploaded
                    const passportScanInput = document.getElementById('passport_scan');
                    if (!passportScanInput.files || passportScanInput.files.length === 0) {
                        e.preventDefault();
                        alert('⚠️ Le scan du passeport est OBLIGATOIRE. Veuillez télécharger le document avant de continuer.');
                        passportScanInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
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
