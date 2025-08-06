@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouveau Rendez-vous')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'
])
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-lg me-3">
                            <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                <i class="mdi mdi-calendar-plus-outline mdi-36px text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="card-title text-white mb-1">Nouveau Rendez-vous</h4>
                            <p class="card-text mb-0 opacity-75">
                                Planification d'un rendez-vous consulaire - Service SIGESC
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <!-- Indicateur de progression -->
                            <div class="d-flex align-items-center">
                                <span class="badge bg-white text-primary me-2" id="progress-badge">Étape 1/4</span>
                                <div class="progress bg-white bg-opacity-20" style="width: 120px; height: 6px;">
                                    <div class="progress-bar bg-white" id="progress-bar" role="progressbar" style="width: 25%"></div>
                                </div>
                            </div>
                            <!-- Auto-save indicator -->
                            <div class="d-flex align-items-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="autoSaveToggle" checked>
                                    <label class="form-check-label text-white" for="autoSaveToggle">Auto-save</label>
                                </div>
                                <span class="badge bg-success ms-2 d-none" id="saveIndicator">
                                    <i class="mdi mdi-content-save mdi-12px me-1"></i>Sauvegardé
                                </span>
                            </div>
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

    <!-- Information sur les créneaux -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <h6 class="alert-heading">
            <i class="mdi mdi-information-outline me-2"></i>Informations importantes
        </h6>
        <div class="row">
            <div class="col-md-4">
                <strong>Créneaux disponibles :</strong> 9h-17h
            </div>
            <div class="col-md-4">
                <strong>Durée moyenne :</strong> 30-45 minutes
            </div>
            <div class="col-md-4">
                <strong>Annulation :</strong> 24h à l'avance
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

  <!-- Formulaire principal -->
  <form id="appointmentForm" method="POST" action="{{ route('appointments.store') }}" enctype="multipart/form-data">
    @csrf
    
    <!-- Étape 1: Informations du citoyen -->
    <div class="row mb-4 form-step" id="step-1">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-account-outline me-2"></i>
              Étape 1: Informations du citoyen
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="text" id="citizenSearch" class="form-control" placeholder="Nom, email, téléphone, numéro de carte...">
                  <label for="citizenSearch">Rechercher un citoyen existant</label>
                </div>
                <div class="mt-2">
                  <button type="button" class="btn btn-outline-primary btn-sm" onclick="searchCitizen()">
                    <i class="mdi mdi-magnify me-1"></i>Rechercher
                  </button>
                </div>
                <div id="citizenSearchResults" class="mt-2"></div>
              </div>
              <div class="col-md-6">
                <div class="d-flex flex-column h-100">
                  <label class="form-label text-info">
                    <i class="mdi mdi-account-plus text-info me-1"></i>Ou créer un nouveau profil
                  </label>
                  <button type="button" class="btn btn-outline-success flex-grow-1" onclick="toggleNewCitizenForm()">
                    <i class="mdi mdi-account-plus me-1"></i>
                    Nouveau citoyen
                  </button>
                </div>
              </div>
            </div>

            <!-- Formulaire nouveau citoyen (masqué par défaut) -->
            <div id="newCitizenForm" class="mt-4 d-none">
              <hr>
              <h6 class="text-primary mb-3">
                <i class="mdi mdi-account-plus me-2"></i>
                Nouveau citoyen
              </h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="form-floating form-floating-outline">
                    <input type="text" name="citizen_name" class="form-control" id="citizen_name" placeholder="Nom complet" required>
                    <label for="citizen_name">Nom complet *</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating form-floating-outline">
                    <input type="email" name="citizen_email" class="form-control" id="citizen_email" placeholder="Email">
                    <label for="citizen_email">Email</label>
                  </div>
                </div>
              </div>
              <div class="row g-3 mt-1">
                <div class="col-md-6">
                  <div class="form-floating form-floating-outline">
                    <input type="tel" name="citizen_phone" class="form-control" id="citizen_phone" placeholder="Téléphone">
                    <label for="citizen_phone">Téléphone</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating form-floating-outline">
                    <input type="text" name="citizen_card_number" class="form-control" id="citizen_card_number" placeholder="Numéro de carte consulaire">
                    <label for="citizen_card_number">Numéro de carte consulaire</label>
                  </div>
                </div>
              </div>
            </div>

            <!-- Citoyen sélectionné -->
            <div id="selectedCitizen" class="mt-4 d-none">
              <div class="alert alert-success">
                <div class="d-flex align-items-center">
                  <i class="mdi mdi-check-circle me-2"></i>
                  <div>
                    <strong>Citoyen sélectionné:</strong>
                    <span id="selectedCitizenName"></span>
                    <br>
                    <small id="selectedCitizenDetails"></small>
                  </div>
                  <button type="button" class="btn btn-sm btn-outline-secondary ms-auto" onclick="clearSelectedCitizen()">
                    <i class="mdi mdi-close"></i>
                  </button>
                </div>
              </div>
              <input type="hidden" name="citizen_id" id="selectedCitizenId">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Étape 2: Service et créneaux -->
    <div class="row mb-4 form-step d-none" id="step-2">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-calendar-clock me-2"></i>
              Étape 2: Service et créneaux
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <select name="service_type" id="service_type" class="form-select" required>
                    <option value="">Sélectionner un service</option>
                    <option value="visa">Visa</option>
                    <option value="consular_card">Carte Consulaire</option>
                    <option value="civil_status">État Civil</option>
                    <option value="legalization">Légalisation</option>
                    <option value="passport">Passeport</option>
                    <option value="social_affairs">Affaires Sociales</option>
                    <option value="certificates">Certificats Consulaires</option>
                  </select>
                  <label for="service_type">Type de service *</label>
                </div>
                <small class="text-muted">
                  <i class="mdi mdi-information-outline text-info me-1"></i>
                  Sélectionnez le service consulaire souhaité
                </small>
              </div>
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <select name="priority" id="priority" class="form-select" onchange="calculateFees()">
                    <option value="normal">Normale</option>
                    <option value="urgent">Urgente (+20€)</option>
                    <option value="vip">VIP</option>
                  </select>
                  <label for="priority">Priorité</label>
                </div>
                <small class="text-muted">
                  <i class="mdi mdi-clock-outline text-warning me-1"></i>
                  Les frais d'urgence s'appliquent selon la priorité
                </small>
              </div>
            </div>

            <div class="row g-3 mt-2">
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <input type="date" name="preferred_date" id="preferred_date" class="form-control" required min="{{ date('Y-m-d') }}" onchange="loadAvailableSlots()">
                  <label for="preferred_date">Date souhaitée *</label>
                </div>
                <small class="text-muted">
                  <i class="mdi mdi-calendar-outline text-success me-1"></i>
                  Sélectionnez votre date de rendez-vous préférée
                </small>
              </div>
              <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                  <select name="booking_method" id="booking_method" class="form-select">
                    <option value="online">En ligne</option>
                    <option value="phone">Téléphone</option>
                    <option value="walk_in">Sur place</option>
                    <option value="agent">Par agent</option>
                  </select>
                  <label for="booking_method">Méthode de réservation</label>
                </div>
                <small class="text-muted">
                  <i class="mdi mdi-phone-outline text-primary me-1"></i>
                  Comment souhaitez-vous effectuer la réservation
                </small>
              </div>
            </div>

            <!-- Créneaux disponibles -->
            <div class="mt-4">
              <label class="form-label">Créneaux disponibles</label>
              <div id="availableSlots" class="row">
                <div class="col-12 text-center py-4">
                  <i class="mdi mdi-clock-outline mdi-48px text-muted"></i>
                  <p class="text-muted mt-2">Sélectionnez un service et une date pour voir les créneaux disponibles</p>
                </div>
              </div>
              <input type="hidden" name="time_slot_id" id="selectedTimeSlot">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Étape 3: Détails du rendez-vous -->
    <div class="row mb-4 form-step d-none" id="step-3">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-file-document-outline me-2"></i>
              Étape 3: Détails du rendez-vous
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-12">
                <div class="form-floating form-floating-outline">
                  <textarea name="purpose" id="purpose" class="form-control" rows="4" placeholder="Décrivez précisément l'objet du rendez-vous..." required style="min-height: 120px;"></textarea>
                  <label for="purpose">Objet du rendez-vous *</label>
                </div>
                <small class="text-muted">
                  <i class="mdi mdi-file-document-outline text-info me-1"></i>
                  Décrivez précisément le motif et les détails de votre demande
                </small>
              </div>
            </div>

            <div class="row g-3 mt-2">
              <div class="col-md-6">
                <div class="card border">
                  <div class="card-header">
                    <h6 class="mb-0">
                      <i class="mdi mdi-file-multiple-outline text-primary me-2"></i>
                      Documents à apporter
                    </h6>
                  </div>
                  <div class="card-body">
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" name="required_documents[]" value="passport" id="doc_passport">
                      <label class="form-check-label" for="doc_passport">
                        <i class="mdi mdi-passport me-1 text-success"></i>Passeport
                      </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" name="required_documents[]" value="id_card" id="doc_id">
                      <label class="form-check-label" for="doc_id">
                        <i class="mdi mdi-card-account-details me-1 text-info"></i>Carte d'identité
                      </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" name="required_documents[]" value="birth_certificate" id="doc_birth">
                      <label class="form-check-label" for="doc_birth">
                        <i class="mdi mdi-certificate me-1 text-warning"></i>Acte de naissance
                      </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" name="required_documents[]" value="photos" id="doc_photos">
                      <label class="form-check-label" for="doc_photos">
                        <i class="mdi mdi-camera me-1 text-primary"></i>Photos d'identité
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="required_documents[]" value="other" id="doc_other">
                      <label class="form-check-label" for="doc_other">
                        <i class="mdi mdi-file-outline me-1 text-secondary"></i>Autres documents
                      </label>
                    </div>
                    <small class="text-muted mt-2 d-block">
                      <i class="mdi mdi-information-outline me-1"></i>
                      Sélectionnez tous les documents nécessaires
                    </small>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card border">
                  <div class="card-header">
                    <h6 class="mb-0">
                      <i class="mdi mdi-calculator text-success me-2"></i>
                      Frais estimés
                    </h6>
                  </div>
                  <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">
                        <i class="mdi mdi-currency-eur me-1"></i>Frais de service:
                      </span>
                      <span class="fw-medium" id="serviceFee">25€</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">
                        <i class="mdi mdi-clock-fast me-1"></i>Frais d'urgence:
                      </span>
                      <span class="fw-medium" id="urgencyFee">0€</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">
                        <i class="mdi mdi-office-building me-1"></i>Frais consulaires:
                      </span>
                      <span class="fw-medium">5€</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                      <span class="fw-bold text-primary">
                        <i class="mdi mdi-calculator me-1"></i>Total estimé:
                      </span>
                      <span class="fw-bold text-primary fs-5" id="totalFee">30€</span>
                    </div>
                    <small class="text-muted mt-2 d-block">
                      <i class="mdi mdi-information-outline me-1"></i>
                      Tarifs indicatifs, peuvent varier selon le service
                    </small>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-12">
                <label class="form-label">Notes internes (optionnel)</label>
                <textarea name="internal_notes" class="form-control" rows="2" placeholder="Notes pour l'équipe consulaire..."></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Boutons de navigation -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <button type="button" class="btn btn-outline-secondary" id="prevBtn" onclick="previousStep()" disabled>
                  <i class="mdi mdi-arrow-left me-1"></i>
                  Précédent
                </button>
              </div>
              <div>
                <button type="button" class="btn btn-outline-secondary me-2" onclick="saveDraft()">
                  <i class="mdi mdi-content-save me-1"></i>
                  Sauvegarder brouillon
                </button>
                <button type="button" class="btn btn-primary" id="nextBtn" onclick="nextStep()">
                  Suivant
                  <i class="mdi mdi-arrow-right ms-1"></i>
                </button>
                <button type="submit" class="btn btn-success d-none" id="submitBtn">
                  <i class="mdi mdi-check me-1"></i>
                  Créer le rendez-vous
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@section('page-script')
<script>
// Variables globales
let currentStep = 1;
let totalSteps = 3;
let selectedCitizenData = null;

