@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Acte de Naissance')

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
                                <h4 class="card-title text-white mb-1">Modifier Acte de Naissance</h4>
                                <p class="card-text mb-0 opacity-75">
                                    #{{ $birth->reference_number ?? 'NAI-2025-001' }} - {{ ($birth->child_first_name ?? 'Amadou') . ' ' . ($birth->child_last_name ?? 'DIALLO') }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($birth->status ?? 'draft')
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
                                    <span class="badge bg-secondary fs-6">{{ $birth->status ?? 'Brouillon' }}</span>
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

    <!-- Warning for registered records -->
    @if(($birth->status ?? 'draft') == 'registered')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <h6 class="alert-heading">
                <i class="mdi mdi-alert-outline me-2"></i>Acte enregistré
            </h6>
            <p class="mb-0">
                <strong>⚠️ ATTENTION :</strong> Cet acte est déjà enregistré officiellement. 
                Toute modification nécessitera une justification et sera tracée dans l'historique.
            </p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('civil-status.births.update', $birth->id ?? 1) }}" enctype="multipart/form-data" id="birthEditForm">
        @csrf
        @method('PUT')

        <!-- Section 1: Informations de l'enfant -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-baby-face-outline me-2"></i>
                    Informations de l'enfant
                </h5>
                <small class="text-muted">Dernière modification : {{ $birth->updated_at ? $birth->updated_at->format('d/m/Y H:i') : 'Jamais' }}</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('child_first_name') is-invalid @enderror" 
                                   id="child_first_name" name="child_first_name" 
                                   value="{{ old('child_first_name', $birth->child_first_name ?? 'Amadou') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="child_first_name">Prénom(s) *</label>
                            @error('child_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom de famille -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('child_last_name') is-invalid @enderror" 
                                   id="child_last_name" name="child_last_name" 
                                   value="{{ old('child_last_name', $birth->child_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom de famille" required>
                            <label for="child_last_name">Nom de famille *</label>
                            @error('child_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Sexe -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('child_gender') is-invalid @enderror" 
                                    id="child_gender" name="child_gender" required>
                                <option value="">Sélectionner le sexe</option>
                                <option value="M" {{ old('child_gender', $birth->child_gender ?? 'M') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('child_gender', $birth->child_gender ?? 'M') == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            <label for="child_gender">Sexe *</label>
                            @error('child_gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                   id="birth_date" name="birth_date" 
                                   value="{{ old('birth_date', $birth->birth_date ?? '2025-03-15') }}" required>
                            <label for="birth_date">Date de naissance *</label>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Heure de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="time" class="form-control @error('birth_time') is-invalid @enderror" 
                                   id="birth_time" name="birth_time" 
                                   value="{{ old('birth_time', $birth->birth_time ?? '14:30') }}">
                            <label for="birth_time">Heure de naissance</label>
                            @error('birth_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                                   id="birth_place" name="birth_place" 
                                   value="{{ old('birth_place', $birth->birth_place ?? 'Hôpital Principal de Dakar') }}" 
                                   placeholder="Lieu de naissance" required>
                            <label for="birth_place">Lieu de naissance *</label>
                            @error('birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Pays de naissance -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('birth_country') is-invalid @enderror" 
                                    id="birth_country" name="birth_country" required>
                                <option value="">Sélectionner le pays</option>
                                <option value="SN" {{ old('birth_country', $birth->birth_country ?? 'SN') == 'SN' ? 'selected' : '' }}>Sénégal</option>
                                <option value="FR" {{ old('birth_country', $birth->birth_country ?? 'SN') == 'FR' ? 'selected' : '' }}>France</option>
                            </select>
                            <label for="birth_country">Pays de naissance *</label>
                            @error('birth_country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nationalité -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('child_nationality') is-invalid @enderror" 
                                    id="child_nationality" name="child_nationality" required>
                                <option value="">Sélectionner la nationalité</option>
                                <option value="sénégalaise" {{ old('child_nationality', $birth->child_nationality ?? 'sénégalaise') == 'sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                                <option value="française" {{ old('child_nationality', $birth->child_nationality ?? 'sénégalaise') == 'française' ? 'selected' : '' }}>Française</option>
                                <option value="double" {{ old('child_nationality', $birth->child_nationality ?? 'sénégalaise') == 'double' ? 'selected' : '' }}>Double nationalité</option>
                            </select>
                            <label for="child_nationality">Nationalité *</label>
                            @error('child_nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                                   value="{{ old('father_first_name', $birth->father_first_name ?? 'Mamadou') }}" 
                                   placeholder="Prénom(s) du père">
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
                                   value="{{ old('father_last_name', $birth->father_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom du père">
                            <label for="father_last_name">Nom du père</label>
                            @error('father_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('father_birth_date') is-invalid @enderror" 
                                   id="father_birth_date" name="father_birth_date" 
                                   value="{{ old('father_birth_date', $birth->father_birth_date ?? '1985-05-10') }}">
                            <label for="father_birth_date">Date de naissance du père</label>
                            @error('father_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_profession') is-invalid @enderror" 
                                   id="father_profession" name="father_profession" 
                                   value="{{ old('father_profession', $birth->father_profession ?? 'Ingénieur') }}" 
                                   placeholder="Profession">
                            <label for="father_profession">Profession du père</label>
                            @error('father_profession')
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
                                   value="{{ old('mother_first_name', $birth->mother_first_name ?? 'Fatou') }}" 
                                   placeholder="Prénom(s) de la mère" required>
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
                                   value="{{ old('mother_last_name', $birth->mother_last_name ?? 'FALL') }}" 
                                   placeholder="Nom de la mère" required>
                            <label for="mother_last_name">Nom de la mère *</label>
                            @error('mother_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('mother_birth_date') is-invalid @enderror" 
                                   id="mother_birth_date" name="mother_birth_date" 
                                   value="{{ old('mother_birth_date', $birth->mother_birth_date ?? '1990-08-20') }}">
                            <label for="mother_birth_date">Date de naissance de la mère</label>
                            @error('mother_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_profession') is-invalid @enderror" 
                                   id="mother_profession" name="mother_profession" 
                                   value="{{ old('mother_profession', $birth->mother_profession ?? 'Enseignante') }}" 
                                   placeholder="Profession">
                            <label for="mother_profession">Profession de la mère</label>
                            @error('mother_profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Documents (si modification autorisée) -->
        @if(($birth->status ?? 'draft') != 'registered')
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
                            <label class="form-label">Certificat médical de naissance</label>
                            <input type="file" class="form-control @error('medical_certificate') is-invalid @enderror" 
                                   id="medical_certificate" name="medical_certificate" 
                                   accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Laisser vide pour conserver le document actuel</small>
                            @error('medical_certificate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pièces d'identité parents -->
                        <div class="col-md-6">
                            <label class="form-label">Pièces d'identité des parents</label>
                            <input type="file" class="form-control @error('parents_id') is-invalid @enderror" 
                                   id="parents_id" name="parents_id[]" 
                                   accept=".pdf,.jpg,.jpeg,.png" multiple>
                            <small class="text-muted">Laisser vide pour conserver les documents actuels</small>
                            @error('parents_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Section 4: Observations et justification -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-note-text-outline me-2"></i>
                    Observations et justification
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Observations -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <textarea class="form-control @error('observations') is-invalid @enderror" 
                                      id="observations" name="observations" 
                                      placeholder="Observations" style="height: 100px">{{ old('observations', $birth->observations ?? '') }}</textarea>
                            <label for="observations">Observations</label>
                            @error('observations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Justification de modification (si enregistré) -->
                    @if(($birth->status ?? 'draft') == 'registered')
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea class="form-control @error('modification_reason') is-invalid @enderror" 
                                          id="modification_reason" name="modification_reason" 
                                          placeholder="Justification obligatoire" style="height: 100px" required>{{ old('modification_reason') }}</textarea>
                                <label for="modification_reason">Justification de modification *</label>
                                @error('modification_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endif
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
                                <a href="{{ route('civil-status.births.show', $birth->id ?? 1) }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-2"></i>Retour aux détails
                                </a>
                                <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-info">
                                    <i class="mdi mdi-format-list-bulleted me-2"></i>Liste des actes
                                </a>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary" id="save-draft">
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

<!-- Confirmation Modal for Registered Records -->
@if(($birth->status ?? 'draft') == 'registered')
    <div class="modal fade" id="confirmationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="mdi mdi-alert-circle-outline text-warning me-2"></i>
                        Confirmation de modification
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>⚠️ ATTENTION :</strong> Vous êtes sur le point de modifier un acte officiellement enregistré.</p>
                    <p>Cette action :</p>
                    <ul>
                        <li>Sera tracée dans l'historique des modifications</li>
                        <li>Nécessite une justification obligatoire</li>
                        <li>Peut avoir des implications légales</li>
                    </ul>
                    <p>Êtes-vous sûr de vouloir continuer ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-warning" id="confirm-modification">
                        <i class="mdi mdi-check me-2"></i>Confirmer la modification
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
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
    const form = document.getElementById('birthEditForm');
    let autoSaveTimer;
    let hasChanges = false;
    
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            if (hasChanges) {
                console.log('Auto-saving birth form data...');
                // Implement auto-save logic here
                saveAsDraft();
            }
        }, 3000);
    }
    
    // Monitor form changes
    form.addEventListener('input', function() {
        hasChanges = true;
        autoSave();
    });
    
    form.addEventListener('change', function() {
        hasChanges = true;
        autoSave();
    });

    // Save as draft functionality
    function saveAsDraft() {
        const formData = new FormData(form);
        formData.append('is_draft', '1');
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success indicator
                showAutoSaveIndicator();
                hasChanges = false;
            }
        })
        .catch(error => {
            console.error('Auto-save error:', error);
        });
    }

    // Manual save draft
    document.getElementById('save-draft').addEventListener('click', function() {
        saveAsDraft();
    });

    // Show auto-save indicator
    function showAutoSaveIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'alert alert-success alert-dismissible fade show position-fixed';
        indicator.style.cssText = 'top: 20px; right: 20px; z-index: 9999; width: 300px;';
        indicator.innerHTML = `
            <i class="mdi mdi-check-circle me-2"></i>Modifications sauvegardées automatiquement
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(indicator);
        
        setTimeout(() => {
            if (indicator.parentNode) {
                indicator.parentNode.removeChild(indicator);
            }
        }, 3000);
    }

    // Confirmation for registered records
    @if(($birth->status ?? 'draft') == 'registered')
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
            modal.show();
        });

        document.getElementById('confirm-modification').addEventListener('click', function() {
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmationModal'));
            modal.hide();
            form.submit();
        });
    @endif

    // Warn before leaving with unsaved changes
    window.addEventListener('beforeunload', function(e) {
        if (hasChanges) {
            e.preventDefault();
            e.returnValue = 'Vous avez des modifications non sauvegardées. Êtes-vous sûr de vouloir quitter ?';
        }
    });

    // Mark form as saved when submitted
    form.addEventListener('submit', function() {
        hasChanges = false;
    });
});
</script>
@endsection
