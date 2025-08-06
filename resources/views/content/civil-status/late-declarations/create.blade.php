@extends('layouts/contentLayoutMaster')

@section('title', 'Nouvelle Déclaration Tardive - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">État Civil / Déclarations Tardives /</span> Nouvelle Déclaration
</h4>

<div class="alert alert-warning d-flex align-items-center" role="alert">
  <i class="mdi mdi-clock-alert-outline mdi-24px me-2"></i>
  <div>
    <h6 class="alert-heading mb-1">Déclaration tardive d'état civil</h6>
    <p class="mb-0">Déclaration d'un événement d'état civil après les délais légaux (naissance, décès, etc.)</p>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-clock-outline mdi-24px me-2"></i>
          Déclaration tardive
        </h5>
        <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
          <i class="mdi mdi-arrow-left mdi-16px me-1"></i>Retour
        </button>
      </div>
      
      <div class="card-body">
        <form id="lateDeclarationForm" action="{{ route('civil-status.late-declarations.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Type d'événement -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-format-list-bulleted mdi-20px me-2"></i>Type d'événement
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('event_type') is-invalid @enderror" 
                        id="event_type" name="event_type" required>
                  <option value="">Sélectionner...</option>
                  <option value="naissance" {{ old('event_type') == 'naissance' ? 'selected' : '' }}>Naissance tardive</option>
                  <option value="deces" {{ old('event_type') == 'deces' ? 'selected' : '' }}>Décès tardif</option>
                  <option value="mariage" {{ old('event_type') == 'mariage' ? 'selected' : '' }}>Mariage tardif</option>
                </select>
                <label for="event_type">Type d'événement <span class="text-danger">*</span></label>
                @error('event_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('event_date') is-invalid @enderror" 
                       id="event_date" name="event_date" 
                       value="{{ old('event_date') }}" required>
                <label for="event_date">Date de l'événement <span class="text-danger">*</span></label>
                @error('event_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('declaration_date') is-invalid @enderror" 
                       id="declaration_date" name="declaration_date" 
                       value="{{ old('declaration_date', date('Y-m-d')) }}" required>
                <label for="declaration_date">Date de déclaration <span class="text-danger">*</span></label>
                @error('declaration_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="number" class="form-control @error('delay_days') is-invalid @enderror" 
                       id="delay_days" name="delay_days" placeholder="Nombre de jours de retard" 
                       value="{{ old('delay_days') }}" readonly>
                <label for="delay_days">Retard (jours)</label>
                @error('delay_days')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations de la personne concernée -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-account-outline mdi-20px me-2"></i>
                Personne concernée
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('person_first_name') is-invalid @enderror" 
                       id="person_first_name" name="person_first_name" placeholder="Prénom(s)" 
                       value="{{ old('person_first_name') }}" required>
                <label for="person_first_name">Prénom(s) <span class="text-danger">*</span></label>
                @error('person_first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('person_last_name') is-invalid @enderror" 
                       id="person_last_name" name="person_last_name" placeholder="Nom de famille" 
                       value="{{ old('person_last_name') }}" required>
                <label for="person_last_name">Nom de famille <span class="text-danger">*</span></label>
                @error('person_last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('person_gender') is-invalid @enderror" 
                        id="person_gender" name="person_gender" required>
                  <option value="">Sélectionner...</option>
                  <option value="M" {{ old('person_gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                  <option value="F" {{ old('person_gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
                <label for="person_gender">Sexe <span class="text-danger">*</span></label>
                @error('person_gender')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('event_place') is-invalid @enderror" 
                       id="event_place" name="event_place" placeholder="Lieu de l'événement" 
                       value="{{ old('event_place') }}" required>
                <label for="event_place">Lieu de l'événement <span class="text-danger">*</span></label>
                @error('event_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Motif du retard -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-help-circle-outline mdi-20px me-2"></i>
                Justification du retard
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('delay_reason') is-invalid @enderror" 
                        id="delay_reason" name="delay_reason" required>
                  <option value="">Sélectionner...</option>
                  <option value="ignorance_loi" {{ old('delay_reason') == 'ignorance_loi' ? 'selected' : '' }}>Ignorance de la loi</option>
                  <option value="eloignement" {{ old('delay_reason') == 'eloignement' ? 'selected' : '' }}>Éloignement géographique</option>
                  <option value="maladie" {{ old('delay_reason') == 'maladie' ? 'selected' : '' }}>Maladie</option>
                  <option value="voyage" {{ old('delay_reason') == 'voyage' ? 'selected' : '' }}>Voyage à l'étranger</option>
                  <option value="force_majeure" {{ old('delay_reason') == 'force_majeure' ? 'selected' : '' }}>Force majeure</option>
                  <option value="negligence" {{ old('delay_reason') == 'negligence' ? 'selected' : '' }}>Négligence</option>
                  <option value="autre" {{ old('delay_reason') == 'autre' ? 'selected' : '' }}>Autre motif</option>
                </select>
                <label for="delay_reason">Motif du retard <span class="text-danger">*</span></label>
                @error('delay_reason')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-12 mb-3">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('delay_explanation') is-invalid @enderror" 
                          id="delay_explanation" name="delay_explanation" 
                          placeholder="Explication détaillée du retard" style="height: 120px" required>{{ old('delay_explanation') }}</textarea>
                <label for="delay_explanation">Explication détaillée <span class="text-danger">*</span></label>
                @error('delay_explanation')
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
                  <option value="interesse" {{ old('declarant_relationship') == 'interesse' ? 'selected' : '' }}>Personne intéressée</option>
                  <option value="parent" {{ old('declarant_relationship') == 'parent' ? 'selected' : '' }}>Parent</option>
                  <option value="conjoint" {{ old('declarant_relationship') == 'conjoint' ? 'selected' : '' }}>Conjoint(e)</option>
                  <option value="enfant" {{ old('declarant_relationship') == 'enfant' ? 'selected' : '' }}>Enfant</option>
                  <option value="representant" {{ old('declarant_relationship') == 'representant' ? 'selected' : '' }}>Représentant légal</option>
                  <option value="autorite" {{ old('declarant_relationship') == 'autorite' ? 'selected' : '' }}>Autorité publique</option>
                  <option value="autre" {{ old('declarant_relationship') == 'autre' ? 'selected' : '' }}>Autre</option>
                </select>
                <label for="declarant_relationship">Lien avec la personne <span class="text-danger">*</span></label>
                @error('declarant_relationship')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="tel" class="form-control @error('declarant_phone') is-invalid @enderror" 
                       id="declarant_phone" name="declarant_phone" placeholder="Téléphone" 
                       value="{{ old('declarant_phone') }}" required>
                <label for="declarant_phone">Téléphone <span class="text-danger">*</span></label>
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
              <label class="form-label">Pièce d'identité du déclarant <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('declarant_identity') is-invalid @enderror" 
                     id="declarant_identity" name="declarant_identity" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('declarant_identity')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Documents justificatifs du retard <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('delay_justification_docs') is-invalid @enderror" 
                     id="delay_justification_docs" name="delay_justification_docs[]" 
                     accept=".pdf,.jpg,.jpeg,.png" multiple required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB chacun)</div>
              @error('delay_justification_docs')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Témoignages et attestations</label>
              <input type="file" class="form-control @error('testimonies') is-invalid @enderror" 
                     id="testimonies" name="testimonies[]" 
                     accept=".pdf,.jpg,.jpeg,.png" multiple>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB chacun)</div>
              @error('testimonies')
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

          <!-- Déclaration -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="card border-warning">
                <div class="card-body">
                  <h6 class="card-title text-warning">
                    <i class="mdi mdi-shield-check-outline mdi-20px me-2"></i>
                    Déclaration sur l'honneur
                  </h6>
                  
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('declaration_accuracy') is-invalid @enderror" 
                           type="checkbox" id="declaration_accuracy" name="declaration_accuracy" 
                           value="1" {{ old('declaration_accuracy') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="declaration_accuracy">
                      Je déclare sur l'honneur que les informations fournies sont exactes et que 
                      les motifs du retard sont véridiques et justifiés.
                    </label>
                    @error('declaration_accuracy')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('penalty_acknowledgment') is-invalid @enderror" 
                           type="checkbox" id="penalty_acknowledgment" name="penalty_acknowledgment" 
                           value="1" {{ old('penalty_acknowledgment') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="penalty_acknowledgment">
                      Je comprends que cette déclaration tardive peut entraîner des pénalités 
                      financières selon la réglementation en vigueur.
                    </label>
                    @error('penalty_acknowledgment')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
              <i class="mdi mdi-arrow-left mdi-16px me-1"></i>Annuler
            </button>
            
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-primary" id="saveDraftBtn">
                <i class="mdi mdi-content-save-outline mdi-16px me-1"></i>Sauvegarder brouillon
              </button>
              
              <button type="submit" class="btn btn-warning">
                <i class="mdi mdi-check mdi-16px me-1"></i>Soumettre la déclaration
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
  setupDelayCalculation();
  setupAutoSave();
});

function initializeComponents() {
  // Select2
  if (typeof $.fn.select2 !== 'undefined') {
    $('.form-select').select2({
      placeholder: 'Sélectionner une option',
      allowClear: true
    });
  }
  
  // Flatpickr
  if (typeof flatpickr !== 'undefined') {
    flatpickr('#event_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
    
    flatpickr('#declaration_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
  }
}

function setupDelayCalculation() {
  const eventDate = document.getElementById('event_date');
  const declarationDate = document.getElementById('declaration_date');
  const delayDays = document.getElementById('delay_days');
  const eventType = document.getElementById('event_type');
  
  function calculateDelay() {
    if (eventDate.value && declarationDate.value && eventType.value) {
      const event = new Date(eventDate.value);
      const declaration = new Date(declarationDate.value);
      
      // Délais légaux selon le type d'événement
      const legalDelays = {
        'naissance': 30, // 30 jours pour les naissances
        'deces': 3,      // 3 jours pour les décès
        'mariage': 30    // 30 jours pour les mariages
      };
      
      const legalDelay = legalDelays[eventType.value] || 30;
      const eventPlusLegal = new Date(event);
      eventPlusLegal.setDate(eventPlusLegal.getDate() + legalDelay);
      
      if (declaration > eventPlusLegal) {
        const timeDiff = declaration.getTime() - eventPlusLegal.getTime();
        const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
        delayDays.value = daysDiff;
      } else {
        delayDays.value = 0;
      }
    }
  }
  
  eventDate.addEventListener('change', calculateDelay);
  declarationDate.addEventListener('change', calculateDelay);
  eventType.addEventListener('change', calculateDelay);
}

function setupAutoSave() {
  let autoSaveTimer;
  const form = document.getElementById('lateDeclarationForm');
  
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
      
      localStorage.setItem('late_declaration_form_draft', JSON.stringify(formObject));
      console.log('Brouillon sauvegardé automatiquement');
    }, 3000);
  }
  
  form.addEventListener('input', autoSave);
  form.addEventListener('change', autoSave);
  
  document.getElementById('saveDraftBtn').addEventListener('click', function() {
    autoSave();
    alert('Brouillon sauvegardé');
  });
}
</script>
@endsection
