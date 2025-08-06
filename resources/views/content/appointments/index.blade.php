@extends('layouts.contentNavbarLayout')

@section('title', 'Rendez-vous & Accueil - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête avec statistiques -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <h4 class="card-title mb-0">
              <i class="mdi mdi-calendar-clock-outline me-2"></i>
              Rendez-vous & Accueil
            </h4>
            <p class="text-muted mb-0">Gestion complète des rendez-vous consulaires</p>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#quickAppointmentModal">
              <i class="mdi mdi-calendar-plus me-1"></i>
              Rendez-vous rapide
            </button>
            <a href="{{ route('appointments.create') }}" class="btn btn-outline-primary">
              <i class="mdi mdi-calendar-plus me-1"></i>
              Nouveau rendez-vous
            </a>
            <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#scanQRModal">
              <i class="mdi mdi-qrcode-scan me-1"></i>
              Scan QR
            </button>
            <a href="{{ route('appointments.dashboard') }}" class="btn btn-outline-info">
              <i class="mdi mdi-view-dashboard-outline me-1"></i>
              Dashboard
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques rapides -->
  <div class="row mb-4">
    <div class="col-xl-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar mx-auto mb-2">
            <span class="avatar-initial rounded-circle bg-label-primary">
              <i class="mdi mdi-calendar-multiple mdi-24px"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $stats['total'] }}</h4>
          <small class="text-muted">Total</small>
        </div>
      </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar mx-auto mb-2">
            <span class="avatar-initial rounded-circle bg-label-success">
              <i class="mdi mdi-calendar-today mdi-24px"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $stats['today'] }}</h4>
          <small class="text-muted">Aujourd'hui</small>
        </div>
      </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar mx-auto mb-2">
            <span class="avatar-initial rounded-circle bg-label-info">
              <i class="mdi mdi-clock-outline mdi-24px"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $stats['upcoming'] }}</h4>
          <small class="text-muted">À venir</small>
        </div>
      </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar mx-auto mb-2">
            <span class="avatar-initial rounded-circle bg-label-success">
              <i class="mdi mdi-check-circle-outline mdi-24px"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $stats['completed'] }}</h4>
          <small class="text-muted">Terminés</small>
        </div>
      </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar mx-auto mb-2">
            <span class="avatar-initial rounded-circle bg-label-warning">
              <i class="mdi mdi-cancel mdi-24px"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $stats['cancelled'] }}</h4>
          <small class="text-muted">Annulés</small>
        </div>
      </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar mx-auto mb-2">
            <span class="avatar-initial rounded-circle bg-label-danger">
              <i class="mdi mdi-account-off-outline mdi-24px"></i>
            </span>
          </div>
          <h4 class="mb-0">{{ $stats['no_show'] }}</h4>
          <small class="text-muted">Absents</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Répartition par service -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-pie me-2"></i>
            Répartition par service
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($serviceStats as $service => $count)
            <div class="col-lg-2 col-md-3 col-6 mb-3">
              <div class="d-flex align-items-center">
                <div class="avatar me-2">
                  <span class="avatar-initial rounded-circle bg-label-{{ $loop->index % 2 == 0 ? 'primary' : 'info' }}">
                    @switch($service)
                      @case('visa')
                        <i class="mdi mdi-passport mdi-20px"></i>
                        @break
                      @case('consular_card')
                        <i class="mdi mdi-id-card mdi-20px"></i>
                        @break
                      @case('civil_status')
                        <i class="mdi mdi-file-document-outline mdi-20px"></i>
                        @break
                      @case('legalization')
                        <i class="mdi mdi-certificate mdi-20px"></i>
                        @break
                      @case('passport')
                        <i class="mdi mdi-passport mdi-20px"></i>
                        @break
                      @default
                        <i class="mdi mdi-help-circle-outline mdi-20px"></i>
                    @endswitch
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $count }}</h6>
                  <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $service)) }}</small>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-filter-outline me-2"></i>
            Filtres
          </h5>
        </div>
        <div class="card-body">
          <form method="GET" action="{{ route('appointments.index') }}" class="row g-3">
            <div class="col-md-2">
              <label class="form-label">Statut</label>
              <select name="status" class="form-select">
                <option value="">Tous les statuts</option>
                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Programmé</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Arrivé</option>
                <option value="in_service" {{ request('status') == 'in_service' ? 'selected' : '' }}>En service</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>Absent</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label">Service</label>
              <select name="service_type" class="form-select">
                <option value="">Tous les services</option>
                <option value="visa" {{ request('service_type') == 'visa' ? 'selected' : '' }}>Visa</option>
                <option value="consular_card" {{ request('service_type') == 'consular_card' ? 'selected' : '' }}>Carte Consulaire</option>
                <option value="civil_status" {{ request('service_type') == 'civil_status' ? 'selected' : '' }}>État Civil</option>
                <option value="legalization" {{ request('service_type') == 'legalization' ? 'selected' : '' }}>Légalisation</option>
                <option value="passport" {{ request('service_type') == 'passport' ? 'selected' : '' }}>Passeport</option>
                <option value="social_affairs" {{ request('service_type') == 'social_affairs' ? 'selected' : '' }}>Affaires Sociales</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label">Priorité</label>
              <select name="priority" class="form-select">
                <option value="">Toutes les priorités</option>
                <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normale</option>
                <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgente</option>
                <option value="vip" {{ request('priority') == 'vip' ? 'selected' : '' }}>VIP</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label">Date début</label>
              <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
              <label class="form-label">Date fin</label>
              <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
              <label class="form-label">Recherche</label>
              <input type="text" name="search" class="form-control" placeholder="Nom, email, téléphone..." value="{{ request('search') }}">
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-magnify me-1"></i>
                Filtrer
              </button>
              <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-refresh me-1"></i>
                Réinitialiser
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Liste des rendez-vous -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-format-list-bulleted me-2"></i>
            Liste des rendez-vous
          </h5>
          <div class="d-flex gap-2">
            <div class="btn-group" role="group">
              <button class="btn btn-outline-success btn-sm" onclick="exportExcel()">
                <i class="mdi mdi-file-excel me-1"></i>
                Excel
              </button>
              <button class="btn btn-outline-danger btn-sm" onclick="exportPdf()">
                <i class="mdi mdi-file-pdf me-1"></i>
                PDF
              </button>
            </div>
            <button class="btn btn-outline-primary btn-sm" onclick="refreshData()">
              <i class="mdi mdi-refresh me-1"></i>
              Actualiser
            </button>
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                <i class="mdi mdi-cog me-1"></i>
                Actions
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('time-slots.index') }}">
                  <i class="mdi mdi-clock-outline me-2"></i>Gérer les créneaux
                </a></li>
                <li><a class="dropdown-item" href="{{ route('reception.queue') }}">
                  <i class="mdi mdi-account-group me-2"></i>File d'attente
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><button class="dropdown-item" onclick="showBulkActions()">
                  <i class="mdi mdi-select-multiple me-2"></i>Actions groupées
                </button></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover" id="appointmentsTable">
              <thead>
                <tr>
                  <th>Numéro</th>
                  <th>Citoyen</th>
                  <th>Service</th>
                  <th>Date & Heure</th>
                  <th>Statut</th>
                  <th>Priorité</th>
                  <th>Agent</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($appointments as $appointment)
                <tr>
                  <td>
                    <strong>{{ $appointment->appointment_number }}</strong>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar me-2">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                          {{ substr($appointment->citizen_name, 0, 1) }}
                        </span>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ $appointment->citizen_name }}</h6>
                        <small class="text-muted">{{ $appointment->citizen_email }}</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-label-info">{{ $appointment->service_type_display }}</span>
                  </td>
                  <td>
                    <div>
                      <strong>{{ $appointment->timeSlot->date->format('d/m/Y') }}</strong><br>
                      <small class="text-muted">{{ $appointment->timeSlot->formatted_time_range }}</small>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-{{ $appointment->status_color }}">{{ $appointment->status_display }}</span>
                  </td>
                  <td>
                    <span class="badge bg-label-{{ $appointment->priority_color }}">{{ $appointment->priority_display }}</span>
                  </td>
                  <td>
                    @if($appointment->assignedTo)
                      <small>{{ $appointment->assignedTo->name }}</small>
                    @else
                      <span class="text-muted">Non assigné</span>
                    @endif
                  </td>
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                        Actions
                      </button>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('appointments.show', $appointment) }}">
                          <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                        </a></li>
                        
                        @if($appointment->status === 'scheduled')
                          <li><button class="dropdown-item" onclick="confirmAppointment({{ $appointment->id }})">
                            <i class="mdi mdi-check-circle-outline me-2"></i>Confirmer
                          </button></li>
                        @endif
                        
                        @if(in_array($appointment->status, ['scheduled', 'confirmed']))
                          <li><button class="dropdown-item" onclick="checkInAppointment({{ $appointment->id }})">
                            <i class="mdi mdi-login me-2"></i>Check-in
                          </button></li>
                        @endif
                        
                        @if($appointment->status === 'checked_in')
                          <li><button class="dropdown-item" onclick="startService({{ $appointment->id }})">
                            <i class="mdi mdi-play-circle-outline me-2"></i>Démarrer service
                          </button></li>
                        @endif
                        
                        @if($appointment->status === 'in_service')
                          <li><button class="dropdown-item" onclick="completeAppointment({{ $appointment->id }})">
                            <i class="mdi mdi-check-all me-2"></i>Terminer
                          </button></li>
                        @endif
                        
                        @if(in_array($appointment->status, ['scheduled', 'confirmed', 'checked_in']))
                          <li><hr class="dropdown-divider"></li>
                          <li><button class="dropdown-item text-warning" onclick="rescheduleAppointment({{ $appointment->id }})">
                            <i class="mdi mdi-calendar-edit me-2"></i>Reprogrammer
                          </button></li>
                          <li><button class="dropdown-item text-danger" onclick="cancelAppointment({{ $appointment->id }})">
                            <i class="mdi mdi-cancel me-2"></i>Annuler
                          </button></li>
                        @endif
                        
                        @if($appointment->status === 'confirmed' && $appointment->timeSlot->date->isToday())
                          <li><button class="dropdown-item text-danger" onclick="markNoShow({{ $appointment->id }})">
                            <i class="mdi mdi-account-off-outline me-2"></i>Marquer absent
                          </button></li>
                        @endif
                      </ul>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="8" class="text-center py-4">
                    <div class="empty-state">
                      <i class="mdi mdi-calendar-remove mdi-48px text-muted mb-3"></i>
                      <h5 class="text-muted">Aucun rendez-vous trouvé</h5>
                      <p class="text-muted">Créez votre premier rendez-vous ou modifiez vos filtres</p>
                      <a href="{{ route('appointments.create') }}" class="btn btn-primary">
                        <i class="mdi mdi-calendar-plus me-1"></i>
                        Nouveau rendez-vous
                      </a>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          
          <!-- Pagination -->
          @if($appointments->hasPages())
          <div class="d-flex justify-content-center mt-4">
            {{ $appointments->withQueryString()->links() }}
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@include('content.appointments.partials.modals')
@endsection

