@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Cartes Consulaires - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête avec filtres -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC /</span> 
        <i class="mdi mdi-card-account-details text-primary me-1"></i>
        Dashboard Cartes Consulaires
      </h4>
      <p class="text-muted mb-0">Analytics avancés et gestion des cartes consulaires sénégalaises</p>
    </div>
    <div class="d-flex gap-2">
      <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-filter-variant me-1"></i> Filtres
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="?period=7">7 derniers jours</a></li>
          <li><a class="dropdown-item" href="?period=30">30 derniers jours</a></li>
          <li><a class="dropdown-item" href="?period=90">3 derniers mois</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="?status=active">Cartes actives</a></li>
          <li><a class="dropdown-item" href="?status=expired">Cartes expirées</a></li>
          <li><a class="dropdown-item" href="?status=pending">En attente</a></li>
        </ul>
      </div>
      <a href="{{ route('consular-cards.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Carte
      </a>
      <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- Alertes et notifications -->
  @if(isset($stats['expiring_soon']) && $stats['expiring_soon'] > 0)
  <div class="alert alert-warning alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-alert-circle me-2"></i>
    <strong>Attention !</strong> {{ $stats['expiring_soon'] }} carte(s) consulaire(s) expirent dans les 30 prochains jours.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  @if(isset($stats['pending_renewal']) && $stats['pending_renewal'] > 0)
  <div class="alert alert-info alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-information me-2"></i>
    <strong>Info !</strong> {{ $stats['pending_renewal'] }} demande(s) de renouvellement en attente de traitement.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total des cartes -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-card-account-details text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('consular-cards.index') }}">Voir toutes les cartes</a></li>
                <li><a class="dropdown-item" href="{{ route('consular-cards.create') }}">Nouvelle carte</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Cartes</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +{{ $stats['growth_percentage'] ?? 0 }}% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Cartes actives -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-check-circle text-success" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('consular-cards.index', ['status' => 'active']) }}">Voir les cartes actives</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Cartes Actives</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['active'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-check-circle"></i> 
            Taux: {{ $stats['total'] > 0 ? round(($stats['active'] / $stats['total']) * 100, 1) : 0 }}%
          </small>
        </div>
      </div>
    </div>

    <!-- Cartes expirées -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-clock-alert text-warning" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('consular-cards.index', ['status' => 'expired']) }}">Voir les cartes expirées</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Cartes Expirées</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['expired'] ?? 0) }}</h3>
          <small class="text-{{ isset($stats['expiring_soon']) && $stats['expiring_soon'] > 0 ? 'danger' : 'muted' }} fw-semibold">
            <i class="mdi mdi-alert-circle"></i> 
            {{ $stats['expiring_soon'] ?? 0 }} expirent bientôt
          </small>
        </div>
      </div>
    </div>

    <!-- Revenus générés -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-currency-usd text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Revenus Générés</span>
          <h3 class="card-title text-info mb-2">{{ number_format($stats['total_revenue'] ?? 0) }} FCFA</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            Ce mois: {{ number_format($stats['monthly_revenue'] ?? 0) }} FCFA
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques et Analytics -->
  <div class="row mb-4">
    <!-- Évolution mensuelle -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-primary me-2"></i>
            Évolution des Cartes (12 derniers mois)
          </h5>
          <div class="btn-group btn-group-sm" role="group">
            <input type="radio" class="btn-check" name="chart-type" id="line-chart" checked>
            <label class="btn btn-outline-primary" for="line-chart">Ligne</label>
            <input type="radio" class="btn-check" name="chart-type" id="bar-chart">
            <label class="btn btn-outline-primary" for="bar-chart">Barres</label>
          </div>
        </div>
        <div class="card-body">
          <div id="monthlyEvolutionChart"></div>
        </div>
      </div>
    </div>

    <!-- Répartition par statut -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-success me-2"></i>
            Répartition par Statut
          </h5>
        </div>
        <div class="card-body">
          <div id="statusDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques secondaires -->
  <div class="row mb-4">
    <!-- Répartition géographique -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-earth text-warning me-2"></i>
            Répartition Géographique
          </h5>
        </div>
        <div class="card-body">
          <div id="geographicChart"></div>
        </div>
      </div>
    </div>

    <!-- Types de cartes -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-card-multiple text-info me-2"></i>
            Types de Cartes
          </h5>
        </div>
        <div class="card-body">
          <div id="cardTypeChart"></div>
        </div>
      </div>
    </div>

    <!-- Performance agents -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-group text-primary me-2"></i>
            Performance Agents
          </h5>
        </div>
        <div class="card-body">
          <div id="agentPerformanceChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tableaux de données -->
  <div class="row mb-4">
    <!-- Cartes nécessitant attention -->
    <div class="col-lg-12 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-alert-circle text-danger me-2"></i>
            Cartes Nécessitant une Attention
          </h5>
          <a href="{{ route('consular-cards.index', ['priority' => 'high']) }}" class="btn btn-sm btn-outline-primary">
            Voir tout
          </a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>N° Carte</th>
                  <th>Titulaire</th>
                  <th>Type</th>
                  <th>Date Émission</th>
                  <th>Date Expiration</th>
                  <th>Statut</th>
                  <th>Agent</th>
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
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('consular-cards.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouvelle Carte
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('consular-cards.index', ['status' => 'pending']) }}" class="btn btn-warning w-100">
                <i class="mdi mdi-clock-outline me-2"></i>
                Traiter les Attentes
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('consular-cards.index', ['expiring' => 1]) }}" class="btn btn-danger w-100">
                <i class="mdi mdi-alert-circle me-2"></i>
                Cartes à Renouveler
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-success w-100" onclick="exportData()">
                <i class="mdi mdi-download me-2"></i>
                Exporter Données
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
// Configuration des graphiques ApexCharts avec données simulées
const monthlyData = [
  { month: 'Jan 2024', count: 125 },
  { month: 'Fév 2024', count: 142 },
  { month: 'Mar 2024', count: 138 },
  { month: 'Avr 2024', count: 165 },
  { month: 'Mai 2024', count: 158 },
  { month: 'Jun 2024', count: 178 },
  { month: 'Jul 2024', count: 195 },
  { month: 'Aoû 2024', count: 182 },
  { month: 'Sep 2024', count: 205 },
  { month: 'Oct 2024', count: 218 },
  { month: 'Nov 2024', count: 198 },
  { month: 'Déc 2024', count: 235 }
];

