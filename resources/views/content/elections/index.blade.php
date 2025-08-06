@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Gestion Élections')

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
    <!-- Toast pour les notifications -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div id="cardToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="mdi mdi-alert-circle-outline me-2 text-primary"></i>
                <strong class="me-auto" id="cardToastTitle">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
            <div class="toast-body" id="cardToastMessage">
                Message de notification
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-vote mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🗳️ Gestion Élections</h4>
                                <p class="text-muted mb-0">Gestion des élections et processus démocratiques consulaires</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('elections.dashboard') }}" class="btn btn-outline-info">
                                <i class="mdi mdi-chart-line me-1"></i>Tableau de Bord
                            </a>
                            <a href="{{ route('elections.create') }}" class="btn btn-primary">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle Élection
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    <i class="mdi mdi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

<!-- Statistiques rapides -->
<div class="row mb-4">
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-primary rounded">
              <i class="mdi mdi-vote mdi-24px"></i>
            </div>
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-dots-vertical mdi-24px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt1">
              <a class="dropdown-item" href="{{ route('elections.dashboard') }}">Voir détails</a>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Total Élections</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['total_elections'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up"></i> +{{ $stats['active_elections'] ?? 0 }} actives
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
              <i class="mdi mdi-account-group mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Électeurs Inscrits</span>
        <h3 class="card-title text-nowrap mb-2">{{ number_format($stats['total_voters'] ?? 0) }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up"></i> +{{ $stats['pending_voters'] ?? 0 }} en attente
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-info rounded">
              <i class="mdi mdi-office-building mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Bureaux de Vote</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['total_stations'] ?? 0 }}</h3>
        <small class="text-info fw-semibold">
          <i class="mdi mdi-check-circle"></i> {{ $stats['active_stations'] ?? 0 }} opérationnels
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
              <i class="mdi mdi-chart-line mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Taux Participation</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['participation_rate'] ?? 0 }}%</h3>
        <small class="text-warning fw-semibold">
          <i class="mdi mdi-trending-up"></i> Dernière élection
        </small>
      </div>
    </div>
  </div>
</div>

<!-- Actions rapides -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Actions Rapides</h5>
      </div>
      <div class="card-body">
        <div class="row">
          @can('elections.create')
          <div class="col-lg-2 col-md-4 col-6 mb-3">
            <a href="{{ route('elections.create') }}" class="btn btn-primary w-100">
              <i class="mdi mdi-plus me-1"></i>
              Nouvelle Élection
            </a>
          </div>
          @endcan
          
          @can('voters.create')
          <div class="col-lg-2 col-md-4 col-6 mb-3">
            <a href="{{ route('voters.create') }}" class="btn btn-success w-100">
              <i class="mdi mdi-account-plus me-1"></i>
              Inscrire Électeur
            </a>
          </div>
          @endcan
          
          @can('voting_stations.create')
          <div class="col-lg-2 col-md-4 col-6 mb-3">
            <a href="{{ route('voting_stations.create') }}" class="btn btn-info w-100">
              <i class="mdi mdi-office-building-plus me-1"></i>
              Nouveau Bureau
            </a>
          </div>
          @endcan
          
          @can('results.view')
          <div class="col-lg-2 col-md-4 col-6 mb-3">
            <a href="{{ route('results.index') }}" class="btn btn-warning w-100">
              <i class="mdi mdi-chart-bar me-1"></i>
              Résultats
            </a>
          </div>
          @endcan
          
          @can('maps.view')
          <div class="col-lg-2 col-md-4 col-6 mb-3">
            <a href="{{ route('voting_stations.map') }}" class="btn btn-secondary w-100">
              <i class="mdi mdi-map me-1"></i>
              Cartographie
            </a>
          </div>
          @endcan
          
          @can('election_reports.view')
          <div class="col-lg-2 col-md-4 col-6 mb-3">
            <a href="{{ route('elections.dashboard') }}" class="btn btn-dark w-100">
              <i class="mdi mdi-file-chart me-1"></i>
              Rapports
            </a>
          </div>
          @endcan
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Filtres et recherche -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Filtres de Recherche</h5>
    <button type="button" class="btn btn-sm btn-outline-secondary" id="resetFilters">
      <i class="mdi mdi-refresh me-1"></i> Réinitialiser
    </button>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">Statut</label>
        <select class="form-select" id="statusFilter">
          <option value="">Tous les statuts</option>
          <option value="draft">Brouillon</option>
          <option value="active">Active</option>
          <option value="voting">Vote en cours</option>
          <option value="completed">Terminée</option>
          <option value="cancelled">Annulée</option>
        </select>
      </div>
      
      <div class="col-md-3 mb-3">
        <label class="form-label">Type</label>
        <select class="form-select" id="typeFilter">
          <option value="">Tous les types</option>
          <option value="presidential">Présidentielle</option>
          <option value="legislative">Législative</option>
          <option value="local">Locale</option>
          <option value="referendum">Référendum</option>
        </select>
      </div>
      
      <div class="col-md-3 mb-3">
        <label class="form-label">Période</label>
        <select class="form-select" id="periodFilter">
          <option value="">Toutes les périodes</option>
          <option value="upcoming">À venir</option>
          <option value="current">En cours</option>
          <option value="past">Passées</option>
        </select>
      </div>
      
      <div class="col-md-3 mb-3">
        <label class="form-label">Recherche</label>
        <div class="input-group">
          <input type="text" class="form-control" id="searchInput" placeholder="Nom, description...">
          <button class="btn btn-outline-primary" type="button" id="searchBtn">
            <i class="mdi mdi-magnify"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Liste des élections -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Liste des Élections</h5>
    <div class="d-flex gap-2">
      @can('elections.export')
      <div class="btn-group">
        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-export me-1"></i> Exporter
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ route('elections.export.excel') }}">
            <i class="mdi mdi-file-excel me-2"></i> Excel
          </a></li>
          <li><a class="dropdown-item" href="{{ route('elections.export.pdf') }}">
            <i class="mdi mdi-file-pdf me-2"></i> PDF
          </a></li>
        </ul>
      </div>
      @endcan
      
      @can('elections.create')
      <a href="{{ route('elections.create') }}" class="btn btn-sm btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Élection
      </a>
      @endcan
    </div>
  </div>
  
  <div class="card-datatable table-responsive">
    <table class="datatables-elections table border-top" id="electionsTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Type</th>
          <th>Date de Vote</th>
          <th>Statut</th>
          <th>Électeurs</th>
          <th>Bureaux</th>
          <th>Participation</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($elections as $election)
        <tr>
          <td>{{ $election->id }}</td>
          <td>
            <div class="d-flex flex-column">
              <span class="fw-semibold">{{ $election->name }}</span>
              <small class="text-muted">{{ Str::limit($election->description, 50) }}</small>
            </div>
          </td>
          <td>
            <span class="badge bg-label-info">{{ $election->type_display }}</span>
          </td>
          <td>
            <div class="d-flex flex-column">
              <span>{{ $election->voting_date ? $election->voting_date->format('d/m/Y') : 'Non définie' }}</span>
              <small class="text-muted">{{ $election->voting_date ? $election->voting_date->format('H:i') : '' }}</small>
            </div>
          </td>
          <td>
            <span class="badge bg-label-{{ $election->status_color }}">{{ $election->status_display }}</span>
          </td>
          <td>
            <span class="fw-semibold">{{ number_format($election->voters_count) }}</span>
          </td>
          <td>
            <span class="fw-semibold">{{ $election->voting_stations_count }}</span>
          </td>
          <td>
            @if($election->status === 'completed')
              <div class="d-flex align-items-center">
                <div class="progress w-100 me-2" style="height: 6px;">
                  <div class="progress-bar" role="progressbar" style="width: {{ $election->participation_rate }}%"></div>
                </div>
                <span class="text-nowrap">{{ $election->participation_rate }}%</span>
              </div>
            @else
              <span class="text-muted">-</span>
            @endif
          </td>
          <td>
            <div class="dropdown">
              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <div class="dropdown-menu">
                @can('view_elections')
                <a class="dropdown-item" href="{{ route('elections.show', $election) }}">
                  <i class="mdi mdi-eye-outline me-2"></i> Voir
                </a>
                @endcan
                
                @can('elections.edit')
                <a class="dropdown-item" href="{{ route('elections.edit', $election) }}">
                  <i class="mdi mdi-pencil-outline me-2"></i> Modifier
                </a>
                @endcan
                
                @can('elections.manage')
                @if($election->status === 'draft')
                <a class="dropdown-item text-success" href="javascript:void(0);" onclick="activateElection({{ $election->id }})">
                  <i class="mdi mdi-check-circle-outline me-2"></i> Activer
                </a>
                @elseif($election->status === 'active')
                <a class="dropdown-item text-primary" href="javascript:void(0);" onclick="startVoting({{ $election->id }})">
                  <i class="mdi mdi-play-circle-outline me-2"></i> Démarrer Vote
                </a>
                @elseif($election->status === 'voting')
                <a class="dropdown-item text-warning" href="javascript:void(0);" onclick="completeElection({{ $election->id }})">
                  <i class="mdi mdi-stop-circle-outline me-2"></i> Terminer
                </a>
                @endif
                @endcan
                
                <div class="dropdown-divider"></div>
                
                @if($election->status === 'completed')
                <a class="dropdown-item" href="{{ route('elections.results.export', $election) }}">
                  <i class="mdi mdi-download me-2"></i> Exporter Résultats
                </a>
                @endif
                
                @can('elections.delete')
                @if($election->status === 'draft')
                <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteElection({{ $election->id }})">
                  <i class="mdi mdi-delete-outline me-2"></i> Supprimer
                </a>
                @endif
                @endcan
              </div>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modals pour les actions -->