@section('page-script')
<script>
// Initialiser DataTable
$(document).ready(function() {
  $('#appointmentsTable').DataTable({
    responsive: true,
    pageLength: 15,
    order: [[0, 'desc']],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
    }
  });
});

// Actions AJAX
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

// Fonctions utilitaires supplémentaires
function refreshData() {
  location.reload();
}

function showBulkActions() {
  Swal.fire({
    title: 'Actions groupées',
    html: `
      <div class="text-start">
        <p>Sélectionnez d'abord les rendez-vous dans le tableau, puis choisissez une action :</p>
        <div class="d-grid gap-2">
          <button class="btn btn-outline-success" onclick="bulkConfirm()">Confirmer sélectionnés</button>
          <button class="btn btn-outline-warning" onclick="bulkReschedule()">Reprogrammer sélectionnés</button>
          <button class="btn btn-outline-danger" onclick="bulkCancel()">Annuler sélectionnés</button>
        </div>
      </div>
    `,
    showConfirmButton: false,
    showCancelButton: true,
    cancelButtonText: 'Fermer'
  });
}

function bulkConfirm() {
  Swal.fire('Info', 'Fonctionnalité d\'actions groupées à implémenter', 'info');
}

function bulkReschedule() {
  Swal.fire('Info', 'Fonctionnalité d\'actions groupées à implémenter', 'info');
}

function bulkCancel() {
  Swal.fire('Info', 'Fonctionnalité d\'actions groupées à implémenter', 'info');
}

// Exports
function exportExcel() {
  window.location.href = '{{ route("appointments.export.excel") }}?' + new URLSearchParams(window.location.search);
}

function exportPdf() {
  window.location.href = '{{ route("appointments.export.pdf") }}?' + new URLSearchParams(window.location.search);
}
</script>
@endsection
