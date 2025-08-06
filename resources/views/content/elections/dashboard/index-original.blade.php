@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Élections - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/leaflet/leaflet.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/leaflet/leaflet.js')}}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{config('services.google_maps.api_key')}}&libraries=places"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-vote text-primary me-2"></i>
            Dashboard Gestion Élections
          </h5>
          <small class="text-muted">Suivi en temps réel des élections sénégalaises</small>
        </div>
        <div class="d-flex gap-2">
          @if($currentElection)
          <a href="{{ route('elections.dashboard.election', $currentElection) }}" class="btn btn-primary btn-sm">
            <i class="mdi mdi-eye me-1"></i>
            Voir Élection Active
          </a>
          <a href="{{ route('elections.dashboard.tv-mode', $currentElection) }}" class="btn btn-info btn-sm" target="_blank">
            <i class="mdi mdi-television me-1"></i>
            Mode TV
          </a>
          @endif
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="refreshDashboard()">
            <i class="mdi mdi-refresh me-1"></i>
            Actualiser
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Alertes -->
@if(count($alerts) > 0)
<div class="row mb-4">
  <div class="col-12">
    @foreach($alerts as $alert)
    <div class="alert alert-{{ $alert['type'] }} alert-dismissible fade show" role="alert">
      <i class="mdi mdi-alert-circle me-2"></i>
      <strong>{{ $alert['title'] }}</strong> {{ $alert['message'] }}
      @if(isset($alert['action_url']))
      <a href="{{ $alert['action_url'] }}" class="btn btn-sm btn-outline-{{ $alert['type'] }} ms-2">
        {{ $alert['action_text'] }}
      </a>
      @endif
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endforeach
  </div>
</div>
@endif

<!-- KPIs Globaux -->
<div class="row mb-4">
  <div class="col-xl-3 col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Élections</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ number_format($globalKPIs['total_elections']) }}</h4>
              <small class="text-success">
                <i class="mdi mdi-chevron-up"></i>
                {{ $globalKPIs['active_elections'] }} actives
              </small>
            </div>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-primary rounded p-2">
              <i class="mdi mdi-vote mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-3 col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Électeurs Inscrits</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ number_format($globalKPIs['total_voters']) }}</h4>
              <small class="text-info">
                <i class="mdi mdi-account-check"></i>
                {{ $globalKPIs['approved_voters'] }} approuvés
              </small>
            </div>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-info rounded p-2">
              <i class="mdi mdi-account-group mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-3 col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Bureaux de Vote</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ number_format($globalKPIs['total_stations']) }}</h4>
              <small class="text-success">
                <i class="mdi mdi-map-marker-check"></i>
                {{ $globalKPIs['active_stations'] }} actifs
              </small>
            </div>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-success rounded p-2">
              <i class="mdi mdi-home-group mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-3 col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Incidents Actifs</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ number_format($globalKPIs['active_incidents']) }}</h4>
              <small class="text-warning">
                <i class="mdi mdi-alert-circle"></i>
                En cours
              </small>
            </div>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-warning rounded p-2">
              <i class="mdi mdi-alert-octagon mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@if($currentElection)
<!-- Élection Courante -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-calendar-check text-primary me-2"></i>
            {{ $currentElection->title }}
          </h5>
          <small class="text-muted">
            {{ $currentElection->election_date->format('d/m/Y') }} • 
            <span class="badge bg-label-{{ $currentElection->status === 'active' ? 'success' : 'info' }}">
              {{ $currentElection->statusDisplay }}
            </span>
          </small>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('elections.show', $currentElection) }}" class="btn btn-outline-primary btn-sm">
            <i class="mdi mdi-eye me-1"></i>
            Détails
          </a>
          @can('manage_elections')
          @if($currentElection->status === 'draft')
          <button type="button" class="btn btn-success btn-sm" onclick="activateElection({{ $currentElection->id }})">
            <i class="mdi mdi-play me-1"></i>
            Activer
          </button>
          @elseif($currentElection->status === 'active')
          <button type="button" class="btn btn-warning btn-sm" onclick="startVoting({{ $currentElection->id }})">
            <i class="mdi mdi-vote me-1"></i>
            Démarrer Vote
          </button>
          @endif
          @endcan
        </div>
      </div>
      
      @if(!empty($electionKPIs))
      <div class="card-body">
        <div class="row">
          <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="mdi mdi-account-group"></i>
                </span>
              </div>
              <div>
                <p class="mb-0">Électeurs</p>
                <h5 class="mb-0">{{ number_format($electionKPIs['total_voters']) }}</h5>
              </div>
            </div>
          </div>
          
          <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar me-3">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="mdi mdi-vote"></i>
                </span>
              </div>
              <div>
                <p class="mb-0">Votes</p>
                <h5 class="mb-0">{{ number_format($electionKPIs['total_votes']) }}</h5>
              </div>
            </div>
          </div>
          
          <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar me-3">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="mdi mdi-percent"></i>
                </span>
              </div>
              <div>
                <p class="mb-0">Participation</p>
                <h5 class="mb-0">{{ $electionKPIs['participation_rate'] }}%</h5>
              </div>
            </div>
          </div>
          
          <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar me-3">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="mdi mdi-account-star"></i>
                </span>
              </div>
              <div>
                <p class="mb-0">Candidats</p>
                <h5 class="mb-0">{{ number_format($electionKPIs['total_candidates']) }}</h5>
              </div>
            </div>
          </div>
          
          <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar me-3">
                <span class="avatar-initial rounded bg-label-secondary">
                  <i class="mdi mdi-home-group"></i>
                </span>
              </div>
              <div>
                <p class="mb-0">Bureaux</p>
                <h5 class="mb-0">{{ number_format($electionKPIs['total_stations']) }}</h5>
              </div>
            </div>
          </div>
          
          <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar me-3">
                <span class="avatar-initial rounded bg-label-danger">
                  <i class="mdi mdi-alert-circle"></i>
                </span>
              </div>
              <div>
                <p class="mb-0">Incidents</p>
                <h5 class="mb-0">{{ number_format($electionKPIs['incidents_count']) }}</h5>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>

