@extends('layouts/contentLayoutMaster')

@section('title', 'Nouvel Acte de Décès - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">État Civil / Décès /</span> Nouvel Acte de Décès
</h4>

<!-- Alert d'information -->
<div class="alert alert-info d-flex align-items-center" role="alert">
  <i class="mdi mdi-information-outline mdi-24px me-2"></i>
  <div>
    <h6 class="alert-heading mb-1">Documents requis</h6>
    <p class="mb-0">Certificat médical de décès, pièce d'identité du défunt, livret de famille (si applicable)</p>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-account-remove mdi-24px me-2"></i>
          Enregistrement d'un décès
        </h5>
        <div>
          <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
            <i class="mdi mdi-arrow-left mdi-16px me-1"></i>
            Retour
          </button>
        </div>
      </div>
      
      <div class="card-body">
        <form id="deathForm" action="{{ route('civil-status.deaths.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Informations du défunt -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-account-outline mdi-20px me-2"></i>
                Informations du défunt
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                       id="first_name" name="first_name" placeholder="Prénom(s)" 
                       value="{{ old('first_name') }}" required>
                <label for="first_name">Prénom(s) <span class="text-danger">*</span></label>
                @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                       id="last_name" name="last_name" placeholder="Nom de famille" 
                       value="{{ old('last_name') }}" required>
                <label for="last_name">Nom de famille <span class="text-danger">*</span></label>
                @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('gender') is-invalid @enderror" 
                        id="gender" name="gender" required>
                  <option value="">Sélectionner...</option>
                  <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                  <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
                <label for="gender">Sexe <span class="text-danger">*</span></label>
                @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                       id="birth_date" name="birth_date" 
                       value="{{ old('birth_date') }}" required>
                <label for="birth_date">Date de naissance <span class="text-danger">*</span></label>
                @error('birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                       id="birth_place" name="birth_place" placeholder="Lieu de naissance" 
                       value="{{ old('birth_place') }}" required>
                <label for="birth_place">Lieu de naissance <span class="text-danger">*</span></label>
                @error('birth_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('nationality') is-invalid @enderror" 
                       id="nationality" name="nationality" placeholder="Nationalité" 
                       value="{{ old('nationality', 'Sénégalaise') }}" required>
                <label for="nationality">Nationalité <span class="text-danger">*</span></label>
                @error('nationality')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations du décès -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-calendar-remove mdi-20px me-2"></i>
                Informations du décès
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('death_date') is-invalid @enderror" 
                       id="death_date" name="death_date" 
                       value="{{ old('death_date') }}" required>
                <label for="death_date">Date du décès <span class="text-danger">*</span></label>
                @error('death_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="time" class="form-control @error('death_time') is-invalid @enderror" 
                       id="death_time" name="death_time" 
                       value="{{ old('death_time') }}">
                <label for="death_time">Heure du décès</label>
                @error('death_time')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('death_place') is-invalid @enderror" 
                       id="death_place" name="death_place" placeholder="Lieu du décès" 
                       value="{{ old('death_place') }}" required>
                <label for="death_place">Lieu du décès <span class="text-danger">*</span></label>
                @error('death_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('death_cause_type') is-invalid @enderror" 
                        id="death_cause_type" name="death_cause_type" required>
                  <option value="">Sélectionner...</option>
                  <option value="naturelle" {{ old('death_cause_type') == 'naturelle' ? 'selected' : '' }}>Mort naturelle</option>
                  <option value="accidentelle" {{ old('death_cause_type') == 'accidentelle' ? 'selected' : '' }}>Mort accidentelle</option>
                  <option value="violente" {{ old('death_cause_type') == 'violente' ? 'selected' : '' }}>Mort violente</option>
                  <option value="inconnue" {{ old('death_cause_type') == 'inconnue' ? 'selected' : '' }}>Cause inconnue</option>
                </select>
                <label for="death_cause_type">Type de décès <span class="text-danger">*</span></label>
                @error('death_cause_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-12 mb-3">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('death_cause_details') is-invalid @enderror" 
                          id="death_cause_details" name="death_cause_details" 
                          placeholder="Détails sur la cause du décès" style="height: 100px">{{ old('death_cause_details') }}</textarea>
                <label for="death_cause_details">Cause détaillée du décès</label>
                @error('death_cause_details')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations du déclarant -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-account-voice mdi-20px me-2"></i>
                Informations du déclarant
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('declarant_first_name') is-invalid @enderror" 
                       id="declarant_first_name" name="declarant_first_name" placeholder="Prénom du déclarant" 
                       value="{{ old('declarant_first_name') }}" required>
                <label for="declarant_first_name">Prénom du déclarant <span class="text-danger">*</span></label>
                @error('declarant_first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('declarant_last_name') is-invalid @enderror" 
                       id="declarant_last_name" name="declarant_last_name" placeholder="Nom du déclarant" 
                       value="{{ old('declarant_last_name') }}" required>
                <label for="declarant_last_name">Nom du déclarant <span class="text-danger">*</span></label>
                @error('declarant_last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('declarant_relationship') is-invalid @enderror" 
                        id="declarant_relationship" name="declarant_relationship" required>
                  <option value="">Sélectionner...</option>
                  <option value="conjoint" {{ old('declarant_relationship') == 'conjoint' ? 'selected' : '' }}>Conjoint(e)</option>
                  <option value="enfant" {{ old('declarant_relationship') == 'enfant' ? 'selected' : '' }}>Enfant</option>
                  <option value="parent" {{ old('declarant_relationship') == 'parent' ? 'selected' : '' }}>Parent</option>
                  <option value="frere_soeur" {{ old('declarant_relationship') == 'frere_soeur' ? 'selected' : '' }}>Frère/Sœur</option>
                  <option value="autre_famille" {{ old('declarant_relationship') == 'autre_famille' ? 'selected' : '' }}>Autre membre de la famille</option>
                  <option value="medecin" {{ old('declarant_relationship') == 'medecin' ? 'selected' : '' }}>Médecin</option>
                  <option value="autorite" {{ old('declarant_relationship') == 'autorite' ? 'selected' : '' }}>Autorité publique</option>
                  <option value="autre" {{ old('declarant_relationship') == 'autre' ? 'selected' : '' }}>Autre</option>
                </select>
                <label for="declarant_relationship">Lien avec le défunt <span class="text-danger">*</span></label>
                @error('declarant_relationship')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="tel" class="form-control @error('declarant_phone') is-invalid @enderror" 
                       id="declarant_phone" name="declarant_phone" placeholder="Téléphone du déclarant" 
                       value="{{ old('declarant_phone') }}">
                <label for="declarant_phone">Téléphone du déclarant</label>
                @error('declarant_phone')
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
              <label class="form-label">Certificat médical de décès <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('medical_certificate') is-invalid @enderror" 
                     id="medical_certificate" name="medical_certificate" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('medical_certificate')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pièce d'identité du défunt</label>
              <input type="file" class="form-control @error('identity_document') is-invalid @enderror" 
                     id="identity_document" name="identity_document" 
                     accept=".pdf,.jpg,.jpeg,.png">
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('identity_document')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Livret de famille (si applicable)</label>
              <input type="file" class="form-control @error('family_book') is-invalid @enderror" 
                     id="family_book" name="family_book" 
                     accept=".pdf,.jpg,.jpeg,.png">
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('family_book')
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
                Enregistrer l'acte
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
  // Initialisation des composants
  initializeComponents();
  
  // Validation du formulaire
  setupFormValidation();
  
  // Auto-save
  setupAutoSave();
  
  // Gestion des dates
  setupDateValidation();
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
    flatpickr('#birth_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
    
    flatpickr('#death_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
  }
}

function setupFormValidation() {
  const form = document.getElementById('deathForm');
  
  if (typeof FormValidation !== 'undefined') {
    FormValidation.formValidation(form, {
      fields: {
        first_name: {
          validators: {
            notEmpty: {
              message: 'Le prénom est obligatoire'
            },
            stringLength: {
              min: 2,
              max: 100,
              message: 'Le prénom doit contenir entre 2 et 100 caractères'
            }
          }
        },
        last_name: {
          validators: {
            notEmpty: {
              message: 'Le nom de famille est obligatoire'
            },
            stringLength: {
              min: 2,
              max: 100,
              message: 'Le nom doit contenir entre 2 et 100 caractères'
            }
          }
        },
        death_date: {
          validators: {
            notEmpty: {
              message: 'La date de décès est obligatoire'
            },
            date: {
              format: 'YYYY-MM-DD',
              message: 'Format de date invalide'
            }
          }
        },
        medical_certificate: {
          validators: {
            notEmpty: {
              message: 'Le certificat médical est obligatoire'
            },
            file: {
              extension: 'pdf,jpg,jpeg,png',
              type: 'application/pdf,image/jpeg,image/png',
              maxSize: 5242880, // 5MB
              message: 'Fichier invalide (PDF, JPG, PNG max 5MB)'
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
  const form = document.getElementById('deathForm');
  
  function autoSave() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
      const formData = new FormData(form);
      formData.append('_token', '{{ csrf_token() }}');
      formData.append('auto_save', '1');
      
      // Sauvegarder en localStorage comme fallback
      const formObject = {};
      for (let [key, value] of formData.entries()) {
        if (key !== '_token' && key !== 'auto_save' && typeof value === 'string') {
          formObject[key] = value;
        }
      }
      localStorage.setItem('death_form_draft', JSON.stringify(formObject));
      
      console.log('Brouillon sauvegardé automatiquement');
    }, 3000);
  }
  
  // Surveiller les changements
  form.addEventListener('input', autoSave);
  form.addEventListener('change', autoSave);
  
  // Bouton sauvegarde manuelle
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
  
  // Restaurer le brouillon au chargement
  const savedDraft = localStorage.getItem('death_form_draft');
  if (savedDraft) {
    try {
      const draftData = JSON.parse(savedDraft);
      Object.keys(draftData).forEach(key => {
        const field = form.querySelector(`[name="${key}"]`);
        if (field && !field.value) {
          field.value = draftData[key];
        }
      });
    } catch (e) {
      console.error('Erreur lors de la restauration du brouillon:', e);
    }
  }
}

function setupDateValidation() {
  const birthDate = document.getElementById('birth_date');
  const deathDate = document.getElementById('death_date');
  
  function validateDates() {
    if (birthDate.value && deathDate.value) {
      const birth = new Date(birthDate.value);
      const death = new Date(deathDate.value);
      
      if (death < birth) {
        deathDate.setCustomValidity('La date de décès ne peut pas être antérieure à la date de naissance');
      } else {
        deathDate.setCustomValidity('');
      }
    }
  }
  
  birthDate.addEventListener('change', validateDates);
  deathDate.addEventListener('change', validateDates);
}

// Nettoyage au départ de la page
window.addEventListener('beforeunload', function() {
  // Garder le brouillon pour une session future
  // localStorage.removeItem('death_form_draft');
});
</script>
@endsection
