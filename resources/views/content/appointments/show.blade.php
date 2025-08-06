@extends('layouts.contentLayoutMaster')

@section('title', 'Détails du Rendez-vous - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête avec actions -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h4 class="card-title mb-0">
                <i class="mdi mdi-calendar-account me-2"></i>
                Rendez-vous {{ $appointment->appointment_number }}
              </h4>
              <p class="text-muted mb-0">
                <span class="badge bg-{{ $appointment->status_color }} me-2">{{ $appointment->status_display }}</span>
                {{ $appointment->timeSlot->date->format('d/m/Y') }} à {{ $appointment->timeSlot->formatted_time_range }}
              </p>
            </div>
            <div class="d-flex gap-2">
              <!-- Actions selon le statut -->
              @if($appointment->status === 'scheduled')
                <button class="btn btn-success btn-sm" onclick="confirmAppointment({{ $appointment->id }})">
                  <i class="mdi mdi-check-circle-outline me-1"></i>
                  Confirmer
                </button>
              @endif
              
              @if(in_array($appointment->status, ['scheduled', 'confirmed']))
                <button class="btn btn-info btn-sm" onclick="checkInAppointment({{ $appointment->id }})">
                  <i class="mdi mdi-login me-1"></i>
                  Check-in
                </button>
              @endif
              
              @if($appointment->status === 'checked_in')
                <button class="btn btn-primary btn-sm" onclick="startService({{ $appointment->id }})">
                  <i class="mdi mdi-play-circle-outline me-1"></i>
                  Démarrer service
                </button>
              @endif
              
              @if($appointment->status === 'in_service')
                <button class="btn btn-success btn-sm" onclick="completeAppointment({{ $appointment->id }})">
                  <i class="mdi mdi-check-all me-1"></i>
                  Terminer
                </button>
              @endif
              
              @if(in_array($appointment->status, ['scheduled', 'confirmed', 'checked_in']))
                <div class="btn-group" role="group">
                  <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="mdi mdi-cog me-1"></i>
                    Actions
                  </button>
                  <ul class="dropdown-menu">
                    <li><button class="dropdown-item" onclick="rescheduleAppointment({{ $appointment->id }})">
                      <i class="mdi mdi-calendar-edit me-2"></i>Reprogrammer
                    </button></li>
                    <li><button class="dropdown-item text-danger" onclick="cancelAppointment({{ $appointment->id }})">
                      <i class="mdi mdi-cancel me-2"></i>Annuler
                    </button></li>
                    @if($appointment->status === 'confirmed' && $appointment->timeSlot->date->isToday())
                      <li><hr class="dropdown-divider"></li>
                      <li><button class="dropdown-item text-warning" onclick="markNoShow({{ $appointment->id }})">
                        <i class="mdi mdi-account-off-outline me-2"></i>Marquer absent
                      </button></li>
                    @endif
                  </ul>
                </div>
              @endif
              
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

  <div class="row">
    <!-- Informations principales -->
    <div class="col-lg-8">
      <!-- Détails du citoyen -->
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
              <div class="d-flex align-items-center mb-3">
                <div class="avatar me-3">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    {{ substr($appointment->citizen_name, 0, 1) }}
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $appointment->citizen_name }}</h6>
                  <small class="text-muted">Citoyen</small>
                </div>
              </div>
              
              @if($appointment->citizen_email)
              <div class="mb-2">
                <i class="mdi mdi-email-outline me-2 text-muted"></i>
                <a href="mailto:{{ $appointment->citizen_email }}">{{ $appointment->citizen_email }}</a>
              </div>
              @endif
              
              @if($appointment->citizen_phone)
              <div class="mb-2">
                <i class="mdi mdi-phone-outline me-2 text-muted"></i>
                <a href="tel:{{ $appointment->citizen_phone }}">{{ $appointment->citizen_phone }}</a>
              </div>
              @endif
            </div>
            
            <div class="col-md-6">
              @if($appointment->citizen_card_number)
              <div class="mb-2">
                <i class="mdi mdi-id-card me-2 text-muted"></i>
                <strong>Carte consulaire:</strong> {{ $appointment->citizen_card_number }}
              </div>
              @endif
              
              @if($appointment->citizen_birth_date)
              <div class="mb-2">
                <i class="mdi mdi-calendar me-2 text-muted"></i>
                <strong>Date de naissance:</strong> {{ \Carbon\Carbon::parse($appointment->citizen_birth_date)->format('d/m/Y') }}
              </div>
              @endif
              
              @if($appointment->citizen_address)
              <div class="mb-2">
                <i class="mdi mdi-map-marker-outline me-2 text-muted"></i>
                <strong>Adresse:</strong> {{ $appointment->citizen_address }}
              </div>
              @endif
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
              <div class="mb-3">
                <label class="form-label text-muted">Service demandé</label>
                <div>
                  <span class="badge bg-label-info fs-6">{{ $appointment->service_type_display }}</span>
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label text-muted">Date et heure</label>
                <div>
                  <i class="mdi mdi-calendar me-1"></i>
                  {{ $appointment->timeSlot->date->format('l d F Y') }}
                  <br>
                  <i class="mdi mdi-clock-outline me-1"></i>
                  {{ $appointment->timeSlot->formatted_time_range }}
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label text-muted">Priorité</label>
                <div>
                  <span class="badge bg-label-{{ $appointment->priority_color }}">{{ $appointment->priority_display }}</span>
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">Méthode de réservation</label>
                <div>
                  @switch($appointment->booking_method)
                    @case('online')
                      <i class="mdi mdi-web me-1"></i> En ligne
                      @break
                    @case('phone')
                      <i class="mdi mdi-phone me-1"></i> Téléphone
                      @break
                    @case('walk_in')
                      <i class="mdi mdi-walk me-1"></i> Sur place
                      @break
                    @case('agent')
                      <i class="mdi mdi-account-tie me-1"></i> Par agent
                      @break
                  @endswitch
                </div>
              </div>
              
              @if($appointment->assignedTo)
              <div class="mb-3">
                <label class="form-label text-muted">Agent assigné</label>
                <div>
                  <i class="mdi mdi-account-tie me-1"></i>
                  {{ $appointment->assignedTo->name }}
                </div>
              </div>
              @endif
              
              @if($appointment->estimated_duration)
              <div class="mb-3">
                <label class="form-label text-muted">Durée estimée</label>
                <div>
                  <i class="mdi mdi-timer-outline me-1"></i>
                  {{ $appointment->estimated_duration }} minutes
                </div>
              </div>
              @endif
            </div>
          </div>
          
          @if($appointment->purpose)
          <div class="mt-3">
            <label class="form-label text-muted">Objet du rendez-vous</label>
            <div class="border rounded p-3 bg-light">
              {{ $appointment->purpose }}
            </div>
          </div>
          @endif
          
          @if($appointment->required_documents && count($appointment->required_documents) > 0)
          <div class="mt-3">
            <label class="form-label text-muted">Documents requis</label>
            <div class="d-flex flex-wrap gap-2">
              @foreach($appointment->required_documents as $doc)
                <span class="badge bg-label-secondary">
                  <i class="mdi mdi-file-document-outline me-1"></i>
                  {{ ucfirst(str_replace('_', ' ', $doc)) }}
                </span>
              @endforeach
            </div>
          </div>
          @endif
          
          @if($appointment->internal_notes)
          <div class="mt-3">
            <label class="form-label text-muted">Notes internes</label>
            <div class="border rounded p-3 bg-label-warning">
              <i class="mdi mdi-note-text-outline me-2"></i>
              {{ $appointment->internal_notes }}
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- Timeline des actions -->
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-timeline-outline me-2"></i>
            Historique des actions
          </h5>
        </div>
        <div class="card-body">
          <div class="timeline">
            <!-- Création -->
            <div class="timeline-item">
              <div class="timeline-point timeline-point-success"></div>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="timeline-title">Rendez-vous créé</h6>
                  <small class="text-muted">{{ $appointment->created_at->format('d/m/Y à H:i') }}</small>
                </div>
                <p class="timeline-text">
                  Créé par {{ $appointment->createdBy->name ?? 'Système' }}
                </p>
              </div>
            </div>
            
            <!-- Confirmation -->
            @if($appointment->confirmed_at)
            <div class="timeline-item">
              <div class="timeline-point timeline-point-info"></div>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="timeline-title">Rendez-vous confirmé</h6>
                  <small class="text-muted">{{ $appointment->confirmed_at->format('d/m/Y à H:i') }}</small>
                </div>
              </div>
            </div>
            @endif
            
            <!-- Check-in -->
            @if($appointment->checked_in_at)
            <div class="timeline-item">
              <div class="timeline-point timeline-point-primary"></div>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="timeline-title">Arrivée enregistrée</h6>
                  <small class="text-muted">{{ $appointment->checked_in_at->format('d/m/Y à H:i') }}</small>
                </div>
                @if($appointment->waiting_time)
                <p class="timeline-text">
                  Temps d'attente: {{ $appointment->waiting_time }} minutes
                </p>
                @endif
              </div>
            </div>
            @endif
            
            <!-- Service démarré -->
            @if($appointment->service_started_at)
            <div class="timeline-item">
              <div class="timeline-point timeline-point-warning"></div>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="timeline-title">Service démarré</h6>
                  <small class="text-muted">{{ $appointment->service_started_at->format('d/m/Y à H:i') }}</small>
                </div>
              </div>
            </div>
            @endif
            
            <!-- Terminé -->
            @if($appointment->completed_at)
            <div class="timeline-item">
              <div class="timeline-point timeline-point-success"></div>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="timeline-title">Service terminé</h6>
                  <small class="text-muted">{{ $appointment->completed_at->format('d/m/Y à H:i') }}</small>
                </div>
                @if($appointment->service_duration)
                <p class="timeline-text">
                  Durée du service: {{ $appointment->service_duration }} minutes
                </p>
                @endif
              </div>
            </div>
            @endif
            
            <!-- Annulé -->
            @if($appointment->cancelled_at)
            <div class="timeline-item">
              <div class="timeline-point timeline-point-danger"></div>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="timeline-title">Rendez-vous annulé</h6>
                  <small class="text-muted">{{ $appointment->cancelled_at->format('d/m/Y à H:i') }}</small>
                </div>
                @if($appointment->cancellation_reason)
                <p class="timeline-text">
                  Motif: {{ $appointment->cancellation_reason }}
                </p>
                @endif
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar avec informations complémentaires -->
    <div class="col-lg-4">
      <!-- Statut et métriques -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-information-outline me-2"></i>
            Informations rapides
          </h5>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span>Statut:</span>
            <span class="badge bg-{{ $appointment->status_color }}">{{ $appointment->status_display }}</span>
          </div>
          
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span>Créé il y a:</span>
            <span>{{ $appointment->created_at->diffForHumans() }}</span>
          </div>
          
          @if($appointment->is_overdue)
          <div class="alert alert-warning">
            <i class="mdi mdi-alert-outline me-2"></i>
            <strong>Attention:</strong> Ce rendez-vous est en retard
          </div>
          @endif
          
          @if($appointment->timeSlot->date->isToday())
          <div class="alert alert-info">
            <i class="mdi mdi-calendar-today me-2"></i>
            <strong>Aujourd'hui:</strong> Rendez-vous prévu aujourd'hui
          </div>
          @endif
        </div>
      </div>

      <!-- QR Code pour check-in -->
      @if(in_array($appointment->status, ['confirmed', 'scheduled']))
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-qrcode me-2"></i>
            QR Code Check-in
          </h5>
        </div>
        <div class="card-body text-center">
          <div class="qr-code-container mb-3">
            <!-- Ici on pourrait générer un vrai QR code -->
            <div class="border rounded p-4" style="background: #f8f9fa;">
              <i class="mdi mdi-qrcode mdi-72px text-muted"></i>
              <p class="text-muted mt-2 mb-0">QR Code pour check-in rapide</p>
            </div>
          </div>
          <small class="text-muted">
            Le citoyen peut scanner ce code pour s'enregistrer automatiquement
          </small>
        </div>
      </div>
      @endif

      <!-- Actions rapides -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-lightning-bolt-outline me-2"></i>
            Actions rapides
          </h5>
        </div>
        <div class="card-body">
          <div class="d-grid gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="sendNotification()">
              <i class="mdi mdi-send me-1"></i>
              Envoyer notification
            </button>
            
            <button class="btn btn-outline-info btn-sm" onclick="printDetails()">
              <i class="mdi mdi-printer me-1"></i>
              Imprimer détails
            </button>
            
            <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-secondary btn-sm">
              <i class="mdi mdi-pencil me-1"></i>
              Modifier
            </a>
            
            @if($appointment->citizen_email)
            <a href="mailto:{{ $appointment->citizen_email }}" class="btn btn-outline-success btn-sm">
              <i class="mdi mdi-email me-1"></i>
              Envoyer email
            </a>
            @endif
          </div>
        </div>
      </div>

      <!-- Logs de réception -->
      @if($appointment->receptionLogs && $appointment->receptionLogs->count() > 0)
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-history me-2"></i>
            Logs d'accueil
          </h5>
        </div>
        <div class="card-body">
          @foreach($appointment->receptionLogs->take(5) as $log)
          <div class="d-flex align-items-center mb-2">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-primary">
                {{ substr($log->handledBy->name ?? 'S', 0, 1) }}
              </span>
            </div>
            <div class="flex-grow-1">
              <small class="d-block">{{ $log->action }}</small>
              <small class="text-muted">{{ $log->created_at->format('d/m H:i') }}</small>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
    </div>
  </div>
