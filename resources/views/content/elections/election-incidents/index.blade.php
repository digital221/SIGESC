@extends('layouts/contentNavbarLayout')

@section('title', 'Incidents Électoraux - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- En-tête -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-alert-circle me-2"></i>Incidents Électoraux
          </h5>
          <p class="text-muted mb-0">Gestion et suivi des incidents durant les élections</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#createIncidentModal">
            <i class="mdi mdi-plus me-1"></i>Signaler Incident
          </button>
          <div class="btn-group">
            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="mdi mdi-export me-1"></i>Exporter
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('election_incidents.export.excel') }}">
                <i class="mdi mdi-file-excel me-2"></i>Excel
              </a></li>
              <li><a class="dropdown-item" href="{{ route('election_incidents.export.pdf') }}">
                <i class="mdi mdi-file-pdf me-2"></i>PDF
              </a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Total Incidents</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="totalIncidents">{{ $stats['total'] ?? 0 }}</h4>
              <p class="text-info mb-0">(+{{ $stats['today'] ?? 0 }})</p>
            </div>
            <small class="mb-0">Signalés aujourd'hui</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="mdi mdi-alert-circle mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Critiques</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="criticalIncidents">{{ $stats['critical'] ?? 0 }}</h4>
              <p class="text-danger mb-0">({{ $stats['critical_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">Action immédiate requise</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-danger">
              <i class="mdi mdi-alert-octagon mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">En Cours</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="pendingIncidents">{{ $stats['pending'] ?? 0 }}</h4>
              <p class="text-warning mb-0">({{ $stats['pending_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">En traitement</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-warning">
              <i class="mdi mdi-clock-alert mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Résolus</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="resolvedIncidents">{{ $stats['resolved'] ?? 0 }}</h4>
              <p class="text-success mb-0">({{ $stats['resolved_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">Incidents clôturés</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-success">
              <i class="mdi mdi-check-circle mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <input type="text" class="form-control" id="searchInput" placeholder="Titre, description...">
          </div>
          <div class="col-md-2">
            <label class="form-label">Type</label>
            <select class="form-select" id="typeFilter">
              <option value="">Tous</option>
              <option value="technical">Technique</option>
              <option value="procedural">Procédural</option>
              <option value="security">Sécurité</option>
              <option value="fraud">Fraude</option>
              <option value="material">Matériel</option>
              <option value="other">Autre</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Sévérité</label>
            <select class="form-select" id="severityFilter">
              <option value="">Toutes</option>
              <option value="low">Faible</option>
              <option value="medium">Moyenne</option>
              <option value="high">Élevée</option>
              <option value="critical">Critique</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select class="form-select" id="statusFilter">
              <option value="">Tous</option>
              <option value="open">Ouvert</option>
              <option value="assigned">Assigné</option>
              <option value="in_progress">En cours</option>
              <option value="resolved">Résolu</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Assigné</label>
            <select class="form-select" id="assignedFilter">
              <option value="">Tous</option>
              <option value="me">Mes incidents</option>
              <option value="unassigned">Non assignés</option>
            </select>
          </div>
          <div class="col-md-1">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-1">
              <button type="button" class="btn btn-primary btn-sm" id="applyFilters">
                <i class="mdi mdi-filter"></i>
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFilters">
                <i class="mdi mdi-refresh"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="col-12">
    <div class="card">
      <div class="card-datatable table-responsive">
        <table class="datatables-incidents table border-top" id="incidentsTable">
          <thead>
            <tr>
              <th>Incident</th>
              <th>Type</th>
              <th>Sévérité</th>
              <th>Lieu</th>
              <th>Statut</th>
              <th>Assigné</th>
              <th>Signalé</th>
              <th>Actions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Création -->
<div class="modal fade" id="createIncidentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-alert-circle me-2"></i>Signaler un Incident
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="createIncidentForm">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Titre <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Type <span class="text-danger">*</span></label>
              <select class="form-select" name="type" required>
                <option value="">Sélectionner</option>
                <option value="technical">Technique</option>
                <option value="procedural">Procédural</option>
                <option value="security">Sécurité</option>
                <option value="fraud">Fraude</option>
                <option value="material">Matériel</option>
                <option value="other">Autre</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Sévérité <span class="text-danger">*</span></label>
              <select class="form-select" name="severity" required>
                <option value="">Sélectionner</option>
                <option value="low">Faible</option>
                <option value="medium">Moyenne</option>
                <option value="high">Élevée</option>
                <option value="critical">Critique</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Bureau de Vote</label>
              <select class="form-select" name="voting_station_id">
                <option value="">Sélectionner</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Lieu</label>
              <input type="text" class="form-control" name="location">
            </div>
            <div class="col-12">
              <label class="form-label">Description <span class="text-danger">*</span></label>
              <textarea class="form-control" name="description" rows="4" required></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Date/Heure</label>
              <input type="datetime-local" class="form-control" name="occurred_at">
            </div>
            <div class="col-md-6">
              <label class="form-label">Assigner à</label>
              <select class="form-select" name="assigned_to">
                <option value="">Plus tard</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">
            <i class="mdi mdi-alert-circle me-1"></i>Signaler
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // DataTable
  const incidentsTable = $('#incidentsTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '{{ route("election_incidents.index") }}',
      data: function(d) {
        d.search = $('#searchInput').val();
        d.type = $('#typeFilter').val();
        d.severity = $('#severityFilter').val();
        d.status = $('#statusFilter').val();
        d.assigned = $('#assignedFilter').val();
      }
    },
    columns: [
      { data: 'incident', name: 'incident', orderable: false },
      { data: 'type', name: 'type' },
      { data: 'severity', name: 'severity' },
      { data: 'location', name: 'location', orderable: false },
      { data: 'status', name: 'status' },
      { data: 'assigned_to', name: 'assigned_to', orderable: false },
      { data: 'reported_at', name: 'created_at' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
    },
    responsive: true,
    order: [[6, 'desc']]
  });

  // Filtres
  $('#applyFilters').on('click', function() {
    incidentsTable.ajax.reload();
  });

  $('#resetFilters').on('click', function() {
    $('#searchInput, #typeFilter, #severityFilter, #statusFilter, #assignedFilter').val('');
    incidentsTable.ajax.reload();
  });

  // Formulaire
  $('#createIncidentForm').on('submit', function(e) {
    e.preventDefault();
    
    $.post('{{ route("election_incidents.store") }}', $(this).serialize())
      .done(function(response) {
        if (response.success) {
          $('#createIncidentModal').modal('hide');
          toastr.success('Incident signalé');
          incidentsTable.ajax.reload();
          $('#createIncidentForm')[0].reset();
        }
      })
      .fail(function(xhr) {
        const errors = xhr.responseJSON?.errors;
        if (errors) {
          Object.keys(errors).forEach(key => {
            toastr.error(errors[key][0]);
          });
        }
      });
  });
});

// Actions
function assignIncident(id) {
  // Modal d'assignation
}

function escalateIncident(id) {
  $.post(`/election-incidents/${id}/escalate`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.warning('Incident escaladé');
        $('#incidentsTable').DataTable().ajax.reload();
      }
    });
}

function resolveIncident(id) {
  $.post(`/election-incidents/${id}/resolve`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.success('Incident résolu');
        $('#incidentsTable').DataTable().ajax.reload();
      }
    });
}
</script>
@endsection
