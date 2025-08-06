<!-- Modal de reprogrammation -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-calendar-edit me-2"></i>
          Reprogrammer le rendez-vous
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="rescheduleForm">
          <div class="row">
            <div class="col-md-6">
              <label class="form-label">Nouveau service</label>
              <select id="reschedule_service_type" class="form-select" required>
                <option value="">Sélectionner un service</option>
                <option value="visa">Visa</option>
                <option value="consular_card">Carte Consulaire</option>
                <option value="civil_status">État Civil</option>
                <option value="legalization">Légalisation</option>
                <option value="passport">Passeport</option>
                <option value="social_affairs">Affaires Sociales</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nouvelle date</label>
              <input type="date" id="reschedule_date" class="form-control" required min="{{ date('Y-m-d') }}">
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-12">
              <label class="form-label">Créneaux disponibles</label>
              <div id="available_slots" class="row">
                <div class="col-12 text-center py-4">
                  <i class="mdi mdi-clock-outline mdi-48px text-muted"></i>
                  <p class="text-muted mt-2">Sélectionnez un service et une date pour voir les créneaux disponibles</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-12">
              <label class="form-label">Motif de reprogrammation</label>
              <textarea id="reschedule_reason" class="form-control" rows="3" placeholder="Précisez le motif de la reprogrammation..."></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" onclick="submitReschedule()">
          <i class="mdi mdi-calendar-check me-1"></i>
          Reprogrammer
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de scan QR -->
<div class="modal fade" id="scanQRModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-qrcode-scan me-2"></i>
          Scan QR Check-in
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <div id="qr-scanner" class="mb-3">
          <div class="border rounded p-4 mb-3" style="min-height: 200px;">
            <i class="mdi mdi-qrcode-scan mdi-72px text-muted mb-3"></i>
            <p class="text-muted">Scanner le QR code de la carte consulaire</p>
            <div id="qr-result" class="alert alert-info d-none"></div>
          </div>
        </div>
        
        <div class="text-center">
          <button type="button" class="btn btn-primary" onclick="startQRScan()">
            <i class="mdi mdi-camera me-1"></i>
            Démarrer le scan
          </button>
          <button type="button" class="btn btn-outline-secondary ms-2" onclick="stopQRScan()">
            <i class="mdi mdi-stop me-1"></i>
            Arrêter
          </button>
        </div>
        
        <hr class="my-4">
        
        <div class="text-start">
          <label class="form-label">Ou saisir manuellement le numéro de carte</label>
          <div class="input-group">
            <input type="text" id="manual_card_number" class="form-control" placeholder="Numéro de carte consulaire">
            <button type="button" class="btn btn-outline-primary" onclick="manualCheckIn()">
              <i class="mdi mdi-login me-1"></i>
              Check-in
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal de détails du rendez-vous -->
<div class="modal fade" id="appointmentDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-calendar-account me-2"></i>
          Détails du rendez-vous
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="appointment-details-content">
          <!-- Le contenu sera chargé dynamiquement -->
          <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Chargement...</span>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de confirmation d'action -->
<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmActionTitle">Confirmer l'action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="confirmActionContent">
          <p>Êtes-vous sûr de vouloir effectuer cette action ?</p>
        </div>
        <div id="confirmActionForm" class="d-none">
          <!-- Formulaire dynamique selon l'action -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="confirmActionBtn">Confirmer</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de création rapide de rendez-vous -->
