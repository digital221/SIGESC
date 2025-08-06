@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Gestion Élections - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC /</span> 
        <i class="mdi mdi-vote text-primary me-1"></i>
        Dashboard Gestion Élections
      </h4>
      <p class="text-muted mb-0">Analytics avancés et gestion des élections consulaires</p>
    </div>
    <div class="d-flex gap-2">
      <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-filter-variant me-1"></i> Filtres
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="?period=current">Élection en cours</a></li>
          <li><a class="dropdown-item" href="?period=upcoming">Prochaines élections</a></li>
          <li><a class="dropdown-item" href="?period=past">Élections passées</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="?status=active">Actives</a></li>
          <li><a class="dropdown-item" href="?status=completed">Terminées</a></li>
        </ul>
      </div>
      <a href="{{ route('elections.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Élection
      </a>
      <a href="{{ route('elections.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- Alertes électorales -->
  @if(isset($stats['election_in_progress']) && $stats['election_in_progress'])
  <div class="alert alert-info alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-vote me-2"></i>
    <strong>Élection en cours !</strong> {{ $stats['current_election_name'] ?? 'Élection consulaire' }} - 
    {{ $stats['votes_cast'] ?? 0 }} votes enregistrés.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total élections -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-vote text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('elections.index') }}">Voir toutes les élections</a></li>
                <li><a class="dropdown-item" href="{{ route('elections.create') }}">Nouvelle élection</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Élections</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total_elections'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            {{ $stats['active_elections'] ?? 0 }} active(s)
          </small>
        </div>
      </div>
    </div>

    <!-- Électeurs inscrits -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-account-group text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Électeurs Inscrits</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['total_voters'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-account-plus"></i> 
            +{{ $stats['new_voters_this_month'] ?? 0 }} ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Votes exprimés -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-ballot text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Votes Exprimés</span>
          <h3 class="card-title text-info mb-2">{{ number_format($stats['total_votes'] ?? 0) }}</h3>
          <small class="text-info fw-semibold">
            <i class="mdi mdi-percent"></i> 
            Taux: {{ $stats['total_voters'] > 0 ? round(($stats['total_votes'] / $stats['total_voters']) * 100, 1) : 0 }}%
          </small>
        </div>
      </div>
    </div>

    <!-- Bureaux de vote -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-home-city text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Bureaux de Vote</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['voting_stations'] ?? 0) }}</h3>
          <small class="text-warning fw-semibold">
            <i class="mdi mdi-map-marker"></i> 
            {{ $stats['countries_covered'] ?? 0 }} pays couverts
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques et Analytics -->
  <div class="row mb-4">
    <!-- Évolution de la participation -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-primary me-2"></i>
            Évolution de la Participation (Dernières élections)
          </h5>
          <div class="btn-group btn-group-sm" role="group">
            <input type="radio" class="btn-check" name="chart-type" id="line-chart" checked>
            <label class="btn btn-outline-primary" for="line-chart">Ligne</label>
            <input type="radio" class="btn-check" name="chart-type" id="bar-chart">
            <label class="btn btn-outline-primary" for="bar-chart">Barres</label>
          </div>
        </div>
        <div class="card-body">
          <div id="participationEvolutionChart"></div>
        </div>
      </div>
    </div>

    <!-- Répartition géographique -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-earth text-success me-2"></i>
            Répartition Géographique
          </h5>
        </div>
        <div class="card-body">
          <div id="geographicDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques secondaires -->
  <div class="row mb-4">
    <!-- Résultats par candidat -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-star text-warning me-2"></i>
            Résultats par Candidat (Dernière élection)
          </h5>
        </div>
        <div class="card-body">
          <div id="candidateResultsChart"></div>
        </div>
      </div>
    </div>

    <!-- Statut des bureaux -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-check-circle text-info me-2"></i>
            Statut des Bureaux de Vote
          </h5>
        </div>
        <div class="card-body">
          <div id="votingStationStatusChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tableaux de données -->
  <div class="row mb-4">
    <!-- Élections récentes -->
    <div class="col-lg-12 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-calendar-clock text-primary me-2"></i>
            Élections Récentes et À Venir
          </h5>
          <a href="{{ route('elections.index') }}" class="btn btn-sm btn-outline-primary">
            Voir tout
          </a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Élection</th>
                  <th>Type</th>
                  <th>Date</th>
                  <th>Électeurs</th>
                  <th>Participation</th>
                  <th>Bureaux</th>
                  <th>Statut</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Les données seront chargées dynamiquement -->
                <tr>
                  <td colspan="8" class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                      <span class="visually-hidden">Chargement...</span>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Actions rapides -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-lightning-bolt text-warning me-2"></i>
            Actions Rapides
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('elections.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouvelle Élection
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('elections.voters.index') }}" class="btn btn-success w-100">
                <i class="mdi mdi-account-group me-2"></i>
                Gérer Électeurs
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('elections.voting-stations.index') }}" class="btn btn-info w-100">
                <i class="mdi mdi-home-city me-2"></i>
                Bureaux de Vote
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('elections.results.index') }}" class="btn btn-warning w-100">
                <i class="mdi mdi-chart-bar me-2"></i>
                Résultats
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('elections.observers.index') }}" class="btn btn-secondary w-100">
                <i class="mdi mdi-eye me-2"></i>
                Observateurs
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <button type="button" class="btn btn-danger w-100" onclick="exportData()">
                <i class="mdi mdi-download me-2"></i>
                Export
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
// Graphiques ApexCharts
const participationData = [65.2, 71.8, 68.5, 74.2, 69.8];
const geographicData = [285, 198, 145, 125, 98, 85];
const candidateData = [1250, 985, 745, 425];
const stationStatusData = [45, 38, 12, 5];