// Initialisation
$(document).ready(function() {
  initializeComponents();
});

function initializeComponents() {
  // Événements
  $('select[name="service_type"], input[name="preferred_date"]').on('change', loadAvailableSlots);
  $('select[name="priority"]').on('change', calculateFees);
  
  // Validation en temps réel
  $('#appointmentForm input, #appointmentForm select, #appointmentForm textarea').on('input change', validateCurrentStep);
}

// Navigation entre étapes
function nextStep() {
  if (validateCurrentStep()) {
    if (currentStep < totalSteps) {
      $(`#step-${currentStep}`).addClass('d-none');
      currentStep++;
      $(`#step-${currentStep}`).removeClass('d-none');
      updateProgress();
      updateButtons();
    }
  }
}

function previousStep() {
  if (currentStep > 1) {
    $(`#step-${currentStep}`).addClass('d-none');
    currentStep--;
    $(`#step-${currentStep}`).removeClass('d-none');
    updateProgress();
    updateButtons();
  }
}

function updateProgress() {
  const progress = (currentStep / totalSteps) * 100;
  $('#progress-badge').text(`Étape ${currentStep}/${totalSteps}`);
  $('#progress-bar').css('width', `${progress}%`);
}

function updateButtons() {
  $('#prevBtn').prop('disabled', currentStep === 1);
  
  if (currentStep === totalSteps) {
    $('#nextBtn').addClass('d-none');
    $('#submitBtn').removeClass('d-none');
  } else {
    $('#nextBtn').removeClass('d-none');
    $('#submitBtn').addClass('d-none');
  }
}

