@extends('layouts/contentLayoutMaster')

@section('title', 'Nouvelle Correction - SIGESC')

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
  <span class="text-muted fw-light">État Civil / Corrections /</span> Nouvelle Correction
</h4>

<div class="alert alert-warning d-flex align-items-center" role="alert">
  <i class="mdi mdi-alert-outline mdi-24px me-2"></i>
  <div>
    <h6 class="alert-heading mb-1">Correction d'acte d'état civil</h6>
    <p class="mb-0">Procédure pour corriger une erreur matérielle dans un acte d'état civil existant</p>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-file-edit-outline mdi-24px me-2"></i>
          Demande de correction
        </h5>
        <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
          <i class="mdi mdi-arrow-left mdi-16px me-1"></i>Retour
        </button>
      </div>
      
      <div class="card-body">
        <form id="correctionForm" action="{{ route('civil-status.corrections.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Acte à corriger -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-file-document-outline mdi-20px me-2"></i>Acte à corriger
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('document_type') is-invalid @enderror" 
                        id="document_type" name="document_type" required>
                  <option value="">Sélectionner...</option>
                  <option value="naissance" {{ old('document_type') == 'naissance' ? 'selected' : '' }}>Acte de naissance</option>
                  <option value="mariage" {{ old('document_type') == 'mariage' ? 'selected' : '' }}>Acte de mariage</option>
                  <option value="deces" {{ old('document_type') == 'deces' ? 'selected' : '' }}>Acte de décès</option>
                  <option value="reconnaissance" {{ old('document_type') == 'reconnaissance' ? 'selected' : '' }}>Acte de reconnaissance</option>
                </select>
                <label for="document_type">Type d'acte <span class="text-danger">*</span></label>
                @error('document_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('document_number') is-invalid @enderror" 
                       id="document_number" name="document_number" placeholder="Numéro de l'acte" 
                       value="{{ old('document_number') }}" required>
                <label for="document_number">Numéro de l'acte <span class="text-danger">*</span></label>
                @error('document_number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('document_date') is-invalid @enderror" 
                       id="document_date" name="document_date" 
                       value="{{ old('document_date') }}" required>
                <label for="document_date">Date de l'acte <span class="text-danger">*</span></label>
                @error('document_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('issuing_office') is-invalid @enderror" 
                       id="issuing_office" name="issuing_office" placeholder="Bureau émetteur" 
                       value="{{ old('issuing_office') }}" required>
                <label for="issuing_office">Bureau émetteur <span class="text-danger">*</span></label>
                @error('issuing_office')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Détails de la correction -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-pencil-outline mdi-20px me-2"></i>Détails de la correction
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('correction_type') is-invalid @enderror" 
                        id="correction_type" name="correction_type" required>
                  <option value="">Sélectionner...</option>
                  <option value="erreur_nom" {{ old('correction_type') == 'erreur_nom' ? 'selected' : '' }}>Erreur de nom/prénom</option>
                  <option value="erreur_date" {{ old('correction_type') == 'erreur_date' ? 'selected' : '' }}>Erreur de date</option>
                  <option value="erreur_lieu" {{ old('correction_type') == 'erreur_lieu' ? 'selected' : '' }}>Erreur de lieu</option>
                  <option value="erreur_filiation" {{ old('correction_type') == 'erreur_filiation' ? 'selected' : '' }}>Erreur de filiation</option>
                  <option value="erreur_orthographe" {{ old('correction_type') == 'erreur_orthographe' ? 'selected' : '' }}>Erreur d'orthographe</option>
                  <option value="omission" {{ old('correction_type') == 'omission' ? 'selected' : '' }}>Omission d'information</option>
                  <option value="autre" {{ old('correction_type') == 'autre' ? 'selected' : '' }}>Autre</option>
                </select>
                <label for="correction_type">Type de correction <span class="text-danger">*</span></label>
                @error('correction_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('correction_urgency') is-invalid @enderror" 
                        id="correction_urgency" name="correction_urgency" required>
                  <option value="">Sélectionner...</option>
                  <option value="normale" {{ old('correction_urgency') == 'normale' ? 'selected' : '' }}>Normale (15 jours)</option>
                  <option value="urgente" {{ old('correction_urgency') == 'urgente' ? 'selected' : '' }}>Urgente (5 jours)</option>
                  <option value="tres_urgente" {{ old('correction_urgency') == 'tres_urgente' ? 'selected' : '' }}>Très urgente (48h)</option>
                </select>
                <label for="correction_urgency">Urgence <span class="text-danger">*</span></label>
                @error('correction_urgency')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-12 mb-3">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('current_information') is-invalid @enderror" 
                          id="current_information" name="current_information" 
                          placeholder="Information actuelle (erronée)" style="height: 100px" required>{{ old('current_information') }}</textarea>
                <label for="current_information">Information actuelle (erronée) <span class="text-danger">*</span></label>
                @error('current_information')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-12 mb-3">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('corrected_information') is-invalid @enderror" 
                          id="corrected_information" name="corrected_information" 
                          placeholder="Information corrigée" style="height: 100px" required>{{ old('corrected_information') }}</textarea>
                <label for="corrected_information">Information corrigée <span class="text-danger">*</span></label>
                @error('corrected_information')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Documents justificatifs -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-file-document-multiple mdi-20px me-2"></i>Documents justificatifs
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Copie de l'acte à corriger <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('original_document') is-invalid @enderror" 
                     id="original_document" name="original_document" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('original_document')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Documents justificatifs <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('supporting_documents') is-invalid @enderror" 
                     id="supporting_documents" name="supporting_documents[]" 
                     accept=".pdf,.jpg,.jpeg,.png" multiple required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB chacun)</div>
              @error('supporting_documents')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Déclaration -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="card border-primary">
                <div class="card-body">
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('declaration_accuracy') is-invalid @enderror" 
                           type="checkbox" id="declaration_accuracy" name="declaration_accuracy" 
                           value="1" {{ old('declaration_accuracy') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="declaration_accuracy">
                      Je déclare sur l'honneur que les informations fournies sont exactes et complètes.
                    </label>
                    @error('declaration_accuracy')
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
              
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-check mdi-16px me-1"></i>Soumettre la demande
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
  // Select2
  if (typeof $.fn.select2 !== 'undefined') {
    $('.form-select').select2({
      placeholder: 'Sélectionner une option',
      allowClear: true
    });
  }
  
  // Flatpickr
  if (typeof flatpickr !== 'undefined') {
    flatpickr('#document_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
  }
  
  // Auto-save
  let autoSaveTimer;
  const form = document.getElementById('correctionForm');
  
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
      
      localStorage.setItem('correction_form_draft', JSON.stringify(formObject));
      console.log('Brouillon sauvegardé automatiquement');
    }, 3000);
  }
  
  form.addEventListener('input', autoSave);
  form.addEventListener('change', autoSave);
  
  document.getElementById('saveDraftBtn').addEventListener('click', function() {
    autoSave();
    alert('Brouillon sauvegardé');
  });
});
</script>
@endsection
