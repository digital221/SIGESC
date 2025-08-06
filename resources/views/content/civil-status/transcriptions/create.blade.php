@extends('layouts/contentLayoutMaster')

@section('title', 'Nouvelle Transcription - SIGESC')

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
  <span class="text-muted fw-light">État Civil / Transcriptions /</span> Nouvelle Transcription
</h4>

<div class="alert alert-info d-flex align-items-center" role="alert">
  <i class="mdi mdi-file-sync-outline mdi-24px me-2"></i>
  <div>
    <h6 class="alert-heading mb-1">Transcription d'acte étranger</h6>
    <p class="mb-0">Transcription d'un acte d'état civil établi à l'étranger dans les registres consulaires sénégalais</p>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-file-sync mdi-24px me-2"></i>
          Demande de transcription
        </h5>
        <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
          <i class="mdi mdi-arrow-left mdi-16px me-1"></i>Retour
        </button>
      </div>
      
      <div class="card-body">
        <form id="transcriptionForm" action="{{ route('civil-status.transcriptions.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Type d'acte à transcrire -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-file-document-outline mdi-20px me-2"></i>Acte à transcrire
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
                  <option value="divorce" {{ old('document_type') == 'divorce' ? 'selected' : '' }}>Jugement de divorce</option>
                </select>
                <label for="document_type">Type d'acte <span class="text-danger">*</span></label>
                @error('document_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('foreign_document_number') is-invalid @enderror" 
                       id="foreign_document_number" name="foreign_document_number" placeholder="Numéro de l'acte étranger" 
                       value="{{ old('foreign_document_number') }}" required>
                <label for="foreign_document_number">Numéro de l'acte étranger <span class="text-danger">*</span></label>
                @error('foreign_document_number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('foreign_document_date') is-invalid @enderror" 
                       id="foreign_document_date" name="foreign_document_date" 
                       value="{{ old('foreign_document_date') }}" required>
                <label for="foreign_document_date">Date de l'acte étranger <span class="text-danger">*</span></label>
                @error('foreign_document_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('issuing_country') is-invalid @enderror" 
                       id="issuing_country" name="issuing_country" placeholder="Pays émetteur" 
                       value="{{ old('issuing_country') }}" required>
                <label for="issuing_country">Pays émetteur <span class="text-danger">*</span></label>
                @error('issuing_country')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('issuing_authority') is-invalid @enderror" 
                       id="issuing_authority" name="issuing_authority" placeholder="Autorité émettrice" 
                       value="{{ old('issuing_authority') }}" required>
                <label for="issuing_authority">Autorité émettrice <span class="text-danger">*</span></label>
                @error('issuing_authority')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('issuing_city') is-invalid @enderror" 
                       id="issuing_city" name="issuing_city" placeholder="Ville d'émission" 
                       value="{{ old('issuing_city') }}" required>
                <label for="issuing_city">Ville d'émission <span class="text-danger">*</span></label>
                @error('issuing_city')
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
                Personne concernée par l'acte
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
                <input type="date" class="form-control @error('person_birth_date') is-invalid @enderror" 
                       id="person_birth_date" name="person_birth_date" 
                       value="{{ old('person_birth_date') }}" required>
                <label for="person_birth_date">Date de naissance <span class="text-danger">*</span></label>
                @error('person_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('person_birth_place') is-invalid @enderror" 
                       id="person_birth_place" name="person_birth_place" placeholder="Lieu de naissance" 
                       value="{{ old('person_birth_place') }}" required>
                <label for="person_birth_place">Lieu de naissance <span class="text-danger">*</span></label>
                @error('person_birth_place')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('person_nationality') is-invalid @enderror" 
                        id="person_nationality" name="person_nationality" required>
                  <option value="">Sélectionner...</option>
                  <option value="senegalaise" {{ old('person_nationality') == 'senegalaise' ? 'selected' : '' }}>Sénégalaise</option>
                  <option value="double" {{ old('person_nationality') == 'double' ? 'selected' : '' }}>Double nationalité</option>
                  <option value="autre" {{ old('person_nationality') == 'autre' ? 'selected' : '' }}>Autre</option>
                </select>
                <label for="person_nationality">Nationalité <span class="text-danger">*</span></label>
                @error('person_nationality')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('person_passport_number') is-invalid @enderror" 
                       id="person_passport_number" name="person_passport_number" placeholder="Numéro de passeport" 
                       value="{{ old('person_passport_number') }}">
                <label for="person_passport_number">Numéro de passeport sénégalais</label>
                @error('person_passport_number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Motif de la transcription -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-help-circle-outline mdi-20px me-2"></i>
                Motif de la transcription
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('transcription_reason') is-invalid @enderror" 
                        id="transcription_reason" name="transcription_reason" required>
                  <option value="">Sélectionner...</option>
                  <option value="nationalite" {{ old('transcription_reason') == 'nationalite' ? 'selected' : '' }}>Acquisition de nationalité</option>
                  <option value="mariage" {{ old('transcription_reason') == 'mariage' ? 'selected' : '' }}>Mariage avec un(e) Sénégalais(e)</option>
                  <option value="filiation" {{ old('transcription_reason') == 'filiation' ? 'selected' : '' }}>Filiation sénégalaise</option>
                  <option value="residence" {{ old('transcription_reason') == 'residence' ? 'selected' : '' }}>Résidence au Sénégal</option>
                  <option value="administratif" {{ old('transcription_reason') == 'administratif' ? 'selected' : '' }}>Besoin administratif</option>
                  <option value="autre" {{ old('transcription_reason') == 'autre' ? 'selected' : '' }}>Autre motif</option>
                </select>
                <label for="transcription_reason">Motif de transcription <span class="text-danger">*</span></label>
                @error('transcription_reason')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-12 mb-3">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('transcription_justification') is-invalid @enderror" 
                          id="transcription_justification" name="transcription_justification" 
                          placeholder="Justification détaillée" style="height: 100px" required>{{ old('transcription_justification') }}</textarea>
                <label for="transcription_justification">Justification détaillée <span class="text-danger">*</span></label>
                @error('transcription_justification')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Informations du demandeur -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-account-voice mdi-20px me-2"></i>
                Informations du demandeur
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('applicant_first_name') is-invalid @enderror" 
                       id="applicant_first_name" name="applicant_first_name" placeholder="Prénom du demandeur" 
                       value="{{ old('applicant_first_name') }}" required>
                <label for="applicant_first_name">Prénom du demandeur <span class="text-danger">*</span></label>
                @error('applicant_first_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('applicant_last_name') is-invalid @enderror" 
                       id="applicant_last_name" name="applicant_last_name" placeholder="Nom du demandeur" 
                       value="{{ old('applicant_last_name') }}" required>
                <label for="applicant_last_name">Nom du demandeur <span class="text-danger">*</span></label>
                @error('applicant_last_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('applicant_relationship') is-invalid @enderror" 
                        id="applicant_relationship" name="applicant_relationship" required>
                  <option value="">Sélectionner...</option>
                  <option value="interesse" {{ old('applicant_relationship') == 'interesse' ? 'selected' : '' }}>Personne intéressée</option>
                  <option value="conjoint" {{ old('applicant_relationship') == 'conjoint' ? 'selected' : '' }}>Conjoint(e)</option>
                  <option value="parent" {{ old('applicant_relationship') == 'parent' ? 'selected' : '' }}>Parent</option>
                  <option value="enfant" {{ old('applicant_relationship') == 'enfant' ? 'selected' : '' }}>Enfant</option>
                  <option value="representant" {{ old('applicant_relationship') == 'representant' ? 'selected' : '' }}>Représentant légal</option>
                  <option value="avocat" {{ old('applicant_relationship') == 'avocat' ? 'selected' : '' }}>Avocat</option>
                </select>
                <label for="applicant_relationship">Lien avec la personne <span class="text-danger">*</span></label>
                @error('applicant_relationship')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="tel" class="form-control @error('applicant_phone') is-invalid @enderror" 
                       id="applicant_phone" name="applicant_phone" placeholder="Téléphone" 
                       value="{{ old('applicant_phone') }}" required>
                <label for="applicant_phone">Téléphone <span class="text-danger">*</span></label>
                @error('applicant_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <div class="form-floating form-floating-outline">
                <input type="email" class="form-control @error('applicant_email') is-invalid @enderror" 
                       id="applicant_email" name="applicant_email" placeholder="Email" 
                       value="{{ old('applicant_email') }}">
                <label for="applicant_email">Email</label>
                @error('applicant_email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Documents requis -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold mb-3">
                <i class="mdi mdi-file-document-multiple mdi-20px me-2"></i>
                Documents requis
              </h6>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Acte étranger original <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('foreign_document') is-invalid @enderror" 
                     id="foreign_document" name="foreign_document" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5MB)</div>
              @error('foreign_document')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Traduction certifiée <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('certified_translation') is-invalid @enderror" 
                     id="certified_translation" name="certified_translation" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Traduction certifiée par un traducteur assermenté</div>
              @error('certified_translation')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Apostille ou légalisation <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('apostille_legalization') is-invalid @enderror" 
                     id="apostille_legalization" name="apostille_legalization" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Apostille de La Haye ou légalisation consulaire</div>
              @error('apostille_legalization')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pièce d'identité du demandeur <span class="text-danger">*</span></label>
              <input type="file" class="form-control @error('applicant_identity') is-invalid @enderror" 
                     id="applicant_identity" name="applicant_identity" 
                     accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="form-text">Passeport, CNI ou titre de séjour</div>
              @error('applicant_identity')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Justificatifs de nationalité</label>
              <input type="file" class="form-control @error('nationality_proof') is-invalid @enderror" 
                     id="nationality_proof" name="nationality_proof[]" 
                     accept=".pdf,.jpg,.jpeg,.png" multiple>
              <div class="form-text">Documents prouvant la nationalité sénégalaise</div>
              @error('nationality_proof')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Autres documents</label>
              <input type="file" class="form-control @error('other_documents') is-invalid @enderror" 
                     id="other_documents" name="other_documents[]" 
                     accept=".pdf,.jpg,.jpeg,.png" multiple>
              <div class="form-text">Documents complémentaires</div>
              @error('other_documents')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Déclaration -->
          <div class="row mb-4">
            <div class="col-12">
              <div class="card border-info">
                <div class="card-body">
                  <h6 class="card-title text-info">
                    <i class="mdi mdi-shield-check-outline mdi-20px me-2"></i>
                    Déclaration et engagements
                  </h6>
                  
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('declaration_accuracy') is-invalid @enderror" 
                           type="checkbox" id="declaration_accuracy" name="declaration_accuracy" 
                           value="1" {{ old('declaration_accuracy') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="declaration_accuracy">
                      Je certifie l'authenticité de l'acte étranger et la véracité des informations fournies.
                    </label>
                    @error('declaration_accuracy')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  <div class="form-check mb-3">
                    <input class="form-check-input @error('legal_consequences') is-invalid @enderror" 
                           type="checkbox" id="legal_consequences" name="legal_consequences" 
                           value="1" {{ old('legal_consequences') ? 'checked' : '' }} required>
                    <label class="form-check-label" for="legal_consequences">
                      Je comprends que cette transcription aura la même valeur juridique qu'un acte établi au Sénégal.
                    </label>
                    @error('legal_consequences')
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
              
              <button type="submit" class="btn btn-info">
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
    flatpickr('#foreign_document_date, #person_birth_date', {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
      locale: 'fr'
    });
  }
  
  // Auto-save
  let autoSaveTimer;
  const form = document.getElementById('transcriptionForm');
  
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
      
      localStorage.setItem('transcription_form_draft', JSON.stringify(formObject));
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
