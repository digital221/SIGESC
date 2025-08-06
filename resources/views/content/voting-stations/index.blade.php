@extends('layouts/contentNavbarLayout')

@section('title', 'Bureaux de Vote - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/leaflet/leaflet.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/leaflet/leaflet.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-home-group text-primary me-2"></i>
            Bureaux de Vote
          </h5>
          <small class="text-muted">Gérer les bureaux de vote des élections consulaires</small>
        </div>
        <div class="d-flex gap-2">
          @can('create_voting_stations')
          <a href="{{ route('voting-stations.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus me-1"></i>
            Nouveau Bureau
          </a>
          @endcan
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-cog me-1"></i>
              Actions
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('voting-stations.map.all') }}">
                <i class="mdi mdi-map me-1"></i> Carte générale
              </a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#" onclick="exportStations('excel')">
                <i class="mdi mdi-file-excel me-1"></i> Export Excel
              </a></li>
              <li><a class="dropdown-item" href="#" onclick="exportStations('pdf')">
                <i class="mdi mdi-file-pdf me-1"></i> Export PDF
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
              <i class="mdi mdi-home-group mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Total Bureaux</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['total_stations'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up"></i> Configurés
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
        <span class="fw-semibold d-block mb-1">Actifs</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['active_stations'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-check"></i> Opérationnels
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
              <i class="mdi mdi-account-group mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Électeurs Inscrits</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['total_voters'] ?? 0 }}</h3>
        <small class="text-info fw-semibold">
          <i class="mdi mdi-account-check"></i> Assignés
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
              <i class="mdi mdi-percent mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Capacité Moyenne</span>
        <h3 class="card-title text-nowrap mb-2">{{ $stats['average_capacity'] ?? 0 }}%</h3>
        <small class="text-warning fw-semibold">
          <i class="mdi mdi-chart-line"></i> Utilisation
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
            <label class="form-label">Pays</label>
            <select class="form-select select2" id="filter-country">
              <option value="">Tous les pays</option>
              @foreach($countries ?? [] as $country)
                <option value="{{ $country }}">{{ $country }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Ville</label>
            <select class="form-select" id="filter-city">
              <option value="">Toutes les villes</option>
              @foreach($cities ?? [] as $city)
                <option value="{{ $city }}">{{ $city }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select class="form-select" id="filter-status">
              <option value="">Tous les statuts</option>
              <option value="active">Actif</option>
              <option value="inactive">Inactif</option>
              <option value="maintenance">Maintenance</option>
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

<!-- Tableau des bureaux de vote -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="votingStationsTable" class="table table-hover">
            <thead>
              <tr>
                <th>Bureau</th>
                <th>Localisation</th>
                <th>Capacité</th>
                <th>Électeurs</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($votingStations ?? [] as $station)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar me-3">
                      <div class="avatar-initial bg-label-primary rounded-circle">
                        <i class="mdi mdi-home-group mdi-20px"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">{{ $station->name ?? 'N/A' }}</h6>
                      <small class="text-muted">{{ $station->code ?? 'N/A' }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <div>
                    <span class="fw-medium">{{ $station->city ?? 'N/A' }}, {{ $station->country ?? 'N/A' }}</span>
                    <br>
                    <small class="text-muted">{{ Str::limit($station->address ?? 'N/A', 30) }}</small>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="progress me-2" style="width: 60px; height: 6px;">
                      @php
                        $capacityUsage = $station->max_capacity > 0 ? 
                          min(100, ($station->voters_count / $station->max_capacity) * 100) : 0;
                      @endphp
                      <div class="progress-bar" role="progressbar" 
                           style="width: {{ $capacityUsage }}%" 
                           aria-valuenow="{{ $capacityUsage }}" 
                           aria-valuemin="0" 
                           aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted">{{ $station->max_capacity ?? 0 }}</small>
                  </div>
                </td>
                <td>
                  <span class="fw-medium">{{ $station->voters_count ?? 0 }}</span>
                  @if($station->votes_count ?? 0 > 0)
                    <br>
                    <small class="text-success">{{ $station->votes_count }} votes</small>
                  @endif
                </td>
                <td>
                  @php
                    $statusClass = match($station->status ?? 'inactive') {
                      'active' => 'bg-success',
                      'maintenance' => 'bg-warning',
                      default => 'bg-secondary'
                    };
                    $statusText = match($station->status ?? 'inactive') {
                      'active' => 'Actif',
                      'maintenance' => 'Maintenance',
                      default => 'Inactif'
                    };
                  @endphp
                  <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('voting-stations.show', $station) }}">
                        <i class="mdi mdi-eye me-1"></i> Voir
                      </a>
                      <a class="dropdown-item" href="{{ route('voting-stations.map', $station) }}">
                        <i class="mdi mdi-map me-1"></i> Carte
                      </a>
                      @can('edit_voting_stations')
                      <a class="dropdown-item" href="{{ route('voting-stations.edit', $station) }}">
                        <i class="mdi mdi-pencil me-1"></i> Modifier
                      </a>
                      @endcan
                      @can('manage_voting_stations')
                      <div class="dropdown-divider"></div>
                      @if($station->status === 'inactive')
                      <a class="dropdown-item text-success" href="#" onclick="activateStation({{ $station->id }})">
                        <i class="mdi mdi-play me-1"></i> Activer
                      </a>
                      @else
                      <a class="dropdown-item text-warning" href="#" onclick="deactivateStation({{ $station->id }})">
                        <i class="mdi mdi-pause me-1"></i> Désactiver
                      </a>
                      @endif
                      @endcan
                      @can('delete_voting_stations')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger" href="#" onclick="deleteStation({{ $station->id }})">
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
                        <i class="mdi mdi-home-group mdi-36px"></i>
                      </div>
                    </div>
                    <h5 class="mb-2">Aucun bureau de vote trouvé</h5>
                    <p class="text-muted mb-3">Commencez par créer votre premier bureau de vote</p>
                    @can('create_voting_stations')
                    <a href="{{ route('voting-stations.create') }}" class="btn btn-primary">
                      <i class="mdi mdi-plus me-1"></i>
                      Créer un Bureau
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
  $('#votingStationsTable').DataTable({
    responsive: true,
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
    },
    order: [[0, 'asc']], // Trier par nom du bureau
    columnDefs: [
      { orderable: false, targets: [0, 5] } // Désactiver le tri sur nom et actions
    ]
  });

  // Initialiser Select2
  $('.select2').select2({
    theme: 'bootstrap-5'
  });
});

