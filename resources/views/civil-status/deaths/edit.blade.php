@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier la Déclaration de Décès')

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
                                <h4 class="card-title mb-1">🇸🇳 Modifier la Déclaration de Décès</h4>
                                <p class="text-muted mb-0">{{ $death->reference_number ?? 'DEC-2025-AMB-0001' }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.deaths.show', $death->id ?? 1) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('civil-status.deaths.update', $death->id ?? 1) }}" enctype="multipart/form-data" id="deathEditForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Formulaire principal -->
                    <div class="col-xl-8 col-lg-7 col-md-7">
                        <!-- Informations du décès -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-calendar-remove-outline me-2"></i>
                                    Informations du décès
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('death_date') is-invalid @enderror" 
                                                   id="death_date" name="death_date" 
                                                   value="{{ old('death_date', $death->death_date ?? '2024-12-10') }}" 
                                                   required>
                                            <label for="death_date">Date du décès *</label>
                                            @error('death_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="time" class="form-control @error('death_time') is-invalid @enderror" 
                                                   id="death_time" name="death_time" 
                                                   value="{{ old('death_time', $death->death_time ?? '14:30') }}">
                                            <label for="death_time">Heure du décès</label>
                                            @error('death_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('death_place') is-invalid @enderror" 
                                                      id="death_place" name="death_place" 
                                                      style="height: 80px" required>{{ old('death_place', $death->death_place ?? 'Paris, France') }}</textarea>
                                            <label for="death_place">Lieu du décès *</label>
                                            @error('death_place')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('death_cause') is-invalid @enderror" 
                                                    id="death_cause" name="death_cause" required>
                                                <option value="">Sélectionner la cause</option>
                                                <option value="natural" {{ old('death_cause', $death->death_cause ?? 'natural') == 'natural' ? 'selected' : '' }}>Mort naturelle</option>
                                                <option value="accident" {{ old('death_cause', $death->death_cause) == 'accident' ? 'selected' : '' }}>Accident</option>
                                                <option value="illness" {{ old('death_cause', $death->death_cause) == 'illness' ? 'selected' : '' }}>Maladie</option>
                                                <option value="other" {{ old('death_cause', $death->death_cause) == 'other' ? 'selected' : '' }}>Autre</option>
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

                        <!-- Informations du défunt -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-account-outline me-2"></i>
                                    Informations du défunt
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('deceased_first_name') is-invalid @enderror" 
                                                   id="deceased_first_name" name="deceased_first_name" 
                                                   value="{{ old('deceased_first_name', $death->deceased_first_name ?? 'Amadou') }}" 
                                                   required>
                                            <label for="deceased_first_name">Prénom(s) du défunt *</label>
                                            @error('deceased_first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('deceased_last_name') is-invalid @enderror" 
                                                   id="deceased_last_name" name="deceased_last_name" 
                                                   value="{{ old('deceased_last_name', $death->deceased_last_name ?? 'FALL') }}" 
                                                   required>
                                            <label for="deceased_last_name">Nom de famille du défunt *</label>
                                            @error('deceased_last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('deceased_gender') is-invalid @enderror" 
                                                    id="deceased_gender" name="deceased_gender" required>
                                                <option value="">Sélectionner le sexe</option>
                                                <option value="male" {{ old('deceased_gender', $death->deceased_gender ?? 'male') == 'male' ? 'selected' : '' }}>Masculin</option>
                                                <option value="female" {{ old('deceased_gender', $death->deceased_gender) == 'female' ? 'selected' : '' }}>Féminin</option>
                                            </select>
                                            <label for="deceased_gender">Sexe *</label>
                                            @error('deceased_gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control @error('deceased_birth_date') is-invalid @enderror" 
                                                   id="deceased_birth_date" name="deceased_birth_date" 
                                                   value="{{ old('deceased_birth_date', $death->deceased_birth_date ?? '1950-05-20') }}" 
                                                   required>
                                            <label for="deceased_birth_date">Date de naissance *</label>
                                            @error('deceased_birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('deceased_birth_place') is-invalid @enderror" 
                                                   id="deceased_birth_place" name="deceased_birth_place" 
                                                   value="{{ old('deceased_birth_place', $death->deceased_birth_place ?? 'Dakar, Sénégal') }}" 
                                                   required>
                                            <label for="deceased_birth_place">Lieu de naissance *</label>
                                            @error('deceased_birth_place')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('deceased_nationality') is-invalid @enderror" 
                                                   id="deceased_nationality" name="deceased_nationality" 
                                                   value="{{ old('deceased_nationality', $death->deceased_nationality ?? 'Sénégalaise') }}" 
                                                   required>
                                            <label for="deceased_nationality">Nationalité *</label>
                                            @error('deceased_nationality')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('deceased_profession') is-invalid @enderror" 
                                                   id="deceased_profession" name="deceased_profession" 
                                                   value="{{ old('deceased_profession', $death->deceased_profession ?? 'Retraité') }}">
                                            <label for="deceased_profession">Profession</label>
                                            @error('deceased_profession')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du déclarant -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-account-voice me-2"></i>
                                    Informations du déclarant
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('declarant_first_name') is-invalid @enderror" 
                                                   id="declarant_first_name" name="declarant_first_name" 
                                                   value="{{ old('declarant_first_name', $death->declarant_first_name ?? 'Fatou') }}" 
                                                   required>
                                            <label for="declarant_first_name">Prénom(s) du déclarant *</label>
                                            @error('declarant_first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control @error('declarant_last_name') is-invalid @enderror" 
                                                   id="declarant_last_name" name="declarant_last_name" 
                                                   value="{{ old('declarant_last_name', $death->declarant_last_name ?? 'DIOP') }}" 
                                                   required>
                                            <label for="declarant_last_name">Nom de famille du déclarant *</label>
                                            @error('declarant_last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select @error('relationship_to_deceased') is-invalid @enderror" 
                                                    id="relationship_to_deceased" name="relationship_to_deceased" required>
                                                <option value="">Sélectionner le lien</option>
                                                <option value="spouse" {{ old('relationship_to_deceased', $death->relationship_to_deceased) == 'spouse' ? 'selected' : '' }}>Époux/Épouse</option>
                                                <option value="child" {{ old('relationship_to_deceased', $death->relationship_to_deceased ?? 'child') == 'child' ? 'selected' : '' }}>Enfant</option>
                                                <option value="parent" {{ old('relationship_to_deceased', $death->relationship_to_deceased) == 'parent' ? 'selected' : '' }}>Parent</option>
                                                <option value="sibling" {{ old('relationship_to_deceased', $death->relationship_to_deceased) == 'sibling' ? 'selected' : '' }}>Frère/Sœur</option>
                                                <option value="relative" {{ old('relationship_to_deceased', $death->relationship_to_deceased) == 'relative' ? 'selected' : '' }}>Autre parent</option>
                                                <option value="friend" {{ old('relationship_to_deceased', $death->relationship_to_deceased) == 'friend' ? 'selected' : '' }}>Ami(e)</option>
                                                <option value="official" {{ old('relationship_to_deceased', $death->relationship_to_deceased) == 'official' ? 'selected' : '' }}>Autorité</option>
                                            </select>
                                            <label for="relationship_to_deceased">Lien avec le défunt *</label>
                                            @error('relationship_to_deceased')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control @error('declarant_phone') is-invalid @enderror" 
                                                   id="declarant_phone" name="declarant_phone" 
                                                   value="{{ old('declarant_phone', $death->declarant_phone ?? '+33 6 12 34 56 78') }}" 
                                                   required>
                                            <label for="declarant_phone">Téléphone du déclarant *</label>
                                            @error('declarant_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('declarant_address') is-invalid @enderror" 
                                                      id="declarant_address" name="declarant_address" 
                                                      style="height: 80px" required>{{ old('declarant_address', $death->declarant_address ?? '123 Rue de la Paix, 75001 Paris') }}</textarea>
                                            <label for="declarant_address">Adresse du déclarant *</label>
                                            @error('declarant_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documents justificatifs -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                                    Documents justificatifs
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="mdi mdi-information-outline me-2"></i>
                                    <strong>Documents requis :</strong> Certificat médical de décès, pièce d'identité du défunt, acte de naissance du défunt, pièce d'identité du déclarant, justificatif du lien familial.
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="medical_certificate" class="form-label">Certificat médical de décès *</label>
                                        <input type="file" class="form-control @error('medical_certificate') is-invalid @enderror" 
                                               id="medical_certificate" name="medical_certificate" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        @error('medical_certificate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="deceased_id_document" class="form-label">Pièce d'identité du défunt *</label>
                                        <input type="file" class="form-control @error('deceased_id_document') is-invalid @enderror" 
                                               id="deceased_id_document" name="deceased_id_document" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        @error('deceased_id_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="deceased_birth_certificate" class="form-label">Acte de naissance du défunt</label>
                                        <input type="file" class="form-control @error('deceased_birth_certificate') is-invalid @enderror" 
                                               id="deceased_birth_certificate" name="deceased_birth_certificate" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        @error('deceased_birth_certificate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="declarant_id_document" class="form-label">Pièce d'identité du déclarant *</label>
                                        <input type="file" class="form-control @error('declarant_id_document') is-invalid @enderror" 
                                               id="declarant_id_document" name="declarant_id_document" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        @error('declarant_id_document')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="relationship_proof" class="form-label">Justificatif du lien familial *</label>
                                        <input type="file" class="form-control @error('relationship_proof') is-invalid @enderror" 
                                               id="relationship_proof" name="relationship_proof" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        @error('relationship_proof')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="additional_documents" class="form-label">Documents additionnels</label>
                                        <input type="file" class="form-control @error('additional_documents') is-invalid @enderror" 
                                               id="additional_documents" name="additional_documents[]" 
                                               accept=".pdf,.jpg,.jpeg,.png" multiple>
                                        @error('additional_documents')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-xl-4 col-lg-5 col-md-5">
                        <!-- Actions -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-cog-outline me-2"></i>
                                    Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary" name="action" value="update">
                                        <i class="mdi mdi-content-save me-2"></i>Enregistrer les modifications
                                    </button>
                                    
                                    <button type="submit" class="btn btn-success" name="action" value="submit">
                                        <i class="mdi mdi-send me-2"></i>Enregistrer et soumettre
                                    </button>
                                    
                                    <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                        <i class="mdi mdi-arrow-left me-2"></i>Annuler
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-note-text-outline me-2"></i>
                                    Notes et commentaires
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="form-floating">
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" 
                                              style="height: 120px" 
                                              placeholder="Ajoutez des notes ou commentaires additionnels...">{{ old('notes', $death->notes ?? '') }}</textarea>
                                    <label for="notes">Notes et commentaires</label>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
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
                    locale: 'fr'
                });

                // Show/hide other cause field
                $('#death_cause').on('change', function() {
                    if ($(this).val() === 'other') {
                        $('#other_cause_field').show();
                        $('#other_death_cause').prop('required', true);
                    } else {
                        $('#other_cause_field').hide();
                        $('#other_death_cause').prop('required', false);
                    }
                });

                // Trigger on page load
                $('#death_cause').trigger('change');

                // Form validation
                $('#deathEditForm').on('submit', function(e) {
                    let isValid = true;
                    
                    // Check required fields
                    $(this).find('[required]').each(function() {
                        if (!$(this).val()) {
                            isValid = false;
                            $(this).addClass('is-invalid');
                        } else {
                            $(this).removeClass('is-invalid');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Erreur de validation',
                            text: 'Veuillez remplir tous les champs obligatoires.',
                            icon: 'error',
                            confirmButtonColor: '#696cff'
                        });
                    }
                });

                // Auto-save functionality
                let autoSaveTimer;
                $('input, textarea, select').on('change', function() {
                    clearTimeout(autoSaveTimer);
                    autoSaveTimer = setTimeout(function() {
                        // Auto-save logic here
                        console.log('Auto-saving...');
                    }, 5000);
                });
            });
        </script>
    @endpush
@endsection
