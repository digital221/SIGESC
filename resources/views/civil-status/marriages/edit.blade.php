@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier la Déclaration de Mariage')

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
                                <div class="avatar-initial bg-label-danger rounded-circle">
                                    <i class="mdi mdi-heart-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Modifier la Déclaration de Mariage</h4>
                                <p class="text-muted mb-0">{{ $marriage->reference_number ?? 'MAR-2025-AMB-0001' }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour aux détails
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('civil-status.marriages.update', $marriage->id ?? 1) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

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
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('marriage_date') is-invalid @enderror" 
                                           id="marriage_date" name="marriage_date" 
                                           value="{{ old('marriage_date', $marriage->marriage_date ?? '2024-12-15') }}" 
                                           max="{{ date('Y-m-d') }}" required>
                                    <label for="marriage_date">Date du mariage *</label>
                                    @error('marriage_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('marriage_place') is-invalid @enderror" 
                                           id="marriage_place" name="marriage_place" 
                                           value="{{ old('marriage_place', $marriage->marriage_place ?? 'Paris, France') }}" 
                                           placeholder="Lieu du mariage" required>
                                    <label for="marriage_place">Lieu du mariage *</label>
                                    @error('marriage_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('ceremony_type') is-invalid @enderror" 
                                            id="ceremony_type" name="ceremony_type" required>
                                        <option value="">Sélectionner le type</option>
                                        <option value="civil" {{ old('ceremony_type', $marriage->ceremony_type ?? 'civil') == 'civil' ? 'selected' : '' }}>Civil</option>
                                        <option value="religious" {{ old('ceremony_type', $marriage->ceremony_type ?? 'civil') == 'religious' ? 'selected' : '' }}>Religieux</option>
                                        <option value="both" {{ old('ceremony_type', $marriage->ceremony_type ?? 'civil') == 'both' ? 'selected' : '' }}>Civil et religieux</option>
                                    </select>
                                    <label for="ceremony_type">Type de cérémonie *</label>
                                    @error('ceremony_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('matrimonial_regime') is-invalid @enderror" 
                                            id="matrimonial_regime" name="matrimonial_regime">
                                        <option value="">Sélectionner le régime</option>
                                        <option value="community" {{ old('matrimonial_regime', $marriage->matrimonial_regime ?? 'community') == 'community' ? 'selected' : '' }}>Communauté</option>
                                        <option value="separation" {{ old('matrimonial_regime', $marriage->matrimonial_regime ?? 'community') == 'separation' ? 'selected' : '' }}>Séparation</option>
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

                <!-- Section 2: Époux -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-outline me-2"></i>
                            Informations de l'époux
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_first_name') is-invalid @enderror" 
                                           id="husband_first_name" name="husband_first_name" 
                                           value="{{ old('husband_first_name', $marriage->husband_first_name ?? 'Jean') }}" required>
                                    <label for="husband_first_name">Prénom *</label>
                                    @error('husband_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_last_name') is-invalid @enderror" 
                                           id="husband_last_name" name="husband_last_name" 
                                           value="{{ old('husband_last_name', $marriage->husband_last_name ?? 'DUPONT') }}" required>
                                    <label for="husband_last_name">Nom *</label>
                                    @error('husband_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('husband_birth_date') is-invalid @enderror" 
                                           id="husband_birth_date" name="husband_birth_date" 
                                           value="{{ old('husband_birth_date', $marriage->husband_birth_date ?? '1985-03-15') }}" required>
                                    <label for="husband_birth_date">Date de naissance *</label>
                                    @error('husband_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('husband_birth_place') is-invalid @enderror" 
                                           id="husband_birth_place" name="husband_birth_place" 
                                           value="{{ old('husband_birth_place', $marriage->husband_birth_place ?? 'Dakar') }}" required>
                                    <label for="husband_birth_place">Lieu de naissance *</label>
                                    @error('husband_birth_place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Épouse -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-outline me-2"></i>
                            Informations de l'épouse
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_first_name') is-invalid @enderror" 
                                           id="wife_first_name" name="wife_first_name" 
                                           value="{{ old('wife_first_name', $marriage->wife_first_name ?? 'Marie') }}" required>
                                    <label for="wife_first_name">Prénom *</label>
                                    @error('wife_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_last_name') is-invalid @enderror" 
                                           id="wife_last_name" name="wife_last_name" 
                                           value="{{ old('wife_last_name', $marriage->wife_last_name ?? 'MARTIN') }}" required>
                                    <label for="wife_last_name">Nom *</label>
                                    @error('wife_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('wife_birth_date') is-invalid @enderror" 
                                           id="wife_birth_date" name="wife_birth_date" 
                                           value="{{ old('wife_birth_date', $marriage->wife_birth_date ?? '1987-07-22') }}" required>
                                    <label for="wife_birth_date">Date de naissance *</label>
                                    @error('wife_birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('wife_birth_place') is-invalid @enderror" 
                                           id="wife_birth_place" name="wife_birth_place" 
                                           value="{{ old('wife_birth_place', $marriage->wife_birth_place ?? 'Saint-Louis') }}" required>
                                    <label for="wife_birth_place">Lieu de naissance *</label>
                                    @error('wife_birth_place')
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
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-close me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="mdi mdi-content-save-outline me-1"></i>Sauvegarder les modifications
                            </button>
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
                $('.form-control[type="date"]').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: true,
                    locale: 'fr'
                });

                // Form validation
                document.querySelector('form').addEventListener('submit', function(e) {
                    const submitBtn = document.querySelector('button[type="submit"]');
                    submitBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Sauvegarde...';
                    submitBtn.disabled = true;
                });
            });
        </script>
    @endpush
@endsection
