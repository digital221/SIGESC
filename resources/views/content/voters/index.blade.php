@extends('layouts/contentNavbarLayout')

@section('title', 'Gestion des Électeurs - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-group text-primary me-2"></i>
            Gestion des Électeurs
          </h5>
          <small class="text-muted">Gérer les électeurs inscrits aux élections consulaires</small>
        </div>
        <div class="d-flex gap-2">
          @can('create_voters')
          <a href="{{ route('voters.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus me-1"></i>
            Nouvel Électeur
          </a>
          @endcan
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-cog me-1"></i>
              Actions
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('voters.import') }}">
                <i class="mdi mdi-upload me-1"></i> Import Excel
              </a></li>
              <li><a class="dropdown-item" href="{{ route('voters.export.excel') }}">
                <i class="mdi mdi-download me-1"></i> Export Excel
              </a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="{{ route('voters.stats') }}">
                <i class="mdi mdi-chart-line me-1"></i> Statistiques
              </a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- KPIs -->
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
        </div>
        <span class="fw-semibold d-block mb-1">Total Électeurs</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['total_voters'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up"></i> Inscrits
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
              <i class="mdi mdi-account-check mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Approuvés</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['approved_voters'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-check"></i> Validés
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
              <i class="mdi mdi-account-clock mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">En Attente</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['pending_voters'] ?? 0 }}</h3>
        <small class="text-warning fw-semibold">
          <i class="mdi mdi-clock"></i> À valider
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
              <i class="mdi mdi-vote mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Ont Voté</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['voted_count'] ?? 0 }}</h3>
        <small class="text-info fw-semibold">
          <i class="mdi mdi-vote"></i> Participation
        </small>
      </div>
    </div>
  </div>
</div>