// Graphique évolution de la participation
const participationEvolutionOptions = {
  series: [{
    name: 'Taux de participation (%)',
    data: participationData
  }],
  chart: {
    type: 'line',
    height: 300,
    toolbar: { show: true }
  },
  colors: ['#696cff'],
  dataLabels: { enabled: true },
  stroke: { curve: 'smooth', width: 3 },
  xaxis: {
    categories: ['2020', '2021', '2022', '2023', '2024']
  },
  yaxis: {
    title: { text: 'Taux de participation (%)' },
    min: 0,
    max: 100
  },
  grid: { borderColor: '#f1f1f1' }
};

const participationEvolutionChart = new ApexCharts(document.querySelector('#participationEvolutionChart'), participationEvolutionOptions);
participationEvolutionChart.render();

// Graphique répartition géographique
const geographicDistributionOptions = {
  series: geographicData,
  chart: { type: 'donut', height: 300 },
  labels: ['Europe', 'Amérique du Nord', 'Afrique', 'Asie', 'Amérique du Sud', 'Océanie'],
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#ff3e1d', '#8592a3'],
  legend: { position: 'bottom' }
};

const geographicDistributionChart = new ApexCharts(document.querySelector('#geographicDistributionChart'), geographicDistributionOptions);
geographicDistributionChart.render();

// Graphique résultats par candidat
const candidateResultsOptions = {
  series: [{
    name: 'Votes',
    data: candidateData
  }],
  chart: { type: 'bar', height: 300 },
  colors: ['#696cff'],
  xaxis: { categories: ['Candidat A', 'Candidat B', 'Candidat C', 'Candidat D'] },
  plotOptions: {
    bar: {
      borderRadius: 4,
      horizontal: false
    }
  }
};

const candidateResultsChart = new ApexCharts(document.querySelector('#candidateResultsChart'), candidateResultsOptions);
candidateResultsChart.render();

// Graphique statut des bureaux
const votingStationStatusOptions = {
  series: stationStatusData,
  chart: { type: 'pie', height: 300 },
  labels: ['Opérationnels', 'En préparation', 'Maintenance', 'Fermés'],
  colors: ['#71dd37', '#ffab00', '#03c3ec', '#ff3e1d'],
  legend: { position: 'bottom' }
};

const votingStationStatusChart = new ApexCharts(document.querySelector('#votingStationStatusChart'), votingStationStatusOptions);
votingStationStatusChart.render();

// Changement de type de graphique
document.addEventListener('DOMContentLoaded', function() {
  const chartTypeRadios = document.querySelectorAll('input[name="chart-type"]');
  
  chartTypeRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      if (this.checked) {
        participationEvolutionChart.updateOptions({
          chart: { type: this.id === 'line-chart' ? 'line' : 'bar' }
        });
      }
    });
  });

  // Charger les élections récentes
  loadRecentElections();
});

function loadRecentElections() {
  const tbody = document.querySelector('tbody');
  setTimeout(() => {
    tbody.innerHTML = `
      <tr>
        <td><span class="fw-semibold">Élection Consulaire 2024</span></td>
        <td><span class="badge bg-primary">Générale</span></td>
        <td>15/03/2024</td>
        <td>2,450</td>
        <td><span class="text-success fw-semibold">74.2%</span></td>
        <td>45</td>
        <td><span class="badge bg-success">Terminée</span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
      <tr>
        <td><span class="fw-semibold">Élection Partielle Europe</span></td>
        <td><span class="badge bg-info">Partielle</span></td>
        <td>20/06/2024</td>
        <td>850</td>
        <td><span class="text-warning fw-semibold">En cours</span></td>
        <td>12</td>
        <td><span class="badge bg-warning">Active</span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
    `;
  }, 1500);
}

function exportData() {
  Swal.fire({
    title: 'Exporter les données électorales',
    text: 'Export en cours...',
    icon: 'success'
  });
}
</script>
@endsection
