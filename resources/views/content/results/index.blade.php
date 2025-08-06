@extends('layouts/contentNavbarLayout')

@section('title', 'Résultats des Élections - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-bar text-primary me-2"></i>
            Résultats des Élections
          </h5>
          <small class="text-muted">Consulter les résultats des élections consulaires</small>
        </div>
        <div class="d-flex gap-2">
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-download me-1"></i>
              Exporter
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#" onclick="exportResults('excel')">
                <i class="mdi mdi-file-excel me-1"></i> Export Excel
              </a></li>
              <li><a class="dropdown-item" href="#" onclick="exportResults('pdf')">
                <i class="mdi mdi-file-pdf me-1"></i> Export PDF
              </a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#" onclick="exportResults('official')">
                <i class="mdi mdi-certificate me-1"></i> Rapport Officiel
              </a></li>
            </ul>
          </div>
          <a href="{{ route('elections.dashboard') }}" class="btn btn-primary">
            <i class="mdi mdi-chart-line me-1"></i>
            Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Sélection d'élection -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <div class="col-md-6">
            <label class="form-label">Sélectionner une élection</label>
            <select class="form-select select2" id="election-selector" onchange="loadElectionResults()">
              <option value="">Choisir une élection...</option>
              @foreach($elections ?? [] as $election)
                <option value="{{ $election->id }}" 
                        {{ request('election_id') == $election->id ? 'selected' : '' }}>
                  {{ $election->title }} - {{ $election->election_date ? $election->election_date->format('d/m/Y') : 'Date non définie' }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select class="form-select" id="status-filter">
              <option value="">Tous les statuts</option>
              <option value="completed">Terminées</option>
              <option value="active">En cours</option>
              <option value="upcoming">À venir</option>
            </select>
          </div>
          <div class="col-md-3">
            <button type="button" class="btn btn-primary w-100" onclick="loadElectionResults()">
              <i class="mdi mdi-refresh me-1"></i>
              Actualiser
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@if($selectedElection ?? null)
<!-- Résultats de l'élection sélectionnée -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-vote text-success me-2"></i>
          {{ $selectedElection->title }}
        </h5>
        <small class="text-muted">
          Élection du {{ $selectedElection->election_date ? $selectedElection->election_date->format('d/m/Y') : 'Date non définie' }} • 
          <span class="badge bg-label-{{ $selectedElection->status === 'completed' ? 'success' : 'info' }}">
            {{ ucfirst($selectedElection->status ?? 'En cours') }}
          </span>
        </small>
      </div>
      <div class="card-body">
        <!-- KPIs de l'élection -->
        <div class="row mb-4">
          <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-primary rounded">
                  <i class="mdi mdi-account-group mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0">Électeurs inscrits</p>
                <h5 class="mb-0">{{ $electionStats['total_voters'] ?? 0 }}</h5>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-success rounded">
                  <i class="mdi mdi-vote mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0">Votes exprimés</p>
                <h5 class="mb-0">{{ $electionStats['total_votes'] ?? 0 }}</h5>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-info rounded">
                  <i class="mdi mdi-percent mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0">Taux de participation</p>
                <h5 class="mb-0">{{ $electionStats['participation_rate'] ?? 0 }}%</h5>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-warning rounded">
                  <i class="mdi mdi-account-star mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0">Candidats</p>
                <h5 class="mb-0">{{ $electionStats['total_candidates'] ?? 0 }}</h5>
              </div>
            </div>
          </div>
        </div>

        <!-- Graphique des résultats -->
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header">
                <h6 class="card-title mb-0">Répartition des votes</h6>
              </div>
              <div class="card-body">
                <div id="resultsChart"></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header">
                <h6 class="card-title mb-0">Classement</h6>
              </div>
              <div class="card-body">
                @forelse($candidates ?? [] as $index => $candidate)
                <div class="d-flex align-items-center mb-3">
                  <div class="avatar me-3">
                    <div class="avatar-initial bg-label-{{ $index === 0 ? 'success' : ($index === 1 ? 'warning' : 'secondary') }} rounded-circle">
                      {{ $index + 1 }}
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-0">{{ $candidate->first_name }} {{ $candidate->last_name }}</h6>
                    <small class="text-muted">{{ $candidate->votes_count ?? 0 }} votes ({{ $candidate->percentage ?? 0 }}%)</small>
                  </div>
                  @if($index === 0)
                    <span class="badge bg-success">Élu</span>
                  @endif
                </div>
                @empty
                <div class="text-center py-3">
                  <i class="mdi mdi-account-star mdi-48px text-muted"></i>
                  <p class="text-muted mt-2">Aucun résultat disponible</p>
                </div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Résultats par bureau de vote -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h6 class="card-title mb-0">Résultats par bureau de vote</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="resultsTable" class="table table-hover">
            <thead>
              <tr>
                <th>Bureau de vote</th>
                <th>Inscrits</th>
                <th>Votants</th>
                <th>Participation</th>
                <th>Gagnant</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($votingStationResults ?? [] as $result)
              <tr>
                <td>
                  <div>
                    <h6 class="mb-0">{{ $result->voting_station->name ?? 'N/A' }}</h6>
                    <small class="text-muted">{{ $result->voting_station->city ?? 'N/A' }}</small>
                  </div>
                </td>
                <td>
                  <span class="fw-medium">{{ $result->total_registered ?? 0 }}</span>
                </td>
                <td>
                  <span class="fw-medium">{{ $result->total_votes ?? 0 }}</span>
                </td>
                <td>
                  @php
                    $participation = $result->total_registered > 0 ? 
                      round(($result->total_votes / $result->total_registered) * 100, 1) : 0;
                  @endphp
                  <div class="d-flex align-items-center">
                    <div class="progress me-2" style="width: 60px; height: 6px;">
                      <div class="progress-bar" role="progressbar" 
                           style="width: {{ $participation }}%" 
                           aria-valuenow="{{ $participation }}" 
                           aria-valuemin="0" 
                           aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted">{{ $participation }}%</small>
                  </div>
                </td>
                <td>
                  @if($result->winner ?? null)
                    <div>
                      <span class="fw-medium">{{ $result->winner->first_name }} {{ $result->winner->last_name }}</span>
                      <br>
                      <small class="text-success">{{ $result->winner_votes ?? 0 }} votes</small>
                    </div>
                  @else
                    <span class="text-muted">Non déterminé</span>
                  @endif
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="#" onclick="viewStationDetails({{ $result->voting_station_id ?? 0 }})">
                        <i class="mdi mdi-eye me-1"></i> Détails
                      </a>
                      <a class="dropdown-item" href="#" onclick="exportStationResults({{ $result->voting_station_id ?? 0 }})">
                        <i class="mdi mdi-download me-1"></i> Export
                      </a>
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
                        <i class="mdi mdi-chart-bar mdi-36px"></i>
                      </div>
                    </div>
                    <h5 class="mb-2">Aucun résultat disponible</h5>
                    <p class="text-muted mb-3">Les résultats apparaîtront une fois le vote terminé</p>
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

@else
<!-- Aucune élection sélectionnée -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body text-center py-5">
        <div class="avatar mx-auto mb-3">
          <div class="avatar-initial bg-label-secondary rounded-circle">
            <i class="mdi mdi-vote mdi-48px"></i>
          </div>
        </div>
        <h5 class="mb-2">Sélectionnez une élection</h5>
        <p class="text-muted mb-3">Choisissez une élection dans la liste ci-dessus pour consulter ses résultats</p>
      </div>
    </div>
  </div>
</div>
@endif

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialiser DataTable
  $('#resultsTable').DataTable({
    responsive: true,
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
    },
    order: [[3, 'desc']], // Trier par participation
    columnDefs: [
      { orderable: false, targets: [5] } // Désactiver le tri sur actions
    ]
  });

  // Initialiser Select2
  $('.select2').select2({
    theme: 'bootstrap-5'
  });

  // Initialiser le graphique des résultats
  @if($selectedElection ?? null)
  initializeResultsChart();
  @endif
});