// Validation des étapes
function validateCurrentStep() {
  let isValid = true;
  
  switch(currentStep) {
    case 1:
      isValid = validateCitizenStep();
      break;
    case 2:
      isValid = validateServiceStep();
      break;
    case 3:
      isValid = validateDetailsStep();
      break;
  }
  
  return isValid;
}

function validateCitizenStep() {
  const hasSelectedCitizen = $('#selectedCitizenId').val() !== '';
  const hasNewCitizenData = $('input[name="citizen_name"]').val() !== '';
  
  if (!hasSelectedCitizen && !hasNewCitizenData) {
    Swal.fire('Erreur', 'Veuillez sélectionner un citoyen ou créer un nouveau profil', 'error');
    return false;
  }
  
  return true;
}

function validateServiceStep() {
  const serviceType = $('select[name="service_type"]').val();
  const timeSlotId = $('#selectedTimeSlot').val();
  
  if (!serviceType) {
    Swal.fire('Erreur', 'Veuillez sélectionner un type de service', 'error');
    return false;
  }
  
  if (!timeSlotId) {
    Swal.fire('Erreur', 'Veuillez sélectionner un créneau horaire', 'error');
    return false;
  }
  
  return true;
}

function validateDetailsStep() {
  const purpose = $('textarea[name="purpose"]').val().trim();
  
  if (!purpose) {
    Swal.fire('Erreur', 'Veuillez préciser l\'objet du rendez-vous', 'error');
    return false;
  }
  
  return true;
}