const statusData = [
  { status: 'Active', count: 1850 },
  { status: 'Expirée', count: 245 },
  { status: 'En attente', count: 85 },
  { status: 'Suspendue', count: 12 },
  { status: 'Annulée', count: 8 }
];

const geographicData = [
  { region: 'Europe', count: 785 },
  { region: 'Amérique du Nord', count: 542 },
  { region: 'Afrique', count: 398 },
  { region: 'Asie', count: 285 },
  { region: 'Autres', count: 190 }
];

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: [{
    name: 'Cartes émises',
    data: monthlyData.map(item => item.count)
  }],
  chart: {
    type: 'line',
    height: 300,
    toolbar: {
      show: true
    }
  },
  colors: ['#696cff'],
  dataLabels: {
    enabled: false
  },
  stroke: {
    curve: 'smooth',
    width: 3
  },
  xaxis: {
    categories: monthlyData.map(item => item.month)
  },
  grid: {
    borderColor: '#f1f1f1'
  }
};

const monthlyEvolutionChart = new ApexCharts(document.querySelector('#monthlyEvolutionChart'), monthlyEvolutionOptions);
monthlyEvolutionChart.render();

// Graphique répartition par statut
const statusDistributionOptions = {
  series: statusData.map(item => item.count),
  chart: {
    type: 'donut',
    height: 300
  },
  labels: statusData.map(item => item.status),
  colors: ['#71dd37', '#ffab00', '#696cff', '#ff3e1d', '#8592a3'],
  legend: {
    position: 'bottom'
  }
};

