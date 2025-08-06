@extends('layouts/contentNavbarLayout')

@section('title', 'Agents Électoraux - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- En-tête avec statistiques -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-group me-2"></i>Gestion des Agents Électoraux
          </h5>
          <p class="text-muted mb-0">Gérez les agents affectés aux bureaux de vote</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAgentModal">
            <i class="mdi mdi-plus me-1"></i>Nouvel Agent
          </button>
          <div class="btn-group">
            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="mdi mdi-export me-1"></i>Exporter
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('electoral_agents.export.excel') }}">
                <i class="mdi mdi-file-excel me-2"></i>Excel
              </a></li>
              <li><a class="dropdown-item" href="{{ route('electoral_agents.export.pdf') }}">
                <i class="mdi mdi-file-pdf me-2"></i>PDF
              </a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Cartes statistiques -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Total Agents</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="totalAgents">{{ $stats['total'] ?? 0 }}</h4>
              <p class="text-success mb-0">(+12%)</p>
            </div>
            <small class="mb-0">Tous statuts confondus</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="mdi mdi-account-group mdi-24px"></i>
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
            <span class="text-heading">Agents Actifs</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="activeAgents">{{ $stats['active'] ?? 0 }}</h4>
              <p class="text-success mb-0">(+8%)</p>
            </div>
            <small class="mb-0">En service aujourd'hui</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-success">
              <i class="mdi mdi-account-check mdi-24px"></i>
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
            <span class="text-heading">Disponibles</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="availableAgents">{{ $stats['available'] ?? 0 }}</h4>
              <p class="text-info mb-0">(+5%)</p>
            </div>
            <small class="mb-0">Prêts pour affectation</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-info">
              <i class="mdi mdi-account-clock mdi-24px"></i>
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
            <span class="text-heading">En Formation</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="trainingAgents">{{ $stats['training'] ?? 0 }}</h4>
              <p class="text-warning mb-0">(+15%)</p>
            </div>
            <small class="mb-0">Sessions en cours</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-warning">
              <i class="mdi mdi-school mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres avancés -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <div class="input-group">
              <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
              <input type="text" class="form-control" id="searchInput" placeholder="Nom, prénom, matricule...">
            </div>
          </div>
          <div class="col-md-2">
            <label class="form-label">Rôle</label>
            <select class="form-select" id="roleFilter">
              <option value="">Tous les rôles</option>
              <option value="president">Président</option>
              <option value="secretary">Secrétaire</option>
              <option value="assessor">Assesseur</option>
              <option value="security">Sécurité</option>
              <option value="observer">Observateur</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select class="form-select" id="statusFilter">
              <option value="">Tous les statuts</option>
              <option value="active">Actif</option>
              <option value="inactive">Inactif</option>
              <option value="training">En formation</option>
              <option value="suspended">Suspendu</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Bureau de vote</label>
            <select class="form-select" id="stationFilter">
              <option value="">Tous les bureaux</option>
              @foreach($votingStations ?? [] as $station)
                <option value="{{ $station->id }}">{{ $station->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-primary" id="applyFilters">
                <i class="mdi mdi-filter me-1"></i>Filtrer
              </button>
              <button type="button" class="btn btn-outline-secondary" id="resetFilters">
                <i class="mdi mdi-refresh me-1"></i>Reset
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table des agents -->
  <div class="col-12">
    <div class="card">
      <div class="card-datatable table-responsive">
        <table class="datatables-agents table border-top" id="agentsTable">
          <thead>
            <tr>
              <th>Agent</th>
              <th>Rôle</th>
              <th>Bureau de Vote</th>
              <th>Statut</th>
              <th>Performance</th>
              <th>Dernière Activité</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($agents ?? [] as $agent)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    @if($agent->photo)
                      <img src="{{ asset('storage/' . $agent->photo) }}" alt="Avatar" class="rounded-circle">
                    @else
                      <span class="avatar-initial rounded-circle bg-label-primary">
                        {{ substr($agent->first_name, 0, 1) }}{{ substr($agent->last_name, 0, 1) }}
                      </span>
                    @endif
                  </div>
                  <div>
                    <h6 class="mb-0">{{ $agent->first_name }} {{ $agent->last_name }}</h6>
                    <small class="text-muted">{{ $agent->registration_number }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge bg-label-info">{{ ucfirst($agent->role) }}</span>
              </td>
              <td>
                @if($agent->votingStation)
                  <div>
                    <span class="fw-medium">{{ $agent->votingStation->name }}</span>
                    <br><small class="text-muted">{{ $agent->votingStation->address }}</small>
                  </div>
                @else
                  <span class="text-muted">Non affecté</span>
                @endif
              </td>
              <td>
                @php
                  $statusColors = [
                    'active' => 'success',
                    'inactive' => 'secondary', 
                    'training' => 'warning',
                    'suspended' => 'danger'
                  ];
                @endphp
                <span class="badge bg-label-{{ $statusColors[$agent->status] ?? 'secondary' }}">
                  {{ ucfirst($agent->status) }}
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="progress me-2" style="width: 60px; height: 6px;">
                    <div class="progress-bar" role="progressbar" style="width: {{ $agent->performance_score ?? 0 }}%"></div>
                  </div>
                  <span class="text-muted">{{ $agent->performance_score ?? 0 }}%</span>
                </div>
              </td>
              <td>
                <small class="text-muted">{{ $agent->last_activity_at ? $agent->last_activity_at->diffForHumans() : 'Jamais' }}</small>
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="mdi mdi-dots-vertical"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('electoral_agents.show', $agent) }}">
                      <i class="mdi mdi-eye-outline me-2"></i>Voir Détails
                    </a>
                    <a class="dropdown-item" href="{{ route('electoral_agents.edit', $agent) }}">
                      <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                    </a>
                    <div class="dropdown-divider"></div>
                    @if($agent->status === 'inactive')
                      <button class="dropdown-item text-success" onclick="assignAgent({{ $agent->id }})">
                        <i class="mdi mdi-account-plus me-2"></i>Affecter
                      </button>
                    @endif
                    @if($agent->status === 'active')
                      <button class="dropdown-item text-info" onclick="markPresent({{ $agent->id }})">
                        <i class="mdi mdi-check-circle me-2"></i>Marquer Présent
                      </button>
                      <button class="dropdown-item text-warning" onclick="markAbsent({{ $agent->id }})">
                        <i class="mdi mdi-close-circle me-2"></i>Marquer Absent
                      </button>
                    @endif
                    <button class="dropdown-item text-primary" onclick="ratePerformance({{ $agent->id }})">
                      <i class="mdi mdi-star me-2"></i>Évaluer
                    </button>
                    <div class="dropdown-divider"></div>
                    <button class="dropdown-item text-danger" onclick="deleteAgent({{ $agent->id }})">
                      <i class="mdi mdi-delete-outline me-2"></i>Supprimer
                    </button>
                  </div>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Création Agent -->
<div class="modal fade" id="createAgentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-account-plus me-2"></i>Nouvel Agent Électoral
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="createAgentForm" action="{{ route('electoral_agents.store') }}" method="POST" enctype="multipart/form-data">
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
              <label class="form-label">Rôle <span class="text-danger">*</span></label>
              <select class="form-select" name="role" required>
                <option value="">Sélectionner un rôle</option>
                <option value="president">Président</option>
                <option value="secretary">Secrétaire</option>
                <option value="assessor">Assesseur</option>
                <option value="security">Sécurité</option>
                <option value="observer">Observateur</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Bureau de Vote</label>
              <select class="form-select" name="voting_station_id">
                <option value="">Affecter plus tard</option>
                @foreach($votingStations ?? [] as $station)
                  <option value="{{ $station->id }}">{{ $station->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Photo</label>
              <input type="file" class="form-control" name="photo" accept="image/*">
            </div>
            <div class="col-12">
              <label class="form-label">Notes</label>
              <textarea class="form-control" name="notes" rows="3" placeholder="Informations complémentaires..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save me-1"></i>Créer l'Agent
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modals d'actions AJAX -->
@include('content.elections.electoral-agents.modals.assign')
@include('content.elections.electoral-agents.modals.performance')
@include('content.elections.electoral-agents.modals.attendance')

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialisation DataTable
  const agentsTable = $('#agentsTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '{{ route("electoral_agents.index") }}',
      data: function(d) {
        d.search = $('#searchInput').val();
        d.role = $('#roleFilter').val();
        d.status = $('#statusFilter').val();
        d.station = $('#stationFilter').val();
      }
    },
    columns: [
      { data: 'agent', name: 'agent', orderable: false },
      { data: 'role', name: 'role' },
      { data: 'voting_station', name: 'voting_station', orderable: false },
      { data: 'status', name: 'status' },
      { data: 'performance', name: 'performance_score' },
      { data: 'last_activity', name: 'last_activity_at' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
    },
    responsive: true,
    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>'
  });

  // Filtres
  $('#applyFilters').on('click', function() {
    agentsTable.ajax.reload();
  });

  $('#resetFilters').on('click', function() {
    $('#searchInput, #roleFilter, #statusFilter, #stationFilter').val('');
    agentsTable.ajax.reload();
  });

  // Actualisation automatique des statistiques
  setInterval(function() {
    updateStats();
  }, 30000); // Toutes les 30 secondes
});

