@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Visas - SIGESC')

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
        <i class="mdi mdi-passport text-primary me-1"></i>
        Dashboard Visas
      </h4>
      <p class="text-muted mb-0">Analytics avancés et gestion des demandes de visa</p>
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
          <li><a class="dropdown-item" href="?visa_type=tourist">Visas touristiques</a></li>
          <li><a class="dropdown-item" href="?visa_type=business">Visas d'affaires</a></li>
          <li><a class="dropdown-item" href="?visa_type=family">Visas familiaux</a></li>
        </ul>
      </div>
      <a href="{{ route('visas.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Demande
      </a>
      <a href="{{ route('visas.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- Alertes et notifications -->
  @if(isset($stats['urgent_pending']) && $stats['urgent_pending'] > 0)
  <div class="alert alert-warning alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-alert-circle me-2"></i>
    <strong>Attention !</strong> {{ $stats['urgent_pending'] }} demande(s) de visa urgente(s) en attente de traitement.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  @if(isset($stats['overdue']) && $stats['overdue'] > 0)
  <div class="alert alert-danger alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-clock-alert me-2"></i>
    <strong>Retard !</strong> {{ $stats['overdue'] }} demande(s) dépassent le délai normal de traitement.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total des demandes -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-file-document-multiple text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('visas.index') }}">Voir toutes les demandes</a></li>
                <li><a class="dropdown-item" href="{{ route('visas.create') }}">Nouvelle demande</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Demandes</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +{{ $stats['growth_percentage'] ?? 0 }}% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Demandes en attente -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-clock-outline text-warning" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('visas.index', ['status' => 'pending']) }}">Voir les demandes en attente</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En Attente</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['pending'] ?? 0) }}</h3>
          <small class="text-{{ isset($stats['urgent_pending']) && $stats['urgent_pending'] > 0 ? 'danger' : 'muted' }} fw-semibold">
            <i class="mdi mdi-alert-circle"></i> 
            {{ $stats['urgent_pending'] ?? 0 }} urgente(s)
          </small>
        </div>
      </div>
    </div>

    <!-- Visas approuvés -->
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
                <li><a class="dropdown-item" href="{{ route('visas.index', ['status' => 'approved']) }}">Voir les visas approuvés</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Approuvés</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['approved'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            Taux: {{ $stats['total'] > 0 ? round(($stats['approved'] / $stats['total']) * 100, 1) : 0 }}%
          </small>
        </div>
      </div>
    </div>

    <!-- Délai moyen -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-timer-outline text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Délai Moyen</span>
          <h3 class="card-title text-info mb-2">{{ $stats['avg_processing_days'] ?? 0 }} jours</h3>
          <small class="text-{{ isset($stats['overdue']) && $stats['overdue'] > 0 ? 'danger' : 'success' }} fw-semibold">
            <i class="mdi mdi-{{ isset($stats['overdue']) && $stats['overdue'] > 0 ? 'alert-circle' : 'check-circle' }}"></i> 
            {{ $stats['overdue'] ?? 0 }} en retard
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
            Évolution des Demandes (12 derniers mois)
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
    <!-- Types de visas -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-pie text-warning me-2"></i>
            Types de Visas
          </h5>
        </div>
        <div class="card-body">
          <div id="visaTypeChart"></div>
        </div>
      </div>
    </div>

    <!-- Nationalités -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-earth text-info me-2"></i>
            Top Nationalités
          </h5>
        </div>
        <div class="card-body">
          <div id="nationalityChart"></div>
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
    <!-- Demandes récentes nécessitant attention -->
    <div class="col-lg-12 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-alert-circle text-danger me-2"></i>
            Demandes Nécessitant une Attention
          </h5>
          <a href="{{ route('visas.index', ['priority' => 'high']) }}" class="btn btn-sm btn-outline-primary">
            Voir tout
          </a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>N° Demande</th>
                  <th>Demandeur</th>
                  <th>Type de Visa</th>
                  <th>Nationalité</th>
                  <th>Date Soumission</th>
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
              <a href="{{ route('visas.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouvelle Demande
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('visas.index', ['status' => 'pending']) }}" class="btn btn-warning w-100">
                <i class="mdi mdi-clock-outline me-2"></i>
                Traiter les Attentes
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('visas.index', ['urgent' => 1]) }}" class="btn btn-danger w-100">
                <i class="mdi mdi-alert-circle me-2"></i>
                Demandes Urgentes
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
  { month: 'Jan 2024', count: 45 },
  { month: 'Fév 2024', count: 52 },
  { month: 'Mar 2024', count: 48 },
  { month: 'Avr 2024', count: 61 },
  { month: 'Mai 2024', count: 55 },
  { month: 'Jun 2024', count: 67 },
  { month: 'Jul 2024', count: 73 },
  { month: 'Aoû 2024', count: 69 },
  { month: 'Sep 2024', count: 78 },
  { month: 'Oct 2024', count: 82 },
  { month: 'Nov 2024', count: 75 },
  { month: 'Déc 2024', count: 88 }
];