<div class="modal fade" id="quickAppointmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-calendar-plus me-2"></i>
          Rendez-vous rapide
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="quickAppointmentForm">
          <div class="row">
            <div class="col-md-6">
              <label class="form-label">Nom complet *</label>
              <input type="text" name="citizen_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="citizen_email" class="form-control">
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-md-6">
              <label class="form-label">Téléphone</label>
              <input type="tel" name="citizen_phone" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Numéro de carte</label>
              <input type="text" name="citizen_card_number" class="form-control">
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-md-6">
              <label class="form-label">Service *</label>
              <select name="service_type" class="form-select" required>
                <option value="">Sélectionner un service</option>
                <option value="visa">Visa</option>
                <option value="consular_card">Carte Consulaire</option>
                <option value="civil_status">État Civil</option>
                <option value="legalization">Légalisation</option>
                <option value="passport">Passeport</option>
                <option value="social_affairs">Affaires Sociales</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Priorité</label>
              <select name="priority" class="form-select">
                <option value="normal">Normale</option>
                <option value="urgent">Urgente</option>
                <option value="vip">VIP</option>
              </select>
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-md-6">
              <label class="form-label">Date *</label>
              <input type="date" name="appointment_date" class="form-control" required min="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Créneau *</label>
              <select name="time_slot_id" class="form-select" required>
                <option value="">Sélectionner d'abord une date</option>
              </select>
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-12">
              <label class="form-label">Objet du rendez-vous</label>
              <textarea name="purpose" class="form-control" rows="3" placeholder="Précisez l'objet du rendez-vous..."></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" onclick="submitQuickAppointment()">
          <i class="mdi mdi-calendar-check me-1"></i>
          Créer le rendez-vous
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Variables globales pour les modals
let currentAppointmentId = null;
let selectedTimeSlotId = null;

// Fonction pour reprogrammer un rendez-vous
function rescheduleAppointment(appointmentId) {
  currentAppointmentId = appointmentId;
  $('#rescheduleModal').modal('show');
}

// Charger les créneaux disponibles pour la reprogrammation
$('#reschedule_service_type, #reschedule_date').on('change', function() {
  const serviceType = $('#reschedule_service_type').val();
  const date = $('#reschedule_date').val();
  
  if (serviceType && date) {
    loadAvailableSlots(serviceType, date, '#available_slots');
  }
});

// Fonction pour charger les créneaux disponibles
function loadAvailableSlots(serviceType, date, container) {
  $(container).html(`
    <div class="col-12 text-center py-4">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Chargement...</span>
      </div>
      <p class="text-muted mt-2">Chargement des créneaux...</p>
    </div>
  `);
  
  $.ajax({
    url: '{{ route("appointments.available-slots") }}',
    method: 'GET',
    data: {
      service_type: serviceType,
      date: date
    },
    success: function(response) {
      if (response.success && response.slots.length > 0) {
        let slotsHtml = '';
        response.slots.forEach(function(slot) {
          const occupancyClass = slot.occupancy_rate > 80 ? 'warning' : 'success';
          slotsHtml += `
            <div class="col-md-4 mb-2">
              <div class="card slot-card ${selectedTimeSlotId == slot.id ? 'border-primary' : ''}" 
                   onclick="selectTimeSlot(${slot.id}, this)" style="cursor: pointer;">
                <div class="card-body p-2 text-center">
                  <strong>${slot.time_range}</strong><br>
                  <small class="text-${occupancyClass}">
                    ${slot.remaining_capacity} places restantes
                  </small>
                </div>
              </div>
            </div>
          `;
        });
        $(container).html(slotsHtml);
      } else {
        $(container).html(`
          <div class="col-12 text-center py-4">
            <i class="mdi mdi-calendar-remove mdi-48px text-muted"></i>
            <p class="text-muted mt-2">Aucun créneau disponible pour cette date</p>
          </div>
        `);
      }
    },
    error: function() {
      $(container).html(`
        <div class="col-12 text-center py-4">
          <i class="mdi mdi-alert-circle mdi-48px text-danger"></i>
          <p class="text-danger mt-2">Erreur lors du chargement des créneaux</p>
        </div>
      `);
    }
  });
}

// Sélectionner un créneau
function selectTimeSlot(slotId, element) {
  selectedTimeSlotId = slotId;
  $('.slot-card').removeClass('border-primary');
  $(element).addClass('border-primary');
}

