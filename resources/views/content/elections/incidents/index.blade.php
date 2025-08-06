@extends('layouts/contentLayoutMaster')

@section('title', 'Incidents Électoraux - Élections SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('content')
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Incidents</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['total'] ?? 0 }}</h4>
              <small class="text-info">(+3 aujourd'hui)</small>
            </div>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="mdi mdi-alert-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Incidents Critiques</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['critical'] ?? 0 }}</h4>
              <small class="text-danger">(Urgent)</small>
            </div>
          </div>
          <span class="badge bg-label-danger rounded p-2">
            <i class="mdi mdi-alert-circle-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>En Cours</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['pending'] ?? 0 }}</h4>
              <small class="text-warning">(En traitement)</small>
            </div>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="mdi mdi-clock-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Résolus</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['resolved'] ?? 0 }}</h4>
              <small class="text-success">({{ $stats['resolution_rate'] ?? 0 }}%)</small>
            </div>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="mdi mdi-check-circle-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Header avec actions -->
<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title mb-3">
      <i class="mdi mdi-alert-outline me-2"></i>Gestion des Incidents Électoraux
    </h5>
    <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
      <div class="col-md-3">
        <select id="IncidentStatus" class="form-select">
          <option value="">Tous les statuts</option>
          <option value="reported">Signalé</option>
          <option value="investigating">En enquête</option>
          <option value="resolved">Résolu</option>
          <option value="escalated">Escaladé</option>
        </select>
      </div>
      <div class="col-md-3">
        <select id="IncidentSeverity" class="form-select">
          <option value="">Toutes les sévérités</option>
          <option value="low">Faible</option>
          <option value="medium">Moyenne</option>
          <option value="high">Élevée</option>
          <option value="critical">Critique</option>
        </select>
      </div>
      <div class="col-md-3">
        <select id="IncidentType" class="form-select">
          <option value="">Tous les types</option>
          <option value="technical">Technique</option>
          <option value="procedural">Procédural</option>
          <option value="security">Sécurité</option>
          <option value="fraud">Fraude</option>
        </select>
      </div>
      <div class="col-md-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addIncidentModal">
          <i class="mdi mdi-plus me-1"></i>Signaler Incident
        </button>
      </div>
    </div>
  </div>

  <div class="card-datatable table-responsive">
    <table class="datatables-incidents table border-top">
      <thead>
        <tr>
          <th>ID</th>
          <th>Type</th>
          <th>Description</th>
          <th>Bureau</th>
          <th>Sévérité</th>
          <th>Statut</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Modal Signaler Incident -->
<div class="modal fade" id="addIncidentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-alert-outline me-2"></i>Signaler un Incident
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="addIncidentForm">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Type d'Incident</label>
              <select name="type" class="form-select" required>
                <option value="">Sélectionner</option>
                <option value="technical">Technique</option>
                <option value="procedural">Procédural</option>
                <option value="security">Sécurité</option>
                <option value="fraud">Fraude</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Sévérité</label>
              <select name="severity" class="form-select" required>
                <option value="">Sélectionner</option>
                <option value="low">Faible</option>
                <option value="medium">Moyenne</option>
                <option value="high">Élevée</option>
                <option value="critical">Critique</option>
              </select>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Titre</label>
              <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Signaler</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script>
$(function () {
  'use strict';

  var dt_incidents = $('.datatables-incidents').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('incidents.index') }}",
      data: function (d) {
        d.status = $('#IncidentStatus').val();
        d.severity = $('#IncidentSeverity').val();
        d.type = $('#IncidentType').val();
      }
    },
    columns: [
      { data: 'id' },
      { data: 'type' },
      { data: 'title' },
      { data: 'voting_station' },
      { data: 'severity' },
      { data: 'status' },
      { data: 'created_at' },
      { data: 'actions' }
    ],
    columnDefs: [
      {
        targets: 0,
        render: function (data) {
          return '<span class="badge bg-label-secondary">#' + data + '</span>';
        }
      },
      {
        targets: 1,
        render: function (data) {
          var colors = {
            'technical': 'info',
            'procedural': 'warning', 
            'security': 'danger',
            'fraud': 'dark'
          };
          return '<span class="badge bg-label-' + (colors[data] || 'secondary') + '">' + data + '</span>';
        }
      },
      {
        targets: 4,
        render: function (data) {
          var colors = {
            'low': 'success',
            'medium': 'warning',
            'high': 'danger', 
            'critical': 'dark'
          };
          return '<span class="badge bg-label-' + (colors[data] || 'secondary') + '">' + data + '</span>';
        }
      },
      {
        targets: 5,
        render: function (data) {
          var colors = {
            'reported': 'info',
            'investigating': 'warning',
            'resolved': 'success',
            'escalated': 'danger'
          };
          return '<span class="badge bg-label-' + (colors[data] || 'secondary') + '">' + data + '</span>';
        }
      },
      {
        targets: -1,
        searchable: false,
        orderable: false,
        render: function (data, type, full) {
          return '<div class="dropdown">' +
            '<button class="btn btn-sm btn-icon btn-secondary" data-bs-toggle="dropdown">' +
            '<i class="mdi mdi-dots-vertical"></i>' +
            '</button>' +
            '<ul class="dropdown-menu">' +
            '<li><a class="dropdown-item" href="#">Voir</a></li>' +
            '<li><a class="dropdown-item" href="#">Modifier</a></li>' +
            '<li><a class="dropdown-item" href="#">Résoudre</a></li>' +
            '</ul>' +
            '</div>';
        }
      }
    ],
    order: [[0, 'desc']],
    language: {
      search: '',
      searchPlaceholder: 'Rechercher...'
    }
  });

  // Filtres
  $('#IncidentStatus, #IncidentSeverity, #IncidentType').on('change', function () {
    dt_incidents.draw();
  });

  // Form submission
  $('#addIncidentForm').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
      url: "{{ route('incidents.store') }}",
      method: 'POST',
      data: $(this).serialize(),
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        $('#addIncidentModal').modal('hide');
        dt_incidents.ajax.reload();
        
        Swal.fire({
          icon: 'success',
          title: 'Succès!',
          text: 'Incident signalé avec succès'
        });
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error', 
          title: 'Erreur!',
          text: 'Une erreur est survenue'
        });
      }
    });
  });
});
</script>
@endsection