// Fonctions de filtrage
function applyFilters() {
  const country = $('#filter-country').val();
  const city = $('#filter-city').val();
  const status = $('#filter-status').val();
  
  // Construire l'URL avec les filtres
  const params = new URLSearchParams();
  if (country) params.append('country', country);
  if (city) params.append('city', city);
  if (status) params.append('status', status);
  
  const url = params.toString() ? `{{ route('voting-stations.index') }}?${params.toString()}` : `{{ route('voting-stations.index') }}`;
  window.location.href = url;
}

function resetFilters() {
  $('#filter-country').val('').trigger('change');
  $('#filter-city').val('');
  $('#filter-status').val('');
  window.location.href = `{{ route('voting-stations.index') }}`;
}

// Actions sur les bureaux de vote
function activateStation(stationId) {
  if (confirm('Êtes-vous sûr de vouloir activer ce bureau de vote ?')) {
    fetch(`/voting-stations/${stationId}/activate`, {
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

function deactivateStation(stationId) {
  if (confirm('Êtes-vous sûr de vouloir désactiver ce bureau de vote ?')) {
    fetch(`/voting-stations/${stationId}/deactivate`, {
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

function deleteStation(stationId) {
  if (confirm('Êtes-vous sûr de vouloir supprimer définitivement ce bureau de vote ?')) {
    fetch(`/voting-stations/${stationId}`, {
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

// Export des bureaux de vote
function exportStations(format) {
  const params = new URLSearchParams(window.location.search);
  params.append('format', format);
  
  window.open(`{{ route('voting-stations.index') }}/export?${params.toString()}`, '_blank');
}
</script>
@endsection