@include('content.elections.partials.modals')

        </div>
    </div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialisation DataTable
  var table = $('#electionsTable').DataTable({
    responsive: true,
    pageLength: 25,
    order: [[0, 'desc']],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
    },
    columnDefs: [
      { targets: [8], orderable: false, searchable: false }
    ]
  });

  // Filtres
  $('#statusFilter, #typeFilter, #periodFilter').on('change', function() {
    applyFilters();
  });

  $('#searchInput').on('keyup', function() {
    table.search(this.value).draw();
  });

  $('#searchBtn').on('click', function() {
    table.search($('#searchInput').val()).draw();
  });

  $('#resetFilters').on('click', function() {
    $('#statusFilter, #typeFilter, #periodFilter').val('');
    $('#searchInput').val('');
    table.search('').draw();
    applyFilters();
  });

  function applyFilters() {
    var status = $('#statusFilter').val();
    var type = $('#typeFilter').val();
    var period = $('#periodFilter').val();
    
    // Appliquer les filtres via AJAX si nécessaire
    // Pour l'instant, filtrage côté client
    table.columns(4).search(status).draw();
  }
});

// Actions AJAX
function activateElection(id) {
  Swal.fire({
    title: 'Activer l\'élection ?',
    text: "Cette action rendra l'élection active et permettra les inscriptions.",
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, activer',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-success me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false,
    allowOutsideClick: false,
    allowEscapeKey: false,
    backdrop: true
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/${id}/activate`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Activée !',
              text: response.message,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur !',
            text: 'Une erreur est survenue lors de l\'activation.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-danger'
            }
          });
        }
      });
    }
  });
}

function startVoting(id) {
  Swal.fire({
    title: 'Démarrer le vote ?',
    text: "Cette action ouvrira officiellement les urnes pour cette élection.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, démarrer',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-primary me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false,
    allowOutsideClick: false,
    allowEscapeKey: false,
    backdrop: true
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/${id}/start-voting`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Vote démarré !',
              text: response.message,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur !',
            text: 'Une erreur est survenue lors du démarrage.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-danger'
            }
          });
        }
      });
    }
  });
}

function completeElection(id) {
  Swal.fire({
    title: 'Terminer l\'élection ?',
    text: "Cette action fermera définitivement les urnes et permettra la compilation des résultats.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, terminer',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-warning me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false,
    allowOutsideClick: false,
    allowEscapeKey: false,
    backdrop: true
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/${id}/complete`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Élection terminée !',
              text: response.message,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur !',
            text: 'Une erreur est survenue lors de la finalisation.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-danger'
            }
          });
        }
      });
    }
  });
}

function deleteElection(id) {
  Swal.fire({
    title: 'Supprimer l\'élection ?',
    text: "Cette action est irréversible !",
    icon: 'error',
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
        url: `/elections/${id}`,
        type: 'DELETE',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Supprimée !',
              text: response.message,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur !',
            text: 'Une erreur est survenue lors de la suppression.',
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-danger'
            }
          });
        }
      });
    }
  });
}
</script>
@endsection