<!-- Filtres -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Élection</label>
            <select class="form-select select2" id="filter-election">
              <option value="">Toutes les élections</option>
              @foreach($elections ?? [] as $election)
                <option value="{{ $election->id }}">{{ $election->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select class="form-select" id="filter-status">
              <option value="">Tous les statuts</option>
              <option value="pending">En attente</option>
              <option value="approved">Approuvé</option>
              <option value="rejected">Rejeté</option>
              <option value="suspended">Suspendu</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Bureau de vote</label>
            <select class="form-select" id="filter-voting-station">
              <option value="">Tous les bureaux</option>
              @foreach($votingStations ?? [] as $station)
                <option value="{{ $station->id }}">{{ $station->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-primary w-100" onclick="applyFilters()">
                <i class="mdi mdi-filter me-1"></i>
                Filtrer
              </button>
              <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                <i class="mdi mdi-filter-remove me-1"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau des électeurs -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="votersTable" class="table table-hover">
            <thead>
              <tr>
                <th>Électeur</th>
                <th>Élection</th>
                <th>Bureau de vote</th>
                <th>Statut</th>
                <th>Date d'inscription</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($voters ?? [] as $voter)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar me-3">
                      <div class="avatar-initial bg-label-primary rounded-circle">
                        <i class="mdi mdi-account mdi-20px"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">{{ $voter->first_name ?? 'N/A' }} {{ $voter->last_name ?? 'N/A' }}</h6>
                      <small class="text-muted">{{ $voter->email ?? 'N/A' }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="fw-medium">{{ $voter->election->title ?? 'N/A' }}</span>
                  <br>
                  <small class="text-muted">{{ $voter->election->election_date ? $voter->election->election_date->format('d/m/Y') : 'N/A' }}</small>
                </td>
                <td>
                  <span class="badge bg-label-info">{{ $voter->voting_station->name ?? 'Non assigné' }}</span>
                </td>
                <td>
                  @php
                    $statusClass = match($voter->status ?? 'pending') {
                      'approved' => 'bg-success',
                      'rejected' => 'bg-danger',
                      'suspended' => 'bg-warning',
                      default => 'bg-secondary'
                    };
                    $statusText = match($voter->status ?? 'pending') {
                      'approved' => 'Approuvé',
                      'rejected' => 'Rejeté',
                      'suspended' => 'Suspendu',
                      default => 'En attente'
                    };
                  @endphp
                  <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                </td>
                <td>
                  <span class="fw-medium">{{ $voter->created_at ? $voter->created_at->format('d/m/Y') : 'N/A' }}</span>
                  <br>
                  <small class="text-muted">{{ $voter->created_at ? $voter->created_at->format('H:i') : '' }}</small>
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('voters.show', $voter) }}">
                        <i class="mdi mdi-eye me-1"></i> Voir
                      </a>
                      @can('edit_voters')
                      <a class="dropdown-item" href="{{ route('voters.edit', $voter) }}">
                        <i class="mdi mdi-pencil me-1"></i> Modifier
                      </a>
                      @endcan
                      @can('manage_voters')
                      @if($voter->status === 'pending')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-success" href="#" onclick="approveVoter({{ $voter->id }})">
                        <i class="mdi mdi-check me-1"></i> Approuver
                      </a>
                      <a class="dropdown-item text-danger" href="#" onclick="rejectVoter({{ $voter->id }})">
                        <i class="mdi mdi-close me-1"></i> Rejeter
                      </a>
                      @endif
                      @endcan
                      @can('delete_voters')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger" href="#" onclick="deleteVoter({{ $voter->id }})">
                        <i class="mdi mdi-delete me-1"></i> Supprimer
                      </a>
                      @endcan
                    </div>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center py-4">
                  <div class="d-flex flex-column align-items-center">
                    <div class="avatar mb-3">
                      <div class="avatar-initial bg-label-secondary rounded-circle">
                        <i class="mdi mdi-account-group mdi-36px"></i>
                      </div>
                    </div>
                    <h5 class="mb-2">Aucun électeur trouvé</h5>
                    <p class="text-muted mb-3">Commencez par ajouter votre premier électeur</p>
                    @can('create_voters')
                    <a href="{{ route('voters.create') }}" class="btn btn-primary">
                      <i class="mdi mdi-plus me-1"></i>
                      Ajouter un Électeur
                    </a>
                    @endcan
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialiser DataTable
  $('#votersTable').DataTable({
    responsive: true,
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
    },
    order: [[4, 'desc']], // Trier par date d'inscription
    columnDefs: [
      { orderable: false, targets: [0, 5] } // Désactiver le tri sur photo et actions
    ]
  });

  // Initialiser Select2
  $('.select2').select2({
    theme: 'bootstrap-5'
  });
});

// Fonctions de filtrage
function applyFilters() {
  const election = $('#filter-election').val();
  const status = $('#filter-status').val();
  const votingStation = $('#filter-voting-station').val();
  
  // Construire l'URL avec les filtres
  const params = new URLSearchParams();
  if (election) params.append('election', election);
  if (status) params.append('status', status);
  if (votingStation) params.append('voting_station', votingStation);
  
  const url = params.toString() ? `{{ route('voters.index') }}?${params.toString()}` : `{{ route('voters.index') }}`;
  window.location.href = url;
}

function resetFilters() {
  $('#filter-election').val('').trigger('change');
  $('#filter-status').val('');
  $('#filter-voting-station').val('');
  window.location.href = `{{ route('voters.index') }}`;
}

// Actions sur les électeurs
function approveVoter(voterId) {
  if (confirm('Êtes-vous sûr de vouloir approuver cet électeur ?')) {
    fetch(`/voters/${voterId}/approve`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function rejectVoter(voterId) {
  const reason = prompt('Raison du rejet (optionnel):');
  if (reason !== null) {
    fetch(`/voters/${voterId}/reject`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function deleteVoter(voterId) {
  if (confirm('Êtes-vous sûr de vouloir supprimer définitivement cet électeur ?')) {
    fetch(`/voters/${voterId}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}
</script>
@endsection