function loadElectionResults() {
  const electionId = $('#election-selector').val();
  const status = $('#status-filter').val();
  
  if (electionId) {
    const params = new URLSearchParams();
    params.append('election_id', electionId);
    if (status) params.append('status', status);
    
    window.location.href = `{{ route('results.index') }}?${params.toString()}`;
  } else {
    window.location.href = `{{ route('results.index') }}`;
  }
}

@if($selectedElection ?? null)
function initializeResultsChart() {
  const candidatesData = @json($candidates ?? []);
  
  if (candidatesData.length > 0) {
    const options = {
      series: candidatesData.map(candidate => candidate.votes_count || 0),
      chart: {
        type: 'donut',
        height: 350
      },
      labels: candidatesData.map(candidate => `${candidate.first_name} ${candidate.last_name}`),
      colors: ['#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6f42c1', '#fd7e14'],
      legend: {
        position: 'bottom'
      },
      plotOptions: {
        pie: {
          donut: {
            size: '70%',
            labels: {
              show: true,
              total: {
                show: true,
                label: 'Total votes',
                formatter: function (w) {
                  return w.globals.seriesTotals.reduce((a, b) => {
                    return a + b;
                  }, 0);
                }
              }
            }
          }
        }
      },
      dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
          return Math.round(val) + '%';
        }
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return val + ' votes';
          }
        }
      }
    };

    const chart = new ApexCharts(document.querySelector("#resultsChart"), options);
    chart.render();
  }
}
@endif

// Actions sur les résultats
function viewStationDetails(stationId) {
  window.open(`/voting-stations/${stationId}`, '_blank');
}

function exportStationResults(stationId) {
  const electionId = $('#election-selector').val();
  window.open(`/elections/${electionId}/stations/${stationId}/results/export`, '_blank');
}

function exportResults(format) {
  const electionId = $('#election-selector').val();
  if (!electionId) {
    alert('Veuillez sélectionner une élection');
    return;
  }
  
  window.open(`/elections/${electionId}/results/export?format=${format}`, '_blank');
}
</script>
@endsection
