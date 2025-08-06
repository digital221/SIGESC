@extends('layouts/contentLayoutMaster')

@section('title', 'Nouvel Électeur - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/dropzone/dropzone.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Gestion Élections / Électeurs /</span> Nouvel Électeur
</h4>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Inscription d'un nouvel électeur</h5>
        <div>
          <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
            <i class="mdi mdi-arrow-left mdi-16px me-1"></i>
            Retour
          </button>
        </div>
      </div>
      
      <div class="card-body">
        <!-- Indicateur de progression -->
        <div class="bs-stepper wizard-numbered mt-2 mb-4">
          <div class="bs-stepper-header">
            <div class="step active" data-target="#step-personal">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle">1</span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title">Informations personnelles</span>
                  <span class="bs-stepper-subtitle">Identité de l'électeur</span>
                </span>
              </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#step-address">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle">2</span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title">Adresse</span>
                  <span class="bs-stepper-subtitle">Lieu de résidence</span>
                </span>
              </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#step-documents">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle">3</span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title">Documents</span>
                  <span class="bs-stepper-subtitle">Pièces justificatives</span>
                </span>
              </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#step-assignment">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle">4</span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title">Affectation</span>
                  <span class="bs-stepper-subtitle">Bureau de vote</span>
                </span>
              </button>
            </div>
          </div>
        </div>

        <form id="voterForm" action="{{ route('elections.voters.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Étape 1: Informations personnelles -->
          <div id="step-personal" class="content active">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Prénom" value="{{ old('first_name') }}" required>
                  <label for="first_name">Prénom <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Nom de famille" value="{{ old('last_name') }}" required>
                  <label for="last_name">Nom de famille <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                  <label for="email">Adresse email <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="tel" class="form-control" id="phone" name="phone" placeholder="Téléphone" value="{{ old('phone') }}">
                  <label for="phone">Numéro de téléphone</label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                  <label for="date_of_birth">Date de naissance <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" placeholder="Lieu de naissance" value="{{ old('place_of_birth') }}" required>
                  <label for="place_of_birth">Lieu de naissance <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <select class="form-select" id="nationality" name="nationality" required>
                    <option value="">Sélectionner...</option>
                    <option value="Sénégalaise" {{ old('nationality') == 'Sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                    <option value="Française" {{ old('nationality') == 'Française' ? 'selected' : '' }}>Française</option>
                    <option value="Double nationalité" {{ old('nationality') == 'Double nationalité' ? 'selected' : '' }}>Double nationalité</option>
                    <option value="Autre" {{ old('nationality') == 'Autre' ? 'selected' : '' }}>Autre</option>
                  </select>
                  <label for="nationality">Nationalité <span class="text-danger">*</span></label>
                </div>
              </div>
            </div>
          </div>

          <!-- Étape 2: Adresse -->
          <div id="step-address" class="content">
            <div class="row g-3">
              <div class="col-12">
                <div class="form-floating form-floating-outline">
                  <textarea class="form-control" id="address" name="address" placeholder="Adresse complète" style="height: 100px" required>{{ old('address') }}</textarea>
                  <label for="address">Adresse complète <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control" id="city" name="city" placeholder="Ville" value="{{ old('city') }}" required>
                  <label for="city">Ville <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control" id="country" name="country" placeholder="Pays" value="{{ old('country', 'France') }}" required>
                  <label for="country">Pays <span class="text-danger">*</span></label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control" id="postal_code" name="postal_code" placeholder="Code postal" value="{{ old('postal_code') }}">
                  <label for="postal_code">Code postal</label>
                </div>
              </div>
            </div>
          </div>

          <!-- Étape 3: Documents -->
          <div id="step-documents" class="content">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Pièce d'identité</label>
                <div class="dropzone" id="identity-dropzone">
                  <div class="dz-message">
                    <i class="mdi mdi-cloud-upload mdi-48px text-muted mb-2"></i>
                    <h6>Glissez votre pièce d'identité ici</h6>
                    <small class="text-muted">ou cliquez pour sélectionner (PDF, JPG, PNG - Max 5MB)</small>
                  </div>
                </div>
                <input type="file" name="identity_document" id="identity_document" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
              </div>
              
              <div class="col-md-6">
                <label class="form-label">Justificatif de domicile</label>
                <div class="dropzone" id="residence-dropzone">
                  <div class="dz-message">
                    <i class="mdi mdi-cloud-upload mdi-48px text-muted mb-2"></i>
                    <h6>Glissez votre justificatif de domicile ici</h6>
                    <small class="text-muted">ou cliquez pour sélectionner (PDF, JPG, PNG - Max 5MB)</small>
                  </div>
                </div>
                <input type="file" name="proof_of_residence" id="proof_of_residence" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
              </div>
              
              <div class="col-12">
                <div class="alert alert-info">
                  <i class="mdi mdi-information-outline me-2"></i>
                  <strong>Documents requis :</strong>
                  <ul class="mb-0 mt-2">
                    <li>Pièce d'identité valide (passeport, carte d'identité, carte consulaire)</li>
                    <li>Justificatif de domicile récent (facture, attestation, bail)</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Étape 4: Affectation -->
          <div id="step-assignment" class="content">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <select class="form-select" id="consular_card_id" name="consular_card_id">
                    <option value="">Aucune carte consulaire liée</option>
                    <!-- Les cartes seront chargées dynamiquement -->
                  </select>
                  <label for="consular_card_id">Carte consulaire (optionnel)</label>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <select class="form-select" id="voting_station_id" name="voting_station_id">
                    <option value="">Assignation automatique</option>
                    @foreach($votingStations as $station)
                    <option value="{{ $station->id }}" {{ old('voting_station_id') == $station->id ? 'selected' : '' }}>
                      {{ $station->name }} ({{ $station->address }})
                    </option>
                    @endforeach
                  </select>
                  <label for="voting_station_id">Bureau de vote</label>
                </div>
              </div>
              
              <div class="col-12">
                <div class="form-floating form-floating-outline">
                  <textarea class="form-control" id="notes" name="notes" placeholder="Notes" style="height: 80px">{{ old('notes') }}</textarea>
                  <label for="notes">Notes (optionnel)</label>
                </div>
              </div>
              
              <div class="col-12">
                <div class="alert alert-warning">
                  <i class="mdi mdi-alert-outline me-2"></i>
                  <strong>Information :</strong> L'électeur sera créé avec le statut "En attente" et devra être approuvé par un administrateur avant de pouvoir participer aux élections.
                </div>
              </div>
            </div>
          </div>

          <!-- Boutons de navigation -->
          <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-outline-secondary" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
              <i class="mdi mdi-arrow-left mdi-16px me-1"></i>
              Précédent
            </button>
            
            <div class="ms-auto">
              <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">
                Suivant
                <i class="mdi mdi-arrow-right mdi-16px ms-1"></i>
              </button>
              
              <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                <i class="mdi mdi-check mdi-16px me-1"></i>
                Enregistrer l'électeur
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
let currentStep = 0;
const steps = document.querySelectorAll('.content');
const stepButtons = document.querySelectorAll('.step');

// Initialisation
$(document).ready(function() {
  // Configuration des dropzones
  setupDropzones();
  
  // Validation du formulaire
  setupFormValidation();
  
  // Auto-save (optionnel)
  setupAutoSave();
  
  // Chargement des cartes consulaires par email
  $('#email').on('blur', function() {
    loadConsularCards($(this).val());
  });
});

function changeStep(direction) {
  // Validation avant de passer à l'étape suivante
  if (direction === 1 && !validateCurrentStep()) {
    return;
  }
  
  // Cacher l'étape actuelle
  steps[currentStep].classList.remove('active');
  stepButtons[currentStep].classList.remove('active');
  
  // Calculer la nouvelle étape
  currentStep += direction;
  
  // Afficher la nouvelle étape
  steps[currentStep].classList.add('active');
  stepButtons[currentStep].classList.add('active');
  
  // Gérer les boutons
  updateNavigationButtons();
}

function updateNavigationButtons() {
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const submitBtn = document.getElementById('submitBtn');
  
  // Bouton précédent
  prevBtn.style.display = currentStep === 0 ? 'none' : 'inline-block';
  
  // Boutons suivant/soumettre
  if (currentStep === steps.length - 1) {
    nextBtn.style.display = 'none';
    submitBtn.style.display = 'inline-block';
  } else {
    nextBtn.style.display = 'inline-block';
    submitBtn.style.display = 'none';
  }
}

function validateCurrentStep() {
  const currentStepElement = steps[currentStep];
  const requiredFields = currentStepElement.querySelectorAll('[required]');
  let isValid = true;
  
  requiredFields.forEach(field => {
    if (!field.value.trim()) {
      field.classList.add('is-invalid');
      isValid = false;
    } else {
      field.classList.remove('is-invalid');
    }
  });
  
  // Validation spécifique par étape
  switch(currentStep) {
    case 0: // Informations personnelles
      if (!validateEmail($('#email').val())) {
        $('#email').addClass('is-invalid');
        isValid = false;
      }
      break;
    case 1: // Adresse
      // Validation d'adresse si nécessaire
      break;
    case 2: // Documents
      // Validation des documents si nécessaire
      break;
  }
  
  return isValid;
}

function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

function setupDropzones() {
  // Dropzone pour pièce d'identité
  $('#identity-dropzone').on('click', function() {
    $('#identity_document').click();
  });
  
  $('#identity_document').on('change', function() {
    handleFileUpload(this, '#identity-dropzone');
  });
  
  // Dropzone pour justificatif de domicile
  $('#residence-dropzone').on('click', function() {
    $('#proof_of_residence').click();
  });
  
  $('#proof_of_residence').on('change', function() {
    handleFileUpload(this, '#residence-dropzone');
  });
}

function handleFileUpload(input, dropzoneSelector) {
  const file = input.files[0];
  if (file) {
    const dropzone = $(dropzoneSelector);
    dropzone.html(`
      <div class="d-flex align-items-center">
        <i class="mdi mdi-file-document mdi-24px text-success me-2"></i>
        <div>
          <h6 class="mb-0">${file.name}</h6>
          <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="removeFile('${input.id}', '${dropzoneSelector}')">
          <i class="mdi mdi-delete-outline"></i>
        </button>
      </div>
    `);
  }
}

function removeFile(inputId, dropzoneSelector) {
  document.getElementById(inputId).value = '';
  $(dropzoneSelector).html(`
    <div class="dz-message">
      <i class="mdi mdi-cloud-upload mdi-48px text-muted mb-2"></i>
      <h6>Glissez votre fichier ici</h6>
      <small class="text-muted">ou cliquez pour sélectionner</small>
    </div>
  `);
}

function setupFormValidation() {
  $('#voterForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!validateCurrentStep()) {
      return;
    }
    
    // Afficher le loader
    const submitBtn = $('#submitBtn');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="mdi mdi-loading mdi-spin mdi-16px me-1"></i>Enregistrement...').prop('disabled', true);
    
    // Soumettre le formulaire
    const formData = new FormData(this);
    
    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        if (response.success) {
          Swal.fire({
            title: 'Succès !',
            text: 'Électeur enregistré avec succès',
            icon: 'success'
          }).then(() => {
            window.location.href = '{{ route("elections.voters.index") }}';
          });
        }
      },
      error: function(xhr) {
        submitBtn.html(originalText).prop('disabled', false);
        
        if (xhr.status === 422) {
          // Erreurs de validation
          const errors = xhr.responseJSON.errors;
          Object.keys(errors).forEach(field => {
            $(`[name="${field}"]`).addClass('is-invalid');
          });
        }
        
        Swal.fire({
          title: 'Erreur',
          text: xhr.responseJSON?.message || 'Erreur lors de l\'enregistrement',
          icon: 'error'
        });
      }
    });
  });
}

function setupAutoSave() {
  // Auto-save toutes les 30 secondes
  setInterval(function() {
    const formData = $('#voterForm').serializeArray();
    localStorage.setItem('voter_form_draft', JSON.stringify(formData));
  }, 30000);
  
  // Restaurer les données au chargement
  const savedData = localStorage.getItem('voter_form_draft');
  if (savedData) {
    const data = JSON.parse(savedData);
    data.forEach(item => {
      $(`[name="${item.name}"]`).val(item.value);
    });
  }
}

function loadConsularCards(email) {
  if (!email) return;
  
  $.ajax({
    url: '/api/consular-cards/search',
    type: 'GET',
    data: { email: email },
    success: function(response) {
      const select = $('#consular_card_id');
      select.empty().append('<option value="">Aucune carte consulaire liée</option>');
      
      if (response.cards && response.cards.length > 0) {
        response.cards.forEach(card => {
          select.append(`<option value="${card.id}">${card.card_number} - ${card.first_name} ${card.last_name}</option>`);
        });
      }
    },
    error: function() {
      // Ignorer les erreurs de recherche
    }
  });
}

// Nettoyage au départ de la page
$(window).on('beforeunload', function() {
  localStorage.removeItem('voter_form_draft');
});
</script>
@endsection