// Soumettre la reprogrammation
function submitReschedule() {
  if (!selectedTimeSlotId) {
    Swal.fire('Erreur', 'Veuillez sélectionner un créneau', 'error');
    return;
  }
  
  const reason = $('#reschedule_reason').val();
  
  $.ajax({
    url: `/appointments/${currentAppointmentId}/reschedule`,
    method: 'POST',
    data: {
      new_time_slot_id: selectedTimeSlotId,
      reason: reason,
      _token: '{{ csrf_token() }}'
    },
    success: function(response) {
      if (response.success) {
        $('#rescheduleModal').modal('hide');
        Swal.fire('Succès', 'Rendez-vous reprogrammé avec succès', 'success').then(() => {
          location.reload();
        });
      } else {
        Swal.fire('Erreur', response.message || 'Une erreur est survenue', 'error');
      }
    },
    error: function(xhr) {
      let message = 'Une erreur est survenue';
      if (xhr.responseJSON && xhr.responseJSON.message) {
        message = xhr.responseJSON.message;
      }
      Swal.fire('Erreur', message, 'error');
    }
  });
}

// Fonctions pour le scan QR
function startQRScan() {
  // TODO: Implémenter le scan QR avec une bibliothèque comme QuaggaJS ou ZXing
  $('#qr-result').removeClass('d-none').html('Fonctionnalité de scan QR à implémenter');
}

function stopQRScan() {
  $('#qr-result').addClass('d-none');
}

function manualCheckIn() {
  const cardNumber = $('#manual_card_number').val();
  if (!cardNumber) {
    Swal.fire('Erreur', 'Veuillez saisir un numéro de carte', 'error');
    return;
  }
  
  $.ajax({
    url: '{{ route("appointments.scan-qr-checkin") }}',
    method: 'POST',
    data: {
      card_number: cardNumber,
      _token: '{{ csrf_token() }}'
    },
    success: function(response) {
      if (response.success) {
        $('#scanQRModal').modal('hide');
        Swal.fire('Succès', response.message, 'success').then(() => {
          location.reload();
        });
      } else {
        Swal.fire('Erreur', response.message || 'Aucun rendez-vous trouvé', 'error');
      }
    },
    error: function(xhr) {
      let message = 'Une erreur est survenue';
      if (xhr.responseJSON && xhr.responseJSON.message) {
        message = xhr.responseJSON.message;
      }
      Swal.fire('Erreur', message, 'error');
    }
  });
}

// Fonction pour créer un rendez-vous rapide
function submitQuickAppointment() {
  const form = $('#quickAppointmentForm');
  const formData = new FormData(form[0]);
  formData.append('_token', '{{ csrf_token() }}');
  formData.append('booking_method', 'agent');
  
  $.ajax({
    url: '{{ route("appointments.store") }}',
    method: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
      $('#quickAppointmentModal').modal('hide');
      Swal.fire('Succès', 'Rendez-vous créé avec succès', 'success').then(() => {
        location.reload();
      });
    },
    error: function(xhr) {
      let message = 'Une erreur est survenue';
      if (xhr.responseJSON && xhr.responseJSON.errors) {
        const errors = Object.values(xhr.responseJSON.errors).flat();
        message = errors.join('<br>');
      } else if (xhr.responseJSON && xhr.responseJSON.message) {
        message = xhr.responseJSON.message;
      }
      Swal.fire('Erreur', message, 'error');
    }
  });
}

// Charger les créneaux pour le rendez-vous rapide
$('select[name="service_type"], input[name="appointment_date"]').on('change', function() {
  const serviceType = $('select[name="service_type"]').val();
  const date = $('input[name="appointment_date"]').val();
  
  if (serviceType && date) {
    $.ajax({
      url: '{{ route("appointments.available-slots") }}',
      method: 'GET',
      data: {
        service_type: serviceType,
        date: date
      },
      success: function(response) {
        const select = $('select[name="time_slot_id"]');
        select.empty().append('<option value="">Sélectionner un créneau</option>');
        
        if (response.success && response.slots.length > 0) {
          response.slots.forEach(function(slot) {
            select.append(`<option value="${slot.id}">${slot.time_range} (${slot.remaining_capacity} places)</option>`);
          });
        } else {
          select.append('<option value="">Aucun créneau disponible</option>');
        }
      }
    });
  }
});

// Réinitialiser les modals lors de leur fermeture
$('.modal').on('hidden.bs.modal', function() {
  $(this).find('form')[0]?.reset();
  selectedTimeSlotId = null;
  currentAppointmentId = null;
  $('.slot-card').removeClass('border-primary');
});
</script>
