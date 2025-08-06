@extends('layouts/contentNavbarLayout')

@section('title', 'Observateurs Électoraux - SIGESC')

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
            <i class="mdi mdi-account-search me-2"></i>Observateurs Électoraux
          </h5>
          <p class="text-muted mb-0">Gestion des observateurs et accréditations électorales</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createObserverModal">
            <i class="mdi mdi-plus me-1"></i>Ajouter Observateur
          </button>
          <div class="btn-group">
            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="mdi mdi-export me-1"></i>Exporter
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('election_observers.export.excel') }}">
                <i class="mdi mdi-file-excel me-2"></i>Excel
              </a></li>
              <li><a class="dropdown-item" href="{{ route('election_observers.export.pdf') }}">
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
            <span class="text-heading">Total Observateurs</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="totalObservers">{{ $stats['total'] ?? 0 }}</h4>
              <p class="text-info mb-0">(+{{ $stats['new'] ?? 0 }})</p>
            </div>
            <small class="mb-0">Cette semaine</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="mdi mdi-account-search mdi-24px"></i>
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
            <span class="text-heading">Accrédités</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="accreditedObservers">{{ $stats['accredited'] ?? 0 }}</h4>
              <p class="text-success mb-0">({{ $stats['accredited_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">Prêts pour mission</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-success">
              <i class="mdi mdi-certificate mdi-24px"></i>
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
            <span class="text-heading">En Attente</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="pendingObservers">{{ $stats['pending'] ?? 0 }}</h4>
              <p class="text-warning mb-0">({{ $stats['pending_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">Accréditation en cours</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-warning">
              <i class="mdi mdi-clock-outline mdi-24px"></i>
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
            <span class="text-heading">Actifs</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="activeObservers">{{ $stats['active'] ?? 0 }}</h4>
              <p class="text-primary mb-0">({{ $stats['active_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">En mission</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-info">
              <i class="mdi mdi-eye-check mdi-24px"></i>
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
            <input type="text" class="form-control" id="searchInput" placeholder="Nom, organisation...">
          </div>
          <div class="col-md-2">
            <label class="form-label">Type</label>
            <select class="form-select" id="typeFilter">
              <option value="">Tous</option>
              <option value="national">National</option>
              <option value="international">International</option>
              <option value="media">Média</option>
              <option value="civil_society">Société Civile</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select class="form-select" id="statusFilter">
              <option value="">Tous</option>
              <option value="pending">En attente</option>
              <option value="accredited">Accrédité</option>
              <option value="active">Actif</option>
              <option value="suspended">Suspendu</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Élection</label>
            <select class="form-select" id="electionFilter">
              <option value="">Toutes</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Organisation</label>
            <select class="form-select" id="organizationFilter">
              <option value="">Toutes</option>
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
        <table class="datatables-observers table border-top" id="observersTable">
          <thead>
            <tr>
              <th>Observateur</th>
              <th>Type</th>
              <th>Organisation</th>
              <th>Statut</th>
              <th>Accréditation</th>
              <th>Contact</th>
              <th>Actions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Création -->
<div class="modal fade" id="createObserverModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-account-plus me-2"></i>Ajouter un Observateur
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="createObserverForm">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Prénom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="first_name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="last_name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Téléphone</label>
              <input type="tel" class="form-control" name="phone">
            </div>
            <div class="col-md-6">
              <label class="form-label">Type <span class="text-danger">*</span></label>
              <select class="form-select" name="observer_type" required>
                <option value="">Sélectionner</option>
                <option value="national">National</option>
                <option value="international">International</option>
                <option value="media">Média</option>
                <option value="civil_society">Société Civile</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Organisation <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="organization_name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Pays</label>
              <input type="text" class="form-control" name="organization_country">
            </div>
            <div class="col-md-6">
              <label class="form-label">Statut</label>
              <select class="form-select" name="accreditation_status">
                <option value="pending">En attente</option>
                <option value="accredited">Accrédité</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-account-plus me-1"></i>Ajouter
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
  const observersTable = $('#observersTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '{{ route("election_observers.index") }}',
      data: function(d) {
        d.search = $('#searchInput').val();
        d.type = $('#typeFilter').val();
        d.status = $('#statusFilter').val();
        d.election = $('#electionFilter').val();
        d.organization = $('#organizationFilter').val();
      }
    },
    columns: [
      { data: 'observer', name: 'observer', orderable: false },
      { data: 'type', name: 'observer_type' },
      { data: 'organization', name: 'organization_name' },
      { data: 'status', name: 'accreditation_status' },
      { data: 'accreditation', name: 'accreditation_number', orderable: false },
      { data: 'contact', name: 'contact', orderable: false },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
    },
    responsive: true,
    order: [[0, 'asc']]
  });

  // Filtres
  $('#applyFilters').on('click', function() {
    observersTable.ajax.reload();
  });

  $('#resetFilters').on('click', function() {
    $('#searchInput, #typeFilter, #statusFilter, #electionFilter, #organizationFilter').val('');
    observersTable.ajax.reload();
  });

  // Formulaire
  $('#createObserverForm').on('submit', function(e) {
    e.preventDefault();
    
    $.post('{{ route("election_observers.store") }}', $(this).serialize())
      .done(function(response) {
        if (response.success) {
          $('#createObserverModal').modal('hide');
          toastr.success('Observateur ajouté');
          observersTable.ajax.reload();
          $('#createObserverForm')[0].reset();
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
function accreditObserver(id) {
  $.post(`/election-observers/${id}/accredit`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.success('Observateur accrédité');
        $('#observersTable').DataTable().ajax.reload();
      }
    });
}

function revokeObserver(id) {
  if (confirm('Confirmer la révocation de cet observateur ?')) {
    $.post(`/election-observers/${id}/revoke`, { _token: '{{ csrf_token() }}' })
      .done(function(response) {
        if (response.success) {
          toastr.warning('Accréditation révoquée');
          $('#observersTable').DataTable().ajax.reload();
        }
      });
  }
}
</script>
@endsection