const statusDistributionChart = new ApexCharts(document.querySelector('#statusDistributionChart'), statusDistributionOptions);
statusDistributionChart.render();

// Graphique répartition géographique
const geographicOptions = {
  series: geographicData.map(item => item.count),
  chart: {
    type: 'pie',
    height: 300
  },
  labels: geographicData.map(item => item.region),
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#ff3e1d'],
  legend: {
    position: 'bottom'
  }
};

const geographicChart = new ApexCharts(document.querySelector('#geographicChart'), geographicOptions);
geographicChart.render();

// Graphique types de cartes (données simulées)
const cardTypeData = [
  { type: 'Standard', count: 1450 },
  { type: 'Étudiant', count: 385 },
  { type: 'Professionnel', count: 298 },
  { type: 'Retraité', count: 167 }
];

const cardTypeOptions = {
  series: cardTypeData.map(item => item.count),
  chart: {
    type: 'donut',
    height: 300
  },
  labels: cardTypeData.map(item => item.type),
  colors: ['#03c3ec', '#71dd37', '#ffab00', '#ff3e1d'],
  legend: {
    position: 'bottom'
  }
};

const cardTypeChart = new ApexCharts(document.querySelector('#cardTypeChart'), cardTypeOptions);
cardTypeChart.render();

// Graphique performance agents (données simulées)
const agentData = [
  { agent: 'Agent A', processed: 145 },
  { agent: 'Agent B', processed: 128 },
  { agent: 'Agent C', processed: 112 },
  { agent: 'Agent D', processed: 98 }
];

const agentPerformanceOptions = {
  series: [{
    name: 'Cartes traitées',
    data: agentData.map(item => item.processed)
  }],
  chart: {
    type: 'bar',
    height: 300,
    horizontal: true
  },
  colors: ['#696cff'],
  xaxis: {
    categories: agentData.map(item => item.agent)
  }
};

const agentPerformanceChart = new ApexCharts(document.querySelector('#agentPerformanceChart'), agentPerformanceOptions);
agentPerformanceChart.render();

// Fonction d'export des données
function exportData() {
  Swal.fire({
    title: 'Exporter les données',
    text: 'Choisissez le format d\'export',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Excel',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '{{ route("consular-cards.index") }}?export=excel';
    }
  });
}

// Changement de type de graphique pour l'évolution mensuelle
document.addEventListener('DOMContentLoaded', function() {
  const chartTypeRadios = document.querySelectorAll('input[name="chart-type"]');
  
  chartTypeRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      if (this.checked) {
        monthlyEvolutionChart.updateOptions({
          chart: {
            type: this.id === 'line-chart' ? 'line' : 'bar'
          }
        });
      }
    });
  });

  // Charger les données du tableau
  loadRecentCards();
});

function loadRecentCards() {
  // Simulation du chargement des cartes récentes
  const tbody = document.querySelector('tbody');
  setTimeout(() => {
    tbody.innerHTML = `
      <tr>
        <td><span class="fw-semibold">CC-2024-001</span></td>
        <td>Amadou Diallo</td>
        <td><span class="badge bg-info">Standard</span></td>
        <td>15/01/2024</td>
        <td>15/01/2029</td>
        <td><span class="badge bg-warning">Expire bientôt</span></td>
        <td>Agent A</td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
      <tr>
        <td><span class="fw-semibold">CC-2024-002</span></td>
        <td>Fatou Sall</td>
        <td><span class="badge bg-success">Étudiant</span></td>
        <td>20/02/2024</td>
        <td>20/02/2029</td>
        <td><span class="badge bg-success">Active</span></td>
        <td>Agent B</td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
    `;
  }, 1500);
}
</script>
@endsection
