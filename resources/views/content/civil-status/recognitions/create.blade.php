@extends('layouts/contentLayoutMaster')

@section('title', 'Nouvelle Reconnaissance - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">État Civil / Reconnaissances /</span> Nouvelle Reconnaissance
</h4>

<!-- Alert d'information -->
<div class="alert alert-info d-flex align-items-center" role="alert">
  <i class="mdi mdi-information-outline mdi-24px me-2"></i>
  <div>
    <h6 class="alert-heading mb-1">Reconnaissance de paternité/maternité</h6>
    <p class="mb-0">Procédure permettant d'établir la filiation d'un enfant né hors mariage</p>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-account-heart mdi-24px me-2"></i>
          Acte de reconnaissance
        </h5>
        <div>
          <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
            <i class="mdi mdi-arrow-left mdi-16px me-1"></i>
            Retour
          </button>
        </div>
      </div>
      
      <div class="card-body">
        <form id="recognitionForm" action="{{ route('civil-status.recognitions.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Type de reconnaissance -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-format-list-bulleted mdi-20px me-2"></i>
                Type de reconnaissance
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('recognition_type') is-invalid @enderror" 
                        id="recognition_type" name="recognition_type" required>
                  <option value="">Sélectionner...</option>
                  <option value="paternite" {{ old('recognition_type') == 'paternite' ? 'selected' : '' }}>Reconnaissance de paternité</option>
                  <option value="maternite" {{ old('recognition_type') == 'maternite' ? 'selected' : '' }}>Reconnaissance de maternité</option>
                  <option value="conjointe" {{ old('recognition_type') == 'conjointe' ? 'selected' : '' }}>Reconnaissance conjointe</option>
                </select>
                <label for="recognition_type">Type de reconnaissance <span class="text-danger">*</span></label>
                @error('recognition_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('recognition_date') is-invalid @enderror" 
                       id="recognition_date" name="recognition_date" 
                       value="{{ old('recognition_date', date('Y-m-d')) }}" required>
                <label for="recognition_date">Date de reconnaissance <span class="text-danger">*</span></label>
                @error('recognition_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations de l'enfant -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-baby-face-outline mdi-20px me-2"></i>
                Informations de l'enfant reconnu
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('child_first_name') is-invalid @enderror" 
                       id="child_first_name" name="child_first_name" placeholder="Prénom(s)" 
                       value="{{ old('child_first_name') }}" required>
                <label for="child_first_name">Prénom(s) de l'enfant <span class="text-danger">*</span></label>
                @error('child_first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('child_last_name') is-invalid @enderror" 
                       id="child_last_name" name="child_last_name" placeholder="Nom de famille" 
                       value="{{ old('child_last_name') }}" required>
                <label for="child_last_name">Nom de famille <span class="text-danger">*</span></label>
                @error('child_last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('child_birth_date') is-invalid @enderror" 
                       id="child_birth_date" name="child_birth_date" 
                       value="{{ old('child_birth_date') }}" required>
                <label for="child_birth_date">Date de naissance <span class="text-danger">*</span></label>
                @error('child_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('child_birth_place') is-invalid @enderror" 
                       id="child_birth_place" name="child_birth_place" placeholder="Lieu de naissance" 
                       value="{{ old('child_birth_place') }}" required>
                <label for="child_birth_place">Lieu de naissance <span class="text-danger">*</span></label>
                @error('child_birth_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('child_gender') is-invalid @enderror" 
                        id="child_gender" name="child_gender" required>
                  <option value="">Sélectionner...</option>
                  <option value="M" {{ old('child_gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                  <option value="F" {{ old('child_gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
                <label for="child_gender">Sexe <span class="text-danger">*</span></label>
                @error('child_gender')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('birth_certificate_number') is-invalid @enderror" 
                       id="birth_certificate_number" name="birth_certificate_number" placeholder="Numéro d'acte de naissance" 
                       value="{{ old('birth_certificate_number') }}">
                <label for="birth_certificate_number">N° acte de naissance (si disponible)</label>
                @error('birth_certificate_number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations du parent reconnaissant -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-account-outline mdi-20px me-2"></i>
                Informations du parent reconnaissant
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('parent_first_name') is-invalid @enderror" 
                       id="parent_first_name" name="parent_first_name" placeholder="Prénom(s)" 
                       value="{{ old('parent_first_name') }}" required>
                <label for="parent_first_name">Prénom(s) <span class="text-danger">*</span></label>
                @error('parent_first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('parent_last_name') is-invalid @enderror" 
                       id="parent_last_name" name="parent_last_name" placeholder="Nom de famille" 
                       value="{{ old('parent_last_name') }}" required>
                <label for="parent_last_name">Nom de famille <span class="text-danger">*</span></label>
                @error('parent_last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('parent_birth_date') is-invalid @enderror" 
                       id="parent_birth_date" name="parent_birth_date" 
                       value="{{ old('parent_birth_date') }}" required>
                <label for="parent_birth_date">Date de naissance <span class="text-danger">*</span></label>
                @error('parent_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('parent_birth_place') is-invalid @enderror" 
                       id="parent_birth_place" name="parent_birth_place" placeholder="Lieu de naissance" 
                       value="{{ old('parent_birth_place') }}" required>
                <label for="parent_birth_place">Lieu de naissance <span class="text-danger">*</span></label>
                @error('parent_birth_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('parent_nationality') is-invalid @enderror" 
                       id="parent_nationality" name="parent_nationality" placeholder="Nationalité" 
                       value="{{ old('parent_nationality', 'Sénégalaise') }}" required>
                <label for="parent_nationality">Nationalité <span class="text-danger">*</span></label>
                @error('parent_nationality')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('parent_profession') is-invalid @enderror" 
                       id="parent_profession" name="parent_profession" placeholder="Profession" 
                       value="{{ old('parent_profession') }}">
                <label for="parent_profession">Profession</label>
                @error('parent_profession')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-12 mb-3">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('parent_address') is-invalid @enderror" 
                          id="parent_address" name="parent_address" placeholder="Adresse complète" 
                          style="height: 80px">{{ old('parent_address') }}</textarea>
                <label for="parent_address">Adresse complète</label>
                @error('parent_address')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations de l'autre parent (si reconnaissance conjointe) -->
          <div class="row mb-4" id="otherParentSection" style="display: none;">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-account-multiple-outline mdi-20px me-2"></i>
                Informations de l'autre parent (reconnaissance conjointe)
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('other_parent_first_name') is-invalid @enderror" 
                       id="other_parent_first_name" name="other_parent_first_name" placeholder="Prénom(s)" 
                       value="{{ old('other_parent_first_name') }}">
                <label for="other_parent_first_name">Prénom(s)</label>
                @error('other_parent_first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('other_parent_last_name') is-invalid @enderror" 
                       id="other_parent_last_name" name="other_parent_last_name" placeholder="Nom de famille" 
                       value="{{ old('other_parent_last_name') }}">
                <label for="other_parent_last_name">Nom de famille</label>
                @error('other_parent_last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('other_parent_birth_date') is-invalid @enderror" 
                       id="other_parent_birth_date" name="other_parent_birth_date" 
                       value="{{ old('other_parent_birth_date') }}">
                <label for="other_parent_birth_date">Date de naissance</label>
                @error('other_parent_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('other_parent_birth_place') is-invalid @enderror" 
                       id="other_parent_birth_place" name="other_parent_birth_place" placeholder="Lieu de naissance" 
                       value="{{ old('other_parent_birth_place') }}">
                <label for="other_parent_birth_place">Lieu de naissance</label>
                @error('other_parent_birth_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Documents justificatifs -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-file-document-multiple mdi-20px me-2"></i>
                Documents justificatifs
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pièce d'identité du parent <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('parent_identity') is-invalid @enderror" 
                     id="parent_identity" name="parent_identity" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('parent_identity')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Acte de naissance de l'enfant</label>
              <input type="file" class="form-control @error('child_birth_certificate') is-invalid @enderror" 
                     id="child_birth_certificate" name="child_birth_certificate" 
                     accept=".pdf,.jpg,.jpeg,.png">
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('child_birth_certificate')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Test de paternité (si applicable)</label>
              <input type="file" class="form-control @error('paternity_test') is-invalid @enderror" 
                     id="paternity_test" name="paternity_test" 
                     accept=".pdf,.jpg,.jpeg,.png">
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('paternity_test')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Autres documents</label>
              <input type="file" class="form-control @error('other_documents') is-invalid @enderror" 
                     id="other_documents" name="other_documents[]" 
                     accept=".pdf,.jpg,.jpeg,.png" multiple>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB chacun)</div>
              @error('other_documents')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Déclaration et consentement -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="card border-primary">
                <div class="card-body">
                  <h6 class="card-title text-primary">
                    <i class="mdi mdi-shield-check-outline mdi-20px me-2"></i>
                    Déclaration et consentement
                  </h6>
                  
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('declaration_consent') is-invalid @enderror" 
                           type="checkbox" id="declaration_consent" name="declaration_consent" 
                           value="1" {{ old('declaration_consent') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="declaration_consent">
                      Je déclare sur l'honneur que les informations fournies sont exactes et complètes. 
                      Je reconnais être le parent biologique de l'enfant mentionné ci-dessus.
                    </label>
                    @error('declaration_consent')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('legal_consequences') is-invalid @enderror" 
                           type="checkbox" id="legal_consequences" name="legal_consequences" 
                           value="1" {{ old('legal_consequences') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="legal_consequences">
                      Je comprends les conséquences juridiques de cette reconnaissance, notamment 
                      en matière d'autorité parentale, d'obligation alimentaire et de succession.
                    </label>
                    @error('legal_consequences')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Notes et observations -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                          id="notes" name="notes" placeholder="Notes et observations" 
                          style="height: 100px">{{ old('notes') }}</textarea>
                <label for="notes">Notes et observations</label>
                @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
              <i class="mdi mdi-arrow-left mdi-16px me-1"></i>
              Annuler
            </button>
            
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-primary" id="saveDraftBtn">
                <i class="mdi mdi-content-save-outline mdi-16px me-1"></i>
                Sauvegarder brouillon
              </button>
              
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-check mdi-16px me-1"></i>
                Enregistrer la reconnaissance
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  initializeComponents();
  setupFormValidation();
  setupAutoSave();
  setupConditionalFields();
});

function initializeComponents() {
  // Select2
  if (typeof $.fn.select2 !== 'undefined') {
    $('.form-select').select2({
      placeholder: 'Sélectionner une option',
      allowClear: true
    });
  }
  
  // Flatpickr pour les dates
  if (typeof flatpickr !== 'undefined') {
    flatpickr('#child_birth_date, #parent_birth_date, #other_parent_birth_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
    
    flatpickr('#recognition_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
  }
}

function setupConditionalFields() {
  const recognitionType = document.getElementById('recognition_type');
  const otherParentSection = document.getElementById('otherParentSection');
  
  function toggleOtherParentSection() {
    if (recognitionType.value === 'conjointe') {
      otherParentSection.style.display = 'block';
      // Rendre les champs obligatoires
      otherParentSection.querySelectorAll('input').forEach(input => {
        if (input.name.includes('first_name') || input.name.includes('last_name')) {
          input.required = true;
        }
      });
    } else {
      otherParentSection.style.display = 'none';
      // Retirer l'obligation
      otherParentSection.querySelectorAll('input').forEach(input => {
        input.required = false;
      });
    }
  }
  
  recognitionType.addEventListener('change', toggleOtherParentSection);
  toggleOtherParentSection(); // Initial check
}

function setupFormValidation() {
  const form = document.getElementById('recognitionForm');
  
  if (typeof FormValidation !== 'undefined') {
    FormValidation.formValidation(form, {
      fields: {
        recognition_type: {
          validators: {
            notEmpty: {
              message: 'Le type de reconnaissance est obligatoire'
            }
          }
        },
        child_first_name: {
          validators: {
            notEmpty: {
              message: 'Le prénom de l\'enfant est obligatoire'
            },
            stringLength: {
              min: 2,
              max: 100,
              message: 'Le prénom doit contenir entre 2 et 100 caractères'
            }
          }
        },
        parent_identity: {
          validators: {
            notEmpty: {
              message: 'La pièce d\'identité du parent est obligatoire'
            },
            file: {
              extension: 'pdf,jpg,jpeg,png',
              type: 'application/pdf,image/jpeg,image/png',
              maxSize: 5242880,
              message: 'Fichier invalide (PDF, JPG, PNG max 5MB)'
            }
          }
        },
        declaration_consent: {
          validators: {
            notEmpty: {
              message: 'Vous devez accepter la déclaration'
            }
          }
        },
        legal_consequences: {
          validators: {
            notEmpty: {
              message: 'Vous devez confirmer comprendre les conséquences juridiques'
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.col-md-6, .col-12'
        }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    });
  }
}

function setupAutoSave() {
  let autoSaveTimer;
  const form = document.getElementById('recognitionForm');
  
  function autoSave() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
      const formData = new FormData(form);
      const formObject = {};
      
      for (let [key, value] of formData.entries()) {
        if (key !== '_token' && typeof value === 'string') {
          formObject[key] = value;
        }
      }
      
      localStorage.setItem('recognition_form_draft', JSON.stringify(formObject));
      console.log('Brouillon sauvegardé automatiquement');
    }, 3000);
  }
  
  form.addEventListener('input', autoSave);
  form.addEventListener('change', autoSave);
  
  document.getElementById('saveDraftBtn').addEventListener('click', function() {
    autoSave();
    Swal.fire({
      title: 'Brouillon sauvegardé',
      text: 'Vos données ont été sauvegardées',
      icon: 'success',
      timer: 2000,
      showConfirmButton: false
    });
  });
  
  // Restaurer le brouillon
  const savedDraft = localStorage.getItem('recognition_form_draft');
  if (savedDraft) {
    try {
      const draftData = JSON.parse(savedDraft);
      Object.keys(draftData).forEach(key => {
        const field = form.querySelector(`[name="${key}"]`);
        if (field && !field.value) {
          if (field.type === 'checkbox') {
            field.checked = draftData[key] === '1';
          } else {
            field.value = draftData[key];
          }
        }
      });
    } catch (e) {
      console.error('Erreur lors de la restauration du brouillon:', e);
    }
  }
}
</script>
@endsection