// Fonctions d'actions AJAX
function assignAgent(agentId) {
  $('#assignModal').modal('show');
  $('#assignModal').data('agent-id', agentId);
}

function markPresent(agentId) {
  $.post(`/electoral-agents/${agentId}/mark-present`, {
    _token: '{{ csrf_token() }}'
  }).done(function(response) {
    if(response.success) {
      toastr.success('Agent marqué présent');
      $('#agentsTable').DataTable().ajax.reload();
    }
  });
}

function markAbsent(agentId) {
  $.post(`/electoral-agents/${agentId}/mark-absent`, {
    _token: '{{ csrf_token() }}'
  }).done(function(response) {
    if(response.success) {
      toastr.warning('Agent marqué absent');
      $('#agentsTable').DataTable().ajax.reload();
    }
  });
}

function ratePerformance(agentId) {
  $('#performanceModal').modal('show');
  $('#performanceModal').data('agent-id', agentId);
}

function deleteAgent(agentId) {
  Swal.fire({
    title: 'Êtes-vous sûr ?',
    text: "Cette action ne peut pas être annulée !",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Oui, supprimer !',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/electoral-agents/${agentId}`,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
          if(response.success) {
            toastr.success('Agent supprimé avec succès');
            $('#agentsTable').DataTable().ajax.reload();
          }
        }
      });
    }
  });
}

function updateStats() {
  $.get('{{ route("electoral_agents.dashboard") }}')
    .done(function(data) {
      $('#totalAgents').text(data.stats.total);
      $('#activeAgents').text(data.stats.active);
      $('#availableAgents').text(data.stats.available);
      $('#trainingAgents').text(data.stats.training);
    });
}
</script>
@endsection