</div>

@include('content.appointments.partials.modals')
@endsection

@section('page-script')
<script>
// Variables globales
let currentAppointmentId = {{ $appointment->id }};

// Actions AJAX (reprises de l'index)
function confirmAppointment(appointmentId) {
  Swal.fire({
    title: 'Confirmer le rendez-vous',
    text: 'Êtes-vous sûr de vouloir confirmer ce rendez-vous ?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, confirmer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      performAction(appointmentId, 'confirm', 'Rendez-vous confirmé avec succès');
    }
  });
}

function checkInAppointment(appointmentId) {
  Swal.fire({
    title: 'Enregistrer l\'arrivée',
    text: 'Le client est-il présent pour son rendez-vous ?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, enregistrer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      performAction(appointmentId, 'check-in', 'Arrivée enregistrée avec succès');
    }
  });
}

function startService(appointmentId) {
  performAction(appointmentId, 'start-service', 'Service démarré avec succès');
}

function completeAppointment(appointmentId) {
  Swal.fire({
    title: 'Terminer le service',
    text: 'Le service a-t-il été complètement terminé ?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, terminer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      performAction(appointmentId, 'complete', 'Service terminé avec succès');
    }
  });
}

function cancelAppointment(appointmentId) {
  Swal.fire({
    title: 'Annuler le rendez-vous',
    input: 'textarea',
    inputLabel: 'Motif d\'annulation',
    inputPlaceholder: 'Veuillez préciser le motif...',
    inputValidator: (value) => {
      if (!value) {
        return 'Le motif d\'annulation est obligatoire';
      }
    },
    showCancelButton: true,
    confirmButtonText: 'Annuler le rendez-vous',
    cancelButtonText: 'Fermer'
  }).then((result) => {
    if (result.isConfirmed) {
      performAction(appointmentId, 'cancel', 'Rendez-vous annulé avec succès', {
        reason: result.value
      });
    }
  });
}

function markNoShow(appointmentId) {
  Swal.fire({
    title: 'Marquer comme absent',
    text: 'Le client ne s\'est pas présenté à son rendez-vous ?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, marquer absent',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      performAction(appointmentId, 'mark-no-show', 'Rendez-vous marqué comme absent');
    }
  });
}

function rescheduleAppointment(appointmentId) {
  currentAppointmentId = appointmentId;
  $('#rescheduleModal').modal('show');
}

function performAction(appointmentId, action, successMessage, data = {}) {
  const url = `/appointments/${appointmentId}/${action}`;
  
  $.ajax({
    url: url,
    method: 'POST',
    data: {
      ...data,
      _token: '{{ csrf_token() }}'
    },
    success: function(response) {
      if (response.success) {
        Swal.fire('Succès', successMessage, 'success').then(() => {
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

// Actions rapides
function sendNotification() {
  Swal.fire('Info', 'Fonctionnalité d\'envoi de notification à implémenter', 'info');
}

function printDetails() {
  window.print();
}
</script>
@endsection
