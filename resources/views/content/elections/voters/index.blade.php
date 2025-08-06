@extends('layouts/contentLayoutMaster')

@section('title', 'Gestion des Électeurs - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Gestion Élections /</span> Gestion des Électeurs
</h4>

<!-- KPIs Cards -->
<div class="row mb-4">
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-primary rounded">
              <i class="mdi mdi-account-group mdi-24px"></i>
            </div>
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-dots-vertical mdi-24px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt1">
              <a class="dropdown-item" href="{{ route('elections.voters.create') }}">Nouvel électeur</a>
              <a class="dropdown-item" href="{{ route('elections.voters.export.excel') }}">Exporter Excel</a>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Total Électeurs</span>
        <h3 class="card-title text-nowrap mb-2" id="total-voters">{{ number_format($stats['total']) }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up mdi-14px"></i>
          Inscrits
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-success rounded">
              <i class="mdi mdi-check-circle mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Électeurs Actifs</span>
        <h3 class="card-title text-nowrap mb-2" id="active-voters">{{ number_format($stats['active']) }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up mdi-14px"></i>
          {{ $stats['total'] > 0 ? round(($stats['active'] / $stats['total']) * 100, 1) : 0 }}%
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-warning rounded">
              <i class="mdi mdi-clock-outline mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">En Attente</span>
        <h3 class="card-title text-nowrap mb-2" id="pending-voters">{{ number_format($stats['pending']) }}</h3>
        <small class="text-warning fw-semibold">
          <i class="mdi mdi-clock mdi-14px"></i>
          À traiter
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-danger rounded">
              <i class="mdi mdi-cancel mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Suspendus/Rejetés</span>
        <h3 class="card-title text-nowrap mb-2" id="inactive-voters">{{ number_format($stats['suspended'] + $stats['rejected']) }}</h3>
        <small class="text-danger fw-semibold">
          <i class="mdi mdi-arrow-down mdi-14px"></i>
          Inactifs
        </small>
      </div>
    </div>
  </div>
</div>

<!-- Filters and Actions -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Liste des Électeurs</h5>
    <div class="d-flex gap-2">
      @can('create_voters')
      <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('elections.voters.create') }}'">
        <i class="mdi mdi-plus mdi-16px me-1"></i>
        Nouvel Électeur
      </button>
      @endcan
      @can('export_voters')
      <div class="btn-group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-export mdi-16px me-1"></i>
          Exporter
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ route('elections.voters.export.excel') }}">
            <i class="mdi mdi-file-excel mdi-16px me-2"></i>Excel
          </a></li>
          <li><a class="dropdown-item" href="{{ route('elections.voters.export.pdf') }}">
            <i class="mdi mdi-file-pdf mdi-16px me-2"></i>PDF
          </a></li>
        </ul>
      </div>
      @endcan
    </div>
  </div>
  
  <div class="card-body">
    <!-- Filtres -->
    <form id="filtersForm" class="row g-3 mb-4">
      <div class="col-md-3">
        <label class="form-label">Recherche</label>
        <input type="text" class="form-control" name="search" placeholder="Nom, email, ID électeur..." value="{{ request('search') }}">
      </div>
      
      <div class="col-md-2">
        <label class="form-label">Statut</label>
        <select class="form-select" name="status">
          <option value="">Tous les statuts</option>
          <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
          <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
          <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
        </select>
      </div>
      
      <div class="col-md-3">
        <label class="form-label">Bureau de Vote</label>
        <select class="form-select" name="voting_station_id">
          <option value="">Tous les bureaux</option>
          @foreach($votingStations as $station)
          <option value="{{ $station->id }}" {{ request('voting_station_id') == $station->id ? 'selected' : '' }}>
            {{ $station->name }}
          </option>
          @endforeach
        </select>
      </div>
      
      <div class="col-md-2">
        <label class="form-label">Date début</label>
        <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
      </div>
      
      <div class="col-md-2">
        <label class="form-label">Date fin</label>
        <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
      </div>
      
      <div class="col-12">
        <button type="submit" class="btn btn-primary me-2">
          <i class="mdi mdi-magnify mdi-16px me-1"></i>
          Filtrer
        </button>
        <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
          <i class="mdi mdi-refresh mdi-16px me-1"></i>
          Réinitialiser
        </button>
      </div>
    </form>

    <!-- Table Container -->
    <div id="votersTableContainer">
      @include('content.elections.voters.partials.table')
    </div>
  </div>
</div>

<!-- Modals -->
@include('content.elections.voters.partials.modals')

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialisation des filtres
  $('#filtersForm').on('submit', function(e) {
    e.preventDefault();
    loadVoters();
  });

  // Auto-submit sur changement de select
  $('select[name="status"], select[name="voting_station_id"]').on('change', function() {
    loadVoters();
  });

  // Recherche en temps réel avec délai
  let searchTimeout;
  $('input[name="search"]').on('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
      loadVoters();
    }, 500);
  });
});

function loadVoters() {
  const formData = $('#filtersForm').serialize();
  
  $.ajax({
    url: '{{ route("elections.voters.index") }}',
    type: 'GET',
    data: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    },
    success: function(response) {
      $('#votersTableContainer').html(response.html);
      
      // Mettre à jour les KPIs
      if (response.stats) {
        $('#total-voters').text(new Intl.NumberFormat().format(response.stats.total));
        $('#active-voters').text(new Intl.NumberFormat().format(response.stats.active));
        $('#pending-voters').text(new Intl.NumberFormat().format(response.stats.pending));
        $('#inactive-voters').text(new Intl.NumberFormat().format(response.stats.suspended + response.stats.rejected));
      }
    },
    error: function(xhr) {
      console.error('Erreur lors du chargement:', xhr);
      Swal.fire({
        title: 'Erreur',
        text: 'Erreur lors du chargement des données',
        icon: 'error'
      });
    }
  });
}

function resetFilters() {
  $('#filtersForm')[0].reset();
  loadVoters();
}

// Actions sur les électeurs
function approveVoter(voterId) {
  Swal.fire({
    title: 'Approuver cet électeur ?',
    text: "L'électeur sera activé et pourra participer aux élections",
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, approuver',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-success me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}/approve`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Approuvé !',
              text: response.message,
              icon: 'success'
            });
            loadVoters();
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors de l\'approbation',
            icon: 'error'
          });
        }
      });
    }
  });
}

function rejectVoter(voterId) {
  Swal.fire({
    title: 'Rejeter cet électeur',
    input: 'textarea',
    inputLabel: 'Motif du rejet',
    inputPlaceholder: 'Expliquez pourquoi cette inscription est rejetée...',
    inputAttributes: {
      'aria-label': 'Motif du rejet'
    },
    showCancelButton: true,
    confirmButtonText: 'Rejeter',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-danger me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false,
    inputValidator: (value) => {
      if (!value) {
        return 'Vous devez indiquer un motif de rejet'
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}/reject`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          rejection_reason: result.value
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Rejeté !',
              text: response.message,
              icon: 'success'
            });
            loadVoters();
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors du rejet',
            icon: 'error'
          });
        }
      });
    }
  });
}

function deleteVoter(voterId) {
  Swal.fire({
    title: 'Supprimer cet électeur ?',
    text: "Cette action est irréversible !",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-danger me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}`,
        type: 'DELETE',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Supprimé !',
              text: response.message,
              icon: 'success'
            });
            loadVoters();
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors de la suppression',
            icon: 'error'
          });
        }
      });
    }
  });
}
</script>
@endsection
