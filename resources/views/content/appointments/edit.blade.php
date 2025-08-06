@extends('layouts.contentLayoutMaster')

@section('title', 'Modifier le Rendez-vous - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h4 class="card-title mb-0">
                <i class="mdi mdi-calendar-edit me-2"></i>
                Modifier le Rendez-vous {{ $appointment->appointment_number }}
              </h4>
              <p class="text-muted mb-0">
                <span class="badge bg-{{ $appointment->status_color }} me-2">{{ $appointment->status_display }}</span>
                Dernière modification: {{ $appointment->updated_at->format('d/m/Y à H:i') }}
              </p>
            </div>
            <div class="d-flex gap-2">
              <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-info btn-sm">
                <i class="mdi mdi-eye me-1"></i>
                Voir détails
              </a>
              <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="mdi mdi-arrow-left me-1"></i>
                Retour
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Restrictions selon le statut -->
  @if(in_array($appointment->status, ['completed', 'cancelled', 'no_show']))
  <div class="row mb-4">
    <div class="col-12">
      <div class="alert alert-warning">
        <i class="mdi mdi-alert-outline me-2"></i>
        <strong>Attention:</strong> Ce rendez-vous est {{ $appointment->status_display }}. 
        Seules certaines informations peuvent être modifiées.
      </div>
    </div>
  </div>
  @endif

  <!-- Formulaire de modification -->
  <form id="editAppointmentForm" method="POST" action="{{ route('appointments.update', $appointment) }}">
    @csrf
    @method('PUT')
    
    <div class="row">
      <!-- Informations principales -->
      <div class="col-lg-8">
        <!-- Informations du citoyen -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-account-outline me-2"></i>
              Informations du citoyen
            </h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Nom complet *</label>
                <input type="text" name="citizen_name" class="form-control" value="{{ $appointment->citizen_name }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="citizen_email" class="form-control" value="{{ $appointment->citizen_email }}">
              </div>
            </div>
            
            <div class="row mt-3">
              <div class="col-md-6">
                <label class="form-label">Téléphone</label>
                <input type="tel" name="citizen_phone" class="form-control" value="{{ $appointment->citizen_phone }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">Numéro de carte consulaire</label>
                <input type="text" name="citizen_card_number" class="form-control" value="{{ $appointment->citizen_card_number }}">
              </div>
            </div>
            
            <div class="row mt-3">
              <div class="col-md-6">
                <label class="form-label">Date de naissance</label>
                <input type="date" name="citizen_birth_date" class="form-control" 
                       value="{{ $appointment->citizen_birth_date ? \Carbon\Carbon::parse($appointment->citizen_birth_date)->format('Y-m-d') : '' }}">
              </div>
              <div class="col-md-6">
                <label class="form-label">Lieu de naissance</label>
                <input type="text" name="citizen_birth_place" class="form-control" value="{{ $appointment->citizen_birth_place }}">
              </div>
            </div>
            
            <div class="row mt-3">
              <div class="col-12">
                <label class="form-label">Adresse complète</label>
                <textarea name="citizen_address" class="form-control" rows="2">{{ $appointment->citizen_address }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Détails du rendez-vous -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-calendar-clock me-2"></i>
              Détails du rendez-vous
            </h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Type de service *</label>
                <select name="service_type" class="form-select" required 
                        {{ in_array($appointment->status, ['in_service', 'completed']) ? 'disabled' : '' }}>
                  <option value="">Sélectionner un service</option>
                  <option value="visa" {{ $appointment->service_type === 'visa' ? 'selected' : '' }}>Visa</option>
                  <option value="consular_card" {{ $appointment->service_type === 'consular_card' ? 'selected' : '' }}>Carte Consulaire</option>
                  <option value="civil_status" {{ $appointment->service_type === 'civil_status' ? 'selected' : '' }}>État Civil</option>
                  <option value="legalization" {{ $appointment->service_type === 'legalization' ? 'selected' : '' }}>Légalisation</option>
                  <option value="passport" {{ $appointment->service_type === 'passport' ? 'selected' : '' }}>Passeport</option>
                  <option value="social_affairs" {{ $appointment->service_type === 'social_affairs' ? 'selected' : '' }}>Affaires Sociales</option>
                  <option value="certificates" {{ $appointment->service_type === 'certificates' ? 'selected' : '' }}>Certificats Consulaires</option>
                </select>
                @if(in_array($appointment->status, ['in_service', 'completed']))
                  <input type="hidden" name="service_type" value="{{ $appointment->service_type }}">
                @endif
              </div>
              <div class="col-md-6">
                <label class="form-label">Priorité</label>
                <select name="priority" class="form-select">
                  <option value="normal" {{ $appointment->priority === 'normal' ? 'selected' : '' }}>Normale</option>
                  <option value="urgent" {{ $appointment->priority === 'urgent' ? 'selected' : '' }}>Urgente (+20€)</option>
                  <option value="vip" {{ $appointment->priority === 'vip' ? 'selected' : '' }}>VIP</option>
                </select>
              </div>
            </div>

            <!-- Modification du créneau (seulement si pas encore commencé) -->
            @if(!in_array($appointment->status, ['in_service', 'completed', 'cancelled', 'no_show']))
            <div class="row mt-3">
              <div class="col-md-6">
                <label class="form-label">Nouvelle date (optionnel)</label>
                <input type="date" name="new_date" class="form-control" min="{{ date('Y-m-d') }}">
                <small class="text-muted">Laissez vide pour conserver la date actuelle</small>
              </div>
              <div class="col-md-6">
                <label class="form-label">Créneau actuel</label>
                <div class="form-control-plaintext">
                  <strong>{{ $appointment->timeSlot->date->format('d/m/Y') }}</strong> - 
                  {{ $appointment->timeSlot->formatted_time_range }}
                </div>
              </div>
            </div>

            <!-- Nouveaux créneaux disponibles (affiché dynamiquement) -->
            <div id="newSlotsContainer" class="mt-3 d-none">
              <label class="form-label">Nouveaux créneaux disponibles</label>
              <div id="availableSlots" class="row">
                <!-- Chargé dynamiquement -->
              </div>
              <input type="hidden" name="new_time_slot_id" id="selectedNewTimeSlot">
            </div>
            @endif

            <div class="row mt-3">
              <div class="col-md-6">
                <label class="form-label">Méthode de réservation</label>
                <select name="booking_method" class="form-select">
                  <option value="online" {{ $appointment->booking_method === 'online' ? 'selected' : '' }}>En ligne</option>
                  <option value="phone" {{ $appointment->booking_method === 'phone' ? 'selected' : '' }}>Téléphone</option>
                  <option value="walk_in" {{ $appointment->booking_method === 'walk_in' ? 'selected' : '' }}>Sur place</option>
                  <option value="agent" {{ $appointment->booking_method === 'agent' ? 'selected' : '' }}>Par agent</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Durée estimée (minutes)</label>
                <input type="number" name="estimated_duration" class="form-control" 
                       value="{{ $appointment->estimated_duration }}" min="15" max="240" step="15">
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-12">
                <label class="form-label">Objet du rendez-vous *</label>
                <textarea name="purpose" class="form-control" rows="3" required>{{ $appointment->purpose }}</textarea>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-md-6">
                <label class="form-label">Documents requis</label>
                @php
                  $requiredDocs = $appointment->required_documents ?? [];
                @endphp
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="required_documents[]" value="passport" id="doc_passport"
                         {{ in_array('passport', $requiredDocs) ? 'checked' : '' }}>
                  <label class="form-check-label" for="doc_passport">Passeport</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="required_documents[]" value="id_card" id="doc_id"
                         {{ in_array('id_card', $requiredDocs) ? 'checked' : '' }}>
                  <label class="form-check-label" for="doc_id">Carte d'identité</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="required_documents[]" value="birth_certificate" id="doc_birth"
                         {{ in_array('birth_certificate', $requiredDocs) ? 'checked' : '' }}>
                  <label class="form-check-label" for="doc_birth">Acte de naissance</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="required_documents[]" value="photos" id="doc_photos"
                         {{ in_array('photos', $requiredDocs) ? 'checked' : '' }}>
                  <label class="form-check-label" for="doc_photos">Photos d'identité</label>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Frais estimés</label>
                <div class="card bg-label-info">
                  <div class="card-body p-3">
                    <div class="d-flex justify-content-between">
                      <span>Frais de service:</span>
                      <span id="serviceFee">{{ $appointment->service_fee ?? 0 }}€</span>
                    </div>
                    <div class="d-flex justify-content-between">
                      <span>Frais d'urgence:</span>
                      <span id="urgencyFee">{{ $appointment->urgency_fee ?? 0 }}€</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold">
                      <span>Total estimé:</span>
                      <span id="totalFee">{{ $appointment->total_fee ?? 0 }}€</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-12">
                <label class="form-label">Notes internes</label>
                <textarea name="internal_notes" class="form-control" rows="2">{{ $appointment->internal_notes }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Motif de modification -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-note-edit-outline me-2"></i>
              Motif de modification
            </h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12">
                <label class="form-label">Précisez le motif de cette modification *</label>
                <textarea name="modification_reason" class="form-control" rows="3" 
                          placeholder="Expliquez pourquoi vous modifiez ce rendez-vous..." required></textarea>
                <small class="text-muted">Cette information sera enregistrée dans l'historique</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar avec informations -->
      <div class="col-lg-4">
        <!-- Informations actuelles -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-information-outline me-2"></i>
              Informations actuelles
            </h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="text-muted">Numéro:</label>
              <div><strong>{{ $appointment->appointment_number }}</strong></div>
            </div>
            
            <div class="mb-3">
              <label class="text-muted">Statut:</label>
              <div><span class="badge bg-{{ $appointment->status_color }}">{{ $appointment->status_display }}</span></div>
            </div>
            
            <div class="mb-3">
              <label class="text-muted">Date et heure actuelles:</label>
              <div>
                <i class="mdi mdi-calendar me-1"></i>
                {{ $appointment->timeSlot->date->format('d/m/Y') }}
                <br>
                <i class="mdi mdi-clock-outline me-1"></i>
                {{ $appointment->timeSlot->formatted_time_range }}
              </div>
            </div>
            
            <div class="mb-3">
              <label class="text-muted">Créé par:</label>
              <div>{{ $appointment->createdBy->name ?? 'Système' }}</div>
            </div>
            
            <div class="mb-3">
              <label class="text-muted">Dernière modification:</label>
              <div>{{ $appointment->updated_at->format('d/m/Y à H:i') }}</div>
            </div>
          </div>
        </div>

        <!-- Restrictions -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-shield-outline me-2"></i>
              Restrictions
            </h5>
          </div>
          <div class="card-body">
            @if($appointment->status === 'scheduled')
              <div class="alert alert-success">
                <i class="mdi mdi-check-circle me-2"></i>
                Toutes les modifications sont autorisées
              </div>
            @elseif($appointment->status === 'confirmed')
              <div class="alert alert-warning">
                <i class="mdi mdi-alert me-2"></i>
                Modifications limitées (rendez-vous confirmé)
              </div>
            @elseif(in_array($appointment->status, ['in_service', 'completed']))
              <div class="alert alert-danger">
                <i class="mdi mdi-lock me-2"></i>
                Modifications très limitées (service en cours/terminé)
              </div>
            @else
              <div class="alert alert-secondary">
                <i class="mdi mdi-information me-2"></i>
                Statut: {{ $appointment->status_display }}
              </div>
            @endif
          </div>
        </div>

        <!-- Actions rapides -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-lightning-bolt-outline me-2"></i>
              Actions rapides
            </h5>
          </div>
          <div class="card-body">
            <div class="d-grid gap-2">
              <button type="button" class="btn btn-outline-info btn-sm" onclick="previewChanges()">
                <i class="mdi mdi-eye me-1"></i>
                Prévisualiser
              </button>
              
              <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetForm()">
                <i class="mdi mdi-refresh me-1"></i>
                Réinitialiser
              </button>
              
              <button type="button" class="btn btn-outline-warning btn-sm" onclick="saveDraft()">
                <i class="mdi mdi-content-save me-1"></i>
                Sauvegarder brouillon
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Boutons d'action -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-secondary">
                  <i class="mdi mdi-arrow-left me-1"></i>
                  Annuler
                </a>
              </div>
              <div>
                <button type="submit" class="btn btn-primary">
                  <i class="mdi mdi-content-save me-1"></i>
                  Enregistrer les modifications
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
$(document).ready(function() {
  // Initialiser les composants
  initializeComponents();
  
  // Calculer les frais initiaux
  calculateFees();
});

function initializeComponents() {
  // Select2 pour les selects
  $('.form-select').select2({
    theme: 'bootstrap-5'
  });
  
  // Flatpickr pour les dates
  $('input[type="date"]').flatpickr({
    dateFormat: 'Y-m-d',
    minDate: 'today'
  });
  
  // Événements
  $('select[name="service_type"], input[name="new_date"]').on('change', loadNewAvailableSlots);
  $('select[name="priority"]').on('change', calculateFees);
}

// Charger les nouveaux créneaux disponibles
function loadNewAvailableSlots() {
  const serviceType = $('select[name="service_type"]').val();
  const newDate = $('input[name="new_date"]').val();
  
  if (!serviceType || !newDate) {
    $('#newSlotsContainer').addClass('d-none');
    return;
  }
  
  $('#newSlotsContainer').removeClass('d-none');
  $('#availableSlots').html(`
    <div class="col-12 text-center py-4">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="text-muted mt-2">Chargement des créneaux...</p>
    </div>
  `);
  
  $.ajax({
    url: '{{ route("appointments.available-slots") }}',
    method: 'GET',
    data: {
      service_type: serviceType,
      date: newDate
    },
    success: function(response) {
      if (response.success && response.slots.length > 0) {
        let html = '';
        response.slots.forEach(function(slot) {
          const occupancyClass = slot.occupancy_rate > 80 ? 'warning' : 'success';
          html += `
            <div class="col-md-6 mb-3">
              <div class="card slot-card" onclick="selectNewTimeSlot(${slot.id}, '${slot.time_range}', this)" style="cursor: pointer;">
                <div class="card-body p-3 text-center">
                  <h6 class="mb-1">${slot.time_range}</h6>
                  <small class="text-${occupancyClass}">
                    <i class="mdi mdi-account-multiple me-1"></i>
                    ${slot.remaining_capacity} places restantes
                  </small>
                </div>
              </div>
            </div>
          `;
        });
        $('#availableSlots').html(html);
      } else {
        $('#availableSlots').html(`
          <div class="col-12 text-center py-4">
            <i class="mdi mdi-calendar-remove mdi-48px text-muted"></i>
            <p class="text-muted mt-2">Aucun créneau disponible pour cette date</p>
          </div>
        `);
      }
    },
    error: function() {
      $('#availableSlots').html(`
        <div class="col-12 text-center py-4">
          <i class="mdi mdi-alert-circle mdi-48px text-danger"></i>
          <p class="text-danger mt-2">Erreur lors du chargement des créneaux</p>
        </div>
      `);
    }
  });
}

function selectNewTimeSlot(slotId, timeRange, element) {
  $('.slot-card').removeClass('border-primary bg-label-primary');
  $(element).addClass('border-primary bg-label-primary');
  $('#selectedNewTimeSlot').val(slotId);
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

function previewChanges() {
  Swal.fire('Info', 'Fonctionnalité de prévisualisation à implémenter', 'info');
}

function resetForm() {
  Swal.fire({
    title: 'Réinitialiser le formulaire',
    text: 'Êtes-vous sûr de vouloir annuler toutes les modifications ?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, réinitialiser',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      location.reload();
    }
  });
}

function saveDraft() {
  Swal.fire('Info', 'Fonctionnalité de sauvegarde brouillon à implémenter', 'info');
}

// Validation avant soumission
$('#editAppointmentForm').on('submit', function(e) {
  const modificationReason = $('textarea[name="modification_reason"]').val().trim();
  
  if (!modificationReason) {
    e.preventDefault();
    Swal.fire('Erreur', 'Veuillez préciser le motif de modification', 'error');
    return false;
  }
  
  // Confirmation de modification
  e.preventDefault();
  Swal.fire({
    title: 'Confirmer les modifications',
    text: 'Êtes-vous sûr de vouloir enregistrer ces modifications ?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, enregistrer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      this.submit();
    }
  });
});
</script>
@endsection