const statusData = [
  { status: 'En attente', count: 25 },
  { status: 'En cours', count: 18 },
  { status: 'Approuvé', count: 142 },
  { status: 'Rejeté', count: 8 },
  { status: 'Expiré', count: 3 }
];

const visaTypeData = [
  { type: 'Touristique', count: 85 },
  { type: 'Affaires', count: 62 },
  { type: 'Familial', count: 34 },
  { type: 'Étudiant', count: 15 }
];

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: [{
    name: 'Demandes de visa',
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
  colors: ['#696cff', '#8592a3', '#71dd37', '#ff3e1d', '#ffab00'],
  legend: {
    position: 'bottom'
  }
};

const statusDistributionChart = new ApexCharts(document.querySelector('#statusDistributionChart'), statusDistributionOptions);
statusDistributionChart.render();

// Graphique types de visas
const visaTypeOptions = {
  series: visaTypeData.map(item => item.count),
  chart: {
    type: 'pie',
    height: 300
  },
  labels: visaTypeData.map(item => item.type),
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00'],
  legend: {
    position: 'bottom'
  }
};

const visaTypeChart = new ApexCharts(document.querySelector('#visaTypeChart'), visaTypeOptions);
visaTypeChart.render();

// Graphique nationalités (données simulées)
const nationalityData = [
  { country: 'France', count: 45 },
  { country: 'Allemagne', count: 32 },
  { country: 'Espagne', count: 28 },
  { country: 'Italie', count: 22 },
  { country: 'Autres', count: 69 }
];

const nationalityOptions = {
  series: nationalityData.map(item => item.count),
  chart: {
    type: 'donut',
    height: 300
  },
  labels: nationalityData.map(item => item.country),
  colors: ['#03c3ec', '#71dd37', '#ffab00', '#ff3e1d', '#8592a3'],
  legend: {
    position: 'bottom'
  }
};

const nationalityChart = new ApexCharts(document.querySelector('#nationalityChart'), nationalityOptions);
nationalityChart.render();

// Graphique performance agents (données simulées)
const agentData = [
  { agent: 'Agent A', processed: 45 },
  { agent: 'Agent B', processed: 38 },
  { agent: 'Agent C', processed: 32 },
  { agent: 'Agent D', processed: 28 }
];

const agentPerformanceOptions = {
  series: [{
    name: 'Demandes traitées',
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
      window.location.href = '{{ route("visas.index") }}?export=excel';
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
  loadRecentApplications();
});

function loadRecentApplications() {
  // Simulation du chargement des demandes récentes
  const tbody = document.querySelector('tbody');
  setTimeout(() => {
    tbody.innerHTML = `
      <tr>
        <td><span class="fw-semibold">VIS-2024-001</span></td>
        <td>Jean Dupont</td>
        <td><span class="badge bg-info">Touristique</span></td>
        <td>🇫🇷 France</td>
        <td>15/12/2024</td>
        <td><span class="badge bg-warning">En attente</span></td>
        <td>Agent A</td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
      <tr>
        <td><span class="fw-semibold">VIS-2024-002</span></td>
        <td>Marie Martin</td>
        <td><span class="badge bg-success">Affaires</span></td>
        <td>🇩🇪 Allemagne</td>
        <td>14/12/2024</td>
        <td><span class="badge bg-danger">Urgent</span></td>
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