// Recherche de citoyens
function searchCitizen() {
  const query = $('#citizenSearch').val().trim();
  if (query.length < 2) {
    Swal.fire('Info', 'Veuillez saisir au moins 2 caractères', 'info');
    return;
  }
  
  $('#citizenSearchResults').html('<div class="text-center py-2"><div class="spinner-border spinner-border-sm" role="status"></div> Recherche...</div>');
  
  // Simulation de recherche - à remplacer par un vrai appel AJAX
  setTimeout(function() {
    $('#citizenSearchResults').html('<div class="alert alert-info mt-2">Fonctionnalité de recherche à implémenter</div>');
  }, 1000);
}

function selectCitizen(citizen) {
  selectedCitizenData = citizen;
  $('#selectedCitizenId').val(citizen.id);
  $('#selectedCitizenName').text(citizen.name);
  $('#selectedCitizenDetails').text(`${citizen.email || 'Pas d\'email'} • ${citizen.phone || 'Pas de téléphone'}`);
  $('#selectedCitizen').removeClass('d-none');
  $('#citizenSearchResults').html('');
  $('#citizenSearch').val('');
  
  // Masquer le formulaire nouveau citoyen s'il est ouvert
  $('#newCitizenForm').addClass('d-none');
}

function clearSelectedCitizen() {
  selectedCitizenData = null;
  $('#selectedCitizenId').val('');
  $('#selectedCitizen').addClass('d-none');
}

function toggleNewCitizenForm() {
  $('#newCitizenForm').toggleClass('d-none');
  if (!$('#newCitizenForm').hasClass('d-none')) {
    clearSelectedCitizen();
  }
}

// Gestion des créneaux
function loadAvailableSlots() {
  const serviceType = $('select[name="service_type"]').val();
  const date = $('input[name="preferred_date"]').val();
  
  if (!serviceType || !date) {
    return;
  }
  
  $('#availableSlots').html(`
    <div class="col-12 text-center py-4">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="text-muted mt-2">Chargement des créneaux...</p>
    </div>
  `);
  
  // Simulation de chargement - à remplacer par un vrai appel AJAX
  setTimeout(function() {
    let html = '';
    for (let i = 9; i <= 16; i++) {
      const timeRange = `${i}:00 - ${i+1}:00`;
      html += `
        <div class="col-md-4 mb-3">
          <div class="card slot-card" onclick="selectTimeSlot(${i}, '${timeRange}', this)" style="cursor: pointer;">
            <div class="card-body p-3 text-center">
              <h6 class="mb-1">${timeRange}</h6>
              <small class="text-success">
                <i class="mdi mdi-account-multiple me-1"></i>
                ${Math.floor(Math.random() * 5) + 1} places restantes
              </small>
            </div>
          </div>
        </div>
      `;
    }
    $('#availableSlots').html(html);
  }, 1000);
}

function selectTimeSlot(slotId, timeRange, element) {
  $('.slot-card').removeClass('border-primary bg-label-primary');
  $(element).addClass('border-primary bg-label-primary');
  $('#selectedTimeSlot').val(slotId);
}

function calculateFees() {
  const priority = $('select[name="priority"]').val();
  let serviceFee = 25; // Frais de base
  let urgencyFee = 0;
  
  if (priority === 'urgent') {
    urgencyFee = 20;
  }
  
  const total = serviceFee + urgencyFee;
  
  $('#serviceFee').text(serviceFee + '€');
  $('#urgencyFee').text(urgencyFee + '€');
  $('#totalFee').text(total + '€');
}

function saveDraft() {
  Swal.fire('Info', 'Fonctionnalité de sauvegarde brouillon à implémenter', 'info');
}
</script>
@endsection