<!-- Graphiques -->
<div class="row mb-4">
  <!-- Participation par Heure -->
  <div class="col-xl-6 col-lg-6">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between">
        <div>
          <h5 class="card-title mb-0">Participation par Heure</h5>
          <small class="text-muted">Évolution du vote en temps réel</small>
        </div>
      </div>
      <div class="card-body">
        <div id="participationChart"></div>
      </div>
    </div>
  </div>
  
  <!-- Résultats par Candidat -->
  <div class="col-xl-6 col-lg-6">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between">
        <div>
          <h5 class="card-title mb-0">Résultats par Candidat</h5>
          <small class="text-muted">Répartition des votes</small>
        </div>
      </div>
      <div class="card-body">
        <div id="resultsChart"></div>
      </div>
    </div>
  </div>
</div>
@endif

<script>
// Variables globales pour les graphiques
let participationChart, resultsChart;

// Données pour les graphiques
const participationData = @json($participationData ?? []);
const resultsData = @json($resultsData ?? []);

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
    startRealTimeUpdates();
});

// Initialiser les graphiques
function initializeCharts() {
    // Graphique de participation
    if (participationData.length > 0) {
        const participationOptions = {
            series: [{
                name: 'Votes',
                data: participationData.map(item => item.votes)
            }],
            chart: {
                type: 'area',
                height: 300,
                toolbar: { show: false }
            },
            colors: ['#7367f0'],
            xaxis: {
                categories: participationData.map(item => item.hour)
            },
            yaxis: {
                title: { text: 'Nombre de votes' }
            }
        };
        
        participationChart = new ApexCharts(document.querySelector("#participationChart"), participationOptions);
        participationChart.render();
    }
    
    // Graphique des résultats
    if (resultsData.length > 0) {
        const resultsOptions = {
            series: resultsData.map(item => item.votes),
            chart: {
                type: 'donut',
                height: 300
            },
            labels: resultsData.map(item => item.name),
            colors: resultsData.map(item => item.color),
            legend: {
                position: 'bottom'
            }
        };
        
        resultsChart = new ApexCharts(document.querySelector("#resultsChart"), resultsOptions);
        resultsChart.render();
    }
}

// Actualiser le dashboard
function refreshDashboard() {
    location.reload();
}

// Démarrer les mises à jour temps réel
function startRealTimeUpdates() {
    // Actualisation toutes les 30 secondes
    setInterval(function() {
        @if($currentElection)
        fetch(`/elections/dashboard/{{ $currentElection->id }}/real-time-data`)
            .then(response => response.json())
            .then(data => {
                updateCharts(data);
            })
            .catch(error => console.error('Erreur mise à jour:', error));
        @endif
    }, 30000);
}

// Mettre à jour les graphiques
function updateCharts(data) {
    if (participationChart && data.participation) {
        participationChart.updateSeries([{
            name: 'Votes',
            data: data.participation.map(item => item.votes)
        }]);
    }
    
    if (resultsChart && data.results) {
        resultsChart.updateSeries(data.results.map(item => item.votes));
    }
}

// Actions élections
function activateElection(electionId) {
    if (confirm('Êtes-vous sûr de vouloir activer cette élection ?')) {
        fetch(`/elections/${electionId}/activate`, {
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

function startVoting(electionId) {
    if (confirm('Êtes-vous sûr de vouloir démarrer le vote ?')) {
        fetch(`/elections/${electionId}/start-voting`, {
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
</script>
@endsection
